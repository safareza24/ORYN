<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kalender | ORYN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #14213d; --muted: #5f6b85; --line: #d9dfec;
            --surface: #fff; --page: #eef1f8; --brand: #2f4fd8;
            --brand-dark: #243cae; --panel: #1b2a6b; --danger: #c0392b;
            --soft: #e6ebfb;
        }
        * { box-sizing: border-box; margin: 0; }
        body { font-family: "Plus Jakarta Sans", system-ui, sans-serif; color: var(--ink); background: var(--page); min-height: 100vh; }
        .top { background: var(--panel); color: #fff; padding: 14px 28px; display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 22px; font-weight: 800; letter-spacing: .08em; }
        .who { display: flex; gap: 16px; align-items: center; font-size: 14px; }
        .who form { display: inline; }
        .link { background: none; border: 0; color: #b9c3ee; font: inherit; cursor: pointer; text-decoration: underline; }
        .layout { display: grid; grid-template-columns: minmax(0, 1fr) 320px; gap: 24px; align-items: start; padding: 28px 28px 48px; }
        .side { position: sticky; top: 20px; display: grid; gap: 16px; align-content: start; max-height: calc(100vh - 40px); overflow-y: auto; }
        .box { background: var(--surface); border-radius: 16px; padding: 20px; box-shadow: 0 10px 30px rgba(20, 33, 61, .08); }
        .box h3 { font-size: 15px; font-weight: 800; margin-bottom: 12px; }
        .box h3 small { font-weight: 500; color: var(--muted); font-size: 13px; margin-left: 4px; }
        .profile { display: flex; gap: 14px; align-items: center; margin-bottom: 16px; }
        .avatar { width: 52px; height: 52px; border-radius: 50%; background: var(--brand); color: #fff; display: grid; place-items: center; font-size: 22px; font-weight: 800; flex-shrink: 0; }
        .profile b { display: block; font-size: 16px; }
        .profile span { display: block; font-size: 13px; color: var(--muted); overflow-wrap: anywhere; }
        .stats { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .stat { background: var(--page); border-radius: 12px; padding: 12px; }
        .stat b { display: block; font-size: 22px; font-weight: 800; color: var(--brand); }
        .stat span { font-size: 12px; color: var(--muted); }
        .since { margin-top: 12px; font-size: 12px; color: var(--muted); }
        .list { list-style: none; padding: 0; display: grid; gap: 8px; }
        .item { display: flex; gap: 10px; align-items: center; text-decoration: none; color: inherit; padding: 8px; border-radius: 10px; }
        a.item:hover { background: var(--soft); }
        .chip { white-space: nowrap; min-width: 52px; text-align: center; background: var(--soft); color: var(--brand-dark); border-radius: 8px; padding: 5px 6px; font-size: 12px; font-weight: 600; line-height: 1.3; }
        .item .t { font-size: 14px; font-weight: 600; }
        .item .m { font-size: 12px; color: var(--muted); }
        .meter { height: 10px; background: var(--page); border-radius: 999px; overflow: hidden; margin: 4px 0 10px; }
        .meter i { display: block; height: 100%; background: var(--brand); border-radius: 999px; }
        .meter.over i { background: var(--danger); }
        .overtext { font-size: 13px; font-weight: 600; color: var(--danger); }
        .empty { font-size: 13px; color: var(--muted); }
        .bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 18px; }
        .nav { display: flex; align-items: center; gap: 10px; }
        .nav h1 { font-size: 24px; font-weight: 800; min-width: 170px; text-align: center; }
        .icon { width: 36px; height: 36px; display: grid; place-items: center; border-radius: 10px; background: var(--surface); border: 1px solid var(--line); color: var(--ink); text-decoration: none; font-size: 20px; }
        .icon:hover { background: var(--soft); }
        .today-link { font-size: 14px; font-weight: 600; color: var(--brand); text-decoration: none; margin-left: 6px; }
        .btn { padding: 11px 18px; border: 0; border-radius: 10px; background: var(--brand); color: #fff; font: inherit; font-weight: 600; font-size: 14px; cursor: pointer; }
        .btn:hover { background: var(--brand-dark); }
        .btn.ghost { background: transparent; color: var(--muted); }
        .btn.ghost:hover { background: var(--soft); }
        .alert { background: #fdecea; color: var(--danger); padding: 12px 14px; border-radius: 10px; margin-bottom: 14px; font-size: 14px; }
        .cal { background: var(--surface); border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(20, 33, 61, .08); }
        .grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); }
        .head div { padding: 12px 8px; text-align: center; font-size: 13px; font-weight: 600; color: var(--muted); border-bottom: 1px solid var(--line); }
        .cell { min-height: 108px; padding: 8px; border-right: 1px solid var(--line); border-bottom: 1px solid var(--line); cursor: pointer; }
        .cell:nth-child(7n) { border-right: 0; }
        .cell:hover { background: #f7f9fe; }
        .cell.dim { background: #fafbfe; }
        .cell.dim .num { color: #b4bcd0; }
        .num { display: inline-grid; place-items: center; width: 26px; height: 26px; font-size: 13px; font-weight: 600; border-radius: 50%; margin-bottom: 4px; }
        .cell.now .num { background: var(--brand); color: #fff; }
        .ev { display: flex; justify-content: space-between; align-items: center; gap: 4px; background: var(--soft); color: var(--brand-dark); border-radius: 6px; padding: 3px 4px 3px 7px; font-size: 12px; font-weight: 500; margin-top: 3px; cursor: default; }
        .ev span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .ev form { display: contents; }
        .ev button { background: none; border: 0; color: var(--brand-dark); font-size: 15px; line-height: 1; cursor: pointer; padding: 0 4px; border-radius: 4px; }
        .ev button:hover { background: #fff; color: var(--danger); }
        .ev span { flex: 1; min-width: 0; }
        .tick { width: 14px; height: 14px; margin: 0; cursor: pointer; accent-color: var(--brand); flex-shrink: 0; }
        .done-form { display: flex; }
        .ev.is-done { opacity: .7; }
        .ev.is-done span { text-decoration: line-through; }
        .ev.is-overdue { background: #fdecea; color: var(--danger); }
        .ev.is-overdue button { color: var(--danger); }
        .od { font-style: normal; font-size: 10px; font-weight: 800; background: var(--danger); color: #fff; border-radius: 4px; padding: 1px 5px; flex-shrink: 0; }
        .row2 { display: flex; align-items: center; gap: 6px; }
        .row2 .item { flex: 1; min-width: 0; }
        .struck { text-decoration: line-through; color: var(--muted); }
        .undo { background: none; border: 0; color: var(--brand); font: inherit; font-size: 12px; font-weight: 600; cursor: pointer; padding: 4px 6px; border-radius: 6px; }
        .undo:hover { background: var(--soft); }
        .od-box { border: 1px solid #f3b8b1; }
        .od-box h3 { color: var(--danger); }
        dialog { border: 0; border-radius: 16px; padding: 28px; width: min(420px, 92vw); box-shadow: 0 20px 60px rgba(20, 33, 61, .3); }
        dialog::backdrop { background: rgba(20, 33, 61, .45); }
        dialog h2 { font-size: 20px; margin-bottom: 16px; }
        dialog label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 14px; }
        dialog input, dialog textarea { width: 100%; margin-top: 6px; padding: 11px 12px; font: inherit; font-weight: 400; border: 1px solid var(--line); border-radius: 10px; color: var(--ink); }
        dialog textarea { resize: vertical; min-height: 70px; }
        .two { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .warn { background: #fff6e5; border: 1px solid #f0c36d; color: #7a4b00; border-radius: 12px; padding: 12px 14px; margin-bottom: 16px; font-size: 14px; }
        .warn ul { margin: 6px 0 8px 18px; }
        .warn p { margin-bottom: 10px; }
        .btn.warnbtn { background: #c77d00; padding: 9px 14px; }
        .btn.warnbtn:hover { background: #a56500; }
        .actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 6px; }
        input:focus-visible, textarea:focus-visible, button:focus-visible, a:focus-visible { outline: 3px solid rgba(47, 79, 216, .35); outline-offset: 2px; }
        @media (max-width: 1000px) {
            .layout { grid-template-columns: 1fr; padding: 20px 16px 40px; }
            .side { position: static; max-height: none; overflow: visible; }
        }
        @media (max-width: 720px) {
            .top { padding: 12px 16px; }
            .cell { min-height: 76px; padding: 4px; }
            .ev { font-size: 11px; padding: 2px 3px 2px 5px; }
            .ev .od { display: none; }
            .nav h1 { font-size: 19px; min-width: 130px; }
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

    <main class="layout">
    <section class="main">
        <div class="bar">
            <div class="nav">
                <a class="icon" href="{{ route('kalender', ['bulan' => $prev]) }}" aria-label="Bulan sebelumnya">&#8249;</a>
                <h1>{{ $title }}</h1>
                <a class="icon" href="{{ route('kalender', ['bulan' => $next]) }}" aria-label="Bulan berikutnya">&#8250;</a>
                <a class="today-link" href="{{ route('kalender') }}">Hari ini</a>
                <a class="today-link" href="{{ route('minggu') }}">Tampilan mingguan</a>
            </div>
            <button class="btn" id="openAdd" type="button">+ Tambah kegiatan</button>
        </div>

        @if ($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif

        <div class="cal">
            <div class="grid head">
                @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $h)
                    <div>{{ $h }}</div>
                @endforeach
            </div>

            <div class="grid">
                @foreach ($days as $day)
                    @php $key = $day->toDateString(); @endphp
                    <div class="cell {{ $day->month !== $current->month ? 'dim' : '' }} {{ $day->isToday() ? 'now' : '' }}" data-date="{{ $key }}">
                        <span class="num">{{ $day->day }}</span>
                        @foreach ($events[$key] ?? [] as $e)
                            <div class="ev {{ $e->is_done ? 'is-done' : '' }} {{ $e->is_overdue ? 'is-overdue' : '' }}" title="{{ $e->description }}">
                                <form method="POST" action="{{ route('kalender.selesai', $e) }}" class="done-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="checkbox" class="tick" {{ $e->is_done ? 'checked' : '' }} aria-label="Tandai selesai">
                                </form>
                                <span>{{ $e->time ? substr($e->time, 0, 5) . ($e->end_time ? '–' . substr($e->end_time, 0, 5) : '') . ' ' : '' }}{{ $e->title }}</span>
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
    </section>

    <aside class="side">
        <div class="box">
            <div class="profile">
                <div class="avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <b>{{ auth()->user()->name }}</b>
                    <span>{{ auth()->user()->email }}</span>
                </div>
            </div>
            <div class="stats">
                <div class="stat"><b>{{ $monthCount }}</b><span>Kegiatan bulan ini</span></div>
                <div class="stat"><b>{{ $totalCount }}</b><span>Total kegiatan</span></div>
            </div>
            <p class="since">Bergabung sejak {{ auth()->user()->created_at->locale('id')->translatedFormat('j F Y') }}</p>
            <p class="since">Kapasitas {{ auth()->user()->weekly_capacity }} jam/minggu &middot; aktif {{ substr(auth()->user()->active_start, 0, 5) }}&ndash;{{ substr(auth()->user()->active_end, 0, 5) }}</p>
            <p class="since"><a href="{{ route('pengaturan') }}">Ubah pengaturan kerja</a></p>
        </div>

        @php
            $capMin  = (auth()->user()->weekly_capacity ?? 0) * 60;
            $pct     = $capMin ? min(100, round($weekLoad / $capMin * 100)) : 0;
            $loadJam = rtrim(rtrim(number_format($weekLoad / 60, 1, '.', ''), '0'), '.');
        @endphp
        <div class="box">
            <h3>Beban minggu ini <small>{{ $pct }}%</small></h3>
            <div class="meter {{ $weekLoad > $capMin ? 'over' : '' }}" role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                <i style="width: {{ $pct }}%"></i>
            </div>
            <p class="empty">{{ $loadJam ?: '0' }} dari {{ auth()->user()->weekly_capacity }} jam terjadwal</p>
            @if ($weekLoad > $capMin)
                <p class="overtext">Melebihi kapasitas mingguan</p>
            @endif
        </div>

        @if ($overdue->isNotEmpty())
        <div class="box od-box">
            <h3>Overdue <small>{{ $overdue->count() }} tugas</small></h3>
            <ul class="list">
                @foreach ($overdue->take(8) as $e)
                    <li class="row2">
                        <form method="POST" action="{{ route('kalender.selesai', $e) }}" class="done-form">
                            @csrf
                            @method('PATCH')
                            <input type="checkbox" class="tick" aria-label="Tandai selesai">
                        </form>
                        <a class="item" href="{{ route('minggu', ['minggu' => $e->date->toDateString()]) }}">
                            <div>
                                <div class="t">{{ $e->title }}</div>
                                <div class="m">Deadline {{ $e->deadline->locale('id')->translatedFormat('j M, H:i') }}</div>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
            @if ($overdue->count() > 8)
                <p class="empty">+ {{ $overdue->count() - 8 }} tugas lainnya</p>
            @endif
        </div>
        @endif

        <div class="box">
            <h3>Hari ini <small>{{ now()->locale('id')->translatedFormat('l, j F') }}</small></h3>
            @if ($todayEvents->isNotEmpty())
            <ul class="list">
                @foreach ($todayEvents as $e)
                    <li>
                        <a class="item" href="{{ route('minggu', ['minggu' => $e->date->toDateString()]) }}">
                            <div class="chip">{{ $e->time ? substr($e->time, 0, 5) . ($e->end_time ? ' - ' . substr($e->end_time, 0, 5) : '') : 'Seharian' }}</div>
                            <div class="t {{ $e->is_done ? 'struck' : '' }}">{{ $e->title }}</div>
                            @if ($e->is_overdue)
                                <em class="od">Overdue</em>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
            @else
                <p class="empty">Tidak ada kegiatan hari ini.</p>
            @endif
        </div>

        <div class="box">
            <h3>Akan datang</h3>
            @if ($upcoming->isNotEmpty())
            <ul class="list">
                @foreach ($upcoming as $e)
                    <li>
                        <a class="item" href="{{ route('minggu', ['minggu' => $e->date->toDateString()]) }}">
                            <div class="chip">{{ $e->date->locale('id')->translatedFormat('j M') }}</div>
                            <div>
                                <div class="t">{{ $e->title }}</div>
                                <div class="m">{{ $e->date->locale('id')->translatedFormat('D') }}, {{ $e->time ? substr($e->time, 0, 5) . ($e->end_time ? ' - ' . substr($e->end_time, 0, 5) : '') : 'Seharian' }}</div>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
            @else
                <p class="empty">Belum ada kegiatan mendatang.</p>
            @endif
        </div>

        <div class="box">
            <h3>Selesai minggu ini <small>{{ $doneWeek->count() }}</small></h3>
            @if ($doneWeek->isNotEmpty())
            <ul class="list">
                @foreach ($doneWeek as $e)
                    <li class="row2">
                        <div class="item">
                            <div class="chip">{{ $e->date->locale('id')->translatedFormat('j M') }}</div>
                            <div class="t struck">{{ $e->title }}</div>
                        </div>
                        <form method="POST" action="{{ route('kalender.selesai', $e) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="undo">Batalkan</button>
                        </form>
                    </li>
                @endforeach
            </ul>
            @else
                <p class="empty">Belum ada. Tugas yang selesai dan sudah lewat deadline muncul di sini sampai minggunya berakhir.</p>
            @endif
        </div>
    </aside>
    </main>

    <dialog id="dlg">
        <form method="POST" action="{{ route('kalender.simpan') }}" id="addForm">
            @csrf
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

        // Buka form saat tombol ditekan
        document.getElementById('openAdd').addEventListener('click', () => {
            if (!dateInput.value) dateInput.value = new Date().toLocaleDateString('sv-SE');
            dlg.showModal();
        });

        // Klik kotak tanggal untuk mengisi tanggal otomatis
        document.querySelectorAll('.cell').forEach((cell) => {
            cell.addEventListener('click', (e) => {
                if (e.target.closest('.ev')) return;
                dateInput.value = cell.dataset.date;
                dlg.showModal();
            });
        });

        document.getElementById('cancel').addEventListener('click', () => dlg.close());

        const timeInput = document.getElementById('timeInput');
        const endInput = document.getElementById('endInput');

        // Setelah jam mulai diisi, jam selesai otomatis +1 jam
        timeInput.addEventListener('change', () => {
            if (!timeInput.value || endInput.value) return;
            const [h, m] = timeInput.value.split(':').map(Number);
            endInput.value = h >= 23 ? '23:59' : String(h + 1).padStart(2, '0') + ':' + String(m).padStart(2, '0');
        });

        // Validasi awal di browser
        document.getElementById('addForm').addEventListener('submit', (e) => {
            if (endInput.value && (!timeInput.value || endInput.value <= timeInput.value)) {
                e.preventDefault();
                alert('Jam selesai harus lebih besar dari jam mulai.');
            }
        });

        // Centang = selesai
        document.querySelectorAll('.done-form .tick').forEach((c) => {
            c.addEventListener('change', () => c.form.submit());
        });

        // Konfirmasi sebelum menghapus 
        document.querySelectorAll('.del').forEach((f) => {
            f.addEventListener('submit', (e) => {
                if (!confirm('Hapus kegiatan ini?')) e.preventDefault();
            });
        });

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
