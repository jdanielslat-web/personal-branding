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

        // Ensure at least 25 blogs exist
while (Blog::count() < 25) {
    Blog::factory()->create([
        'category_id' => $categories->random()->id,
    ]);
}

Category::firstOrCreate(
    ['name' => 'Student Life'],
    ['slug' => 'student-life']
);

// Update articles 6-10 with real content
$nextArticles = [
    [
        'title' => 'Understanding Database Relationships in Laravel',
        'slug' => 'understanding-database-relationships-laravel',
        'category' => 'Web Development',
        'excerpt' => 'Learn how Laravel Eloquent relationships simplify database management and data connections.',
        'content' => 'Database relationships are an important part of building modern web applications. Laravel provides Eloquent ORM to make working with related data easier. Developers can use relationships such as hasOne, hasMany, belongsTo, and belongsToMany to connect different models. For example, a blog post can belong to one category while having multiple comments. Understanding these relationships helps developers write cleaner code, reduce complex queries, and manage application data more efficiently. Proper database design also improves application performance and maintainability.',
        'thumbnail' => 'https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=800',
    ],
    [
        'title' => 'Getting Started with RESTful API Development',
        'slug' => 'getting-started-restful-api-development',
        'category' => 'Web Development',
        'excerpt' => 'Explore the fundamentals of RESTful APIs and how applications communicate through HTTP requests.',
        'content' => 'RESTful APIs allow different applications to communicate with each other through standardized HTTP methods. Common methods include GET, POST, PUT, and DELETE. Developers use these methods to retrieve, create, update, and remove resources. APIs are widely used in modern applications, especially when connecting a frontend interface with a backend server. Understanding API endpoints, request parameters, response formats, and status codes is essential for building reliable applications. Testing APIs with tools such as Postman can also help developers identify problems during development.',
        'thumbnail' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=800',
    ],
    [
        'title' => 'Why Version Control Matters in Software Development',
        'slug' => 'why-version-control-matters-software-development',
        'category' => 'Programming',
        'excerpt' => 'Discover how Git helps developers track changes, manage code, and collaborate on projects.',
        'content' => 'Version control is an essential tool in software development. Git allows developers to track changes in their source code and return to previous versions when necessary. It also supports branching, which makes it easier to develop new features without affecting the main project. Platforms such as GitHub provide additional tools for storing repositories, reviewing code, and collaborating with other developers. Learning Git commands such as commit, push, pull, and merge is a useful skill for students and professional developers. Good version control practices make projects easier to maintain and organize.',
        'thumbnail' => 'https://images.unsplash.com/photo-1556075798-4825dfaaf498?w=800',
    ],
    [
        'title' => 'Building Responsive Websites with Modern CSS',
        'slug' => 'building-responsive-websites-modern-css',
        'category' => 'Web Development',
        'excerpt' => 'Learn how Flexbox, Grid, and media queries help create websites that work across different devices.',
        'content' => 'Responsive web design ensures that websites display properly on desktops, tablets, and mobile devices. CSS provides several tools to achieve this, including Flexbox, Grid, and media queries. Flexbox is useful for arranging elements in one direction, while CSS Grid helps create more complex layouts. Media queries allow developers to adjust styles based on screen sizes. Combining these techniques makes it possible to build flexible layouts that provide a consistent user experience. Testing websites on different screen sizes is also important to identify layout problems.',
        'thumbnail' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800',
    ],
    [
        'title' => 'Essential Skills for Computer Science Students',
        'slug' => 'essential-skills-computer-science-students',
        'category' => 'Programming',
        'excerpt' => 'Explore practical technical and problem-solving skills that help students prepare for careers in technology.',
        'content' => 'Studying computer science requires more than understanding programming languages. Students also need problem-solving abilities, logical thinking, and effective communication skills. Learning fundamental concepts such as data structures, algorithms, databases, and software engineering provides a strong foundation. Working on personal projects is another effective way to apply theoretical knowledge. Students can also use platforms such as GitHub to document their progress and build a portfolio. Consistent practice and curiosity about new technologies can help students prepare for future opportunities in the technology industry.',
        'thumbnail' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=800',
    ],
];

// Update existing articles 6-10 without adding new records
$blogsToUpdate = Blog::orderBy('id')
    ->skip(5)
    ->take(5)
    ->get();

foreach ($blogsToUpdate as $index => $blog) {
    $article = $nextArticles[$index];

    $blog->update([
        'title' => $article['title'],
        'slug' => $article['slug'],
        'category_id' => Category::where('name', $article['category'])->value('id'),
        'excerpt' => $article['excerpt'],
        'content' => $article['content'],
        'thumbnail' => $article['thumbnail'],
    ]);
}

    // Update articles 11-15 with real content
    $articles11to15 = [
        [
            'title' => 'Introduction to Object-Oriented Programming',
            'slug' => 'introduction-object-oriented-programming',
            'category' => 'Programming',
            'excerpt' => 'Understand the core concepts of object-oriented programming and how they improve code organization.',
            'content' => 'Object-oriented programming (OOP) is a programming approach that organizes code around objects and classes. Its four main principles are encapsulation, inheritance, polymorphism, and abstraction. These concepts help developers create reusable and maintainable software. For example, a class can define the properties and behaviors of a student, while individual student objects contain their own information. Languages such as Java, Kotlin, PHP, and Python support object-oriented programming. Understanding OOP is useful for students who want to build larger applications with structured and organized code.',
            'thumbnail' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=800',
        ],
        [
            'title' => 'Exploring the Basics of Android Development',
            'slug' => 'exploring-basics-android-development',
            'category' => 'Mobile Development',
            'excerpt' => 'Discover the tools and fundamental concepts used to develop applications for Android devices.',
            'content' => 'Android development allows programmers to create applications for smartphones and tablets. Android Studio is the official integrated development environment used for building Android applications. Developers can use Kotlin to write application logic and Jetpack Compose to create modern user interfaces. Important concepts include activities, navigation, state management, and application architecture. Building a simple application is a practical way to understand these concepts. As students gain experience, they can explore APIs, databases, and other features to create more complete mobile applications.',
            'thumbnail' => 'https://images.unsplash.com/photo-1607252650355-f7fd0460ccdb?w=800',
        ],
        [
            'title' => 'How to Design a User-Friendly Website Interface',
            'slug' => 'design-user-friendly-website-interface',
            'category' => 'Web Development',
            'excerpt' => 'Learn practical interface design principles that make websites easier to understand and navigate.',
            'content' => 'A user-friendly website interface helps visitors find information and complete tasks without unnecessary confusion. Good interface design starts with a clear layout, readable typography, consistent colors, and intuitive navigation. Developers should also consider spacing, visual hierarchy, and accessibility. Buttons and interactive elements should communicate their purpose clearly. Testing a website with different users can reveal problems that developers might overlook. By combining good design principles with practical testing, developers can create websites that are both attractive and easy to use.',
            'thumbnail' => 'https://images.unsplash.com/photo-1547658719-da2b51169166?w=800',
        ],
        [
            'title' => 'Understanding Data Structures and Algorithms',
            'slug' => 'understanding-data-structures-algorithms',
            'category' => 'Programming',
            'excerpt' => 'Explore how data structures and algorithms help programmers organize information and solve problems efficiently.',
            'content' => 'Data structures and algorithms are fundamental topics in computer science. Data structures organize information so that it can be accessed and modified efficiently. Common examples include arrays, linked lists, stacks, queues, trees, and hash maps. Algorithms define the steps used to solve computational problems. Sorting and searching are common examples that demonstrate how different approaches affect performance. Understanding time and space complexity helps developers compare solutions and choose suitable methods. Regular practice with programming problems can strengthen logical thinking and problem-solving abilities.',
            'thumbnail' => 'https://images.unsplash.com/photo-1509228468518-180dd4864904?w=800',
        ],
        [
            'title' => 'The Importance of Testing in Software Development',
            'slug' => 'importance-testing-software-development',
            'category' => 'Programming',
            'excerpt' => 'Discover how software testing helps developers identify errors and maintain application quality.',
            'content' => 'Software testing is an important part of the development process because it helps identify errors before an application reaches its users. Developers can use unit testing to check individual functions, integration testing to examine interactions between components, and system testing to evaluate the complete application. Testing also helps prevent previously fixed problems from appearing again. Writing test cases based on expected behavior makes it easier to verify application functionality. Although testing requires additional time, it can reduce debugging difficulties and improve the reliability of software projects.',
            'thumbnail' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=800',
        ],
    ];

    // Update existing articles 11-15 without adding new records
    $blogs11to15 = Blog::orderBy('id')
        ->skip(10)
        ->take(5)
        ->get();

    foreach ($blogs11to15 as $index => $blog) {
        $article = $articles11to15[$index];

        $blog->update([
            'title' => $article['title'],
            'slug' => $article['slug'],
            'category_id' => Category::where(
                'name',
                $article['category']
            )->value('id'),
            'excerpt' => $article['excerpt'],
            'content' => $article['content'],
            'thumbnail' => $article['thumbnail'],
        ]);
    }

// Update articles 16-20 with real content
$articles16to20 = [
    [
        'title' => 'Introduction to Database Management Systems',
        'slug' => 'introduction-database-management-systems',
        'category' => 'Web Development',
        'excerpt' => 'Learn how database management systems store, organize, and manage application data.',
        'content' => 'A Database Management System (DBMS) is software used to store, organize, retrieve, and manage data. Popular database systems include MySQL, PostgreSQL, and SQLite. Relational databases organize information into tables consisting of rows and columns. SQL is commonly used to create tables, insert records, update information, and retrieve data. Understanding primary keys, foreign keys, and relationships is important when designing a database. A well-designed database helps applications manage information accurately and efficiently.',
        'thumbnail' => 'https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=800',
    ],
    [
        'title' => 'Getting Started with Git and GitHub',
        'slug' => 'getting-started-git-github',
        'category' => 'Programming',
        'excerpt' => 'Discover how Git and GitHub help developers manage code changes and collaborate on projects.',
        'content' => 'Git is a version control system that helps developers track changes in their source code. It allows programmers to save different versions of a project, create branches, and return to previous versions when necessary. GitHub provides an online platform for hosting Git repositories and collaborating with other developers. Common Git commands include git init, git add, git commit, git push, and git pull. Learning these tools is useful for students working on individual assignments and team programming projects.',
        'thumbnail' => 'https://images.unsplash.com/photo-1556075798-4825dfaaf498?w=800',
    ],
    [
        'title' => 'Understanding RESTful API Authentication',
        'slug' => 'understanding-restful-api-authentication',
        'category' => 'Web Development',
        'excerpt' => 'Explore how authentication helps protect API resources and control access to applications.',
        'content' => 'API authentication is used to verify the identity of clients requesting access to application resources. RESTful APIs commonly use HTTP requests to exchange information between frontend and backend systems. Authentication methods include API keys, session-based authentication, and token-based authentication. JSON Web Tokens (JWT) are frequently used to represent authenticated users in web applications. Developers should also understand authorization, which determines what an authenticated user is allowed to access. Proper security practices help protect sensitive information and prevent unauthorized requests.',
        'thumbnail' => 'https://images.unsplash.com/photo-1555949963-aa79dcee981c?w=800',
    ],
    [
        'title' => 'Principles of Responsive Web Design',
        'slug' => 'principles-responsive-web-design',
        'category' => 'Web Development',
        'excerpt' => 'Learn how responsive design techniques make websites work across desktops, tablets, and smartphones.',
        'content' => 'Responsive web design is an approach to creating websites that adapt to different screen sizes and devices. CSS Flexbox and Grid help developers organize content into flexible layouts. Media queries allow styles to change based on screen dimensions. Developers should also use flexible images, readable typography, and appropriate spacing. Testing a website on desktop and mobile devices helps identify layout problems. A responsive website provides a more consistent browsing experience for users regardless of the device they use.',
        'thumbnail' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800',
    ],
    [
        'title' => 'Tips for Effective Time Management for Students',
        'slug' => 'effective-time-management-students',
        'category' => 'Student Life',
        'excerpt' => 'Explore practical strategies for organizing study schedules and balancing academic responsibilities.',
        'content' => 'Time management is an important skill for students who need to balance assignments, examinations, and personal activities. Creating a weekly schedule helps students understand their priorities and allocate sufficient time for each task. Breaking large assignments into smaller activities can make difficult projects easier to complete. Students can also use digital calendars and task management applications to track deadlines. Taking regular breaks and avoiding unnecessary distractions can improve concentration. Consistent planning helps students develop better study habits and manage their responsibilities.',
        'thumbnail' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=800',
    ],
];

// Update existing articles 16-20 without adding new records
$blogs16to20 = Blog::orderBy('id')
    ->skip(15)
    ->take(5)
    ->get();

foreach ($blogs16to20 as $index => $blog) {
    $article = $articles16to20[$index];

    $blog->update([
        'title' => $article['title'],
        'slug' => $article['slug'],
        'category_id' => Category::where(
            'name',
            $article['category']
        )->value('id'),
        'excerpt' => $article['excerpt'],
        'content' => $article['content'],
        'thumbnail' => $article['thumbnail'],
    ]);
}

// Update articles 21-25 with real content
$articles21to25 = [
    [
    'title' => 'Object-Oriented Programming Fundamentals',
    'slug' => 'object-oriented-programming-fundamentals',
    'category' => 'Programming',
        'excerpt' => 'Understand the fundamental concepts of object-oriented programming, including classes, objects, inheritance, and encapsulation.',
        'content' => 'Object-Oriented Programming (OOP) is a programming approach that organizes code around objects and classes. A class acts as a blueprint, while an object is an instance of that class. Four important OOP principles are encapsulation, inheritance, polymorphism, and abstraction. These concepts help developers organize code, reduce repetition, and make applications easier to maintain. Languages such as Java, PHP, Python, and Kotlin support object-oriented programming. Understanding OOP is an important step for students who want to develop more structured software applications.',
        'thumbnail' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=800',
    ],
    [
        'title' => 'How Cloud Computing Works',
        'slug' => 'how-cloud-computing-works',
        'category' => 'Web Development',
        'excerpt' => 'Discover how cloud computing provides flexible access to computing resources and online services.',
        'content' => 'Cloud computing allows users to access computing resources such as servers, storage, databases, and software through the internet. Instead of maintaining physical servers, businesses can use cloud platforms to manage their applications and data. Common cloud service models include Infrastructure as a Service (IaaS), Platform as a Service (PaaS), and Software as a Service (SaaS). Cloud computing offers flexibility, scalability, and easier resource management. Understanding cloud technology helps developers learn how modern applications are deployed and maintained.',
        'thumbnail' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=800',
    ],
    [
        'title' => 'Essential Cybersecurity Practices for Developers',
        'slug' => 'essential-cybersecurity-practices-developers',
        'category' => 'Programming',
        'excerpt' => 'Learn basic security practices that help developers protect applications and user information.',
        'content' => 'Cybersecurity is an important part of software development. Developers should understand common security risks such as SQL injection, cross-site scripting, and unauthorized access. Using prepared statements, validating user input, and applying proper authentication can reduce potential vulnerabilities. Passwords should be securely hashed rather than stored as plain text. Developers should also keep dependencies updated and avoid exposing sensitive configuration information. Applying these practices helps create safer applications and protects user data.',
        'thumbnail' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=800',
    ],
    [
        'title' => 'Building Better User Interfaces with UI/UX Design',
        'slug' => 'building-better-user-interfaces-ui-ux-design',
        'category' => 'Web Development',
        'excerpt' => 'Explore basic UI and UX principles for creating applications that are clear, consistent, and easy to use.',
        'content' => 'User Interface (UI) and User Experience (UX) design are important parts of application development. UI focuses on visual elements such as colors, typography, buttons, and layouts. UX focuses on how users interact with an application and whether their needs are satisfied. Good design should provide clear navigation, consistent components, readable text, and useful feedback. Developers can improve their designs by testing prototypes and collecting feedback from users. Applying UI and UX principles helps create applications that are easier and more comfortable to use.',
        'thumbnail' => 'https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?w=800',
    ],
    [
        'title' => 'Preparing for Your First Software Development Project',
        'slug' => 'preparing-first-software-development-project',
        'category' => 'Student Life',
        'excerpt' => 'Learn how students can plan, organize, and complete their first software development projects.',
        'content' => 'Starting a software development project can be challenging, especially for students with limited experience. The first step is to identify a real problem that the application will solve. Next, define the project requirements, identify the target users, and plan the main features. Choosing appropriate programming languages, frameworks, and database systems is also important. Developers should divide large tasks into smaller milestones and test their work regularly. Documenting the project and using version control can make development more organized. Completing a project provides practical experience and helps students build confidence in their programming skills.',
        'thumbnail' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=800',
    ],
];

// Update existing articles 21-25 without adding new records
$blogs21to25 = Blog::orderBy('id')
    ->skip(20)
    ->take(5)
    ->get();

foreach ($blogs21to25 as $index => $blog) {
    $article = $articles21to25[$index];

    $categoryId = Category::where(
        'name',
        $article['category']
    )->value('id');

    if (!$categoryId) {
        throw new RuntimeException(
            'Category not found: ' . $article['category']
        );
    }

    $blog->update([
        'title' => $article['title'],
        'slug' => $article['slug'],
        'category_id' => $categoryId,
        'excerpt' => $article['excerpt'],
        'content' => $article['content'],
        'thumbnail' => $article['thumbnail'],
    ]);
}
        
// Ensure each blog has 2-5 comments
Blog::all()->each(function ($blog) {
    $existingComments = BlogComment::where(
        'blog_id',
        $blog->id
    )->count();

    $targetComments = fake()->numberBetween(2, 5);

    if ($existingComments < $targetComments) {
        BlogComment::factory()
            ->count($targetComments - $existingComments)
            ->create([
                'blog_id' => $blog->id,
            ]);
    }
});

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
            'Spring Boot',
            'Jetpack Compose',
            'Game Design',
            'UI/UX',
            'Illustration',
        ];

        $technologies = collect();

        foreach ($technologyNames as $name) {
            $technologies->push(
                Technology::firstOrCreate([
                    'name' => $name,
                ])
            );
        }

        // Define real portfolio projects
        $portfolioData = [
            [
                'title' => 'StudyBuddy',
                'slug' => 'studybuddy',
                'description' => 'A mobile application designed to help university students organize their study activities and manage their learning schedules.',
                'image' => null,
                'project_url' => null,
                'technologies' => [
                    'Kotlin',
                    'Jetpack Compose',
                    'Spring Boot',
                ],
            ],
            [
                'title' => 'Stockku',
                'slug' => 'stockku',
                'description' => 'A web-based inventory management system designed to help small businesses manage and monitor their stock efficiently.',
                'image' => null,
                'project_url' => null,
                'technologies' => [
                    'PHP',
                    'Laravel',
                    'MySQL',
                ],
            ],
            [
                'title' => 'MindCare',
                'slug' => 'mindcare',
                'description' => 'An educational board game concept that introduces mental health awareness through interactive gameplay.',
                'image' => null,
                'project_url' => null,
                'technologies' => [
                    'Game Design',
                    'UI/UX',
                    'Illustration',
                ],
            ],
    [
        'title' => 'TaskFlow',
        'slug' => 'taskflow',
        'description' => 'A task management application designed to help users organize daily activities, track progress, and manage deadlines efficiently.',
        'image' => null,
        'project_url' => null,
        'technologies' => [
            'Laravel',
            'PHP',
            'MySQL',
        ],
    ],
    [
        'title' => 'CampusConnect',
        'slug' => 'campusconnect',
        'description' => 'A student community platform that provides information about campus activities, events, and student organizations.',
        'image' => null,
        'project_url' => null,
        'technologies' => [
            'HTML & CSS',
            'JavaScript',
            'PHP',
        ],
    ],
    [
        'title' => 'ExpenseTracker',
        'slug' => 'expensetracker',
        'description' => 'A personal finance application that helps users record expenses, monitor spending habits, and manage monthly budgets.',
        'image' => null,
        'project_url' => null,
        'technologies' => [
            'Kotlin',
            'Jetpack Compose',
        ],
    ],
    [
        'title' => 'RecipeHub',
        'slug' => 'recipehub',
        'description' => 'A recipe sharing website where users can discover cooking ideas and explore different food categories.',
        'image' => null,
        'project_url' => null,
        'technologies' => [
            'Laravel',
            'PHP',
            'MySQL',
        ],
    ],
    [
        'title' => 'WeatherNow',
        'slug' => 'weathernow',
        'description' => 'A weather application concept that presents weather information through a simple and user-friendly interface.',
        'image' => null,
        'project_url' => null,
        'technologies' => [
            'React',
            'JavaScript',
        ],
    ],
    [
        'title' => 'BookShelf',
        'slug' => 'bookshelf',
        'description' => 'A digital library management system for organizing book collections and tracking borrowed books.',
        'image' => null,
        'project_url' => null,
        'technologies' => [
            'PHP',
            'MySQL',
            'HTML & CSS',
        ],
    ],
    [
        'title' => 'FitTrack',
        'slug' => 'fittrack',
        'description' => 'A fitness tracking application concept that helps users record workout activities and monitor personal fitness goals.',
        'image' => null,
        'project_url' => null,
        'technologies' => [
            'Kotlin',
            'Jetpack Compose',
        ],
    ],
    [
        'title' => 'DevNotes',
        'slug' => 'devnotes',
        'description' => 'A simple note-taking application designed for developers to organize programming notes and technical references.',
        'image' => null,
        'project_url' => null,
        'technologies' => [
            'Python',
            'HTML & CSS',
        ],
    ],
    [
        'title' => 'EventPlanner',
        'slug' => 'eventplanner',
        'description' => 'An event management platform for organizing schedules, managing event information, and coordinating activities.',
        'image' => null,
        'project_url' => null,
        'technologies' => [
            'Laravel',
            'PHP',
            'MySQL',
        ],
    ],
    [
        'title' => 'ShopEase',
        'slug' => 'shopease',
        'description' => 'An e-commerce website concept featuring product listings, shopping categories, and a clean user interface.',
        'image' => null,
        'project_url' => null,
        'technologies' => [
            'HTML & CSS',
            'JavaScript',
            'PHP',
        ],
    ],
    [
        'title' => 'SmartAttendance',
        'slug' => 'smartattendance',
        'description' => 'A digital attendance management system designed to record attendance and organize student attendance information.',
        'image' => null,
        'project_url' => null,
        'technologies' => [
            'Spring Boot',
            'Kotlin',
            'MySQL',
        ],
    ],
    [
        'title' => 'PixelStudio',
        'slug' => 'pixelstudio',
        'description' => 'A creative design project focused on interface design, visual composition, and digital illustrations.',
        'image' => null,
        'project_url' => null,
        'technologies' => [
            'UI/UX',
            'Illustration',
            'Game Design',
        ],
    ],

        ];

        // Remove old dummy portfolio records
        $portfolioSlugs = collect($portfolioData)
            ->pluck('slug')
            ->all();

        Portfolio::whereNotIn('slug', $portfolioSlugs)->delete();

        // Create or update portfolio projects
        foreach ($portfolioData as $data) {

            $technologyNames = $data['technologies'];

            unset($data['technologies']);

            $portfolio = Portfolio::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            // Attach technologies through pivot table
            $technologyIds = Technology::whereIn(
                'name',
                $technologyNames
            )->pluck('id');

            $portfolio->technologies()->sync($technologyIds);
        }
    }
}
