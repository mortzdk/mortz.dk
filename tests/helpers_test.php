<?php
require __DIR__ . '/../src/view/helpers.php';

$now2030 = new DateTimeImmutable('2030-06-01');
assert(experience_years($now2030) === 14); // 2030 - 2016
assert(copyright_year($now2030) === 2030);

assert(h('<script>') === '&lt;script&gt;');

// last_deployed_date: missing file
assert(last_deployed_date('/nonexistent/path') === 'unknown');
// last_deployed_date: present file
file_put_contents('/tmp/test-last-deployed.txt', "2026-12-04T10:00:00Z\n");
assert(last_deployed_date('/tmp/test-last-deployed.txt') === '2026-12-04T10:00:00Z');
unlink('/tmp/test-last-deployed.txt');

// homelab_uptime_text: fake /proc/uptime-style file with 2 days 3 hours of seconds
file_put_contents('/tmp/test-uptime', "183600.00 500.00\n");
assert(homelab_uptime_text('/tmp/test-uptime') === 'mail.mortz.dk — up 2 days');
unlink('/tmp/test-uptime');
assert(homelab_uptime_text('/nonexistent/uptime') === 'mail.mortz.dk — uptime unavailable');

// homelab_fuzzer_status: injected lookup simulates pgrep -af output
assert(homelab_fuzzer_status(fn () => '') === 'fuzzer — idle');
assert(homelab_fuzzer_status(fn () => "   \n") === 'fuzzer — idle');
assert(homelab_fuzzer_status(
    fn () => "49971 /home/morten/onion-fuzz/bin/fuzz_config -max_total_time=3600 -rss_limit_mb=400\n"
) === 'running fuzzer: config');
assert(homelab_fuzzer_status(
    fn () => "123 /home/morten/onion-fuzz/bin/fuzz_proxy_stream -timeout=30\n456 /home/morten/onion-fuzz/bin/fuzz_config\n"
) === 'running fuzzer: proxy_stream');
assert(homelab_fuzzer_status(fn () => "99999 /usr/bin/something-else\n") === 'fuzzer — idle');

echo "helpers_test: all assertions passed\n";
