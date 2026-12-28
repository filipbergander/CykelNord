<?php
/**
 * Sökformuläret till 404-sidan
 */
$search_id = wp_unique_id('cn-search-');
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr($search_id); ?>">Sök på webbplatsen</label>
<!-- Sökfältet med input -->
    <input
        type="search"
        id="<?php echo esc_attr($search_id); ?>"
        class="search-field"
        name="s"
        value="<?php echo get_search_query(); ?>"
        placeholder="Sök cykelresor, kurser eller nyheter..."
    >
<!-- Sökknappen med ikon -->
    <button type="submit" class="btn btn-primary search-submit">
        <span class="material-symbols-outlined icon" aria-hidden="true">search</span>
        Sök
    </button>
</form>