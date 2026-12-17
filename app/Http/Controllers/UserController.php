<?php

namespace App\Http\Controllers;

use App\Models\BlogUser;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogUser::query()
            ->with('status')
            ->withCount('blogs');

        if ($request->filled('q')) {
            $term = '%' . mb_strtolower(trim($request->q)) . '%';
            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(email) LIKE ?', [$term]);
            });
        }

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        $users = $query->orderBy('blogusers_id')->paginate(10)->withQueryString();
        $statuses = Status::all();

        return view('user.list', compact('users', 'statuses'));
    }

    public function create()
    {
        $statuses = Status::all();

        return view('user.add', compact('statuses'));
    }

    public function addUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:blogusers,email',
            'status_id' => 'nullable|exists:statuses,id',
        ]);

        BlogUser::create($validated);

        return redirect()->route('user.list')->with('success', 'User saved');
    }

    public function edit($id)
    {
        $user = BlogUser::findOrFail($id);
        $statuses = Status::all();

        return view('user.edit', compact('user', 'statuses'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = BlogUser::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('blogusers', 'email')->ignore($user->blogusers_id, 'blogusers_id'),
            ],
            'status_id' => 'nullable|exists:statuses,id',
        ]);

        $user->update($validated);

        return redirect()->route('user.list')->with('success', 'User updated');
    }

    public function deleteUser($id)
    {
        $user = BlogUser::findOrFail($id);
        $user->delete();

        return redirect()->route('user.list')->with('success', 'User moved to trash');
    }
}
