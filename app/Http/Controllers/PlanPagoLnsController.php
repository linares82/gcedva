<?php

namespace App\Http\Controllers;

use App\Adeudo;
use App\CajaConcepto;
use App\CombinacionCliente;
use App\Http\Controllers\Controller;
use App\Http\Requests\createPlanPagoLn;
use App\Http\Requests\updatePlanPagoLn;
use App\PlanPago;
use App\PlanPagoLn;
use App\ReglaRecargo;
use Auth;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;
use Validator;

class PlanPagoLnsController extends Controller
{
    protected $rules =
    [];
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $planPagoLns = PlanPagoLn::getAllData($request);

        return view('planPagoLns.index', compact('planPagoLns'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('planPagoLns.create')
            ->with('list', PlanPagoLn::getListFromAllRelationApps());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return Response
     */
    public function store(createPlanPagoLn $request)
    {
        /*$input = $request->all();
        $input['usu_alta_id']=Auth::user()->id;
        $input['usu_mod_id']=Auth::user()->id;
        if(!isset($input['inicial_bnd'])){
        $input['inicial_bnd']=0;
        }else{
        $input['inicial_bnd']=1;
        }

        //create data
        PlanPagoLn::create( $input );

        return redirect()->route('planPagoLns.index')->with('message', 'Registro Creado.');*/
        $validator = Validator::make(Input::all(), $this->rules);
        if ($validator->fails()) {
            return Response::json(array('errors' => $validator->getMessageBag()->toArray()));
        } else {
            $input = $request->all();
            $input['usu_alta_id'] = Auth::user()->id;
            $input['usu_mod_id'] = Auth::user()->id;

            //create data
            $creado = PlanPagoLn::create($input);
            //dd($creado->cuentaRecargo->name);
            $nuevo = PlanPagoLn::find($creado->id);
            $registro['id'] = $nuevo->id;
            $registro['plan_pago_id'] = $nuevo->plan_pago_id;
            $registro['caja_concepto'] = $nuevo->cajaConcepto->name;
            $registro['caja_concepto_id'] = $nuevo->caja_concepto_id;
            $registro['cuenta_contable'] = $nuevo->cuentaContable->name;
            $registro['cuenta_contable_id'] = $nuevo->cuenta_contable_id;
            $registro['cuenta_recargo'] = $nuevo->cuentaRecargo->name;
            $registro['cuenta_recargo_id'] = $nuevo->cuenta_recargo_id;
            $registro['fecha_pago'] = $nuevo->fecha_pago;
            $registro['monto'] = $nuevo->monto;
            $registro['inicial_bnd'] = $nuevo->inicial_bnd;
            return response()->json($registro);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id, PlanPagoLn $planPagoLn)
    {
        $planPagoLn = $planPagoLn->find($id);
        return view('planPagoLns.show', compact('planPagoLn'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id, PlanPagoLn $planPagoLn)
    {
        $planPagoLn = $planPagoLn->find($id);
        return view('planPagoLns.edit', compact('planPagoLn'))
            ->with('list', PlanPagoLn::getListFromAllRelationApps());
    }

    /**
     * Show the form for duplicatting the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function duplicate($id, PlanPagoLn $planPagoLn)
    {
        $planPagoLn = $planPagoLn->find($id);
        return view('planPagoLns.duplicate', compact('planPagoLn'))
            ->with('list', PlanPagoLn::getListFromAllRelationApps());
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @param Request $request
     * @return Response
     */
    public function update($id, PlanPagoLn $planPagoLn, updatePlanPagoLn $request)
    {
        /*$input = $request->all();
        $input['usu_mod_id']=Auth::user()->id;
        if(!isset($input['inicial_bnd'])){
        $input['inicial_bnd']=0;
        }else{
        $input['inicial_bnd']=1;
        }
        //update data
        $planPagoLn=$planPagoLn->find($id);
        $planPagoLn->update( $input );

        return redirect()->route('planPagoLns.index')->with('message', 'Registro Actualizado.');
         *
         */
        $validator = Validator::make(Input::all(), $this->rules);
        if ($validator->fails()) {
            return Response::json(array('errors' => $validator->getMessageBag()->toArray()));
        } else {
            $planPagoLn = $planPagoLn->find($id);
            $input = $request->all();
            $input['usu_alta_id'] = Auth::user()->id;
            $input['usu_mod_id'] = Auth::user()->id;

            //dd($input);
            $planPagoLn->update($input);
            $nuevo = $planPagoLn->find($id);
            $registro['id'] = $nuevo->id;
            $registro['plan_pago_id'] = $nuevo->plan_pago_id;
            $registro['caja_concepto'] = $nuevo->cajaConcepto->name;
            $registro['caja_concepto_id'] = $nuevo->caja_concepto_id;
            $registro['cuenta_contable'] = $nuevo->cuentaContable->name;
            $registro['cuenta_contable_id'] = $nuevo->cuenta_contable_id;
            $registro['cuenta_recargo'] = $nuevo->cuentaRecargo->name;
            $registro['cuenta_recargo_id'] = $nuevo->cuenta_recargo_id;
            $registro['fecha_pago'] = $nuevo->fecha_pago;
            $registro['monto'] = $nuevo->monto;
            $registro['inicial_bnd'] = $nuevo->inicial_bnd;
            return response()->json($registro);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id, PlanPagoLn $planPagoLn)
    {
        $nuevo = $planPagoLn->find($id);

        $registro['id'] = $nuevo->id;
        $registro['plan_pago_id'] = $nuevo->plan_pago_id;
        $registro['caja_concepto'] = $nuevo->cajaConcepto->name;
        $registro['caja_concepto_id'] = $nuevo->caja_concepto_id;
        $registro['cuenta_contable'] = $nuevo->cuentaContable->name;
        $registro['cuenta_contable_id'] = $nuevo->cuenta_contable_id;
        $registro['cuenta_recargo'] = $nuevo->cuentaRecargo->name;
        $registro['cuenta_recargo_id'] = $nuevo->cuenta_recargo_id;
        $registro['fecha_pago'] = $nuevo->fecha_pago;
        $registro['monto'] = $nuevo->monto;
        $registro['inicial_bnd'] = $nuevo->inicial_bnd;

        $nuevo->delete();
        //dd($registro);
        return response()->json($registro);
        //return redirect()->route('planPagoLns.index')->with('message', 'Registro Borrado.');
    }

    public function addRegla(Request $request)
    {
        if ($request->ajax()) {
            //dd($request->get('regla'));
            $regla = $request->get('regla');
            $linea = $request->get('linea');
            $planPagoLinea = PlanPagoLn::findOrFail($linea);
            $planPagoLinea->reglaRecargos()->attach($regla);
        }
    }

    public function lessRegla(Request $request)
    {
        //dd($request);
        if ($request->ajax()) {
            $regla = $request->get('regla');
            $linea = $request->get('linea');
            $planPagoLinea = PlanPagoLn::findOrFail($linea);
            $planPagoLinea->reglaRecargos()->detach($regla);
        }
    }

    public function getCmbConceptosPlan(Request $request)
    {
        if ($request->ajax()) {
            //dd($request->all());
            $plan = $request->get('plan_f');

            $final = array();
            $r = DB::table('plan_pagos as p')
                ->join('plan_pago_lns as pl', 'pl.plan_pago_id', '=', 'p.id')
                ->join('caja_conceptos as c', 'c.id', '=', 'pl.caja_concepto_id')
                ->select('c.id', 'c.name')
                ->where('p.id', '=', $plan)
                ->where('p.id', '>', '0')
                ->distinct()
                ->get();
            //dd($r);

            foreach ($r as $r1) {

                array_push($final, array(
                    'id' => $r1->id,
                    'name' => $r1->name,
                    'selectec' => ''
                ));
            }
            return $final;
        }
    }

    /*	
    public function extenderEdicion(Request $request)
    {
        $datos = $request->all();

        $linea = PlanPagoLn::find($datos['linea']);
        $adeudos = Adeudo::where('plan_pago_ln_id', $datos['linea'])
            ->where('pagado_bnd', '<>', 1)
            ->whereNull('deleted_at')
            ->get();
        //dd($adeudos);
        foreach ($adeudos as $adeudo) {
            $adeudo->monto = $linea->monto;
            $adeudo->fecha_pago = $linea->fecha_pago;
            $adeudo->save();
        }
        //dd('fil');
        $planPago = $linea->planPago;
        //dd($planPago);
        //dd($planPago->lineas->toArray());
        $reglaRecargo = ReglaRecargo::pluck('name', 'id');

        return view('planPagos.show', compact('planPago', 'reglaRecargo'))->with('list', PlanPagoLn::getListFromAllRelationApps());
    }*/

    public function extenderEdicion(Request $request)
    {
        $datos = $request->all();

        $linea = PlanPagoLn::find($datos['linea']);
        $adeudos = Adeudo::where('plan_pago_ln_id', $datos['linea'])
            ->where('pagado_bnd', '<>', 1)
            ->whereNull('deleted_at')
            ->get();
        //dd($adeudos);
        //Solo se editan los registros de adeudos que ya existen 
        if (count($adeudos) > 0) {
            foreach ($adeudos as $adeudo) {
                $adeudo->monto = $linea->monto;
                $adeudo->fecha_pago = $linea->fecha_pago;
                $adeudo->save();
            }
        }
        //Se crean las lineas de adeudos que no existan
        $planPago = $linea->planPago;
        $combinaciones = CombinacionCliente::select('combinacion_clientes.*')
            ->join('clientes as c', 'c.id', 'combinacion_clientes.cliente_id')
            ->where('plan_pago_id', $planPago->id)
            ->where('c.st_cliente_id', '<>', 3)
            ->where('cuenta_ticket_pago', '>=', 1)
            ->get();

        foreach ($combinaciones as $combinacion) {
            $existe_linea = $combinacion
                ->adeudos()
                ->where('plan_pago_ln_id', $linea->id)
                ->count();
            //dd($combinacion);

            if ($existe_linea == 0) {
                //dd($combinacion);
                $registro['cliente_id'] = $combinacion->cliente_id;
                $registro['caja_id'] = 0;
                $registro['combinacion_cliente_id'] = $combinacion->id;
                $registro['caja_concepto_id'] = $linea->caja_concepto_id;
                $registro['cuenta_contable_id'] = $linea->cuenta_contable_id;
                $registro['cuenta_recargo_id'] = $linea->cuenta_recargo_id;
                $registro['fecha_pago'] = $linea->fecha_pago;
                $registro['monto'] = $linea->monto;
                $registro['inicial_bnd'] = $linea->inicial_bnd;
                $registro['pagado_bnd'] = 0;
                $registro['plan_pago_ln_id'] = $linea->id;
                $registro['usu_alta_id'] = Auth::user()->id;
                $registro['usu_mod_id'] = Auth::user()->id;

                Adeudo::create($registro);
            }
            //dd("primer adedudo creado");
        }

        //dd('fil');
        $planPago = $linea->planPago;
        //dd($planPago);
        //dd($planPago->lineas->toArray());
        $reglaRecargo = ReglaRecargo::pluck('name', 'id');
        $conceptos = CajaConcepto::where('bnd_editar_plan_pagos', 1)->pluck('name', 'id');

        return view('planPagos.show', compact('planPago', 'reglaRecargo', 'conceptos'))->with('list', PlanPagoLn::getListFromAllRelationApps());
    }



    public function editMontoLineas(Request $request)
    {
        $datos = $request->all();
        //dd($datos);
        $total_lineas_afectadas = 0;
        $total_adeudos_afectados = 0;
        $conceptos = array(0, 0, 0, 0, 0, 0, 0, 0, 0);
        if ($datos['monto_1-f'] <> 0) {
            $conceptos[1] = $datos['caja_concepto_id_1-f'];
        }
        if ($datos['monto_2-f'] <> 0) {
            $conceptos[2] = $datos['caja_concepto_id_2-f'];
        }
        if ($datos['monto_3-f'] <> 0) {
            $conceptos[3] = $datos['caja_concepto_id_3-f'];
        }
        if ($datos['monto_4-f'] <> 0) {
            $conceptos[4] = $datos['caja_concepto_id_4-f'];
        }
        if ($datos['monto_5-f'] <> 0) {
            $conceptos[5] = $datos['caja_concepto_id_5-f'];
        }
        if ($datos['monto_6-f'] <> 0) {
            $conceptos[6] = $datos['caja_concepto_id_6-f'];
        }
        if ($datos['monto_7-f'] <> 0) {
            $conceptos[7] = $datos['caja_concepto_id_7-f'];
        }
        if ($datos['monto_8-f'] <> 0) {
            $conceptos[8] = $datos['caja_concepto_id_8-f'];
        }
        //dd($conceptos);
        if (count($conceptos) > 0) {
            $lineas = PlanPagoLn::where('plan_pago_id', $datos['plan_pago_id-f'])
                ->whereIn('caja_concepto_id', $conceptos)
                ->whereBetween('fecha_pago', [$datos['fecha_f-f'], $datos['fecha_t-f']])
                ->get();

            foreach ($lineas as $linea) {
                if ($linea->caja_concepto_id == $conceptos[1]) {
                    $linea->monto = $datos['monto_1-f'];
                }
                if ($linea->caja_concepto_id == $conceptos[2]) {
                    $linea->monto = $datos['monto_2-f'];
                }
                if ($linea->caja_concepto_id == $conceptos[3]) {
                    $linea->monto = $datos['monto_3-f'];
                }
                if ($linea->caja_concepto_id == $conceptos[4]) {
                    $linea->monto = $datos['monto_4-f'];
                }
                if ($linea->caja_concepto_id == $conceptos[5]) {
                    $linea->monto = $datos['monto_5-f'];
                }
                if ($linea->caja_concepto_id == $conceptos[6]) {
                    $linea->monto = $datos['monto_6-f'];
                }
                if ($linea->caja_concepto_id == $conceptos[7]) {
                    $linea->monto = $datos['monto_7-f'];
                }
                if ($linea->caja_concepto_id == $conceptos[8]) {
                    $linea->monto = $datos['monto_8-f'];
                }
                $linea->save();
                $total_lineas_afectadas++;

                $adeudos = Adeudo::where('plan_pago_ln_id', $linea->id)
                    ->where('pagado_bnd', '<>', 1)
                    ->whereNull('deleted_at')
                    ->get();
                //dd($adeudos);
                foreach ($adeudos as $adeudo) {
                    $total_adeudos_afectados++;
                }
            }
        }

        if (
            isset($datos['bnd_mensualidad-f']) and
            $datos['bnd_mensualidad-f'] == 1 and
            $datos['monto_mensualidades-f'] <> 0
        ) {
            $lineas = PlanPagoLn::select('plan_pago_lns.*')
                ->join('caja_conceptos', 'caja_conceptos.id', '=', 'plan_pago_lns.caja_concepto_id')
                ->where('plan_pago_id', $datos['plan_pago_id-f'])
                ->where('caja_conceptos.bnd_mensualidad', 1)
                ->whereBetween('fecha_pago', [$datos['fecha_f-f'], $datos['fecha_t-f']])
                ->get();
            foreach ($lineas as $linea) {
                $linea->monto = $datos['monto_mensualidades-f'];
                $linea->save();
                $total_lineas_afectadas++;

                $adeudos = Adeudo::where('plan_pago_ln_id', $linea->id)
                    ->where('pagado_bnd', '<>', 1)
                    ->whereNull('deleted_at')
                    ->get();
                foreach ($adeudos as $adeudo) {
                    $total_adeudos_afectados++;
                }
            }
        }
        //dd($lineas);

        $mensaje = 'Lineas de Plan afectadas: ' . $total_lineas_afectadas . "Total de adeudos vinculados: " . $total_adeudos_afectados;
        //dd($mensaje);

        return redirect()->route('planPagos.show', $datos['plan_pago_id-f'])->with('message', $mensaje)->withInput();
    }

    public function extenderEdicionLineasPlan(Request $request)
    {
        $datos = $request->all();
        //dd($datos);
        $total_lineas_afectadas = 0;
        $total_adeudos_afectados = 0;
        $conceptos = array(0, 0, 0, 0, 0, 0, 0, 0, 0);
        if ($datos['monto_1-f'] <> 0) {
            $conceptos[1] = $datos['caja_concepto_id_1-f'];
        }
        if ($datos['monto_2-f'] <> 0) {
            $conceptos[2] = $datos['caja_concepto_id_2-f'];
        }
        if ($datos['monto_3-f'] <> 0) {
            $conceptos[3] = $datos['caja_concepto_id_3-f'];
        }
        if ($datos['monto_4-f'] <> 0) {
            $conceptos[4] = $datos['caja_concepto_id_4-f'];
        }
        if ($datos['monto_5-f'] <> 0) {
            $conceptos[5] = $datos['caja_concepto_id_5-f'];
        }
        if ($datos['monto_6-f'] <> 0) {
            $conceptos[6] = $datos['caja_concepto_id_6-f'];
        }
        if ($datos['monto_7-f'] <> 0) {
            $conceptos[7] = $datos['caja_concepto_id_7-f'];
        }
        if ($datos['monto_8-f'] <> 0) {
            $conceptos[8] = $datos['caja_concepto_id_8-f'];
        }
        if (count($conceptos) > 0) {
            $lineas = PlanPagoLn::where('plan_pago_id', $datos['plan_pago_id-f'])
                ->whereIn('caja_concepto_id', $conceptos)
                ->whereBetween('fecha_pago', [$datos['fecha_f-f'], $datos['fecha_t-f']])
                ->get();

            foreach ($lineas as $linea) {
                /*if ($linea->caja_concepto_id == $conceptos[1]) {
                    $linea->monto = $datos['monto_1-f'];
                }
                if ($linea->caja_concepto_id == $conceptos[2]) {
                    $linea->monto = $datos['monto_2-f'];
                }
                if ($linea->caja_concepto_id == $conceptos[3]) {
                    $linea->monto = $datos['monto_3-f'];
                }
                if ($linea->caja_concepto_id == $conceptos[4]) {
                    $linea->monto = $datos['monto_4-f'];
                }
                if ($linea->caja_concepto_id == $conceptos[5]) {
                    $linea->monto = $datos['monto_5-f'];
                }
                if ($linea->caja_concepto_id == $conceptos[6]) {
                    $linea->monto = $datos['monto_6-f'];
                }
                if ($linea->caja_concepto_id == $conceptos[7]) {
                    $linea->monto = $datos['monto_7-f'];
                }
                if ($linea->caja_concepto_id == $conceptos[8]) {
                    $linea->monto = $datos['monto_8-f'];
                }
                $linea->save();*/
                $total_lineas_afectadas++;

                $adeudos = Adeudo::where('plan_pago_ln_id', $linea->id)
                    ->where('pagado_bnd', '<>', 1)
                    ->whereNull('deleted_at')
                    ->get();
                foreach ($adeudos as $adeudo) {
                    $adeudo->monto = $linea->monto;
                    //$adeudo->fecha_pago = $linea->fecha_pago;
                    $adeudo->save();
                    $total_adeudos_afectados++;
                }
            }
        }

        if (
            isset($datos['bnd_mensualidad-f']) and
            $datos['bnd_mensualidad-f'] == 1 and
            $datos['monto_mensualidades-f'] <> 0
        ) {
            $lineas = PlanPagoLn::select('plan_pago_lns.*')
                ->join('caja_conceptos', 'caja_conceptos.id', '=', 'plan_pago_lns.caja_concepto_id')
                ->where('plan_pago_id', $datos['plan_pago_id-f'])
                ->where('caja_conceptos.bnd_mensualidad', 1)
                ->whereBetween('fecha_pago', [$datos['fecha_f-f'], $datos['fecha_t-f']])
                ->get();

            foreach ($lineas as $linea) {
                //$linea->monto = $datos['monto_mensualidades-f'];
                //$linea->save();
                $total_lineas_afectadas++;

                $adeudos = Adeudo::where('plan_pago_ln_id', $linea->id)
                    ->where('pagado_bnd', '<>', 1)
                    ->whereNull('deleted_at')
                    ->get();
                foreach ($adeudos as $adeudo) {
                    $adeudo->monto = $linea->monto;
                    //$adeudo->fecha_pago = $linea->fecha_pago;
                    $adeudo->save();
                    $total_adeudos_afectados++;
                }
            }
        }
        //dd($lineas);

        $mensaje = "Total de adeudos afectados: " . $total_adeudos_afectados;

        return redirect()->route('planPagos.show', $datos['plan_pago_id-f'])->with('message', $mensaje)->withInput();
    }
}
