<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function create()
    {
        return view('assignments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'course_name' => 'required|string|max:255',
            'deadline' => 'required|date',
            'total_marks' => 'required|numeric|min:1',
        ]);

        Assignment::create($validated);

        return redirect()->route('assignments.index');
    }

    public function index()
    {
        $assignments = Assignment::orderBy('created_at', 'desc')->get();
        return view('assignments.index', compact('assignments'));
    }
    public function edit($id)
    {
    $assignment = Assignment::findOrFail($id);
    return view('assignments.edit', compact('assignment'));
    }

    public function update(Request $request, $id)
    {
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'course_name' => 'required|string|max:255',
        'deadline' => 'required|date',
        'total_marks' => 'required|numeric|min:1',
    ]);

    $assignment = Assignment::findOrFail($id);
    $assignment->update($validated);

    return redirect()->route('assignments.index')->with('success', 'Assignment updated successfully!');
    }


    public function destroy($id)
   {
    $assignment = Assignment::findOrFail($id);
    $assignment->delete();
 
    return redirect()->route('assignments.index')->with('success', 'Assignment deleted successfully!');
    }
    
}
