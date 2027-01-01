<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class TrackVisitorMiddleware
{
    private const BOT_PATTERN = '/bot|crawl|spider|slurp|mediapartners|curl|wget|python|scrapy|httpclient|postman|insomnia|headlesschrome|phantomjs|selenium|puppeteer|playwright|lighthouse|pagespeed|bingpreview|facebookexternalhit|whatsapp|telegrambot|discordbot|applebot|googlebot|yandex|baidu|semrush|ahrefs|mj12bot|dotbot|uptimerobot|pingdom|statuscake|monitoring|check_http|go-http-client|java\/|libwww|axios|node-fetch|feedfetcher|archiver|ia_archiver|bingbot|duckduckbot/i';

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->isRealHumanVisit($request)) {
            $ip = $request->ip();
            $ua = (string) $request->userAgent();

            if ($ip) {
                try {
                    Visitor::firstOrCreate(
                        [
                            'ip_address' => $ip,
                            'visited_at' => now()->toDateString(),
                        ],
                        [
                            'user_agent' => $ua,
                        ]
                    );
                } catch (Throwable) {
                    // Abaikan error race-condition/DB agar tidak mengganggu halaman
                }
            }
        }

        return $next($request);
    }

    private function isRealHumanVisit(Request $request): bool
    {
        if (! $request->isMethod('GET') || $request->ajax() || $request->expectsJson()) {
            return false;
        }

        $ua = trim((string) $request->userAgent());
        if ($ua === '' || strlen($ua) < 10) {
            return false;
        }

        if (preg_match(self::BOT_PATTERN, $ua) === 1) {
            return false;
        }

        $accept = (string) $request->header('Accept', '');
        if (! str_contains($accept, 'text/html')) {
            return false;
        }

        return true;
    }
}

