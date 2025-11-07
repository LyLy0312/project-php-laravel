<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\News;
use Illuminate\Support\Str;
use Carbon\Carbon;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $items = [
            [
                'title' => 'Khai trương cửa hàng mới tại Quận 1',
                'slug' => Str::slug('Khai trương cửa hàng mới tại Quận 1') . '-' . time(),
                'excerpt' => 'Chúng tôi vừa mở cửa hàng mới với nhiều ưu đãi hấp dẫn.',
                'content' => '<p>MaiCo hân hạnh thông báo khai trương cửa hàng mới tại Quận 1 với nhiều sản phẩm công nghệ chất lượng cao và chương trình khuyến mãi lên đến 20%.</p>',
                'image' => null,
                'is_published' => true,
                'published_at' => $now->subDays(2),
                'created_by' => 1,
            ],
            [
                'title' => 'Bảo hành mở rộng cho một số model',
                'slug' => Str::slug('Bảo hành mở rộng cho một số model') . '-' . (time()+1),
                'excerpt' => 'Chương trình bảo hành mở rộng cho một số laptop chọn lọc.',
                'content' => '<p>Nhằm mang lại trải nghiệm tốt hơn, chúng tôi triển khai bảo hành mở rộng cho các model laptop bán chạy.</p>',
                'image' => null,
                'is_published' => true,
                'published_at' => $now->subDay(),
                'created_by' => 1,
            ],
            [
                'title' => 'Hướng dẫn chọn cấu hình phù hợp cho sinh viên',
                'slug' => Str::slug('Hướng dẫn chọn cấu hình phù hợp cho sinh viên') . '-' . (time()+2),
                'excerpt' => 'Mẹo chọn laptop cho sinh viên: hiệu năng vs ngân sách.',
                'content' => '<p>Nếu bạn là sinh viên cần một chiếc laptop để học tập và lập trình, hãy cân nhắc các yếu tố sau...</p>',
                'image' => null,
                'is_published' => true,
                'published_at' => $now,
                'created_by' => 1,
            ],
        ];

        foreach ($items as $item) {
            News::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
