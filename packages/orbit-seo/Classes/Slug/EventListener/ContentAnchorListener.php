<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Slug\EventListener;

use Butu\OrbitSeo\Slug\Service\ContentAnchor;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Context\LanguageAspectFactory;
use TYPO3\CMS\Core\Domain\Repository\PageRepository;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Frontend\Event\ModifyPageLinkConfigurationEvent;

/**
 * Rewrites "#c123" page links to "#<header-slug>-123" when the site enables readable anchors.
 */
#[AsEventListener('orbit-seo/content-anchor')]
final readonly class ContentAnchorListener
{
    public function __construct(
        private PageRepository $pageRepository,
        private ContentAnchor $contentAnchor,
    ) {}

    public function __invoke(ModifyPageLinkConfigurationEvent $event): void
    {
        $request = $event->getRequest();
        $site = $request->getAttribute('site');
        if (!$site instanceof Site || $site->getSettings()->get('orbitSeo.anchors.beautify', false) !== true) {
            return;
        }
        if (preg_match('/^c(\d+)$/', $event->getFragment(), $matches) !== 1) {
            return;
        }
        $uid = (int)$matches[1];
        $record = $this->pageRepository->getRawRecord('tt_content', $uid);
        // Overlay to the request language, so the anchor matches the header the ViewHelper renders.
        $language = $request->getAttribute('language');
        if ($record !== null && $language instanceof SiteLanguage) {
            $record = $this->pageRepository->getLanguageOverlay('tt_content', $record, LanguageAspectFactory::createFromSiteLanguage($language));
        }
        $header = $record['header'] ?? null;
        if (is_string($header)) {
            $event->setFragment($this->contentAnchor->forElement($uid, $header));
        }
    }
}
