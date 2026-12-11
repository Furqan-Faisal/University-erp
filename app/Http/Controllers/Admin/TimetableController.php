<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Timetable;
use App\Models\SubjectOffering;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TimetableController extends Controller
{
    public function index(Request $request)
{
    $perPage = $request->input('per_page', 25);
    $search  = $request->input('search');

    $timetables = Timetable::with(['subjectOffering.subject', 'subjectOffering.section'])
        ->when($search, fn($q) => $q->whereHas('subjectOffering.subject', function ($q2) use ($search) {
            $q2->where('name', 'like', "%{$search}%");
        }))
        ->orderBy('day_of_week')
        ->orderBy('start_time')
        ->paginate($perPage)
        ->appends($request->query());

    return view('admin.timetables.index', compact('timetables', 'perPage', 'search'));
}

    public function exportPdf(Request $request)
    {
        $perPage = $request->input('per_page', 25);
        $search  = $request->input('search');

        $timetables = Timetable::with(['subjectOffering.subject', 'subjectOffering.section'])
            ->when($search, fn($q) => $q->whereHas('subjectOffering.subject', function ($q2) use ($search) {
                $q2->where('name', 'like', "%{$search}%");
            }))
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->paginate($perPage)
            ->appends($request->query());

        $headers = ['#', 'Subject', 'Section', 'Day', 'Time', 'Room'];

        $rows = collect($timetables->items())->map(fn ($t, $index) => [
            $index + 1,
            $t->subjectOffering?->subject?->name ?? '-',
            $t->subjectOffering?->section?->name ?? '-',
            $t->day_of_week,
            \Carbon\Carbon::parse($t->start_time)->format('h:i A') . ' - ' . \Carbon\Carbon::parse($t->end_time)->format('h:i A'),
            $t->room ?? '-',
        ])->toArray();

        return app(\App\Services\PdfExportService::class)->export(
            title: 'Timetables List',
            headers: $headers,
            rows: $rows,
            filename: 'timetables-list-' . now()->format('Y-m-d_H-i-s'),
        );
    }

    public function create()
    {
        return view('admin.timetables.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_offering_id' => 'required|exists:subject_offerings,id',
            'day_of_week' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:30',
        ]);

        // Prevent the same room being double-booked at an overlapping time
        $this->ensureNoRoomClash($validated);

        Timetable::create($validated);

        return redirect()->route('timetables.index')->with('success', 'Timetable slot added successfully.');
    }

    public function edit(Timetable $timetable)
    {
        return view('admin.timetables.edit', array_merge(
            ['timetable' => $timetable],
            $this->formData()
        ));
    }

    public function update(Request $request, Timetable $timetable)
    {
        $validated = $request->validate([
            'subject_offering_id' => 'required|exists:subject_offerings,id',
            'day_of_week' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:30',
        ]);

        $this->ensureNoRoomClash($validated, $timetable->id);

        $timetable->update($validated);

        return redirect()->route('timetables.index')->with('success', 'Timetable slot updated successfully.');
    }

    public function destroy(Timetable $timetable)
    {
        $timetable->delete();
        return redirect()->route('timetables.index')->with('success', 'Timetable slot deleted successfully.');
    }

    private function formData(): array
    {
        return [
            'offerings' => SubjectOffering::with(['subject', 'section'])->get(),
        ];
    }

    /**
     * Basic clash check: same room, same day, overlapping time range.
     * This is an application-level check (not a DB constraint), as noted
     * in the ERD — full scheduling conflict detection is out of scope for now.
     */
    private function ensureNoRoomClash(array $data, ?int $ignoreId = null): void
    {
        if (empty($data['room'])) {
            return; // no room specified, nothing to check
        }

        $query = Timetable::where('room', $data['room'])
            ->where('day_of_week', $data['day_of_week'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time']);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'room' => 'This room is already booked for an overlapping time slot on this day.',
            ]);
        }
    }
}
