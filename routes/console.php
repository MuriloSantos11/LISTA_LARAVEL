
<?php

use Illuminate\Support\Facades\Artisan;

// Comando personalizado de status da plataforma
Artisan::command('senai:status', function () {
    $this->info('Plataforma: ' . config('app.name'));

    $this->line('Ambiente: ' . config('app.env'));

    $this->line('Ativos operacionais: 37');

})->purpose('Exibe o status da plataforma SENAI.');
