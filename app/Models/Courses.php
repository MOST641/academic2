<?php

namespace App\Models;

use App\Models\CourseVideo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Courses extends Model
{

    use HasFactory, HasFactory, Notifiable;

    public function Image($value)
    {
        if ($value) {
            return asset('images/courses/' . $value);
        } else {
            return asset('images/no-image.png');
        }
        return true;
    }

    protected $guarded = [];

    public function trainer()
    {
        return $this->belongsTo(User::class);
    }
    public function cat()
    {
        return $this->belongsTo(Category::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class,'id');
    }
    public function comment()
    {
        return $this->hasMany(Comment::class);
    }

    public function CourseVideo()
    {
        return $this->hasMany(CourseVideo::class,'course_id','id');
        
    }
}
