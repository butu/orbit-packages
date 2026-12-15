<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Meta\Infrastructure\Frontend;

use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\MetaTag\MetaTagManagerRegistry;
use TYPO3\CMS\Seo\Event\ModifyUrlForCanonicalTagEvent;

/**
 * og:url mirrors the canonical URL, so both stay identical (and both disappear on noindex pages).
 */
final readonly class OpenGraphUrlListener
{
    public function __construct(private MetaTagManagerRegistry $metaTagManagerRegistry) {}

    #[AsEventListener('orbit-seo/open-graph-url')]
    public function __invoke(ModifyUrlForCanonicalTagEvent $event): void
    {
        $url = $event->getUrl();
        if ($url !== '') {
            $this->metaTagManagerRegistry->getManagerForProperty('og:url')->addProperty('og:url', $url, [], true);
        }
    }
}
