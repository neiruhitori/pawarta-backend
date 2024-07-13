<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'message',
        'email',
        'name',
        'status',
        'user_id',
    ];

    public $timestamps = false; // Nonaktifkan timestamps
}
