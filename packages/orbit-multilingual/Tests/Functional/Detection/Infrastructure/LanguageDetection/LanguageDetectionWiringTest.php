<?php

declare(strict_types=1);

namespace Butu\OrbitMultilingual\Tests\Functional\Detection\Infrastructure\LanguageDetection;

use Lochmueller\LanguageDetection\Domain\Model\Dto\LocaleValueObject;
use Lochmueller\LanguageDetection\Event\CheckLanguageDetectionEvent;
use Lochmueller\LanguageDetection\Event\DetectUserLanguagesEvent;
use PHPUnit\Framework\Attributes\Test;
use Psr\EventDispatcher\EventDispatcherInterface;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteSettings;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Runs the listeners through the real event dispatcher, so the order after the browser detection is covered.
 */
final class LanguageDetectionWiringTest extends FunctionalTestCase
{
    #[\Override]
    protected array $testExtensionsToLoad = ['lochmueller/language-detection', 'butu/orbit-multilingual'];

    #[Test]
    public function rememberedLanguageOverridesTheBrowserLanguage(): void
    {
        $request = $this->request()->withCookieParams(['orbit_lang' => 'de']);

        self::assertSame(['de'], $this->detect($this->site(), $request));
    }

    #[Test]
    public function browserLanguageAddsItsBaseLanguageWithoutCookie(): void
    {
        self::assertSame(['en-US', 'en'], $this->detect($this->site(), $this->request()));
    }

    #[Test]
    public function siteSettingSwitchesDetectionOff(): void
    {
        $site = $this->site(['orbitMultilingual' => ['detection' => ['enabled' => false]]]);
        $event = $this->get(EventDispatcherInterface::class)->dispatch(new CheckLanguageDetectionEvent($site, $this->request()));

        self::assertInstanceOf(CheckLanguageDetectionEvent::class, $event);
        self::assertFalse($event->isLanguageDetectionEnable());
    }

    #[Test]
    public function errorPageSubRequestSkipsDetection(): void
    {
        $request = $this->request()->withAttribute('originalRequest', $this->request());
        $event = $this->get(EventDispatcherInterface::class)->dispatch(new CheckLanguageDetectionEvent($this->site(), $request));

        self::assertInstanceOf(CheckLanguageDetectionEvent::class, $event);
        self::assertFalse($event->isLanguageDetectionEnable());
    }

    /**
     * @return list<string>
     */
    private function detect(Site $site, ServerRequest $request): array
    {
        $event = $this->get(EventDispatcherInterface::class)->dispatch(new DetectUserLanguagesEvent($site, $request));
        self::assertInstanceOf(DetectUserLanguagesEvent::class, $event);

        return array_values(array_map(
            static fn(LocaleValueObject $locale): string => $locale->getLocale(),
            $event->getUserLanguages()->toArray(),
        ));
    }

    private function request(): ServerRequest
    {
        return (new ServerRequest('https://example.org/'))->withHeader('Accept-Language', 'en-US');
    }

    /**
     * @param array<string, mixed> $settings
     */
    private function site(array $settings = []): Site
    {
        return new Site('main', 1, [
            'base' => 'https://example.org/',
            'languages' => [
                ['languageId' => 0, 'title' => 'Deutsch', 'locale' => 'de_AT.UTF-8', 'base' => '/'],
                ['languageId' => 1, 'title' => 'English', 'locale' => 'en_US.UTF-8', 'base' => '/en/'],
            ],
        ], SiteSettings::createFromSettingsTree($settings));
    }
}
