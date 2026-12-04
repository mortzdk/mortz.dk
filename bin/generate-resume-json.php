<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/view/resume_json.php';
require_once __DIR__ . '/../src/view/helpers.php';
require_once __DIR__ . '/../src/data/cv.php';
require_once __DIR__ . '/../src/data/skills.php';

echo resume_json(cv_early(), cv_rest(), skills(), experience_years());
