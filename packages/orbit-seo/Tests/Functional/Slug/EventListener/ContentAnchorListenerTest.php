<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Tests\Functional\Slug\EventListener;

use PHPUnit\Framework\Attributes\Test;
use Psr\EventDispatcher\EventDispatcherInterface;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteSettings;
use TYPO3\CMS\Frontend\Event\ModifyPageLinkConfigurationEvent;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Runs the listener through the real event dispatcher, so the anchor must match the header in the request language.
 */
final class ContentAnchorListenerTest extends FunctionalTestCase
{
    #[\Override]
    protected array $coreExtensionsToLoad = ['seo'];

    #[\Override]
    protected array $testExtensionsToLoad = ['butu/orbit-seo'];

    #[\Override]
    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/Fixtures/content.csv');
    }

    #[Test]
    public function defaultLanguageUsesTheDefaultHeader(): void
    {
        self::assertSame('ueber-uns-10', $this->fragment('c10', 0));
    }

    #[Test]
    public function translatedPageUsesTheTranslatedHeader(): void
    {
        self::assertSame('about-us-10', $this->fragment('c10', 1));
    }

    #[Test]
    public function elementWithoutHeaderKeepsTheUidAnchor(): void
    {
        self::assertSame('c12', $this->fragment('c12', 0));
    }

    #[Test]
    public function linksStayUnchangedWithoutTheSetting(): void
    {
        self::assertSame('c10', $this->fragment('c10', 1, false));
    }

    private function fragment(string $fragment, int $languageId, bool $beautify = true): string
    {
        $site = new Site('main', 1, [
            'base' => 'https://example.org/',
            'languages' => [
                ['languageId' => 0, 'title' => 'Deutsch', 'locale' => 'de_AT.UTF-8', 'base' => '/'],
                ['languageId' => 1, 'title' => 'English', 'locale' => 'en_US.UTF-8', 'base' => '/en/', 'fallbackType' => 'strict'],
            ],
        ], SiteSettings::createFromSettingsTree(['orbitSeo' => ['anchors' => ['beautify' => $beautify]]]));
        $request = (new ServerRequest('https://example.org/'))
            ->withAttribute('site', $site)
            ->withAttribute('language', $site->getLanguageById($languageId));
        $event = $this->get(EventDispatcherInterface::class)->dispatch(
            new ModifyPageLinkConfigurationEvent([], [], ['uid' => 1], [], $fragment, $request),
        );
        self::assertInstanceOf(ModifyPageLinkConfigurationEvent::class, $event);

        return $event->getFragment();
    }
}
