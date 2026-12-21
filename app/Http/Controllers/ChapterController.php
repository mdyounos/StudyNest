<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChapterController extends Controller
{
    // Add Chapter
    public function store(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $position = ($subject->chapters()->max('position') ?? 0) + 1;

        $subject->chapters()->create([
            'name' => $validated['name'],
            'position' => $position,
        ]);

        return back()->with('success', 'Chapter added successfully!');
    }

    // Edit Chapter
    public function update(Request $request, Subject $subject, Chapter $chapter)
    {
        abort_unless($chapter->subject_id === $subject->id, 404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $chapter->update([
            'name' => $validated['name'],
        ]);

        return back()->with('success', 'Chapter updated successfully!');
    }

    // Delete Chapter
    public function destroy(Subject $subject, Chapter $chapter)
    {
        abort_unless($chapter->subject_id === $subject->id, 404);

        // Existing notes are not deleted here.
        $chapter->delete();

        return back()->with('success', 'Chapter deleted successfully!');
    }
}