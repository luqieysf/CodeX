<?php

return [
    // Lets visitors step into a made-up team without an account.
    'demo' => (bool) env('DEMO', false),

    // The port browsers use for live updates. Empty means the same port as the site.
    'live_port' => env('LIVE_PORT'),

    'specialties' => ['developer', 'designer', 'planner', 'researcher', 'tester', 'organiser'],
];
