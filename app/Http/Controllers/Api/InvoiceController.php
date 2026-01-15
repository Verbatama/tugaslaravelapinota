<?php

namespace App\Http\Controllers\Api;
use App\Models\Item;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use Validator;               
use App\Models\InvoiceItem;
use App\Http\Resources\InvoiceResource;

class InvoiceController extends Controller
{
    
  public function index(){
        return InvoiceResource::collection(Invoice::with('items')->get())
            ->additional([
                'status' => 200,
                'message' => 'Invoices retrieved successfully',
            ]);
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
            $invoice->items()->attach($itemData->id, [
                'jumlah' => $item['jumlah'],
                'total_harga' => $itemData->harga * $item['jumlah'],
            ]);
        }

        return (new InvoiceResource($invoice))
            ->additional([
                'status' => 201,
                'message' => 'Invoice created successfully',
            ]);
    }

    public function show($id) {
        $invoice = Invoice::with('items')->findOrFail($id);
        return (new InvoiceResource($invoice))
            ->additional([
                'status' => 200,
                'message' => 'Invoice retrieved successfully',
            ]);
    }
}





