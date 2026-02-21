<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Halo, sahabat setia toko kami</title>
    <style>
        body {
            background-color: #f9fbff;
            font-family: 'Roboto', Arial, sans-serif;
            color: #1c1f2a;
            margin: 0;
            padding: 24px;
        }

        .email-wrapper {
            max-width: 650px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(15, 23, 42, 0.12);
        }

        .email-banner {
            background: linear-gradient(135deg, #0a8870, #1cc7c1);
            color: #ffffff;
            padding: 32px 24px;
            text-align: center;
        }

        .email-body {
            padding: 32px 28px 24px;
            line-height: 1.7;
        }

        .email-body h1 {
            font-size: 26px;
            margin-bottom: 16px;
        }

        .email-body p {
            margin: 0 0 18px;
        }

        .promo-box {
            background-color: #f0f9ff;
            border: 1px dashed #0a8870;
            border-radius: 16px;
            padding: 18px;
            text-align: center;
            margin-bottom: 20px;
        }

        .promo-code {
            font-size: 30px;
            font-weight: 700;
            letter-spacing: 3px;
            color: #0a8870;
        }

        .cta {
            text-align: center;
            margin-top: 12px;
        }

        .cta a {
            display: inline-block;
            padding: 14px 32px;
            border-radius: 50px;
            background-color: #0a8870;
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
        }

        .email-footer {
            padding: 18px 28px 28px;
            font-size: 12px;
            color: #798094;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="email-wrapper">
        <div class="email-banner">
            <h2>Halo, sahabat setia {{ config('app.name', 'toko kami') }}</h2>
            <p>Terima kasih sudah mempercayai kami dalam setiap pembelian.</p>
        </div>
        <div class="email-body">
            <h1>{{ $customer->name }}, lanjutkan merasakan manfaatnya.</h1>
            <p>Halo, sahabat setia toko kami.</p>
            <p>Rasakan terus manfaat dan potongan harga saat berbelanja di toko kami.</p>
            <p>Husus buat kamu gunakan kode promo berikut untuk mendapatkan diskon 20%.</p>

            <div class="promo-box">
                <span>Kode promo loyal customer</span>
                <div class="promo-code">{{ $promoCode }}</div>
            </div>

            <div class="cta">
                <a href="{{ $storeUrl }}">Belanja Sekarang</a>
            </div>
        </div>
        <div class="email-footer">
            &copy; {{ now()->year }} {{ config('app.name') }} — diskon satu kali untuk akun {{ $customer->email }}.
        </div>
    </div>
</body>

</html>
