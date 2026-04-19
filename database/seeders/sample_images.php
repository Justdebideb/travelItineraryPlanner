<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class SampleImageSeeder
{
    public static function createSampleImages()
    {
        // Create sample images using simple base64 encoded images
        $images = [
            'europe-adventure.jpg' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==', // Simple 1x1 pixel
            'asian-culture.jpg' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==', // Simple 1x1 pixel
            'bali-weekend.jpg' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==', // Simple 1x1 pixel
        ];

        foreach ($images as $filename => $base64) {
            $path = storage_path('app/public/itinerary-covers/' . $filename);
            $directory = dirname($path);
            
            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }
            
            file_put_contents($path, base64_decode($base64));
        }
    }
}
