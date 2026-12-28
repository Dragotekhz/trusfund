<?php
declare(strict_types=1);

use App\Database;

function available_languages(): array
{
    return [
        'fr' => ['name' => 'French', 'native' => 'Français', 'short' => 'FR', 'dir' => 'ltr'],
        'en' => ['name' => 'English', 'native' => 'English', 'short' => 'EN', 'dir' => 'ltr'],
        'es' => ['name' => 'Spanish', 'native' => 'Español', 'short' => 'ES', 'dir' => 'ltr'],
        'pt' => ['name' => 'Portuguese', 'native' => 'Português', 'short' => 'PT', 'dir' => 'ltr'],
        'de' => ['name' => 'German', 'native' => 'Deutsch', 'short' => 'DE', 'dir' => 'ltr'],
        'it' => ['name' => 'Italian', 'native' => 'Italiano', 'short' => 'IT', 'dir' => 'ltr'],
        'nl' => ['name' => 'Dutch', 'native' => 'Nederlands', 'short' => 'NL', 'dir' => 'ltr'],
        'ar' => ['name' => 'Arabic', 'native' => 'العربية', 'short' => 'AR', 'dir' => 'rtl'],
    ];
}

function detect_browser_lang(): ?string
{
    $header = strtolower((string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''));
    if ($header === '') {
        return null;
    }
    $supported = available_languages();
    $parts = explode(',', $header);
    foreach ($parts as $part) {
        $langTag = trim(explode(';', $part)[0]);
        $primary = explode('-', $langTag)[0];
        if (isset($supported[$primary])) {
            return $primary;
        }
    }
    return null;
}

function current_lang(): string
{
    $langs = available_languages();

    $sess = $_SESSION['lang'] ?? '';
    if (is_string($sess) && isset($langs[$sess])) {
        return $sess;
    }

    $cookie = $_COOKIE['tfl_lang'] ?? '';
    if (is_string($cookie) && isset($langs[$cookie])) {
        $_SESSION['lang'] = $cookie;
        return $cookie;
    }

    if (!empty($_SESSION['user_id'])) {
        $user = current_user();
        $pref = (string) ($user['preferred_lang'] ?? '');
        if ($pref !== '' && isset($langs[$pref])) {
            $_SESSION['lang'] = $pref;
            return $pref;
        }
    }

    $defaultSetting = (string) setting('default_lang', 'auto');
    if ($defaultSetting !== 'auto' && isset($langs[$defaultSetting])) {
        return $defaultSetting;
    }

    return detect_browser_lang() ?? 'en';
}

function lang_dir(?string $code = null): string
{
    $langs = available_languages();
    $code = $code ?? current_lang();
    return $langs[$code]['dir'] ?? 'ltr';
}

function set_current_lang(string $code): bool
{
    $langs = available_languages();
    $code = strtolower(trim($code));
    if (!isset($langs[$code])) {
        return false;
    }
    $_SESSION['lang'] = $code;
    if (!headers_sent()) {
        setcookie('tfl_lang', $code, [
            'expires' => time() + (365 * 86400),
            'path' => '/',
            'samesite' => 'Lax',
            'httponly' => false,
            'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        ]);
    }
    if (!empty($_SESSION['user_id'])) {
        try {
            Database::query('UPDATE users SET preferred_lang = ? WHERE id = ?', [$code, (int) $_SESSION['user_id']]);
        } catch (\Throwable) {
            // Column may not exist yet during early boot
        }
    }
    return true;
}

function load_translations(string $lang): array
{
    static $cache = [];
    if (isset($cache[$lang])) {
        return $cache[$lang];
    }
    $file = __DIR__ . '/../lang/' . basename($lang) . '.php';
    if (is_file($file)) {
        $loaded = require $file;
        $cache[$lang] = is_array($loaded) ? $loaded : [];
    } else {
        $cache[$lang] = [];
    }
    return $cache[$lang];
}

function __(string $text, array $replace = []): string
{
    $lang = current_lang();
    $translated = $text;
    if ($lang !== 'en') {
        $dict = load_translations($lang);
        if (isset($dict[$text]) && $dict[$text] !== '') {
            $translated = $dict[$text];
        }
    }
    if ($replace) {
        foreach ($replace as $k => $v) {
            $translated = str_replace(':' . $k, (string) $v, $translated);
        }
    }
    return $translated;
}

function lang_switcher_html(string $theme = 'dark'): string
{
    $langs = available_languages();
    $cur = current_lang();
    $curInfo = $langs[$cur] ?? $langs['en'];

    $html = '<div class="lang-switcher lang-switcher--' . e($theme) . '" data-lang-switcher>';
    $html .= '<button type="button" class="lang-trigger" data-lang-toggle aria-haspopup="listbox" aria-expanded="false" aria-label="' . e(__('Select language')) . '">';
    $html .= '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>';
    $html .= '<span class="lang-code">' . e($curInfo['short']) . '</span>';
    $html .= '<span class="lang-caret" aria-hidden="true">&#9662;</span>';
    $html .= '</button>';
    $html .= '<div class="lang-menu" role="listbox">';
    foreach ($langs as $code => $info) {
        $active = $code === $cur ? ' active' : '';
        $html .= '<a href="/lang/' . e($code) . '" class="lang-option' . $active . '" role="option" aria-selected="' . ($code === $cur ? 'true' : 'false') . '">';
        $html .= '<span class="lang-badge">' . e($info['short']) . '</span>';
        $html .= '<span class="lang-native">' . e($info['native']) . '</span>';
        $html .= '</a>';
    }
    $html .= '</div></div>';
    return $html;
}
