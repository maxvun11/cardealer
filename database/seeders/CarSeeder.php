<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\CarCategory;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    private const BROCHURE = 'https://www.toyota.com.my/content/dam/malaysia/model-brochures/brochures/GR-Supra-2023-Brochure.pdf';

    private const BRANDS = [
        ['TOYOTA', 'One of the most well known Japanese Brand', 'https://www.hdcarwallpapers.com/thumbs/2023/toyota_corolla_sedan_nightshade_edition_2024_8k-t2.jpg', [
            'Supra' => null,
            'Corolla' => 'https://www.hdcarwallpapers.com/thumbs/2023/toyota_corolla_sedan_nightshade_edition_2024_8k-t2.jpg',
            'Camry' => 'https://wallpapercat.com/w/full/7/7/7/1670076-3840x2160-desktop-4k-toyota-camry-wallpaper-photo.jpg',
            'Hilux' => 'https://images.alphacoders.com/101/thumb-1920-1010856.jpg',
        ]],
        ['NISSAN', 'Well known for its JDM Sport Cars', 'https://images7.alphacoders.com/120/thumb-1920-1200438.jpg', [
            'NSX Acura' => 'https://images6.alphacoders.com/815/815344.jpg',
            'GTR R-34' => 'https://images7.alphacoders.com/120/thumb-1920-1200438.jpg',
            'Fairlady' => 'https://wallpapercave.com/wp/wp6926985.jpg',
            'Skyline' => 'https://images7.alphacoders.com/120/thumb-1920-1200438.jpg',
        ]],
        ['FERRARI', 'Europe Most Wanted', 'https://images3.alphacoders.com/576/thumb-1920-576239.jpg', [
            'F40' => 'https://images3.alphacoders.com/576/thumb-1920-576239.jpg',
            'Moderna' => 'https://cdn.rmsothebys.com/5/e/4/8/d/2/5e48d27ea550efc84c8836ae31be9f5e0f5d1df1.webp',
            'Italia' => 'https://www.funcars.biz/wp-content/uploads/2023/07/1684959048-ferrari-458-002.jpg',
            'Laferarri' => 'https://cdn.ferrari.com/cms/network/media/img/resize/6673fe6251b1d700111f8d73-laferrari_20240627_cover_1300x730_v2',
        ]],
        ['FORD', 'The American Flag', 'https://images2.alphacoders.com/250/thumb-1920-250920.jpg', [
            'Mustang' => 'https://images2.alphacoders.com/250/thumb-1920-250920.jpg',
            'Hellcat' => 'https://images.alphacoders.com/599/thumb-1920-599420.jpg',
            'GT' => 'https://images4.alphacoders.com/139/thumb-1920-1391093.jpg',
            'Focus' => 'https://images3.alphacoders.com/273/thumb-1920-273045.jpg',
        ]],
    ];

    public function run(): void
    {
        foreach (self::BRANDS as [$name, $description, $image, $categories]) {
            $brand = Brand::create(['brandName' => $name, 'description' => $description, 'brandImageURL' => $image]);

            foreach ($categories as $category => $imageURL) {
                $brand->categories()->create(['categoryName' => $category, 'imageURL' => $imageURL ?? asset('images/banner.jpg'), 'brochureLink' => self::BROCHURE]);
            }
        }

        CarCategory::firstWhere('categoryName', 'Supra')->carModels()->createMany([
            ['modelName' => 'Toyota Supra A/T', 'description' => '8-speed ZF automatic with paddle shifters', 'description2' => 'Smooth, effortless, and quicker shifts', 'description3' => 'Slightly heavier weight due to complex automatic system'],
            ['modelName' => 'Toyota Supra M/T', 'description' => '6-speed manual with rev-matching', 'description2' => 'Engaging, hands-on driving with full control', 'description3' => 'Slightly lighter weight due to simpler transmission'],
        ]);
    }
}
