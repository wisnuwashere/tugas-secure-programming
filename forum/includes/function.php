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
function getUserPostCount(PDO $pdo, int $userId): int
{
    if ($userId <= 0) {
        return 0;
    }

    $stmt = $pdo->prepare(
        'SELECT COUNT(p.id) AS total_posts
         FROM `users` u
         LEFT JOIN `posts` p ON p.user_id = u.id
         WHERE u.id = ?
         GROUP BY u.id
         LIMIT 1'
    );
    $stmt->execute([$userId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    return $row ? (int) $row['total_posts'] : 0;
}