<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $menus = Menu::all();
        return view('menus.index',compact('menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('menus.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rule = [
            'nama_menu' => 'required',
            'harga' => 'required',
        ];
        $validator = Validator::make($request->all(),$rule);
        if($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        Menu::create($request->all());
        return redirect()->route('menus.index')->with('sukses','Menu berhasil di tambahkan');

    }

    /**
     * Display the specified resource.
     */
    public function show(Menu $menu)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Menu $menu)
    {
        return view('menus.edit',compact('menu'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Menu $menu)
    {
        $rule = [
            'nama_menu' => 'required',
            'harga' => 'required',
        ];

        $validator =Validator::make($request->all(),$rule);
        if($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        $menu->nama_menu = $request->nama_menu;
        $menu->harga = $request->harga;
        $menu->save();

        return redirect()->route('menus.index')->with('suksess','Menu berhasil di ubah');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('menus.index')->with('sukses','Menu berhasil di hapus');
    }
}
