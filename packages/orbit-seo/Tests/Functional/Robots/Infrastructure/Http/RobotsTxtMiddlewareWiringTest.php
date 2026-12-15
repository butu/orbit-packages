<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Tests\Functional\Robots\Infrastructure\Http;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Functional\Framework\Frontend\InternalRequest;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Sends a real frontend request, so the middleware registration and its position after the site resolver are covered.
 */
final class RobotsTxtMiddlewareWiringTest extends FunctionalTestCase
{
    #[\Override]
    protected array $coreExtensionsToLoad = ['seo'];

    #[\Override]
    protected array $testExtensionsToLoad = ['butu/orbit-seo'];

    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/Fixtures/pages.csv');
        $siteDirectory = $this->instancePath . '/typo3conf/sites/main';
        mkdir($siteDirectory, 0o777, true);
        file_put_contents($siteDirectory . '/config.yaml', <<<'YAML'
            rootPageId: 1
            base: 'https://example.org/'
            languages:
              - { languageId: 0, title: Deutsch, locale: de_AT.UTF-8, base: / }
              - { languageId: 1, title: English, locale: en_US.UTF-8, base: /en/ }
            YAML);
    }

    #[Test]
    public function robotsTxtListsTheSitemapOfEveryLanguage(): void
    {
        $response = $this->executeFrontendSubRequest(new InternalRequest('https://example.org/robots.txt'));

        self::assertSame(200, $response->getStatusCode());
        self::assertSame(
            "User-agent: *\nDisallow: /typo3/\n\nSitemap: https://example.org/sitemap.xml\nSitemap: https://example.org/en/sitemap.xml\n",
            (string)$response->getBody(),
        );
    }
}
