<?php
declare(strict_types=1);

final class RateLimiter
{
    /** Counts this attempt. Returns false once $max is passed inside the window. */
    public static function hit(string $key, int $max, int $seconds): bool
    {
        $dir = BASE_PATH . '/storage/throttle';
        if (!is_dir($dir)) {
            mkdir($dir, 0700, true);
        }
        $file = fopen($dir . '/' . hash('sha256', $key), 'c+');
        flock($file, LOCK_EX);
        $times = json_decode((string) stream_get_contents($file), true) ?: [];
        $times = array_values(array_filter($times, fn ($t) => $t > time() - $seconds));
        $times[] = time();
        ftruncate($file, 0);
        rewind($file);
        fwrite($file, json_encode($times));
        fclose($file);
        return count($times) <= $max;
    }

    public static function clear(string $key): void
    {
        @unlink(BASE_PATH . '/storage/throttle/' . hash('sha256', $key));
    }
}