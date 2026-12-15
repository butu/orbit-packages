<?php

declare(strict_types=1);

namespace Butu\OrbitMultilingual\Tests\Functional\Components;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Fluid\Core\Rendering\RenderingContextFactory;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;
use TYPO3Fluid\Fluid\View\TemplateView;

/**
 * Renders the component through the global namespace, so the component collection registration is covered.
 */
final class LanguageSwitchRenderingTest extends FunctionalTestCase
{
    #[\Override]
    protected array $testExtensionsToLoad = ['lochmueller/language-detection', 'butu/orbit-multilingual'];

    #[Test]
    public function rendersAvailableLanguagesWithTheCookieName(): void
    {
        $request = (new ServerRequest('https://example.org/'))->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_FE);
        $context = $this->get(RenderingContextFactory::class)->create([], $request);
        $context->getTemplatePaths()->setTemplateSource(
            '<orbitmultilingual:languageSwitch items="{items}" cookieName="orbit_lang" />',
        );
        $view = new TemplateView($context);
        $view->assign('items', [
            ['available' => true, 'active' => true, 'link' => '/', 'hreflang' => 'de-AT', 'title' => 'Deutsch', 'navigationTitle' => 'DE', 'twoLetterIsoCode' => 'de'],
            ['available' => true, 'active' => false, 'link' => '/en/', 'hreflang' => 'en-US', 'title' => 'English', 'navigationTitle' => 'EN', 'twoLetterIsoCode' => 'en'],
            ['available' => false, 'active' => false, 'link' => '/fr/', 'hreflang' => 'fr-FR', 'title' => 'Français', 'navigationTitle' => 'FR', 'twoLetterIsoCode' => 'fr'],
        ]);

        $html = $view->render();
        self::assertIsString($html);

        self::assertStringContainsString('data-cookie-name="orbit_lang"', $html);
        self::assertStringContainsString('href="/" hreflang="de-AT" lang="de-AT" aria-current="true"', $html);
        self::assertStringContainsString('data-lang="en"', $html);
        self::assertStringNotContainsString('/fr/', $html);
    }
}
