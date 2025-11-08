<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Project extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'content',
        'status',
        'investment_value',
        'currency',
        'start_date',
        'end_date',
        'location_province',
        'location_city',
        'latitude',
        'longitude',
        'progress_percentage',
        'featured_image',
        'gallery',
        'is_featured',
        'is_published',
        'view_count',
    ];

    protected $casts = [
        'gallery' => 'array',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
        'investment_value' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'status', 'investment_value', 'progress_percentage'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function partners(): BelongsToMany
    {
        return $this->belongsToMany(Partner::class)
            ->withPivot('role', 'investment_share')
            ->withTimestamps();
    }

    public function investments(): HasMany
    {
        return $this->hasMany(Investment::class);
    }

    public function news(): HasMany
    {
        return $this->hasMany(News::class);
    }

    public function getTotalInvestmentAttribute(): float
    {
        return $this->investments()->sum('amount');
    }

    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }
}
