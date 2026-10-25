<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Course extends Model
{
    protected $fillable = ['stream_id', 'name', 'slug', 'level', 'degree_type', 'duration'];

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget('global_courses_list');
        });

        static::deleted(function () {
            Cache::forget('global_courses_list');
        });
    }

    public function stream(): BelongsTo
    {
        return $this->belongsTo(Stream::class);
    }

    public function specializations(): HasMany
    {
        return $this->hasMany(Specialization::class);
    }

    public function collegeCourses(): HasMany
    {
        return $this->hasMany(CollegeCourse::class);
    }
}
