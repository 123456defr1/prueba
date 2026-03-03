<?php
// Este modelo no requiere conexión a base de datos
// Los datos de departamentos son estáticos

class ModeloDepartamento
{
    /**
     * Obtener información de un departamento por su tipo
     * @param string $tipo - 'juvenil', 'femenil', 'infantil'
     * @return array|null
     */
    public function obtenerDepartamento($tipo)
    {
        $departamentos = [
            'juvenil' => [
                'tipo' => 'juvenil',
                'nombre' => 'Departamento Juvenil',
                'nombre_corto' => 'Juvenil',
                'descripcion' => 'Formando líderes jóvenes para Cristo',
                'descripcion_larga' => 'Bienvenidos al Departamento Juvenil de la Iglesia de Dios. Aquí encontrarás recursos espirituales, lecciones de escuela sabática y materiales diseñados especialmente para fortalecer tu fe y liderazgo. Explora nuestras escuelas trimestrales y crece en comunidad con otros jóvenes en Cristo.',
                'icono' => 'bi-lightning-charge',
                'emoji' => '⚡',
                'color_primario' => '#1E4E59',
                'color_secundario' => '#2d7a8e',
                'color_acento' => '#4fd1c5',
                'edad_minima' => 13,
                'edad_maxima' => 25,
                'horario' => 'Domingos 9:30 am'
            ],
            'femenil' => [
                'tipo' => 'femenil',
                'nombre' => 'Departamento Femenil',
                'nombre_corto' => 'Femenil',
                'descripcion' => 'Fortaleciendo a las mujeres de Dios en fe y servicio',
                'descripcion_larga' => 'Bienvenidas al Departamento Femenil de la Iglesia de Dios. Aquí encontrarás recursos espirituales, lecciones de escuela sabática y materiales diseñados especialmente para fortalecer tu fe y servicio a Dios. Explora nuestras escuelas trimestrales y crece en comunidad con otras hermanas en Cristo.',
                'icono' => 'bi-person-hearts',
                'emoji' => '💖',
                'color_primario' => '#9d174d',
                'color_secundario' => '#c026d3',
                'color_acento' => '#f472b6',
                'edad_minima' => null,
                'edad_maxima' => null,
                'horario' => 'Domingos 10:00 am'
            ],
            'infantil' => [
                'tipo' => 'infantil',
                'nombre' => 'Ministerio de Niños',
                'nombre_corto' => 'Infantil',
                'descripcion' => 'Dejad a los niños venir a mí',
                'descripcion_larga' => 'Guiar a los niños a un encuentro personal con Jesús, nutrir su fe con las verdades bíblicas e integrarlos como discípulos activos en la familia de Dios. Creemos que los niños no son solo el futuro de la iglesia, sino parte fundamental del presente.',
                'icono' => 'bi-balloon-heart',
                'emoji' => '🎈',
                'color_primario' => '#059669',
                'color_secundario' => '#10b981',
                'color_acento' => '#34d399',
                'edad_minima' => 3,
                'edad_maxima' => 12,
                'horario' => 'Domingos 9:30 am'
            ]
        ];

        return isset($departamentos[$tipo]) ? $departamentos[$tipo] : null;
    }

    /**
     * Listar todos los departamentos disponibles
     * @return array
     */
    public function listarDepartamentos()
    {
        return [
            $this->obtenerDepartamento('juvenil'),
            $this->obtenerDepartamento('femenil'),
            $this->obtenerDepartamento('infantil')
        ];
    }

    /**
     * Obtener actividades de un departamento
     * @param string $tipo
     * @return array
     */
    public function obtenerActividades($tipo)
    {
        $actividades = [
            'juvenil' => [
                [
                    'titulo' => 'Estudio Bíblico',
                    'descripcion' => 'Profundizamos en la Palabra de Dios con estudios relevantes para jóvenes.',
                    'icono' => 'bi-book',
                    'edad' => '13-25 años',
                    'horario' => 'Domingos 10:00 am'
                ],
                [
                    'titulo' => 'Alabanza Juvenil',
                    'descripcion' => 'Adoración contemporánea con instrumentos y voces jóvenes.',
                    'icono' => 'bi-music-note-beamed',
                    'edad' => '13-25 años',
                    'horario' => 'Domingos 9:30 am'
                ],
                [
                    'titulo' => 'Servicio Comunitario',
                    'descripcion' => 'Proyectos de servicio para impactar nuestra comunidad.',
                    'icono' => 'bi-heart-fill',
                    'edad' => 'Todas las edades',
                    'horario' => 'Sábados 2:00 pm'
                ],
                [
                    'titulo' => 'Deportes y Recreación',
                    'descripcion' => 'Actividades deportivas que fortalecen la comunión fraternal.',
                    'icono' => 'bi-trophy',
                    'edad' => '13-25 años',
                    'horario' => 'Viernes 6:00 pm'
                ]
            ],
            'femenil' => [
                [
                    'titulo' => 'Círculo de Oración',
                    'descripcion' => 'Tiempo de intercesión y comunión entre hermanas en Cristo.',
                    'icono' => 'bi-peace',
                    'edad' => 'Todas las edades',
                    'horario' => 'Miércoles 7:00 pm'
                ],
                [
                    'titulo' => 'Estudio Bíblico Femenil',
                    'descripcion' => 'Profundizamos en temas relevantes para mujeres cristianas.',
                    'icono' => 'bi-book',
                    'edad' => 'Todas las edades',
                    'horario' => 'Domingos 10:00 am'
                ],
                [
                    'titulo' => 'Ministerio de Ayuda',
                    'descripcion' => 'Apoyo a familias necesidad as y servicio comunitario.',
                    'icono' => 'bi-bag-heart',
                    'edad' => 'Todas las edades',
                    'horario' => 'Según necesidad'
                ],
                [
                    'titulo' => 'Talleres y Conferencias',
                    'descripcion' => 'Capacitación en liderazgo, familia y desarrollo personal.',
                    'icono' => 'bi-person-raised-hand',
                    'edad' => 'Todas las edades',
                    'horario' => 'Mensual'
                ]
            ],
            'infantil' => [
                [
                    'titulo' => 'Alabanza Infantil',
                    'descripcion' => 'Canciones con movimientos, coreografías y adoración adaptada para niños.',
                    'icono' => 'bi-music-note-beamed',
                    'edad' => '3-12 años',
                    'horario' => 'Domingos 9:30 am'
                ],
                [
                    'titulo' => 'Historias Bíblicas',
                    'descripcion' => 'Enseñanzas creativas con títeres, teatro y narraciones interactivas.',
                    'icono' => 'bi-book',
                    'edad' => 'Todas las edades',
                    'horario' => 'Domingos 10:00 am'
                ],
                [
                    'titulo' => 'Manualidades Creativas',
                    'descripcion' => 'Proyectos artísticos que refuerzan las lecciones bíblicas.',
                    'icono' => 'bi-palette',
                    'edad' => '3-10 años',
                    'horario' => 'Después de la historia'
                ],
                [
                    'titulo' => 'Juegos en Equipo',
                    'descripcion' => 'Actividades que enseñan valores bíblicos mientras se divierten.',
                    'icono' => 'bi-people',
                    'edad' => '6-12 años',
                    'horario' => 'Último domingo de mes'
                ]
            ]
        ];

        return isset($actividades[$tipo]) ? $actividades[$tipo] : [];
    }

    /**
     * Obtener estadísticas de un departamento
     * @param string $tipo
     * @return array
     */
    public function obtenerEstadisticas($tipo)
    {
        // Estas estadísticas podrían venir de la base de datos en el futuro
        $estadisticas = [
            'juvenil' => [
                'miembros_activos' => 45,
                'eventos_anuales' => 24,
                'voluntarios' => 8
            ],
            'femenil' => [
                'miembros_activas' => 68,
                'eventos_anuales' => 18,
                'voluntarias' => 12
            ],
            'infantil' => [
                'ninos_activos' => 92,
                'eventos_anuales' => 36,
                'maestros' => 15
            ]
        ];

        return isset($estadisticas[$tipo]) ? $estadisticas[$tipo] : [];
    }

    /**
     * Validar si un tipo de departamento es válido
     * @param string $tipo
     * @return bool
     */
    public function esValido($tipo)
    {
        return in_array($tipo, ['juvenil', 'femenil', 'infantil']);
    }
}
?>