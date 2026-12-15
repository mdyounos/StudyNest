<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class NoteController extends Controller
{
    public function save(Request $request, $subject, $chapter)
    {
        $validated = $request->validate([
            'edit_language' => [
                'required',
                Rule::in(['bn', 'en']),
            ],
            'note_content' => 'nullable|string',
        ]);

        $field = $validated['edit_language'] === 'bn'
            ? 'bangla_note'
            : 'english_note';

        Note::updateOrCreate(
            [
                'subject_slug' => $subject,
                'chapter_index' => $chapter,
            ],
            [
                $field => $validated['note_content'] ?? '',
            ]
        );

        return redirect()->back()
            ->with('success', 'Note saved successfully!');
    }
}