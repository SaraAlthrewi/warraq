<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Work-around for `php artisan serve` on Windows: the built-in PHP web server intermittently cuts
 * responses larger than about 64 KB at 64256 bytes, which breaks the home page once it holds a few
 * dozen quotes. Compressing the HTML keeps every page far below that size. Only active under the
 * built-in server; a real web server (nginx, Apache, Laravel Cloud) compresses on its own.
 */
class GzipForBuiltInServer
{
    /**
     * Whether compression is on. Defaults to "only under the built-in server"; tests may override it.
     */
    public static ?bool $enabled = null;

    /**
     * Responses smaller than this are sent as they are.
     */
    public const int MIN_BYTES = 8192;

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->shouldCompress($request, $response)) {
            return $response;
        }

        $compressed = gzencode((string) $response->getContent(), 6);

        if ($compressed === false) {
            return $response;
        }

        $response->setContent($compressed);
        $response->headers->set('Content-Encoding', 'gzip');
        $response->headers->set('Vary', 'Accept-Encoding', false);
        $response->headers->remove('Content-Length');

        return $response;
    }

    private function shouldCompress(Request $request, Response $response): bool
    {
        $enabled = self::$enabled ?? PHP_SAPI === 'cli-server';

        return $enabled
            && str_contains((string) $request->header('Accept-Encoding', ''), 'gzip')
            && ! $response instanceof BinaryFileResponse
            && ! $response instanceof StreamedResponse
            && ! $response->headers->has('Content-Encoding')
            && is_string($response->getContent())
            && strlen($response->getContent()) >= self::MIN_BYTES;
    }
}
