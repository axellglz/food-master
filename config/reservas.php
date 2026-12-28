<?php

# Configuración del módulo de reservas.
# Cambia aquí el cupo y el horario; todo el sistema (formulario, validación y panel) lee estos valores.

return [

    # Zona horaria del restaurante. Se usa para saber qué es "hoy" y "ahora" al reservar.
    # (La app guarda sus fechas internas en UTC; las reservas se manejan en hora local.)
    'zona_horaria' => env('RESERVAS_ZONA_HORARIA', 'America/Mexico_City'),

    # Máximo de PERSONAS que el restaurante puede recibir en cada horario (cupo por hora).
    'cupo_por_hora' => (int) env('RESERVAS_CUPO_POR_HORA', 40),

    # Máximo de personas en una sola reserva (grupos más grandes deben llamar al restaurante).
    'max_personas' => (int) env('RESERVAS_MAX_PERSONAS', 12),

    # Duración de cada turno en minutos: los horarios se ofrecen cada 60 min (13:00, 14:00, ...).
    'duracion_turno' => 60,

    # Con cuántos días de anticipación se puede reservar como máximo.
    'dias_anticipacion' => 60,

    # Minutos mínimos entre "ahora" y la hora de la reserva (para que la cocina se prepare).
    'minutos_anticipacion' => 60,

    # Horario por día de la semana (1 = lunes ... 7 = domingo): [abre, cierra].
    # El último turno reservable es una hora antes del cierre. null = cerrado ese día.
    # Debe coincidir con el horario que muestra la página de inicio.
    'horario' => [
        1 => ['07:00', '21:00'],
        2 => ['07:00', '21:00'],
        3 => ['07:00', '21:00'],
        4 => ['07:00', '21:00'],
        5 => ['07:00', '21:00'],
        6 => ['08:00', '22:00'],
        7 => ['09:00', '15:00'],
    ],
];
