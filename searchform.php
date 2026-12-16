<?php
/**
 * Formulário de busca
 */
$fflch_search_id = wp_unique_id('search-');
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr($fflch_search_id); ?>"><?php esc_html_e('Pesquisar por:', 'wp-fflch-theme'); ?></label>
    <input type="search" id="<?php echo esc_attr($fflch_search_id); ?>" class="search-field"
           placeholder="<?php esc_attr_e('Buscar no site…', 'wp-fflch-theme'); ?>"
           value="<?php echo esc_attr(get_search_query()); ?>" name="s">
    <button type="submit" class="search-submit" aria-label="<?php esc_attr_e('Pesquisar', 'wp-fflch-theme'); ?>">
        <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2.4"/><path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/></svg>
    </button>
</form>
