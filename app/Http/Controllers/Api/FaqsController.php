<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class FaqsController extends Controller
{
    use ApiResponse;
    
    public function getFaqs()
    {
        $data = Faq::where('status', 'active')->latest()->get();

        if($data->isEmpty()){
            return $this->error([], "No FAQs Found", 404);
        }

        return $this->success($data, "FAQs Fetched Successfully", 200);
    }
}
