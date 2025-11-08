<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        
        if ($users->isEmpty()) {
            $this->command->warn('No users found. Please run DemoUserSeeder first.');
            return;
        }

        $articles = [
            [
                'title' => 'Laravel 12 - Những tính năng mới đáng chú ý',
                'body' => 'Laravel 12 đã được ra mắt với nhiều cải tiến đáng kể. Framework này tiếp tục phát triển với hiệu suất tốt hơn và cú pháp đơn giản hơn. Trong bài viết này, chúng ta sẽ khám phá các tính năng mới nhất của Laravel 12.',
                'tags' => 'laravel, framework, php',
                'user_id' => $users->random()->id,
            ],
            [
                'title' => 'Hướng dẫn Validation trong Laravel',
                'body' => 'Validation là một phần quan trọng trong phát triển ứng dụng web. Laravel cung cấp nhiều cách để validate dữ liệu từ người dùng. Chúng ta sẽ tìm hiểu về Form Request, Custom Rules và cách hiển thị thông báo lỗi.',
                'tags' => 'laravel, validation, php',
                'user_id' => $users->random()->id,
            ],
            [
                'title' => 'Authentication và Authorization trong Laravel',
                'body' => 'Laravel cung cấp các tính năng mạnh mẽ cho Authentication và Authorization. Breeze và Jetstream là hai công cụ phổ biến để xây dựng hệ thống đăng nhập. Policy và Gate giúp bạn kiểm soát quyền truy cập một cách linh hoạt.',
                'tags' => 'laravel, authentication, authorization',
                'user_id' => $users->random()->id,
            ],
            [
                'title' => 'Middleware - Bộ lọc request trong Laravel',
                'body' => 'Middleware là một trong những khái niệm cốt lõi của Laravel. Nó cho phép bạn can thiệp vào quá trình xử lý request trước khi đến controller. Chúng ta sẽ học cách tạo, đăng ký và sử dụng middleware.',
                'tags' => 'laravel, middleware, php',
                'user_id' => $users->random()->id,
            ],
            [
                'title' => 'Eloquent ORM - Làm việc với Database',
                'body' => 'Eloquent ORM là một implementation của Active Record pattern trong Laravel. Nó cung cấp một cách đơn giản và express để làm việc với database. Trong bài viết này, chúng ta sẽ tìm hiểu về Model, Relationships và Query Builder.',
                'tags' => 'laravel, eloquent, database, orm',
                'user_id' => $users->random()->id,
            ],
            [
                'title' => 'File Upload trong Laravel - Xử lý hình ảnh',
                'body' => 'Upload file là một tác vụ phổ biến trong web development. Laravel cung cấp Storage facade để làm việc với files một cách dễ dàng. Chúng ta sẽ học cách validate, upload và lưu trữ files an toàn.',
                'tags' => 'laravel, file upload, storage',
                'user_id' => $users->random()->id,
            ],
            [
                'title' => 'CSRF Protection - Bảo vệ ứng dụng',
                'body' => 'CSRF (Cross-Site Request Forgery) là một lỗ hổng bảo mật phổ biến. Laravel tự động bảo vệ ứng dụng của bạn khỏi CSRF attacks thông qua token verification. Hãy tìm hiểu cách nó hoạt động.',
                'tags' => 'laravel, security, csrf',
                'user_id' => $users->random()->id,
            ],
            [
                'title' => 'Rate Limiting - Giới hạn số lượng request',
                'body' => 'Rate limiting là kỹ thuật giới hạn số lượng request mà một client có thể gửi trong một khoảng thời gian. Laravel cung cấp middleware throttle để dễ dàng implement rate limiting cho API và routes.',
                'tags' => 'laravel, security, rate limiting',
                'user_id' => $users->random()->id,
            ],
        ];

        foreach ($articles as $article) {
            Article::create($article);
        }

        $this->command->info('Created ' . count($articles) . ' articles.');
    }
}
