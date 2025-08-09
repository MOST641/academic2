<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use function Ramsey\Uuid\v1;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $user = User::all();
        return view('academic.Layout', compact('user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return response()->view('academic.profile', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        //return $request->all();
        try {
            $request->validate([
                'name' => 'nullable',
                'email' => 'nullable',
                'password' => 'nullable',
                'image' => 'nullable',
            ]);

            $user =  User::findOrfail($request->id);
            $old_password = $user->password;

            $user->name = $request->name;
            $user->email = $request->email;

            if ($request->new_password != null) {
                if (Hash::check($request->old_password, $user->password)) {
                    $new_password = Hash::make($request->new_password);
                    $user->password = $new_password;
                } else {
                    toastr()->error('old password is incorrect');
                    return redirect()->back();
                }
            }
            if ($request->hasFile('image')) {
                $imageName = time() . '.' . $request->image->extension();
                //dd(file_exists(public_path('images/users/' . $user->image)));
                if (file_exists(public_path('images/users/' . $user->image)) && !empty($user->image)) {
                    unlink(public_path('images/users/' . $user->image));
                }
                $request->image->move(public_path('images/users/'), $imageName);
                $user->image = $imageName;
            }
            // if ($request->hasFile('image')) {
            //     $imageName = time() . '.' . $request->image->extension();
            //     if (file_exists(public_path('images/users/' . $user->image))) {
            //         unlink(public_path('images/users/' . $user->image));
            //     }
            //     $request->image->move(public_path('/images/users/'), $imageName);
            //     $user->image = $imageName;
            // }

            $user->save();
            toastr()->success('Data has been Created successfully!');
            return redirect()->back();
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
