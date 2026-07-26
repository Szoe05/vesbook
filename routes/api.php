<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Resources\MenuItemResource;
use App\Models\MenuItem;

Route::get('/menu', function () {
    return MenuItemResource::collection(MenuItem::available()->get());
});

Route::get('/menu/{menu}', function (App\Models\MenuItem $menu) {
    if (! $menu->is_available) {
        return response()->json(['message' => 'Not found'], 404);
    }
    return new MenuItemResource($menu);
});
