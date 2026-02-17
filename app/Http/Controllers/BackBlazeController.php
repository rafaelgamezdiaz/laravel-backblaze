<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BackBlazeController extends Controller
{
    


    public function uploadFile(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|max:2048',
        ]);

        $file = $request->file('photo');

        try {
            $path = $file->store('images', 's3');
        } catch (\Throwable $e) {
            return back()->with('error', 'Error al subir: ' . $e->getMessage());
        }

        if ($path === false) {
            return back()->with('error', 'No se pudo subir el archivo.');
        }

        return back()->with('mensaje', 'Archivo subido con éxito: ' . basename($path));
    }



    public function show()
    {
        $imagenes = [];
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('s3');

        try {
            $paths = $disk->files('images');
            foreach ($paths as $path) {
                try {
                    $imagenes[] = [
                        'path' => $path,
                        'nombre' => basename($path),
                        'url' => $disk->temporaryUrl($path, now()->addMinutes(60)),
                        'tamano' => $disk->size($path),
                        'fecha' => $disk->lastModified($path),
                    ];
                } catch (\Throwable $e) {
                    continue;
                }
            }
            // Más recientes primero
            usort($imagenes, fn ($a, $b) => $b['fecha'] <=> $a['fecha']);
        } catch (\Throwable $e) {
            // Listado fallido
        }

        return view('prueba-backblaze', compact('imagenes'));
    }
}
