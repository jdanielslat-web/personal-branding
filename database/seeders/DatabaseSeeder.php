<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\Portfolio;
use App\Models\Technology;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create test user
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ]
        );

        // Create categories
        $categoryNames = [
            'Web Development',
            'Mobile Development',
            'Programming',
        ];

        $categories = collect();

        foreach ($categoryNames as $name) {
            $categories->push(
                Category::firstOrCreate(
                    ['name' => $name],
                    [
                        'slug' => Str::slug($name),
                        'description' => fake()->sentence(),
                    ]
                )
            );
        }

        // Create blogs if none exist
        if (Blog::count() === 0) {
            foreach (range(1, 5) as $i) {
                Blog::factory()->create([
                    'category_id' => $categories->random()->id,
                ]);
            }
        }

        // Create blog comments if none exist
        if (BlogComment::count() === 0) {
            Blog::all()->each(function ($blog) {
                BlogComment::factory()
                    ->count(2)
                    ->create([
                        'blog_id' => $blog->id,
                    ]);
            });
        }

        // Create technologies
        $technologyNames = [
            'PHP',
            'Laravel',
            'JavaScript',
            'Kotlin',
            'MySQL',
            'HTML & CSS',
            'React',
            'Python',
        ];

        $technologies = collect();

        foreach ($technologyNames as $name) {
            $technologies->push(
                Technology::firstOrCreate([
                    'name' => $name,
                ])
            );
        }

        // Create portfolios if none exist
        if (Portfolio::count() === 0) {
            Portfolio::factory()->count(3)->create();
        }

        // Attach technologies to portfolios
        Portfolio::all()->each(function ($portfolio) use ($technologies) {
            if ($portfolio->technologies()->count() === 0) {
                $portfolio->technologies()->attach(
                    $technologies->random(2)->pluck('id')->all()
                );
            }
        });
    }
}
