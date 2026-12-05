<?php
/**
 * Bootstrap themes of the control panel (area "admin") and of the home pages (area "home").
 *
 * A theme is a folder css/themes/<area>/bs3/<scheme>[-<name>]/ with custom.css, loaded on top
 * of the untouched Bootstrap original of its scheme. The scheme (light or dark) is the start of
 * the folder name. Without a folder the old 3rdparty/bootstrap/css files are used.
 */

/**
 * Theme folders of an area
 *
 * @param string $area admin or home
 * @return array id => array('id' => ..., 'scheme' => light|dark, 'css' => list of URLs)
 */
function mjThemeFolders($area)
{
    static $cache = array();
    if (isset($cache[$area])) {
        return $cache[$area];
    }
    $originals = array(
        'admin' => array(
            'light' => '3rdparty/bootstrap/css/bootstrap-3.4.1.min.css',
            'dark' => '3rdparty/bootstrap/css/darkly.css',
        ),
        'home' => array(
            'light' => '3rdparty/bootstrap/css/bootstrap-3.4.1.min.css',
            'dark' => '3rdparty/bootstrap/css/darkly-3.3.2.min.css',
        ),
    );
    $themes = array();
    $dirs = isset($originals[$area]) ? glob(ROOT . 'css/themes/' . $area . '/bs3/*', GLOB_ONLYDIR) : false;
    if ($dirs) {
        sort($dirs);
        foreach ($dirs as $dir) {
            $id = basename($dir);
            // the folder name is the theme id: it is also checked against this list when it comes from a cookie
            if (!preg_match('/^(light|dark)(-[a-z0-9_]+)?$/', $id, $m)) {
                continue;
            }
            $base = $originals[$area][$m[1]];
            $custom = 'css/themes/' . $area . '/bs3/' . $id . '/custom.css';
            if (!is_file(ROOT . $base) || !is_file(ROOT . $custom)) {
                continue;
            }
            $themes[$id] = array(
                'id' => $id,
                'scheme' => $m[1],
                'css' => array(
                    ROOTHTML . $base . '?v=' . filemtime(ROOT . $base),
                    ROOTHTML . $custom . '?v=' . filemtime(ROOT . $custom),
                ),
            );
        }
    }
    $cache[$area] = $themes;
    return $themes;
}

/**
 * Theme of the scheme for this request: the variant remembered for the scheme or its base theme
 *
 * @param string $area admin or home
 * @param string $scheme light or dark
 * @return string theme id, empty if there is no theme folder for the scheme
 */
function mjThemeId($area, $scheme)
{
    $themes = mjThemeFolders($area);
    if ($area == 'admin') {
        // the panel switch remembers a variant per scheme, so Auto keeps both of them
        $cookie = 'panel_theme_' . $scheme;
        $id = isset($_COOKIE[$cookie]) && is_string($_COOKIE[$cookie]) ? $_COOKIE[$cookie] : '';
        if ($id !== '' && isset($themes[$id]) && $themes[$id]['scheme'] === $scheme) {
            return $id;
        }
    }
    return isset($themes[$scheme]) ? $scheme : '';
}

/**
 * Stylesheets of the theme: Bootstrap original first, then the theme files
 *
 * @param string $area admin or home
 * @param string $scheme light or dark, MJ_THEME by default
 * @return array list of URLs
 */
function mjThemeCss($area, $scheme = null)
{
    if ($scheme === null) {
        $scheme = defined('MJ_THEME') ? MJ_THEME : 'light';
    }
    $scheme = $scheme === 'dark' ? 'dark' : 'light';
    $themes = mjThemeFolders($area);
    $id = mjThemeId($area, $scheme);
    if ($id !== '') {
        return $themes[$id]['css'];
    }
    return array(ROOTHTML . '3rdparty/bootstrap/css/' . mjThemeLegacyFile($area, $scheme));
}

/**
 * Old single-file theme, used while the scheme has no theme folder
 */
function mjThemeLegacyFile($area, $scheme)
{
    if ($scheme === 'dark') {
        return $area == 'home' ? 'bootstrap_dark.min.css' : 'bootstrap_dark_admin.css';
    }
    return 'bootstrap.min.css';
}

/**
 * <link> tags of the theme. All of them carry data-mj-theme="<area>" for the live switch;
 * the first one keeps id="theme" in the panel for scripts that look for link#theme.
 */
function mjThemeLinks($area, $scheme = null)
{
    $html = '';
    foreach (mjThemeCss($area, $scheme) as $i => $url) {
        $html .= '<link rel="stylesheet"' . ($i == 0 && $area == 'admin' ? ' id="theme"' : '')
            . ' data-mj-theme="' . htmlspecialchars($area, ENT_QUOTES) . '"'
            . ' href="' . htmlspecialchars($url, ENT_QUOTES) . '" type="text/css">';
    }
    return $html;
}

/**
 * Themes of an area for the switch in the browser: id => array('scheme' => ..., 'css' => [...]).
 * Both schemes are always present, with the old file when a scheme has no folder.
 */
function mjThemesJson($area)
{
    $list = array();
    foreach (mjThemeFolders($area) as $id => $theme) {
        $list[$id] = array('scheme' => $theme['scheme'], 'css' => $theme['css']);
    }
    foreach (array('light', 'dark') as $scheme) {
        if (!isset($list[$scheme])) {
            $list[$scheme] = array('scheme' => $scheme, 'css' => array(ROOTHTML . '3rdparty/bootstrap/css/' . mjThemeLegacyFile($area, $scheme)));
        }
    }
    // the JSON goes into a template: no characters the template engine or HTML would parse
    return json_encode($list, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
}
