<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'project_url',
    ];

    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(
            Technology::class,
            'portfolio_technologies'
        );
    }
}
