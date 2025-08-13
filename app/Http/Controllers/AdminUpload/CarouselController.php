<?php

namespace App\Http\Controllers\AdminUpload;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Carousel;
class CarouselController extends Controller
{
    // public function index()
    // {
    //     $carousels = Carousel::all();
    //     return view('adminupload.carousels.create', compact('carousels'));
    // }

    public function create()
    {
        $carousels = Carousel::latest()->get();
        return view('adminupload.carousels.create',compact('carousels'));
    }   

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string',
            'subtitle' => 'nullable|string',
            'paragraph' => 'nullable|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $path = $request->file('image')->store('carousels', 'public');

        Carousel::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'paragraph' => $request->paragraph,
            'image' => $path,
        ]);

         return redirect()->back()->with('success', 'Carousel added successfully!');
    }
    public function edit(Carousel $carousel)
{
    return view('adminupload.carousels.edit', compact('carousel'));
}
public function update(Request $request, Carousel $carousel)
{
    $request->validate([
        'title' => 'nullable|string',
        'subtitle' => 'nullable|string',
        'paragraph' => 'nullable|string',
        'image' => 'nullable|image|max:2048',
    ]);

    $carousel->title = $request->title;
    $carousel->subtitle = $request->subtitle;
    $carousel->paragraph = $request->paragraph;

    if ($request->hasFile('image')) {
        $carousel->image = $request->file('image')->store('carousels', 'public');
    }

    $carousel->save();

   return redirect()->route('admin.carousels.create')->with('success', 'Carousel updated successfully!');
}
public function destroy(Carousel $carousel)
{
    $carousel->delete();
    return redirect()->back()->with('success', 'Carousel deleted successfully!');
}

}
