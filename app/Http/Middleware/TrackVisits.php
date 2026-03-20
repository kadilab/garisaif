<?php

namespace App\Http\Middleware;

use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisits
{
    /**
     * Patterns that indicate suspicious activity.
     */
    private array $suspiciousPatterns = [
        '/wp-admin/i',
        '/wp-login/i',
        '/\.env/i',
        '/phpmyadmin/i',
        '/\.git/i',
        '/\/etc\/passwd/i',
        '/shell/i',
        '/eval\(/i',
        '/base64/i',
        '/union.*select/i',
        '/\<script/i',
        '/\.sql/i',
        '/\.bak/i',
        '/\.config/i',
        '/xmlrpc/i',
        '/admin\.php/i',
        '/setup\.php/i',
        '/install\.php/i',
        '/\.asp/i',
        '/\.jsp/i',
        '/\.cgi/i',
        '/\/\.well-known.*acme/i',
        '/proxy/i',
    ];

    /**
     * User agents commonly used by bots/scanners.
     */
    private array $suspiciousAgents = [
        '/sqlmap/i',
        '/nikto/i',
        '/nmap/i',
        '/masscan/i',
        '/dirbuster/i',
        '/gobuster/i',
        '/wpscan/i',
        '/burpsuite/i',
        '/zaproxy/i',
        '/hydra/i',
        '/curl(?!.*php)/i',
        '/wget/i',
        '/python-requests/i',
        '/scrapy/i',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Don't track admin or asset requests
        if ($request->is('admin/*') && !$request->is('admin/login')) {
            return $response;
        }

        $this->recordVisit($request, $response);

        return $response;
    }

    private function recordVisit(Request $request, Response $response): void
    {
        $url = $request->path();
        $userAgent = $request->userAgent() ?? '';
        $isSuspicious = false;
        $suspiciousReason = null;

        // Check for suspicious URL patterns
        foreach ($this->suspiciousPatterns as $pattern) {
            if (preg_match($pattern, $url) || preg_match($pattern, $request->fullUrl())) {
                $isSuspicious = true;
                $suspiciousReason = 'URL suspecte: ' . $url;
                break;
            }
        }

        // Check for suspicious user agents
        if (!$isSuspicious) {
            foreach ($this->suspiciousAgents as $pattern) {
                if (preg_match($pattern, $userAgent)) {
                    $isSuspicious = true;
                    $suspiciousReason = 'Agent suspect: ' . mb_substr($userAgent, 0, 100);
                    break;
                }
            }
        }

        // Check for SQL injection attempts in query parameters
        if (!$isSuspicious) {
            $queryString = $request->getQueryString() ?? '';
            if (preg_match('/union.*select|drop\s+table|insert\s+into|delete\s+from|or\s+1\s*=\s*1|\'.*or.*\'/i', $queryString)) {
                $isSuspicious = true;
                $suspiciousReason = 'Injection SQL détectée';
            }
        }

        // Check for too many requests from same IP (rate-based detection)
        if (!$isSuspicious) {
            $recentCount = Visit::where('ip_address', $request->ip())
                ->where('created_at', '>=', now()->subMinutes(1))
                ->count();
            if ($recentCount > 60) {
                $isSuspicious = true;
                $suspiciousReason = 'Trop de requêtes: ' . ($recentCount + 1) . '/min';
            }
        }

        // Check HTTP status code for suspicious responses
        $statusCode = $response->getStatusCode();
        if (!$isSuspicious && in_array($statusCode, [403, 405, 500])) {
            $recentErrorCount = Visit::where('ip_address', $request->ip())
                ->whereIn('status_code', [403, 404, 405, 500])
                ->where('created_at', '>=', now()->subMinutes(5))
                ->count();
            if ($recentErrorCount > 10) {
                $isSuspicious = true;
                $suspiciousReason = 'Nombreuses erreurs HTTP depuis cette IP';
            }
        }

        // Detect device type
        $deviceType = 'desktop';
        if (preg_match('/Mobile|Android|iPhone|iPod/i', $userAgent)) {
            $deviceType = 'mobile';
        } elseif (preg_match('/iPad|Tablet/i', $userAgent)) {
            $deviceType = 'tablet';
        }

        try {
            Visit::create([
                'ip_address' => $request->ip(),
                'url' => mb_substr($url, 0, 255),
                'method' => $request->method(),
                'user_agent' => mb_substr($userAgent, 0, 255),
                'referer' => mb_substr($request->header('referer', ''), 0, 255) ?: null,
                'device_type' => $deviceType,
                'status_code' => $statusCode,
                'is_suspicious' => $isSuspicious,
                'suspicious_reason' => $suspiciousReason,
            ]);
        } catch (\Throwable $e) {
            // Silently fail - don't break the app if logging fails
        }
    }
}
