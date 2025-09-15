<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToModel;
use App\Models\Course;

class CourseImport implements ToModel
{
    public function model(array $row): Course
    {
        return new Course([
            'nombre' => $row[0],
            'codigo_crm' => $row[1],
            'horario_dias' => $row[2],
            'horario_horas' => $row[3],
            'duracion' => $row[4],
            'fecha_inicio' => $row[5],
            'fecha_fin' => $row[6],
            'tematica' => $row[7],
            'salidas_profesionales' => $row[8],
            'objetivo' => $row[9],
            'requisitos' => $row[10],
            'ficha_curso_pdf' => $row[11],
            'fct_horas' => $row[12],
            'familia_profesional' => $row[13],
            'modalidad' => $row[14],
            'estados_empleo' => $row[15],
            'centro' => $row[16],
            'ubicacion' => $row[17],
            'tipo_formacion' => $row[18],
            'imagen' => $row[19],
            'telefono' => $row[20],
            'whatsapp' => $row[21],
            'email' => $row[22],
            'financiacion' => $row[23],
        ]);
    }
}
