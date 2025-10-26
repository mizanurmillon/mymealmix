<?php

namespace App\Http\Controllers\Web\Backend;

use App\Enum\Page;
use App\Models\Cms;
use App\Enum\PageSection;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FeatureSectionController extends Controller
{
    /**
     * Shows the feature section index page.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(){
        $feature_section = Cms::where('page_name', Page::HOME->value)->where('section_name', PageSection::FEATURE_SECTION->value)->first();
        return view('backend.layouts.feature_section.index', compact('feature_section'));
    }

    /**
     * Updates the feature section content.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request){
        
        $request->validate([
            'title' => 'required|string|max:255',
            'file_url' => 'nullable|file|mimes:jpg,jpeg,png,gif,svg,webp|max:50120', 
        ]);

        $feature_section = Cms::where('page_name', Page::HOME->value)->where('section_name', PageSection::FEATURE_SECTION->value)->first();

        if ($request->hasFile('file_url')) {
            if (file_exists(public_path($feature_section->file_url))) {
                unlink(public_path($feature_section->file_url));
            }
            $file     = $request->file('file_url');
            $fileName = uploadImage($file, 'cms/feature_section');
        } else {
            $fileName = $feature_section->file_url;
        }

        $feature_section->title = $request->title;
        $feature_section->file_url = $fileName;
        $feature_section->save();

        return redirect()->route('admin.feature_section.index')->with('t-success', 'Feature Section Updated Successfully');

    }
}
