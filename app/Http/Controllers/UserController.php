<?php

namespace App\Http\Controllers;

use App\Models\BlogUser;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $allowedSorts = [
            'name' => 'blogusers.name',
            'email' => 'blogusers.email',
            'status' => 'statuses.display_name',
            'blogs_count' => 'blogs_count',
            'created_at' => 'blogusers.created_at',
        ];

        $sort = $request->input('sort');
        $direction = strtolower((string) $request->input('direction', 'asc')) === 'desc' ? 'desc' : 'asc';

        $query = BlogUser::query()
            ->leftJoin('statuses', 'blogusers.status_id', '=', 'statuses.id')
            ->select('blogusers.*')
            ->with('status')
            ->withCount('blogs');

        if ($request->filled('q')) {
            $term = '%' . mb_strtolower(trim($request->q)) . '%';
            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(blogusers.name) LIKE ?', [$term])
                    ->orWhereRaw('LOWER(blogusers.email) LIKE ?', [$term]);
            });
        }

        if ($request->filled('status_id')) {
            $query->where('blogusers.status_id', $request->status_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('blogusers.created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('blogusers.created_at', '<=', $request->date_to);
        }

        if ($sort && array_key_exists($sort, $allowedSorts)) {
            $query->orderBy($allowedSorts[$sort], $direction)
                ->orderBy('blogusers.blogusers_id');
        } else {
            $query->orderBy('blogusers.blogusers_id');
        }

        $users = $query->paginate(10)->withQueryString();
        $statuses = Status::all();

        return view('user.list', compact('users', 'statuses', 'sort', 'direction'));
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

    public function bulkDestroy(Request $request)
    {
        $ids = collect((array) $request->input('ids', []))
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return redirect()->route('user.list')->with('warning', 'No valid users were selected.');
        }

        $deletedCount = DB::transaction(function () use ($ids) {
            $users = BlogUser::whereIn('blogusers_id', $ids)->get();
            foreach ($users as $user) {
                $user->delete();
            }

            return $users->count();
        });

        if ($deletedCount === 0) {
            return redirect()->route('user.list')->with('warning', 'Selected users were already deleted or not found.');
        }

        $label = Str::plural('user', $deletedCount);

        return redirect()->route('user.list')->with('success', "{$deletedCount} {$label} moved to trash");
    }
}
