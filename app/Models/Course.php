<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'nombre',
        'codigo_crm',
        'horario_dias',
        'horario_horas',
        'duracion',
        'fecha_inicio',
        'fecha_fin',
        'tematica',
        'salidas_profesionales',
        'objetivo',
        'requisitos',
        'ficha_curso_pdf',
        'fct_horas',
        'familia_profesional',
        'modalidad',
        'estados_empleo',
        'centro',
        'ubicacion',
        'tipo_formacion',
        'imagen',
        'telefono',
        'whatsapp',
        'email',
        'financiacion',
    ];
}
