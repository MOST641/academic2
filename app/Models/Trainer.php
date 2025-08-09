<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    use HasFactory;

    protected $guarded = [];
   
    public function courses()
    {
        return $this->hasMany(Courses::class);
    }

   

    // public function getImageAttribute($value)
    // {
    //     if ($value) {
    //         return  asset('images/trainers/' . $value);
    //     } else {
    //         return asset('images/no-image.png');
    //     }
    // }
}
