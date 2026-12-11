<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Subject;
use Illuminate\Http\Request;

class ProgramSubjectController extends Controller
{
    public function index()
    {
        $programs = Program::with('subjects')->orderBy('name')->paginate(10);
        return view('admin.program-subjects.index', compact('programs'));
    }

    public function edit(Program $program)
    {
        $allSubjects = Subject::orderBy('name')->get();
        $assignedSubjectIds = $program->subjects()->pluck('subjects.id')->toArray();

        return view('admin.program-subjects.edit', compact('program', 'allSubjects', 'assignedSubjectIds'));
    }

    public function update(Request $request, Program $program)
    {
        $validated = $request->validate([
            'subject_ids' => 'nullable|array',
            'subject_ids.*' => 'exists:subjects,id',
        ]);

        $program->subjects()->sync($validated['subject_ids'] ?? []);

        return redirect()->route('program-subjects.index')->with('success', 'Curriculum updated for ' . $program->name . '.');
    }
}
