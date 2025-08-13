<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Collector;
use Illuminate\Support\Facades\Hash;

class CollectorController extends Controller
{
    public function index(Request $request)
    {
        $query = Collector::query();

        if ($request->has('search')) {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }

        // Apply pagination after the conditions
        $collectors = $query->paginate(10);

        return view('auth.collectors.index', compact('collectors'));
    }



    public function create()
    {
        return view('auth.collectors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:collectors,email',
            'phone_number' => 'required|numeric|digits_between:10,12',
            'password' => 'required|min:8'

        ]);

        Collector::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password)
        ]);

        return redirect()->route('admin.collectors.index')->with('success', 'Collector created successfully.');
    }

    public function edit($id)
    {
        $collector = Collector::findOrFail($id);
        return view('auth.collectors.edit', compact('collector'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:collectors,email,' . $id,
            // 'password' => 'required|mix:8'
        ]);

        $collector = Collector::findOrFail($id);
        $collector->update([
            'name' => $request->name,
            'email' => $request->email,
            // 'password'=> $request->password,
        ]);

        return redirect()->route('admin.collectors.index')->with('success', 'Collector updated successfully.');
    }

    public function destroy($id)
    {
        $collector = Collector::findOrFail($id);
        $collector->delete();
        return redirect()->route('admin.collectors.index')->with('success', 'Collector deleted successfully.');
    }
}
