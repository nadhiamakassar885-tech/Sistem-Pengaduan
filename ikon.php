<?php

function tile(string $icon, string $tone = 'green', string $size = ''): string
{
    $icons = [
        'leaf' => '<path d="M18 3C10 3 5 6.5 5 12a5 5 0 0 0 5 5c5.5 0 9-5 8-14Z"/><path d="M4 20c2-5 5-8 10-11"/>',
        'gear' => '<path d="M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"/><path d="m19.4 15 .1.1a1.7 1.7 0 0 1-2.4 2.4l-.1-.1a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 0 1-3.4 0v-.2a1.7 1.7 0 0 0-2.9-1.2l-.1.1a1.7 1.7 0 0 1-2.4-2.4l.1-.1A1.7 1.7 0 0 0 4.2 12h-.2a1.7 1.7 0 0 1 0-3.4h.2a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a1.7 1.7 0 0 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2v-.2a1.7 1.7 0 0 1 3.4 0v.2a1.7 1.7 0 0 0 2.9 1.2l.1-.1a1.7 1.7 0 0 1 2.4 2.4l-.1.1A1.7 1.7 0 0 0 20.6 9h.2a1.7 1.7 0 0 1 0 3.4h-.2a1.7 1.7 0 0 0-1.2 2.6Z"/>',
        'doc' => '<path d="M7 3h7l4 4v14H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path d="M14 3v5h5M9 12h6M9 16h6"/>',
        'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'pen' => '<path d="m4 16-.8 4 4-.8L19 7.4 15.6 4 4 16Z"/><path d="m13.8 5.8 3.4 3.4"/>',
        'shield' => '<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/>',
        'pin' => '<path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
        'trash' => '<path d="M4 7h16M10 11v6M14 11v6M5 7l1 14h12l1-14M9 7V4h6v3"/>',
        'water' => '<path d="M12 3s7 8 7 12a7 7 0 0 1-14 0c0-4 7-12 7-12Z"/><path d="M9 16a3 3 0 0 0 3 2"/>',
        'road' => '<path d="M8 3 5 21M16 3l3 18M12 5v3m0 4v3m0 4v2"/>',
        'light' => '<path d="M9 18h6M10 22h4M8.5 14.5a7 7 0 1 1 7 0c-.8.6-1.2 1.3-1.4 2.5H9.9c-.2-1.2-.6-1.9-1.4-2.5Z"/>',
    ];
    $tones = ['green', 'blue', 'amber', 'slate', 'rose', 'teal'];
    $sizes = ['lg', 'sm', 'xs'];

    $icon = isset($icons[$icon]) ? $icons[$icon] : $icons['doc'];
    $tone = in_array($tone, $tones, true) ? $tone : 'green';
    $size = in_array($size, $sizes, true) ? ' ' . $size : '';

    return '<span class="ico3d tone-' . $tone . $size . '" aria-hidden="true">'
        . '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">'
        . $icon
        . '</svg></span>';
}

function kategori_visual(string $nama): array
{
    $nama = mb_strtolower($nama);

    if (str_contains($nama, 'sampah')) {
        return ['trash', 'green'];
    }
    if (str_contains($nama, 'saluran') || str_contains($nama, 'air') || str_contains($nama, 'banjir')) {
        return ['water', 'blue'];
    }
    if (str_contains($nama, 'jalan') || str_contains($nama, 'fasilitas')) {
        return ['road', 'slate'];
    }
    if (str_contains($nama, 'lampu')) {
        return ['light', 'amber'];
    }
    if (str_contains($nama, 'kebersihan') || str_contains($nama, 'lingkungan')) {
        return ['leaf', 'teal'];
    }

    return ['pin', 'rose'];
}
