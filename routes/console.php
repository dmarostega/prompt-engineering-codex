<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('app:summary', function (): void {
    $this->info('Validade Alerta MVP');
});
