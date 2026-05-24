<?php

namespace NewsMuV2\Support;

use NewsMuV2\Kernel;
use NewsMuV2\Ads\AdsManager;
use NewsMuV2\SEO\BreadcrumbProvider;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class TemplateTags {
    public static function defaultThumbnailUrl( $postId = null ) {
        $app = Kernel::boot();
        $url = $postId ? self::categoryFallbackImageUrl( $postId ) : '';

        if ( ! $url ) {
            $url = $app->option( 'identity.default_thumbnail_image_url', '' );
        }

        if ( ! $url ) {
            $url = NEWSMU_V2_URI . '/assets/images/defaults/default-post-thumbnail.png';
        }

        return apply_filters( 'newsmu_v2_default_thumbnail_url', $url, $postId );
    }

    public static function defaultThumbnailStyle() {
        $style = sanitize_key( Kernel::boot()->option( 'identity.default_thumbnail_style', 'editorial' ) );

        return in_array( $style, array( 'editorial', 'image' ), true ) ? $style : 'editorial';
    }

    public static function termAccentColor( $term ) {
        $term = self::termObject( $term );

        if ( ! $term ) {
            return '';
        }

        return sanitize_hex_color( get_term_meta( $term->term_id, '_newsmu_category_accent_color', true ) );
    }

    public static function termShortLabel( $term ) {
        $term = self::termObject( $term );

        if ( ! $term ) {
            return '';
        }

        $label = get_term_meta( $term->term_id, '_newsmu_category_short_label', true );

        return $label ? $label : $term->name;
    }

    public static function termStyleAttribute( $term ) {
        $accent = self::termAccentColor( $term );

        if ( ! $accent ) {
            return '';
        }

        return sprintf( ' style="--nm-term-accent: %s;"', esc_attr( $accent ) );
    }

    public static function postThumbnail( $postId = null, $size = 'newsmu-v2-card', array $attrs = array() ) {
        $postId = $postId ? absint( $postId ) : get_the_ID();

        if ( ! $postId ) {
            return '';
        }

        if ( empty( $attrs['alt'] ) ) {
            $attrs['alt'] = get_the_title( $postId );
        }

        if ( empty( $attrs['decoding'] ) ) {
            $attrs['decoding'] = 'async';
        }

        if ( has_post_thumbnail( $postId ) ) {
            return get_the_post_thumbnail( $postId, $size, $attrs );
        }

        $classes = array( 'nm-default-thumbnail' );
        $style   = self::defaultThumbnailStyle();
        $url     = self::categoryFallbackImageUrl( $postId );

        if ( $url ) {
            $classes[] = 'nm-default-thumbnail--category-image';
        } elseif ( 'editorial' === $style ) {
            $classes[] = 'nm-default-thumbnail--editorial';
            $attrs['loading'] = 'eager';
        }

        if ( ! empty( $attrs['class'] ) ) {
            $classes[] = $attrs['class'];
        }

        $attrs['class']  = implode( ' ', array_filter( $classes ) );
        $attrs['src']    = $url ? $url : ( 'editorial' === $style ? self::editorialThumbnailDataUri( $postId ) : self::defaultThumbnailUrl() );
        $attrs['width']  = isset( $attrs['width'] ) ? absint( $attrs['width'] ) : 1200;
        $attrs['height'] = isset( $attrs['height'] ) ? absint( $attrs['height'] ) : 675;

        return '<img ' . self::imageAttributes( $attrs ) . '>';
    }

    public static function readingTime( $postId = null ) {
        $postId  = $postId ? absint( $postId ) : get_the_ID();
        $content = get_post_field( 'post_content', $postId );
        $words   = self::wordCount( $content );
        $minutes = max( 1, (int) ceil( $words / 220 ) );

        return sprintf(
            /* translators: %d: reading time in minutes. */
            _n( '%d min read', '%d min read', $minutes, 'newsmu-v2' ),
            $minutes
        );
    }

    public static function wordCount( $content = null ) {
        if ( null === $content ) {
            $content = get_post_field( 'post_content', get_the_ID() );
        }

        return str_word_count( wp_strip_all_tags( strip_shortcodes( (string) $content ) ) );
    }

    public static function prepareArticleContent( $content, $postId = null ) {
        $postId = $postId ? absint( $postId ) : get_the_ID();
        $result = array(
            'content' => $content,
            'toc'     => '',
        );

        if ( ! class_exists( '\DOMDocument' ) || '' === trim( (string) $content ) ) {
            return $result;
        }

        $document = new \DOMDocument( '1.0', 'UTF-8' );
        $previous = libxml_use_internal_errors( true );
        $loaded   = $document->loadHTML(
            '<?xml encoding="utf-8" ?><!DOCTYPE html><html><body>' . $content . '</body></html>'
        );
        libxml_clear_errors();
        libxml_use_internal_errors( $previous );

        if ( ! $loaded ) {
            return $result;
        }

        $xpath    = new \DOMXPath( $document );
        $headings = $xpath->query( '//h2|//h3' );
        $items    = array();
        $usedIds  = array();

        if ( ! $headings ) {
            return $result;
        }

        foreach ( $headings as $heading ) {
            $text = trim( preg_replace( '/\s+/', ' ', $heading->textContent ) );

            if ( '' === $text ) {
                continue;
            }

            $id = $heading->getAttribute( 'id' );

            if ( '' === $id ) {
                $id = sanitize_title( $text );
                $id = $id ? $id : 'section-' . ( count( $items ) + 1 );
                $id = 'article-' . $postId . '-' . $id;
            }

            $baseId = $id;
            $index  = 2;

            while ( in_array( $id, $usedIds, true ) ) {
                $id = $baseId . '-' . $index;
                $index++;
            }

            $heading->setAttribute( 'id', $id );
            $usedIds[] = $id;

            $items[] = array(
                'id'    => $id,
                'level' => 'h3' === strtolower( $heading->nodeName ) ? 3 : 2,
                'text'  => $text,
            );

            if ( count( $items ) >= 10 ) {
                break;
            }
        }

        $body = $document->getElementsByTagName( 'body' )->item( 0 );

        if ( $body ) {
            $html = '';

            foreach ( $body->childNodes as $child ) {
                $html .= $document->saveHTML( $child );
            }

            $result['content'] = $html;
        }

        if ( count( $items ) < 2 ) {
            return $result;
        }

        $links = '';

        foreach ( $items as $item ) {
            $links .= sprintf(
                '<li class="nm-article-toc__item nm-article-toc__item--level-%1$d"><a href="#%2$s">%3$s</a></li>',
                absint( $item['level'] ),
                esc_attr( $item['id'] ),
                esc_html( $item['text'] )
            );
        }

        $result['toc'] = sprintf(
            '<nav class="nm-article-toc" aria-label="%1$s"><div class="nm-article-toc__heading">%2$s<span>%3$s</span></div><ol>%4$s</ol></nav>',
            esc_attr__( 'Article sections', 'newsmu-v2' ),
            Icons::svg( 'list' ),
            esc_html__( 'Isi Artikel', 'newsmu-v2' ),
            $links
        );

        return $result;
    }

    public static function primaryCategoryLink( $postId = null ) {
        $postId     = $postId ? absint( $postId ) : get_the_ID();
        $label      = get_post_meta( $postId, '_newsmu_editorial_label', true );

        if ( $label ) {
            return sprintf(
                '<span class="nm-kicker">%s%s</span>',
                Icons::svg( 'tag' ),
                esc_html( $label )
            );
        }

        $category = self::primaryCategory( $postId );

        if ( ! $category ) {
            return '';
        }

        $url      = get_category_link( $category );

        if ( is_wp_error( $url ) ) {
            return '';
        }

        return sprintf(
            '<a class="nm-kicker nm-kicker--term" href="%s"%s>%s%s</a>',
            esc_url( $url ),
            self::termStyleAttribute( $category ),
            Icons::svg( 'tag' ),
            esc_html( $category->name )
        );
    }

    private static function editorialThumbnailDataUri( $postId ) {
        $postId   = absint( $postId );
        $category = self::primaryCategory( $postId );
        $palette  = self::editorialThumbnailPalette( $postId, $category );
        $label    = $category ? self::categoryShortLabel( $category ) : __( 'News', 'newsmu-v2' );
        $title    = get_the_title( $postId );
        $brand    = Kernel::boot()->option( 'identity.default_thumbnail_brand_label', 'NewsMu' );

        if ( ! $brand ) {
            $brand = get_bloginfo( 'name' );
        }

        $label = self::uppercase( self::normalizeSvgText( $label ) );
        $brand = self::normalizeSvgText( $brand ? $brand : 'NewsMu' );
        $title = self::normalizeSvgText( $title ? $title : get_bloginfo( 'name' ) );
        $lines = self::svgTextLines( $title, 34, 3 );
        $titleSvg = '';

        foreach ( $lines as $index => $line ) {
            $titleSvg .= sprintf(
                '<text x="72" y="%1$d" fill="%2$s" font-family="Inter, Arial, sans-serif" font-size="52" font-weight="600" letter-spacing="0">%3$s</text>',
                288 + ( $index * 64 ),
                self::svgEscape( $palette['ink'] ),
                self::svgEscape( $line )
            );
        }

        $svg = sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="675" viewBox="0 0 1200 675"><rect width="1200" height="675" fill="%1$s"/><rect width="1200" height="14" fill="%3$s"/><rect x="72" y="82" width="220" height="2" fill="%4$s"/><text x="72" y="140" fill="%3$s" font-family="Inter, Arial, sans-serif" font-size="26" font-weight="600" letter-spacing="2">%5$s</text><text x="72" y="205" fill="%2$s" font-family="Inter, Arial, sans-serif" font-size="34" font-weight="500" letter-spacing="0">%6$s</text>%7$s<rect x="72" y="570" width="210" height="2" fill="%4$s"/><text x="72" y="618" fill="%8$s" font-family="Inter, Arial, sans-serif" font-size="22" font-weight="500" letter-spacing="1.6">MUHAMMADIYAH NEWSROOM</text><rect x="930" y="92" width="190" height="190" fill="none" stroke="%3$s" stroke-width="12"/><rect x="982" y="144" width="86" height="86" fill="%4$s" opacity=".22"/><rect x="1018" y="460" width="116" height="116" fill="%3$s"/><rect x="962" y="516" width="80" height="80" fill="%4$s" opacity=".35"/></svg>',
            self::svgEscape( $palette['bg'] ),
            self::svgEscape( $palette['ink'] ),
            self::svgEscape( $palette['accent'] ),
            self::svgEscape( $palette['rule'] ),
            self::svgEscape( $label ),
            self::svgEscape( $brand ),
            $titleSvg,
            self::svgEscape( $palette['muted'] )
        );

        return 'data:image/svg+xml;charset=UTF-8,' . rawurlencode( $svg );
    }

    private static function primaryCategory( $postId ) {
        $categories = get_the_category( $postId );

        if ( empty( $categories ) || is_wp_error( $categories ) ) {
            return null;
        }

        return $categories[0];
    }

    private static function editorialThumbnailPalette( $postId, $category = null ) {
        $palettes = array(
            array( 'bg' => '#f8faf7', 'ink' => '#151a1f', 'accent' => '#008a3d', 'rule' => '#2c3688', 'muted' => '#56635c' ),
            array( 'bg' => '#151a1f', 'ink' => '#ffffff', 'accent' => '#faed21', 'rule' => '#008a3d', 'muted' => '#d9dfdb' ),
            array( 'bg' => '#eef7f1', 'ink' => '#151a1f', 'accent' => '#2c3688', 'rule' => '#008a3d', 'muted' => '#4d5a53' ),
            array( 'bg' => '#fff9d8', 'ink' => '#151a1f', 'accent' => '#008a3d', 'rule' => '#2c3688', 'muted' => '#585d52' ),
            array( 'bg' => '#edf2ff', 'ink' => '#151a1f', 'accent' => '#2c3688', 'rule' => '#008a3d', 'muted' => '#4a5368' ),
            array( 'bg' => '#f5f5f0', 'ink' => '#151a1f', 'accent' => '#008a3d', 'rule' => '#faed21', 'muted' => '#5c6058' ),
        );
        $seed = $category ? absint( $category->term_id ) : absint( $postId );
        $palette = $palettes[ $seed % count( $palettes ) ];
        $accent  = $category ? sanitize_hex_color( get_term_meta( $category->term_id, '_newsmu_category_accent_color', true ) ) : '';

        if ( $accent ) {
            $palette['accent'] = $accent;
        }

        return $palette;
    }

    private static function categoryShortLabel( $category ) {
        if ( ! $category || empty( $category->term_id ) ) {
            return __( 'News', 'newsmu-v2' );
        }

        return self::termShortLabel( $category );
    }

    private static function categoryFallbackImageUrl( $postId ) {
        $category = self::primaryCategory( $postId );

        if ( ! $category || empty( $category->term_id ) ) {
            return '';
        }

        return esc_url_raw( get_term_meta( $category->term_id, '_newsmu_category_fallback_image_url', true ) );
    }

    private static function termObject( $term ) {
        if ( $term instanceof \WP_Term ) {
            return $term;
        }

        if ( is_numeric( $term ) ) {
            $term = get_term( absint( $term ), 'category' );

            return $term instanceof \WP_Term && ! is_wp_error( $term ) ? $term : null;
        }

        return null;
    }

    private static function normalizeSvgText( $text ) {
        $text = html_entity_decode( wp_strip_all_tags( (string) $text ), ENT_QUOTES, get_bloginfo( 'charset' ) ? get_bloginfo( 'charset' ) : 'UTF-8' );
        $text = preg_replace( '/\s+/', ' ', $text );

        return trim( (string) $text );
    }

    private static function svgTextLines( $text, $maxChars, $maxLines ) {
        $words = preg_split( '/\s+/', $text );
        $lines = array();
        $line  = '';

        foreach ( $words as $word ) {
            if ( '' === $word ) {
                continue;
            }

            $candidate = '' === $line ? $word : $line . ' ' . $word;

            if ( self::textLength( $candidate ) <= $maxChars ) {
                $line = $candidate;
                continue;
            }

            if ( '' !== $line ) {
                $lines[] = $line;
            }

            $line = $word;

            if ( count( $lines ) >= $maxLines ) {
                break;
            }
        }

        if ( '' !== $line && count( $lines ) < $maxLines ) {
            $lines[] = $line;
        }

        if ( empty( $lines ) ) {
            $lines[] = 'NewsMu';
        }

        if ( count( $words ) > count( explode( ' ', implode( ' ', $lines ) ) ) ) {
            $last = count( $lines ) - 1;
            $lines[ $last ] = rtrim( self::textSlice( $lines[ $last ], 0, max( 1, $maxChars - 3 ) ) ) . '...';
        }

        return $lines;
    }

    private static function textLength( $text ) {
        return function_exists( 'mb_strlen' ) ? mb_strlen( $text ) : strlen( $text );
    }

    private static function textSlice( $text, $start, $length ) {
        return function_exists( 'mb_substr' ) ? mb_substr( $text, $start, $length ) : substr( $text, $start, $length );
    }

    private static function uppercase( $text ) {
        return function_exists( 'mb_strtoupper' ) ? mb_strtoupper( $text ) : strtoupper( $text );
    }

    private static function svgEscape( $text ) {
        return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
    }

    public static function sourceAttribution( $postId = null ) {
        $postId     = $postId ? absint( $postId ) : get_the_ID();
        $sourceName = get_post_meta( $postId, '_newsmu_source_name', true );
        $sourceUrl  = get_post_meta( $postId, '_newsmu_source_url', true );

        if ( ! $sourceName ) {
            $sourceName = get_post_meta( $postId, '_newsmu_demo_source_name', true );
        }

        if ( ! $sourceUrl ) {
            $sourceUrl = get_post_meta( $postId, '_newsmu_demo_source_url', true );
        }

        if ( ! $sourceName && $sourceUrl ) {
            $host       = wp_parse_url( $sourceUrl, PHP_URL_HOST );
            $sourceName = $host ? preg_replace( '/^www\./', '', $host ) : '';
        }

        if ( ! $sourceName && ! $sourceUrl ) {
            return '';
        }

        $sourceLabel = sprintf(
            '<span class="nm-source__label">%s</span>',
            esc_html__( 'Sumber', 'newsmu-v2' )
        );

        if ( $sourceUrl ) {
            return sprintf(
                '<div class="nm-source">%s<a href="%s" target="_blank" rel="noopener noreferrer">%s%s</a></div>',
                $sourceLabel,
                esc_url( $sourceUrl ),
                esc_html( $sourceName ? $sourceName : $sourceUrl ),
                Icons::svg( 'external-link' )
            );
        }

        return sprintf(
            '<div class="nm-source">%s<span>%s</span></div>',
            $sourceLabel,
            esc_html( $sourceName )
        );
    }

    public static function shareLinks( $postId = null ) {
        $postId = $postId ? absint( $postId ) : get_the_ID();

        if ( ! $postId ) {
            return '';
        }

        $url   = get_permalink( $postId );
        $title = get_the_title( $postId );

        if ( ! $url || ! $title ) {
            return '';
        }

        $encodedUrl   = rawurlencode( $url );
        $encodedTitle = rawurlencode( wp_strip_all_tags( $title ) );
        $items        = array(
            array(
                'key'   => 'facebook',
                'label' => __( 'Facebook', 'newsmu-v2' ),
                'icon'  => 'facebook',
                'url'   => 'https://www.facebook.com/sharer/sharer.php?u=' . $encodedUrl,
            ),
            array(
                'key'   => 'x',
                'label' => __( 'X', 'newsmu-v2' ),
                'icon'  => 'twitter',
                'url'   => 'https://twitter.com/intent/tweet?url=' . $encodedUrl . '&text=' . $encodedTitle,
            ),
            array(
                'key'   => 'whatsapp',
                'label' => __( 'WhatsApp', 'newsmu-v2' ),
                'icon'  => 'message-circle',
                'url'   => 'https://api.whatsapp.com/send?text=' . $encodedTitle . '%20' . $encodedUrl,
            ),
            array(
                'key'   => 'email',
                'label' => __( 'Email', 'newsmu-v2' ),
                'icon'  => 'mail',
                'url'   => 'mailto:?subject=' . $encodedTitle . '&body=' . $encodedUrl,
            ),
        );

        $links = '';

        foreach ( $items as $item ) {
            $links .= sprintf(
                '<a class="nm-share-links__item nm-share-links__item--%1$s" href="%2$s" target="_blank" rel="noopener noreferrer" aria-label="%3$s">%4$s<span>%5$s</span></a>',
                esc_attr( $item['key'] ),
                esc_url( $item['url'] ),
                esc_attr( sprintf(
                    /* translators: %s: social network name. */
                    __( 'Bagikan ke %s', 'newsmu-v2' ),
                    $item['label']
                ) ),
                Icons::svg( $item['icon'] ),
                esc_html( $item['label'] )
            );
        }

        $links .= sprintf(
            '<button class="nm-share-links__item nm-share-links__item--copy" type="button" data-nm-copy-url="%1$s" data-nm-copy-label="%2$s" data-nm-copy-success="%3$s" aria-label="%4$s">%5$s<span>%2$s</span></button>',
            esc_url( $url ),
            esc_attr__( 'Salin', 'newsmu-v2' ),
            esc_attr__( 'Tersalin', 'newsmu-v2' ),
            esc_attr__( 'Salin tautan artikel', 'newsmu-v2' ),
            Icons::svg( 'link' )
        );

        return sprintf(
            '<nav class="nm-share-links" aria-label="%1$s"><span class="nm-share-links__label">%2$s</span><div class="nm-share-links__items">%3$s</div></nav>',
            esc_attr__( 'Share article', 'newsmu-v2' ),
            esc_html__( 'Bagikan', 'newsmu-v2' ),
            $links
        );
    }

    public static function postsPagination( $label ) {
        $mode = Kernel::boot()->option( 'archive.pagination', 'native' );

        if ( 'load-more' === $mode ) {
            $nextUrl = get_next_posts_page_link();

            if ( ! $nextUrl ) {
                return '';
            }

            return sprintf(
                '<nav class="nm-pagination nm-pagination--load-more" aria-label="%s"><a href="%s">%s%s</a></nav>',
                esc_attr( $label ),
                esc_url( $nextUrl ),
                esc_html__( 'Muat Lagi', 'newsmu-v2' ),
                Icons::svg( 'arrow-right' )
            );
        }

        $pagination = get_the_posts_pagination( array(
            'screen_reader_text' => $label,
        ) );

        if ( ! $pagination ) {
            return '';
        }

        return '<div class="nm-pagination">' . $pagination . '</div>';
    }

    public static function breadcrumbs() {
        $provider = new BreadcrumbProvider( Kernel::boot() );

        return $provider->render();
    }

    public static function adSlot( $slot, array $args = array() ) {
        $manager = new AdsManager( Kernel::boot() );

        return $manager->render( $slot, $args );
    }

    public static function socialLinks( $context = 'header' ) {
        $app     = Kernel::boot();
        $context = sanitize_key( $context );
        $toggles = array(
            'header' => 'social.show_header',
            'drawer' => 'social.show_mobile',
            'footer' => 'social.show_footer',
        );

        if ( isset( $toggles[ $context ] ) && ! $app->option( $toggles[ $context ], true ) ) {
            return '';
        }

        $items = self::socialItems( $app );

        if ( empty( $items ) ) {
            return '';
        }

        $openNewTab = (bool) $app->option( 'social.open_new_tab', true );
        $attrs      = $openNewTab ? ' target="_blank" rel="noopener noreferrer"' : '';
        $links      = '';

        foreach ( $items as $item ) {
            $links .= sprintf(
                '<a class="nm-social-link nm-social-link--%1$s" href="%2$s" aria-label="%3$s"%4$s>%5$s<span class="screen-reader-text">%6$s</span></a>',
                esc_attr( $item['key'] ),
                esc_url( $item['url'] ),
                esc_attr( $item['label'] ),
                $attrs,
                Icons::svg( $item['icon'] ),
                esc_html( $item['label'] )
            );
        }

        return sprintf(
            '<nav class="nm-social-links nm-social-links--%1$s" aria-label="%2$s">%3$s</nav>',
            esc_attr( $context ),
            esc_attr__( 'Social links', 'newsmu-v2' ),
            $links
        );
    }

    public static function languageSwitcher( $context = 'header' ) {
        $app     = Kernel::boot();
        $context = sanitize_key( $context );

        if ( ! $app->option( 'language.enabled', true ) ) {
            return '';
        }

        $placement = $app->option( 'language.placement', 'topbar' );

        if ( 'header' === $context && ! in_array( $placement, array( 'topbar', 'both' ), true ) ) {
            return '';
        }

        if ( 'drawer' === $context && ! in_array( $placement, array( 'drawer', 'both' ), true ) ) {
            return '';
        }

        $items = self::languageItems( $app );

        if ( empty( $items ) ) {
            return '';
        }

        $links = '';

        foreach ( $items as $item ) {
            $flag = '';

            if ( $item['flag'] ) {
                $flag = sprintf(
                    '<img src="%s" alt="" loading="lazy" decoding="async">',
                    esc_url( $item['flag'] )
                );
            }

            $content = sprintf(
                '%1$s<span>%2$s</span>',
                $flag,
                esc_html( $item['label'] )
            );

            if ( $item['url'] ) {
                $links .= sprintf(
                    '<a class="nm-language-switcher__link" href="%1$s" lang="%2$s" hreflang="%2$s" aria-label="%3$s">%4$s</a>',
                    esc_url( $item['url'] ),
                    esc_attr( $item['lang'] ),
                    esc_attr( $item['name'] ),
                    $content
                );
                continue;
            }

            $links .= sprintf(
                '<span class="nm-language-switcher__link is-disabled" lang="%1$s" aria-label="%2$s" aria-disabled="true">%3$s</span>',
                esc_attr( $item['lang'] ),
                esc_attr( $item['name'] ),
                $content
            );
        }

        return sprintf(
            '<nav class="nm-language-switcher nm-language-switcher--%1$s" aria-label="%2$s"><span class="nm-language-switcher__icon">%3$s</span><div class="nm-language-switcher__links">%4$s</div></nav>',
            esc_attr( $context ),
            esc_attr__( 'Language switcher', 'newsmu-v2' ),
            Icons::svg( 'languages' ),
            $links
        );
    }

    private static function imageAttributes( array $attrs ) {
        $allowed = array(
            'alt',
            'class',
            'decoding',
            'fetchpriority',
            'height',
            'loading',
            'src',
            'width',
        );
        $html = '';

        foreach ( $allowed as $key ) {
            if ( ! isset( $attrs[ $key ] ) || '' === $attrs[ $key ] || null === $attrs[ $key ] ) {
                continue;
            }

            $html .= sprintf(
                ' %1$s="%2$s"',
                esc_attr( $key ),
                esc_attr( $attrs[ $key ] )
            );
        }

        return trim( $html );
    }

    private static function socialItems( Kernel $app ) {
        $definitions = array(
            'facebook' => array(
                'label' => __( 'Facebook', 'newsmu-v2' ),
                'icon'  => 'facebook',
            ),
            'instagram' => array(
                'label' => __( 'Instagram', 'newsmu-v2' ),
                'icon'  => 'instagram',
            ),
            'x' => array(
                'label' => __( 'X / Twitter', 'newsmu-v2' ),
                'icon'  => 'twitter',
            ),
            'youtube' => array(
                'label' => __( 'YouTube', 'newsmu-v2' ),
                'icon'  => 'youtube',
            ),
            'tiktok' => array(
                'label' => __( 'TikTok', 'newsmu-v2' ),
                'icon'  => 'music-2',
            ),
            'whatsapp' => array(
                'label' => __( 'WhatsApp', 'newsmu-v2' ),
                'icon'  => 'message-circle',
            ),
        );

        $items = array();

        foreach ( $definitions as $key => $definition ) {
            $url = $app->option( 'social.' . $key . '_url', '' );

            if ( ! $url ) {
                continue;
            }

            $items[] = array(
                'key'   => $key,
                'label' => $definition['label'],
                'icon'  => $definition['icon'],
                'url'   => $url,
            );
        }

        return $items;
    }

    private static function languageItems( Kernel $app ) {
        $definitions = array(
            'id' => array(
                'lang'  => 'id',
                'name'  => __( 'Indonesian', 'newsmu-v2' ),
                'label' => 'ID',
                'url'   => home_url( '/' ),
                'flag'  => NEWSMU_V2_URI . '/assets/images/flags/id.svg',
            ),
            'en' => array(
                'lang'  => 'en',
                'name'  => __( 'English', 'newsmu-v2' ),
                'label' => 'EN',
                'url'   => '',
                'flag'  => NEWSMU_V2_URI . '/assets/images/flags/en.svg',
            ),
            'ar' => array(
                'lang'  => 'ar',
                'name'  => __( 'Arabic', 'newsmu-v2' ),
                'label' => 'AR',
                'url'   => '',
                'flag'  => NEWSMU_V2_URI . '/assets/images/flags/ar.svg',
            ),
        );

        $items = array();

        foreach ( $definitions as $key => $definition ) {
            $url = $app->option( 'language.' . $key . '_url', $definition['url'] );

            $label = $app->option( 'language.' . $key . '_label', $definition['label'] );

            $items[] = array(
                'key'   => $key,
                'lang'  => $definition['lang'],
                'name'  => $definition['name'],
                'label' => $label ? $label : $definition['label'],
                'flag'  => $app->option( 'language.' . $key . '_flag_url', $definition['flag'] ),
                'url'   => $url,
            );
        }

        return $items;
    }
}
