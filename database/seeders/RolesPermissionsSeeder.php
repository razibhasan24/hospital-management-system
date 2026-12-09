<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
        $modules = ['patients','appointments','doctors','departments','wards','billing','pharmacy','labs','inventory','staff','reports','settings','accounting'];
        $actions = ['view','create','edit','delete','approve','export'];
        foreach ($modules as $m) foreach ($actions as $a) Permission::firstOrCreate(['name' => "{$a} {$m}"]);
        $roles = ['Super Admin','Hospital Administrator','Hospital Manager','Receptionist','Doctor','Nurse','Accountant','Cashier','Pharmacist','Laboratory Technician','Radiology Technician','HR Manager','Store Manager','Ward Manager','Other Staff'];
        foreach ($roles as $r) Role::firstOrCreate(['name' => $r]);
        Role::findByName('Super Admin')->syncPermissions(Permission::all());
        Role::findByName('Hospital Administrator')->syncPermissions(Permission::all());
        Role::findByName('Receptionist')->syncPermissions(['view patients','create patients','edit patients','view appointments','create appointments','edit appointments','view doctors','view billing']);
        Role::findByName('Doctor')->syncPermissions(['view patients','view appointments','view doctors','view labs']);
        Role::findByName('Accountant')->syncPermissions(['view billing','create billing','edit billing','view accounting','create accounting','edit accounting','approve accounting','view reports','export reports']);
        Role::findByName('Pharmacist')->syncPermissions(['view pharmacy','create pharmacy','edit pharmacy','view inventory']);
        Role::findByName('Laboratory Technician')->syncPermissions(['view labs','create labs','edit labs']);
    }
}
