<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $filter = $request->input('filter', 'all'); // all, dimsum, minuman

        $categories = Category::with(['products' => function ($query) use ($search) {
            if ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            }
        }])
        ->when($filter !== 'all', function ($query) use ($filter) {
            $query->where('group', $filter);
        })
        ->get();

        return view('menu.index', compact('categories', 'search', 'filter'));
    }
}
