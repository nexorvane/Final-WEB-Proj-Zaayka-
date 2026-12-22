<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MenuAdminController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('sort_order')->orderBy('name')->get(['id', 'name']);
        $editId = (int) $request->query('edit', 0);
        $editItem = $editId > 0 ? MenuItem::find($editId) : null;
        $showForm = $editItem !== null || $request->has('new');
        $catFilter = (int) $request->query('cat', 0);

        $query = DB::table('menu_items as m')
            ->join('categories as c', 'c.id', '=', 'm.category_id')
            ->select([
                'm.*',
                'c.name as category',
                DB::raw('(SELECT COALESCE(SUM(quantity), 0) FROM order_items WHERE menu_item_id = m.id) as sold'),
            ])
            ->orderBy('c.sort_order')
            ->orderBy('m.name');

        if ($catFilter > 0) {
            $query->where('m.category_id', $catFilter);
        }

        $items = $query->get();

        return view('admin.menu', compact('categories', 'editItem', 'showForm', 'catFilter', 'items'));
    }

    public function handle(Request $request): JsonResponse|RedirectResponse
    {
        $action = $request->input('action', '');
        $itemId = (int) $request->input('item_id', 0);

        if ($action === 'save') {
            $name = mb_substr(trim((string) $request->input('name', '')), 0, 120);
            $description = mb_substr(trim((string) $request->input('description', '')), 0, 500);
            $price = round((float) $request->input('price', 0), 2);
            $categoryId = (int) $request->input('category_id', 0);
            $spiceLevel = max(0, min(3, (int) $request->input('spice_level', 0)));
            $isSignature = $request->has('is_signature');
            $isAvailable = $request->has('is_available');

            $backParams = $itemId ? ['edit' => $itemId] : ['new' => 1];
            if ($name === '' || $price <= 0) {
                return redirect()->route('admin.menu', $backParams)->with('error', 'Dish name and a price greater than zero are required.');
            }

            $photo = save_image_input($request, 'photo', 'photo_link', 'dish');
            if ($photo['error']) {
                return redirect()->route('admin.menu', $backParams)->with('error', $photo['error']);
            }

            try {
                if ($itemId) {
                    $item = MenuItem::findOrFail($itemId);
                    $oldImage = $item->image;
                    $image = $photo['path'] ?? $oldImage;
                    $item->update([
                        'category_id' => $categoryId,
                        'name' => $name,
                        'description' => $description,
                        'price' => $price,
                        'spice_level' => $spiceLevel,
                        'is_signature' => $isSignature,
                        'is_available' => $isAvailable,
                        'image' => $image,
                    ]);
                    if ($photo['path'] && $oldImage !== $photo['path']) {
                        delete_upload($oldImage);
                    }

                    return redirect()->route('admin.menu')->with('success', '"' . $name . '" was updated.');
                }

                MenuItem::create([
                    'category_id' => $categoryId,
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    'spice_level' => $spiceLevel,
                    'is_signature' => $isSignature,
                    'is_available' => $isAvailable,
                    'image' => $photo['path'],
                ]);

                return redirect()->route('admin.menu')->with('success', '"' . $name . '" added to the menu.');
            } catch (\Throwable $e) {
                return redirect()->route('admin.menu', $backParams)->with('error', 'Could not save the dish. Please choose a valid category.');
            }
        }

        if ($action === 'toggle' || $action === 'signature') {
            $col = $action === 'toggle' ? 'is_available' : 'is_signature';
            $item = MenuItem::find($itemId);
            if ($item) {
                $item->update([$col => !$item->{$col}]);
            }
            if ($request->ajax() || $request->boolean('ajax')) {
                return response()->json(['ok' => true]);
            }

            return redirect()->route('admin.menu')->with('success', 'Dish updated.');
        }

        if ($action === 'delete') {
            $item = MenuItem::find($itemId);
            if ($item) {
                $oldImage = $item->image;
                $item->delete();
                delete_upload($oldImage);
            }

            return redirect()->route('admin.menu')->with('success', 'Dish deleted. Past orders keep their record.');
        }

        return redirect()->route('admin.menu');
    }

    public function categories(): View
    {
        $cats = Category::withCount('menuItems as dishes')->orderBy('sort_order')->orderBy('name')->get();

        return view('admin.categories', compact('cats'));
    }

    public function handleCategories(Request $request): RedirectResponse
    {
        $action = $request->input('action', '');
        $id = (int) $request->input('id', 0);
        $name = mb_substr(trim((string) $request->input('name', '')), 0, 80);
        $sort = (int) $request->input('sort_order', 0);

        if ($action === 'add' || $action === 'update') {
            if ($name === '') {
                return redirect()->route('admin.categories')->with('error', 'Please enter a category name.');
            }
            $slug = Str::slug($name) ?: 'item-' . time();
            try {
                if ($action === 'add') {
                    Category::create(['name' => $name, 'slug' => $slug, 'sort_order' => $sort]);

                    return redirect()->route('admin.categories')->with('success', 'Category "' . $name . '" added.');
                }
                Category::where('id', $id)->update(['name' => $name, 'slug' => $slug, 'sort_order' => $sort]);

                return redirect()->route('admin.categories')->with('success', 'Category updated.');
            } catch (\Throwable $e) {
                return redirect()->route('admin.categories')->with('error', 'A category with a similar name already exists.');
            }
        }

        if ($action === 'delete') {
            if (MenuItem::where('category_id', $id)->exists()) {
                return redirect()->route('admin.categories')->with('error', 'This category still has dishes. Move or delete them first.');
            }
            Category::where('id', $id)->delete();

            return redirect()->route('admin.categories')->with('success', 'Category deleted.');
        }

        return redirect()->route('admin.categories');
    }
}
