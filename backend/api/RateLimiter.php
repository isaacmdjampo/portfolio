<?php
// Dossier: portfolio_web/api/RateLimiter.php

class RateLimiter {
    private $maxRequests;
    private $timeWindow;
    private $cacheDir;

    public function __construct($maxRequests = 3, $timeWindow = 60) {
        $this->maxRequests = $maxRequests;
        $this->timeWindow = $timeWindow;
        $this->cacheDir = __DIR__ . '/../cache/';

        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }

    private function getClientKey(): string {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        return md5($ip . $userAgent);
    }

    private function isAllowed(): bool {
        $cacheFile = $this->cacheDir . $this->getClientKey() . '.json';
        $now = time();

        $requests = [];
        if (file_exists($cacheFile)) {
            $data = json_decode(file_get_contents($cacheFile), true);
            if (is_array($data) && isset($data['requests']) && is_array($data['requests'])) {
                $requests = array_filter($data['requests'], function ($timestamp) use ($now) {
                    return ($now - $timestamp) < $this->timeWindow;
                });
            }
        }

        if (count($requests) >= $this->maxRequests) {
            return false;
        }

        $requests[] = $now;
        file_put_contents($cacheFile, json_encode(['requests' => $requests, 'last_update' => $now]), LOCK_EX);

        return true;
    }

    public function isLimited(): bool {
        return !$this->isAllowed();
    }
}