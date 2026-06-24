<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Projekti extends Model
{
    use HasFactory;

    protected $table = 'projects';

    protected $fillable = ['name', 'description', 'start_date', 'deadline', 'user_id'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'deadline' => 'date',
        ];
    }

    public function issues(): HasMany
    {
        return $this->hasMany(Issue::class, 'project_id');
    }

    public function pronari(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function anetaret(): BelongsToMany
{
    return $this->belongsToMany(User::class, 'project_user', 'project_id', 'user_id');
}
}