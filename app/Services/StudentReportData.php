<?php

namespace App\Services;

class StudentReportData
{
    public static function build($student): array
    {
        $sections = [];

        // INFORMACIÓN GENERAL
        $sections['Información general'] = self::clean([
            'Nombre' => $student->nombre,
            'Primer apellido' => $student->primer_apellido,
            'Segundo apellido' => $student->segundo_apellido,
            'Documento' => $student->documento,
            'Correo electrónico' => $student->user->email ?? null,
            'Fecha de nacimiento' => $student->fecha_nacimiento,
            'Sexo' => $student->sexo,
            'Género' => $student->genero,
            'Acceso' => $student->acceso,
            'Subacceso' => $student->subacceso,
            'Estrato' => $student->estrato,
            'PBM' => $student->PBM,
            'Matrículas' => $student->matriculas,
            'Tipo de colegio' => $student->tipo_colegio,
            'Año de terminación del colegio' => $student->ano_terminacion_colegio,
            'Estado' => $student->estado,
        ]);

        // TUTORÍAS
        $tutorias = [];

        foreach ($student->interventions as $i => $intervention) {
            $datos = self::clean([
                'Fecha' => $intervention->fecha,
                'Profesor' => self::teacherName($intervention->teacher),
                'Observación del profesor' => $intervention->observacion_profesor,
                'Observación del estudiante' => $intervention->observacion_estudiante,
            ]);

            if (!empty($datos)) {
                $tutorias['Tutoría ' . ($i + 1)] = $datos;
            }
        }

        if (!empty($tutorias)) {
            $sections['Tutorías'] = $tutorias;
        }

        // SOLICITUDES
        $solicitudes = [];

        foreach ($student->requests as $i => $request) {
            $datos = self::clean([
                'Tipo' => $request->tipo,
                'Descripción' => $request->descripcion,
                'Soportes' => $request->soportes,
                'Decisión' => $request->decision,
                'Acta' => $request->acta,
                'Observaciones' => $request->observaciones,
            ]);

            if ($request->direction) {
                $datos = array_merge(
                    $datos,
                    self::clean($request->direction->toArray())
                );
            }

            foreach ($request->supports as $j => $support) {
                $datos['Soporte asociado ' . ($j + 1)] =
                    json_encode(self::clean($support->toArray()), JSON_UNESCAPED_UNICODE);
            }

            if (!empty($datos)) {
                $solicitudes['Solicitud ' . ($i + 1)] = $datos;
            }
        }

        if (!empty($solicitudes)) {
            $sections['Solicitudes'] = $solicitudes;
        }

        // TRABAJO DE GRADO
        if ($student->thesis) {
            $thesis = $student->thesis;

            $trabajo = self::clean([
                'Director' => self::teacherName($thesis->director),
                'Codirector' => self::teacherName($thesis->coDirector),
                'Modalidad' => $thesis->modalidad,
                'Título' => $thesis->titulo,
                'Fecha de aprobación' => $thesis->fecha_aprobacion,
                'Estado' => $thesis->estado,
                'Periodo' => $thesis->periodo,
                'Repositorio' => $thesis->repositorio,
                'Posgrado' => $thesis->posgrado,
                'Periodo de admisión' => $thesis->periodo_admision,
                'Créditos cursados' => $thesis->creditos_cursados,
            ]);

            if (!empty($trabajo)) {
                $sections['Trabajo de grado'] = $trabajo;
            }
        }

        // PRÁCTICAS
        $practicas = [];

        foreach ($student->practices as $i => $practice) {
            $datos = self::clean([
                'Profesor' => self::teacherName($practice->teacher),
                'Periodo' => $practice->periodo,
                'Empresa' => $practice->empresa,
                'Jefe inmediato' => $practice->jefe_inmediato,
                'Actividades' => $practice->actividades,
                'Observaciones' => $practice->observaciones,
            ]);

            if (!empty($datos)) {
                $practicas['Práctica ' . ($i + 1)] = $datos;
            }
        }

        if (!empty($practicas)) {
            $sections['Prácticas'] = $practicas;
        }

        // INTERACCIÓN INTERDISCIPLINAR
        $interacciones = [];

        foreach ($student->interdisciplinaryInteractions as $i => $interaction) {
            $datos = self::clean([
                'Tipo de sección' => $interaction->tipo_seccion,
                'Tipo' => $interaction->tipo,
                'Nombre' => $interaction->nombre,
                'Descripción' => $interaction->descripcion,
                'Alcance' => $interaction->alcance,
                'Institución' => $interaction->institucion,
                'Objeto' => $interaction->objeto,
                'Convenio de apoyo' => $interaction->convenio_apoyo,
                'Fecha de inicio' => $interaction->fecha_inicio,
                'Fecha de finalización' => $interaction->fecha_fin,
                'Docente relacionado' => $interaction->docente_relacionado,
                'Participación' => $interaction->participacion,
                'Modalidad' => $interaction->modalidad,
                'Ciudad' => $interaction->ciudad,
            ]);

            if (!empty($datos)) {
                $interacciones['Interacción ' . ($i + 1)] = $datos;
            }
        }

        if (!empty($interacciones)) {
            $sections['Interacción interdisciplinar'] = $interacciones;
        }

        // PERFIL DE INGRESO
        if ($student->admission) {
            $admission = $student->admission;

            $perfil = self::clean([
                'Colegio' => $admission->school,
                'Puntaje Saber 11' => $admission->saber11_score,
                'Puntaje de admisión' => $admission->admission_score,
                'Puesto de admisión' => $admission->admission_rank,
                'Ciudad de origen' => $admission->origin_city,
                'Departamento de origen' => $admission->origin_department,
                'Resultados OSO' => $admission->oso_results,
                'Salud mental' => $admission->mental_health,
                'Salud física' => $admission->physical_health,
                'Discapacidad' => $admission->disability,
                'Patologías' => $admission->pathologies,
                'Fecha de registro de patologías' => $admission->pathologies_registration_date,
                'Fecha Saber Pro' => $admission->saberpro_date,
                'Hobby formal' => $admission->formal_hobby,
                'Resultados Saber Pro' => $admission->saberpro_results,
            ]);

            if (!empty($perfil)) {
                $sections['Perfil de ingreso'] = $perfil;
            }
        }

        return $sections;
    }

    private static function clean(array $data): array
    {
        return array_filter($data, function ($value) {
            return $value !== null && $value !== '';
        });
    }

    private static function teacherName($teacher): ?string
    {
        if (!$teacher) {
            return null;
        }

        $name = trim(
            ($teacher->first_name ?? '') . ' ' .
            ($teacher->second_name ?? '') . ' ' .
            ($teacher->last_name ?? '')
        );

        return $name !== '' ? $name : null;
    }
}
