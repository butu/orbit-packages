<?php

declare(strict_types=1);

namespace Butu\OrbitMultilingual\Detection\Domain;

/**
 * Which languages a visitor prefers, in order: an explicit choice from the language switch wins over the browser.
 */
final class LanguagePreference
{
    // Same format as the language codes the switch writes (ISO 639 code of the site language).
    private const string REMEMBERED_PATTERN = '/^[a-z]{2,3}$/';

    /**
     * @param list<string> $browserLocales
     * @return list<string>
     */
    public static function resolve(string $rememberedLanguage, array $browserLocales): array
    {
        if (preg_match(self::REMEMBERED_PATTERN, $rememberedLanguage) === 1) {
            return [$rememberedLanguage];
        }

        // Browsers often send only the regional variant ("en-US"), so the base language counts as well.
        $languages = [];
        $seen = [];
        foreach ($browserLocales as $locale) {
            foreach ([$locale, strtolower(substr($locale, 0, 2))] as $code) {
                $key = strtolower($code);
                if ($code !== '' && !isset($seen[$key])) {
                    $seen[$key] = true;
                    $languages[] = $code;
                }
            }
        }
        return $languages;
    }
}
