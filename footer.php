<?php
/**
 * Rodapé do Tema wp-fflch-theme
 */
$has_footer_widgets = false;
for ($i = 1; $i <= 4; $i++) {
    if (is_active_sidebar('footer-' . $i)) {
        $has_footer_widgets = true;
        break;
    }
}
?>
</main>

<footer class="site-footer">
    <?php if ($has_footer_widgets) : ?>
        <div class="container">
            <div class="footer-columns">
                <?php for ($i = 1; $i <= 4; $i++) : ?>
                    <?php if (is_active_sidebar('footer-' . $i)) : ?>
                        <div class="footer-column">
                            <?php dynamic_sidebar('footer-' . $i); ?>
                        </div>
                    <?php endif; ?>
                <?php endfor; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="footer-bottom">
        <div class="container footer-bottom__inner">
            <p>
                <strong><?php bloginfo('name'); ?></strong><br>
                <?php esc_html_e('Faculdade de Filosofia, Letras e Ciências Humanas', 'wp-fflch-theme'); ?> · <?php esc_html_e('Universidade de São Paulo', 'wp-fflch-theme'); ?>
            </p>
            <?php
            if (has_nav_menu('footer')) {
                wp_nav_menu(array(
                    'theme_location' => 'footer',
                    'container'      => false,
                    'menu_class'     => 'footer-menu',
                    'depth'          => 1,
                ));
            }
            ?>
            <p class="footer-bottom__copy">&copy; <?php echo esc_html(date('Y')); ?> FFLCH-USP</p>
        </div>
    </div>
</footer>

<button type="button" class="btn-btt" aria-label="<?php esc_attr_e('Voltar ao topo', 'wp-fflch-theme'); ?>">
    <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
