<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        // Bulan diambil dari ?bulan=2026-11, kalau tidak valid pakai bulan ini
        try {
            $current = Carbon::createFromFormat('!Y-m', (string) $request->query('bulan'));
        } catch (\Throwable $e) {
            $current = now()->startOfMonth();
        }
        $current = $current->startOfMonth();

        // Grid mulai Senin, berakhir Minggu
        $start = $current->copy()->startOfWeek(Carbon::MONDAY);
        $end   = $current->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        // Hanya kegiatan milik user yang sedang login
        $events = Event::where('user_id', Auth::id())
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('time')
            ->get()
            ->groupBy(fn ($e) => $e->date->toDateString());

        return view('kalender', [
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

    $data['user_id'] = Auth::id();
    $event = Event::create($data);

    if ($request->input('dari') === 'minggu') {
        return redirect()->route('minggu', ['minggu' => $event->date->toDateString()]);
    }

    return redirect()->route('kalender', ['bulan' => $event->date->format('Y-m')]);
}

}
