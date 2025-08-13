<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
class UserController extends Controller
{
    public function activate($id)
    {
        $user = User::findOrFail($id);
        $user->active = true;
        $user->save();

        return redirect()
            ->route('admin.users')
            ->with('success', 'User successfully activated.');
    }

    public function deactivate($id)
    {
        $user = User::findOrFail($id);
        $user->active = false;
        $user->save();

        return redirect()
            ->route('admin.users')
            ->with('success', 'User successfully deleted.');
    }

    // public function index(Request $request)
    // {
    //     $search = $request->input('search');

    //     $users = User::query();

    //     // Filter by search first
    //     if ($search) {
    //         $users->where(function ($query) use ($search) {
    //             $query->where('name', 'LIKE', "%{$search}%")
    //                 ->orWhere('place', 'LIKE', "%{$search}%");

    //         });
    //     }

    //     // Filter by active or inactive
    //     if ($search == 'deactive') {
    //         $users->where('active', false);
    //     } else {
    //         // Default shows only active
    //         $users->where('active', true);
    //     }

    //     $users = $users->paginate(10);

    //     return view('auth.users.index', compact('users'));
    // }


    public function index(Request $request)
    {
        $search = $request->input('search');
        $active = $request->input('active');

        $users = User::query();

        // Filter by search first
        if ($search) {
            $users->where(function ($query) use ($search) {
                $query->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('place', 'LIKE', "%{$search}%");

            });
        }

        // Filter by active or inactive
        if ($active == '' || $active == '1') {
            // Default shows active
            $users->where('active', true);
        } elseif ($active == '0') {
            $users->where('active', false);
        }

        $users = $users->paginate(10);

        return view('auth.users.index', compact('users'));
    }



    public function create()
    {
        return view('auth.users.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'place' => 'required|string',
            'address' => 'required|string',
            'mobile' => 'required|string|min:10|max:15'
        ]);

        User::create($request->all());

        return redirect()->route('admin.users')->with('success', 'User added successfully.');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('auth.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'place' => 'required|string',
            'address' => 'required|string',
            'mobile' => 'required|string|min:10|max:15'
        ]);

        $user = User::findOrFail($id);
        $user->update($request->all());

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }
    // public function destroy($id)
    // {
    //     User::findOrFail($id)->delete();

    //     return redirect()
    //         ->route('admin.users')
    //         ->with('success', 'User deleted successfully.');
    // }

}
