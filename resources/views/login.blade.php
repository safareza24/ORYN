<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | ORYN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #14213d;
            --muted: #5f6b85;
            --line: #d9dfec;
            --surface: #ffffff;
            --page: #eef1f8;
            --brand: #2f4fd8;
            --brand-dark: #243cae;
            --panel: #1b2a6b;
            --danger: #c0392b;
        }
        * { box-sizing: border-box; margin: 0; }
        body {
            font-family: "Plus Jakarta Sans", system-ui, sans-serif;
            color: var(--ink);
            background: var(--page);
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
        }
        .card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            max-width: 880px;
            background: var(--surface);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(20, 33, 61, .12);
        }
        .side {
            background: var(--panel);
            color: #fff;
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .logo { font-size: 28px; font-weight: 800; letter-spacing: .08em; }
        .side h2 { font-size: 26px; line-height: 1.3; font-weight: 600; margin-bottom: 12px; }
        .side p { color: #b9c3ee; line-height: 1.6; font-size: 15px; }
        .form { padding: 48px 40px; }
        .form h1 { font-size: 26px; font-weight: 800; margin-bottom: 6px; }
        .form .sub { color: var(--muted); font-size: 15px; margin-bottom: 28px; }
        label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; }
        .field { margin-bottom: 18px; }
        input[type="email"], input[type="password"], input[type="text"] {
            width: 100%;
            padding: 12px 14px;
            font: inherit;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #fff;
            color: var(--ink);
        }
        input:focus-visible, button:focus-visible, a:focus-visible {
            outline: 3px solid rgba(47, 79, 216, .35);
            outline-offset: 2px;
            border-color: var(--brand);
        }
        .has-error input { border-color: var(--danger); }
        .error { color: var(--danger); font-size: 13px; margin-top: 6px; }
        .pw { position: relative; }
        .pw button {
            position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
            background: none; border: 0; color: var(--brand); font: inherit;
            font-size: 13px; font-weight: 600; cursor: pointer; padding: 6px 8px;
        }
        .row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; font-size: 14px; }
        .row label { display: flex; align-items: center; gap: 8px; margin: 0; font-weight: 500; }
        a { color: var(--brand); text-decoration: none; font-weight: 600; }
        a:hover { text-decoration: underline; }
        .btn {
            width: 100%; padding: 13px; border: 0; border-radius: 10px;
            background: var(--brand); color: #fff; font: inherit; font-weight: 600;
            font-size: 15px; cursor: pointer; transition: background .15s;
        }
        .btn:hover { background: var(--brand-dark); }
        .foot { text-align: center; margin-top: 22px; font-size: 14px; color: var(--muted); }
        @media (max-width: 720px) {
            .card { grid-template-columns: 1fr; }
            .side { padding: 28px; }
            .side h2, .side p { display: none; }
            .form { padding: 32px 28px; }
        }
        @media (prefers-reduced-motion: reduce) { .btn { transition: none; } }
    </style>
</head>
<body>
    <main class="card">
        <aside class="side">
            <div class="logo">ORYN</div>
            <div>
                <h2>Selamat datang kembali.</h2>
                <p>Masuk untuk melanjutkan dan mengelola akunmu.</p>
            </div>
        </aside>

        <section class="form">
            <h1>Masuk</h1>
            <p class="sub">Isi email dan kata sandi akunmu.</p>

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="field @error('email') has-error @enderror">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           placeholder="nama@email.com" autocomplete="email" required autofocus>
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field @error('password') has-error @enderror">
                    <label for="password">Kata sandi</label>
                    <div class="pw">
                        <input type="password" id="password" name="password"
                               placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                        <button type="button" id="togglePw" aria-label="Tampilkan kata sandi">Lihat</button>
                    </div>
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <label><input type="checkbox" name="remember"> Ingat saya</label>
                    <a href="#">Lupa kata sandi?</a>
                </div>

                <button type="submit" class="btn">Masuk</button>
            </form>

            <p class="foot">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
        </section>
    </main>

    <script>
        const pw = document.getElementById('password');
        const toggle = document.getElementById('togglePw');
        toggle.addEventListener('click', () => {
            const show = pw.type === 'password';
            pw.type = show ? 'text' : 'password';
            toggle.textContent = show ? 'Sembunyi' : 'Lihat';
            toggle.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });

        const form = document.querySelector('form');
        form.addEventListener('submit', (e) => {
            const email = document.getElementById('email').value.trim();

            if (!email.includes('@')) {
                e.preventDefault();
                alert('Format email tidak valid.');
                return;
            }

            if (pw.value.length < 8) {
                e.preventDefault();
                alert('Kata sandi minimal 8 karakter.');
            }
        });
    </script>
</body>
</html>