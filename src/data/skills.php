<?php
declare(strict_types=1);

function skills(): array {
    return ['PHP','Go','C','Nginx','Vim','SQL','Redis','Bash','Linux','Windows','C++','Rust','JavaScript','HTML','CSS','XML','XSLT','AI'];
}

function skill_notes(): array {
    return [
        ['name' => 'PHP', 'comment' => "Been writing PHP since primary school, and I'm still using it actively at work.", 'links' => []],
        ['name' => 'Go', 'comment' => "Been writing Go since the start of university, and I love it. Rhizo is a fully decentralized, asynchronous, peer-to-peer (P2P) file synchronization protocol I built in Go (currently private, will be made public at some point) — it started out solely built by me, and is now being built with AI assistance.", 'links' => [['label' => 'Rhizo', 'url' => 'https://github.com/mortzdk/rhizo']]],
        ['name' => 'C', 'comment' => "Been writing C since the start of university too — I love it. I built my WebSocket server as a project to learn C back then, and I've kept maintaining it through several iterations since. Onion — a multi-layer load balancer — is also a C project of mine (currently private, will be made public at some point); it started out purely hand-written by me, but has since become AI-assisted.", 'links' => [['label' => 'Websocket', 'url' => 'https://github.com/mortzdk/Websocket'], ['label' => 'Onion', 'url' => 'https://github.com/mortzdk/onion']]],
        ['name' => 'Nginx', 'comment' => 'At work and personally I use NGINX as a web server and load balancer.', 'links' => []],
        ['name' => 'Vim', 'comment' => 'My default editor is Vim, and I absolutely love it — I love that all my work, on and off servers, can be done using Vim.', 'links' => []],
        ['name' => 'SQL', 'comment' => 'Been using MySQL/MariaDB for as long as I can remember, and at work we also use ClickHouse, Postgres and FirebirdSQL.', 'links' => []],
        ['name' => 'Redis', 'comment' => 'At work we use Redis to keep our webservers stateless, so session/state lives in Redis instead of on any individual instance — makes horizontal scaling and deploys much simpler.', 'links' => []],
        ['name' => 'Linux', 'comment' => 'Been using Linux as my default operating system since the start of university.', 'links' => []],
        ['name' => 'Windows', 'comment' => 'I maintain a fair share of Windows servers at work.', 'links' => []],
        ['name' => 'C++', 'comment' => "Only touched it with a small project that hasn't been published on GitHub.", 'links' => []],
        ['name' => 'Rust', 'comment' => "Only touched it with a small project that hasn't been published on GitHub.", 'links' => []],
        ['name' => 'JavaScript', 'comment' => "Had a soft spot for JavaScript for a long time, though I've since moved on to more backend-oriented programming. Before the React era I had a couple of libraries polyfilling behaviour across different browsers:", 'links' => [['label' => 'JsCache', 'url' => 'https://github.com/mortzdk/jsCache'], ['label' => 'localStorage', 'url' => 'https://github.com/mortzdk/localStorage']]],
        ['name' => 'Web development (HTML, CSS, XML, XSLT)', 'comment' => "Part of my repertoire since primary school — I've used it both at work and on spare-time projects.", 'links' => []],
        ['name' => 'AI', 'comment' => 'Currently a frequent user of Claude, Gemini and Mistral.', 'links' => []],
    ];
}
