
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>E-Ticket</title>

    <style>
        @page {
            size: A5 portrait;
            margin: 15px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1f2937;
            font-size: 11px;
            margin: 0;
            padding: 0;
        }

        .ticket {
            border: 2px solid #1f2937;
            padding: 16px;
            width: 100%;
        }

        .header {
            text-align: center;
            border-bottom: 1px dashed #9ca3af;
            padding-bottom: 9px;
            margin-bottom: 12px;
        }

        .header h1 {
            font-size: 20px;
            margin: 0 0 4px;
        }

        .header p {
            color: #6b7280;
            margin: 0;
            font-size: 10px;
        }

        .event-name {
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 13px;
            text-align: center;
        }

        .info {
            margin-bottom: 8px;
        }

        .label {
            color: #6b7280;
            font-size: 9px;
            margin-bottom: 2px;
        }

        .value {
            font-weight: bold;
            font-size: 11px;
        }

        .qr {
            text-align: center;
            margin-top: 10px;
        }

        .qr img {
            width: 140px;
            height: 140px;
        }

        .token {
            font-size: 9px;
            color: #6b7280;
            text-align: center;
            margin-top: 4px;
        }

        .footer {
            text-align: center;
            border-top: 1px dashed #9ca3af;
            padding-top: 8px;
            margin-top: 10px;
            color: #6b7280;
            font-size: 8px;
            line-height: 1.4;
        }
    </style>
</head>

<body>
    <div class="ticket">

        <div class="header">
            <h1>E-TICKET</h1>
            <p>Bukti tiket resmi acara</p>
        </div>

        <div class="event-name">
            {{ $event->name }}
        </div>

        <div class="info">
            <div class="label">Nama Pemilik</div>
            <div class="value">
                {{ $user->name ?? '-' }}
            </div>
        </div>

        <div class="info">
            <div class="label">Jenis Tiket</div>
            <div class="value">
                {{ $orderItem->nama_item }}
            </div>
        </div>

        <div class="info">
            <div class="label">Tanggal Acara</div>
            <div class="value">
                {{ $event->date
                    ? \Illuminate\Support\Carbon::parse($event->date)->format('d F Y')
                    : '-' }}
            </div>
        </div>

        <div class="info">
            <div class="label">Kode Pesanan</div>
            <div class="value">
                {{ $order->kode_order }}
            </div>
        </div>

        <div class="info">
            <div class="label">Nomor E-Ticket</div>
            <div class="value">
                #{{ $ticketPass->id }}
            </div>
        </div>

        <div class="qr">
            <img src="{{ $qrPath }}" alt="QR Code Tiket">
        </div>

        <div class="token">
            Scan QR Code ini untuk validasi tiket.
        </div>

        <div class="footer">
            E-ticket ini hanya berlaku untuk satu kali penggunaan.<br>
            Simpan dan tunjukkan QR Code kepada petugas saat memasuki acara.
        </div>

    </div>
</body>

</html>
