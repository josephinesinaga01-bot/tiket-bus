<!DOCTYPE html>
<html>
<head>
    <title>E-Tiket TripNusa Bus</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <h2 style="color: #2563eb; text-align: center;">TripNusa Bus</h2>
        <p>Halo <strong>{{ $booking->user->name }}</strong>,</p>
        <p>Terima kasih telah memesan tiket di TripNusa Bus. Berikut adalah detail perjalanan Anda:</p>
        
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Kode Booking</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;">: TRIP-{{ $booking->id }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Bus</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;">: {{ $booking->schedule->bus->name }} ({{ $booking->schedule->bus->plate_number }})</td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Rute</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;">: {{ $booking->schedule->route->origin }} - {{ $booking->schedule->route->destination }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Waktu Berangkat</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;">: {{ \Carbon\Carbon::parse($booking->schedule->departure_time)->format('d M Y, H:i') }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Jumlah Kursi</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;">: {{ $booking->number_of_seats }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;"><strong>Total Bayar</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;">: <strong style="color: #16a34a;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></td>
            </tr>
        </table>
        
        <p style="margin-top: 20px;">Tunjukkan email ini (atau screenshot) kepada petugas saat naik bus.</p>
        <p>Selamat jalan dan hati-hati di jalan!</p>
    </div>
</body>
</html>