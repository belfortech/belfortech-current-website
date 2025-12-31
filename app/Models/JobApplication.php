<?php

namespace App\Models;

use App\Notifications\JobInterviewSelected;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Notification;

class JobApplication extends Model
{
    use HasFactory;

    public const STATUS_APPLIED = 'applied';
    public const STATUS_INTERVIEW = 'interview';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_HIRED = 'hired';

    protected $fillable = [
        'job_id',
        'full_name',
        'email',
        'phone',
        'resume_path',
        'portfolio_url',
        'cover_letter',
        'status',
        'notified_at',
    ];

    protected $casts = [
        'notified_at' => 'datetime',
    ];

    public function job()
    {
        return $this->belongsTo(Job::class);
    }

    protected static function booted(): void
    {
        static::updated(function (JobApplication $application) {
            if (
                $application->isDirty('status')
                && $application->status === self::STATUS_INTERVIEW
                && $application->notified_at === null
            ) {
                Notification::route('mail', $application->email)
                    ->notify(new JobInterviewSelected($application));

                $application->forceFill(['notified_at' => now()])->saveQuietly();
            }
        });
    }
}
