<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Tests\Unit\Meta\Dto;

use Butu\OrbitSeo\Meta\Dto\PageMeta;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class PageMetaTest extends TestCase
{
    #[Test]
    public function withersReturnChangedCopies(): void
    {
        $empty = new PageMeta();
        $meta = $empty->withTitle('T')->withDescription('D')->withImage('https://x/i.jpg')->withType('article');

        self::assertSame(['', '', '', ''], [$empty->title, $empty->description, $empty->image, $empty->type]);
        self::assertSame(['T', 'D', 'https://x/i.jpg', 'article'], [$meta->title, $meta->description, $meta->image, $meta->type]);
    }
}
