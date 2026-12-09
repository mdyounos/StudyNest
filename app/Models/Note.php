<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    protected $fillable = [
        'subject_slug',
        'chapter_index',
        'bangla_note',
        'english_note',
    ];
}
