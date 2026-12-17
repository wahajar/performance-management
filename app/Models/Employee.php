<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    /**
     * Indicator key => label
     */
    public const INDICATORS = [
        'productivity' => 'Productivity',
        'safety'       => 'Safety',
        'quality'      => 'Quality',
        'compliance'   => 'Compliance',
    ];

    protected $fillable = [
        'matricule',
        'full_name',
        'photo',
        'productivity',
        'safety',
        'quality',
        'compliance',
    ];

    protected $casts = [
        'productivity' => 'integer',
        'safety'       => 'integer',
        'quality'      => 'integer',
        'compliance'   => 'integer',
    ];

    /**
     * Overall score = average of the four indicators.
     */
    public function getOverallScoreAttribute(): float
    {
        return round(
            (
                $this->productivity +
                $this->safety +
                $this->quality +
                $this->compliance
            ) / 4,
            2
        );
    }

    /**
     * Get employee photo URL.
     */
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->photo
            ? asset('storage/' . $this->photo)
            : null;
    }

    /**
     * Get employee initials.
     */
    public function getInitialsAttribute(): string
    {
        return collect(preg_split('/\s+/', trim($this->full_name)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    }

    /**
     * Return Bootstrap color based on score.
     */
    public static function colorFor(float|int $score): string
    {
        return match (true) {
            $score >= 85 => 'success',
            $score >= 70 => 'primary',
            $score >= 50 => 'warning',
            default      => 'danger',
        };
    }

    public function getScoreColorAttribute(): string
    {
        return self::colorFor($this->overall_score);
    }

    /**
     * Highest overall score first.
     * Ties are sorted alphabetically.
     */
    public function scopeRanked(Builder $query): Builder
    {
        return $query
            ->orderByRaw(
                '(productivity + safety + quality + compliance) / 4 DESC'
            )
            ->orderBy('full_name');
    }
}
