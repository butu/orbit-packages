<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Tests\Unit\Meta\Service;

use Butu\OrbitSeo\Meta\Service\StructuredData;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class StructuredDataTest extends TestCase
{
    #[Test]
    public function scriptTagCannotBeClosedByContent(): void
    {
        $data = new StructuredData();
        $tag = $data->scriptTag($data->website('</script><b>', 'https://site.example/en/', 'en', 'https://site.example/'));

        self::assertStringStartsWith('<script type="application/ld+json">', $tag);
        self::assertSame(1, substr_count($tag, '</script>'));
        self::assertStringContainsString('"@id":"https://site.example/#organization"', $tag);
    }
}
