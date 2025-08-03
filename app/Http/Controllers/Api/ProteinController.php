<?php

namespace App\Http\Controllers\Api;

use App\Models\Protein;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProteinController extends Controller
{
    use ApiResponse;
    
    public function getProteins()
    {
        $data = Protein::where('status', 'active')->latest()->get();

        if (empty($data)) {
            return $this->error('No Proteins found', 404);
        }

        return $this->success($data, 'Proteins fetched successfully', 200);

    }
}
