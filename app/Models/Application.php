<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use App\Enums\PaymentMethod;
use App\Enums\PreferredTime;
use Database\Factories\ApplicationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['user_id', 'course_id', 'desired_start_date', 'preferred_time', 'payment_method', 'status', 'admin_comment'])]
class Application extends Model
{
    /** @use HasFactory<ApplicationFactory> */
    use HasFactory;

    /** @var array<string, string> */
    protected $attributes = [
        'status' => 'new',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'desired_start_date' => 'date',
            'preferred_time' => PreferredTime::class,
            'payment_method' => PaymentMethod::class,
            'status' => ApplicationStatus::class,
        ];
    }

    /**
     * Get the listener who submitted the application.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the course requested in the application.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Get the review left for this application, if any.
     */
    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}
