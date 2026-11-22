<?php

use Illuminate\Foundation\Inspiring;
use App\Models\Post;
use App\Support\WebpImage;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Convierte a WebP las portadas del blog ya subidas (PNG/JPG pesados).
// Uso en producción: php artisan posts:webp  (agregar --dry para solo listar)
Artisan::command('posts:webp {--dry : Solo muestra qué se convertiría}', function () {
    $disk = env('FILESYSTEM_IMAGE_DISK', env('FILESYSTEM_PUBLIC_DISK', 'public'));
    $storage = Storage::disk($disk);

    Post::whereNotNull('image')->where('image', 'not like', '%.webp')->each(function (Post $post) use ($storage) {
        if (! $storage->exists($post->image)) {
            $this->warn("#{$post->id} {$post->image}: no existe en disco, se omite");
            return;
        }

        $before = $storage->size($post->image);
        if ($this->option('dry')) {
            $this->line("#{$post->id} {$post->image} (" . round($before / 1024) . ' KB)');
            return;
        }

        $webp = WebpImage::encode($storage->get($post->image));
        if ($webp === null) {
            $this->warn("#{$post->id} {$post->image}: no se pudo convertir");
            return;
        }

        $newPath = preg_replace('/\.\w+$/', '', $post->image) . '.webp';
        $storage->put($newPath, $webp);
        $old = $post->image;
        $post->updateQuietly(['image' => $newPath]);
        $storage->delete($old);

        $this->info("#{$post->id} {$old} → {$newPath} (" . round($before / 1024) . ' KB → ' . round(strlen($webp) / 1024) . ' KB)');
    });
})->purpose('Convierte a WebP las portadas del blog');
