<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PhpMyAdminController extends Controller
{
    /**
     * Proxy all requests to phpMyAdmin
     */
    public function proxy(Request $request, $path = '')
    {
        // Build the target URL for phpMyAdmin
        $phpmyadminUrl = 'http://phpmyadmin';
        $targetPath = $path ? '/' . $path : '/';

        // Preserve query string
        $queryString = $request->getQueryString();
        $targetUrl = $phpmyadminUrl . $targetPath . ($queryString ? '?' . $queryString : '');

        // Get request method and headers
        $method = $request->method();
        $headers = $this->filterHeaders($request->headers->all());

        // Get request body for POST/PUT/PATCH requests
        $body = in_array($method, ['POST', 'PUT', 'PATCH']) ? $request->getContent() : null;

        try {
            // Create HTTP client request
            $response = Http::withHeaders($headers)
                ->withOptions([
                    'verify' => false,
                    'timeout' => 300,
                    'allow_redirects' => false,
                ])
                ->send($method, $targetUrl, [
                    'body' => $body,
                ]);

            // Get response headers
            $responseHeaders = $this->filterResponseHeaders($response->headers());

            // Handle redirects
            if ($response->status() >= 300 && $response->status() < 400) {
                $location = $response->header('Location');
                if ($location) {
                    // Make redirect URL relative to our application
                    if (str_starts_with($location, $phpmyadminUrl)) {
                        $location = str_replace($phpmyadminUrl, url('/phpmyadmin'), $location);
                    } elseif (str_starts_with($location, '/')) {
                        // Relative URL - prepend our phpmyadmin path
                        $location = url('/phpmyadmin' . $location);
                    }
                    return redirect($location, $response->status());
                }
            }

            // Stream response for file downloads
            if ($this->isBinaryContent($responseHeaders)) {
                return response()->streamDownload(function () use ($response) {
                    echo $response->body();
                }, null, $responseHeaders);
            }

            // Get response body
            $body = $response->body();

            // Return response with proper headers
            return response($body, $response->status())
                ->withHeaders($responseHeaders);

        } catch (\Exception $e) {
            abort(502, 'phpMyAdmin service is not available: ' . $e->getMessage());
        }
    }

    /**
     * Filter and prepare request headers
     */
    private function filterHeaders(array $headers): array
    {
        $filtered = [];
        $excludeHeaders = ['host', 'connection', 'content-length', 'transfer-encoding'];

        foreach ($headers as $key => $values) {
            $lowerKey = strtolower($key);
            if (!in_array($lowerKey, $excludeHeaders)) {
                $filtered[$key] = is_array($values) ? $values[0] : $values;
            }
        }

        // Remove Laravel-specific headers
        unset($filtered['X-Requested-With']);
        unset($filtered['X-CSRF-TOKEN']);

        return $filtered;
    }

    /**
     * Filter and prepare response headers
     */
    private function filterResponseHeaders(array $headers): array
    {
        $filtered = [];
        $excludeHeaders = ['transfer-encoding', 'connection', 'keep-alive', 'content-encoding'];

        foreach ($headers as $key => $values) {
            $lowerKey = strtolower($key);
            if (!in_array($lowerKey, $excludeHeaders)) {
                // Handle Set-Cookie headers
                if ($lowerKey === 'set-cookie') {
                    $filtered['Set-Cookie'] = is_array($values) ? $values : [$values];
                } else {
                    $filtered[$key] = is_array($values) ? $values[0] : $values;
                }
            }
        }

        return $filtered;
    }

    /**
     * Check if response is binary content
     */
    private function isBinaryContent(array $headers): bool
    {
        $contentType = $headers['Content-Type'] ?? '';
        $binaryTypes = ['application/octet-stream', 'application/pdf', 'application/zip'];

        foreach ($binaryTypes as $type) {
            if (str_contains($contentType, $type)) {
                return true;
            }
        }

        return false;
    }

}

