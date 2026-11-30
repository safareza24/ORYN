<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaturan Kerja | ORYN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #14213d; --muted: #5f6b85; --line: #d9dfec;
            --surface: #ffffff; --page: #eef1f8; --brand: #2f4fd8;
            --brand-dark: #243cae; --panel: #1b2a6b; --danger: #c0392b;
            --soft: #e6ebfb;
        }
        * { box-sizing: border-box; margin: 0; }
        body { font-family: "Plus Jakarta Sans", system-ui, sans-serif; color: var(--ink); background: var(--page); min-height: 100vh; display: grid; place-items: center; padding: 24px; }
        .card { display: grid; grid-template-columns: 1fr 1.25fr; width: 100%; max-width: 940px; background: var(--surface); border-radius: 20px; overflow: hidden; box-shadow: 0 20px 50px rgba(20, 33, 61, .12); }
        .side { background: var(--panel); color: #fff; padding: 48px 40px; display: flex; flex-direction: column; justify-content: space-between; }
        .logo { font-size: 28px; font-weight: 800; letter-spacing: .08em; }
        .side h2 { font-size: 26px; line-height: 1.3; font-weight: 600; margin-bottom: 12px; }
        .side p { color: #b9c3ee; line-height: 1.6; font-size: 15px; }
        .form { padding: 40px; }
        .step { display: inline-block; background: var(--soft); color: var(--brand-dark); font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 999px; margin-bottom: 10px; }
        .form h1 { font-size: 26px; font-weight: 800; margin-bottom: 6px; }
        .form .sub { color: var(--muted); font-size: 15px; margin-bottom: 24px; }
        label, .lbl { display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; }
        .field { margin-bottom: 18px; }
        .hint { color: var(--muted); font-size: 12px; margin-top: 6px; line-height: 1.5; }
        input[type="number"], input[type="time"] { width: 100%; padding: 12px 14px; font: inherit; border: 1px solid var(--line); border-radius: 10px; background: #fff; color: var(--ink); }
        input:focus-visible, button:focus-visible, a:focus-visible { outline: 3px solid rgba(47, 79, 216, .35); outline-offset: 2px; border-color: var(--brand); }
        .has-error input { border-color: var(--danger); }
        .error { color: var(--danger); font-size: 13px; margin-top: 6px; }
        .unit { display: flex; align-items: center; gap: 10px; }
        .unit input { max-width: 140px; }
        .unit span { color: var(--muted); font-size: 14px; }
        .two { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .days { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 6px; }
        .day { position: relative; margin: 0; }
        .day input { position: absolute; opacity: 0; inset: 0; cursor: pointer; }
        .day span { display: block; text-align: center; padding: 11px 0; border: 1px solid var(--line); border-radius: 10px; font-size: 13px; font-weight: 600; color: var(--muted); }
        .day input:checked + span { background: #fdecea; color: var(--danger); border-color: #f3b8b1; }
        .day input:focus-visible + span { outline: 3px solid rgba(47, 79, 216, .35); outline-offset: 2px; }
        .info { background: var(--page); border-radius: 12px; padding: 12px 14px; font-size: 13px; color: var(--ink); margin-bottom: 18px; line-height: 1.5; }
        .info.bad { background: #fdecea; color: var(--danger); }
        .btn { width: 100%; padding: 13px; border: 0; border-radius: 10px; background: var(--brand); color: #fff; font: inherit; font-weight: 600; font-size: 15px; cursor: pointer; transition: background .15s; }
        .btn:hover { background: var(--brand-dark); }
        .back { display: block; text-align: center; margin-top: 16px; font-size: 14px; color: var(--brand); text-decoration: none; font-weight: 600; }
        .back:hover { text-decoration: underline; }
        @media (max-width: 760px) {
            .card { grid-template-columns: 1fr; }
            .side { padding: 28px; }
            .side h2, .side p { display: none; }
            .form { padding: 32px 24px; }
        }
        @media (prefers-reduced-motion: reduce) { .btn { transition: none; } }
    </style>
</head>
<body>
    <main class="card">
        <aside class="side">
            <div class="logo">ORYN</div>
            <div>
                <h2>Atur ritme kerjamu.</h2>
                <p>Data ini dipakai untuk menjaga jadwalmu tetap seimbang dan memberi peringatan kalau kegiatan dalam satu hari terlalu padat.</p>
            </div>
        </aside>

        <section class="form">
            @if ($isNew)
                <span class="step">Langkah 2 dari 2</span>
            @endif
            <h1>Pengaturan kerja</h1>
            <p class="sub">Isi kapasitas, waktu aktif, dan hari liburmu.</p>

            <form method="POST" action="{{ route('pengaturan.simpan') }}" id="setForm" novalidate>
                @csrf

                <div class="field @error('weekly_capacity') has-error @enderror">
                    <label for="cap">Kapasitas kerja per minggu</label>
                    <div class="unit">
                        <input type="number" id="cap" name="weekly_capacity" min="1" max="168" step="1"
                               value="{{ old('weekly_capacity', $user->weekly_capacity ?? 40) }}" required>
                        <span>jam / minggu</span>
                    </div>
                    <p class="hint">Batas maksimal waktu kerjamu dalam seminggu.</p>
                    @error('weekly_capacity')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field @error('active_start') has-error @enderror @error('active_end') has-error @enderror">
                    <span class="lbl">Waktu aktif harian</span>
                    <div class="two">
                        <input type="time" id="st" name="active_start" aria-label="Jam mulai aktif"
                               value="{{ old('active_start', substr($user->active_start ?? '08:00', 0, 5)) }}" required>
                        <input type="time" id="en" name="active_end" aria-label="Jam selesai aktif"
                               value="{{ old('active_end', substr($user->active_end ?? '17:00', 0, 5)) }}" required>
                    </div>
                    <p class="hint">Rentang jam saat kamu biasa bekerja, dari jam mulai sampai jam selesai.</p>
                    @error('active_start')
                        <div class="error">{{ $message }}</div>
                    @enderror
                    @error('active_end')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field @error('days_off') has-error @enderror">
                    <span class="lbl">Hari libur mingguan</span>
                    <div class="days">
                        @foreach ([1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'] as $num => $nama)
                            <label class="day">
                                <input type="checkbox" name="days_off[]" value="{{ $num }}" {{ in_array($num, $daysOff) ? 'checked' : '' }}>
                                <span>{{ $nama }}</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="hint">Centang hari yang menjadi hari liburmu.</p>
                    @error('days_off')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="info" id="info" aria-live="polite"></div>

                <button type="submit" class="btn">{{ $isNew ? 'Simpan dan mulai' : 'Simpan pengaturan' }}</button>
            </form>

            @unless ($isNew)
                <a class="back" href="{{ route('kalender') }}">Kembali ke kalender</a>
            @endunless
        </section>
    </main>

    <script>
        const cap = document.getElementById('cap');
        const st = document.getElementById('st');
        const en = document.getElementById('en');
        const info = document.getElementById('info');
        const boxes = document.querySelectorAll('input[name="days_off[]"]');

        const toMin = (v) => { const [h, m] = v.split(':').map(Number); return h * 60 + m; };

        function hitung() {
            const off = [...boxes].filter((b) => b.checked).length;
            const work = 7 - off;
            const win = (st.value && en.value) ? (toMin(en.value) - toMin(st.value)) / 60 : 0;
            const c = parseFloat(cap.value) || 0;
            return { work, win, c, max: work * win };
        }

        // Ringkasan langsung yang diperbarui setiap kali isian berubah
        function tampil() {
            const r = hitung();
            let bad = false;
            if (r.work === 0) {
                info.textContent = 'Minimal satu hari harus menjadi hari kerja.';
                bad = true;
            } else if (r.win <= 0) {
                info.textContent = 'Jam selesai harus lebih besar dari jam mulai.';
                bad = true;
            } else {
                info.textContent = r.work + ' hari kerja, rata-rata ' + (r.c / r.work).toFixed(1)
                    + ' jam per hari, waktu aktif ' + r.win.toFixed(1) + ' jam per hari.';
                if (r.c > r.max) {
                    info.textContent += ' Kapasitas melebihi total waktu aktif (maks. ' + r.max.toFixed(1) + ' jam).';
                    bad = true;
                }
            }
            info.classList.toggle('bad', bad);
        }

        [cap, st, en, ...boxes].forEach((el) => {
            el.addEventListener('input', tampil);
            el.addEventListener('change', tampil);
        });
        tampil();

        // Validasi awal di browser
        document.getElementById('setForm').addEventListener('submit', (e) => {
            const r = hitung();
            if (!(r.c >= 1)) {
                e.preventDefault();
                alert('Isi kapasitas kerja minimal 1 jam per minggu.');
            } else if (r.work === 0 || r.win <= 0 || r.c > r.max) {
                e.preventDefault();
                alert(info.textContent);
            }
        });
    </script>
</body>
</html>
