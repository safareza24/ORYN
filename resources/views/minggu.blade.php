<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mingguan | ORYN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #14213d; --muted: #5f6b85; --line: #d9dfec;
            --surface: #fff; --page: #eef1f8; --brand: #2f4fd8;
            --brand-dark: #243cae; --panel: #1b2a6b; --danger: #c0392b;
            --soft: #e6ebfb; --hh: 56px; --gut: 56px;
        }
        * { box-sizing: border-box; margin: 0; }
        body { font-family: "Plus Jakarta Sans", system-ui, sans-serif; color: var(--ink); background: var(--page); min-height: 100vh; }
        .top { background: var(--panel); color: #fff; padding: 14px 28px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 22px; font-weight: 800; letter-spacing: .08em; }
        .who { display: flex; gap: 16px; align-items: center; font-size: 14px; }
        .who form { display: inline; }
        .link { background: none; border: 0; color: #b9c3ee; font: inherit; cursor: pointer; text-decoration: underline; }
        .wrap { max-width: 1180px; margin: 0 auto; padding: 28px 20px 48px; }
        .bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; }
        .nav { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .nav h1 { font-size: 22px; font-weight: 800; min-width: 200px; text-align: center; }
        .icon { width: 36px; height: 36px; display: grid; place-items: center; border-radius: 10px; background: var(--surface); border: 1px solid var(--line); color: var(--ink); text-decoration: none; font-size: 20px; }
        .icon:hover { background: var(--soft); }
        .tlink { font-size: 14px; font-weight: 600; color: var(--brand); text-decoration: none; margin-left: 6px; }
        .btn { padding: 11px 18px; border: 0; border-radius: 10px; background: var(--brand); color: #fff; font: inherit; font-weight: 600; font-size: 14px; cursor: pointer; }
        .btn:hover { background: var(--brand-dark); }
        .btn.ghost { background: transparent; color: var(--muted); }
        .btn.ghost:hover { background: var(--soft); }
        .alert { background: #fdecea; color: var(--danger); padding: 12px 14px; border-radius: 10px; margin-bottom: 14px; font-size: 14px; }

        .cal { background: var(--surface); border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(20, 33, 61, .08); }
        .row { display: grid; grid-template-columns: var(--gut) repeat(7, minmax(0, 1fr)); }
        .dh { padding: 10px 4px; text-align: center; border-left: 1px solid var(--line); border-bottom: 1px solid var(--line); }
        .dh small { display: block; font-size: 12px; font-weight: 600; color: var(--muted); }
        .dh b { display: inline-grid; place-items: center; width: 32px; height: 32px; font-size: 16px; border-radius: 50%; margin-top: 2px; }
        .dh.now b { background: var(--brand); color: #fff; }
        .gutlabel { font-size: 11px; color: var(--muted); display: grid; place-items: center; border-bottom: 1px solid var(--line); text-align: center; }
        .ad { border-left: 1px solid var(--line); border-bottom: 1px solid var(--line); padding: 4px; min-height: 34px; }
        .ad div { background: var(--soft); color: var(--brand-dark); border-radius: 6px; padding: 3px 7px; font-size: 12px; font-weight: 500; margin-bottom: 3px; display: flex; justify-content: space-between; gap: 4px; }
        .ad span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

        .scroll { max-height: 620px; overflow-y: auto; }
        .sticky { position: sticky; top: 0; z-index: 3; background: var(--surface); }
        .body { display: grid; grid-template-columns: var(--gut) repeat(7, minmax(0, 1fr)); }
        .times div { height: var(--hh); font-size: 11px; color: var(--muted); text-align: right; padding: 0 8px; transform: translateY(-7px); }
        .times div:first-child { visibility: hidden; }
        .col { position: relative; height: calc(var(--hh) * 24); border-left: 1px solid var(--line); cursor: pointer;
               background-image: repeating-linear-gradient(to bottom, transparent 0, transparent calc(var(--hh) - 1px), var(--line) calc(var(--hh) - 1px), var(--line) var(--hh)); }
        .col:hover { background-color: #f9fafe; }
        .tev { position: absolute; background: var(--soft); border-left: 4px solid var(--brand); color: var(--brand-dark); border-radius: 6px; padding: 3px 6px; font-size: 12px; overflow: hidden; cursor: default; }
        .tev b { display: block; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; padding-right: 14px; }
        .tev span { font-size: 11px; opacity: .8; }
        .tev form { position: absolute; top: 1px; right: 2px; }
        .tev button, .ad button { background: none; border: 0; color: var(--brand-dark); font-size: 15px; line-height: 1; cursor: pointer; padding: 0 3px; border-radius: 4px; }
        .tev button:hover, .ad button:hover { background: #fff; color: var(--danger); }
        .ad form { display: contents; }
        .tick { width: 14px; height: 14px; margin: 0; cursor: pointer; accent-color: var(--brand); flex-shrink: 0; }
        .done-form { display: flex; }
        .tev b { padding-right: 36px; }
        .tev .done-form { position: absolute; top: 3px; right: 20px; }
        .tev.is-done { opacity: .65; }
        .tev.is-done b, .ad div.is-done span { text-decoration: line-through; }
        .tev.is-overdue { background: #fdecea; border-left-color: var(--danger); color: var(--danger); }
        .tev.is-overdue button { color: var(--danger); }
        .ad div { align-items: center; }
        .ad div span { flex: 1; min-width: 0; }
        .ad div.is-overdue { background: #fdecea; color: var(--danger); }
        .od { font-style: normal; font-size: 10px; font-weight: 800; background: var(--danger); color: #fff; border-radius: 4px; padding: 1px 5px; flex-shrink: 0; }
        .nowline { position: absolute; left: 0; right: 0; height: 2px; background: var(--danger); z-index: 2; pointer-events: none; }
        .nowline::before { content: ""; position: absolute; left: -5px; top: -4px; width: 10px; height: 10px; border-radius: 50%; background: var(--danger); }

        dialog { border: 0; border-radius: 16px; padding: 28px; width: min(420px, 92vw); box-shadow: 0 20px 60px rgba(20, 33, 61, .3); }
        dialog::backdrop { background: rgba(20, 33, 61, .45); }
        dialog h2 { font-size: 20px; margin-bottom: 16px; }
        dialog label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 14px; }
        dialog input, dialog textarea { width: 100%; margin-top: 6px; padding: 11px 12px; font: inherit; font-weight: 400; border: 1px solid var(--line); border-radius: 10px; color: var(--ink); }
        dialog textarea { resize: vertical; min-height: 64px; }
        .two { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .warn { background: #fff6e5; border: 1px solid #f0c36d; color: #7a4b00; border-radius: 12px; padding: 12px 14px; margin-bottom: 16px; font-size: 14px; }
        .warn ul { margin: 6px 0 8px 18px; }
        .warn p { margin-bottom: 10px; }
        .btn.warnbtn { background: #c77d00; padding: 9px 14px; }
        .btn.warnbtn:hover { background: #a56500; }
        .actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 6px; }
        input:focus-visible, textarea:focus-visible, button:focus-visible, a:focus-visible { outline: 3px solid rgba(47, 79, 216, .35); outline-offset: 2px; }

        @media (max-width: 760px) {
            :root { --gut: 40px; }
            .top { padding: 12px 16px; }
            .wrap { padding: 20px 8px 40px; }
            .nav h1 { font-size: 17px; min-width: 150px; }
            .dh b { width: 26px; height: 26px; font-size: 13px; }
            .tev { font-size: 10px; padding: 2px 3px 2px 4px; }
            .tev span { display: none; }
        }
    </style>
</head>
<body>
    <header class="top">
        <div class="logo">ORYN</div>
        <div class="who">
            <span>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="link">Keluar</button>
            </form>
        </div>
    </header>

    <main class="wrap">
        <div class="bar">
            <div class="nav">
                <a class="icon" href="{{ route('minggu', ['minggu' => $prev]) }}" aria-label="Minggu sebelumnya">&#8249;</a>
                <h1>{{ $title }}</h1>
                <a class="icon" href="{{ route('minggu', ['minggu' => $next]) }}" aria-label="Minggu berikutnya">&#8250;</a>
                <a class="tlink" href="{{ route('minggu') }}">Minggu ini</a>
                <a class="tlink" href="{{ route('kalender') }}">Tampilan bulanan</a>
            </div>
            <button class="btn" id="openAdd" type="button">+ Tambah kegiatan</button>
        </div>

        @if ($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif

        <div class="cal">
          <div class="scroll" id="scroll">
            <div class="sticky">
            {{-- Baris judul: hari dan tanggal (sumbu X) --}}
            <div class="row">
                <div class="gutlabel"></div>
                @foreach ($days as $day)
                    <div class="dh {{ $day->isToday() ? 'now' : '' }}" data-date="{{ $day->toDateString() }}">
                        <small>{{ ['Min','Sen','Sel','Rab','Kam','Jum','Sab'][$day->dayOfWeek] }}</small>
                        <b>{{ $day->day }}</b>
                    </div>
                @endforeach
            </div>

            {{-- Baris kegiatan tanpa jam --}}
            <div class="row">
                <div class="gutlabel">Seharian</div>
                @foreach ($days as $day)
                    <div class="ad">
                        @foreach ($allDay[$day->toDateString()] ?? [] as $e)
                            <div class="{{ $e->is_done ? 'is-done' : '' }} {{ $e->is_overdue ? 'is-overdue' : '' }}" title="{{ $e->description }}">
                                <form method="POST" action="{{ route('kalender.selesai', $e) }}" class="done-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="checkbox" class="tick" {{ $e->is_done ? 'checked' : '' }} aria-label="Tandai selesai">
                                </form>
                                <span>{{ $e->title }}</span>
                                @if ($e->is_overdue)
                                    <em class="od">Overdue</em>
                                @endif
                                <form method="POST" action="{{ route('kalender.hapus', $e) }}" class="del">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Hapus kegiatan">&times;</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>

            </div>

            {{-- Grid jam (sumbu Y) --}}
                <div class="body">
                    <div class="times">
                        @for ($h = 0; $h < 24; $h++)
                            <div>{{ sprintf('%02d:00', $h) }}</div>
                        @endfor
                    </div>

                    @foreach ($days as $day)
                        @php $key = $day->toDateString(); @endphp
                        <div class="col" data-date="{{ $key }}">
                            @foreach ($timed[$key] ?? [] as $e)
                                @php $endMin = $e->start_min + $e->dur_min; @endphp
                                <div class="tev {{ $e->is_done ? 'is-done' : '' }} {{ $e->is_overdue ? 'is-overdue' : '' }}"
                                     title="{{ $e->description }}"
                                     style="top: calc(var(--hh) * {{ $e->start_min / 60 }});
                                            height: calc(var(--hh) * {{ $e->dur_min / 60 }} - 2px);
                                            left: calc(100% / {{ $e->lanes }} * {{ $e->lane }});
                                            width: calc(100% / {{ $e->lanes }} - 3px);">
                                    <form method="POST" action="{{ route('kalender.selesai', $e) }}" class="done-form">
                                        @csrf
                                        @method('PATCH')
                                        <input type="checkbox" class="tick" {{ $e->is_done ? 'checked' : '' }} aria-label="Tandai selesai">
                                    </form>
                                    <b>{{ $e->title }}</b>
                                    <span>{{ substr($e->time, 0, 5) }} – {{ sprintf('%02d:%02d', intdiv($endMin, 60), $endMin % 60) }}</span>
                                    @if ($e->is_overdue)
                                        <em class="od">Overdue</em>
                                    @endif
                                    <form method="POST" action="{{ route('kalender.hapus', $e) }}" class="del">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" aria-label="Hapus kegiatan">&times;</button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </main>

    <dialog id="dlg">
        <form method="POST" action="{{ route('kalender.simpan') }}">
            @csrf
            <input type="hidden" name="dari" value="minggu">
            <h2>Tambah kegiatan</h2>
            <input type="hidden" name="lanjut" value="0">
            @if (session('peringatan'))
                <div class="warn" role="alert">
                    <b>&#9888; Ada hal yang perlu kamu perhatikan</b>
                    <ul>
                        @foreach (session('peringatan') as $msg)
                            <li>{{ $msg }}</li>
                        @endforeach
                    </ul>
                    <p>Apakah tetap ingin menyimpan kegiatan baru ini?</p>
                    <button type="button" class="btn warnbtn" id="forceBtn">Tetap simpan</button>
                </div>
            @endif
            <label>Judul
                <input type="text" name="title" maxlength="100" value="{{ old('title') }}" required>
            </label>
            <label>Tanggal
                <input type="date" name="date" id="dateInput" value="{{ old('date') }}" required>
            </label>
            <div class="two">
                <label>Jam mulai
                    <input type="time" name="time" id="timeInput" value="{{ old('time') }}">
                </label>
                <label>Jam selesai
                    <input type="time" name="end_time" id="endInput" value="{{ old('end_time') }}">
                </label>
            </div>
            <label>Catatan (opsional)
                <textarea name="description" maxlength="500">{{ old('description') }}</textarea>
            </label>
            <div class="actions">
                <button type="button" class="btn ghost" id="cancel">Batal</button>
                <button type="submit" class="btn">Simpan</button>
            </div>
        </form>
    </dialog>

    <script>
        const dlg = document.getElementById('dlg');
        const dateInput = document.getElementById('dateInput');
        const timeInput = document.getElementById('timeInput');
        const endInput = document.getElementById('endInput');
        const pad = (n) => String(n).padStart(2, '0');
        const toHHMM = (m) => pad(Math.floor(m / 60)) + ':' + pad(m % 60);

        // Gulir otomatis ke jam 07:00
        const scroller = document.getElementById('scroll');
        const firstCol = document.querySelector('.col');
        scroller.scrollTop = (firstCol.offsetHeight / 24) * 7;

        // Garis waktu "sekarang" memakai jam browser
        const today = new Date().toLocaleDateString('sv-SE');
        const todayCol = document.querySelector('.col[data-date="' + today + '"]');
        if (todayCol) {
            const now = new Date();
            const line = document.createElement('div');
            line.className = 'nowline';
            line.style.top = ((now.getHours() * 60 + now.getMinutes()) / 1440 * 100) + '%';
            todayCol.appendChild(line);
        }

        // Klik area kosong: tanggal dan jam terisi otomatis
        document.querySelectorAll('.col').forEach((col) => {
            col.addEventListener('click', (e) => {
                if (e.target.closest('.tev')) return;
                const y = e.clientY - col.getBoundingClientRect().top;
                const start = Math.floor((y / col.offsetHeight) * 48) * 30;
                dateInput.value = col.dataset.date;
                timeInput.value = toHHMM(start);
                endInput.value = start + 60 >= 1440 ? '23:59' : toHHMM(start + 60);
                dlg.showModal();
            });
        });

        document.getElementById('openAdd').addEventListener('click', () => {
            if (!dateInput.value) dateInput.value = today;
            dlg.showModal();
        });
        document.getElementById('cancel').addEventListener('click', () => dlg.close());

        // Validasi awal di browser
        document.querySelector('#dlg form').addEventListener('submit', (e) => {
            if (endInput.value && (!timeInput.value || endInput.value <= timeInput.value)) {
                e.preventDefault();
                alert('Jam selesai harus lebih besar dari jam mulai.');
            }
        });

        // Centang = tandai selesai (dicentang lagi = kembali belum selesai)
        document.querySelectorAll('.done-form .tick').forEach((c) => {
            c.addEventListener('change', () => c.form.submit());
        });

        document.querySelectorAll('.del').forEach((f) => {
            f.addEventListener('submit', (e) => {
                if (!confirm('Hapus kegiatan ini?')) e.preventDefault();
            });
        });

        // Konfirmasi: tetap simpan walaupun jadwalnya bentrok
        const forceBtn = document.getElementById('forceBtn');
        if (forceBtn) {
            forceBtn.addEventListener('click', () => {
                const f = dlg.querySelector('form');
                f.querySelector('input[name="lanjut"]').value = '1';
                f.requestSubmit();
            });
        }

        @if ($errors->any() || session('peringatan'))
            dlg.showModal();
        @endif
    </script>
</body>
</html>
