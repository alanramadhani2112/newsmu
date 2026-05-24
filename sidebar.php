<?php
/**
 * Sidebar template.
 */

$app          = NewsMuV2\Kernel::boot();
$sidebar_mode = sanitize_key( $app->option( 'sidebar.mode', 'editorial' ) );
$has_widgets = is_active_sidebar( 'newsmu-main-sidebar' );
$sidebar_classes = array(
    'nm-sidebar',
    'widgets' === $sidebar_mode && $has_widgets ? 'nm-sidebar--widgets' : 'nm-sidebar--editorial',
);
?>
<aside class="<?php echo esc_attr( implode( ' ', $sidebar_classes ) ); ?>" aria-label="<?php esc_attr_e( 'Main sidebar', 'newsmu-v2' ); ?>">
    <?php if ( 'widgets' === $sidebar_mode && $has_widgets ) : ?>
        <?php dynamic_sidebar( 'newsmu-main-sidebar' ); ?>
    <?php else : ?>
        <?php get_template_part( 'template-parts/components/sidebar-editorial' ); ?>
    <?php endif; ?>
</aside>
