<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

/**
 * Rate Limiting Filter (Cache-Based)
 *
 * Prevents brute force attacks by limiting request frequency.
 * Uses CodeIgniter's cache service for persistent rate limiting
 * across different sessions and IP addresses.
 *
 * SECURITY FIX: Changed from session-based to cache-based storage
 * to prevent bypass via session regeneration.
 */
class RateLimitFilter implements FilterInterface
{
    /**
     * Default maximum requests per window
     */
    protected int $maxRequests = 30;

    /**
     * Default time window in seconds (60 seconds = 1 minute)
     */
    protected int $windowSeconds = 60;

    /**
     * Key prefix for rate limit cache
     */
    protected string $keyPrefix = 'rate_limit_';

    /**
     * Routes to exclude from rate limiting (public routes)
     */
    protected array $excludedRoutes = [
        'GET /',
        'GET /login',
        'GET /landing',
        'GET /portal/login',
        'GET /public/*',
        'GET /nota/*',
    ];

    /**
     * Strict rate limits for sensitive endpoints
     * More specific routes can have different limits
     */
    protected array $strictLimits = [
        'POST /login' => ['max' => 5, 'window' => 300],      // 5 attempts per 5 minutes
        'POST /portal/login' => ['max' => 5, 'window' => 300], // 5 attempts per 5 minutes
    ];

    /**
     * Moderate rate limits for API endpoints
     */
    protected array $moderateLimits = [
        'POST /api/*' => ['max' => 60, 'window' => 60],
        'POST /admin/*' => ['max' => 100, 'window' => 60],
    ];

    public function before(RequestInterface $request, $arguments = null)
    {
        // Skip for CLI requests
        if (is_cli()) {
            return;
        }

        // Check if route is excluded
        if ($this->isExcluded($request)) {
            return;
        }

        // Get rate limit config for this route (check strict first, then moderate)
        $limitConfig = $this->getRouteLimitConfig($request);

        // Build rate limit key based on IP address and normalized URI
        $key = $this->buildKey($request);

        // Get current request count from cache
        $data = $this->getRateLimitData($key);

        // Check if rate limit exceeded
        if ($data['count'] >= $limitConfig['max']) {
            $retryAfter = max(1, $limitConfig['window'] - (time() - $data['window_start']));

            // Return 429 Too Many Requests with JSON response
            $response = service('response');
            $response->setStatusCode(429);
            $response->setJSON([
                'success' => false,
                'message' => 'Terlalu banyak permintaan. Silakan coba lagi dalam beberapa saat.',
                'retry_after' => $retryAfter,
            ]);
            $response->setHeader('Retry-After', (string) $retryAfter);
            $response->setHeader('X-RateLimit-Limit', (string) $limitConfig['max']);
            $response->setHeader('X-RateLimit-Remaining', '0');
            $response->setHeader('X-RateLimit-Reset', (string) ($data['window_start'] + $limitConfig['window']));

            return $response;
        }

        // Increment counter in cache
        $this->incrementCounter($key, $limitConfig['window']);

        // Add rate limit headers to response
        $response = service('response');
        $response->setHeader('X-RateLimit-Limit', (string) $limitConfig['max']);
        $response->setHeader('X-RateLimit-Remaining', (string) max(0, $limitConfig['max'] - $data['count'] - 1));
        $response->setHeader('X-RateLimit-Reset', (string) ($data['window_start'] + $limitConfig['window']));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Add security headers
        $response->setHeader('X-Content-Type-Options', 'nosniff');
        $response->setHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->setHeader('X-XSS-Protection', '1; mode=block');

        return $response;
    }

    /**
     * Check if route should be excluded from rate limiting
     */
    protected function isExcluded(RequestInterface $request): bool
    {
        $uri = $request->getPath();
        $method = $request->getMethod();

        foreach ($this->excludedRoutes as $pattern) {
            if ($this->matchRoute($pattern, $method, $uri)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get rate limit configuration for current route
     * Priority: strictLimits > moderateLimits > default
     */
    protected function getRouteLimitConfig(RequestInterface $request): array
    {
        $uri = '/' . ltrim($request->getPath(), '/');
        $method = $request->getMethod();

        // Check strict limits first (login endpoints)
        foreach ($this->strictLimits as $pattern => $config) {
            if ($this->matchRoute($pattern, $method, $uri)) {
                return $config;
            }
        }

        // Check moderate limits (API, admin endpoints)
        foreach ($this->moderateLimits as $pattern => $config) {
            if ($this->matchRoute($pattern, $method, $uri)) {
                return $config;
            }
        }

        // Default limit
        return [
            'max' => $this->maxRequests,
            'window' => $this->windowSeconds,
        ];
    }

    /**
     * Build rate limit key based on IP address and normalized URI path
     * Uses SHA-256 hash for better collision resistance than MD5
     */
    protected function buildKey(RequestInterface $request): string
    {
        $ip = $request->getIPAddress();
        $path = '/' . ltrim($request->getPath(), '/');

        // Normalize path to avoid rate limit bypass via trailing slashes or case differences
        $path = strtolower(rtrim($path, '/'));

        // Create unique key using IP and path combination
        $identifier = $ip . '|' . $path;

        return $this->keyPrefix . hash('sha256', $identifier);
    }

    /**
     * Get current rate limit data from cache
     * Falls back to file cache if no cache handler is configured
     */
    protected function getRateLimitData(string $key): array
    {
        try {
            $cache = Services::cache();

            // Try to get existing rate limit data
            $data = $cache->get($key);

            if ($data === null) {
                // No existing data, initialize new window
                return [
                    'count' => 0,
                    'window_start' => time(),
                ];
            }

            // Check if window has expired
            if (isset($data['window_start']) && (time() - $data['window_start']) >= $this->windowSeconds) {
                // Window expired, reset counter
                return [
                    'count' => 0,
                    'window_start' => time(),
                ];
            }

            return $data;
        } catch (\Throwable $e) {
            // If cache fails, allow the request (fail open for availability)
            log_message('error', '[RateLimitFilter] Cache error: ' . $e->getMessage());
            return [
                'count' => 0,
                'window_start' => time(),
            ];
        }
    }

    /**
     * Increment request counter in cache
     */
    protected function incrementCounter(string $key, int $windowSeconds): void
    {
        try {
            $cache = Services::cache();

            $data = $this->getRateLimitData($key);

            // Increment count and save back to cache
            $data['count'] = ($data['count'] ?? 0) + 1;

            // Ensure TTL covers the window plus a small buffer
            $ttl = $windowSeconds + 10;

            $cache->save($key, $data, $ttl);
        } catch (\Throwable $e) {
            // Log error but don't block the request
            log_message('error', '[RateLimitFilter] Failed to increment counter: ' . $e->getMessage());
        }
    }

    /**
     * Match route pattern against request method and URI
     */
    protected function matchRoute(string $pattern, string $method, string $uri): bool
    {
        // Parse pattern: "METHOD /path"
        $parts = explode(' ', $pattern, 2);
        if (count($parts) === 2) {
            $patternMethod = strtoupper($parts[0]);
            $patternPath = $parts[1];

            // Check method match (exact or wildcard)
            if ($patternMethod !== $method && $patternMethod !== '*') {
                return false;
            }
        } else {
            $patternPath = $pattern;
        }

        // Normalize pattern path
        $patternPath = strtolower(rtrim($patternPath, '/'));

        // Convert glob pattern to regex
        $regex = str_replace('/', '\/', $patternPath);
        $regex = str_replace('*', '.*', $regex);
        $regex = '/^' . $regex . '$/';

        return (bool) preg_match($regex, $uri);
    }
}