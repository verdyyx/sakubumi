<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManagerStatic as Image;

class ImageService
{
    public function simpanGambar(UploadedFile $file, string $folder): string
    {
        $maxDim = (int) config('sakubumi.max_image_dimension', 1200);
        $ekstensi = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        if (! in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $ekstensi = 'jpg';
        }

        $namaFile = trim($folder, '/') . '/' . Str::uuid() . '.' . $ekstensi;

        $gambar = Image::make($file->getRealPath())->orientate();
        $gambar->resize($maxDim, $maxDim, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        $formatEncode = $ekstensi === 'jpeg' ? 'jpg' : $ekstensi;
        $konten = (string) $gambar->encode($formatEncode, 85);

        Storage::disk('public')->put($namaFile, $konten);

        return $namaFile;
    }

    public function hapusGambar(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
