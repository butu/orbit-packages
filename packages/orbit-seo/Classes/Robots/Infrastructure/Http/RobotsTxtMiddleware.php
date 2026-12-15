<?php

declare(strict_types=1);

namespace Butu\OrbitSeo\Robots\Infrastructure\Http;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use TYPO3\CMS\Core\Http\Response;
use TYPO3\CMS\Core\Site\Entity\Site;

/**
 * Serves /robots.txt with absolute sitemap URLs. A static site route cannot do this, because its
 * text is fixed while the host depends on the base variant (local, staging, production).
 */
final class RobotsTxtMiddleware implements MiddlewareInterface
{
    private const string RULES = "User-agent: *\nDisallow: /typo3/\n";

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $site = $request->getAttribute('site');
        if (!$site instanceof Site || $request->getUri()->getPath() !== rtrim($site->getBase()->getPath(), '/') . '/robots.txt') {
            return $handler->handle($request);
        }

        $sitemaps = '';
        foreach ($site->getLanguages() as $language) {
            $sitemaps .= 'Sitemap: ' . rtrim((string)$language->getBase(), '/') . '/sitemap.xml' . "\n";
        }
        $response = new Response(null, 200, ['Content-Type' => 'text/plain; charset=utf-8']);
        $response->getBody()->write(self::RULES . "\n" . $sitemaps);
        return $response;
    }
}
