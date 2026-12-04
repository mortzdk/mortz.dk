<?php
declare(strict_types=1);

// Regenerates public/cv.txt from the same data the page itself renders from.
// Run on every deploy (see bin/record-deploy.sh) so the static file never drifts
// from src/data/cv.php and src/data/skills.php.

require __DIR__ . '/../src/view/cv_text.php';
require __DIR__ . '/../src/data/cv.php';
require __DIR__ . '/../src/data/skills.php';

echo cv_text(cv_early(), cv_rest(), skills());
