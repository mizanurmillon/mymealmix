<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Protein;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index() {
        $totalUsers = User::where('role', '!=', 'admin')->count();

        $totalProteins = Protein::count();

        
        return view('backend.layouts.index', compact('totalUsers', 'totalProteins'));
    }
}
