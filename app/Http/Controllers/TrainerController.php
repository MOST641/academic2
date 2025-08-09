<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Constraint\Count;

class TrainerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trainer = User::where('type', 2)->get();
        return response()->view('dashboard.trainer.index', ['trainers' => $trainer]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        // $trainers = Trainer::all();
        // compact('trainers')
        return response()->view('dashboard.trainer.create');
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
                'password' => 'nullable',
                'image' => 'nullable',
            ]);

            $trainer = new User();
            $trainer->name = $request->input('name');
            $trainer->email = $request->input('email');
            $trainer->type = 2;
            $trainer->password = Hash::make($request->input('password'));

            if ($request->hasFile('image')) {
                $imageName = time() . '.' . $request->image->extension();
                $request->image->move(public_path('images/trainers'), $imageName);
                $trainer->image = $imageName;
            }

            $trainer->save();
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
        //dd($id);
        $tranier = User::where('type', 2)->findOrFail($id);
        return view('dashboard.trainer.edit', compact(['tranier']));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tranier = User::where('type', 2)->find($id);
        return response()->view('dashboard.trainer.edit', compact(['tranier']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required',
                'email' => 'required',
                'password' => 'nullable',
                'image' => 'nullable',
            ]);

            $trainer =  User::where('type','2')->findOrfail($request->id);
            $trainer->name = $request->input('name');
            $trainer->email = $request->input('email');
            $old_password = $request->password;
            if ($request->new_password != null) {
                if (Hash::check($request->old_password, $trainer->password)) {
                    $new_password = Hash::make($request->new_password);
                    $trainer->password = $new_password;
                } else {
                    toastr()->error('old password is incorrect');
                    return redirect()->back();
                }
            }

            if ($request->hasFile('image')) {
                $imageName = time() . '.' . $request->image->extension();
                //dd($imageName);
                if (file_exists(public_path('images/trainers/' . $trainer->image)) && !empty($trainer->imagee)) {
                    unlink(public_path('images/trainers/' . $trainer->image));
                }
                $request->image->move(public_path('/images/trainers/'), $imageName);
                $trainer->image = $imageName;
            }
            $trainer->save();
            toastr()->success('Data has been Created successfully!');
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

        $trainer = User::where('type', 2)->find($request->id);
       // $trainer = Trainer::findOrFail($request->id);
        if (file_exists(public_path('/images/trainers/' . $trainer->imag))) {
            unlink(public_path('/images/trainers/' . $trainer->imag));
        }
        $trainer->delete();
        toastr()->success('Data has been Deleted successfully!');
        return redirect()->back();
    }
}
