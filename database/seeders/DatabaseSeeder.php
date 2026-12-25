<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create a demo admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@capstone.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Create categories (English / Arabic)
        $tech = Category::firstOrCreate(
            ['slug' => 'technology'],
            [
                'name_en' => 'Technology',
                'name_ar' => 'التقنية',
                'description_en' => 'Latest articles about web development and AI.',
                'description_ar' => 'أحدث المقالات حول تطوير الويب والذكاء الاصطناعي.',
            ]
        );

        $guides = Category::firstOrCreate(
            ['slug' => 'guides'],
            [
                'name_en' => 'Guides',
                'name_ar' => 'أدلة وشروحات',
                'description_en' => 'Step-by-step tutorials and best practices.',
                'description_ar' => 'شروحات عملية خطوة بخطوة وأفضل الممارسات.',
            ]
        );

        // 3. Create demo posts
        Post::firstOrCreate(
            ['slug' => 'getting-started-with-laravel-and-nextjs'],
            [
                'user_id' => $admin->id,
                'category_id' => $tech->id,
                'title_en' => 'Getting Started with Laravel and Next.js',
                'title_ar' => 'البداية مع Laravel و Next.js',
                'excerpt_en' => 'Learn how to build a modern headless CMS architecture.',
                'excerpt_ar' => 'تعلّم كيف تبني نظام إدارة محتوى حديث ومفصول الواجهة.',
                'content_en' => 'Combining Laravel API with a Next.js frontend gives you a powerful, scalable full-stack architecture with great SEO and developer experience.',
                'content_ar' => 'الجمع بين Laravel API وواجهة Next.js يمنحك بنية برمجية قوية وقابلة للتوسع مع أداء ممتاز وتحسين لمحركات البحث.',
                'status' => 'published',
                'published_at' => now(),
            ]
        );

        Post::firstOrCreate(
            ['slug' => 'bilingual-content-strategy'],
            [
                'user_id' => $admin->id,
                'category_id' => $guides->id,
                'title_en' => 'Bilingual Content Strategy (AR/EN)',
                'title_ar' => 'استراتيجية المحتوى ثنائي اللغة (عربي/إنجليزي)',
                'excerpt_en' => 'Best practices for RTL and LTR support in web apps.',
                'excerpt_ar' => 'أفضل الممارسات لدعم الاتجاهين RTL و LTR في تطبيقات الويب.',
                'content_en' => 'Supporting both Arabic and English starts at the database level with UTF-8mb4 encoding and dedicated localized fields.',
                'content_ar' => 'دعم اللغتين العربية والإنجليزية يبدأ من قاعدة البيانات باستخدام ترميز utf8mb4 وحقول مخصصة لكل لغة.',
                'status' => 'published',
                'published_at' => now(),
            ]
        );

        // 4. Create a static page (About Us)
        Page::firstOrCreate(
            ['slug' => 'about'],
            [
                'title_en' => 'About Us',
                'title_ar' => 'من نحن',
                'content_en' => 'Welcome to our AI-powered bilingual CMS built as a Full Stack Capstone Project.',
                'content_ar' => 'أهلاً بكم في نظام إدارة المحتوى ثنائي اللغة والمدعوم بالذكاء الاصطناعي.',
                'is_published' => true,
            ]
        );
    }
}