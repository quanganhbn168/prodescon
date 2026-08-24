<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\Page;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestingContentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->create([
            'email' => 'admin@thtmedia.test',
            'name' => 'THTMedia Admin',
            'phone' => '0900000000',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $admin->assignRole('super_admin');

        Language::query()->create([
            'code' => 'vi',
            'name' => 'Tiếng Việt',
            'native_name' => 'Tiếng Việt',
            'is_default' => true,
            'is_active' => true,
            'sort_order' => 10,
        ]);

        $category = PostCategory::query()->where('name->vi', 'Kinh nghiệm xây nhà')->firstOrFail();
        Post::query()->create([
            'post_category_id' => $category->id,
            'name' => ['vi' => 'Bài viết kiểm thử ProDesCons'],
            'summary' => ['vi' => 'Nội dung mẫu dành cho kiểm thử khung CMS ProDesCons.'],
            'content' => ['vi' => '<p>Nội dung bài viết kiểm thử.</p>'],
            'is_featured' => true,
            'is_active' => true,
            'created_by' => $admin->id,
            'published_at' => now(),
        ]);

        Page::query()->create([
            'template' => 'default',
            'name' => ['vi' => 'Trang nội dung kiểm thử'],
            'content' => ['vi' => '<p>Nội dung trang kiểm thử.</p>'],
            'is_active' => true,
            'sort_order' => 10,
            'published_at' => now(),
        ]);

        $project = Project::query()->create([
            'project_category_id' => ProjectCategory::query()->orderBy('sort_order')->firstOrFail()->id,
            'name' => ['vi' => 'Mẫu nhà kiểm thử ProDesCons'],
            'summary' => ['vi' => 'Mẫu nhà phục vụ kiểm thử giao diện dự án mẫu.'],
            'context' => ['vi' => '<p>Gia chủ cần tham khảo phương án theo khu đất và nhu cầu sử dụng.</p>'],
            'solution' => ['vi' => '<p>ProDesCons làm rõ nhu cầu và đề xuất phạm vi triển khai phù hợp.</p>'],
            'work_items' => ['vi' => ['Tư vấn phương án', 'Thiết kế và thi công']],
            'results' => ['vi' => ['Phương án theo phạm vi thống nhất']],
            'industry' => 'Mẫu tham khảo',
            'completed_year' => (int) date('Y'),
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 10,
            'published_at' => now(),
        ]);
        $project->services()->attach(Service::query()->orderBy('sort_order')->limit(2)->pluck('id'));
    }
}
