<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\AssignmentRequest;

class AssignmentController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $assignments = Assignment::with('student')->latest()->paginate(10);
        } else {
            $assignments = $user->assignments()->latest()->paginate(10);
        }

        return view('assignments.index', compact('assignments'));
    }

    public function create()
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $students = User::where('role', 'user')->get();
        return view('assignments.create', compact('students'));
    }

    public function store(AssignmentRequest $request)
    {
        Assignment::create(array_merge(
            $request->validated(),
            ['status' => 'pending']
        ));

        return redirect()->route('assignments.index')
            ->with('success', 'Задание успешно создано.');
    }

    public function show(Assignment $assignment)
    {
        $this->authorize('view', $assignment);
        return view('assignments.show', compact('assignment'));
    }

    public function edit(Assignment $assignment)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $students = User::where('role', 'user')->get();
        return view('assignments.edit', compact('assignment', 'students'));
    }

    public function update(AssignmentRequest $request, Assignment $assignment)
    {
        $assignment->update($request->validated());

        return redirect()->route('assignments.index')
            ->with('success', 'Задание успешно обновлено.');
    }

    public function destroy(Assignment $assignment)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403);
        }

        $assignment->delete();

        return redirect()->route('assignments.index')
            ->with('success', 'Задание успешно удалено.');
    }

    public function submit(Request $request, Assignment $assignment)
    {
        $this->authorize('update', $assignment);

        $request->validate([
            'status' => 'required|in:in_progress,completed',
        ]);

        $assignment->update([
            'status' => $request->status,
            'submitted_at' => $request->status === 'completed' ? now() : null,
        ]);

        return redirect()->back()->with('success', 'Статус задания обновлен.');
    }
}
