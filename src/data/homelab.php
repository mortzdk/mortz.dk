<?php
declare(strict_types=1);

function homelab(): array {
    return [
        ['title' => 'This website', 'desc' => 'Hand-rolled PHP and nginx, no framework, self-hosted analytics, deployed with a plain git pull.', 'links' => [['label' => 'Source', 'url' => 'https://github.com/mortzdk/mortz.dk']]],
        ['title' => 'Self-hosted mail server', 'desc' => 'Postfix, Dovecot, PostfixAdmin and SpamAssassin, hardened with fail2ban and nftables, monitored with a daily report email.', 'links' => []],
        ['title' => 'Onion project fuzzer', 'desc' => 'A dedicated fuzzing setup built to find bugs in Onion, my multi-layer load balancer written in C.', 'links' => [['label' => 'Onion', 'url' => 'https://github.com/mortzdk/onion']]],
        ['title' => 'Raspberry Pi VPN', 'desc' => 'A Raspberry Pi running WireGuard so I can reach my home network from anywhere.', 'links' => []],
    ];
}
