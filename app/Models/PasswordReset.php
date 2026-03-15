<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasswordReset extends Model
{
    use HasFactory;

    public $timestamps = false; // only created_at column exists
       protected $table = 'password_resets';
        protected $fillable = [
            'email',
            'token',
            'created_at',
        ];
}
