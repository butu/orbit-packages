<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Tests\Unit\Meta\Service;

use Butu\OrbitSeo\Meta\Dto\PageMeta;
use Butu\OrbitSeo\Meta\Service\OpenGraphDefaults;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Localization\Locale;

final class OpenGraphDefaultsTest extends TestCase
{
    #[Test]
    public function editorFieldsWinOverPageFields(): void
    {
        $properties = (new OpenGraphDefaults())->forPage(
            ['title' => 'Page', 'seo_title' => 'SEO', 'og_title' => '', 'description' => 'Desc', 'twitter_card' => ''],
            new PageMeta(),
            'summary_large_image',
        );

        self::assertSame(
            ['og:type' => 'website', 'og:title' => 'SEO', 'og:description' => 'Desc', 'twitter:card' => 'summary_large_image'],
            $properties,
        );
    }

    #[Test]
    public function projectMetaWinsOverPageRecord(): void
    {
        $properties = (new OpenGraphDefaults())->forPage(
            ['title' => 'Page', 'og_title' => 'OG', 'description' => 'Desc'],
            new PageMeta('Detail', 'Detail text', '', 'article'),
            'summary',
        );

        self::assertSame('article', $properties['og:type']);
        self::assertSame('Detail', $properties['og:title']);
        self::assertSame('Detail text', $properties['og:description']);
    }

    #[Test]
    public function detectsEditorImageAndFormatsLocale(): void
    {
        $defaults = new OpenGraphDefaults();

        self::assertTrue($defaults->hasEditorImage(['og_image' => 1]));
        self::assertFalse($defaults->hasEditorImage(['og_image' => 0]));
        self::assertSame('de_AT', $defaults->locale(new Locale('de-AT')));
        self::assertSame('en', $defaults->locale(new Locale('en')));
    }
}
