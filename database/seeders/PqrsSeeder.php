<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pqrs;

class PqrsSeeder extends Seeder
{
    public function run(): void
    {
        Pqrs::create([
            'nombres'      => 'Valentina',
            'apellidos'    => 'Ruiz Ospina',
            'correo'       => 'valentina.ruiz@correo.com',
            'rol'          => 'Cliente',
            'tipo_pqrs'    => 'Felicitacion',
            'comentario'   => 'El latte de caramelo es absolutamente delicioso. El personal es muy amable y el ambiente es perfecto para trabajar.',
            'estado'       => 'resuelto',
            'ip_remitente' => '192.168.1.10',
        ]);

        Pqrs::create([
            'nombres'      => 'Andrés Felipe',
            'apellidos'    => 'Muñoz Torres',
            'correo'       => 'andres.munoz@gmail.com',
            'rol'          => 'Socio',
            'tipo_pqrs'    => 'Recomendacion',
            'comentario'   => 'Sería genial que ampliaran el horario los domingos hasta las 7pm. Muchos clientes llegamos tarde después de misa.',
            'estado'       => 'en_revision',
            'ip_remitente' => '192.168.1.22',
        ]);

        Pqrs::create([
            'nombres'      => 'Camila',
            'apellidos'    => 'González Pérez',
            'correo'       => 'camila.gp@outlook.com',
            'rol'          => 'Cliente',
            'tipo_pqrs'    => 'Queja',
            'comentario'   => 'La última vez que visité el establecimiento el espresso llegó frío. Espero que mejoren el proceso de preparación.',
            'estado'       => 'pendiente',
            'ip_remitente' => '10.0.0.5',
        ]);

        Pqrs::create([
            'nombres'      => 'Ricardo',
            'apellidos'    => 'Castillo Narváez',
            'correo'       => 'r.castillo@empresa.co',
            'rol'          => 'Empleado',
            'tipo_pqrs'    => 'Recomendacion',
            'comentario'   => 'Propongo implementar un sistema de turnos digital para las horas pico. Reduciría la espera de los clientes significativamente.',
            'estado'       => 'en_revision',
            'ip_remitente' => '172.16.0.3',
        ]);
    }
}