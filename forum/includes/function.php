<?php

function e(?string $string): string {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

function format_greentext(?string $text): string {
    if ($text === null || $text === '') {
        return '';
    }

    $escaped = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');

    $formatted = preg_replace('/^(\s*&gt;[^\r\n]*)/m', '<span class="greentext">$1</span>', $escaped);

    return nl2br($formatted);
}

/**
 * Validate username presence and character length against the users.username limit.
 */
function validate_username(string $username, int $min = 3, int $max = 50): ?string {
    if ($username === '') {
        return 'Username must be filled.';
    }

    $length = function_exists('mb_strlen') ? mb_strlen($username, 'UTF-8') : strlen($username);

    if ($length < $min) {
        return "Username must be at least {$min} characters long.";
    }

    if ($length > $max) {
        return "Username must not exceed {$max} characters.";
    }

    return null;
}
