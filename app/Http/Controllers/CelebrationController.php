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
            'photo'      => 'nullable|image|mimes:jpeg,png,gif,webp|max:4096|dimensions:max_width=4000,max_height=4000',
        ]);

        $slug = Str::random(7);
        while (Celebration::where('slug', $slug)->exists()) {
            $slug = Str::random(7);
        }

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');

            // Verify MIME type server-side (defense-in-depth)
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($file->getMimeType(), $allowedMimes)) {
                return back()->with('error', 'Invalid image format. Only JPEG, PNG, GIF, and WebP are allowed.');
            }

            // Generate a safe, random filename
            $extension = $file->guessExtension() ?: 'jpg';
            $filename  = $slug . '_' . Str::random(8) . '.' . $extension;

            // Ensure the upload directory exists
            $uploadDir = public_path('uploads/celebrations');
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $file->move($uploadDir, $filename);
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
