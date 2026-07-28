<?php

namespace Database\Seeders;

use App\Models\Province;
use App\Models\Trucks;
use App\Models\Trukers;
use App\Models\User;
use App\Models\Pakages;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $provinces = [
            Province::create(['nombre' => 'Bogotá', 'departamento' => 'Cundinamarca']),
            Province::create(['nombre' => 'Medellín', 'departamento' => 'Antioquia']),
            Province::create(['nombre' => 'Cali', 'departamento' => 'Valle del Cauca']),
            Province::create(['nombre' => 'Barranquilla', 'departamento' => 'Atlántico']),
            Province::create(['nombre' => 'Cartagena', 'departamento' => 'Bolívar']),
        ];

        $trucks = [
            Trucks::create(['placa' => 'ABC-123', 'cilindraje' => '2500', 'modelo' => '2020']),
            Trucks::create(['placa' => 'DEF-456', 'cilindraje' => '3000', 'modelo' => '2021']),
            Trucks::create(['placa' => 'GHI-789', 'cilindraje' => '1800', 'modelo' => '2019']),
        ];

        $trukers = [
            Trukers::create(['nombre' => 'Carlos Pérez', 'celular' => '3101234567', 'poblacion' => 'Bogotá', 'salario' => 1500000, 'truck_id' => $trucks[0]->id]),
            Trukers::create(['nombre' => 'Juan López', 'celular' => '3117654321', 'poblacion' => 'Medellín', 'salario' => 1800000, 'truck_id' => $trucks[1]->id]),
            Trukers::create(['nombre' => 'Pedro Gómez', 'celular' => '3129876543', 'poblacion' => 'Cali', 'salario' => 1600000, 'truck_id' => $trucks[2]->id]),
        ];

        $users = [
            User::create(['name' => 'Ana Martínez', 'email' => 'ana@test.com', 'password' => bcrypt('password')]),
            User::create(['name' => 'Laura Rodríguez', 'email' => 'laura@test.com', 'password' => bcrypt('password')]),
            User::create(['name' => 'Carlos Sánchez', 'email' => 'carlos@test.com', 'password' => bcrypt('password')]),
        ];

        Pakages::create(['descripcion' => 'Electrónicos', 'direccion' => 'Calle 10 #5-20', 'client_id' => $users[0]->id, 'truker_id' => $trukers[0]->id, 'province_id' => $provinces[0]->id]);
        Pakages::create(['descripcion' => 'Ropa', 'direccion' => 'Carrera 45 #22-10', 'client_id' => $users[0]->id, 'truker_id' => $trukers[1]->id, 'province_id' => $provinces[1]->id]);
        Pakages::create(['descripcion' => 'Documentos', 'direccion' => 'Av 6 #33-50', 'client_id' => $users[1]->id, 'truker_id' => $trukers[0]->id, 'province_id' => $provinces[2]->id]);
        Pakages::create(['descripcion' => 'Alimentos', 'direccion' => 'Calle 72 #12-34', 'client_id' => $users[1]->id, 'truker_id' => $trukers[2]->id, 'province_id' => $provinces[0]->id]);
        Pakages::create(['descripcion' => 'Medicamentos', 'direccion' => 'Carrera 8 #15-60', 'client_id' => $users[2]->id, 'truker_id' => $trukers[1]->id, 'province_id' => $provinces[3]->id]);
        Pakages::create(['descripcion' => 'Muebles', 'direccion' => 'Calle 40 #7-80', 'client_id' => $users[2]->id, 'truker_id' => $trukers[2]->id, 'province_id' => $provinces[4]->id]);
    }
}
