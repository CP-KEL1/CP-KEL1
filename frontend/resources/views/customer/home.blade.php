<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#9B8989">

    <title>Home Customer - KEDAI KARO</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Petemoss&family=Poppins:wght@400;500;600;700&family=Romanesco&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', Arial, sans-serif;
            min-height: 100vh;
            background: #ffffff;
            color: #897070;
        }

        .app {
            width: 100%;
            max-width: 430px;
            min-height: 100vh;
            margin: 0 auto;
            background: linear-gradient(148deg, #210f05 0%, #3c1d0c 42%, #683b21 100%) !important;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow: hidden;
        }

        .welcome-card {
            position: relative;
            width: 85%;
            max-width: 300px;
            min-height: 220px;
            background: #FFFFFF;
            border-radius: 16px;
            text-align: center;
            padding: 50px 18px 34px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.14);
        }

        .logo-wrapper {
            position: absolute;
            top: -30px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 60px;
            padding: 4px;
            background: #FFFFFF;
            border-radius: 50%;
            box-shadow: 0 3px 8px rgba(0,0,0,0.12);
        }

        .logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }

        .table-label {
            font-family: 'Romanesco', Georgia, serif;
            font-size: 20px;
            color: #897070;
            margin-bottom: 4px;
        }

        .table-number {
            font-size: 20px;
            font-weight: 500;
            color: #401B01;
            margin-bottom: 24px;
        }

        .description {
            font-size: 10px;
            line-height: 1.6;
            color: #897070;
            margin-bottom: 8px;
        }

        .start-button {
            position: absolute;
            left: 50%;
            bottom: -14px;
            transform: translateX(-50%);
            min-width: 108px;
            height: 28px;
            padding: 0 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #E6DDDD;
            border: 1px solid #d2caca;
            border-radius: 20px;
            color: #401B01;
            text-decoration: none;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
            transition: background 0.2s;
            box-shadow: 0 3px 8px rgba(0,0,0,0.12);
        }

        .start-button:hover,
        .start-button:active {
            background: #EDE4E0;
        }

        @media (min-width: 600px) {
            body {
                background: #eee8e1;
            }

            .app {
                min-height: 100vh;
            }
        }
    </style>
    @include('customer.partials.customer-theme')
</head>

<body>

    <main class="app kk-espresso-screen">

        <section class="welcome-card">

            <div class="logo-wrapper">
                <img
                    src="{{ asset('images/logo kedai karo.png') }}"
                    alt="Logo KEDAI KARO"
                    class="logo"
                >
            </div>

            <p class="table-label">
                Anda berada di
            </p>

            <h1 class="table-number">
                {{ $table->table_number }}
            </h1>

            <p class="description">
                Lanjutkan untuk melakukan<br>
                pemesanan
                @if(($customerPriceUpdates ?? collect())->isNotEmpty())
                    <br>
                    <button type="button"
                            onclick="openCustomerPriceModal()"
                            style="margin-top:6px;border:none;background:#FCE5E5;color:#401B01;padding:4px 10px;border-radius:12px;font-size:9px;font-weight:600;cursor:pointer;">
                        🔔 Ada {{ $customerPriceUpdates->count() }} update harga menu
                    </button>
                @endif
            </p>

            <a
                href="{{ route('catalog.index', ['meja' => $table->qr_code]) }}"
                class="start-button"
            >
                Mulai pesan
            </a>

        </section>

    </main>

    @include('partials.customer-price-sync', ['qrCode' => $table->qr_code])

</body>
</html>
