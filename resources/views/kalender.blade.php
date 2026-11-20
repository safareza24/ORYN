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
        .wrap { max-width: 1080px; margin: 0 auto; padding: 28px 20px 48px; }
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
        .cell.now .num { color: #fff !important; }
        .ev { display: flex; justify-content: space-between; align-items: center; gap: 4px; background: var(--soft); color: var(--brand-dark); border-radius: 6px; padding: 3px 4px 3px 7px; font-size: 12px; font-weight: 500; margin-top: 3px; cursor: default; }
        .ev span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .ev form { display: contents; }
        .ev button { background: none; border: 0; color: var(--brand-dark); font-size: 15px; line-height: 1; cursor: pointer; padding: 0 4px; border-radius: 4px; }
        .ev button:hover { background: #fff; color: var(--danger); }
        dialog { border: 0; border-radius: 16px; padding: 28px; width: min(420px, 92vw); box-shadow: 0 20px 60px rgba(20, 33, 61, .3); }
        dialog::backdrop { background: rgba(20, 33, 61, .45); }
        dialog h2 { font-size: 20px; margin-bottom: 16px; }
        dialog label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 14px; }
        dialog input, dialog textarea { width: 100%; margin-top: 6px; padding: 11px 12px; font: inherit; font-weight: 400; border: 1px solid var(--line); border-radius: 10px; color: var(--ink); }
        dialog textarea { resize: vertical; min-height: 70px; }
        .actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 6px; }
        input:focus-visible, textarea:focus-visible, button:focus-visible, a:focus-visible { outline: 3px solid rgba(47, 79, 216, .35); outline-offset: 2px; }
        @media (max-width: 720px) {
            .top { padding: 12px 16px; }
            .cell { min-height: 76px; padding: 4px; }
            .ev { font-size: 11px; padding: 2px 3px 2px 5px; }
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

    <main class="wrap">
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
                        <a class="num" href="{{ route('minggu', ['minggu' => $key]) }}" style="text-decoration:none;color:inherit" title="Lihat minggu ini">{{ $day->day }}</a>
                        @foreach ($events[$key] ?? [] as $e)
                            <div class="ev" title="{{ $e->description }}">
                                <span>{{ $e->time ? substr($e->time, 0, 5) . ' ' : '' }}{{ $e->title }}</span>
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
    </main>

    <dialog id="dlg">
        <form method="POST" action="{{ route('kalender.simpan') }}" id="addForm">
            @csrf
            <h2>Tambah kegiatan</h2>
            <label>Judul
                <input type="text" name="title" maxlength="100" value="{{ old('title') }}" required>
            </label>
            <label>Tanggal
                <input type="date" name="date" id="dateInput" value="{{ old('date') }}" required>
            </label>
            <label>Jam (opsional)
                <input type="time" name="time" value="{{ old('time') }}">
            </label>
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
                if (e.target.closest('.ev') || e.target.closest('a')) return;
                dateInput.value = cell.dataset.date;
                dlg.showModal();
            });
        });

        document.getElementById('cancel').addEventListener('click', () => dlg.close());

        // Konfirmasi sebelum menghapus (kenyamanan saja, keamanan tetap dicek di PHP)
        document.querySelectorAll('.del').forEach((f) => {
            f.addEventListener('submit', (e) => {
                if (!confirm('Hapus kegiatan ini?')) e.preventDefault();
            });
        });

        // Buka lagi form kalau server menolak isiannya
        @if ($errors->any())
            dlg.showModal();
        @endif
    </script>
</body>
</html>
