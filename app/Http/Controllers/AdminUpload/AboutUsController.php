<?php

namespace App\Http\Controllers\AdminUpload;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{

    public function index()
    {
       $abouts = AboutSection::all();
        return view('adminfronted.about', compact('abouts'));
    }
  public function create()
{
   $abouts = AboutSection::all();
    return view('adminupload.aboutus.create', compact('abouts'));
}

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'heading' => 'required',
            'description' => 'required',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $imagePath = $request->file('image')->store('about_us', 'public');

        AboutSection::create([
            'title' => $request->title,
            'heading' => $request->heading,
            'description' => $request->description,
            'image_path' => $imagePath,
        ]);

        return redirect()->back()->with('success', 'About section added successfully.');
    }
    public function destroy($id)
{
    $about = AboutSection::findOrFail($id);

    // Delete image file if needed
    if ($about->image_path && \Storage::disk('public')->exists($about->image_path)) {
        \Storage::disk('public')->delete($about->image_path);
    }

    $about->delete();

    return redirect()->back()->with('success', 'About section deleted successfully.');
}
// Show Edit Form
public function edit($id)
{
    $about = AboutSection::findOrFail($id);
    $abouts = AboutSection::all(); // To show existing entries below the form
    return view('adminupload.aboutus.create', compact('about', 'abouts'));
}

// Update Logic
public function update(Request $request, $id)
{
    $request->validate([
        'title' => 'required',
        'heading' => 'required',
        'description' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $about = AboutSection::findOrFail($id);

    // If new image is uploaded
    if ($request->hasFile('image')) {
        if ($about->image_path && \Storage::disk('public')->exists($about->image_path)) {
            \Storage::disk('public')->delete($about->image_path);
        }
        $imagePath = $request->file('image')->store('about_us', 'public');
        $about->image_path = $imagePath;
    }

    $about->update([
        'title' => $request->title,
        'heading' => $request->heading,
        'description' => $request->description,
        'image_path' => $about->image_path,
    ]);

    return redirect()->route('admin.about.create')->with('success', 'About section updated successfully.');
}



}
