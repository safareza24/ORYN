<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar | ORYN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #14213d; --muted: #5f6b85; --line: #d9dfec;
            --surface: #ffffff; --page: #eef1f8; --brand: #2f4fd8;
            --brand-dark: #243cae; --panel: #1b2a6b; --danger: #c0392b;
        }
        * { box-sizing: border-box; margin: 0; }
        body { font-family: "Plus Jakarta Sans", system-ui, sans-serif; color: var(--ink); background: var(--page); min-height: 100vh; display: grid; place-items: center; padding: 24px; }
        .card { display: grid; grid-template-columns: 1fr 1fr; width: 100%; max-width: 880px; background: var(--surface); border-radius: 20px; overflow: hidden; box-shadow: 0 20px 50px rgba(20, 33, 61, .12); }
        .side { background: var(--panel); color: #fff; padding: 48px 40px; display: flex; flex-direction: column; justify-content: space-between; }
        .logo { font-size: 28px; font-weight: 800; letter-spacing: .08em; }
        .side h2 { font-size: 26px; line-height: 1.3; font-weight: 600; margin-bottom: 12px; }
        .side p { color: #b9c3ee; line-height: 1.6; font-size: 15px; }
        .form { padding: 40px; }
        .form h1 { font-size: 26px; font-weight: 800; margin-bottom: 6px; }
        .form .sub { color: var(--muted); font-size: 15px; margin-bottom: 24px; }
        label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; }
        .field { margin-bottom: 16px; }
        input[type="email"], input[type="password"], input[type="text"] { width: 100%; padding: 12px 14px; font: inherit; border: 1px solid var(--line); border-radius: 10px; background: #fff; color: var(--ink); }
        input:focus-visible, button:focus-visible, a:focus-visible { outline: 3px solid rgba(47, 79, 216, .35); outline-offset: 2px; border-color: var(--brand); }
        .has-error input { border-color: var(--danger); }
        .error { color: var(--danger); font-size: 13px; margin-top: 6px; }
        .hint { color: var(--muted); font-size: 12px; margin-top: 6px; }
        .pw { position: relative; }
        .pw button { position: absolute; right: 8px; top: 50%; transform: translateY(-50%); background: none; border: 0; color: var(--brand); font: inherit; font-size: 13px; font-weight: 600; cursor: pointer; padding: 6px 8px; }
        a { color: var(--brand); text-decoration: none; font-weight: 600; }
        a:hover { text-decoration: underline; }
        .btn { width: 100%; padding: 13px; border: 0; border-radius: 10px; background: var(--brand); color: #fff; font: inherit; font-weight: 600; font-size: 15px; cursor: pointer; margin-top: 4px; transition: background .15s; }
        .btn:hover { background: var(--brand-dark); }
        .foot { text-align: center; margin-top: 20px; font-size: 14px; color: var(--muted); }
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
                <h2>Mulai atur jadwalmu.</h2>
                <p>Buat akun untuk menyimpan kegiatan dan melihatnya di kalender bulanan maupun mingguan.</p>
            </div>
        </aside>

        <section class="form">
            <h1>Buat akun</h1>
            <p class="sub">Isi data di bawah untuk mendaftar.</p>

            <form method="POST" action="{{ route('register.post') }}" id="regForm" novalidate>
                @csrf

                <div class="field @error('name') has-error @enderror">
                    <label for="name">Nama</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           placeholder="Nama lengkap" autocomplete="name" maxlength="100" required autofocus>
                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field @error('email') has-error @enderror">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           placeholder="nama@email.com" autocomplete="email" required>
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field @error('password') has-error @enderror">
                    <label for="password">Kata sandi</label>
                    <div class="pw">
                        <input type="password" id="password" name="password"
                               placeholder="Minimal 8 karakter" autocomplete="new-password" required>
                        <button type="button" class="toggle" data-target="password" aria-label="Tampilkan kata sandi">Lihat</button>
                    </div>
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Ulangi kata sandi</label>
                    <div class="pw">
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="Ketik ulang kata sandi" autocomplete="new-password" required>
                        <button type="button" class="toggle" data-target="password_confirmation" aria-label="Tampilkan kata sandi">Lihat</button>
                    </div>
                    <div class="error" id="matchMsg" hidden>Kata sandi tidak sama.</div>
                </div>

                <button type="submit" class="btn">Daftar</button>
            </form>

            <p class="foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </section>
    </main>

    <script>
        // Tombol lihat/sembunyikan untuk kedua kolom kata sandi
        document.querySelectorAll('.toggle').forEach((btn) => {
            btn.addEventListener('click', () => {
                const input = document.getElementById(btn.dataset.target);
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.textContent = show ? 'Sembunyi' : 'Lihat';
                btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        });

        const pw = document.getElementById('password');
        const confirmPw = document.getElementById('password_confirmation');
        const matchMsg = document.getElementById('matchMsg');

        // Beri tahu langsung kalau pengulangan kata sandi belum sama
        function checkMatch() {
            matchMsg.hidden = !confirmPw.value || pw.value === confirmPw.value;
        }
        pw.addEventListener('input', checkMatch);
        confirmPw.addEventListener('input', checkMatch);

        // Validasi awal di browser (validasi sebenarnya tetap di PHP)
        document.getElementById('regForm').addEventListener('submit', (e) => {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();

            if (!name) {
                e.preventDefault();
                alert('Nama wajib diisi.');
                return;
            }
            if (!email.includes('@')) {
                e.preventDefault();
                alert('Format email tidak valid.');
                return;
            }
            if (pw.value.length < 8) {
                e.preventDefault();
                alert('Kata sandi minimal 8 karakter.');
                return;
            }
            if (pw.value !== confirmPw.value) {
                e.preventDefault();
                matchMsg.hidden = false;
                alert('Kata sandi dan pengulangannya tidak sama.');
            }
        });
    </script>
</body>
</html>