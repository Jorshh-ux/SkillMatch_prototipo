<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Modalidad;
use App\Models\Estatus;
use App\Models\EstatusAlumno;
use App\Models\Habilidad;
use App\Models\CodigoPostal;
use App\Models\Direccion;
use App\Models\Institucion;
use App\Models\Carrera;

class CatalogosSeeder extends Seeder
{
    public function run()
    {
        // 1. Roles de acceso
        $roles = [
            ['nombre' => 'admin', 'descripcion' => 'Administrador escolar / Vinculación'],
            ['nombre' => 'alumno', 'descripcion' => 'Estudiante activo'],
            ['nombre' => 'egresado', 'descripcion' => 'Alumno egresado en busca de empleo'],
            ['nombre' => 'empresa', 'descripcion' => 'Empresa o institución receptora'],
        ];
        foreach ($roles as $rol) {
            Role::firstOrCreate(['nombre' => $rol['nombre']], $rol);
        }

        // 2. Modalidades (Sirve también para la vista pública informativa)
        $modalidades = [
            [
                'nombre' => 'Servicio Social',
                'descripcion' => 'Actividad temporal y obligatoria que permite al estudiante retribuir a la sociedad aplicando sus conocimientos.',
                'horas_requeridas' => 480
            ],
            [
                'nombre' => 'Prácticas Profesionales',
                'descripcion' => 'Estancia formativa en el sector productivo para adquirir experiencia real antes de egresar.',
                'horas_requeridas' => 240
            ],
            [
                'nombre' => 'Modalidad Dual',
                'descripcion' => 'Formación alternada entre el aula y la empresa, integrando teoría y práctica profesional continua.',
                'horas_requeridas' => null
            ],
            [
                'nombre' => 'Bolsa de Trabajo (Egresados)',
                'descripcion' => 'Vinculación laboral directa para recién egresados con empresas que buscan talento.',
                'horas_requeridas' => null
            ],
        ];
        foreach ($modalidades as $mod) {
            Modalidad::firstOrCreate(['nombre' => $mod['nombre']], $mod);
        }

        // 3. Estatus generales (Vacantes, Postulaciones con flujo Match, Documentos)
        $estatusList = [
            // Contexto: vacante
            ['nombre' => 'Activa', 'contexto' => 'vacante', 'color_badge' => 'success'],
            ['nombre' => 'Cerrada', 'contexto' => 'vacante', 'color_badge' => 'secondary'],
            
            // Contexto: postulacion
            ['nombre' => 'Postulado', 'contexto' => 'postulacion', 'color_badge' => 'warning'],
            ['nombre' => 'Match - Gestión Escolar', 'contexto' => 'postulacion', 'color_badge' => 'info'], // Prácticas / Dual (notifica al Admin)
            ['nombre' => 'Match - Chat Activo', 'contexto' => 'postulacion', 'color_badge' => 'success'], // Egresados (abre chat directo)
            ['nombre' => 'Rechazado', 'contexto' => 'postulacion', 'color_badge' => 'danger'],
            ['nombre' => 'Concluido', 'contexto' => 'postulacion', 'color_badge' => 'primary'],
            ['nombre' => 'En Curso', 'contexto' => 'postulacion', 'color_badge' => 'info'],
            ['nombre' => 'Finalizado', 'contexto' => 'postulacion', 'color_badge' => 'primary'],

            // Contexto: documento
            ['nombre' => 'Pendiente', 'contexto' => 'documento', 'color_badge' => 'warning'],
            ['nombre' => 'Aprobado', 'contexto' => 'documento', 'color_badge' => 'success'],
            ['nombre' => 'Con Observaciones', 'contexto' => 'documento', 'color_badge' => 'danger'],
            ['nombre' => 'Rechazado', 'contexto' => 'documento', 'color_badge' => 'danger'],
        ];
        foreach ($estatusList as $est) {
            Estatus::firstOrCreate(['nombre' => $est['nombre'], 'contexto' => $est['contexto']], $est);
        }

        // 4. Estatus Académico del Alumno
        $estatusAlumnos = [
            [
                'nombre' => 'Estudiante Activo',
                'descripcion' => 'Alumno cursando materias actualmente',
                'puede_hacer_servicio' => true,
                'puede_buscar_empleo' => false
            ],
            [
                'nombre' => 'Pasante / Egresado',
                'descripcion' => 'Concluyó créditos académicos y busca inserción laboral',
                'puede_hacer_servicio' => false,
                'puede_buscar_empleo' => true
            ],
            [
                'nombre' => 'Titulado',
                'descripcion' => 'Egresado con título profesional',
                'puede_hacer_servicio' => false,
                'puede_buscar_empleo' => true
            ],
            [
                'nombre' => 'Baja Temporal',
                'descripcion' => 'Sin actividad académica vigente',
                'puede_hacer_servicio' => false,
                'puede_buscar_empleo' => false
            ],
        ];
        foreach ($estatusAlumnos as $ea) {
            EstatusAlumno::firstOrCreate(['nombre' => $ea['nombre']], $ea);
        }

        // 5. Habilidades (Para filtros e índice de compatibilidad)
        $habilidades = [
            ['nombre' => 'PHP / Laravel', 'area' => 'Tecnología'],
            ['nombre' => 'React / JavaScript', 'area' => 'Tecnología'],
            ['nombre' => 'Bases de Datos SQL', 'area' => 'Tecnología'],
            ['nombre' => 'Python / Análisis de Datos', 'area' => 'Tecnología'],
            ['nombre' => 'Soporte Técnico y Redes', 'area' => 'Tecnología'],
            ['nombre' => 'Contabilidad y Finanzas', 'area' => 'Administrativa'],
            ['nombre' => 'Gestión de Proyectos', 'area' => 'Administrativa'],
            ['nombre' => 'Atención al Cliente', 'area' => 'Administrativa'],
            ['nombre' => 'AutoCAD / Diseño Industrial', 'area' => 'Ingeniería'],
            ['nombre' => 'Control de Calidad', 'area' => 'Ingeniería'],
            ['nombre' => 'Inglés Intermedio/Avanzado', 'area' => 'Idiomas'],
        ];
        foreach ($habilidades as $hab) {
            Habilidad::firstOrCreate(['nombre' => $hab['nombre']], $hab);
        }

        // 6. Ubicación, Institución y Carreras base
        $cp = CodigoPostal::firstOrCreate(
            ['cp' => '42000', 'colonia' => 'Centro'],
            ['municipio' => 'Pachuca de Soto', 'estado' => 'Hidalgo']
        );

        $direccionInst = Direccion::firstOrCreate([
            'codigo_postal_id' => $cp->id,
            'calle' => 'Av. Universidad',
            'numero_exterior' => '100'
        ]);

        $institucion = Institucion::firstOrCreate(
            ['clave_cct' => '13ETC0001X'],
            [
                'direccion_id' => $direccionInst->id,
                'nombre' => 'Instituto Tecnológico Superior',
                'telefono' => '7710000000',
                'correo_institucional' => 'vinculacion@escuela.edu.mx'
            ]
        );

        $carreras = [
            ['institucion_id' => $institucion->id, 'nombre' => 'Ingeniería en Sistemas Computacionales', 'clave' => 'ISC'],
            ['institucion_id' => $institucion->id, 'nombre' => 'Ingeniería Industrial', 'clave' => 'IIND'],
            ['institucion_id' => $institucion->id, 'nombre' => 'Licenciatura en Administración', 'clave' => 'LADM'],
            ['institucion_id' => $institucion->id, 'nombre' => 'Ingeniería Mecatrónica', 'clave' => 'IMCT'],
        ];
        foreach ($carreras as $carrera) {
            Carrera::firstOrCreate(['clave' => $carrera['clave']], $carrera);
        }
    }
}
