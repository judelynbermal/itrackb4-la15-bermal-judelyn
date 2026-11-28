<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class FoodController extends Controller
{
    public function index(Request $request)
    {
        $categoryId = $request->query('category_id');
        $restaurant = $request->query('restaurant');
        $search = $request->query('search');
        $availability = $request->query('availability');

        $allowedSorts = ['name', 'price'];

        $sort = $request->query('sort', 'name');

        if (!in_array($sort, $allowedSorts)) {
            $sort = 'name';
        }

        $query = Food::with('category');

        if ($categoryId) {
            $query = $query->where('category_id', $categoryId);
        }

        if ($restaurant) {
            $query = $query->where('restaurant', $restaurant);
        }

        if ($search) {
            $query = $query->where('name', 'like', '%' . $search . '%');
        }

        if ($availability !== null && $availability !== '') {
            $query = $query->where('is_available', $availability);
        }

        $foods = $query->orderBy($sort)
                       ->paginate(6)
                       ->withQueryString();

        $categories = Category::all();

        return view('foods.index', compact(
            'foods',
            'categoryId',
            'restaurant',
            'search',
            'availability',
            'categories',
            'sort'
        ));
    }

    public function create()
    {
        Gate::authorize('create', Food::class);

        $categories = Category::all();

        return view('foods.create', compact('categories'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Food::class);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'restaurant'  => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'nullable|integer|min:0',
        ]);

        $food = Food::create($validated);

        Log::info('Food saved', [
            'id' => $food->id,
        ]);

        return redirect()->route('foods.index');
    }

    public function show(Food $food)
    {
        return view('foods.show', compact('food'));
    }

    public function edit(Food $food)
    {
        Gate::authorize('update', $food);

        $categories = Category::all();

        return view('foods.edit', compact('food', 'categories'));
    }

    public function update(Request $request, Food $food)
    {
        Gate::authorize('update', $food);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'restaurant'  => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'nullable|integer|min:0',
        ]);

        $food->update($validated);

        return redirect()->route('foods.index');
    }

    public function destroy(Food $food)
    {
        Gate::authorize('delete', $food);

        abort_if($food->category->foods()->count() === 1, 403);

        $food->delete();

        return redirect()->route('foods.index');
    }

    public function featured()
    {
        $item = Food::findOrFail(1);

        return view('foods.featured', ['item' => $item]);
    }
}
