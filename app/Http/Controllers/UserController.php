<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function addUser(Request $request){
        $request->validate([
        'first_name' => 'required|max:255',
        'last_name' => 'required|max:255',
        'username' => 'required|max:255',
        'city' => 'required|max:255',
        'zip' => 'required|max:255',
        'status_id' => 'required|exists:statuses,id',
    ]);

        DB::table('users')->insert([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'username' => $request->input('username'),
            'city' => $request->input('city'),
            'zip' => $request->input('zip'),
            'status_id' => $request->input('status_id'),

    ]);

        return redirect()->route('user.list')->with('success', 'User successfully added!');
    }

    public function updateUser(Request $request, $id){
        $request->validate([
        'first_name' => 'required|max:255',
        'last_name' => 'required|max:255',
        'username' => 'required|max:255',
        'city' => 'required|max:255',
        'zip' => 'required|max:255',
        'status_id' => 'required|exists:statuses,id',
    ]);

         DB::table('users')->where('id', $id)->update([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'username' => $request->input('username'),
            'city' => $request->input('city'),
            'zip' => $request->input('zip'),
            'status_id' => $request->input('status_id'),
    ]);

        return redirect()->route('user.list')->with('success', 'User updated successfully!');
    }

    public function getAllUsers(){
        $users = User::with('status')->simplePaginate(15);
        $statuses = DB::table('statuses')->get();
        return view('user.list', compact('users', 'statuses'));
    }

    public function deleteUser($id){
        DB::table('users')->where('id', $id)->delete();
        return redirect('/users')->with('success', 'User moved to trash');
    }
    
    
    public function index(Request $request){
        $users = DB::table('users')
            ->leftJoin('statuses', 'users.status_id', '=', 'statuses.id')
            ->select('users.*', 'statuses.display_name');
        if ($request->q) {
            $users->where(function ($query) use ($request) {
                $query->where('users.first_name', 'like', '%' . $request->q . '%')
                    ->orWhere('users.last_name', 'like', '%' . $request->q . '%')
                    ->orWhere('users.username', 'like', '%' . $request->q . '%');
            });
        }
        if ($request->status_id) {
            $users->where('users.status_id', $request->status_id);
        }
        $users = $users->paginate(10)->withQueryString();
        $statuses = DB::table('statuses')->get();
        return view('user.list', compact('users', 'statuses'));
    }


    public function create(){
        $statuses = DB::table('statuses')->get();
        return view('user.add', compact('statuses'));
    }

    public function edit($id){
        $user = User::findOrFail($id);
        $statuses = DB::table('statuses')->get();
        return view('user.edit', compact('user', 'statuses'));
    }

    



}

