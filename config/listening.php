<?php

return [
    'steps' => json_decode(file_get_contents(database_path('data/cuestionario.json')), true, 512, JSON_THROW_ON_ERROR),
    'publication_types' => ['Libro', 'Revista publicada'],
    'other' => ['afectados' => 'Otros', 'organizacion' => 'Otro', 'funcion' => 'Otro', 'actividad' => 'Otros'],
    'consent' => 'Autorizo de manera libre, previa, explícita e informada el tratamiento de mis datos personales para las finalidades descritas en la encuesta, de conformidad con la Ley N.° 29733 y su Reglamento. Entiendo que puedo ejercer mis derechos ARCO (Acceso, Rectificación, Cancelación y Oposición) en cualquier momento.',
    'version' => 'piloto-1',
    'types' => ['Tesis y repositorios', 'Literatura gris', 'Página institucional', 'Plan estratégico o estatuto', 'Reporte, boletín o indicador', 'Manual o guía', 'Investigación o congreso', 'Tablero estadístico', 'Política, plan de gobierno o convenio', 'Artículo o patente', 'Señal de formulario', 'Noticia', 'Línea de investigación', 'Marco OCDE, ODS o norma', 'Entidad, unidad o actor'],
    'statuses' => ['Recibida', 'En análisis', 'Informe generado', 'En revisión', 'Aprobada', 'Entregada', 'Cerrada', 'Requiere información adicional', 'Error de procesamiento'],
    'endpoint' => env('LISTENING_AI_ENDPOINT'), 'key' => env('LISTENING_AI_KEY'), 'model' => env('LISTENING_AI_MODEL'),
];
