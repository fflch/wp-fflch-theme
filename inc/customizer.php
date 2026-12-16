<?php
/**
 * Opções do Personalizador (Aparência → Personalizar → Aparência FFLCH).
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Controle de paleta: grade de amostras clicáveis.
 */
function wp_fflch_theme_customize_register($wp_customize)
{
    if (!class_exists('WpFFLCH_Palette_Control')) {
        class WpFFLCH_Palette_Control extends WP_Customize_Control
        {
            public $type = 'fflch-palette';

            public function render_content()
            {
                $palettes = wp_fflch_theme_palettes();
                $palettes['custom'] = array(
                    'name'    => __('Personalizada', 'wp-fflch-theme'),
                    'primary' => get_theme_mod('fflch_custom_primary', '#273e74'),
                    'accent'  => get_theme_mod('fflch_custom_accent', '#de9c16'),
                );
                ?>
                <span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
                <?php if ($this->description) : ?>
                    <span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
                <?php endif; ?>
                <div class="fflch-palette-grid">
                    <?php foreach ($palettes as $slug => $p) : ?>
                        <label class="fflch-palette-option" title="<?php echo esc_attr($p['name']); ?>">
                            <input type="radio" name="<?php echo esc_attr('_customize-radio-' . $this->id); ?>"
                                   value="<?php echo esc_attr($slug); ?>" <?php $this->link(); ?> <?php checked($this->value(), $slug); ?>>
                            <span class="fflch-palette-swatch" style="--p:<?php echo esc_attr($p['primary']); ?>;--a:<?php echo esc_attr($p['accent']); ?>">
                                <?php if ('custom' === $slug) : ?><span class="fflch-palette-plus">+</span><?php endif; ?>
                            </span>
                            <span class="fflch-palette-name"><?php echo esc_html($p['name']); ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
                <?php
            }
        }
    }

    $wp_customize->add_section('fflch_appearance', array(
        'title'       => __('Aparência FFLCH', 'wp-fflch-theme'),
        'description' => __('Escolha a paleta de cores e o layout do site. As cores são aplicadas no menu, links, botões, rodapé e nos logos.', 'wp-fflch-theme'),
        'priority'    => 25,
    ));

    // Paleta
    $wp_customize->add_setting('fflch_palette', array(
        'default'           => 'default',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'wp_fflch_theme_sanitize_palette',
    ));
    $wp_customize->add_control(new WpFFLCH_Palette_Control($wp_customize, 'fflch_palette', array(
        'label'   => __('Paleta de cores', 'wp-fflch-theme'),
        'section' => 'fflch_appearance',
    )));

    // Cores personalizadas
    $is_custom = function () use ($wp_customize) {
        return 'custom' === $wp_customize->get_setting('fflch_palette')->value();
    };

    $wp_customize->add_setting('fflch_custom_primary', array(
        'default'           => '#273e74',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'fflch_custom_primary', array(
        'label'           => __('Cor primária', 'wp-fflch-theme'),
        'description'     => __('Menu, títulos, links e rodapé. Prefira tons escuros para manter o contraste com texto branco.', 'wp-fflch-theme'),
        'section'         => 'fflch_appearance',
        'active_callback' => $is_custom,
    )));

    $wp_customize->add_setting('fflch_custom_accent', array(
        'default'           => '#de9c16',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'fflch_custom_accent', array(
        'label'           => __('Cor de destaque', 'wp-fflch-theme'),
        'description'     => __('Detalhes, sublinhados e indicadores de item ativo.', 'wp-fflch-theme'),
        'section'         => 'fflch_appearance',
        'active_callback' => $is_custom,
    )));

    // Logos na cor da paleta
    $wp_customize->add_setting('fflch_logo_tint', array(
        'default'           => true,
        'transport'         => 'postMessage',
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    $wp_customize->add_control('fflch_logo_tint', array(
        'type'    => 'checkbox',
        'label'   => __('Colorir os logos FFLCH e USP com a cor da paleta', 'wp-fflch-theme'),
        'section' => 'fflch_appearance',
    ));

    // Layout
    $wp_customize->add_setting('fflch_layout', array(
        'default'           => 'fluid',
        'transport'         => 'postMessage',
        'sanitize_callback' => 'wp_fflch_theme_sanitize_layout',
    ));
    $wp_customize->add_control('fflch_layout', array(
        'type'    => 'radio',
        'label'   => __('Layout', 'wp-fflch-theme'),
        'section' => 'fflch_appearance',
        'choices' => array(
            'fluid' => __('Moderno — conteúdo em cartões sobre fundo suave', 'wp-fflch-theme'),
            'boxed' => __('Clássico — fundo branco, sem cartões', 'wp-fflch-theme'),
        ),
    ));
}
add_action('customize_register', 'wp_fflch_theme_customize_register');

function wp_fflch_theme_sanitize_palette($value)
{
    $value = sanitize_key($value);
    return ('custom' === $value || array_key_exists($value, wp_fflch_theme_palettes())) ? $value : 'default';
}

function wp_fflch_theme_sanitize_layout($value)
{
    return in_array($value, array('fluid', 'boxed'), true) ? $value : 'fluid';
}

/**
 * Estilo das amostras no painel do Personalizador.
 */
function wp_fflch_theme_customize_controls_css()
{
    ?>
    <style>
        .fflch-palette-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-top:8px}
        .fflch-palette-option{display:flex;flex-direction:column;align-items:center;gap:4px;padding:8px 4px;border:2px solid transparent;border-radius:10px;cursor:pointer;text-align:center;background:#fff}
        .fflch-palette-option:hover{border-color:#c3c4c7}
        .fflch-palette-option input{position:absolute;opacity:0;pointer-events:none}
        .fflch-palette-option:has(input:checked){border-color:#2271b1;box-shadow:0 0 0 1px #2271b1}
        .fflch-palette-option input:focus-visible + .fflch-palette-swatch{outline:2px solid #2271b1;outline-offset:2px}
        .fflch-palette-swatch{position:relative;width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--p) 0 62%,var(--a) 62% 100%);box-shadow:inset 0 0 0 1px rgba(0,0,0,.1)}
        .fflch-palette-plus{position:absolute;inset:0;display:grid;place-items:center;color:#fff;font-size:22px;font-weight:600}
        .fflch-palette-name{font-size:11px;line-height:1.25;color:#1d2327}
    </style>
    <?php
}
add_action('customize_controls_print_styles', 'wp_fflch_theme_customize_controls_css');

/**
 * Mostra/oculta os seletores de cor personalizada sem recarregar a prévia.
 */
function wp_fflch_theme_customize_controls_js()
{
    wp_add_inline_script('customize-controls', "
        wp.customize('fflch_palette', function (setting) {
            setting.bind(function (value) {
                ['fflch_custom_primary', 'fflch_custom_accent'].forEach(function (id) {
                    var control = wp.customize.control(id);
                    if (control) { control.active.set(value === 'custom'); }
                });
            });
        });
        ['fflch_custom_primary', 'fflch_custom_accent'].forEach(function (id) {
            wp.customize(id, function (setting) {
                setting.bind(function (value) {
                    var swatch = document.querySelector('.fflch-palette-option input[value=\"custom\"] + .fflch-palette-swatch');
                    if (swatch) { swatch.style.setProperty(id === 'fflch_custom_primary' ? '--p' : '--a', value); }
                });
            });
        });
    ");
}
add_action('customize_controls_enqueue_scripts', 'wp_fflch_theme_customize_controls_js');

/**
 * Pré-visualização ao vivo.
 */
function wp_fflch_theme_customize_preview_js()
{
    wp_enqueue_script(
        'wp-fflch-customizer-preview',
        get_template_directory_uri() . '/js/customizer/preview.js',
        array('customize-preview'),
        wp_get_theme()->get('Version'),
        true
    );

    $palettes = wp_fflch_theme_palettes();
    wp_localize_script('wp-fflch-customizer-preview', 'fflchPalettes', $palettes);
}
add_action('customize_preview_init', 'wp_fflch_theme_customize_preview_js');
