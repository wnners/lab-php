<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'specialty_id',
        'code',
        'description',
        'course',
        'students_count',
        'start_year',
        'is_budget',
    ];

    protected function casts(): array
    {
        return [
            'is_budget' => 'boolean',
        ];
    }

    public function specialty(): BelongsTo
    {
        return $this->belongsTo(Specialty::class);
    }
}
