<?php

namespace App\Models;

use App\Enums\ApplicationStatus;
use Database\Factories\JobApplicationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobApplication extends Model
{
    /** @use HasFactory<JobApplicationFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_id',
        'role_title',
        'status',
        'salary_min',
        'salary_max',
        'applied_on',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array // tukar bahasa php kepada bahasa database and vice versa.
    {
        return [
            'status' => ApplicationStatus::class, // 'nama_kolum_database' => NamaFailEnum::class
            'applied_on' => 'date',
        ];
    }

    /** @return BelongsTo<Company, $this> */
    public function company(): BelongsTo // 1 job application belongs to 1 company.
    {
        return $this->belongsTo(Company::class); // supaya boleh access data between 2 tables.
    }

    /**
     * Typed for Larastan: without it, $application->user is a plain Model and has no tags().
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->withTimestamps()->orderBy('name');
    }

    /**
     * Every move through the pipeline, newest first. The id breaks ties between moves in the same second.
     */
    public function statusChanges(): HasMany
    {
        return $this->hasMany(ApplicationStatusChange::class)->orderByDesc('created_at')->orderByDesc('id');
    }
}
