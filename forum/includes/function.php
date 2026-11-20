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
