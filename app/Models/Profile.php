<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_name', 'logo', 'banner', 'vision', 'mission', 'description', 'principal_name', 'principal_photo'
    ];

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }
}
