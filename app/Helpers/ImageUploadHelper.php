<?php
namespace App\Helpers;

use Intervention\Image\Facades\Image;

class ImageUploadHelper {
    const COMPRESSION_QUALITY = 100;

    public static function storeOriginal($image, $path = '', $name = null): array {
        try {
            if ($image == null) {
                throw new \Exception('Empty Image!');
            }

            $extension = strtolower($image->getClientOriginalExtension());
            $mimeType  = strtolower($image->getMimeType());

            if (! self::validateType($extension)) {
                throw new \Exception("Invalid Type!");
            }

            if ($name === null) {
                $name = time() . rand(1000, 9999) . '.' . $extension;
            }

            $full_path = storage_path() . '/app/public/' . $path;

            if (! file_exists($full_path)) {
                mkdir($full_path, 0777, true);
            }

            if ($extension === 'svg' || $mimeType === 'image/svg+xml') {
                return self::storeSVG($image, $path, $name, $extension);
            }

            if ($mimeType === 'image/gif') {
                return self::storeGIF($image, $path, $name, $extension);
            }

            $image->move($full_path, $name);

            return [
                'name' => $name,
                'path' => 'storage/' . $path . '/' . $name,
            ];
        } catch (\Exception $exception) {
            throw new \Exception($exception->getMessage());
        }
    }

    public static function store($image, $path = '', $name = null, $type = 'webp'): array {
        try {
            if ($image == null) {
                throw new \Exception('Empty Image!');
            }

            $extension = strtolower($image->getClientOriginalExtension());
            $mimeType  = strtolower($image->getMimeType());

            // Handle SVG and GIF differently - don't process with Intervention
            if ($extension === 'svg' || $mimeType === 'image/svg+xml') {
                return self::storeSVG($image, $path, $name);
            }

            if ($mimeType === 'image/gif') {
                return self::storeGIF($image, $path, $name);
            }

            if (! self::validateType($extension)) {
                throw new \Exception("Invalid Type!");
            }

            if ($name === null) {
                $name = time() . rand(1000, 9999) . '.' . $type;
            }

            $full_path = storage_path() . '/app/public/' . $path;
            $save_path = $full_path . '/' . $name;

            if (! file_exists($full_path)) {
                mkdir($full_path, 0777, true);
            }

            // Only process non-GIF, non-SVG images with Intervention
            $iImage = Image::make($image);
            $iImage->encode($type, self::COMPRESSION_QUALITY)->save($save_path);

            $return_path = 'storage/' . $path . '/' . $name;

        } catch (\Exception $exception) {
            throw new \Exception($exception->getMessage());
        }

        return [
            'name' => $name,
            'path' => $return_path,
        ];
    }

    public static function storeBase64Original($base64Image, $path = '', $name = null): array {
        try {
            if ($base64Image == null) {
                throw new \Exception('Empty Image!');
            }

            $imageData = explode(',', $base64Image);
            $imageType = explode(';', explode(':', $imageData[0])[1])[0];
            $extension = strtolower(explode('/', $imageType)[1]);

            if (! self::validateType($extension)) {
                throw new \Exception("Invalid Type!");
            }

            if ($name === null) {
                $name = time() . rand(1000, 9999) . '.' . $extension;
            }

            $full_path = storage_path() . '/app/public/' . $path;
            $save_path = $full_path . '/' . $name;

            if (! file_exists($full_path)) {
                mkdir($full_path, 0777, true);
            }

            file_put_contents($save_path, base64_decode($imageData[1]));

            return [
                'name' => $name,
                'path' => 'storage/' . $path . '/' . $name,
            ];
        } catch (\Exception $exception) {
            throw new \Exception($exception->getMessage());
        }
    }

    public static function storeBase64Image($base64Image, $path = '', $name = null, $type = 'webp'): array {
        try {
            if ($base64Image == null) {
                throw new \Exception('Empty Image!');
            }

            $imageData = explode(',', $base64Image);
            $imageType = explode(';', explode(':', $imageData[0])[1])[0];
            $extension = strtolower(explode('/', $imageType)[1]);
            $mimeType  = strtolower($imageType);

            // Handle SVG and GIF differently
            if ($extension === 'svg' || $mimeType === 'image/svg+xml') {
                return self::storeSVG(base64_decode($imageData[1]), $path, $name, $extension);
            }

            if ($mimeType === 'image/gif') {
                return self::storeGIF(base64_decode($imageData[1]), $path, $name, 'gif');
            }

            if (! self::validateType($extension)) {
                throw new \Exception("Invalid Type!");
            }

            if ($name === null) {
                $name = time() . rand(1000, 9999) . '.' . $type;
            }

            $full_path = storage_path() . '/app/public/' . $path;
            $save_path = $full_path . '/' . $name;

            if (! file_exists($full_path)) {
                mkdir($full_path, 0777, true);
            }

            // Only process non-GIF, non-SVG images with Intervention
            $iImage = Image::make(base64_decode($imageData[1]));
            $iImage->encode($type, self::COMPRESSION_QUALITY)->save($save_path);

            $return_path = 'storage/' . $path . '/' . $name;

        } catch (\Exception $exception) {
            throw new \Exception($exception->getMessage());
        }

        return [
            'name' => $name,
            'path' => $return_path,
        ];
    }

    private static function storeSVG($image, $path, $name, $extension = 'svg'): array {
        if ($name === null) {
            $name = time() . rand(1000, 9999) . '.' . $extension;
        }

        $full_path = storage_path() . '/app/public/' . $path;
        $save_path = $full_path . '/' . $name;

        if (! file_exists($full_path)) {
            mkdir($full_path, 0777, true);
        }

        if (is_string($image)) {
            file_put_contents($save_path, $image);
        } else {
            $image->move($full_path, $name);
        }

        return [
            'name' => $name,
            'path' => 'storage/' . $path . '/' . $name,
        ];
    }

    private static function storeGIF($image, $path, $name, $extension = 'gif'): array {
        if ($name === null) {
            $name = time() . rand(1000, 9999) . '.' . $extension;
        }

        $full_path = storage_path() . '/app/public/' . $path;
        $save_path = $full_path . '/' . $name;

        if (! file_exists($full_path)) {
            mkdir($full_path, 0777, true);
        }

        if (is_string($image)) {
            file_put_contents($save_path, $image);
        } else {
            $image->move($full_path, $name);
        }

        return [
            'name' => $name,
            'path' => 'storage/' . $path . '/' . $name,
        ];
    }

    private static function validateType(string $type) {
        $availableTypes = [
            "jpg",
            "jpeg",
            "png",
            "gif",
            "tif",
            "bmp",
            "ico",
            "psd",
            "webp",
            "svg",
        ];

        return in_array(strtolower($type), $availableTypes);
    }
}
