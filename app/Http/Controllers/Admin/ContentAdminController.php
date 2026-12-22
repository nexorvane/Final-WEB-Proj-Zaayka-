<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Branch;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ContentAdminController extends Controller
{
    public function gallery(): View
    {
        $categories = ['food' => 'Food', 'bbq' => 'BBQ', 'interior' => 'Restaurant', 'events' => 'Events', 'catering' => 'Catering'];
        $photos = GalleryItem::orderByDesc('id')->get();

        return view('admin.gallery', compact('categories', 'photos'));
    }

    public function handleGallery(Request $request): RedirectResponse
    {
        $categories = ['food' => 'Food', 'bbq' => 'BBQ', 'interior' => 'Restaurant', 'events' => 'Events', 'catering' => 'Catering'];
        $action = $request->input('action', '');

        if ($action === 'add') {
            $title = mb_substr(trim((string) $request->input('title', '')), 0, 120);
            $cat = array_key_exists($request->input('category', ''), $categories) ? $request->input('category') : 'food';
            $photo = save_image_input($request, 'photo', 'photo_link', 'gallery');

            if ($title === '') {
                return redirect()->route('admin.gallery')->with('error', 'Please enter a caption.');
            }
            if ($photo['error']) {
                return redirect()->route('admin.gallery')->with('error', $photo['error']);
            }
            if (!$photo['path']) {
                return redirect()->route('admin.gallery')->with('error', 'Please choose a photo or paste a picture link.');
            }

            GalleryItem::create(['category' => $cat, 'title' => $title, 'image' => $photo['path']]);

            return redirect()->route('admin.gallery')->with('success', 'Photo added to the gallery.');
        }

        if ($action === 'delete') {
            $item = GalleryItem::find((int) $request->input('id', 0));
            if ($item) {
                delete_upload($item->image);
                $item->delete();
            }

            return redirect()->route('admin.gallery')->with('success', 'Photo removed.');
        }

        return redirect()->route('admin.gallery');
    }

    public function blogs(Request $request): View
    {
        $edit = $request->filled('edit') ? Blog::find((int) $request->query('edit')) : null;
        $showForm = $edit !== null || $request->has('new');
        $posts = Blog::orderByDesc('published_at')->get(['id', 'title', 'slug', 'excerpt', 'image', 'published_at']);

        return view('admin.blogs', compact('edit', 'showForm', 'posts'));
    }

    public function handleBlogs(Request $request): RedirectResponse
    {
        $action = $request->input('action', '');
        $id = (int) $request->input('id', 0);

        if ($action === 'save') {
            $title = mb_substr(trim((string) $request->input('title', '')), 0, 150);
            $excerpt = mb_substr(trim((string) $request->input('excerpt', '')), 0, 300);
            $content = trim((string) $request->input('content', ''));
            $date = trim((string) $request->input('published_at', ''));
            $dt = \DateTime::createFromFormat('Y-m-d\TH:i', $date) ?: new \DateTime();

            $backParams = $id ? ['edit' => $id] : ['new' => 1];
            if ($title === '' || $excerpt === '' || $content === '') {
                return redirect()->route('admin.blogs', $backParams)->with('error', 'Title, summary and content are all required.');
            }

            $photo = save_image_input($request, 'photo', 'photo_link', 'blog');
            if ($photo['error']) {
                return redirect()->route('admin.blogs', $backParams)->with('error', $photo['error']);
            }

            $slug = Str::slug($title) ?: 'item-' . time();
            if (Blog::where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug .= '-' . substr(bin2hex(random_bytes(2)), 0, 4);
            }

            if ($id) {
                $post = Blog::findOrFail($id);
                $oldImage = $post->image;
                $post->update([
                    'title' => $title,
                    'slug' => $slug,
                    'excerpt' => $excerpt,
                    'content' => $content,
                    'image' => $photo['path'] ?? $oldImage,
                    'published_at' => $dt->format('Y-m-d H:i:s'),
                ]);
                if ($photo['path']) {
                    delete_upload($oldImage);
                }

                return redirect()->route('admin.blogs')->with('success', 'Post updated.');
            }

            Blog::create([
                'title' => $title,
                'slug' => $slug,
                'excerpt' => $excerpt,
                'content' => $content,
                'image' => $photo['path'],
                'published_at' => $dt->format('Y-m-d H:i:s'),
            ]);

            return redirect()->route('admin.blogs')->with('success', 'Post published.');
        }

        if ($action === 'delete') {
            $post = Blog::find($id);
            if ($post) {
                delete_upload($post->image);
                $post->delete();
            }

            return redirect()->route('admin.blogs')->with('success', 'Post deleted.');
        }

        return redirect()->route('admin.blogs');
    }

    public function branches(Request $request): View
    {
        $edit = $request->filled('edit') ? Branch::find((int) $request->query('edit')) : null;
        $showForm = $edit !== null || $request->has('new');
        $branches = Branch::orderBy('city')->orderBy('name')->get();

        return view('admin.branches', compact('edit', 'showForm', 'branches'));
    }

    public function handleBranches(Request $request): RedirectResponse
    {
        $action = $request->input('action', '');
        $id = (int) $request->input('id', 0);

        if ($action === 'save') {
            $name = mb_substr(trim((string) $request->input('name', '')), 0, 120);
            $city = mb_substr(trim((string) $request->input('city', '')), 0, 80);
            $address = mb_substr(trim((string) $request->input('address', '')), 0, 255);
            $phone = mb_substr(trim((string) $request->input('phone', '')), 0, 20);
            $hours = mb_substr(trim((string) $request->input('opening_hours', '')), 0, 120);
            $mapUrl = mb_substr(trim((string) $request->input('map_url', '')), 0, 500);
            $isActive = $request->has('is_active');

            if ($name === '' || $city === '' || $address === '') {
                return redirect()->route('admin.branches', $id ? ['edit' => $id] : ['new' => 1])
                    ->with('error', 'Name, city and address are required.');
            }

            if ($mapUrl !== '' && !preg_match('#^https?://#i', $mapUrl)) {
                $mapUrl = '';
            }
            if ($mapUrl === '') {
                $mapUrl = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($address);
            }

            $data = [
                'name' => $name,
                'city' => $city,
                'address' => $address,
                'phone' => $phone,
                'opening_hours' => $hours,
                'map_url' => $mapUrl,
                'is_active' => $isActive,
            ];

            if ($id) {
                Branch::where('id', $id)->update($data);

                return redirect()->route('admin.branches')->with('success', 'Branch updated.');
            }

            Branch::create($data);

            return redirect()->route('admin.branches')->with('success', 'Branch added.');
        }

        if ($action === 'delete') {
            Branch::where('id', $id)->delete();

            return redirect()->route('admin.branches')->with('success', 'Branch deleted.');
        }

        return redirect()->route('admin.branches');
    }

    public function reviews(): View
    {
        $reviews = Review::orderBy('is_approved')->orderByDesc('created_at')->get();
        $avg = Review::where('is_approved', true)->avg('rating');
        $avg = $avg ? round((float) $avg, 1) : null;

        return view('admin.reviews', compact('reviews', 'avg'));
    }

    public function handleReviews(Request $request): RedirectResponse
    {
        $id = (int) $request->input('id', 0);
        $action = $request->input('action', '');

        if ($action === 'approve' || $action === 'hide') {
            Review::where('id', $id)->update(['is_approved' => $action === 'approve']);

            return redirect()->route('admin.reviews')
                ->with('success', $action === 'approve' ? 'Review is now visible on the homepage.' : 'Review hidden.');
        }

        if ($action === 'delete') {
            Review::where('id', $id)->delete();

            return redirect()->route('admin.reviews')->with('success', 'Review deleted.');
        }

        if ($action === 'add') {
            $name = mb_substr(trim((string) $request->input('customer_name', '')), 0, 100);
            $text = mb_substr(trim((string) $request->input('review_text', '')), 0, 500);
            $rating = max(1, min(5, (int) $request->input('rating', 5)));

            if ($name !== '' && $text !== '') {
                Review::create([
                    'customer_name' => $name,
                    'rating' => $rating,
                    'review_text' => $text,
                    'is_approved' => true,
                ]);

                return redirect()->route('admin.reviews')->with('success', 'Review added.');
            }

            return redirect()->route('admin.reviews')->with('error', 'Name and review text are required.');
        }

        return redirect()->route('admin.reviews');
    }

    public function messages(): View
    {
        $messages = ContactMessage::orderBy('is_read')->orderByDesc('created_at')->limit(200)->get();

        return view('admin.messages', compact('messages'));
    }

    public function handleMessages(Request $request): RedirectResponse
    {
        $id = (int) $request->input('id', 0);
        $action = $request->input('action', '');

        if ($action === 'delete') {
            ContactMessage::where('id', $id)->delete();

            return redirect()->route('admin.messages')->with('success', 'Message deleted.');
        }

        if ($action === 'read' || $action === 'unread') {
            ContactMessage::where('id', $id)->update(['is_read' => $action === 'read']);

            return redirect()->route('admin.messages')->with('success', 'Message marked as ' . $action . '.');
        }

        if ($action === 'read_all') {
            ContactMessage::query()->update(['is_read' => true]);

            return redirect()->route('admin.messages')->with('success', 'All messages marked as read.');
        }

        return redirect()->route('admin.messages');
    }
}
