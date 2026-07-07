<?php

namespace App\Console\Commands;

use App\Models\Client;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MoveAssetsToPublic extends Command
{
    protected $signature = 'assets:move-to-public';
    protected $description = 'Move assets from storage to public folder and update database paths';

    public function handle()
    {
        $clients = Client::all();
        
        foreach ($clients as $client) {
            $this->info("Processing client: {$client->slug}");
            
            $assets = $client->assets;
            $updated = false;
            
            // Process each asset field
            foreach ($assets as $field => $path) {
                if (empty($path)) continue;
                
                // Handle gallery array
                if ($field === 'gallery' && is_array($path)) {
                    foreach ($path as $index => $galleryPath) {
                        $newPath = $this->moveFile($galleryPath, $client->template_name);
                        if ($newPath) {
                            $assets['gallery'][$index] = $newPath;
                            $updated = true;
                        }
                    }
                } 
                // Handle single file paths
                elseif (is_string($path)) {
                    $newPath = $this->moveFile($path, $client->template_name);
                    if ($newPath) {
                        $assets[$field] = $newPath;
                        $updated = true;
                    }
                }
            }
            
            // Update database if changes were made
            if ($updated) {
                $client->update(['assets' => $assets]);
                $this->line("✓ Updated assets for client: {$client->slug}");
            }
        }
        
        $this->info('Asset migration completed!');
        return 0;
    }
    
    private function moveFile($oldPath, $templateName)
    {
        // Skip if already in public/templates/
        if (strpos($oldPath, 'templates/') === 0) {
            return $oldPath;
        }
        
        // Old path might be in storage/app/public/
        $sourcePath = storage_path('app/public/' . str_replace('storage/', '', $oldPath));
        
        if (!File::exists($sourcePath)) {
            $this->error("File not found: {$sourcePath}");
            return null;
        }
        
        // Determine destination based on filename
        $filename = basename($sourcePath);
        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        
        // Determine subdirectory
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])) {
            $destDir = public_path("templates/{$templateName}/assets/images");
        } elseif (in_array($extension, ['mp3', 'wav', 'ogg'])) {
            $destDir = public_path("templates/{$templateName}/assets/music");
        } else {
            $destDir = public_path("templates/{$templateName}/assets");
        }
        
        // Create directory if not exists
        if (!File::exists($destDir)) {
            File::makeDirectory($destDir, 0755, true);
        }
        
        $destPath = $destDir . '/' . $filename;
        
        // Move file
        File::move($sourcePath, $destPath);
        
        // Return relative path
        return "templates/{$templateName}/assets/" . 
               basename(dirname($destDir)) . '/' . $filename;
    }
}