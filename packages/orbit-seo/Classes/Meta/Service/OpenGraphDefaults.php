<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Meta\Service;

use Butu\OrbitSeo\Meta\Dto\PageMeta;
use TYPO3\CMS\Core\Localization\Locale;

/**
 * Open Graph and Twitter values for pages: project meta first, then the EXT:seo editor fields,
 * then the regular page fields.
 */
final class OpenGraphDefaults
{
    /**
     * @param array<mixed> $pageRecord
     * @return array<string, string>
     */
    public function forPage(array $pageRecord, PageMeta $pageMeta, string $defaultTwitterCard): array
    {
        $properties = [
            'og:type' => $pageMeta->type !== '' ? $pageMeta->type : 'website',
            'og:title' => $pageMeta->title !== '' ? $pageMeta->title : $this->firstFilled($pageRecord, 'og_title', 'seo_title', 'title'),
            'og:description' => $pageMeta->description !== '' ? $pageMeta->description : $this->firstFilled($pageRecord, 'og_description', 'description'),
            'twitter:card' => $this->firstFilled($pageRecord, 'twitter_card') ?: $defaultTwitterCard,
        ];
        return array_filter($properties, static fn(string $value): bool => $value !== '');
    }

    /**
     * @param array<mixed> $pageRecord
     */
    public function hasEditorImage(array $pageRecord): bool
    {
        $image = $pageRecord['og_image'] ?? 0;
        return is_numeric($image) && (int)$image > 0;
    }

    public function locale(Locale $locale): string
    {
        $country = $locale->getCountryCode();
        return $locale->getLanguageCode() . ($country !== null ? '_' . $country : '');
    }

    /**
     * @param array<mixed> $record
     */
    private function firstFilled(array $record, string ...$fields): string
    {
        foreach ($fields as $field) {
            $value = $record[$field] ?? '';
            $value = is_scalar($value) ? trim((string)$value) : '';
            if ($value !== '') {
                return $value;
            }
        }
        return '';
    }
}
