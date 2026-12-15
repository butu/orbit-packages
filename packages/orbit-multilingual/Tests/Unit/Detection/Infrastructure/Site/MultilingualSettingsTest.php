<?php

declare(strict_types=1);

namespace Butu\OrbitMultilingual\Tests\Unit\Detection\Infrastructure\Site;

use Butu\OrbitMultilingual\Detection\Infrastructure\Site\MultilingualSettings;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteSettings;

final class MultilingualSettingsTest extends TestCase
{
    /**
     * @return iterable<string, array{string, string}>
     */
    public static function cookieNames(): iterable
    {
        yield 'valid name' => ['project_lang-1', 'project_lang-1'];
        yield 'empty' => ['', MultilingualSettings::DEFAULT_COOKIE_NAME];
        yield 'separator' => ['lang;path', MultilingualSettings::DEFAULT_COOKIE_NAME];
        yield 'space' => ['my lang', MultilingualSettings::DEFAULT_COOKIE_NAME];
    }

    #[Test]
    #[DataProvider('cookieNames')]
    public function invalidCookieNamesFallBackToTheDefault(string $configured, string $expected): void
    {
        $site = new Site('main', 1, ['base' => 'https://example.org/'], SiteSettings::createFromSettingsTree([
            'orbitMultilingual' => ['cookieName' => $configured],
        ]));

        self::assertSame($expected, MultilingualSettings::fromSite($site)->cookieName);
    }
}
