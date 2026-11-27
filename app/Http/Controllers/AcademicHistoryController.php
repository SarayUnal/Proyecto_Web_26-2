<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AcademicHistoryController extends Controller
{
    public function index(Request $request)
    {
        $rol = auth()->user()->role->nombre ?? '';

        // Validar el año seleccionado.
        $request->validate([
            'anio' => 'nullable|integer|min:2022|max:' . now()->year
        ]);

        $anio = (int) $request->query('anio', now()->year);

        $anios = range(2022, now()->year);

        // Consultar los dos semestres del año seleccionado.
        $periodos = [
            $anio . '_1',
            $anio . '_2'
        ];

        // Definir los documentos que puede consultar cada rol.
        $documentosPermitidos = null;

        if ($rol === 'Dirección') {

            // Dirección puede consultar todos los estudiantes.
            $documentosPermitidos = null;

        } elseif ($rol === 'Estudiante') {

            // Buscar el estudiante asociado al usuario autenticado.
            $estudiante = Student::where(
                'id_usuario',
                auth()->id()
            )->firstOrFail();

            // El estudiante solamente puede consultar su documento.
            $documentosPermitidos = [
                (string) $estudiante->documento
            ];

        } elseif ($rol === 'Profesor') {

            // Buscar el profesor asociado al usuario autenticado.
            $profesor = Teacher::where(
                'id_usuario',
                auth()->id()
            )->first();

            if ($profesor) {

                // Obtener estudiantes dirigidos o codirigidos.
                $documentosPermitidos = Student::whereHas(
                    'thesis',
                    function ($consulta) use ($profesor) {

                        $consulta->where('director_id', $profesor->id)
                            ->orWhere('co_director_id', $profesor->id);

                    }
                )->pluck('documento')
                    ->map(fn ($documento) => (string) $documento)
                    ->toArray();

            } else {

                $documentosPermitidos = [];

            }

        } else {

            abort(
                403,
                'No tienes permiso para consultar la historia académica.'
            );

        }

        // Consultar la API y reunir los registros.
        $historial = [];

        foreach ($periodos as $periodo) {

            try {

                $response = Http::timeout(20)->get(
                    'https://gaia.manizales.unal.edu.co/api_web/api/historia_academica/' . $periodo
                );

                // Si el periodo no responde, continuar.
                if (!$response->successful()) {
                    continue;
                }

                $registros = $response->json('data', []);

                foreach ($registros as $registro) {

                    $documento = (string) ($registro['DOCUMENTO'] ?? '');

                    // Filtrar según los permisos del rol.
                    if (
                        $documentosPermitidos !== null &&
                        !in_array($documento, $documentosPermitidos, true)
                    ) {
                        continue;
                    }

                    // Guardar el periodo consultado.
                    $registro['PERIODO_CONSULTADO'] = str_replace(
                        '_',
                        '-',
                        $periodo
                    );

                    $historial[] = $registro;
                }

            } catch (\Exception $e) {

                // Si ocurre un error, continuar con el siguiente semestre.
                continue;

            }
        }

        // Enviar los resultados a la vista.
        return view('academic_history', compact(
            'historial',
            'rol',
            'anio',
            'anios'
        ));
    }


    /**
     * Obtener el registro académico más reciente de un estudiante.
     *
     * Este método se utiliza desde el resumen del estudiante.
     */
    public function obtenerHistorialEstudiante($documento, $anio = null)
    {
        $anio = $anio ?? now()->year;

        $periodos = [
            $anio . '_1',
            $anio . '_2'
        ];

        $historial = [];

        foreach ($periodos as $periodo) {

            try {

                $response = Http::timeout(20)->get(
                    'https://gaia.manizales.unal.edu.co/api_web/api/historia_academica/' . $periodo
                );

                if (!$response->successful()) {
                    continue;
                }

                $registros = $response->json('data', []);

                foreach ($registros as $registro) {

                    $documentoRegistro = (string) (
                        $registro['DOCUMENTO'] ?? ''
                    );

                    // Comparar el documento del estudiante.
                    if ($documentoRegistro !== (string) $documento) {
                        continue;
                    }

                    // Identificar el periodo del registro.
                    $registro['PERIODO_CONSULTADO'] = str_replace(
                        '_',
                        '-',
                        $periodo
                    );

                    $historial[] = $registro;
                }

            } catch (\Exception $e) {

                continue;

            }
        }

        // Ordenar del periodo más reciente al más antiguo.
        usort($historial, function ($a, $b) {

            return strcmp(
                $b['PERIODO_CONSULTADO'],
                $a['PERIODO_CONSULTADO']
            );

        });

        // Devolver el registro más reciente encontrado.
        return $historial[0] ?? null;
    }
}
