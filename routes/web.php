<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\CoursesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourseVideoController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\UserController as ControllersUserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
/*------------------------------------------
--------------------------------------------
All auth Routes List
--------------------------------------------
--------------------------------------------*/

Auth::routes();
/*------------------------------------------
--------------------------------------------
page home  Routes
--------------------------------------------
--------------------------------------------*/
Route::get('/', [FrontController::class, 'index']);

/*------------------------------------------
--------------------------------------------
All Normal Users Routes List
--------------------------------------------
--------------------------------------------*/
Route::prefix('')->middleware(['auth', 'user-access:user'])->group(
    function () {
        Route::get('/course/{id}', [FrontController::class, 'show'])->name('course.show');
        Route::get('/home', [FrontController::class, 'index'])->name('home');
    }
);

// Route::get('/home', [FrontController::class, 'index'])->name('home');

Route::prefix('')->group(function () {
    Route::get('/', [FrontController::class, 'index']);

    // Route::view('/', 'academic.home')->name('academic.home');
    // Route::view('/courses', 'academic.CourseDetails')->name('courses');
    Route::view('/about', 'academic.about')->name('academic.about');
    Route::view('/blog', 'academic.blog')->name('academic.blog');
    Route::view('/contact', 'academic.contact')->name('academic.contact');
    // Route::view('/allCourses', 'academic.courses')->name('allcourses');
    Route::get('/allCourses', [FrontController::class, 'allCourses'])->name('allcourses');
    Route::get('/course/{id}', [FrontController::class, 'show'])->name('course.showcourse');
    route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
    route::post('/user/update/', [UserController::class, 'update'])->name('user.update');
    Route::view('/courses', 'academic.CourseDetails')->name('courses');
});
/*------------------------------------------
--------------------------------------------
All Admin Routes List
--------------------------------------------
--------------------------------------------*/

Route::prefix('dashboard')->middleware(['auth', 'user-access:admin'])->group(function () {
    Route::get('/admin/home', [HomeController::class, 'adminHome'])->name('admin.home');
    Route::view('/', 'dashboard.parent')->name('dashboard.home');
    Route::prefix('admin')->group(function () {
        Route::get('/index', [AdminController::class, 'index'])->name('admin.index');
        Route::get('/create', [AdminController::class, 'create'])->name('admin.create');
        Route::get('/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit');
        Route::get('/show/{id}', [AdminController::class, 'show'])->name('admin.show');
        Route::post('store', [AdminController::class, 'store'])->name('admin.store');
        Route::post('/update', [AdminController::class, 'update'])->name('admin.update');
        Route::post('delete/{id}', [AdminController::class, 'destroy'])->name('admin.delete');
        Route::get('/course/{id}', [FrontController::class, 'show'])->name('course.show');
        Route::get('Status', [StatusController::class, 'index'])->name('user.index');
        Route::post('update-user-type', [StatusController::class, 'updateUserType'])->name('updateUserType');

        //Route::get('/logout', [AuthAdminController::class, 'logout'])->name('admin.logout');

        Route::prefix('course')->group(function () {
            Route::get('/', [CoursesController::class, 'coursesAdmin'])->name('coursesadmin.index');
            Route::get('/create', [CoursesController::class, 'create'])->name('coursesadmin.create');
            // Route::get('/edit/{id}', [CoursesController::class, 'edit'])->name('coursesadmin.edit');
            // Route::post('/store', [CoursesController::class, 'store'])->name('courses.store');
            // Route::post('/update', [CoursesController::class, 'update'])->name('courses.update');
            // Route::post('/delete/{id}', [CoursesController::class, 'destroy'])->name('courses.delete');
        });

        /*------------------------------------------
--------------------------------------------
All category Routes List
--------------------------------------------
--------------------------------------------*/
        Route::prefix('category')->group(function () {
            Route::get('/index', [CategoryController::class, 'index'])->name('category.index');
            Route::get('/create', [CategoryController::class, 'create'])->name('category.create');
            Route::get('/edit/{id}', [CategoryController::class, 'destroy'])->name('category.edit');
            Route::post('/store', [CategoryController::class, 'store'])->name('category.store');
            Route::post('/delete/{id}', [CategoryController::class, 'destroy'])->name('category.delete');
        });
    });
});
/*------------------------------------------
--------------------------------------------
All trainer Routes List
--------------------------------------------
--------------------------------------------*/
Route::prefix('trainer')->group(function () {
    Route::get('/index', [TrainerController::class, 'index'])->name('trainer.index');
    Route::get('/create', [TrainerController::class, 'create'])->name('trainer.create');
    Route::get('/edit/{id}', [TrainerController::class, 'edit'])->name('trainer.edit');
    Route::post('/store', [TrainerController::class, 'store'])->name('trainer.store');
    Route::post('/delete/{id}', [TrainerController::class, 'destroy'])->name('trainer.delete');
    Route::post('/update', [TrainerController::class, 'update'])->name('trainer.update');
    Route::get('/course/{id}', [FrontController::class, 'show'])->name('course.show');
});
/*------------------------------------------
--------------------------------------------
All courses Routes List
--------------------------------------------
--------------------------------------------*/
Route::prefix('course')->group(function () {
    Route::get('/index', [CoursesController::class, 'index'])->name('courses.index');
    Route::get('/create', [CoursesController::class, 'create'])->name('courses.create');
    Route::get('/edit/{id}', [CoursesController::class, 'edit'])->name('courses.edit');
    Route::post('/store', [CoursesController::class, 'store'])->name('courses.store');
    Route::post('/update', [CoursesController::class, 'update'])->name('courses.update');
    Route::post('/delete/{id}', [CoursesController::class, 'destroy'])->name('courses.delete');
});
/*------------------------------------------
--------------------------------------------
All Trainer Routes List
--------------------------------------------
--------------------------------------------*/
Route::middleware(['auth', 'user-access:trainer'])->group(function () {

    Route::get('/traner/home', [HomeController::class, 'tranerHome'])->name('trainer.home');
    Route::get('traner/courses/index', [CoursesController::class, 'index'])->name('coursesTraner.index');
    Route::get('traner/courses/show/{id}', [CoursesController::class, 'show'])->name('coursesTraner.show');
    Route::get('traner/courses/create', [CoursesController::class, 'create'])->name('coursesTraner.create');
    Route::get('traner/courses/edit/{id}', [CoursesController::class, 'edit'])->name('coursesTraner.edit');
    Route::post('traner/courses/store', [CoursesController::class, 'store'])->name('courses.store');
    Route::post('traner/courses/update', [CoursesController::class, 'update'])->name('courses.update');
    Route::post('traner/courses/delete/{id}', [CoursesController::class, 'destroy'])->name('courses.delete');

    /*------------------------------------------
--------------------------------------------
All CourseVideo Routes List
--------------------------------------------
--------------------------------------------*/
    Route::get('/index', [CourseVideoController::class, 'index'])->name('video.index');
    Route::get('/create', [CourseVideoController::class, 'create'])->name('video.create');
    Route::get('/edit/{id}', [CourseVideoController::class, 'edit'])->name('video.edit');
    Route::post('/store', [CourseVideoController::class, 'store'])->name('video.store');
    Route::post('/update', [CourseVideoController::class, 'update'])->name('video.update');
    Route::post('/delete/{id}', [CourseVideoController::class, 'destroy'])->name('video.delete');
});

/*------------------------------------------
--------------------------------------------
All user Routes List
--------------------------------------------
--------------------------------------------*/
