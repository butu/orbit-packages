<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Tests\Unit\Slug\Service;

use Butu\OrbitSeo\Slug\Service\ContentAnchor;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Charset\CharsetConverter;
use TYPO3\CMS\Core\Charset\CharsetProvider;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

final class ContentAnchorTest extends UnitTestCase
{
    #[Test]
    public function usesHeaderSlugAndFallsBackToUid(): void
    {
        $anchor = new ContentAnchor(new CharsetConverter(new CharsetProvider()));

        self::assertSame('ueber-uns-team-12', $anchor->forElement(12, 'Über uns / Team'));
        self::assertNotSame($anchor->forElement(12, 'Team'), $anchor->forElement(13, 'Team'));
        self::assertSame('c12', $anchor->forElement(12, ''));
    }
}
