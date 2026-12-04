<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    // ===== Tampilan bulanan =====
    public function index(Request $request)
    {
        // Pengguna wajib mengisi pengaturan kerja lebih dulu
        if (! Auth::user()->weekly_capacity) {
            return redirect()->route('pengaturan', ['baru' => 1]);
        }

        try {
            $current = Carbon::createFromFormat('!Y-m', (string) $request->query('bulan'));
        } catch (\Throwable $e) {
            $current = now()->startOfMonth();
        }
        $current = $current->startOfMonth();

        $start = $current->copy()->startOfWeek(Carbon::MONDAY);
        $end   = $current->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        $events = Event::where('user_id', Auth::id())
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('time')
            ->get()
            ->reject(fn ($e) => $e->is_done && $e->deadline->isPast())
            ->groupBy(fn ($e) => $e->date->toDateString());

        // Data untuk sidebar kanan
        $userId = Auth::id();
        $today  = now()->toDateString();

        $todayEvents = Event::where('user_id', $userId)
            ->whereDate('date', $today)
            ->orderBy('time')
            ->get()
            ->reject(fn ($e) => $e->is_done && $e->deadline->isPast());

        $upcoming = Event::where('user_id', $userId)
            ->where('date', '>', $today)
            ->orderBy('date')
            ->orderBy('time')
            ->limit(6)
            ->get();

        $monthCount = Event::where('user_id', $userId)
            ->whereYear('date', $current->year)
            ->whereMonth('date', $current->month)
            ->count();

        $totalCount = Event::where('user_id', $userId)->count();

        // Total jam berjadwal pada minggu ini (menit)
        $thisWeek = now()->startOfWeek(Carbon::MONDAY);
        $weekLoad = Event::where('user_id', $userId)
            ->whereBetween('date', [$thisWeek->toDateString(), $thisWeek->copy()->addDays(6)->toDateString()])
            ->whereNotNull('time')
            ->get()
            ->sum(fn ($e) => $this->durasi($e));

        // Overdue: belum selesai dan sudah lewat deadline
        $overdue = Event::where('user_id', $userId)
            ->whereNull('done_at')
            ->where('date', '<=', $today)
            ->orderByDesc('date')
            ->orderByDesc('time')
            ->limit(100)
            ->get()
            ->filter(fn ($e) => $e->deadline->isPast())
            ->values();

        // Selesai minggu ini: sudah selesai dan sudah lewat deadline.
        // Otomatis hilang dari daftar setelah minggunya berlalu.
        $weekEnd  = $thisWeek->copy()->addDays(6);
        $doneWeek = Event::where('user_id', $userId)
            ->whereNotNull('done_at')
            ->where(function ($q) use ($thisWeek, $weekEnd) {
                $q->whereBetween('done_at', [$thisWeek->copy()->startOfDay(), $weekEnd->copy()->endOfDay()])
                  ->orWhereBetween('date', [$thisWeek->toDateString(), $weekEnd->toDateString()]);
            })
            ->get()
            ->filter(fn ($e) => $e->deadline->isPast())
            ->sortByDesc('done_at')
            ->values();

        return view('kalender', [
            'weekLoad'    => $weekLoad,
            'overdue'     => $overdue,
            'doneWeek'    => $doneWeek,
            'todayEvents' => $todayEvents,
            'upcoming'    => $upcoming,
            'monthCount'  => $monthCount,
            'totalCount'  => $totalCount,
            'current' => $current,
            'title'   => $current->copy()->locale('id')->translatedFormat('F Y'),
            'days'    => CarbonPeriod::create($start, $end),
            'events'  => $events,
            'prev'    => $current->copy()->subMonth()->format('Y-m'),
            'next'    => $current->copy()->addMonth()->format('Y-m'),
        ]);
    }

    // ===== Tampilan mingguan (X = tanggal, Y = jam) =====
    public function week(Request $request)
    {
        // Pengguna wajib mengisi pengaturan kerja lebih dulu
        if (! Auth::user()->weekly_capacity) {
            return redirect()->route('pengaturan', ['baru' => 1]);
        }

        try {
            $base = Carbon::createFromFormat('!Y-m-d', (string) $request->query('minggu'));
        } catch (\Throwable $e) {
            $base = now();
        }

        $start = $base->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
        $end   = $start->copy()->addDays(6);

        $grouped = Event::where('user_id', Auth::id())
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('time')
            ->get()
            ->reject(fn ($e) => $e->is_done && $e->deadline->isPast())
            ->groupBy(fn ($e) => $e->date->toDateString());

        $allDay = [];
        $timed  = [];

        foreach ($grouped as $key => $list) {
            $lanes = []; // untuk kegiatan yang jamnya bertabrakan, dibagi ke jalur sebelah-menyebelah

            foreach ($list as $e) {
                if (! $e->time) {
                    $allDay[$key][] = $e;
                    continue;
                }

                $s = $this->minutes($e->time);
                $f = $e->end_time ? $this->minutes($e->end_time) : $s + 60;
                if ($f <= $s) {
                    $f = $s + 60;
                }
                $f = min($f, 1440);

                $lane = 0;
                while (isset($lanes[$lane]) && $lanes[$lane] > $s) {
                    $lane++;
                }
                $lanes[$lane] = $f;

                $e->start_min = $s;
                $e->dur_min   = $f - $s;
                $e->lane      = $lane;
                $timed[$key][] = $e;
            }

            foreach ($timed[$key] ?? [] as $e) {
                $e->lanes = count($lanes);
            }
        }

        $label = $start->copy()->locale('id')->translatedFormat('j M')
            . ' – ' . $end->copy()->locale('id')->translatedFormat('j M Y');

        return view('minggu', [
            'days'   => CarbonPeriod::create($start, $end),
            'title'  => $label,
            'allDay' => $allDay,
            'timed'  => $timed,
            'prev'   => $start->copy()->subWeek()->toDateString(),
            'next'   => $start->copy()->addWeek()->toDateString(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:100'],
            'date'        => ['required', 'date'],
            'time'        => ['nullable', 'required_with:end_time', 'date_format:H:i'],
            'end_time'    => ['nullable', 'date_format:H:i', 'after:time'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        // Cek peringatan: bentrok, hari libur, di luar waktu aktif, beban harian dan mingguan
        // (dilewati kalau pengguna sudah memilih "Tetap simpan")
        if (! empty($data['time']) && ! $request->boolean('lanjut')) {
            $peringatan = $this->peringatan($data);

            if ($peringatan) {
                return back()->withInput()->with('peringatan', $peringatan);
            }
        }

        $data['user_id'] = Auth::id();
        $event = Event::create($data);

        if ($request->input('dari') === 'minggu') {
            return redirect()->route('minggu', ['minggu' => $event->date->toDateString()]);
        }

        return redirect()->route('kalender', ['bulan' => $event->date->format('Y-m')]);
    }

    public function destroy(Event $event)
    {
        abort_unless($event->user_id === Auth::id(), 403);

        $event->delete();

        return back();
    }

    // Centang: tandai selesai. Dicentang lagi (atau "Batalkan"): kembali menjadi belum selesai.
    public function toggleDone(Event $event)
    {
        abort_unless($event->user_id === Auth::id(), 403);

        $event->done_at = $event->done_at ? null : now();
        $event->save();

        return back();
    }

    private function peringatan(array $data): array
    {
        $user = Auth::user();
        $date = Carbon::parse($data['date']);
        $key  = $date->toDateString();

        $s   = $this->minutes($data['time']);
        $f   = ! empty($data['end_time']) ? $this->minutes($data['end_time']) : $s + 60;
        $dur = $f - $s;

        // Semua kegiatan berjam pada minggu (Senin-Minggu) dari tanggal yang diinput
        $weekStart = $date->copy()->startOfWeek(Carbon::MONDAY);
        $week = Event::where('user_id', $user->id)
            ->whereBetween('date', [$weekStart->toDateString(), $weekStart->copy()->addDays(6)->toDateString()])
            ->whereNotNull('time')
            ->orderBy('time')
            ->get();
        $sameDay = $week->filter(fn ($e) => $e->date->toDateString() === $key);

        $out = [];

        // 1. Jam bentrok dengan kegiatan lain
        foreach ($sameDay as $e) {
            $s2 = $this->minutes($e->time);
            $f2 = $s2 + $this->durasi($e);
            if ($s < $f2 && $s2 < $f) {
                $out[] = 'Bentrok dengan ' . $this->hhmm($s2) . '–' . $this->hhmm($f2) . ' · ' . $e->title . '.';
            }
        }

        // 2. Jatuh pada hari libur
        $off = $user->days_off ?? [];
        if (in_array($date->dayOfWeekIso, $off)) {
            $out[] = 'Tanggal ini jatuh pada hari liburmu (' . $date->copy()->locale('id')->translatedFormat('l') . ').';
        }

        // 3. Di luar waktu aktif
        if ($user->active_start && $user->active_end) {
            $as = $this->minutes($user->active_start);
            $ae = $this->minutes($user->active_end);
            if ($s < $as || $f > $ae) {
                $out[] = 'Jam kegiatan berada di luar waktu aktifmu (' . substr($user->active_start, 0, 5)
                    . '–' . substr($user->active_end, 0, 5) . ').';
            }
        }

        // 4 dan 5. Beban harian dan mingguan
        if ($user->weekly_capacity) {
            $capMin   = $user->weekly_capacity * 60;
            $workdays = max(1, 7 - count($off));
            $dailyMin = $capMin / $workdays; // batas harian = kapasitas mingguan dibagi jumlah hari kerja

            $dayTotal = $sameDay->sum(fn ($e) => $this->durasi($e)) + $dur;
            if ($dayTotal > $dailyMin + 0.5) {
                $out[] = 'Beban pada tanggal ini menjadi ' . $this->fmt($dayTotal)
                    . ', melebihi batas harian ' . $this->fmt((int) round($dailyMin)) . '.';
            }

            $weekTotal = $week->sum(fn ($e) => $this->durasi($e)) + $dur;
            if ($weekTotal > $capMin) {
                $out[] = 'Beban minggu ini menjadi ' . $this->fmt($weekTotal)
                    . ', melebihi kapasitas mingguan ' . $this->fmt($capMin) . '.';
            }
        }

        return $out;
    }

    // Lama kegiatan dalam menit (jam selesai kosong dianggap 1 jam)
    private function durasi(Event $e): int
    {
        $s = $this->minutes($e->time);
        $f = $e->end_time ? $this->minutes($e->end_time) : $s + 60;
        if ($f <= $s) {
            $f = $s + 60;
        }

        return min($f, 1440) - $s;
    }

    private function hhmm(int $minutes): string
    {
        return sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
    }

    // 570 menit menjadi "9 jam 30 menit"
    private function fmt(int $minutes): string
    {
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;

        if ($h && $m) {
            return "$h jam $m menit";
        }

        return $h ? "$h jam" : "$m menit";
    }

    private function minutes(string $time): int
    {
        [$h, $m] = array_map('intval', explode(':', $time));

        return $h * 60 + $m;
    }
}
