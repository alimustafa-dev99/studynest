<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
        'title',
        'slug',
        'description',
        'category',
        'level',
        'price',
        'instructor_id',
        'is_published'
    ])]

class Course extends Model
{
    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }
}
