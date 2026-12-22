<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Branch;
use App\Models\Category;
use App\Models\GalleryItem;
use App\Models\MenuItem;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $signature = MenuItem::where('is_signature', true)->orderBy('id')->limit(6)->get();
        $reviews = Review::where('is_approved', true)->orderByDesc('id')->limit(6)->get(['customer_name', 'rating', 'review_text']);
        $blogs = Blog::orderByDesc('published_at')->limit(3)->get(['title', 'slug', 'excerpt', 'image', 'published_at']);
        $branchCount = Branch::where('is_active', true)->count();
        $dishCount = MenuItem::count();
        $categories = Category::orderBy('sort_order')->get()->map(function (Category $cat) {
            $img = MenuItem::where('category_id', $cat->id)
                ->whereNotNull('image')
                ->orderByDesc('is_signature')
                ->orderBy('id')
                ->value('image');
            $cat->image = $img;

            return $cat;
        });

        return view('pages.home', compact('signature', 'reviews', 'blogs', 'branchCount', 'dishCount', 'categories'));
    }

    public function storeReview(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'review_name' => ['required', 'string', 'max:100'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'review_text' => ['required', 'string', 'min:10', 'max:500'],
        ], [
            'review_name.required' => 'Please enter your name.',
            'rating.required' => 'Please choose a star rating.',
            'rating.between' => 'Please choose a star rating.',
            'review_text.min' => 'Your review should be at least 10 characters.',
        ]);

        Review::create([
            'customer_name' => trim($validated['review_name']),
            'rating' => (int) $validated['rating'],
            'review_text' => trim($validated['review_text']),
            'is_approved' => false,
        ]);

        return redirect(route('home') . '#reviews')
            ->with('success', 'Thank you for your review! It will appear after a quick check.');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function gallery(): View
    {
        $photos = GalleryItem::orderByDesc('id')->get(['category', 'title', 'image']);
        $categories = ['food' => 'Food', 'bbq' => 'BBQ', 'interior' => 'Restaurant', 'events' => 'Events', 'catering' => 'Catering'];
        $used = $photos->pluck('category')->unique()->all();

        return view('pages.gallery', compact('photos', 'categories', 'used'));
    }

    public function locations(): View
    {
        $branches = Branch::where('is_active', true)->orderBy('city')->orderBy('name')->get();

        return view('pages.locations', compact('branches'));
    }

    public function blogs(): View
    {
        $blogs = Blog::where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->get(['title', 'slug', 'excerpt', 'image', 'published_at']);

        return view('pages.blogs', compact('blogs'));
    }

    public function blog(Request $request, ?string $slug = null): Response
    {
        $slug = trim((string) ($slug ?? $request->query('slug', '')));
        $post = $slug !== '' ? Blog::where('slug', $slug)->first() : null;
        $more = $post
            ? Blog::where('slug', '!=', $slug)->orderByDesc('published_at')->limit(3)->get(['title', 'slug', 'excerpt', 'image', 'published_at'])
            : collect();

        return response()->view('pages.blog', compact('post', 'more'), $post ? 200 : 404);
    }

    public function credits(): View
    {
        $file = app_path('Support/photo_credits.php');
        $credits = is_file($file) ? include $file : [];

        return view('pages.credits', compact('credits'));
    }
}
