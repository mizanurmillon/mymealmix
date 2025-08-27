<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Faq;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class FaqTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        Faq::insert([
            
            [
                'question' => 'Is the app really free?',
                'answer' => 'Yes! But to get rid of the ads and supporting an app you like, please consider upgrading to the premium version. For only $10/year, less than $1 a month!',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'Which languages are supported?',
                'answer' => 'Yes! But to get rid of the ads and supporting an app you like, please consider upgrading to the premium version. For only $10/year, less than $1 a month!',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'Can I use it on both iPhone and Android?',
                'answer' => 'Yes! But to get rid of the ads and supporting an app you like, please consider upgrading to the premium version. For only $10/year, less than $1 a month!',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => ' Do I need internet to use the app?',
                'answer' => 'Yes! But to get rid of the ads and supporting an app you like, please consider upgrading to the premium version. For only $10/year, less than $1 a month!',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'question' => 'How does the app pick meals?',
                'answer' => 'Yes! But to get rid of the ads and supporting an app you like, please consider upgrading to the premium version. For only $10/year, less than $1 a month!',
                'status' => 'active',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
