<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = User::where('role', 'user')->latest()->get();
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('name', 'LIKE', "%$searchTerm%");
            }
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('avatar', function ($data) {
                     $url = asset($data->avatar);

                    if(empty($data->avatar)){
                        $url = asset('backend/images/placeholder/image_placeholder.png');
                    }

                    return '<img src="' . $url . '" alt="' . $data->name . '" width="50" height="50" style="border-radius: 50%;">';
                })
                ->addColumn('role', function ($data) {
                    return '<span class="badge badge-primary">' . ucfirst($data->role) . '</span>';
                })
                ->addColumn('created_at', function ($data) {
                    return $data->created_at->format('Y-m-d H:i:s');
                })
                ->rawColumns(['avatar', 'role', 'created_at'])
                ->make();
        }
        return view('backend.layouts.users.index');
    }
}
