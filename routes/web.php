<?php

use App\Models\Restaurant;
use App\Models\Category;
use App\Models\Page;
use App\Livewire\SaaS\Register;
use Illuminate\Support\Facades\Route;

// We handle platform routes and redirects here first.
$domain = config('app.domain');

// Custom Domain or Subdomain Logic
$host = request()->getHost();
$restaurant = null;

if ($host !== $domain && !str_ends_with($host, '.' . $domain)) {
    // Check if it's a custom domain
    $restaurant = \App\Models\Restaurant::where('custom_domain', $host)->first();
} elseif (str_contains($host, '.') && !str_starts_with($host, 'www.')) {
    // Check if it's a subdomain
    $subdomain = explode('.', $host)[0];
    $restaurant = \App\Models\Restaurant::where('subdomain', $subdomain)->first();
}

if ($restaurant && str_starts_with(request()->getPathInfo(), '/admin')) {
    Route::any('/admin{any}', function() use ($restaurant) {
        $path = request()->getPathInfo();
        // If they are just hitting /admin, redirect to /admin/{subdomain}
        if ($path === '/admin') {
            return redirect()->to('http://' . $restaurant->subdomain . '.' . config('app.domain') . '/admin');
        }
        // Otherwise, redirect to the full subdomain URL
        return redirect()->to('http://' . $restaurant->subdomain . '.' . config('app.domain') . request()->getRequestUri());
    })->where('any', '.*');
}

if ($restaurant && !str_starts_with(request()->getPathInfo(), '/admin') && !str_starts_with(request()->getPathInfo(), '/livewire')) {
    Route::group([], function () use ($restaurant) {
        Route::get('/tenants/register', function() {
            return redirect()->to(config('app.url') . '/register');
        });

        Route::get('/', function () use ($restaurant) {
            $categories = $restaurant->categories()->with('menuItems')->get();
            return view('themes.' . ($restaurant->settings->theme ?? 'modern') . '.index', compact('restaurant', 'categories'));
        });

        Route::get('/{page:slug}', function (\App\Models\Page $page) use ($restaurant) {
            if (!$page->is_visible) abort(404);
            return view('themes.' . ($restaurant->settings->theme ?? 'modern') . '.page', compact('restaurant', 'page'));
        })->where('page', '^(?!admin|livewire).*');
    });
}


// Redirect /admin on main domain to /super-admin - MUST BE FIRST
Route::domain($domain)->group(function () {
    Route::get('/admin/{any?}', function ($any = null) {
        return redirect()->to(config('app.url') . '/super-admin/' . ($any ? $any : ''));
    })->where('any', '.*');
});

// Platform Landing Page - ONLY on the main domain
Route::domain($domain)->group(function () {
    Route::get('/tenants/login', function () {
        return view('landing.pages.restaurant-login');
    })->name('restaurant.login');

    Route::get('/', function () {
        return view('landing.index');
    })->name('landing.home');

    Route::get('/pricing', function () {
        return view('landing.pages.pricing');
    })->name('landing.pricing');
});

Route::get('/super-admin/{any?}', function ($any = null) {
    return redirect()->to(config('app.url') . '/super-admin/' . $any);
})->where('any', '.*');

Route::get('/contact', function () {
    return view('landing.pages.contact');
})->name('landing.contact');

Route::get('/career', function () {
    return view('landing.pages.career');
})->name('landing.career');

Route::get('/feature/{slug}', function ($slug) {
    $features = [
        'cloud-pos' => [
            'title' => 'Cloud POS',
            'subtitle' => 'Seamless order management at the table.',
            'description' => 'Fast, offline-first Point of Sale system for seamless order management at the table. Handle dine-in, takeout, and delivery with ease.',
            'icon' => 'calculator'
        ],
        'branded-invoices' => [
            'title' => 'Branded Invoices',
            'subtitle' => 'Professional billing for your customers.',
            'description' => 'Automated PDF invoicing with your logo. Ready for print or digital sharing. Keep your branding consistent across all touchpoints.',
            'icon' => 'document-text'
        ],
        'digital-menu' => [
            'title' => 'Digital Menu',
            'subtitle' => 'Modernize your dining experience.',
            'description' => 'Instantly generated website for your restaurant on a custom subdomain. Update prices and items in real-time without reprinting menus.',
            'icon' => 'globe-alt'
        ],
        'staff-roles' => [
            'title' => 'Staff Roles',
            'subtitle' => 'Secure and organized team management.',
            'description' => 'Dedicated interfaces for Chefs, Waiters, and Managers. Ensure operations stay secure by giving staff access only to what they need.',
            'icon' => 'user'
        ],
        'live-analytics' => [
            'title' => 'Live Analytics',
            'subtitle' => 'Data-driven decisions for your restaurant.',
            'description' => 'Real-time charts and reports for sales, revenue, and top-selling menu items. Understand your business performance at a glance.',
            'icon' => 'presentation-chart-bar'
        ],
        'kitchen-display' => [
            'title' => 'Kitchen Display',
            'subtitle' => 'Efficient kitchen operations.',
            'description' => 'Dedicated screens for your kitchen staff to view and manage active orders efficiently. Reduce errors and speed up prep times.',
            'icon' => 'clipboard-document-list'
        ]
    ];

    if (!array_key_exists($slug, $features)) {
        abort(404);
    }

    return view('landing.pages.feature', ['feature' => $features[$slug]]);
})->name('landing.feature');

Route::get('/resources/blog', function () {
    $blogs = [
        'how-to-increase-restaurant-sales' => [
            'title' => 'How to Increase Restaurant Sales in 2026',
            'excerpt' => 'Discover the top strategies for boosting your restaurant revenue using modern POS systems and digital menus.',
            'date' => 'May 1, 2026',
            'author' => 'Sarah Jenkins',
            'image' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=800&q=80'
        ],
        'the-future-of-kitchen-displays' => [
            'title' => 'The Future of Kitchen Displays',
            'excerpt' => 'Why paper tickets are costing you money and how digital kitchen displays are revolutionizing prep times.',
            'date' => 'April 24, 2026',
            'author' => 'Mark Robertson',
            'image' => 'https://images.unsplash.com/photo-1577563908411-5077b6dc7624?auto=format&fit=crop&w=800&q=80'
        ],
        'why-staff-roles-matter' => [
            'title' => 'Why Staff Roles Matter for Security',
            'excerpt' => 'Learn how implementing strict role-based access control in your POS protects your business data and bottom line.',
            'date' => 'April 15, 2026',
            'author' => 'Elena Rodriguez',
            'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=800&q=80'
        ]
    ];
    return view('landing.pages.resources.blog', compact('blogs'));
})->name('landing.blog');

Route::get('/resources/blog/{slug}', function ($slug) {
    $blogs = [
        'how-to-increase-restaurant-sales' => [
            'title' => 'How to Increase Restaurant Sales in 2026',
            'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. <br><br> In this post we explore various modern strategies...',
            'date' => 'May 1, 2026',
            'author' => 'Sarah Jenkins',
            'image' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1200&q=80'
        ],
        'the-future-of-kitchen-displays' => [
            'title' => 'The Future of Kitchen Displays',
            'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. <br><br> In this post we explore various modern strategies...',
            'date' => 'April 24, 2026',
            'author' => 'Mark Robertson',
            'image' => 'https://images.unsplash.com/photo-1577563908411-5077b6dc7624?auto=format&fit=crop&w=1200&q=80'
        ],
        'why-staff-roles-matter' => [
            'title' => 'Why Staff Roles Matter for Security',
            'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. <br><br> In this post we explore various modern strategies...',
            'date' => 'April 15, 2026',
            'author' => 'Elena Rodriguez',
            'image' => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80'
        ]
    ];

    if (!array_key_exists($slug, $blogs)) {
        abort(404);
    }

    return view('landing.pages.resources.blog-detail', ['blog' => $blogs[$slug]]);
})->name('landing.blog.detail');

Route::get('/resources/help-center', function () {
    return view('landing.pages.resources.help-center');
})->name('landing.help');

Route::get('/resources/community', function () {
    return view('landing.pages.resources.community');
})->name('landing.community');

Route::get('/resources/partners', function () {
    return view('landing.pages.resources.partners');
})->name('landing.partners');

Route::get('/tenants/register', Register::class)->name('saas.register');
Route::get('/tenants/verify', App\Livewire\SaaS\VerifyCode::class)->name('saas.verify');

// Legacy redirects
Route::get('/register', function() {
    return redirect()->route('saas.register');
});
Route::get('/verify-code', function() {
    return redirect()->route('saas.verify');
});

// End of routes
