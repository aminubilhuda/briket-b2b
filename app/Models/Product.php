<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image_path',
        'calorific_value',
        'ash_content',
        'moisture',
        'fixed_carbon',
        'burning_time',
        'dimensions',
        'is_featured',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_featured' => 'boolean',
        'calorific_value' => 'decimal:2',
        'ash_content' => 'decimal:2',
        'moisture' => 'decimal:2',
        'fixed_carbon' => 'decimal:2',
    ];
}