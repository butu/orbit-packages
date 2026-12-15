<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Meta\Infrastructure\Frontend;

use Butu\OrbitSeo\Meta\Dto\PageMeta;
use Butu\OrbitSeo\Meta\Service\OpenGraphDefaults;
use Butu\OrbitSeo\Meta\Service\PageMetaCollector;
use Butu\OrbitSeo\Meta\Service\StructuredData;
use Psr\Http\Message\ServerRequestInterface;
use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use TYPO3\CMS\Core\Attribute\AsAllowedCallable;
use TYPO3\CMS\Core\MetaTag\MetaTagManagerRegistry;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Frontend\Page\PageInformation;

/**
 * Open Graph / Twitter tags and the WebSite JSON-LD for every page (page.headerData USER, so it is cached
 * with the page). Runs after the page content, so tags set by a plugin are kept.
 */
#[Autoconfigure(public: true)]
final readonly class SiteMetaTags
{
    public function __construct(
        private MetaTagManagerRegistry $metaTagManagerRegistry,
        private OpenGraphDefaults $openGraphDefaults,
        private StructuredData $structuredData,
        private PageMetaCollector $pageMetaCollector,
    ) {}

    /**
     * @param array<string, mixed> $conf
     */
    #[AsAllowedCallable]
    public function render(string $content, array $conf, ServerRequestInterface $request): string
    {
        $site = $request->getAttribute('site');
        $language = $request->getAttribute('language');
        $pageInformation = $request->getAttribute('frontend.page.information');
        if (!$site instanceof Site || !$language instanceof SiteLanguage || !$pageInformation instanceof PageInformation) {
            return '';
        }
        $pageRecord = $pageInformation->getPageRecord();
        $pageMeta = $this->pageMetaCollector->collect($request);
        $siteName = $this->siteName($site, $language);
        $settings = $site->getSettings();

        $twitterCard = $settings->get('orbitSeo.twitterCard', 'summary_large_image');
        $properties = $this->openGraphDefaults->forPage($pageRecord, $pageMeta, is_string($twitterCard) ? $twitterCard : '');
        foreach ($properties as $property => $value) {
            $this->addIfMissing($property, $value);
        }
        if ($pageMeta->description !== '') {
            $this->add('description', $pageMeta->description, replace: true);
        }
        $this->addIfMissing('og:site_name', $siteName);
        $this->addLocales($site, $language);
        $this->addImage($pageRecord, $pageMeta, $settings->get('orbitSeo.defaultImage', ''));

        if ($settings->get('orbitSeo.structuredData.enabled', true) !== true) {
            return '';
        }
        return $this->structuredData->scriptTag($this->structuredData->website(
            $siteName,
            (string)$language->getBase(),
            $language->getHreflang(),
            (string)$site->getBase(),
        ));
    }

    private function siteName(Site $site, SiteLanguage $language): string
    {
        if ($language->getWebsiteTitle() !== '') {
            return $language->getWebsiteTitle();
        }
        $title = $site->getConfiguration()['websiteTitle'] ?? '';
        return is_string($title) ? $title : '';
    }

    /**
     * @param array<mixed> $pageRecord
     */
    private function addImage(array $pageRecord, PageMeta $pageMeta, mixed $defaultImage): void
    {
        if ($pageMeta->image !== '') {
            $this->add('og:image', $pageMeta->image, replace: true);
            return;
        }
        // Pages without an editor image still get a large preview when shared.
        if (!$this->openGraphDefaults->hasEditorImage($pageRecord) && is_string($defaultImage) && $defaultImage !== '') {
            $this->addIfMissing('og:image', $defaultImage);
        }
    }

    private function addLocales(Site $site, SiteLanguage $language): void
    {
        if ($this->has('og:locale')) {
            return;
        }
        $this->add('og:locale', $this->openGraphDefaults->locale($language->getLocale()));
        foreach ($site->getLanguages() as $other) {
            if ($other->getLanguageId() !== $language->getLanguageId()) {
                $this->add('og:locale:alternate', $this->openGraphDefaults->locale($other->getLocale()));
            }
        }
    }

    private function addIfMissing(string $property, string $value): void
    {
        if ($value !== '' && !$this->has($property)) {
            $this->add($property, $value);
        }
    }

    private function has(string $property): bool
    {
        return $this->metaTagManagerRegistry->getManagerForProperty($property)->getProperty($property) !== [];
    }

    private function add(string $property, string $value, bool $replace = false): void
    {
        $this->metaTagManagerRegistry->getManagerForProperty($property)->addProperty($property, $value, [], $replace);
    }
}
