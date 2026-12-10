<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\EquipoImagen;
use App\Http\Requests\GuardarEquipoImagenRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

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

        $ruta = 'equipment_images/' . $imagen->nombre_archivo;

        if (!Storage::disk('local')->exists($ruta)) {
            abort(404);
        }

        return Storage::disk('local')->response($ruta);
    }

    public function destroy(EquipoImagen $imagen)
    {
        $equipo = $imagen->equipo;

        if (!$equipo) {
            abort(404);
        }

        $ruta = 'equipment_images/' . $imagen->nombre_archivo;

        $imagen->delete();

        if (!Storage::disk('local')->delete($ruta)) {
            return redirect()->route('equipos.show', $equipo->id)
                ->withErrors(['imagenes' => 'No se pudo eliminar el archivo almacenado.']);
        }

        return redirect()->route('equipos.show', $equipo->id)
            ->with('mensaje', 'Imagen eliminada correctamente.');
    }
}
