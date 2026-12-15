<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Meta\Service;

/**
 * Builds the schema.org WebSite JSON-LD of a site.
 */
final class StructuredData
{
    private const string CONTEXT = 'https://schema.org';

    /**
     * @return array<string, mixed>
     */
    public function website(string $name, string $url, string $inLanguage, string $organizationUrl): array
    {
        $organizationId = $organizationUrl . '#organization';
        return [
            '@context' => self::CONTEXT,
            '@type' => 'WebSite',
            '@id' => $url . '#website',
            'name' => $name,
            'url' => $url,
            'inLanguage' => $inLanguage,
            'publisher' => [
                '@type' => 'Organization',
                '@id' => $organizationId,
                'name' => $name,
                'url' => $organizationUrl,
            ],
        ];
    }

    /**
     * @param array<string, mixed> $data
     */
    public function scriptTag(array $data): string
    {
        // JSON_HEX_TAG escapes "<" and ">", so content can never close the script element.
        $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR);
        return '<script type="application/ld+json">' . $json . '</script>';
    }
}
