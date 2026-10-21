<?php

declare(strict_types=1);

namespace RingierIMU\ImageService\Tests;

use RingierIMU\ImageService\Facades\ImageResize;

final class ImageResizeTest extends TestCase
{
    public function testResizeUrl(): void
    {
        $url = ImageResize::buildUrl(
            'hz',
            'pi',
            'listing-thumb-360w',
            'horizon-files-prod/pi/picture/qk4mz7j/e6be465dd23e0ef571fcdbd3f46bfe1c8486cd52.jpg',
        );

        $this->assertEquals(
            'https://image-service.ringier.tech/hz/pi/listing-thumb-360w/WtOn6QZtQBeHwqijej_Cyg/-/_1w6IUmDdh-bQw2yS3yjwLAA/e6be465dd23e0ef571fcdbd3f46bfe1c8486cd52.jpg',
            $url,
        );
    }

    public function testTemplateUrl(): void
    {
        $url = ImageResize::buildTemplateUrl(
            'hz',
            'pi',
            'og-template-1200w-630h',
            'pretty-seo-filename.jpg',
            [
                'template' => 'job-04-2022',
                'replacements' => [
                    'title1' => 'Title line 1',
                    'title2' => 'Title line 2',
                    'subtitle' => 'Subtitle line',
                ],
                'images' => [
                    'logo' => [
                        'file' => 's3://horizon-files-prod/pi/picture/qk4mz7j/e6be465dd23e0ef571fcdbd3f46bfe1c8486cd52.jpg',
                    ],
                    'background' => [
                        'file' => 's3://horizon-files-prod/pi/picture/qk4mz7j/e6be465dd23e0ef571fcdbd3f46bfe1c8486cd52.jpg',
                    ],
                ],
            ],
        );

        $this->assertEquals(
            'https://image-service.ringier.tech/t/hz/pi/og-template-1200w-630h/CCxhLrxrtzdQk1Cc5gx3Dg/-/_1I8fN4FSqkANM-gqGyO5HEjdC9QusGgNLovoCWxbE4n5ggQErPAqzTXKrzLP0U82SUk3MTFNSjIxTDVLTTM0N05JTklKM00zMktJSDZMtTCzMklNMjYBFSzr-TE0L-2prAQ/pretty-seo-filename.jpg',
            $url,
        );
    }
}
