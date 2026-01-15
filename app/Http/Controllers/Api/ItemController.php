<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Invoice;
use Validator;

class ItemController extends Controller
{
    public function index()
    {
        return response()->json(Item::all());

    }

    public function store(Request $request)
    {
       $request->validate=Validator::make($request->all(), [
        'kode'=>'required',
        'nama_barang'=>'required',
        'harga'=>'required',
       ]);
       if ($request->validate->fails()) {
        return response()->json(['errors' => $request->validate->errors()], 422);
       }

       $item = Item::create($request->all());
       return response()->json($item, 201);


    }

    public function show($id)
    {
        return response()->json(Item::findOrFail($id));
    }   

    public function update(Request $request, $id){
        $item = Item::findOrFail($id);
        $item->update($request->all());
        return response()->json($item);
        }

    public function destroy($id)
    {
        Item::destroy($id);
        return response()->json(null,204);
    }
}
