<?php

namespace App\Support;

/**
 * Videos externos (YouTube, incluidos Shorts, y Vimeo) cargados por enlace.
 */
class Video
{
    public static function youtubeId(?string $url): ?string
    {
        if (blank($url)) {
            return null;
        }

        $pattern = '~(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~';

        return preg_match($pattern, $url, $m) ? $m[1] : null;
    }

    public static function vimeoId(?string $url): ?string
    {
        return ($url && preg_match('~vimeo\.com/(?:video/)?(\d+)~', $url, $m)) ? $m[1] : null;
    }

    public static function isSupported(?string $url): bool
    {
        return self::youtubeId($url) !== null || self::vimeoId($url) !== null;
    }

    /** URL de embed con privacidad reforzada (youtube-nocookie). */
    public static function embedUrl(?string $url, bool $autoplay = false, bool $background = false): ?string
    {
        if ($id = self::youtubeId($url)) {
            $params = ['rel' => 0, 'modestbranding' => 1, 'playsinline' => 1];
            if ($autoplay || $background) {
                $params += ['autoplay' => 1, 'mute' => 1];
            }
            if ($background) {
                $params += ['controls' => 0, 'loop' => 1, 'playlist' => $id, 'disablekb' => 1, 'iv_load_policy' => 3];
            }

            return "https://www.youtube-nocookie.com/embed/{$id}?" . http_build_query($params);
        }

        if ($id = self::vimeoId($url)) {
            $params = $background ? ['background' => 1, 'autoplay' => 1, 'loop' => 1, 'muted' => 1] : ['dnt' => 1, 'autoplay' => $autoplay ? 1 : 0];

            return "https://player.vimeo.com/video/{$id}?" . http_build_query($params);
        }

        return null;
    }

    public static function thumbnail(?string $url): ?string
    {
        if ($id = self::youtubeId($url)) {
            return "https://i.ytimg.com/vi/{$id}/hqdefault.jpg";
        }

        return null;
    }
}
