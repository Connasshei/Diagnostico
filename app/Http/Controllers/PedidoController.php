<?php

namespace App\Http\Controllers;


use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $pedidos = Pedido::with('cliente')->get();
        return view('pedidos.index', compact('pedidos'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('pedidos.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'fecha' => 'required|date',
            'cantidad' => 'required|string|max:50',
            'id_cliente' => 'required|integer|exists:clientes,id',
            'id_inventario' => 'required|integer|exists:inventario,id',
            'id_empleado' => 'required|integer|exists:empleado,id',
        ]);
        Pedido::create($request->all());
        return redirect()->route('pedidos.index')->with('success', 'Pedido registrado correctamente');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Pedido $pedido)
    {
        //
        return view('pedidos.edit', compact('pedido'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Pedido $pedido)
    {
        //
        $request->validate([
            'fecha' => 'required|date',
            'cantidad' => 'required|string|max:50',
            'id_cliente' => 'required|integer|exists:clientes,id',
            'id_inventario' => 'required|integer|exists:inventario,id',
            'id_empleado' => 'required|integer|exists:empleado,id',
        ]);
        $pedido->update($request->all());
        return redirect()->route('pedidos.index')->with('success', 'Pedido registrado correctamente');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Pedido $pedido)
    {
        //
        $pedido->delete();
        return redirect()->route('pedidos.index')->with('success', 'Pedido eliminado correctamente');
    }
}
