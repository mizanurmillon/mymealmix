<?php

namespace App\Http\Controllers\Web\Backend;

use App\Enum\Page;
use App\Enum\PageSection;
use App\Http\Controllers\Controller;
use App\Models\Cms;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class HowItWorksController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Cms::where('page_name', Page::HOME->value)->where('section_name', PageSection::WORKS_STEP->value)->get();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('title', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('icon', function ($data) {
                    $url = asset($data->file_url);

                    if (empty($data->file_url)) {
                        $url = asset('backend/images/placeholder/image_placeholder.png');
                    }

                    return '<img src="' . $url . '" alt="Icon" class="rounded-circle bg-dark p-2"/>';
                })
                ->addColumn('description', function ($data) {
                    $description       = $data->description;
                    $short_description = strlen($description) > 70 ? substr($description, 0, 70) . '...' : $description;
                    return '<p>' . $short_description . '</p>';
                })
                // ->addColumn('status', function ($data) {
                //     $status = ' <div class="form-check form-switch">';
                //     $status .= ' <input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status"';
                //     if ($data->status == "active") {
                //         $status .= "checked";
                //     }
                //     $status .= '><label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label></div>';

                //     return $status;
                // })
                ->addColumn('action', function ($data) {
                    return ' <a href="' . route('admin.works_step.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white btn-sm" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>';
                })
                ->rawColumns(['icon', 'action', 'description'])
                ->make();
        }
        $how_it_works = Cms::where('page_name', Page::HOME->value)->where('section_name', PageSection::HOW_IT_WORKS->value)->first();
        return view('backend.layouts.how_it_works.index', compact('how_it_works'));
    }


    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'sub_title' => 'required|string|max:5000',
            'file_url' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:50120',
        ]);
        $how_it_works = Cms::where('page_name', Page::HOME->value)->where('section_name', PageSection::HOW_IT_WORKS->value)->first();

        if ($request->hasFile('file_url')) {
            if (file_exists(public_path($how_it_works->file_url))) {
                unlink(public_path($how_it_works->file_url));
            }
            $file     = $request->file('file_url');
            $fileName = uploadImage($file, 'cms/how_it_works');
        } else {
            $fileName = $how_it_works->file_url;
        }

        $how_it_works->title = $request->title;
        $how_it_works->sub_title = $request->sub_title;
        $how_it_works->file_url = $fileName;
        $how_it_works->save();
        return redirect()->route('admin.how_it_works.index')->with('t-success', 'How It Works Updated Successfully');
    }

    public function edit($id)
    {
        $works_step = Cms::findOrFail($id);
        return view('backend.layouts.how_it_works.edit', compact('works_step'));
    }

    public function updateStep(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'file_url' => 'nullable|image|mimes:png,jpg,svg,webp|max:5120',
        ]);
        $works_step = Cms::findOrFail($id);

        if ($request->hasFile('file_url')) {
            if (file_exists(public_path($works_step->file_url))) {
                unlink(public_path($works_step->file_url));
            }
            $file     = $request->file('file_url');
            $fileName = uploadImage($file, 'cms/works_step');
        } else {
            $fileName = $works_step->file_url;
        }

        $works_step->title = $request->title;
        $works_step->description = $request->description;
        $works_step->file_url = $fileName;
        $works_step->save();
        return redirect()->route('admin.how_it_works.index')->with('t-success', 'Work Step Updated Successfully');
    }
}
