<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MenuItemResource;
use App\Models\MenuItem;

class MenuController extends Controller
{
    public function index()
    {
        return MenuItemResource::collection(MenuItem::available()->get());
    }

    public function show(MenuItem $menu)
    {
        if (! $menu->is_available) {
            return response()->json(['message' => 'Not found'], 404);
        }
        return new MenuItemResource($menu);
    }
}
