<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

Artisan::command('escucha:admin {email}', function () {
    $email = $this->argument('email');
    $name = $this->ask('Nombre');
    $password = $this->secret('Contraseña (mínimo 12 caracteres)');
    Validator::make(compact('email', 'name', 'password'), ['email' => 'required|email|unique:users', 'name' => 'required|max:255', 'password' => 'required|min:12'])->validate();
    DB::transaction(function () use ($email, $name, $password) {
        $user = User::create(compact('email', 'name', 'password'));
        DB::table('staff_roles')->insert(['user_id' => $user->id, 'role' => 'admin']);
    });
    $this->info('Administrador creado.');
})->purpose('Crear un administrador local de Escucha Vecinal');

Artisan::command('escucha:demo', function () {
    if (! app()->environment('local')) {
        $this->error('La cuenta de demostración solo está disponible en local.');
        return 1;
    }
    $email = 'demo@observatorio.test';
    if (User::where('email', $email)->exists()) {
        $this->info('La cuenta ya existe.');
        return 0;
    }
    $password = Illuminate\Support\Str::random(20);
    DB::transaction(function () use ($email, $password) {
        $user = User::create(['email' => $email, 'name' => 'Equipo de demostración', 'password' => $password]);
        DB::table('staff_roles')->insert(['user_id' => $user->id, 'role' => 'admin']);
    });
    $this->line($password);
    return 0;
})->purpose('Crear la primera cuenta de demostración local');