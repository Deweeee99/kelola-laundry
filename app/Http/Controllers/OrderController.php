<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\User;
use App\Models\Order;
use App\Models\Table;
use App\Models\Customer;
use App\Models\DetailOrder;
use App\Models\Transaction;
use Illuminate\Http\Request;
use GuzzleHttp\Promise\Create;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::without('transaction')->get();
        return view('orders.index',compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $menus = Menu::all();
        $tables = Table::where('status','kosong','')->get();
        $customers = Customer::all();
        $users = User::all();
        
        return view('orders.create',compact('menus','tables','customers','users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'nama_menu' => 'required|array|min:1',
            'nama_menu.*'=> 'exists:menus,id',
            'no_meja' => 'required',
            'nomer_tlp' => 'required|exists:customers,nomer_tlp',
            'jumlah_pesanan' => 'required|array|min:1',
            'jumlah_pesanan.*' => 'integer|min:1',
        ];

        $validator = Validator::make($request->all(), $rules);
        if($validator->fails()){
            return back()->withInput()->withErrors($validator);
        }
        $table = Table::where('no_meja',$request->no_meja)->firstOrFail();
        $customer = Customer::where('nomer_tlp',$request->nomer_tlp)->firstOrFail();
        $order = Order::create([
            'id_table' => $table->id,
            'id_customer' => $customer->id,
            'id_user' => Auth::id(),
        ]);
        $table->status = 'terisi';
        $table->save();
        foreach($request->nama_menu as $index => $id_menu){
           DetailOrder:: create([
                'id_order' => $order->id,
                'id_menu' => $id_menu,
                'jumlah_pesanan' => $request->jumlah_pesanan[$index],
           ]);
        }
        $total = 0;
        foreach($order->detailOrders as $detail){
            $total += $detail->jumlah_pesanan * $detail->menu->harga;
        }
        return redirect()->route('orders.index')->with('Pesanan berhasil di buat');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        return view('orders.show',compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
