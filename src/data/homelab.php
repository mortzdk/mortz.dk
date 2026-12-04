<?php
declare(strict_types=1);

function homelab(): array {
    return [
        ['title' => 'Self-hosted mail server', 'desc' => 'Postfix, Dovecot, PostfixAdmin and SpamAssassin, hardened with fail2ban and nftables, monitored with a daily report email.'],
        ['title' => 'Onion project fuzzer', 'desc' => 'A dedicated fuzzing setup built to find bugs in Onion, my multi-layer load balancer written in C.'],
    ];
}
