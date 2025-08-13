<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Protein;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ProteinController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Protein::latest()->get();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('name', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($data) {
                     $url = asset($data->image);

                    if(empty($data->image)){
                        $url = asset('backend/images/placeholder/image_placeholder.png');
                    }

                    return '<img src="' . $url . '">';
                })
                ->addColumn('status', function ($data) {
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status"';
                    if ($data->status == "active") {
                        $status .= "checked";
                    }
                    $status .= '><label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label></div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return ' <a href="' . route('admin.protein.edit', ['id' => $data->id]) . '" type="button" class="btn btn-primary text-white btn-sm" title="Edit">
                              <i class="bi bi-pencil"></i>
                              </a>
                              <button type="button" class="btn btn-danger text-white btn-sm" title="Delete" onclick="showDeleteConfirm(' . $data->id . ')">
                              <i class="bi bi-trash"></i>
                              </button>';
                })
                ->rawColumns(['image', 'status', 'action'])
                ->make();
        }
        return view('backend.layouts.protein.index');
    }

    public function create()
    {
        return view('backend.layouts.protein.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,svg|max:5120|dimensions:max_width=27,max_height=35',
        ]);

        $data = new Protein();
        if($request->hasFile('image')) {
            $image                        = $request->file('image');
            $imageName                    = uploadImage($image, 'Protein');
        }
        $data->name = $request->name;
        $data->image = $imageName;
        $data->save();
        return redirect()->route('admin.protein.index')->with('t-success', 'Protein created successfully');
    }

    public function edit($id)
    {
        $data = Protein::find($id);
        return view('backend.layouts.protein.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'image|mimes:jpeg,png,jpg,svg|max:5120|dimensions:max_width=27,max_height=35',
        ]);

        $data = Protein::find($id);
        if($request->hasFile('image')) {
            if($data->image){
                $previousImagePath = public_path($data->image);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $image                        = $request->file('image');
            $imageName                    = uploadImage($image, 'Protein');
            
        }else{
            $imageName = $data->image;
        }
        $data->name = $request->name;
        $data->image = $imageName;
        $data->save();
        return redirect()->route('admin.protein.index')->with('t-success', 'Protein updated successfully');
    }

    public function status(int $id): JsonResponse {
        $data = Protein::findOrFail($id);
        if ($data->status == 'active') {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        }
    }

    /**
     * Remove the specified dynamic page from the database.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse {
        $page = Protein::findOrFail($id);
        if($page->image){
            $previousImagePath = public_path($page->image);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }
        $page->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }
}
