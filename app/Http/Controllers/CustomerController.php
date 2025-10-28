<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $customers = Customer::all();
        return view('customers.index',compact('customers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rule = [
            'nama_customer' => 'required',
            'jenis_kelamin' => 'required',
            'nomer_tlp' => 'required',
            'alamat' => 'required'
        ];
        $validator = Validator::make($request->all(),$rule);
        if($validator->fails()){
            return back()->withInput()->withErrors($validator);
        }
        
        Customer::create($request->all());
        return redirect()->route('customers.index')->with('sukses','Pembeli berhasil di tambahkan');
    }
    
    /**
     * Display the specified resource.
    */
    public function show(Customer $customer)
    {
        //
    }
    
    /**
     * Show the form for editing the specified resource.
    */
    public function edit(Customer $customer)
    {
        return view('customers.edit',compact('customer'));
    }
    
    /**
     * Update the specified resource in storage.
    */
    public function update(Request $request, Customer $customer)
    {
        $rule = [
            'nama_customer' => 'required',
            'jenis_kelamin' => 'required',
            'nomer_tlp' => 'required',
            'alamat' => 'required'
        ];

        $validator = Validator::make($request->all(), $rule);
        if($validator->fails()){
            return back()->withInput()->withErrors($validator);
        }

        $customer->nama_customer = $request->nama_customer;
        $customer->jenis_kelamin = $request->jenis_kelamin;
        $customer->nomer_tlp = $request->nomer_tlp;
        $customer->alamat = $request->alamat;
        $customer->save();
        return redirect()->route('customers.index')->with('sukses','Pelanggan berhasil di tambahkan');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('sukses','Pelanggan berhasil di hapus');
    }
}
