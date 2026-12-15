<?php

declare(strict_types=1);

namespace Butu\OrbitMultilingual\Tests\Unit\Detection\Domain;

use Butu\OrbitMultilingual\Detection\Domain\LanguagePreference;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class LanguagePreferenceTest extends TestCase
{
    #[Test]
    public function rememberedLanguageReplacesBrowserLanguages(): void
    {
        self::assertSame(['de'], LanguagePreference::resolve('de', ['en-US', 'en']));
    }

    #[Test]
    public function regionVariantsAlsoCountForTheirBaseLanguage(): void
    {
        self::assertSame(['en-US', 'en', 'de-AT', 'de'], LanguagePreference::resolve('', ['en-US', 'de-AT', 'de']));
    }

    #[Test]
    public function duplicatesAreIgnoredCaseInsensitively(): void
    {
        self::assertSame(['EN', 'en-GB'], LanguagePreference::resolve('', ['EN', 'en-GB', 'en']));
    }

    #[Test]
    #[DataProvider('invalidRememberedLanguages')]
    public function invalidRememberedLanguageFallsBackToBrowserLanguages(string $remembered): void
    {
        self::assertSame(['fr'], LanguagePreference::resolve($remembered, ['fr']));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidRememberedLanguages(): iterable
    {
        yield 'empty' => [''];
        yield 'upper case' => ['DE'];
        yield 'with region' => ['de-AT'];
        yield 'injection attempt' => ['de;x'];
        yield 'too long' => ['deutsch'];
    }
}
