<?php
/**
 * icons.php — inline SVG icon helper.
 * Usage: echo icon('phone', 'class-name');
 */
function icon($name, $class = '') {
    $cls = $class ? ' class="' . htmlspecialchars($class, ENT_QUOTES) . '"' : '';
    $svg = [

    /* ---- UI / contact (stroke) ---- */
    'phone'   => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/>',
    'mail'    => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/>',
    'pin'     => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
    'clock'   => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
    'whatsapp'=> '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
    'arrow'   => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
    'arrow-l' => '<path d="M19 12H5"/><path d="m12 19-7-7 7-7"/>',
    'check'   => '<path d="M20 6 9 17l-5-5"/>',
    'menu'    => '<path d="M4 6h16M4 12h16M4 18h16"/>',
    'close'   => '<path d="M18 6 6 18M6 6l12 12"/>',
    'chevron' => '<path d="m9 18 6-6-6-6"/>',
    'globe'   => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
    'send'    => '<path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/>',
    'download'=> '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>',

    /* ---- feature / value pillars ---- */
    'shield'  => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
    'bolt'    => '<path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/>',
    'badge'   => '<path d="M12 15a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/><path d="M8.5 13.5 7 22l5-3 5 3-1.5-8.5"/>',
    'leaf'    => '<path d="M11 20A7 7 0 0 1 4 13c0-6 8-9 16-9 0 8-3 16-9 16-3 0-5-2-5-5 0-4 6-7 11-8"/>',

    /* ---- product category icons ---- */
    'submersible' => '<circle cx="12" cy="12" r="9"/><path d="M3 14c2 0 2 1.5 4 1.5S9 14 11 14s2 1.5 4 1.5 2-1.5 4-1.5"/><path d="M12 7v4"/>',
    'appliance'   => '<rect x="4" y="2" width="16" height="20" rx="2"/><circle cx="12" cy="13" r="5"/><path d="M8 6h.01M12 6h.01"/>',
    'factory'     => '<path d="M2 20h20"/><path d="M4 20V9l5 4V9l5 4V9l5 4v7"/><path d="M4 9V5h2v4"/>',
    'wire'        => '<path d="M4 7c4 0 4 10 8 10s4-10 8-10"/><circle cx="4" cy="7" r="1.6"/><circle cx="20" cy="7" r="1.6"/>',
    'cable'       => '<path d="M3 12h6a3 3 0 0 0 3-3V3"/><path d="M21 12h-6a3 3 0 0 0-3 3v6"/><circle cx="3" cy="12" r="1.5"/><circle cx="21" cy="12" r="1.5"/>',
    'copper'      => '<circle cx="12" cy="12" r="9.2"/><circle cx="12" cy="12" r="2"/><circle cx="12" cy="7.7" r="2"/><circle cx="12" cy="16.3" r="2"/><circle cx="8.3" cy="9.85" r="2"/><circle cx="15.7" cy="9.85" r="2"/><circle cx="8.3" cy="14.15" r="2"/><circle cx="15.7" cy="14.15" r="2"/>',

    /* ---- social (filled) ---- */
    'facebook'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
    'instagram' => '<rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><path d="M17.5 6.5h.01"/>',
    'twitter'   => '<path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>',
    'linkedin'  => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"/><rect x="2" y="9" width="4" height="12"/><circle cx="4" cy="4" r="2"/>',

    ];

    $body = $svg[$name] ?? '';
    // social icons are filled, the rest are stroked
    $filled = in_array($name, ['facebook','instagram','twitter','linkedin','bolt'], true);
    if ($filled) {
        return '<svg' . $cls . ' viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">' . $body . '</svg>';
    }
    return '<svg' . $cls . ' viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">' . $body . '</svg>';
}
