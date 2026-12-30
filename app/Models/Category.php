<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'image'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function Service(): HasMany
    {
        return $this->hasMany(Service::class);
    }
}
