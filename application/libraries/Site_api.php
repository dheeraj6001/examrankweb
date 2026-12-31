<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Reads JSON from the API server (API_URL). Returns null when it can't. */
class Site_api
{
    public static function get(string $path, array $query = [], array $headers = []): ?array
    {
        $query = array_filter($query, fn ($v) => $v !== null && $v !== '');
        $url = API_URL . $path . ($query ? '?' . http_build_query($query) : '');
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => API_TIMEOUT,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_HTTPHEADER => array_merge(['Accept: application/json'], $headers),
        ]);
        $body = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        if ($body === false || $status >= 400) {
            error_log("API GET $url failed: " . ($error ?: "HTTP $status"));
            return null;
        }
        $data = json_decode($body, true);
        return is_array($data) ? $data : null;
    }
}
