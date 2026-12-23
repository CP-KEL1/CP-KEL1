<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Meja Tidak Valid - KEDAI KARO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Romanesco&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', Arial, sans-serif;
            min-height: 100vh;
            background: #eee8e1;
            display: flex;
            justify-content: center;
        }
        .app {
            width: 100%;
            max-width: 430px;
            min-height: 100vh;
            background: linear-gradient(148deg, #210f05 0%, #3c1d0c 42%, #683b21 100%) !important;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            background: #FFFFFF;
            border-radius: 16px;
            padding: 28px 20px;
            text-align: center;
            width: 100%;
            max-width: 320px;
            color: #401B01;
            box-shadow: 0 8px 22px rgba(0,0,0,0.16);
        }
        .icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #FCE5E5;
            color: #F03737;
            font-size: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 14px;
        }
        h1 { font-size: 17px; margin-bottom: 8px; }
        p { font-size: 12px; color: #897070; line-height: 1.6; margin-bottom: 18px; }
        .code-pill {
            display: inline-block;
            background: #EDE4E0;
            color: #401B01;
            font-size: 11px;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 16px;
        }
        .btn {
            display: inline-block;
            background: #897070;
            color: #FFFFFF;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
    @include('customer.partials.customer-theme')
</head>
<body>
    <main class="app kk-espresso-screen">
        <section class="card">
            <div class="icon">!</div>
            <h1>QR Code Meja Tidak Valid</h1>
            @if(!empty($qrCode))
                <div class="code-pill">{{ $qrCode }}</div>
            @endif
            <p>
                Identitas meja tidak ditemukan atau QR Code sudah tidak berlaku.
                Silakan pindai ulang QR Code yang tersedia di meja Anda atau hubungi kasir Kedai Karo.
            </p>
            <a href="{{ route('catalog.index') }}" class="btn">Lihat Katalog Menu</a>
        </section>
    </main>
</body>
</html>
