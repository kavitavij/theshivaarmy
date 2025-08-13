<?php

namespace App\Http\Controllers\AdminUpload;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Achievement;

class AchievementController extends Controller
{
        public function index()
{
    return view('adminfronted.achievement', ['achievements' => Achievement::all()]);
}

    public function create()
    {
        $achievements = Achievement::all();
        return view('adminupload.achievement.create', compact('achievements'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'background_image_path' => 'nullable|image',
        ]);

        if ($request->hasFile('background_image_path')) {
            $data['background_image_path'] = $request->file('background_image_path')->store('achievements', 'public');
        }

        Achievement::create($data);

        return redirect()->route('admin.achievements.index')->with('success', 'Achievement added!');
    }

    public function edit($id)
    {
        $achievement = Achievement::findOrFail($id);
        $achievements = Achievement::all(); // So the list still displays
        return view('adminupload.achievement.create', compact('achievement', 'achievements'));
    }
    public function update(Request $request, $id)
    {
        $achievement = Achievement::findOrFail($id);

        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'background_image_path' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('background_image_path')) {
            // Delete old image if exists
            if ($achievement->background_image_path && \Storage::disk('public')->exists($achievement->background_image_path)) {
                \Storage::disk('public')->delete($achievement->background_image_path);
            }

            $data['background_image_path'] = $request->file('background_image_path')->store('achievements', 'public');
        }

        $achievement->update($data);

        return redirect()->route('admin.achievements.create')->with('success', 'Achievement updated successfully!');
    }

    public function destroy($id)
    {
        $achievement = Achievement::findOrFail($id);

        if ($achievement->background_image_path && \Storage::disk('public')->exists($achievement->background_image_path)) {
            \Storage::disk('public')->delete($achievement->background_image_path);
        }

        $achievement->delete();

        return redirect()->back()->with('success', 'Achievement deleted successfully!');
    }


}
