<?php

namespace App\Http\Controllers;

use App\Models\Celebration;
use App\Support\SafeImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CelebrationController extends Controller
{
    public function index(Request $request)
    {
        return view('celebration.index', ['mine' => $request->user()
            ? Celebration::where('user_id', $request->user()->id)->latest()->limit(12)->get() : collect()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'class_name' => 'required|string|max:30',
            'score'      => 'required|numeric|min:0|max:100',
            'photo'      => 'nullable|image|mimes:jpeg,png,gif,webp|max:4096|dimensions:max_width=4000,max_height=4000',
        ]);

        do {
            $slug = Str::random(8);
        } while (Celebration::withTrashed()->where('slug', $slug)->exists());

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = 'uploads/celebrations/' . $slug . '_' . Str::random(12) . '.jpg';
            if (!SafeImage::store($request->file('photo')->getRealPath(), public_path($photoPath))) {
                throw ValidationException::withMessages(['photo' => 'We could not read that photo. Try another JPEG, PNG or WebP image.']);
            }
        }

        Celebration::create([
            'slug' => $slug, 'user_id' => $request->user()->id, 'name' => $data['name'],
            'class_name' => $data['class_name'], 'score' => $data['score'], 'photo_path' => $photoPath,
        ]);

        return redirect()->route('celebration.show', $slug);
    }

    public function show($slug)
    {
        $celebration = Celebration::where('slug', $slug)->firstOrFail();

        return view('celebration.show', compact('celebration'));
    }

    public function destroy(Request $request, $slug)
    {
        Celebration::where('slug', $slug)->where('user_id', $request->user()->id)->firstOrFail()->delete();

        return redirect()->route('celebration.index')->with('success', 'Celebration page removed. Its link no longer works.');
    }
}
