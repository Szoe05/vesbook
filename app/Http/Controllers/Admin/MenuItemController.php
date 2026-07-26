<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMenuItemRequest;
use App\Http\Requests\Admin\UpdateMenuItemRequest;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class MenuItemController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', MenuItem::class);

        $items = MenuItem::latest()->paginate(20);
        $items->getCollection()->transform(function (MenuItem $menu) {
            return [
                'id' => $menu->id,
                'name' => $menu->name,
                'slug' => $menu->slug,
                'description' => $menu->description,
                'price' => $menu->price,
                'photo_url' => $menu->photo_path ? Storage::disk('public')->url($menu->photo_path) : null,
                'stock' => $menu->stock,
                'is_available' => $menu->is_available,
                'created_at' => $menu->created_at?->toDateTimeString(),
                'updated_at' => $menu->updated_at?->toDateTimeString(),
            ];
        });

        return Inertia::render('admin/menu/index', [
            'items' => $items,
        ]);
    }

    public function create()
    {
        $this->authorize('create', MenuItem::class);
        return Inertia::render('admin/menu/create');
    }

    public function edit(MenuItem $menu)
    {
        $this->authorize('view', $menu);
        return Inertia::render('admin/menu/edit', [
            'menu' => $menu,
        ]);
    }

    public function store(StoreMenuItemRequest $request)
    {
        $this->authorize('create', MenuItem::class);
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('menu', 'public');
        }

        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);

        MenuItem::create($data);

        return redirect()->route('admin.menu.index');
    }

    public function update(UpdateMenuItemRequest $request, MenuItem $menu)
    {
        $this->authorize('update', $menu);
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            if ($menu->photo_path) {
                Storage::disk('public')->delete($menu->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('menu', 'public');
        }

        if (isset($data['stock']) && $data['stock'] === 0) {
            $data['is_available'] = false;
        }

        $menu->update($data);

        return redirect()->route('admin.menu.index');
    }

    public function toggleAvailability(MenuItem $menu)
    {
        $menu->is_available = ! $menu->is_available;
        $menu->save();
        return response()->json($menu);
    }

    public function destroy(MenuItem $menu)
    {
        if ($menu->photo_path) {
            Storage::disk('public')->delete($menu->photo_path);
        }
        $menu->delete();
        return response()->json(null, 204);
    }
}
