<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_email', 'phone', 'whatsapp', 'facebook',
        'instagram', 'tiktok', 'youtube', 'open_hours', 'message'
    ];
}
