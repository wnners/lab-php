<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Discipline extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function studyGroups(): BelongsToMany
    {
        return $this->belongsToMany(StudyGroup::class);
    }
}
