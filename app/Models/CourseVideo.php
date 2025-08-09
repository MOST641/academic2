<?php

namespace App\Models;

use App\Models\Courses;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseVideo extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'course_video';

    public function Course()
    {
        return $this->belongsTo(Courses::class);
        
    }

}
