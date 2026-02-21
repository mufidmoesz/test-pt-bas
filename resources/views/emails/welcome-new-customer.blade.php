<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Selamat Datang</title>
    <style>
        body {
            background-color: #f3f6f9;
            font-family: 'Roboto', Arial, sans-serif;
            color: #344054;
            margin: 0;
            padding: 24px;
        }

        .email-shell {
            max-width: 640px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 16px 45px rgba(5, 78, 255, 0.08);
        }

        .email-header {
            background: linear-gradient(135deg, #405189, #0ab39c);
            padding: 32px 24px;
            text-align: center;
            color: #ffffff;
        }

        .email-body {
            padding: 32px 24px 24px;
            line-height: 1.6;
        }

        .email-body h1 {
            font-size: 24px;
            margin: 0 0 16px;
            color: #101828;
        }

        .email-body p {
            margin: 0 0 16px;
        }

        .promo-card {
            background-color: #f5f9ff;
            border: 1px dashed #6576ff;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin-bottom: 24px;
        }

        .promo-code {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #405189;
            margin: 8px 0 0;
        }

        .cta-btn {
            display: inline-block;
            padding: 14px 28px;
            border-radius: 999px;
            background-color: #0ab39c;
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            margin-top: 8px;
        }

        .email-footer {
            padding: 16px 24px 32px;
            text-align: center;
            font-size: 12px;
            color: #98a2b3;
        }
    </style>
</head>

<body>
    <div class="email-shell">
        <div class="email-header">
            <h2>Selamat datang di {{ config('app.name', 'toko kami') }}</h2>
        </div>
        <div class="email-body">
            <h1>Halo {{ $customer->name }},</h1>
            <p>Halo, selamat datang di toko kami.</p>
            <p>Temukan berbagai penawaran menarik dengan dengan banyak potongan harga.</p>
            <p>Khusus buat kamu gunakan kode promo berikut untuk mendapatkan potongan 10%.</p>

            <div class="promo-card">
                <span>Kode promo spesial Anda</span>
                <div class="promo-code">{{ $promoCode }}</div>
            </div>

            <p>Kami sudah menyiapkan beragam pilihan produk terbaik. Klik tombol di bawah ini untuk mulai
                berbelanja.</p>

            <p style="text-align: center;">
                <a href="{{ $storeUrl }}" class="cta-btn">Eksplor Toko Sekarang</a>
            </p>
        </div>
        <div class="email-footer">
            &copy; {{ now()->year }} {{ config('app.name') }} &middot; Promo berlaku satu kali untuk akun {{ $customer->email }}.
        </div>
    </div>
</body>

</html>
