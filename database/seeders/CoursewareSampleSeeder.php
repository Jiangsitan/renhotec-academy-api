<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * 本地演示用：为每种课件类型各准备一门课程，覆盖 PDF / Word / Excel / PPT 图片 / 图片 / 在线 HTML。
 * 课件文件放在前端 public/samples 下，通过站内相对路径直接访问，无需 OSS 凭据。
 */
class CoursewareSampleSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $mentorId = DB::table('users')->where('employee_no', 'MEN001')->value('id');

        $categoryId = DB::table('categories')
            ->where('name', '课件示例')
            ->whereNull('parent_id')
            ->value('id');

        if (! $categoryId) {
            $categoryId = DB::table('categories')->insertGetId([
                'name' => '课件示例',
                'parent_id' => null,
                'sort_order' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $seriesId = DB::table('series')->where('name', '全类型课件示例')->value('id');

        if (! $seriesId) {
            $seriesId = DB::table('series')->insertGetId([
                'name' => '全类型课件示例',
                'description' => '覆盖视频、PDF、Word、Excel、PPT、图片与在线 HTML，用于移动端全屏与预览验证',
                'category_id' => $categoryId,
                'sort_order' => 1,
                'status' => 'published',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        // content_url 为 varchar(500)，在线课件 HTML 需精简
        $onlineHtml = <<<'HTML'
<h2>在线 HTML 课件</h2><p>本课件以 HTML 直接渲染，适合富文本、表格与图片排版。</p><ul><li>支持标题、段落与列表</li><li>支持表格与图片</li><li>支持移动端全屏阅读</li></ul><table border="1" cellpadding="6" style="border-collapse:collapse;width:100%"><tr><th>项目</th><th>说明</th></tr><tr><td>自适应</td><td>手机与桌面均可阅读</td></tr></table><p>提示：点击右上角全屏按钮，可在手机上全屏阅读。</p>
HTML;

        $courses = [
            [
                'title' => 'PDF 课件：员工手册（示例）',
                'description' => '标准 PDF 流式渲染，支持缩放、翻页与移动端全屏。',
                'content_type' => 'pdf',
                'content_source' => 'local',
                'content_url' => '/samples/pdf/employee-handbook.pdf',
                'file_name' => '员工手册.pdf',
                'file_size' => 270408,
                'images' => null,
            ],
            [
                'title' => 'Word 课件：入职引导手册（示例）',
                'description' => 'DOCX 客户端渲染，验证 Word 文档在移动端的阅读与全屏效果。',
                'content_type' => 'pdf',
                'content_source' => 'local',
                'content_url' => '/samples/docx/onboarding-guide.docx',
                'file_name' => '入职引导手册.docx',
                'file_size' => 3534,
                'images' => null,
            ],
            [
                'title' => 'Excel 课件：年度培训计划（示例）',
                'description' => 'XLSX 客户端解析渲染，支持多工作表与横向表格滚动。',
                'content_type' => 'pdf',
                'content_source' => 'local',
                'content_url' => '/samples/xlsx/training-plan.xlsx',
                'file_name' => '年度培训计划.xlsx',
                'file_size' => 20158,
                'images' => null,
            ],
            [
                'title' => 'PPT 课件：产品发布演示（示例）',
                'description' => 'PPT 转图片序列预览，支持左右滑动、缩放与全屏。',
                'content_type' => 'images',
                'content_source' => 'local',
                'content_url' => '/samples/ppt/slide-1.svg',
                'file_name' => '产品发布演示.pptx',
                'file_size' => null,
                'images' => json_encode([
                    '/samples/ppt/slide-1.svg',
                    '/samples/ppt/slide-2.svg',
                    '/samples/ppt/slide-3.svg',
                    '/samples/ppt/slide-4.svg',
                ], JSON_UNESCAPED_SLASHES),
            ],
            [
                'title' => '图片课件：安全培训海报（示例）',
                'description' => '图片类课件预览，验证图片缩放、全屏与安全区适配。',
                'content_type' => 'pdf',
                'content_source' => 'local',
                'content_url' => '/samples/image/safety-poster.png',
                'file_name' => '安全培训海报.png',
                'file_size' => 2120220,
                'images' => null,
            ],
            [
                'title' => '在线 HTML 课件：学习指南（示例）',
                'description' => '富文本 HTML 课件，支持表格、列表与图片，移动端可全屏阅读。',
                'content_type' => 'pdf',
                'content_source' => 'online',
                'content_url' => trim($onlineHtml),
                'file_name' => null,
                'file_size' => null,
                'images' => null,
            ],
        ];

        foreach ($courses as $index => $course) {
            $row = [
                'title' => $course['title'],
                'description' => $course['description'],
                'category_id' => $categoryId,
                'series_id' => $seriesId,
                'mentor_id' => $mentorId,
                'type' => 'document',
                'content_type' => $course['content_type'],
                'content_source' => $course['content_source'],
                'content_url' => $course['content_url'],
                'images' => $course['images'],
                'file_name' => $course['file_name'],
                'file_size' => $course['file_size'],
                'min_read_time' => 10,
                'duration' => 0,
                'status' => 'published',
                'sort_order' => $index + 1,
                'updated_at' => $now,
            ];

            $existingId = DB::table('courses')
                ->where('series_id', $seriesId)
                ->where('title', $course['title'])
                ->value('id');

            if ($existingId) {
                DB::table('courses')->where('id', $existingId)->update($row);
            } else {
                DB::table('courses')->insert($row + ['created_at' => $now]);
            }
        }

        $this->command?->info('课件示例已就绪：series_id=' . $seriesId . '，共 ' . count($courses) . ' 门课程');
    }
}
