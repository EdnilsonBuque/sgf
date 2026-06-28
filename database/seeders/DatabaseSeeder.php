<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Admin
        User::firstOrCreate(['username' => 'admin'], [
            'name'     => 'Administrador',
            'email'    => 'admin@sgf.local',
            'password' => 'admin123',
            'role'     => 'admin',
            'is_active'=> true,
        ]);

        // 2) Departamentos
        $deps = [
            ['code'=>'TI',   'name'=>'Informatica',  'description'=>'Tecnologia da Informacao'],
            ['code'=>'RH',   'name'=>'RH',           'description'=>'Recursos Humanos'],
            ['code'=>'FIN',  'name'=>'Financeiro',   'description'=>'Financas e contabilidade'],
            ['code'=>'MKT',  'name'=>'Marketing',    'description'=>'Marketing e comunicacao'],
            ['code'=>'ADM',  'name'=>'Administracao','description'=>'Administracao geral'],
        ];
        foreach ($deps as $d) Department::firstOrCreate(['code'=>$d['code']], $d);

        // 3) Cargos
        $positions = [
            ['code'=>'PROG',  'name'=>'Programador',         'base_salary'=>250000],
            ['code'=>'TEC',   'name'=>'Tecnico Informatico', 'base_salary'=>180000],
            ['code'=>'RH',    'name'=>'Analista RH',         'base_salary'=>200000],
            ['code'=>'CONT',  'name'=>'Contabilista',        'base_salary'=>220000],
            ['code'=>'DIR',   'name'=>'Diretor',             'base_salary'=>500000],
        ];
        foreach ($positions as $p) Position::firstOrCreate(['code'=>$p['code']], $p);

        // 4) Funcionarios de exemplo
        $this->call(EmployeeSeeder::class);
    }
}
