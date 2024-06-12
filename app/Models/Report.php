<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'reports';

    protected $fillable = [
        'message',
        'telephone',
        'name',
        'status',
        'timestamp',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}