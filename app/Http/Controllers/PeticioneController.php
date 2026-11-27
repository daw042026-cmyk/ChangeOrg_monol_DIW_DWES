<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Peticione;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
class PeticioneController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['index', 'show']),
        ];
    }
    public function index(){
        $peticiones = Peticione::all();
        return view('peticiones.index', compact('peticiones'));
    }
    public function show($id){
        $peticion=Peticione::findOrFail($id);
        return view('peticiones.show', compact('peticion'));
    }
    public function listmine(Request $request)
     {
        try {

            $user = Auth::user();
            $id= Auth::id();
            // Obtener solo el ID del usuario

            $peticiones = Peticione::where('user_id', $id)->get();
        }catch (\Exception $exception){
            return back()->withError( $exception->getMessage())->withInput();
        }
        return view('peticiones.mine', compact('peticiones'));
    }

    public function create(Request $request)
    {
        $categorias = Categoria::all();

        return view('peticiones.create', compact('categorias'));
    }

    public function store(Request $request){
        $request->merge(['firmantes' => 0]);
        $peticion= new Peticione();
        $validator = Validator::make($request-> all(), [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'destinatario' => 'required|string|max:255',
            'firmantes' => 'required|integer',
            'estado' =>  'required|in:aceptada,pendiente',
            'categoria_id' => 'required|integer',
        ]);
        if ($validator-> fails()) {
            return response()-> json($validator-> messages(), 400);
        }

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
       // ------------------
        $input = $request->all();

        $peticion->titulo = $request->input('titulo');
        $peticion->descripcion = $request->input('descripcion');
        $peticion->destinatario = $request->input('destinatario');
        $peticion->firmantes = $request->input('firmantes');
        $peticion->estado = $request->input('estado');
        try {
        $categoria = Categoria::findOrFail($input['categoria_id']);
        //hardcodear el user creador
       // $user_id=1;
        $userauth = Auth::user();
        $id= Auth::id();
        $user=User::findOrFail($id);

        $peticion->user()->associate($user);
        $peticion->categoria()->associate($categoria);


        $res=$peticion->save();
       // ----------------------
            if ($res) {
                //  $res_file = $this->fileUpload($request, $petition->id);
                //if ($res_file) {
                return redirect('/mispeticiones');}
            else{
                return back()->withError('Error creando la petition')->withInput();
            }
        }catch (\Exception $exception){
            return back()->withError( $exception->getMessage())->withInput();
        }

    }
    public function firmar($id)
    {
        $peticione = Peticione::findOrFail($id);
        $userId = auth()->id();

        if (! $peticione->firmantes()->where('user_id', $userId)->exists()) {
            $peticione->firmantes()->attach($userId);
            $peticione->increment('firmantes');
        }

        return back();
    }
    public function verCategoria(Request $request, $id){
        $peticion=Peticione::findOrFail($id);
        $categoria=$peticion->categoria;
        return response()->json(['message' => 'Categoria encontrada', 'data' => $peticion, $categoria], 200);
    }
    public function verFirmantes( Request $request, $id){
        $peticion=Peticione::findOrFail($id);
        $firmantes=$peticion->firmantes()->get();
        return response()->json(['message' => 'Firmantes encontrados', 'data' => $peticion->firmantes,  $firmantes], 200);

    }
    public function updateEstado(Request $request, $id){
        $peticion = Peticione::findOrFail($id);
        $validator = Validator::make($request-> all(), [
            'estado' => 'required|in:aceptada,pendiente',
        ]);
        if ($validator-> fails()) {
            return response()-> json($validator-> messages(), 400);
        }
        $peticion->estado = $request->input('estado');
        $peticion->save();
        //en routes tb se puede con patch (act. parciales) y poner $peticion->update($request->only('estado'));
        //en routes con put y aquí con save, es correcto para actualizaciones parciales.
        return response()->json(['message' => 'Peticion Updated', 'data' => $peticion], 200);
    }
    public function update(Request $request, $id){
        if (Peticione::findOrFail($id)->user_id !== Auth::id()) {
            abort(403);
        }
        $input = $request->all();
        $peticion=Peticione::findOrFail($id);
        $validator = Validator::make($request-> all(), [
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string|max:255',
            'destinatario' => 'required|string|max:255',
            'categoria_id' => 'required|integer',
            ]);
        if ($validator-> fails()) {
            return response()-> json($validator-> messages(), 400);

        }
        $peticion->titulo = $request->input('titulo');
        $peticion->descripcion = $request->input('descripcion');
        $peticion->destinatario = $request->input('destinatario');
        $peticion->categoria_id = $request->input('categoria_id');
        $res = $peticion->update();
        $peticion->save();

        return redirect('/mispeticiones')->with('success', 'Petición actualizada.');
    }
    public function destroy(Request $request, $id)
    {
        $peticion = Peticione::findOrFail($id);

        if ($peticion->user_id !== Auth::id()) {
            abort(403);
        }

        $peticion->firmantes()->detach();
        $peticion->delete();

        return redirect('/mispeticiones')->with('success', 'Petición eliminada.');
    }

    public function peticionesFirmadas(Request $request)
    {
        $user = Auth::user();
        $peticiones = $user->peticionesFirmadas()->get();

        return view('peticiones.firmadas', compact('peticiones'));
    }
}
