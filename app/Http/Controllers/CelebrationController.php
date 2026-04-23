<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Celebration;
use Illuminate\Support\Str;

class CelebrationController extends Controller
{
    public function index()
    {
        return view('celebration.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'class_name' => 'required|string|max:30',
            'score'      => 'required|numeric|min:0|max:100',
            'photo'      => 'nullable|image|max:4096',
        ]);

        $slug = Str::random(7);
        while (Celebration::where('slug', $slug)->exists()) {
            $slug = Str::random(7);
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file     = $request->file('photo');
            $filename = $slug . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/celebrations'), $filename);
            $photoPath = 'uploads/celebrations/' . $filename;
        }

        Celebration::create([
            'slug'       => $slug,
            'name'       => $request->name,
            'class_name' => $request->class_name,
            'score'      => $request->score,
            'photo_path' => $photoPath,
        ]);

        return redirect()->route('celebration.show', $slug);
    }

    public function show($slug)
    {
        $celebration = Celebration::where('slug', $slug)->firstOrFail();
        return view('celebration.show', compact('celebration'));
    }
}
