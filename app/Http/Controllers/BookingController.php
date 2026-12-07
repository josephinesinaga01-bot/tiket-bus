<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Schedule;
use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingReceipt;

class BookingController extends Controller
{
    // Halaman utama buat user liat daftar jadwal
    public function index()
    {
        $schedules = Schedule::with(['bus', 'route'])->where('available_seats', '>', 0)->get();
        return view('bookings.index', compact('schedules'));
    }

    // Form pemesanan tiket
    public function create(Schedule $schedule)
    {
        return view('bookings.create', compact('schedule'));
    }

    // Proses simpan pesanan, hitung promo, kirim email, dan redirect ke struk
    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required',
            'number_of_seats' => 'required|numeric|min:1',
            'promo_code' => 'nullable|string',
        ]);

        $schedule = Schedule::findOrFail($request->schedule_id);

        // Cek sisa kursi
        if ($request->number_of_seats > $schedule->available_seats) {
            return back()->withErrors(['number_of_seats' => 'Sisa kursi tidak mencukupi!']);
        }

        // Hitung total harga
        $totalPrice = $schedule->price * $request->number_of_seats;
        $promoMessage = '';

        // Cek Kode Promo (Jika diisi)
        if ($request->filled('promo_code')) {
            $promo = Promo::where('code', strtoupper($request->promo_code))
                          ->where('is_active', true)
                          ->where('valid_until', '>=', date('Y-m-d'))
                          ->first();

            if ($promo) {
                $discount = $totalPrice * ($promo->discount_percentage / 100);
                $totalPrice -= $discount;
                $promoMessage = ' (Diskon ' . $promo->discount_percentage . '% digunakan)';
            } else {
                return back()->withErrors(['promo_code' => 'Kode promo tidak valid atau sudah kadaluarsa.'])->withInput();
            }
        }

        // Simpan ke database
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'schedule_id' => $schedule->id,
            'number_of_seats' => $request->number_of_seats,
            'total_price' => $totalPrice,
            'promo_code' => $request->promo_code ? strtoupper($request->promo_code) : null,
            'status' => 'success',
        ]);

        // Kurangi sisa kursi di jadwal
        $schedule->decrement('available_seats', $request->number_of_seats);

        // --- TRIK PREVIEW EMAIL ---
        // 1. Render email jadi HTML dan simpan ke folder public
        $emailContent = (new BookingReceipt($booking))->render();
        file_put_contents(public_path('email-preview.html'), $emailContent);

        // 2. Tetap panggil Mail (biar masuk ke log)
        try {
            Mail::to(Auth::user()->email)->send(new BookingReceipt($booking));
        } catch (\Exception $e) {
            // Abaikan error email biar aplikasi tetap lanjut ke struk
        }

        // REDIRECT KE HALAMAN STRUK / MUTASI
        return redirect()->route('bookings.show', $booking->id)->with('success', 'Tiket berhasil dipesan! E-Tiket telah dibuat.');
    }

    // Halaman Mutasi / Struk Digital
    public function show(Booking $booking)
    {
        // Pastikan user cuma bisa lihat tiketnya sendiri
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }
        return view('bookings.show', compact('booking'));
    }
}