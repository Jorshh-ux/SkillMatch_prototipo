<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\Carrera;
use App\Models\EstatusAlumno;
use App\Models\PerfilEstudiante;
use App\Models\Empresa;
use App\Models\Modalidad;
use App\Models\Estatus;
use App\Models\Vacante;
use App\Models\Habilidad;

class UsuariosPruebaSeeder extends Seeder
{
    public function run()
    {
        $rolAdmin = Role::where('nombre', 'admin')->first();
        $rolAlumno = Role::where('nombre', 'alumno')->first();
        $rolEgresado = Role::where('nombre', 'egresado')->first();
        $rolEmpresa = Role::where('nombre', 'empresa')->first();

        // 1. Admin
        User::firstOrCreate(
            ['email' => 'admin@escuela.edu.mx'],
            ['role_id' => $rolAdmin->id, 'password' => Hash::make('12345678'), 'activo' => true]
        );

        // 2. Alumno Activo
        $userAlumno = User::firstOrCreate(
            ['email' => 'alumno@escuela.edu.mx'],
            ['role_id' => $rolAlumno->id, 'password' => Hash::make('12345678'), 'activo' => true]
        );
        $perfilAlumno = PerfilEstudiante::firstOrCreate(
            ['user_id' => $userAlumno->id],
            [
                'carrera_id' => Carrera::where('clave', 'ISC')->first()->id,
                'estatus_alumno_id' => EstatusAlumno::where('nombre', 'Estudiante Activo')->first()->id,
                'nombre' => 'Carlos',
                'apellidos' => 'Ramírez López',
                'matricula' => '2023001',
                'semestre' => 8,
                'telefono' => '7711234567',
                'titulo_perfil' => 'Desarrollador Web en Formación',
                'disponibilidad_horario' => 'Matutino (8:00 - 13:00)'
            ]
        );
        $perfilAlumno->habilidades()->sync(Habilidad::whereIn('nombre', ['PHP / Laravel', 'React / JavaScript'])->pluck('id'));

        // 3. Egresado
        $userEgresado = User::firstOrCreate(
            ['email' => 'egresado@escuela.edu.mx'],
            ['role_id' => $rolEgresado->id, 'password' => Hash::make('12345678'), 'activo' => true]
        );
        $perfilEgresado = PerfilEstudiante::firstOrCreate(
            ['user_id' => $userEgresado->id],
            [
                'carrera_id' => Carrera::where('clave', 'ISC')->first()->id,
                'estatus_alumno_id' => EstatusAlumno::where('nombre', 'Pasante / Egresado')->first()->id,
                'nombre' => 'Ana',
                'apellidos' => 'Gómez Torres',
                'matricula' => '2019045',
                'semestre' => null,
                'telefono' => '7719876543',
                'titulo_perfil' => 'Ingeniera en Sistemas Fullstack Jr.',
                'resumen_profesional' => 'Recién egresada con experiencia en desarrollo de APIs REST y aplicaciones en React.',
                'disponibilidad_horario' => 'Tiempo completo'
            ]
        );
        $perfilEgresado->habilidades()->sync(Habilidad::whereIn('nombre', ['PHP / Laravel', 'React / JavaScript', 'Bases de Datos SQL'])->pluck('id'));

        // 4. Empresa + Vacante de prueba
        $userEmpresa = User::firstOrCreate(
            ['email' => 'reclutamiento@techcorp.com'],
            ['role_id' => $rolEmpresa->id, 'password' => Hash::make('12345678'), 'activo' => true]
        );
        $empresa = Empresa::firstOrCreate(
            ['user_id' => $userEmpresa->id],
            [
                'razon_social' => 'Tecnologías del Centro S.A. de C.V.',
                'nombre_comercial' => 'TechCorp México',
                'rfc' => 'TCE200101ABC',
                'sector_industrial' => 'Desarrollo de Software',
                'telefono_contacto' => '7715554433',
                'modalidad_trabajo' => 'Híbrido',
                'horario_general' => 'Lunes a Viernes 9:00 - 14:00',
                'lo_que_buscamos' => 'Estudiantes apasionados por el desarrollo web para integrarse a nuestro equipo ágil.',
                'verificada' => true
            ]
        );

        $vacante = Vacante::firstOrCreate(
            ['empresa_id' => $empresa->id, 'titulo' => 'Practicante de Desarrollo Web Fullstack'],
            [
                'modalidad_id' => Modalidad::where('nombre', 'Prácticas Profesionales')->first()->id,
                'estatus_id' => Estatus::where('nombre', 'Activa')->where('contexto', 'vacante')->first()->id,
                'descripcion' => 'Apoyo en el desarrollo de módulos internos utilizando Laravel y React.',
                'apoyo_economico' => 4500.00,
                'cupos_disponibles' => 2
            ]
        );
        $vacante->habilidades()->sync(Habilidad::whereIn('nombre', ['PHP / Laravel', 'React / JavaScript', 'Bases de Datos SQL'])->pluck('id'));
    }
}