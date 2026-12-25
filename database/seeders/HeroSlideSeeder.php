<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $slides = [
            [
                'title' => 'SMECA Herbal Bathing Soap - Blue Pack',
                'image_url' => '/images/smeca-soap-blue-box.png',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'SMECA Herbal Bathing Soap - Green Pack',
                'image_url' => '/images/smeca-soap-green-box.png',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'SMECA Herbal Bathing Soap - Open Box',
                'image_url' => '/images/smeca-soap-green-open.png',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::updateOrCreate(
                ['image_url' => $slide['image_url']],
                $slide
            );
        }
    }
}
