<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;

class RequestStatisticsController extends Controller
{
    public function index()
    {
        // SOLAMENTE DIRECCIÓN PUEDE CONSULTAR ESTAS ESTADÍSTICAS.
        if (!auth()->user()->role || auth()->user()->role->nombre !== 'Dirección') {
            abort(403, 'No tiene permiso para consultar estas estadísticas.');
        }

        // TIPOS DE SOLICITUD DISPONIBLES EN SIGE.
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

        // CONTAR LAS SOLICITUDES REGISTRADAS POR TIPO.
        $conteos = RequestModel::selectRaw('tipo, COUNT(*) as cantidad')
            ->whereNotNull('tipo')
            ->groupBy('tipo')
            ->get()
            ->keyBy('tipo');

        // INCLUIR TAMBIÉN LOS TIPOS QUE TIENEN CERO SOLICITUDES.
        $estadisticas = collect($tiposPermitidos)->map(function ($tipo) use ($conteos) {
            return (object) [
                'tipo' => $tipo,
                'cantidad' => (int) ($conteos->get($tipo)->cantidad ?? 0),
            ];
        })->sortByDesc('cantidad')->values();

        $tipos = $estadisticas->pluck('tipo');
        $cantidades = $estadisticas->pluck('cantidad');

        $totalSolicitudes = RequestModel::count();

        return view('requests.statistics', compact(
            'estadisticas',
            'tipos',
            'cantidades',
            'totalSolicitudes'
        ));
    }
}
