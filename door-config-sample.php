<?php
// Copy to sovereign-config.php OUTSIDE your web root. Never commit the real one.
return [
    'api_key' => 'PASTE_YOUR_OPENROUTER_KEY_HERE',
    'salt' => 'change-this-random-salt',
    // sha256 of salt + your password:
    'password_hash' => 'PUT_SHA256_HEX_HERE',
];
// Optional free-provider keys. Add any of these to the config array and the
// door tries them first (fast, separate free quotas), OpenRouter as fallback:
// 'groq_key' => '',      // console.groq.com, free
// 'cerebras_key' => '',  // cloud.cerebras.ai, free
// 'gemini_key' => '',    // aistudio.google.com, free
