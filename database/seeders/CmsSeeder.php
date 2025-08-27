<?php

namespace Database\Seeders;

use App\Enum\Page;
use App\Enum\PageSection;
use App\Models\Cms;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CmsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Cms::insert([
            [
                "page_name" => Page::HOME->value,
                "section_name" => PageSection::HERO_SECTION->value,
                "title" => "What’s for dinner? Shuffle your favorite recipes, get the week's menu",
                'sub_title' => null,
                "description" => "All your favorite recipes, in one fun app! Handwritten, bookmarked or found online — gather them all in the My Meal Mix app. Then let the weekly menu–shuffling fun begin!",
                "file_url" => "backend/images/video.mp4",
                "other" => null,
                "play_store_app_url" => null,
                "app_store_app_url" => null,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "page_name" => Page::HOME->value,
                "section_name" => PageSection::HOW_IT_WORKS->value,
                "title" => "A Fun And Easy Way To Plan Your Meals",
                'sub_title' => 'Easily Add & Find Your Favorite Recipes. Shuffle. Approve. Print!',
                "description" => null,
                "file_url" => 'backend/images/how_it_works.png',
                "other" => null,
                "play_store_app_url" => null,
                "app_store_app_url" => null,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "page_name" => Page::HOME->value,
                "section_name" => PageSection::WORKS_STEP->value,
                "title" => "Add Your Meals",
                'sub_title' => null,
                "description" => 'Easily add your recipes from handwritten notes, cookbooks or website links. Select the appropriate protein, put notes or a http: link. You also get to decide which recipe shows up on a weekday, weekends or any day.',
                "file_url" => 'backend/images/step1.png',
                "other" => null,
                "play_store_app_url" => null,
                "app_store_app_url" => null,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "page_name" => Page::HOME->value,
                "section_name" => PageSection::WORKS_STEP->value,
                "title" => "Print The Week’s Menu",
                'sub_title' => null,
                "description" => 'Like what you see for the week? Print it! Landscape. And keep it on the app to go back and access your notes or links to prepare your meals.',
                "file_url" => 'backend/images/step2.png',
                "other" => null,
                "play_store_app_url" => null,
                "app_store_app_url" => null,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "page_name" => Page::HOME->value,
                "section_name" => PageSection::WORKS_STEP->value,
                "title" => "Shuffle A Week’s Menu",
                'sub_title' => null,
                "description" => 'Press shuffle and get a Sunday to Saturday list of suggested meals. Don’t like it? Shuffle again. Depending on how many recipes you have entered, you can get an almost infinite quantities of combinations.',
                "file_url" => 'backend/images/step3.png',
                "other" => null,
                "play_store_app_url" => null,
                "app_store_app_url" => null,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "page_name" => Page::HOME->value,
                "section_name" => PageSection::WORKS_STEP->value,
                "title" => "Edit/Search Your Meals",
                'sub_title' => null,
                "description" => 'Looking for a specific recipe? Go to your list and search by proteins or keywords. Print the results as needed.',
                "file_url" => 'backend/images/step4.png',
                "other" => null,
                "play_store_app_url" => null,
                "app_store_app_url" => null,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "page_name" => Page::HOME->value,
                "section_name" => PageSection::FEATURE_SECTION->value,
                "title" => "Planning Dinner Made Fun",
                'sub_title' => null,
                "description" => null,
                "file_url" => 'backend/images/Info.png',
                "other" => null,
                "play_store_app_url" => null,
                "app_store_app_url" => null,
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                "page_name" => Page::HOME->value,
                "section_name" => PageSection::FOOTER_SECTION->value,
                "title" => "Get the My Meal Mix  app.",
                'sub_title' => null,
                "description" => 'You can get esimwire on Google play and the app store or by scanning the QR code.',
                "file_url" => 'backend/images/Footer.png',
                "other" => null,
                "play_store_app_url" => "https://play.google.com/store/apps/details?id=com.yannicktherrien.mymealmix",
                "app_store_app_url" => "https://apps.apple.com/app/my-meal-mix/id1666678611",
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
