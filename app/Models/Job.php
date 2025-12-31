<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class Job extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const STATUS_OPEN = 'open';
    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'title',
        'slug',
        'department',
        'location',
        'employment_type',
        'experience_level',
        'salary_range',
        'is_remote',
        'application_email',
        'summary',
        'description',
        'responsibilities',
        'requirements',
        'benefits',
        'status',
    ];

    protected $casts = [
        'responsibilities' => 'array',
        'requirements' => 'array',
        'benefits' => 'array',
        'is_remote' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Job $job) {
            if (empty($job->slug)) {
                $job->slug = Str::slug($job->title) . '-' . Str::random(5);
            }
        });
    }

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

    public function scopeActive($query)
    {
        $table = $query->getModel()->getTable();
        if (Schema::hasColumn($table, 'status')) {
            return $query->where($table . '.status', self::STATUS_OPEN);
        }

        return $query;
    }

    public function scopeWithStatus($query, string $status)
    {
        return $query->where('status', $status);
    }
}
