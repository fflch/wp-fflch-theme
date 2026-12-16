<?php
/**
 * Cabeçalho do Tema wp-fflch-theme
 * Testeira: logo FFLCH + nome do site em duas linhas, busca e logo USP.
 * Menu principal com submenus de múltiplos níveis e versão mobile.
 */
$theme_uri = get_template_directory_uri();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main-content"><?php esc_html_e('Pular para o conteúdo principal', 'wp-fflch-theme'); ?></a>

<header class="site-header">

    <div class="site-header__top">
        <div class="site-header__inner">

            <div class="site-branding">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="site-branding__logo" aria-label="<?php esc_attr_e('Página inicial', 'wp-fflch-theme'); ?>">
                    <span class="brand-mark brand-mark--fflch" style="--src:url('<?php echo esc_url($theme_uri . '/images/logo-fflch.png'); ?>')">
                        <img src="<?php echo esc_url($theme_uri . '/images/logo-fflch.png'); ?>" alt="FFLCH" width="1350" height="426">
                    </span>
                </a>

                <?php wp_fflch_theme_render_site_title(); ?>
            </div>

            <div class="site-header__actions">
                <div class="site-header__search">
                    <?php get_search_form(); ?>
                </div>

                <a class="site-header__usp" href="https://www.usp.br/" target="_blank" rel="noopener" aria-label="<?php esc_attr_e('Universidade de São Paulo', 'wp-fflch-theme'); ?>">
                    <span class="brand-mark brand-mark--usp" style="--src:url('<?php echo esc_url($theme_uri . '/images/logo-usp.png'); ?>')">
                        <img src="<?php echo esc_url($theme_uri . '/images/logo-usp.png'); ?>" alt="USP" width="740" height="300">
                    </span>
                </a>

                <button type="button" class="nav-toggle" aria-controls="site-nav" aria-expanded="false">
                    <span class="nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
                    <span class="screen-reader-text"><?php esc_html_e('Menu', 'wp-fflch-theme'); ?></span>
                </button>
            </div>

        </div>
    </div>

    <nav class="site-nav" id="site-nav" aria-label="<?php esc_attr_e('Menu principal', 'wp-fflch-theme'); ?>">
        <div class="site-nav__inner">
            <div class="site-nav__search"><?php get_search_form(); ?></div>
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'menu',
                    'depth'          => 4,
                    'fallback_cb'    => 'wp_fflch_theme_default_menu',
                ));
            } else {
                wp_fflch_theme_default_menu();
            }
            ?>
        </div>
    </nav>

</header>

<main id="main-content" class="site-main">
