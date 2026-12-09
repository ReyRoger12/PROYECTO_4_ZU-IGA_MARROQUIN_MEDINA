<?php
use Illuminate\Support\Facades\Artisan;
Artisan::command('mercado:about', function () { $this->info('Mercado Seguro - Laravel 12'); })->purpose('Muestra información del proyecto');
