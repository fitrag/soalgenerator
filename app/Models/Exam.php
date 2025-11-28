<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User; // Added for the user relationship

class Exam extends Model
{
    protected $fillable = [
        'user_id',
        'topic',
        'type',
        'difficulty',
        'questions',
        'is_saved',
    ];

    protected $casts = [
        'questions' => 'array',
        'is_saved' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
