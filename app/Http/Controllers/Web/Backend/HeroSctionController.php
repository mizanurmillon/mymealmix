<?php

namespace App\Http\Controllers\Web\Backend;

use App\Enum\Page;
use App\Models\Cms;
use App\Enum\PageSection;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HeroSctionController extends Controller
{
    public function index()
    {
        $hero_section = Cms::where('page_name', Page::HOME->value)->where('section_name', PageSection::HERO_SECTION->value)->first();
        return view('backend.layouts.hero_section.index', compact('hero_section'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'file_url' => 'nullable|video|mimes:mp4,mov,mkv,wmv,flv,avi,webm|max:500120',
        ]);
        $hero_section = Cms::where('page_name', Page::HOME->value)->where('section_name', PageSection::HERO_SECTION->value)->first();

        if ($request->hasFile('file_url')) {
            if (file_exists(public_path($hero_section->file_url))) {
                unlink(public_path($hero_section->file_url));
            }
            $file     = $request->file('file_url');
            $fileName = uploadImage($file, 'cms/hero_section');
        } else {
            $fileName = $hero_section->file_url;
        }

        $hero_section->title = $request->title;
        $hero_section->description = $request->description;
        $hero_section->file_url = $fileName;
        $hero_section->save();
        return redirect()->route('admin.hero_section.index')->with('t-success', 'Hero Section Updated Successfully');
    }
}
