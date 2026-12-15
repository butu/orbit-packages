<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Meta\Event;

use Butu\OrbitSeo\Meta\Dto\PageMeta;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Lets projects contribute title, description, image and type of the current page,
 * e.g. from a detail record, without orbit-seo depending on the project.
 */
final class CollectPageMetaEvent
{
    public function __construct(
        private readonly ServerRequestInterface $request,
        private PageMeta $pageMeta,
    ) {}

    public function getRequest(): ServerRequestInterface
    {
        return $this->request;
    }

    public function getPageMeta(): PageMeta
    {
        return $this->pageMeta;
    }

    public function setPageMeta(PageMeta $pageMeta): void
    {
        $this->pageMeta = $pageMeta;
    }
}
