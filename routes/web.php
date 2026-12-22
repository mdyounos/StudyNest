<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ChapterController;
use App\Http\Controllers\NoteImageController;
use App\Models\Subject;
use App\Models\Chapter;
use App\Models\Note;

// Home Page
Route::get('/', function () {

    $subjects = \App\Models\Subject::withCount('chapters')->get();
    return view('welcome', compact('subjects'));
});

// Subject Details
Route::get('/subjects/{subject:slug}', function (Subject $subject) {

    $chapters = $subject->chapters()
        ->orderBy('position')
        ->orderBy('id')
        ->get();

    return view('subjects.show', [
        'subject' => $subject,
        'chapters' => $chapters,
    ]);

})->name('subjects.show');

// Chapter Details
Route::get('/subjects/{subject:slug}/chapters/{chapter}', function (
    Subject $subject,
    Chapter $chapter
) {
    abort_unless($chapter->subject_id === $subject->id, 404);

    $note = Note::firstOrNew([
        'subject_slug' => $subject->slug,
        'chapter_index' => $chapter->position,
    ]);

    return view('chapters.show', [
        'subjectName' => $subject->name,
        'chapterName' => $chapter->name,
        'subjectSlug' => $subject->slug,
        'chapterIndex' => $chapter->position,
        'note' => $note,
    ]);

})->name('chapters.show');

// Save Notes
Route::post(
    '/subjects/{subject}/chapters/{chapter}/save',
    [NoteController::class, 'save']
)->name('chapters.save');

// Chapter Management
Route::post(
    '/subjects/{subject:slug}/chapters',
    [ChapterController::class, 'store']
)->name('chapters.store');

Route::put(
    '/subjects/{subject:slug}/chapters/{chapter}',
    [ChapterController::class, 'update']
)->name('chapters.update');

Route::delete(
    '/subjects/{subject:slug}/chapters/{chapter}',
    [ChapterController::class, 'destroy']
)->name('chapters.destroy');

Route::post('/note-images/upload', [NoteImageController::class, 'store'])
    ->name('notes.images.upload');