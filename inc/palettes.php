<?php
/**
 * Paletas de cores do tema.
 *
 * Mesmo catálogo usado no tema Drupal fflch/fflch-theme, para que sites
 * WordPress e Drupal da FFLCH possam compartilhar a mesma identidade.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Catálogo de paletas pré-definidas.
 *
 * @return array<string, array{name:string, primary:string, primary_dark:string, primary_light:string, accent:string, accent_hover:string}>
 */
function wp_fflch_theme_palettes()
{
    return array(
        'default'   => array('name' => __('Azul Tradicional', 'wp-fflch-theme'),     'primary' => '#273e74', 'primary_dark' => '#1a2b52', 'primary_light' => '#3b589b', 'accent' => '#de9c16', 'accent_hover' => '#ab7811'),
        'marinho'   => array('name' => __('Azul Marinho Noturno', 'wp-fflch-theme'), 'primary' => '#0f3b60', 'primary_dark' => '#09263e', 'primary_light' => '#17578c', 'accent' => '#e5a823', 'accent_hover' => '#b88214'),
        'petroleo'  => array('name' => __('Petróleo / Oceano', 'wp-fflch-theme'),    'primary' => '#164e63', 'primary_dark' => '#0e3847', 'primary_light' => '#0891b2', 'accent' => '#38bdf8', 'accent_hover' => '#0284c7'),
        'verde'     => array('name' => __('Verde Floresta', 'wp-fflch-theme'),       'primary' => '#1b5e3a', 'primary_dark' => '#114227', 'primary_light' => '#258251', 'accent' => '#d4a017', 'accent_hover' => '#b0800e'),
        'esmeralda' => array('name' => __('Esmeralda / Menta', 'wp-fflch-theme'),    'primary' => '#065f46', 'primary_dark' => '#044432', 'primary_light' => '#059669', 'accent' => '#10b981', 'accent_hover' => '#047857'),
        'vinho'     => array('name' => __('Vinho / Rubi', 'wp-fflch-theme'),         'primary' => '#7a1b2e', 'primary_dark' => '#56101e', 'primary_light' => '#9e263d', 'accent' => '#c9933b', 'accent_hover' => '#a67425'),
        'coral'     => array('name' => __('Coral / Pôr do Sol', 'wp-fflch-theme'),   'primary' => '#9f1239', 'primary_dark' => '#700c28', 'primary_light' => '#be123c', 'accent' => '#fb923c', 'accent_hover' => '#f97316'),
        'terracota' => array('name' => __('Terracota / Argila', 'wp-fflch-theme'),   'primary' => '#8b3a2b', 'primary_dark' => '#66271c', 'primary_light' => '#b04c3a', 'accent' => '#df9c34', 'accent_hover' => '#b87a20'),
        'ocre'      => array('name' => __('Mostarda / Ocre', 'wp-fflch-theme'),      'primary' => '#854d0e', 'primary_dark' => '#603507', 'primary_light' => '#a16207', 'accent' => '#f59e0b', 'accent_hover' => '#d97706'),
        'cafe'      => array('name' => __('Café / Mogno', 'wp-fflch-theme'),         'primary' => '#4a2c2a', 'primary_dark' => '#321d1b', 'primary_light' => '#633b38', 'accent' => '#d97706', 'accent_hover' => '#b45309'),
        'roxo'      => array('name' => __('Roxo Acadêmico', 'wp-fflch-theme'),       'primary' => '#4c2882', 'primary_dark' => '#331959', 'primary_light' => '#6639aa', 'accent' => '#eab308', 'accent_hover' => '#ca8a04'),
        'grafite'   => array('name' => __('Grafite / Slate', 'wp-fflch-theme'),      'primary' => '#334155', 'primary_dark' => '#1e293b', 'primary_light' => '#475569', 'accent' => '#0284c7', 'accent_hover' => '#0369a1'),
    );
}

/**
 * Converte "#rrggbb" (ou "#rgb") em array [r, g, b].
 */
function wp_fflch_theme_hex_to_rgb($hex)
{
    $hex = ltrim((string) $hex, '#');
    if (strlen($hex) === 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    if (!preg_match('/^[0-9a-fA-F]{6}$/', $hex)) {
        return array(39, 62, 116);
    }
    return array(hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2)));
}

/**
 * Mistura uma cor com preto (amount < 0) ou branco (amount > 0).
 */
function wp_fflch_theme_shade($hex, $amount)
{
    $rgb    = wp_fflch_theme_hex_to_rgb($hex);
    $target = $amount < 0 ? 0 : 255;
    $amount = abs($amount);
    $out    = '#';
    foreach ($rgb as $c) {
        $out .= str_pad(dechex((int) round($c + ($target - $c) * $amount)), 2, '0', STR_PAD_LEFT);
    }
    return $out;
}

/**
 * Paleta ativa (já resolvida, incluindo a personalizada).
 */
function wp_fflch_theme_active_colors()
{
    $palettes = wp_fflch_theme_palettes();
    $slug     = get_theme_mod('fflch_palette', 'default');

    if ('custom' === $slug) {
        $primary = sanitize_hex_color(get_theme_mod('fflch_custom_primary', '#273e74')) ?: '#273e74';
        $accent  = sanitize_hex_color(get_theme_mod('fflch_custom_accent', '#de9c16')) ?: '#de9c16';
        return array(
            'name'          => __('Personalizada', 'wp-fflch-theme'),
            'primary'       => $primary,
            'primary_dark'  => wp_fflch_theme_shade($primary, -0.32),
            'primary_light' => wp_fflch_theme_shade($primary, 0.18),
            'accent'        => $accent,
            'accent_hover'  => wp_fflch_theme_shade($accent, -0.2),
        );
    }

    return isset($palettes[$slug]) ? $palettes[$slug] : $palettes['default'];
}

/**
 * Bloco CSS com as variáveis da paleta ativa.
 */
function wp_fflch_theme_palette_css($colors)
{
    $rgb    = implode(', ', wp_fflch_theme_hex_to_rgb($colors['primary']));
    $subtle = wp_fflch_theme_shade($colors['primary'], 0.92);

    return ':root{'
        . '--fflch-primary:' . $colors['primary'] . ';'
        . '--fflch-primary-dark:' . $colors['primary_dark'] . ';'
        . '--fflch-primary-light:' . $colors['primary_light'] . ';'
        . '--fflch-primary-subtle:' . $subtle . ';'
        . '--fflch-primary-rgb:' . $rgb . ';'
        . '--fflch-accent:' . $colors['accent'] . ';'
        . '--fflch-accent-hover:' . $colors['accent_hover'] . ';'
        . '}';
}

/**
 * Injeta as variáveis no <head>, depois da folha de estilo principal.
 */
function wp_fflch_theme_print_palette_css()
{
    wp_add_inline_style('wp-fflch-style', wp_fflch_theme_palette_css(wp_fflch_theme_active_colors()));
}
add_action('wp_enqueue_scripts', 'wp_fflch_theme_print_palette_css', 20);

/**
 * Classes no <body> para paleta e layout.
 */
function wp_fflch_theme_palette_body_class($classes)
{
    $classes[] = 'fflch-palette-' . sanitize_html_class(get_theme_mod('fflch_palette', 'default'));
    $classes[] = 'fflch-layout-' . sanitize_html_class(get_theme_mod('fflch_layout', 'fluid'));
    if (get_theme_mod('fflch_logo_tint', true)) {
        $classes[] = 'fflch-logo-tinted';
    }
    return $classes;
}
add_filter('body_class', 'wp_fflch_theme_palette_body_class');

/**
 * Cores da paleta disponíveis no editor de blocos.
 */
function wp_fflch_theme_editor_palette()
{
    $c = wp_fflch_theme_active_colors();
    add_theme_support('editor-color-palette', array(
        array('name' => __('Primária', 'wp-fflch-theme'),        'slug' => 'fflch-primary',      'color' => $c['primary']),
        array('name' => __('Primária escura', 'wp-fflch-theme'), 'slug' => 'fflch-primary-dark', 'color' => $c['primary_dark']),
        array('name' => __('Destaque', 'wp-fflch-theme'),        'slug' => 'fflch-accent',       'color' => $c['accent']),
        array('name' => __('Texto', 'wp-fflch-theme'),           'slug' => 'fflch-text',         'color' => '#1e293b'),
        array('name' => __('Fundo suave', 'wp-fflch-theme'),     'slug' => 'fflch-subtle',       'color' => '#f1f5f9'),
        array('name' => __('Branco', 'wp-fflch-theme'),          'slug' => 'white',              'color' => '#ffffff'),
    ));
}
add_action('after_setup_theme', 'wp_fflch_theme_editor_palette', 20);
