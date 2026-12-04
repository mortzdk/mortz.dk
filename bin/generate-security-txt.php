<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/view/security_txt.php';

echo security_txt(new DateTimeImmutable());
