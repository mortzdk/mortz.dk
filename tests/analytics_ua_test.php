<?php
declare(strict_types=1);

require __DIR__ . '/../src/analytics/ua.php';

$chrome = parse_user_agent('Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36');
assert($chrome['browser'] === 'Chrome' && $chrome['os'] === 'Windows' && $chrome['device_type'] === 'desktop');

$mobileSafari = parse_user_agent('Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.0 Mobile/15E148 Safari/604.1');
assert($mobileSafari['browser'] === 'Safari' && $mobileSafari['os'] === 'iOS' && $mobileSafari['device_type'] === 'mobile');

$firefox = parse_user_agent('Mozilla/5.0 (X11; Linux x86_64; rv:132.0) Gecko/20100101 Firefox/132.0');
assert($firefox['browser'] === 'Firefox' && $firefox['os'] === 'Linux');

$bot = parse_user_agent('Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)');
assert($bot['device_type'] === 'bot');

$garbage = parse_user_agent('');
assert($garbage['browser'] === 'unknown' && $garbage['device_type'] === 'unknown');

echo "analytics_ua_test: all assertions passed\n";
