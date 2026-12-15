<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Tests\Unit\Robots\Infrastructure\Http;

use Butu\OrbitSeo\Robots\Infrastructure\Http\RobotsTxtMiddleware;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use TYPO3\CMS\Core\Http\HtmlResponse;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Site\Entity\Site;

final class RobotsTxtMiddlewareTest extends TestCase
{
    #[Test]
    public function servesRobotsTxtWithAbsoluteSitemapPerLanguage(): void
    {
        $response = $this->process('https://site.example/robots.txt');

        self::assertSame(200, $response->getStatusCode());
        self::assertSame('text/plain; charset=utf-8', $response->getHeaderLine('Content-Type'));
        self::assertSame(
            "User-agent: *\nDisallow: /typo3/\n\nSitemap: https://site.example/sitemap.xml\nSitemap: https://site.example/en/sitemap.xml\n",
            (string)$response->getBody()
        );
    }

    #[Test]
    public function passesOtherPathsThrough(): void
    {
        self::assertSame('next', (string)$this->process('https://site.example/en/robots.txt')->getBody());
        self::assertSame('next', (string)$this->process('https://site.example/about')->getBody());
    }

    private function process(string $uri): ResponseInterface
    {
        $site = new Site('test', 1, [
            'base' => 'https://site.example/',
            'languages' => [
                ['languageId' => 0, 'title' => 'Deutsch', 'base' => '/', 'locale' => 'de_AT.UTF-8'],
                ['languageId' => 1, 'title' => 'English', 'base' => '/en/', 'locale' => 'en_GB.UTF-8'],
                ['languageId' => 2, 'title' => 'Disabled', 'base' => '/fr/', 'locale' => 'fr_FR.UTF-8', 'enabled' => false],
            ],
        ]);
        $request = (new ServerRequest($uri))->withAttribute('site', $site);
        $next = new class implements RequestHandlerInterface {
            public function handle(ServerRequestInterface $request): ResponseInterface
            {
                return new HtmlResponse('next');
            }
        };
        return (new RobotsTxtMiddleware())->process($request, $next);
    }
}
