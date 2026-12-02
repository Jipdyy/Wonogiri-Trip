<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Vacation;
use Illuminate\Http\Request;

class VacationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $vacations = Vacation::query()
                ->when($request->search, function ($query, $search) {
                    $query->where('category_id', 'like', "%{$search}%")
                          ->orWhere('code', 'like', "%{$search}%")
                          ->orWhere('location', 'like', "%{$search}%")
                          ->orWhere('status', 'like', "%{$search}%")
                          ->orWhere('kuota', 'like', "%{$search}%");
                })
                ->latest()
                ->paginate(8)
                ->withQueryString();

        return view('vacations.index', compact('vacations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('vacations.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'code' => ['required', 'string', 'max:20', 'unique:vacations,code'],
                'category_id' => ['required', 'string', 'exists:categories,id'],
                'name' => ['required', 'string', 'max:120'],
                'location' => ['required', 'string', 'max:100'],
                'price' => ['required', 'numeric', 'min:0'],
                'kuota' => ['required', 'integer', 'min:0'],
                'status' => ['required', 'string', 'exists:vacations,status'],
            ],
            [
                'code.required' => 'Kode wajib diisi!',
                'code.max' => 'Kode maksimal 20 karakter!',
                'code.unique' => 'Kode sudah terdaftar!',
                'category_id.required' => 'Kategori wajib diisi!',
                'category_id.exists' => 'Kategori tidak terdaftar.',
                'location.required' => 'Lokasi wisata wajib diisi.',
                'location.max' => 'Lokasi wisata maksimal 100 karakter.',
                'price.required' => 'Harga per orang wajib diisi.',
                'price.min' => 'Harga wajib diisi, minimal Rp. 0',
                'kuota.required' => 'Kuota per hari wajib diisi.',
                'kuota.min' => 'Kuota wajib diisi, minimal 0',
                'status.required' => 'Status wajib diisi.',
                'status.exists' => 'Status tidak terdaftar.',
            ]
        );

        Vacation::firstOrCreate($validated);    
        
        return redirect()->route('vacations.index');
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
    public function edit(Vacation $vacation)
    {
        $categories = Category::orderBy('name')->get();

        return view('vacations.edit', compact('vacation', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vacation $vacation)
    {
        $validated = $request->validate(
            [
                'code' => ['required', 'string', 'max:20', 'unique:vacations,code'],
                'category_id' => ['required', 'string', 'exist:categories,id'],
                'name' => ['required', 'string', 'max:120'],
                'location' => ['required', 'string', 'max:100'],
                'price' => ['required', 'numeric', 'min:0'],
                'kuota' => ['required', 'integer', 'min:0'],
                'status' => ['required', 'string', 'exists:vacations,status'],
            ],
            [
                'code.required' => 'Kode wajib diisi!',
                'code.max' => 'Kode maksimal 20 karakter!',
                'code.unique' => 'Kode sudah terdaftar!',
                'category_id.required' => 'Kategori wajib diisi!',
                'category_id.exists' => 'Kategori tidak terdaftar.',
                'location.required' => 'Lokasi wisata wajib diisi.',
                'location.max' => 'Lokasi wisata maksimal 100 karakter.',
                'price.required' => 'Harga per orang wajib diisi.',
                'price.min' => 'Harga wajib diisi, minimal Rp. 0',
                'kuota.required' => 'Kuota per hari wajib diisi.',
                'kuota.min' => 'Kuota wajib diisi, minimal 0',
                'status.required' => 'Status wajib diisi.',
                'status.exists' => 'Status tidak terdaftar.',
            ]
        );

        $vacation->update();

        return redirect()->route('vacations.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vacation $vacation)
    {
        $vacation->delete();
        return redirect()->route('vacations.index');
    }
}
