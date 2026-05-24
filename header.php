<?php
/**
 * Theme header.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'newsmu-v2' ); ?></a>
<?php get_template_part( 'template-parts/header/site-header' ); ?>
<?php echo NewsMuV2\Support\TemplateTags::adSlot( 'after_header', array( 'class' => 'nm-ad-slot--after-header' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
