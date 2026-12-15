<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Slug\Service;

use TYPO3\CMS\Core\Charset\CharsetConverter;

/**
 * Readable fragment for a content element: "<header-slug>-<uid>", "c<uid>" without a header.
 */
final readonly class ContentAnchor
{
    public function __construct(private CharsetConverter $charsetConverter) {}

    public function forElement(int $uid, string $header): string
    {
        $slug = $this->slugify($header);
        // The uid keeps the anchor unique when several elements on a page share a header.
        return $slug !== '' ? $slug . '-' . $uid : 'c' . $uid;
    }

    // Same steps as the core page slug sanitizer, without slashes because a fragment is one segment.
    private function slugify(string $text): string
    {
        $slug = mb_strtolower(strip_tags($text), 'utf-8');
        $slug = (string)preg_replace('/[ \t\x{00A0}\-+_\/]+/u', '-', $slug);
        $normalized = \Normalizer::normalize($slug);
        $slug = is_string($normalized) ? $normalized : $slug;
        $slug = $this->charsetConverter->utf8_char_mapping($slug);
        $slug = (string)preg_replace('/[^\p{L}\p{M}0-9\-]/u', '', $slug);
        $slug = (string)preg_replace('/-{2,}/', '-', $slug);
        return trim(mb_strtolower($slug, 'utf-8'), '-');
    }
}
