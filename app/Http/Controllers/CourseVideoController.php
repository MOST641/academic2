<?php

namespace App\Http\Controllers;

use App\Models\Courses;
use App\Models\CourseVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseVideoController extends Controller
{
    public function index()
    {
        //$courses = Courses::where('trainer_id', '=', Auth::user()->id)->get();
        
      
            $CourseVideo = CourseVideo::all();
            // dd($CourseVideo);
       
        return view('dashboard.courses_videos.index', compact('CourseVideo'));
        
    }
    public function create()
    {
        $courses = Courses::where('trainer_id', '=', auth()->user()->id)->get();
        // dd($courses);
        return view('dashboard.courses_videos.create', compact('courses'));
    }
    public function store(Request $request)
    {
        try {
            $request->validate([
                'course_id' => 'required',
                'title' => 'required',
                'path' => 'required',

            ]);

            $video = new CourseVideo();
            $video->course_id = $request->input('course_id');
            $video->name = $request->input('title');


            if ($request->hasFile('path')) {
                $imageName = time() . '.' . $request->path->extension();
                $request->path->move(public_path('images/courses-video/'), $imageName);
                $video->path = $imageName;
            }

            $video->save();
            toastr()->success('video has been Created successfully!');
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show()
    {
    }
    public function edit($id)
    {
        $courses = Courses::where('trainer_id', '=', auth()->user()->id)->get();
        $video = CourseVideo::findOrFail($id);

        return view('dashboard.courses_videos.edit', compact('video', 'courses'));
    }
    public function update(Request $request)
    {
        try {
            $request->validate([
                'course_id' => 'nullable',
                'title' => 'nullable',
                'path' => 'nullable',

            ]);

            $video = CourseVideo::findOrFail($request->id);
            $video->course_id = $request->input('course_id');
            $video->name = $request->input('title');


            if ($request->hasFile('path')) {
                //dd(file_exists(public_path('/images/courses-video/' . $video->path)) && !empty($video->path));
                if (file_exists(public_path('/images/courses-video/' . $video->path)) && !empty($video->path)) {
                    unlink(public_path('/images/courses-video/' . $video->path));
                }
                $imageName = time() . '.' . $request->path->extension();
                $request->path->move(public_path('images/courses-video/'), $imageName);
                $video->path = $imageName;
            }

            $video->save();
            toastr()->success('video has been Updated successfully!');
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function destroy($id)
    {
        $video = CourseVideo::findOrfail($id);

        if (file_exists(public_path('/images/courses-video/' . $video->path)) && !empty($video->path)) {
            unlink(public_path('/images/courses-video/' . $video->path));
        }
        $video->delete();
        toastr()->success('Data has been Deleted successfully!');
        return redirect()->back();
    }
}
