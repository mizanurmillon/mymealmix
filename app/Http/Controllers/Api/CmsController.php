<?php

namespace App\Http\Controllers\Api;

use App\Enum\Page;
use App\Models\Cms;
use App\Enum\PageSection;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CmsController extends Controller
{
    use ApiResponse;
    
    public function getLandingPageContent()
    {
        $hero_section = Cms::query()
                            ->select('title','description','file_url')
                            ->where('page_name',  Page::HOME->value)
                            ->where('section_name', PageSection::HERO_SECTION->value)
                            ->where('status', 'active')
                            ->first();

        $how_it_work = Cms::query()
                            ->select('title', 'sub_title','file_url')
                            ->where('page_name',  Page::HOME->value)
                            ->where('section_name', PageSection::HOW_IT_WORKS->value)
                            ->where('status', 'active')
                            ->first();

        $works_step = Cms::query()
                            ->select('title', 'description','file_url')
                            ->where('page_name',  Page::HOME->value)
                            ->where('section_name', PageSection::WORKS_STEP->value)
                            ->where('status', 'active')
                            ->limit(4)
                            ->get();
        
        $feature_section = Cms::query()
                            ->select('title','file_url')
                            ->where('page_name',  Page::HOME->value)
                            ->where('section_name', PageSection::FEATURE_SECTION->value)
                            ->where('status', 'active')
                            ->first();
        
        $footer_section = Cms::query()
                            ->select('title', 'description','play_store_app_url','app_store_app_url','file_url')
                            ->where('page_name',  Page::HOME->value)
                            ->where('section_name', PageSection::FOOTER_SECTION->value)
                            ->where('status', 'active')
                            ->first();

        

        $data = [
            'hero_section' => $hero_section,
            'how_it_work' => [
                'title' => $how_it_work->title,
                'sub_title' => $how_it_work->sub_title,
                'file_url' => $how_it_work->file_url,
                'steps' => $works_step
            ],
            'feature_section' => $feature_section,
            'footer_section' => $footer_section
        ];

        return $this->success($data, 'Home Page fetch Successful!', 200);
    }
}
