<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = Transaction::orderByDesc('created_at')->get();
        return view('transactions.index',compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $orders = Order::without('transaction')->get();
        return view('transactions.create',compact('orders'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'id_order' => 'required|exists:orders,id',
            'bayar' => 'required|numeric|min:1',
        ];
        $validator = Validator::make($request->all(),$rules);
        if($validator->fails()){
            return back()->withInput()->withErrors($validator);
        }
        $order = Order::where('id',$request->id_order)->firstOrFail();
        $total = $order->detailOrders->reduce(function($carry, $detail){
            return $carry + ($detail->jumlah_pesanan * $detail->menu->harga);
        },0);
        if($request->bayar < $total){
            return back()->withInput()->withErrors(['bayar' => 'Jumlah bayar tidak mencukupi total harga']);
        }
        Transaction::create([
            'id_order' => $order->id,
            'id_table' => $order->table->id,
            'total' => $total,
            'bayar' => $request->bayar
        ]);
        $order->table->update(['status' => 'kosong']);
        return redirect()->route('transactions.index')->with('sukses','Transaksi berhasil di buat');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        //
    }
}
