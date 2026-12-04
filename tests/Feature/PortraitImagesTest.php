<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Services\ImageService;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\Test;

class PortraitImagesTest extends SeededTestCase
{
    /**
     * A phone photo as cameras store it: landscape pixels plus an EXIF "rotate 90° clockwise" flag.
     */
    private function storeSidewaysPhonePhoto(string $path): void
    {
        $image = imagecreatetruecolor(400, 300);
        ob_start();
        imagejpeg($image);
        $jpeg = ob_get_clean();
        imagedestroy($image);

        $tiff = "MM\x00\x2A\x00\x00\x00\x08"
            ."\x00\x01"
            ."\x01\x12\x00\x03\x00\x00\x00\x01\x00\x06\x00\x00"
            ."\x00\x00\x00\x00";
        $exif = "Exif\x00\x00".$tiff;
        $app1 = "\xFF\xE1".pack('n', strlen($exif) + 2).$exif;

        Storage::disk('public')->put($path, substr($jpeg, 0, 2).$app1.substr($jpeg, 2));
    }

    #[Test]
    public function a_vertical_phone_photo_stays_vertical_in_the_generated_variants(): void
    {
        config(['decorron.image_variants' => true]);
        $this->storeSidewaysPhonePhoto('projects/vertical.jpg');

        $images = app(ImageService::class);
        $images->generate('projects/vertical.jpg');

        $this->assertSame(['width' => 300, 'height' => 400], $images->dimensions('projects/vertical.jpg'));
        $this->assertTrue($images->isPortrait('projects/vertical.jpg'));

        $variant = getimagesize(Storage::disk('public')->path('_v/projects/vertical-300.webp'));
        $this->assertSame([300, 400], [$variant[0], $variant[1]]);
    }

    #[Test]
    public function vertical_photos_are_shown_whole_over_a_blurred_copy(): void
    {
        $this->storeSidewaysPhonePhoto('projects/vertical.jpg');
        $project = Project::query()->firstOrFail();
        $project->update(['gallery' => [['path' => 'projects/vertical.jpg', 'alt' => 'Вертикална снимка']]]);

        $html = $this->get($project->url())->assertOk()->getContent();

        $this->assertStringContainsString('class="picture-backdrop"', $html);
        $this->assertStringContainsString('class="picture--portrait"', $html);
        $this->assertStringContainsString('width="300"', $html);
        $this->assertStringContainsString('height="400"', $html);
    }
}
