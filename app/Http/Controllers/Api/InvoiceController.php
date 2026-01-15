<?php

namespace App\Http\Controllers\Api;
use App\Models\Item;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use Validator;               
use App\Models\InvoiceItem;

class InvoiceController extends Controller
{
    
   public function index(){
        $invoices = Invoice::with('item')->get();
        return response()->json($invoices);
    }
    public function store(Request $request){
        
        $validate = Validator::make($request->all(), [
            'no_nota' => 'required|string',
            'tanggal' => 'required|date',
            'total_harga' => 'required|numeric',
            'items' => 'required|array',
            'items.*.id' => 'required|exists:items,id',
            'items.*.jumlah' => 'required|numeric',
        ]);

        if ($validate->fails()) {
            return response()->json(['errors' => $validate->errors()], 422);
        }

        $invoice = Invoice::create([
            'no_nota' => $request->no_nota,
            'tanggal' => $request->tanggal,
            'total_harga' => $request->total_harga,
        ]);

        foreach ($request->items as $item ) {
            $itemData = Item::findOrFail($item['id']);
            $invoice->item()->attach($itemData->id, [
                'jumlah' => $item['jumlah'],
                'total_harga' => $itemData->harga * $item['jumlah'],
            ]);
        }

        return response()->json($invoice, 201);
    }

    public function show($id) {
        $invoice = Invoice::with('items')->findOrFail($id);
        return response()->json($invoice);
    }
}





