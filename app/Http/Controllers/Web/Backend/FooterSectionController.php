<?php

namespace App\Http\Controllers\Web\Backend;

use App\Enum\Page;
use App\Enum\PageSection;
use App\Http\Controllers\Controller;
use App\Models\Cms;
use Illuminate\Http\Request;

class FooterSectionController extends Controller
{
    public function index()
    {
        $footer_section = Cms::where('page_name', Page::HOME->value)->where('section_name', PageSection::FOOTER_SECTION->value)->first();
        return view('backend.layouts.footer_section.index', compact('footer_section'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'play_store_app_url' => 'required|url|max:255',
            'app_store_app_url' => 'required|url|max:255',
            'file_url' => 'nullable|file|mimes:jpg,jpeg,png,gif,svg|max:50120', 
        ]);

        $footer_section = Cms::where('page_name', Page::HOME->value)->where('section_name', PageSection::FOOTER_SECTION->value)->first();

        if ($request->hasFile('file_url')) {
            if (file_exists(public_path($footer_section->file_url))) {
                unlink(public_path($footer_section->file_url));
            }
            $file     = $request->file('file_url');
            $fileName = uploadImage($file, 'cms/footer_section');
        } else {
            $fileName = $footer_section->file_url;
        }

        $footer_section->title = $request->title;
        $footer_section->description = $request->description;
        $footer_section->play_store_app_url = $request->play_store_app_url;
        $footer_section->app_store_app_url = $request->app_store_app_url;
        $footer_section->file_url = $fileName;
        $footer_section->save();

        return redirect()->route('admin.footer_section.index')->with('t-success', 'Footer Section Updated Successfully');
    }
    
}
