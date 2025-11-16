<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'head_of_department', 'image'
    ];

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }
}
