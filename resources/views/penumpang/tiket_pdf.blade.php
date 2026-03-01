<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Tiket Digital - {{ $booking->booking_code }}</title>
    <style>
    body {
        font-family: 'Helvetica', sans-serif;
        color: #333;
        line-height: 1.5;
    }

    .ticket-box {
        border: 1px solid #eee;
        max-width: 800px;
        margin: auto;
        padding: 30px;
    }

    .header {
        border-bottom: 2px solid #6366f1;
        padding-bottom: 20px;
        margin-bottom: 20px;
    }

    .brand {
        font-size: 24px;
        font-weight: bold;
        color: #6366f1;
    }

    .status-paid {
        color: #059669;
        font-weight: bold;
        text-transform: uppercase;
    }

    .table {
        width: 100%;
        text-align: left;
        border-collapse: collapse;
    }

    .table th {
        color: #999;
        font-size: 12px;
        text-transform: uppercase;
        padding-bottom: 5px;
    }

    .table td {
        font-size: 16px;
        font-weight: bold;
        padding-bottom: 20px;
    }

    .footer {
        margin-top: 50px;
        text-align: center;
        font-size: 12px;
        color: #999;
        border-top: 1px solid #eee;
        pt: 20px;
    }

    .qr-placeholder {
        width: 100px;
        height: 100px;
        background: #eee;
        margin-top: 10px;
    }
    </style>
</head>

<body>
    <div class="ticket-box">
        <div class="header">
            <table width="100%">
                <tr>
                    <td class="brand">PusatTravel</td>
                    <td align="right">
                        <span class="status-paid">E-TICKET LUNAS</span><br>
                        <small>{{ $booking->booking_code }}</small>
                    </td>
                </tr>
            </table>
        </div>

        <table class="table">
            <tr>
                <th>Nama Penumpang</th>
                <th>Agen Travel</th>
            </tr>
            <tr>
                <td>{{ $booking->user->name }}</td>
                <td>{{ $booking->route->agency->agency_name }}</td>
            </tr>
            <tr>
                <th>Rute Perjalanan</th>
                <th>Jam Keberangkatan</th>
            </tr>
            <tr>
                <td>{{ $booking->route->origin_city }} &rarr; {{ $booking->route->destination_city }}</td>
                <td>{{ \Carbon\Carbon::parse($booking->route->departure_time)->format('H:i') }} WITA</td>
            </tr>
            <tr>
                <th>Nomor Kursi</th>
                <th>Total Bayar</th>
            </tr>
            <tr>
                <td>{{ $booking->seats }}</td>
                <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div style="margin-top: 20px; padding: 20px; background: #f9fafb; border-radius: 10px;">
            <small style="color: #666;">Catatan: Harap datang 30 menit sebelum keberangkatan dan tunjukkan tiket ini
                kepada supir/petugas agen.</small>
        </div>

        <div class="footer">
            <p>Terima kasih telah mempercayakan perjalanan Anda bersama PusatTravel.</p>
            <p>&copy; {{ date('Y') }} PusatTravel Digital System</p>
        </div>
    </div>
</body>

</html>