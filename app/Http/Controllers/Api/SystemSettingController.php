<?php

namespace App\Http\Controllers\Api;

use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\SystemSetting;
use App\Http\Controllers\Controller;

class SystemSettingController extends Controller
{
    use ApiResponse;
    public function getSystemSetting()
    {
        $data = SystemSetting::where('id', 1)->select('id','system_name', 'email', 'logo', 'favicon')->first();

        if ($data) {
            return $this->success($data, 'Setting fetched successfully', 200);
        }

        return $this->error([], 'Setting not found', 404);
    }
}
