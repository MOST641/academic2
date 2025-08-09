<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class StatusController extends Controller
{
    //
    public function index()
    {
        // dd(User::where("type", "!=", "1")->get());
        $id = Auth::User()->id;
        //dd($id);
        $ollUser = User::where("id", "!=", $id)->get();
        //dd($ollUser);
        // $ollUser = User::all()->where('type', "!=", "0");
        //
        return view('dashboard.user.index', compact('ollUser'));
    }

    public function create()
    {
        return view('dashboard.user.create');
    }

    public function store(Request $request)
    {


        return User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        toastr()->success('User Created successfully!');
        return redirect()->back();
    }
    public function updateUserType(Request $request)
    {
        $id = $request->id;
        $user = User::where('id', $id)->first();
        $user->type = $request->user_type;
        //dd($user);
        $user->save();
        toastr()->success('User Type Updated successfully!');
        return redirect()->back();
    }
}
