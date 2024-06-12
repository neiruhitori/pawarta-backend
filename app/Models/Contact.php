<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'email', 'user_id'];

    public $timestamps = false; 
    public function groups()
    {
        return $this->belongsToMany(Group::class, 'contact_group', 'contact_id');
    }
}
