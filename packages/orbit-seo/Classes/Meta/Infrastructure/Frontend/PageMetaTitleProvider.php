<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Meta\Infrastructure\Frontend;

use Butu\OrbitSeo\Meta\Service\PageMetaCollector;
use Symfony\Component\DependencyInjection\Attribute\Autoconfigure;
use TYPO3\CMS\Core\PageTitle\AbstractPageTitleProvider;

/**
 * Page title from CollectPageMetaEvent, e.g. the title of a detail record. An empty title
 * hands over to the next provider (EXT:seo field, then the page title).
 */
#[Autoconfigure(public: true, shared: false)]
final class PageMetaTitleProvider extends AbstractPageTitleProvider
{
    public function __construct(private readonly PageMetaCollector $pageMetaCollector) {}

    #[\Override]
    public function getTitle(): string
    {
        return $this->pageMetaCollector->collect($this->request)->title;
    }
}
