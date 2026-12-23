<?php

use App\Services\Setting\SliderService;
use Illuminate\Support\Facades\Storage;

test('cropped slider images are resized and stored as AVIF', function () {
    Storage::fake('public');
    $image = imagecreatetruecolor(2200, 1200);
    ob_start();
    imagepng($image);
    $png = ob_get_clean();
    imagedestroy($image);

    $method = new ReflectionMethod(SliderService::class, 'storeCroppedImage');
    $path = $method->invoke(new SliderService(), 'data:image/png;base64,' . base64_encode($png));
    $storedPath = substr($path, strlen('storage/'));

    expect($path)->toEndWith('.avif');
    Storage::disk('public')->assertExists($storedPath);
    $bytes = Storage::disk('public')->get($storedPath);
    expect(getimagesizefromstring($bytes)['mime'])->toBe('image/avif');
    expect(getimagesizefromstring($bytes)[0])->toBe(1920);
});

test('invalid cropped slider images are rejected', function () {
    Storage::fake('public');
    $method = new ReflectionMethod(SliderService::class, 'storeCroppedImage');
    $method->invoke(new SliderService(), 'data:image/png;base64,' . base64_encode('invalid'));
})->throws(RuntimeException::class, 'The cropped slider image is invalid.');
