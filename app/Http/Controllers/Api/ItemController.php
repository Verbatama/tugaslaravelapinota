<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Invoice;
use Validator;
use App\Http\Resources\InvoiceResource;
use App\Http\Resources\ItemResource;

class ItemController extends Controller
{
    public function index()
    {
        return ItemResource::collection(Item::all())
        ->additional([
            'status' => 200,
            'message' => 'Items retrieved successfully',
        ]);

    }
    

    public function store(Request $request)
    { 
        // dd($request->all());
       $validator = Validator::make($request->all(), [
        'kode' => 'required|string', 
        'nama_barang' => 'required|string|max:255',
        'harga' => 'required|numeric',
        
       ]);
       if ($validator->fails()) {
        return response()->json(['status' => 422, 'message' => 'Validation Error', 'errors' => $validator->errors()], 422);
       }

       $item = Item::create($validator->validated());
       return ItemResource::collection(Item::all())
        ->additional([
            'status' => 201,
            'message' => 'Item created successfully',
        ]);
    }

    public function show($id)
    {
        return new ItemResource(Item::findOrFail($id));
    }   

    public function update(Request $request, $id){
        $item = Item::findOrFail($id);
        $item->update($request->all());
        return new ItemResource($item);
        }

    public function destroy($id)
    {
        Item::destroy($id);
        return response()->json(['status' => 200, 'message' => 'Item deleted successfully']);
    }
}
