<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$args         = isset( $args ) && is_array( $args ) ? $args : array();
$query        = isset( $args['query'] ) ? trim( (string) $args['query'] ) : '';
$result_count = isset( $args['result_count'] ) ? absint( $args['result_count'] ) : 0;
$label        = $query ? $query : __( 'Semua kata kunci', 'newsmu-v2' );
$count_label  = sprintf(
    /* translators: %s: search result count. */
    _n( '%s hasil', '%s hasil', $result_count, 'newsmu-v2' ),
    number_format_i18n( $result_count )
);
?>
<section class="nm-search-brief" aria-label="<?php esc_attr_e( 'Search refinement', 'newsmu-v2' ); ?>">
    <div class="nm-search-brief__form">
        <?php get_search_form(); ?>
    </div>

    <dl class="nm-search-brief__meta">
        <div>
            <dt><?php esc_html_e( 'Kata Kunci', 'newsmu-v2' ); ?></dt>
            <dd><?php echo esc_html( $label ); ?></dd>
        </div>
        <div>
            <dt><?php esc_html_e( 'Ditemukan', 'newsmu-v2' ); ?></dt>
            <dd><?php echo esc_html( $count_label ); ?></dd>
        </div>
        <div>
            <dt><?php esc_html_e( 'Diperbarui', 'newsmu-v2' ); ?></dt>
            <dd><?php echo esc_html( date_i18n( get_option( 'date_format' ) ) ); ?></dd>
        </div>
    </dl>
</section>
