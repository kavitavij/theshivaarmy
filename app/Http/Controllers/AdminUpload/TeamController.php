<?php

namespace App\Http\Controllers\AdminUpload;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
        public function index()
{
    $teams = Team::all();
    return view('adminfronted.team', compact('teams'));
}

    public function create()
    {
        $teams = Team::all();
        return view('adminupload.teams.create', compact('teams'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $request->file('image')->store('teams', 'public');

        Team::create([
            'title' => $request->title,
            'image_path' => $path,
        ]);

        return redirect()->back()->with('success', 'Team added successfully!');
    }
    public function edit($id)
    {
        $team = Team::findOrFail($id);
        $teams = Team::all();
        return view('adminupload.teams.create', compact('team', 'teams'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $team = Team::findOrFail($id);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($team->image_path && \Storage::disk('public')->exists($team->image_path)) {
                \Storage::disk('public')->delete($team->image_path);
            }

            $path = $request->file('image')->store('teams', 'public');
            $team->image_path = $path;
        }

        $team->update([
            'title' => $request->title,
            'image_path' => $team->image_path,
        ]);

        return redirect()->route('admin.teams.create')->with('success', 'Team updated successfully!');
    }

    public function destroy($id)
{
    $team = Team::findOrFail($id);

    if ($team->image_path && \Storage::disk('public')->exists($team->image_path)) {
        \Storage::disk('public')->delete($team->image_path);
    }

    $team->delete();

    return redirect()->back()->with('success', 'Team deleted successfully!');
}

}
