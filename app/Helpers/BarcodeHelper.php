<?php

namespace App\Helpers;

use Picqer\Barcode\BarcodeGenerator;

class BarcodeHelper
{
    /**
     * Generate barcode image dan return base64 string
     * @param string $barcode Barcode value (e.g., BUDUCK-5-A7F3X9K2)
     * @return string Base64 encoded image
     */
    public static function generateBase64($barcode)
    {
        try {
            $generatorClass = 'Picqer\Barcode\BarcodeGeneratorPNG';
            
            // Try dynamically creating instance with proper error handling
            if (class_exists($generatorClass)) {
                $generator = new $generatorClass();
                $barcode_image = $generator->getBarcode($barcode, BarcodeGenerator::TYPE_CODE_128);
                return base64_encode($barcode_image);
            } else {
                // Fallback: use URL-based barcode generator
                \Log::warning('BarcodeGeneratorPNG not found, using fallback');
                return self::generateBase64Fallback($barcode);
            }
        } catch (\Exception $e) {
            \Log::error('Barcode generation error: ' . $e->getMessage());
            return self::generateBase64Fallback($barcode);
        }
    }
    
    /**
     * Fallback method menggunakan online barcode generator
     */
    private static function generateBase64Fallback($barcode)
    {
        try {
            // Gunakan barcode.tec-it.com sebagai fallback
            $url = 'https://barcode.tec-it.com/barcode.ashx?data=' . urlencode($barcode) . '&code=Code128&dpi=96';
            $image = @file_get_contents($url);
            
            if ($image) {
                return base64_encode($image);
            }
            return null;
        } catch (\Exception $e) {
            \Log::error('Fallback barcode generation failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Generate barcode image file dan save ke storage
     * @param string $barcode Barcode value
     * @param string $filename Filename untuk save (tanpa extension)
     * @return string Path relatif ke file
     */
    public static function generateFile($barcode, $filename)
    {
        try {
            // Dynamic class name untuk kompatibilitas
            $generatorClass = 'Picqer\Barcode\BarcodeGeneratorPNG';
            if (!class_exists($generatorClass)) {
                $generatorClass = 'Picqer\Barcode\BarcodeGeneratorJPG';
            }
            
            $generator = new $generatorClass();
            $barcode_image = $generator->getBarcode($barcode, BarcodeGenerator::TYPE_CODE_128);
            
            $directory = storage_path('app/public/barcodes');
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $filename = $filename . '.png';
            $filepath = $directory . '/' . $filename;
            
            file_put_contents($filepath, $barcode_image);
            
            return 'storage/barcodes/' . $filename;
        } catch (\Exception $e) {
            \Log::error('Barcode file generation error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Generate barcode image HTML tag dengan base64 embedded
     * @param string $barcode Barcode value
     * @param string $alt Alternative text
     * @return string HTML img tag
     */
    public static function img($barcode, $alt = 'Barcode')
    {
        $base64 = self::generateBase64($barcode);
        if (!$base64) {
            return '<p style="color: red;">Barcode generation failed</p>';
        }
        return '<img src="data:image/png;base64,' . $base64 . '" alt="' . $alt . '" style="width: 280px; height: auto; justify-content: center; align-items: center;" />';
    }
}
