<?php

// Recibe fichas de documentos locales ya verificados por el importador.
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
$source = json_decode(stream_get_contents(STDIN), true, flags: JSON_THROW_ON_ERROR);
$path = $source['file'];
if (! preg_match('~^fuentes/uncp/[0-9a-f-]{36}\.pdf$~D', $path) || ! Storage::disk('local')->exists($path)) {
    throw new RuntimeException('Archivo privado no encontrado.');
}
DB::transaction(function () use ($source) {
    if (! DB::table('sources')->where('url', $source['url'])->exists()) {
        DB::table('sources')->insert($source + ['active' => true, 'created_at' => now(), 'updated_at' => now()]);
    }
});
