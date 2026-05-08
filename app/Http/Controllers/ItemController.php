<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Item::with('category');

        if ($request->search) {
            $query->where('name', 'like', "%$request->search%");
        }

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        return view('dashboard', [
            'items' => $query->latest()->paginate(5),
            'categories' => Category::all(),
            'lowStock' => Item::where('stock', '<', 20)
                ->where('stock', '>', 0)
                ->count(),
            'outStock' => Item::where('stock',0)->count(),
            'totalItems' => Item::count(),
            'totalCategories' => Category::count(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('items.form', [
            'categories' => Category::all(),
            'item' => new Item()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'stock' => 'required|integer',
            'min_stock' => 'required|integer',
            'unit' => 'required',
            'price_buy' => 'required|integer',
            'price_sell' => 'required|integer',
            'weight' => 'required',
            'location' => 'required',
            'description' => 'required',
            'image' => 'required|image|max:2048'
        ]);

        if($request->file('image')){
            $data['image'] = $request->file('image')->store('items','public');
        }

        Item::create($data);

        return redirect('/')->with('success','Barang ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        return view('items.form', [
            'item'=>$item,
            'categories'=>Category::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'stock' => 'required|integer',
            'min_stock' => 'required|integer',
            'unit' => 'required',
            'price_buy' => 'required|integer',
            'price_sell' => 'required|integer',
            'weight' => 'required',
            'location' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|max:2048'
        ]);

        if($request->file('image')){
            $data['image'] = $request->file('image')
                ->store('items','public');
        } else {

            $data['image'] = $item->image;
        }

        $item->update($data);

        return redirect('/')
            ->with('success','Barang berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        $item->delete();
        return back()->with('success','Dihapus');
    }
}
