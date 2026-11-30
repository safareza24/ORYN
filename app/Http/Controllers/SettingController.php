<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function show(Request $request){
        $user = $request->user();

        // Kalau form dikembalikan karena error, pakai isian terakhir; kalau tidak, pakai data tersimpan atau nilai awal
        $daysOff = $request->session()->hasOldInput()
            ? (array) old('days_off', [])
            : ($user->days_off ?? [6, 7]);

        return view('pengaturan', [
            'user'    => $user,
            'daysOff' => array_map('intval', $daysOff),
            'isNew'   => $request->boolean('baru'),
        ]);
    }

    public function update(Request $request){
        $data = $request->validate([
            'weekly_capacity' => ['required', 'integer', 'min:1', 'max:168'],
            'active_start'    => ['required', 'date_format:H:i'],
            'active_end'      => ['required', 'date_format:H:i', 'after:active_start'],
            'days_off'        => ['nullable', 'array', 'max:6'],
            'days_off.*'      => ['integer', 'between:1,7', 'distinct'],
        ], [
            'days_off.max'        => 'Minimal satu hari harus menjadi hari kerja.',
            'active_end.after'    => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        $daysOff = array_values(array_map('intval', $data['days_off'] ?? []));
        sort($daysOff);

        // Kapasitas tidak boleh melebihi total waktu aktif dalam seminggu
        $windowHours = ($this->minutes($data['active_end']) - $this->minutes($data['active_start'])) / 60;
        $maxHours    = (7 - count($daysOff)) * $windowHours;

        if ($data['weekly_capacity'] > $maxHours) {
            return back()->withInput()->withErrors([
                'weekly_capacity' => 'Kapasitas melebihi total waktu aktifmu dalam seminggu (maksimal '
                    . rtrim(rtrim(number_format($maxHours, 1, '.', ''), '0'), '.') . ' jam).',
            ]);
        }

        $request->user()->update([
            'weekly_capacity' => (int) $data['weekly_capacity'],
            'active_start'    => $data['active_start'],
            'active_end'      => $data['active_end'],
            'days_off'        => $daysOff,
        ]);

        return redirect()->route('kalender');
    }

    private function minutes(string $time): int{
        [$h, $m] = array_map('intval', explode(':', $time));

        return $h * 60 + $m;
    }
}
