<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Cliente extends Authenticatable
{
    // Indicate the table associated with the model
    protected $table = 'clientes';

    // Define the primary key for the model
    protected $fillable = [
        'name',
        'lastname',
        'phone',
        'email',
        'address',
        'password',
        'picture', // Add this line for the profile picture
        // 'birthdate', // Uncomment if you add a birthdate field
    ];

    // Define the hidden attributes
    protected $hidden = [
        'password',
        'remember_token',
    ];
}
