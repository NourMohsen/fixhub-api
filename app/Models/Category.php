<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $fillable = ['name', 'image'];
    protected $guarded = ['is_active'];
    protected $hidden = ['created_at', 'updated_at'];
    protected $casts = [
        'is_active' => 'boolean',
    ];
}
