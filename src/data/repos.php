<?php
declare(strict_types=1);

// Static placeholder. A later task replaces this body to read a live cache; keep the same return shape.
function repos(): array {
    return [
        ['name' => 'Websocket', 'desc' => 'A WebSocket server written in C, built originally to learn the language and maintained through several iterations since.', 'lang' => 'C', 'url' => 'https://github.com/mortzdk/Websocket', 'forkUrl' => 'https://github.com/mortzdk/Websocket/fork'],
        ['name' => 'jsCache', 'desc' => 'A pre-React era JavaScript library polyfilling client-side caching behaviour across browsers.', 'lang' => 'JavaScript', 'url' => 'https://github.com/mortzdk/jsCache', 'forkUrl' => 'https://github.com/mortzdk/jsCache/fork'],
        ['name' => 'localStorage', 'desc' => 'A pre-React era JavaScript library polyfilling localStorage behaviour across browsers.', 'lang' => 'JavaScript', 'url' => 'https://github.com/mortzdk/localStorage', 'forkUrl' => 'https://github.com/mortzdk/localStorage/fork'],
        ['name' => 'heavy-hitters', 'desc' => "Source code accompanying my master's thesis on heavy-hitter algorithms at Aarhus University.", 'lang' => '', 'url' => 'https://github.com/mortzdk/heavy-hitters', 'forkUrl' => 'https://github.com/mortzdk/heavy-hitters/fork'],
    ];
}
