<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'department',
        'position',
        'date_of_joining',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'date_of_joining' => 'date',
            'is_active' => 'boolean',
        ];
    }
}
