<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\EquipoImagen;
use App\Http\Requests\GuardarEquipoImagenRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class EquipoImagenController extends Controller
{
    public function store(GuardarEquipoImagenRequest $request, Equipo $equipo)
    {
        $archivosGuardados = [];

        try {

            DB::beginTransaction();

            foreach ($request->file('imagenes') as $imagen) {

                $ruta = $imagen->store('equipment_images', 'local');

                if (!$ruta) {
                    throw new \Exception('No se pudo guardar la imagen.');
                }

                $archivosGuardados[] = $ruta;

                $equipo->imagenes()->create([
                    'nombre_archivo' => basename($ruta)
                ]);
            }

            DB::commit();

        } catch (\Throwable $e) {

            DB::rollBack();

            foreach ($archivosGuardados as $archivo) {
                Storage::disk('local')->delete($archivo);
            }

            report($e);

            return redirect()->route('equipos.show', $equipo->id)
                ->withErrors(['imagenes' => 'No se pudieron guardar las imagenes.']);
        }

        return redirect()->route('equipos.show', $equipo->id)
            ->with('mensaje', 'Imagenes guardadas correctamente.');
    }

    public function show(EquipoImagen $imagen)
    {
        $equipo = $imagen->equipo;

        if (!$equipo) {
            abort(404);
        }

        $usuario = Auth::user();

        if ($usuario->rol->nombre === 'operador') {

            if (!$usuario->categoria || $usuario->categoria->eliminado) {
                abort(403, 'No tiene una categoria valida asignada.');
            }

            if ($equipo->categoria_id != $usuario->categoria_id) {
                abort(403, 'No tiene permiso para consultar esta imagen.');
            }
        }

        $ruta = 'equipment_images/' . $imagen->nombre_archivo;

        if (!Storage::disk('local')->exists($ruta)) {
            abort(404);
        }

        $contenido = Storage::disk('local')->get($ruta);
        $tipo = Storage::disk('local')->mimeType($ruta);

        if ($contenido === null || $contenido === '') {
            abort(404);
        }

        return response($contenido, 200, [
            'Content-Type' => $tipo,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff'
        ]);
    }

    public function destroy(EquipoImagen $imagen)
    {
        $equipo = $imagen->equipo;

        if (!$equipo) {
            abort(404);
        }

        $ruta = 'equipment_images/' . $imagen->nombre_archivo;

        DB::transaction(function () use ($imagen) {
            $imagen->delete();
        });

        if (!Storage::disk('local')->delete($ruta)) {

            report(new \RuntimeException(
                'No se pudo eliminar el archivo: ' . $ruta
            ));

            return redirect()->route('equipos.show', $equipo->id)
                ->withErrors(['imagenes' => 'Se elimino el registro, pero no el archivo almacenado.']);
        }

        return redirect()->route('equipos.show', $equipo->id)
            ->with('mensaje', 'Imagen eliminada correctamente.');
    }
}
