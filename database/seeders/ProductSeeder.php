<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $courses = [
            [
                'name' => 'دورة حفظ جزء عم',
                'description' => 'شرح وتجويد وحفظ جزء عم للأطفال والناشئين',
                'price' => 0.00,
                'image' => 'https://via.placeholder.com/300'
            ],
            [
                'name' => 'تجويد سورة البقرة',
                'description' => 'دروس مكثفة في أحكام التجويد من خلال سورة البقرة',
                'price' => 50.00,
                'image' => 'https://via.placeholder.com/300'
            ],
            [
                'name' => 'تفسير جزء تبارك',
                'description' => 'فهم معاني الآيات في جزء تبارك مع الشيخ المختص',
                'price' => 0.00,
                'image' => 'https://via.placeholder.com/300'
            ]
        ];

        foreach ($courses as $course) {
            Product::create($course);
        }
    }
}