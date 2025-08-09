<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Courses;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use function PHPUnit\Framework\fileExists;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admin = User::where('type', '1')->get();
        return response()->view('dashboard.admin.index', ['admins' => $admin]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return response()->view('dashboard.admin.create');
        return redirect()->back();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)

    {
        try {
            $request->validate([
                'name' => 'required',
                'email' => 'required',
                'password' => 'required|max:12|min:6',
            ]);


            $admin = new User();
            $admin->name = $request->input('name');
            $admin->email = $request->input('email');
            $admin->type = 0;
            $admin->password = Hash::make($request->input('password'));
            if ($request->hasFile('image')) {
                $imageName = time() . '.' . $request->image->extension();
                $request->image->move(public_path('images/admins'), $imageName);
                $admin->image = $imageName;
            }
            $admin->save();
            toastr()->success('Data has been Created successfully!');
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $admin = User::where('type', '1')->findOrFail($id);

        return response()->view('dashboard.admin.show', compact(['admin']));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $admin = User::where('type', '1')->findOrFail($id);
        return response()->view('dashboard.admin.edit', compact('admin'));
    }


    public function update(Request $request)
    {
        try {
            $request->validate([
                'name' => 'nullable',
                'email' => 'nullable',
                'password' => 'nullable',
                'image' => 'nullable',
            ]);

            $admin = User::findOrFail($request->id);
            $old_password = $admin->password;
            $admin->name = $request->input('name');
            $admin->email = $request->input('email');
            if ($request->new_password != null) {
                if (Hash::check($request->old_password, $admin->password)) {
                    $new_password = Hash::make($request->new_password);
                    $admin->password = $new_password;
                } else {
                    toastr()->error('old password is incorrect');
                    return redirect()->back();
                }
            }
            if ($request->hasFile('image')) {
                $imageName = time() . '.' . $request->image->extension();
                //dd(file_exists(public_path('images/admins/' . $admin->image)));
                if (file_exists(public_path('images/admins/' . $admin->image)) && !empty($admin->image)) {
                    unlink(public_path('images/admins/' . $admin->image));
                }
                $request->image->move(public_path('images/admins/'), $imageName);
                $admin->image = $imageName;
            }
            $admin->save();
            toastr()->success('Data has been Updated successfully!');
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {

        $admin = User::where('type', '=', '1')->findOrFail($request->id);

        if (file_exists(public_path('/images/admins/' . $admin->image)) && $admin->image != null){
            unlink(public_path('/images/admins/' . $admin->image));
        }


        $admin->delete();
        toastr()->success('Data has been Deleted successfully!');
        return redirect()->back();
    }
}
