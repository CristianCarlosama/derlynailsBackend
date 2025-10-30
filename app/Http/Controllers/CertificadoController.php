<?php

namespace App\Http\Controllers;

use App\Models\Certificado;
use Illuminate\Http\Request;

class CertificadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Certificado::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'archivo' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        // Guardar archivo en storage/app/public/certificados
        $path = $request->file('archivo')->store('certificados', 'public');

        $certificado = Certificado::create([
            'nombre' => $request->nombre,
            'urlArchivo' => '/storage/' . $path,
        ]);

        return response()->json($certificado, 201);
    }

    public function mostrarModal()
    {
        $certificados = Certificado::all();
        return view('modal.ModalCertificado', compact('certificados'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
