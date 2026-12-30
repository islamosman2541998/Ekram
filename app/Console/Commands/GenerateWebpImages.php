<?php

namespace App\Console\Commands;

use App\Support\WebpImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class GenerateWebpImages extends Command
{
    protected $signature = 'images:webp {folders?* : Folders inside attachments}';

    protected $description = 'Create WebP copies of uploaded images (originals are kept)';

    public function handle()
    {
        $disk = Storage::disk('public');
        $folders = $this->argument('folders') ?: ['slider', 'charity_category', 'news'];
        $created = $skipped = $before = $after = 0;

        foreach ($folders as $folder) {
            foreach ($disk->allFiles('attachments/' . $folder) as $file) {
                $webp = WebpImage::pathFor($file);
                if ($disk->exists($webp) || !WebpImage::generate($file)) {
                    $skipped++;
                    continue;
                }
                $created++;
                $before += $disk->size($file);
                $after += $disk->size($webp);
            }
        }

        $this->info(sprintf('Created %d, skipped %d. %.1f MB -> %.1f MB', $created, $skipped, $before / 1048576, $after / 1048576));

        return self::SUCCESS;
    }
}
