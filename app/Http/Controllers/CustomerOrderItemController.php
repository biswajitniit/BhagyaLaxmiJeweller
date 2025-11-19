<?php

namespace App\Http\Controllers;

use App\Models\Customerorderitem;
use Illuminate\Http\Request;

class CustomerOrderItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Customerorderitem::findOrFail($id);
        $item->delete();

        return response()->json(['success' => true]);
    }

    public function getMinMaxWeight($item_code)
    {
        $item = Customerorderitem::where('item_code', $item_code)->first();

        if ($item) {
            return response()->json([
                'min_wt' => $item->min_wt,
                'max_wt' => $item->max_wt
            ]);
        } else {
            return response()->json(['error' => 'Item not found'], 404);
        }
    }
}
