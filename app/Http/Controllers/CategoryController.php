<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = Category::query()
                ->when($request->search, function ($query, $search) {
                    $query->where('code', 'like', "%{$search}%")
                          ->orWhere('name', 'like', "%{$search}%");
                })
                ->latest()
                ->paginate(10)
                ->withQueryString();

        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'code' => ['required', 'string', 'max:20', 'unique:categories,code'],
                'name' => ['required', 'string', 'max:100'],
                'description' => ['nullable', 'string'],
            ],
            [
                'code.required' => 'Kode kategori wajib diisi!',
                'code.max' => 'Kode kategori maksimal 20 karakter!',
                'code.uique' => 'Kode sudah terdaftar!',
                'name.required' => 'Nama kategori wajib diisi!',
                'name.max' => 'Nama kategori maksimal 20 karakter!',
            ]
        );

        Category::firstOrCreate($validated);

        return redirect()->route('categories.index')->with('success', 'Kategori wisata berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate(
            [
                'code' => ['required', 'string', 'max:20', Rule::unique('categories', 'code')->ignore($category->id)],
                'name' => ['required', 'string', 'max:100'],
                'description' => ['nullable', 'string'],
            ],
            [
                'code.required' => 'Kode kategori wajib diisi!',
                'code.max' => 'Kode kategori maksimal 20 karakter!',
                'code.uique' => 'Kode sudah terdaftar!',
                'name.required' => 'Nama kategori wajib diisi!',
                'name.max' => 'Nama kategori maksimal 20 karakter!',
            ]
        );

        $category->update($validated);

        return redirect()->route('categories.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        try {
            $category->delete();

            return redirect()
                ->route('categories.index')
                ->with('success', 'Kategori wisata berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan data lain.');
        }
    }
}
