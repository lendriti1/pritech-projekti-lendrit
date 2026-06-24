<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Issue extends Model
{
    use HasFactory;

    protected $fillable = ['project_id', 'title', 'description', 'status', 'priority', 'due_date'];

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
        ];
    }

    public function projekti(): BelongsTo
    {
        return $this->belongsTo(Projekti::class, 'project_id');
    }

    public function komentet(): HasMany
    {
        return $this->hasMany(Komenti::class, 'issue_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'issue_tag');
    }

    public function anetaret(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'issue_user');
    }
}