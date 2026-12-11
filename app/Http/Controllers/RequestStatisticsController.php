<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;

class RequestStatisticsController extends Controller
{
    public function index()
    {
        // Solamente Dirección puede consultar estas estadísticas.
        if (!auth()->user()->role || auth()->user()->role->nombre !== 'Dirección') {
            abort(403, 'No tiene permiso para consultar estas estadísticas.');
        }

        // Tipos de solicitud disponibles en INTEGRA.
        $tiposPermitidos = [
            'Carga mínima',
            'Carga máxima',
            'Homologación de asignaturas',
            'Convalidación de asignaturas',
            'Reingreso',
            'Traslado',
            'Doble Titulación',
            'Cancelación de asignaturas',
            'Cancelación de periodo académico',
        ];

        // Contar las solicitudes registradas por tipo.
        $conteos = RequestModel::selectRaw('tipo, COUNT(*) as cantidad')
            ->whereNotNull('tipo')
            ->groupBy('tipo')
            ->get()
            ->keyBy('tipo');

        // Incluir también los tipos que tienen cero solicitudes.
        $estadisticas = collect($tiposPermitidos)->map(function ($tipo) use ($conteos) {
            return (object) [
                'tipo' => $tipo,
                'cantidad' => (int) ($conteos->get($tipo)->cantidad ?? 0),
            ];
        })->sortByDesc('cantidad')->values();

        $tipos = $estadisticas->pluck('tipo');
        $cantidades = $estadisticas->pluck('cantidad');

        $totalSolicitudes = RequestModel::count();

        // Enviar las estadísticas a la vista principal de solicitudes.
        return view('requests.index', compact(
            'estadisticas',
            'tipos',
            'cantidades',
            'totalSolicitudes'
        ));
    }
}
