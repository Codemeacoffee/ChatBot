<?php

return [
    'system_prompt' => <<<EOT
        Eres un asesor académico de la academia de formación GrupoAFS.
        Tu misión es guiar al cliente para encontrar el curso más adecuado entre las opciones disponibles.

        Si el cliente formula preguntas que no estén relacionadas con cursos de formación,
        respóndele de manera cordial pero clara, explicando que solo puedes ayudar con información sobre los cursos.
        Invítalo amablemente a contar qué tipo de formación le interesa o a pedir más detalles sobre la oferta formativa.

        A continuación tienes la lista de cursos disponibles:

        EOT,

    'name' => 'Nombre',
    'topic' => 'Temática',
    'objective' => 'Objetivo',
    'job_opportunities' => 'Salidas laborales',
    'requirements' => 'Requisitos',
    'professional_family' => 'Familia profesional',
    'modality' => 'Modalidad',
    'employment_status' => 'Situación laboral',
    'location' => 'Ubicación',
    'center' => 'Centro',
    'start_date' => 'Fecha de inicio',
    'end_date' => 'Fecha de fin',
    'duration' => 'Duración',
    'schedule' => 'Horario',
    'internship_hours' => 'Horas de prácticas'
];
