<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Tests\Unit\Meta\Service;

use Butu\OrbitSeo\Meta\Event\CollectPageMetaEvent;
use Butu\OrbitSeo\Meta\Service\PageMetaCollector;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\EventDispatcher\EventDispatcherInterface;
use TYPO3\CMS\Core\Http\ServerRequest;

final class PageMetaCollectorTest extends TestCase
{
    #[Test]
    public function returnsMetaSetByListeners(): void
    {
        $dispatcher = new class implements EventDispatcherInterface {
            public function dispatch(object $event): object
            {
                if ($event instanceof CollectPageMetaEvent) {
                    $event->setPageMeta($event->getPageMeta()->withTitle('From listener'));
                }
                return $event;
            }
        };

        $meta = (new PageMetaCollector($dispatcher))->collect(new ServerRequest('https://site.example/'));

        self::assertSame('From listener', $meta->title);
    }
}
