<?php
namespace App\Http\Controllers;

use App\Models\HomeContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomeContentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $home = HomeContent::firstOrCreate();
        return view('dashboard.home.index', compact('home'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $home = HomeContent::firstOrCreate();
        return view('dashboard.home.edit', compact('home'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'hero_title'         => 'required',
            'hero_subtitle'      => 'required',
            'hero_image'         => 'image|nullable|max:3072',
            'about_text'         => 'nullable',
            'about_image'        => 'image|nullable|max:3072',
            'logo_image'         => 'image|nullable|max:2048',
            'email'              => 'nullable|email',
            'contact'            => 'nullable',
            'address'            => 'nullable',
            'instagram_link'     => 'nullable|url',
            'facebook_link'      => 'nullable|url',
            'twitter_link'       => 'nullable|url',
            'tiktok_link'        => 'nullable|url',
            'google_maps_iframe' => 'nullable',
            'luas_wilayah'       => 'nullable|numeric',
        ]);

        $home = HomeContent::firstOrCreate();

        // HERO IMAGE
        if ($request->hasFile('hero_image')) {
            if ($home->hero_image) {
                Storage::disk('public')->delete($home->hero_image);
            }
            $validated['hero_image'] = $request->file('hero_image')
                ->store('hero-images', 'public');
        }

        // ABOUT IMAGE
        if ($request->hasFile('about_image')) {
            if ($home->about_image) {
                Storage::disk('public')->delete($home->about_image);
            }
            $validated['about_image'] = $request->file('about_image')
                ->store('about-images', 'public');
        }

        // LOGO IMAGE
        if ($request->hasFile('logo_image')) {
            if ($home->logo_image) {
                Storage::disk('public')->delete($home->logo_image);
            }
            $validated['logo_image'] = $request->file('logo_image')
                ->store('logo-images', 'public');
        }

        $home->update($validated);

        return redirect('/dashboard/home')->with('success', 'Home updated!');
    }

}
