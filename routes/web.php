<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Note;

Route::get('/', function () {
    return view('welcome');
});

$subjects = [
    'bangladesh-affairs' => [
        'name' => 'বাংলাদেশ বিষয়াবলি',
        'description' => 'বাংলাদেশের ইতিহাস, সংবিধান, অর্থনীতি ও মুক্তিযুদ্ধ।',
        'chapters' => [
            'বাংলাদেশের অভ্যুদয়ের ইতিহাস',
            'ভাষা আন্দোলন',
            'মুক্তিযুদ্ধ',
            'বাংলাদেশের সংবিধান',
            'বাংলাদেশের অর্থনীতি',
            'বাংলাদেশের ভূগোল',
        ],
    ],

    'english' => [
        'name' => 'English Language & Literature',
        'description' => 'English Grammar, Vocabulary and Literature.',
        'chapters' => [
            'Parts of Speech',
            'Tense',
            'Preposition',
            'Vocabulary',
            'Literature',
        ],
    ],
];

Route::get('/subjects/{subject}', function ($subject) use ($subjects) {

    abort_unless(isset($subjects[$subject]), 404);

    return view('subjects.show', [
        'subject' => $subjects[$subject],
    ]);

})->name('subjects.show');


Route::get('/subjects/{subject}/chapters/{chapter}', function ($subject, $chapter) use ($subjects) {

    abort_unless(isset($subjects[$subject]), 404);
    abort_unless(isset($subjects[$subject]['chapters'][$chapter]), 404);

    $note = Note::firstOrNew([
        'subject_slug' => $subject,
        'chapter_index' => $chapter,
    ]);

    return view('chapters.show', [
        'subjectName' => $subjects[$subject]['name'],
        'chapterName' => $subjects[$subject]['chapters'][$chapter],
        'subjectSlug' => $subject,
        'chapterIndex' => $chapter,
        'note' => $note,
    ]);

})->name('chapters.show');


Route::post('/subjects/{subject}/chapters/{chapter}', function (Request $request, $subject, $chapter) use ($subjects) {

    abort_unless(isset($subjects[$subject]), 404);
    abort_unless(isset($subjects[$subject]['chapters'][$chapter]), 404);

    $validated = $request->validate([
        'bangla_note' => 'nullable|string',
        'english_note' => 'nullable|string',
    ]);

    Note::updateOrCreate(
        [
            'subject_slug' => $subject,
            'chapter_index' => $chapter,
        ],
        [
            'bangla_note' => $validated['bangla_note'] ?? '',
            'english_note' => $validated['english_note'] ?? '',
        ]
    );

    return redirect()->back()->with('success', 'Notes saved successfully!');

})->name('chapters.save');
