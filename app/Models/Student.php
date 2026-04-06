<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Mass assignable fields
    protected $fillable = [
        'first_name',
        'last_name',
        'middle_name',
        'email',
        'phone',
        'gender',
        'birthdate',
        'address',
    ];

    protected $casts = [
    'birthdate' => 'date', // Laravel will convert string to Carbon automatically
];
}