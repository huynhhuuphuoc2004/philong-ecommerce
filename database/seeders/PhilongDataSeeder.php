<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Attribute;
use App\Models\AttributeValue;

class PhilongDataSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'PC' => [
                'Thương hiệu' => ['AMD', 'Corsair', 'Intel', 'Asus', 'Dell', 'MSI', 'Gigabyte'],
                'CPU - BỘ XỬ LÝ' => ['Pentium', 'Core i3', 'Core i5', 'Core i7', 'AMD Ryzen'],
            ],
            'Màn hình' => [
                'THƯƠNG HIỆU' => ['Asus', 'Acer', 'AOC', 'BenQ', 'Dell', 'E-Dra', 'Galax', 'Gigabyte', 'LG', 'Lenovo', 'LC-Power', 'HP', 'HKC', 'MSI', 'Samsung', 'ViewSonic', 'VSP'],
                'PHÂN LOẠI' => ['Màn hình Gaming', 'Màn hình đồ họa', 'Màn hình phổ thông', 'Màn hình cong', 'Màn hình phẳng', 'Màn hình cảm ứng'],
                'KÍCH THƯỚC' => ['Từ 18.5 - 21.5 inch', 'Từ 22 - 25 inch', 'Từ 27 - 29 inch', 'Từ 31.5 - 35 inch', 'Trên 35 inch'],
            ],
            'Bàn phím' => [
                'THƯƠNG HIỆU' => ['Logitech', 'Asus', 'E-Dra', 'Razer', 'Corsair', 'Newmen', 'DareU', 'Keychron'],
                'PHÂN LOẠI' => ['Bàn phím cơ', 'Bàn phím giả cơ', 'Bàn phím văn phòng'],
                'KIỂU KẾT NỐI' => ['Có dây', 'Không dây'],
            ],
            'Chuột - Lót chuột' => [
                'THƯƠNG HIỆU' => ['Logitech', 'Asus', 'Aula', 'Razer', 'E-dra', 'DareU', 'Newmen', 'Corsair'],
                'PHÂN LOẠI' => ['Chuột gaming', 'Chuột văn phòng'],
                'PAD - LÓT CHUỘT' => ['Pad Logitech', 'Pad Asus', 'Pad Aula', 'Pad Corsair', 'Pad DareU', 'Pad MSI', 'Pad Razer'],
                'KIỂU KẾT NỐI' => ['Chuột có dây', 'Chuột không dây'],
            ],
            'Tai nghe - Micro - Loa' => [
                'TAI NGHE' => ['Logitech', 'Asus', 'Razer', 'Urbanista', 'Corsair'],
                'MICRO' => ['HyperX', 'Razer', 'Logitech'],
                'KẾT NỐI' => ['Có dây', 'Jack USB', 'Không dây', 'Jack 3.5mm'],
                'LOA' => ['Logitech', 'Edifier', 'Razer', 'Havit', 'Microlab'],
                'PHÂN LOẠI' => ['Loa Bluetooth', 'Loa di dộng', 'Loa Mini', 'Loa vi tính'],
            ],
            'Linh kiện máy tính' => [
                'CPU - BỘ XỬ LÝ' => ['Intel Core i3', 'Intel Core i5', 'Intel Core i7', 'Intel Core i9', 'Intel Xeon', 'AMD Ryzen 3', 'AMD Ryzen 5', 'AMD Ryzen 7', 'AMD Ryzen 9'],
                'MAINBOARD - BO MẠCH' => ['Asus', 'Gigabyte', 'MSI', 'NZXT', 'ASRock'],
                'RAM - BỘ NHỚ TRONG' => ['Ram 8GB', 'Ram 16GB', 'Ram LED RGB', 'Ram G.Skill', 'Ram Kingston', 'Ram Corsair'],
                'PSU - NGUỒN' => ['Nguồn Antec', 'Nguồn Corsair', 'Nguồn CoolerMaster', 'Nguồn NZXT', 'Nguồn Gigabyte'],
                'VGA - CARD MÀN HÌNH' => ['VGA Asus', 'VGA Colorful', 'VGA MSI', 'VGA Gigabyte'],
                'CASE - THÙNG MÁY' => ['Case Corsair', 'Case CoolerMaster', 'Case Deepcool', 'Case Gamdias', 'Case NZXT'],
                'SSD, HDD - Ổ CỨNG' => ['SSD Sata 3', 'SSD M2 Sata 3', 'SSD M2 NVMe', 'Ổ cứng HDD', 'Ổ cứng di động'],
                'HEATSINK - TẢN NHIỆT' => ['Tản nhiệt khí', 'Tản nhiệt nước', 'Quạt tản nhiệt'],
            ],
        ];

        foreach ($data as $catName => $attributes) {
            $category = Category::firstOrCreate(['name' => $catName]);

            foreach ($attributes as $attrName => $values) {
                // Find attribute within this category, or create a new one
                $attribute = $category->attributes()->where('name', $attrName)->first();
                
                if (!$attribute) {
                    $attribute = Attribute::create(['name' => $attrName]);
                    $category->attributes()->attach($attribute->id);
                }

                foreach ($values as $val) {
                    AttributeValue::firstOrCreate([
                        'attribute_id' => $attribute->id,
                        'value' => $val,
                    ]);
                }
            }
        }
    }
}
