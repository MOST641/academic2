<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use http\Exception;
use App\Models\User;
use App\Models\Courses;
use App\Models\Trainer;
use App\Models\Category;
use App\Models\CourseVideo;
use Illuminate\Http\Request;
use PHPUnit\Event\Tracer\Tracer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class CoursesController extends Controller
{
    public function coursesAdmin(){
        $courses = Courses::all();
        return response()->view('dashboard.courses.index', ['courses' => $courses]);
    }
    public function index()
    {
        $courses = Courses::where('trainer_id', '=', Auth::user()->id)->get();
       // dd($courses);
        return response()->view('dashboard.courses.index', ['courses' => $courses]);
    }
    public function create()
    {
        $trainers = User::where('type', '2')->get();
        $cats = Category::all();
        return response()->view('dashboard.courses.create', compact(['trainers', 'cats']));
    }

    public function store(Request $request)
    {

        try {
            $request->validate([
                'course_name' => 'required',
                'course_description' => 'required',
                'trainer_id' => 'required',
                'cat_id' => 'required',
                'course_price' => 'required',
                'course_image' => 'required',
            ]);

            $course = new Courses();
            $course->course_name = $request->input('course_name');
            $course->course_description = $request->input('course_description');
            $course->course_price = $request->input('course_price');
            $course->trainer_id = $request->input('trainer_id');
            $course->cat_id = $request->input('cat_id');

            if ($request->hasFile('course_image')) {
                $imageName = time() . '.' . $request->course_image->extension();
                $request->course_image->move(public_path('images/courses'), $imageName);
                $course->course_image = $imageName;
            }

            $course->save();
            toastr()->success('Data has been Created successfully!');
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
    public function show($id)
    {
        $course_v = CourseVideo::where('course_id', $id)->get();
        $course = Courses::where('id', $id)->first();
        return response()->view('dashboard.courses.show', compact(['course_v', 'course']));
    }
    public function edit($id)
    {
        $course = Courses::findOrFail($id);
        $cats = Category::all();
        $trainers = User::where('type', '2')->get();
        //dd($trainers);
        return response()->view('dashboard.courses.edit', compact(['course', 'trainers', 'cats']));
    }


    public function update(Request $request)
    {
        try {
            $request->validate([
                'course_name' => 'required',
                'course_description' => 'required',
                'trainer_id' => 'required',
                'cat_id' => 'required',
                'course_price' => 'required',
                'course_image' => 'nullable'
            ], [
                'course_name.required' => 'حقل اسم الدورة مطلوب',
                'course_description.required' => 'حقل وصف الدورة مطلوب',
                'trainer_id.required' => 'حقل رقم المدرب مطلوب',
                'cat_id.required' => 'حقل رقم الصنف مطلوب',
                'course_price.required' => 'حقل اسم سعر الدورة مطلوب',
                'course_image.required' => 'حقل اسم صورة الدورة مطلوب'
            ]);
            $course = Courses::findOrFail($request->id);
            $course->course_name = $request->course_name;
            $course->course_description = $request->course_description;
            $course->trainer_id = $request->trainer_id;
            $course->cat_id = $request->cat_id;
            $course->course_price = $request->course_price;


            if ($request->hasFile('course_image')) {
                $imageName = time() . '.' . $request->course_image->extension();
                if (file_exists(public_path('/images/courses/' . $course->course_image))) {
                    unlink(public_path('/images/courses/' . $course->course_image));
                }
                $request->course_image->move(public_path('images/courses'), $imageName);
                $course->course_image = $imageName;
            }
            $course->save();
            toastr()->success('Data has been Updated successfully!');
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(Request $request)
    {
        $course = Courses::findOrFail($request->id);
        if (file_exists(public_path('/images/courses/' . $course->course_image))) {
            unlink(public_path('/images/courses/' . $course->course_image));
        }
        $course->delete();
        toastr()->success('Data has been Deleted successfully!');
        return redirect()->back();
    }
}
