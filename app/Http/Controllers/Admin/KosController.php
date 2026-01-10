<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kos;
use Illuminate\Http\Request;

class KosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kos = Kos::all();
        return view('admin.kos.index', compact('kos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'price' => 'required|numeric|min:0',
            'distance' => 'required|numeric|min:0',
            'facilities' => 'required|integer|min:1|max:5',
            'security' => 'required|integer|min:1|max:5',
            'cleanliness' => 'required|integer|min:1|max:5',
        ]);

        Kos::create($request->all());

        return redirect()->route('admin.kos.index')->with('success', 'Kos created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $kos = Kos::findOrFail($id);
        return view('admin.kos.show', compact('kos'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kos = Kos::findOrFail($id);
        return view('admin.kos.edit', compact('kos'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'price' => 'required|numeric|min:0',
            'distance' => 'required|numeric|min:0',
            'facilities' => 'required|integer|min:1|max:5',
            'security' => 'required|integer|min:1|max:5',
            'cleanliness' => 'required|integer|min:1|max:5',
        ]);

        $kos = Kos::findOrFail($id);
        $kos->update($request->all());

        return redirect()->route('admin.kos.index')->with('success', 'Kos updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kos = Kos::findOrFail($id);
        $kos->delete();

        return redirect()->route('admin.kos.index')->with('success', 'Kos deleted successfully.');
    }
}
