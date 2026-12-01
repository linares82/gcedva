<?php

namespace App\Http\Controllers;

use App\Caja;
use App\DevolucionesCaja;
use App\Empleado;
use App\Http\Controllers\Controller;
use App\Http\Requests;
use App\Http\Requests\createDevolucionesCaja;
use App\Http\Requests\updateDevolucionesCaja;
use App\Plantel;
use Auth;
use Illuminate\Http\Request;

class DevolucionesCajasController extends Controller
{

	/**
	 * Display a listing of the resource.
	 *
	 * @return Response
	 */
	public function index(Request $request)
	{
		$devolucionesCajas = DevolucionesCaja::getAllData($request);

		return view('devolucionesCajas.index', compact('devolucionesCajas'));
	}

	/**
	 * Show the form for creating a new resource.
	 *
	 * @return Response
	 */
	public function create(Request $request)
	{
		$caja = Caja::with(['cliente', 'plantel', 'cliente.combinacionCliente.grado', 'cajaLn.cajaConcepto'])->find($request->caja);
		return view('devolucionesCajas.create', compact('caja'))
			->with('list', DevolucionesCaja::getListFromAllRelationApps());
	}

	/**
	 * Store a newly created resource in storage.
	 *
	 * @param Request $request
	 * @return Response
	 */
	public function store(createDevolucionesCaja $request)
	{

		$input = $request->all();
		$caja = Caja::find($input['caja_id']);

		$input['usu_alta_id'] = Auth::user()->id;
		$input['usu_mod_id'] = Auth::user()->id;
		$input['st_dev_caja_id'] = 1;

		//create data
		DevolucionesCaja::create($input);


		return redirect()->route('devolucionesCajas.index')->with('message', 'Registro Creado.');
	}

	/**
	 * Display the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function show($id, DevolucionesCaja $devolucionesCaja)
	{
		$devolucionesCaja = $devolucionesCaja->find($id);
		return view('devolucionesCajas.show', compact('devolucionesCaja'));
	}

	/**
	 * Show the form for editing the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function edit($id, DevolucionesCaja $devolucionesCaja)
	{
		$devolucionesCaja = $devolucionesCaja->find($id);
		$caja = $devolucionesCaja->caja;
		return view('devolucionesCajas.edit', compact('devolucionesCaja', 'caja'))
			->with('list', DevolucionesCaja::getListFromAllRelationApps());
	}

	/**
	 * Show the form for duplicatting the specified resource.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function duplicate($id, DevolucionesCaja $devolucionesCaja)
	{
		$devolucionesCaja = $devolucionesCaja->find($id);
		return view('devolucionesCajas.duplicate', compact('devolucionesCaja'))
			->with('list', DevolucionesCaja::getListFromAllRelationApps());
	}

	/**
	 * Update the specified resource in storage.
	 *
	 * @param  int  $id
	 * @param Request $request
	 * @return Response
	 */
	public function update($id, DevolucionesCaja $devolucionesCaja, updateDevolucionesCaja $request)
	{
		$input = $request->all();
		$input['usu_mod_id'] = Auth::user()->id;
		$caja = Caja::find($input['caja_id']);
		$input['monto'] = $input['porcentaje'] * $caja->total;
		//update data
		$devolucionesCaja = $devolucionesCaja->find($id);
		$devolucionesCaja->update($input);

		return redirect()->route('devolucionesCajas.index')->with('message', 'Registro Actualizado.');
	}

	/**
	 * Remove the specified resource from storage.
	 *
	 * @param  int  $id
	 * @return Response
	 */
	public function destroy($id, DevolucionesCaja $devolucionesCaja)
	{
		$devolucionesCaja = $devolucionesCaja->find($id);
		$devolucionesCaja->delete();

		return redirect()->route('devolucionesCajas.index')->with('message', 'Registro Borrado.');
	}

	public function aprobar($id, DevolucionesCaja $devolucionesCaja)
	{
		$devolucionesCaja = $devolucionesCaja->find($id);
		$devolucionesCaja->st_dev_caja_id = 2;
		$devolucionesCaja->save();

		return redirect()->route('devolucionesCajas.show', $id)->with('message', 'Registro Aprobado.');
	}

	public function rechazar($id, DevolucionesCaja $devolucionesCaja)
	{
		$devolucionesCaja = $devolucionesCaja->find($id);
		$devolucionesCaja->st_dev_caja_id = 3;
		$devolucionesCaja->save();

		return redirect()->route('devolucionesCajas.show', $id)->with('message', 'Registro Rechazado.');
	}

	public function rptDevoluciones()
	{
		$empleado = Empleado::where('user_id', '=', Auth::user()->id)->where('st_empleado_id', '<>', 3)->first();

		$planteles = array();
		foreach ($empleado->plantels as $p) {
			//dd($p->id);
			array_push($planteles, $p->id);
		}
		$plantels = Plantel::whereIn('id', $planteles)->pluck('razon', 'id');
		$plantels->prepend('Seleccionar Opción', 0);

		return view('devolucionesCajas.Reportes.devoluciones', compact('plantels'));
	}

	public function rptDevolucionesR(Request $request)
	{
		$data = $request->all();
		$devoluciones = DevolucionesCaja::select(
			'c.consecutivo',
			'cl.id as cliente_id',
			'cl.nombre',
			'cl.nombre2',
			'cl.ape_paterno',
			'cl.ape_materno',
			'p.razon as plantel',
			'cc.name as concepto',
			'g.name as grado',
			'm.name as motivo',
			'sdc.name as estatus',
			'devoluciones_cajas.monto',
			'devoluciones_cajas.created_at',
			'devoluciones_cajas.porcentaje',
			'devoluciones_cajas.id'
		)
			->join('cajas as c', 'c.id', '=', 'devoluciones_cajas.caja_id')
			->join('clientes as cl', 'cl.id', '=', 'devoluciones_cajas.cliente_id')
			->join('plantels as p', 'p.id', '=', 'devoluciones_cajas.plantel_id')
			->join('caja_conceptos as cc', 'cc.id', '=', 'devoluciones_cajas.caja_concepto_id')
			->join('grados as g', 'g.id', '=', 'devoluciones_cajas.grado_id')
			->join('motivos_dev_cajas as m', 'm.id', '=', 'devoluciones_cajas.motivos_dev_caja_id')
			->join('st_dev_cajas as sdc', 'sdc.id', '=', 'devoluciones_cajas.st_dev_caja_id')
			->where('devoluciones_cajas.st_dev_caja_id', '=', 2)
			->whereIn('c.plantel_id', $data['plantel_f'])
			->where('devoluciones_cajas.created_at', '>=', $data['fecha_f'])
			->where('devoluciones_cajas.created_at', '<=', $data['fecha_t'])
			->get();


		return view('devolucionesCajas.Reportes.devolucionesR', array(
			'devoluciones' => $devoluciones,
			'data' => $data
		));
	}
}
