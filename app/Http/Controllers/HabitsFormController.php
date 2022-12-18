<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\User;
use App\Models\FormData;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\RegisteredUserController;

class HabitsFormController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $grupoAlimentos = Form::where('name', 'Frecuencia de Consumo')->get(['questions']);
        return view('habitsForm', compact('grupoAlimentos'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //*HACER QUE TODOS LOS GRUPOS DE ALIMENTOS SEAN REQUIRED Y ENTRE 0-15
        $form = Form::where('name', 'Frecuencia de Consumo')->first(['questions','id']); //Query del formulario
        $grupoAlimentos = json_decode($form['questions']); //Query -> array
        $grupoAlimentosValidate = collect();
        foreach ($grupoAlimentos as $key => $alimento) {
            // Cada alimento se pasa a sanake_case y se añade como key. En el value esta lo que se valida
            $grupoAlimentosValidate->put(str_replace(' ', '_',$alimento), 'required|integer|between:0,16');
        }
        $validated = $request->validate($grupoAlimentosValidate->toArray()); //Validación

        
        //*GUARDADO DE DATOS RELLENADOS
        $data = json_encode($request->except('_token'));
        auth()->user()->formData()->create(['data' => $data,'form_id'=>$form['id']]);
        // return json_decode($data, true)['Lácteos_enteros'];


        //*GUARDAR EN BD QUE EL USUARIO YA HA RELLENADO EL FORMULARIO
        (new RegisteredUserController)->habitsFormFilled();
        return redirect()->route('dashboard');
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
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
