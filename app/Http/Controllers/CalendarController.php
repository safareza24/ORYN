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

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:100'],
            'date'        => ['required', 'date'],
            'time'        => ['nullable', 'date_format:H:i'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $data['user_id'] = Auth::id();
        $event = Event::create($data);

        return redirect()->route('kalender', ['bulan' => $event->date->format('Y-m')]);
    }

    public function destroy(Event $event)
    {
        // Pastikan kegiatan ini milik user yang login
        abort_unless($event->user_id === Auth::id(), 403);

        $event->delete();

        return back();
    }
}
