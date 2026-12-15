<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Meta\Service;

use Butu\OrbitSeo\Meta\Dto\PageMeta;
use Butu\OrbitSeo\Meta\Event\CollectPageMetaEvent;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Message\ServerRequestInterface;

final readonly class PageMetaCollector
{
    public function __construct(
        private EventDispatcherInterface $eventDispatcher,
    ) {}

    public function collect(ServerRequestInterface $request): PageMeta
    {
        $event = $this->eventDispatcher->dispatch(new CollectPageMetaEvent($request, new PageMeta()));
        return $event instanceof CollectPageMetaEvent ? $event->getPageMeta() : new PageMeta();
    }
}
