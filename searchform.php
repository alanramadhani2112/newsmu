<?php
/**
 * Search form template.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$field_id = wp_unique_id( 'nm-search-field-' );
?>
<form role="search" method="get" class="search-form nm-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
    <label class="screen-reader-text" for="<?php echo esc_attr( $field_id ); ?>"><?php esc_html_e( 'Search for:', 'newsmu-v2' ); ?></label>
    <input id="<?php echo esc_attr( $field_id ); ?>" type="search" class="search-field nm-search-form__field" placeholder="<?php esc_attr_e( 'Cari berita...', 'newsmu-v2' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" />
    <button type="submit" class="search-submit nm-search-form__submit">
        <span><?php esc_html_e( 'Cari', 'newsmu-v2' ); ?></span>
        <?php echo NewsMuV2\Support\Icons::svg( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
    </button>
</form>
