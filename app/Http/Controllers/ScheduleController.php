<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $validatedData = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validatedData['search'] ?? '');
        $dayOrder = array_flip(Schedule::DAYS);
        $schedulesQuery = Schedule::query();

        if ($search !== '') {
            $schedulesQuery->where('day', 'like', '%' . $search . '%');
        }

        $schedules = $schedulesQuery
            ->get()
            ->sortBy(fn (Schedule $schedule): int => $dayOrder[$schedule->day] ?? count($dayOrder))
            ->values();
        $availableDays = $this->availableDays();

        return view('admin.schedules.index', compact('schedules', 'availableDays', 'search'));
    }

    public function create(): View
    {
        $days = $this->availableDays();

        return view('admin.schedules.create', compact('days'));
    }

    public function store(Request $request): RedirectResponse
    {
        Schedule::create($this->validateScheduleData($request));

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule): View
    {
        $days = $this->availableDays($schedule);

        return view('admin.schedules.edit', compact('schedule', 'days'));
    }

    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $schedule->update($this->validateScheduleData($request, $schedule));

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        $schedule->delete();

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateScheduleData(Request $request, ?Schedule $schedule = null): array
    {
        $isClosed = $request->boolean('is_closed');
        $openTimeRules = $isClosed
            ? ['nullable', 'date_format:H:i']
            : ['required', 'date_format:H:i'];
        $closeTimeRules = $openTimeRules;

        if (! $isClosed) {
            $closeTimeRules[] = 'after:open_time';
        }

        $uniqueDay = Rule::unique('schedules', 'day');
        //mencegah hari yang sama di jadwalkan 2 kali

        if ($schedule !== null) {
            $uniqueDay->ignore($schedule->id); //mengabaikan jadwal yang sedang diedit, jadi harinya tidak dianggap duplikat.
        }

        $validatedData = $request->validate([
            'day' => ['required', 'string', Rule::in(Schedule::DAYS), $uniqueDay], //membatasi pilihan ke daftar hari yang di izinkan
            'is_closed' => ['nullable', 'boolean'],
            'open_time' => $openTimeRules,
            'close_time' => $closeTimeRules,
        ]);

        $validatedData['is_closed'] = $isClosed;

        if ($isClosed) {
            $validatedData['open_time'] = null;
            $validatedData['close_time'] = null;
        }

        return $validatedData;
    }

    /**
     * @return array<int, string>
     */
    private function availableDays(?Schedule $schedule = null): array
    {
        $query = Schedule::query();

        if ($schedule !== null) {
            $query->where('id', '!=', $schedule->id);
        }

        return array_values(array_diff(
            Schedule::DAYS,
            $query->pluck('day')->all(),
        ));
    }
}
