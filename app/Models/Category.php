<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'dec', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $appends = ['description'];

    protected $hidden = ['dec', 'created_at', 'updated_at'];

    public function getDescriptionAttribute()
    {
        return $this->attributes['dec'] ?? null;
    }
}
