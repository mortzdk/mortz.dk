<?php
declare(strict_types=1);

// Heuristic user-agent classifier. Order matters: bots first, Edge/Opera before Chrome,
// iOS before macOS, Android before Linux.
function parse_user_agent(string $ua): array {
    $ua = substr($ua, 0, 512);

    $browser = 'unknown';
    $browserVersion = '';
    $browsers = [
        ['Edge', '/(?:Edg|EdgA|EdgiOS)\/(\d+(?:\.\d+)*)/'],
        ['Opera', '/OPR\/(\d+(?:\.\d+)*)/'],
        ['Firefox', '/(?:Firefox|FxiOS)\/(\d+(?:\.\d+)*)/'],
        ['Chrome', '/(?:Chrome|CriOS)\/(\d+(?:\.\d+)*)/'],
        ['Safari', '/Version\/(\d+(?:\.\d+)*).*Safari\//'],
    ];
    foreach ($browsers as [$name, $pattern]) {
        if (preg_match($pattern, $ua, $m) === 1) {
            $browser = $name;
            $browserVersion = (string) $m[1];
            break;
        }
    }

    $os = 'unknown';
    $osNames = [
        ['iOS', '/iPhone|iPad|iPod/'],
        ['Android', '/Android/'],
        ['Windows', '/Windows/'],
        ['macOS', '/Mac OS X|Macintosh/'],
        ['ChromeOS', '/CrOS/'],
        ['Linux', '/Linux|X11/'],
    ];
    foreach ($osNames as [$name, $pattern]) {
        if (preg_match($pattern, $ua) === 1) {
            $os = $name;
            break;
        }
    }

    if (preg_match('/bot|crawl|spider/i', $ua) === 1) {
        $deviceType = 'bot';
    } elseif (preg_match('/iPad|Tablet/', $ua) === 1 || ($os === 'Android' && preg_match('/Mobile/', $ua) !== 1)) {
        $deviceType = 'tablet';
    } elseif (preg_match('/iPhone|iPod|Mobile|Android/', $ua) === 1) {
        $deviceType = 'mobile';
    } elseif (in_array($os, ['Windows', 'macOS', 'ChromeOS', 'Linux'], true)) {
        $deviceType = 'desktop';
    } else {
        $deviceType = 'unknown';
    }

    return [
        'browser' => $browser,
        'browser_version' => $browserVersion,
        'os' => $os,
        'device_type' => $deviceType,
    ];
}
