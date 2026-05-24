<?php

namespace NewsMuV2\Query;

use WP_Query;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class PostQueryService {
    public function byIds( array $ids, $count = 6, array $exclude = array() ) {
        $ids     = $this->normalizeIds( $ids );
        $exclude = $this->normalizeIds( $exclude );
        $ids     = array_values( array_diff( $ids, $exclude ) );
        $count   = max( 1, absint( $count ) );

        if ( empty( $ids ) ) {
            return $this->emptyQuery();
        }

        return new WP_Query( array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => $count,
            'post__in'            => array_slice( $ids, 0, $count ),
            'orderby'             => 'post__in',
            'ignore_sticky_posts' => true,
            'no_found_rows'       => true,
        ) );
    }

    public function latest( $count = 6, array $exclude = array(), $category = 0 ) {
        $count = max( 1, absint( $count ) );

        $args = array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => $count,
            'post__not_in'        => array_map( 'absint', $exclude ),
            'ignore_sticky_posts' => true,
            'no_found_rows'       => true,
        );

        if ( $category ) {
            $args['cat'] = absint( $category );
        }

        return new WP_Query( $args );
    }

    public function featured( $count = 5, array $exclude = array() ) {
        return $this->flagged( '_newsmu_is_featured', $count, $exclude );
    }

    public function editorPicks( $count = 5, array $exclude = array() ) {
        return $this->flagged( '_newsmu_is_editor_pick', $count, $exclude );
    }

    public function breaking( $count = 5, array $exclude = array() ) {
        return $this->flagged( '_newsmu_is_breaking', $count, $exclude );
    }

    public function trending( $count = 5, array $exclude = array() ) {
        $count = max( 1, absint( $count ) );

        return new WP_Query( array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => $count,
            'post__not_in'        => array_map( 'absint', $exclude ),
            'ignore_sticky_posts' => true,
            'orderby'             => array(
                'comment_count' => 'DESC',
                'date'          => 'DESC',
            ),
            'no_found_rows'       => true,
        ) );
    }

    public function related( $postId, $count = 3 ) {
        $postId      = absint( $postId );
        $count       = max( 1, absint( $count ) );
        $categoryIds = wp_get_post_categories( $postId );

        $args = array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => $count,
            'post__not_in'        => array( $postId ),
            'ignore_sticky_posts' => true,
            'no_found_rows'       => true,
        );

        if ( ! empty( $categoryIds ) ) {
            $args['category__in'] = array_map( 'absint', $categoryIds );
        }

        return new WP_Query( $args );
    }

    public function categoryBlocks( $count = 3 ) {
        $count = max( 1, absint( $count ) );

        return get_categories( array(
            'number'     => $count,
            'hide_empty' => true,
            'orderby'    => 'count',
            'order'      => 'DESC',
        ) );
    }

    public function categoryBlocksByIds( array $ids, $count = 3 ) {
        $ids   = $this->normalizeIds( $ids );
        $count = max( 1, absint( $count ) );

        if ( empty( $ids ) ) {
            return $this->categoryBlocks( $count );
        }

        $curated = get_categories( array(
            'include'    => array_slice( $ids, 0, $count ),
            'hide_empty' => true,
            'orderby'    => 'include',
        ) );

        if ( count( $curated ) >= $count ) {
            return $curated;
        }

        $existingIds = wp_list_pluck( $curated, 'term_id' );
        $fallback    = get_categories( array(
            'number'     => $count,
            'hide_empty' => true,
            'exclude'    => $existingIds,
            'orderby'    => 'count',
            'order'      => 'DESC',
        ) );

        return array_slice( array_merge( $curated, $fallback ), 0, $count );
    }

    private function flagged( $metaKey, $count = 5, array $exclude = array() ) {
        $count = max( 1, absint( $count ) );

        return new WP_Query( array(
            'post_type'           => 'post',
            'post_status'         => 'publish',
            'posts_per_page'      => $count,
            'post__not_in'        => $this->normalizeIds( $exclude ),
            'ignore_sticky_posts' => true,
            'meta_query'          => array(
                array(
                    'key'     => $metaKey,
                    'value'   => '1',
                    'compare' => '=',
                ),
            ),
            'orderby'             => array(
                'date' => 'DESC',
            ),
            'no_found_rows'       => true,
        ) );
    }

    private function emptyQuery() {
        return new WP_Query( array(
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => 1,
            'post__in'       => array( 0 ),
            'no_found_rows'  => true,
        ) );
    }

    private function normalizeIds( array $ids ) {
        $normalized = array();

        foreach ( $ids as $id ) {
            $id = absint( $id );

            if ( $id && ! in_array( $id, $normalized, true ) ) {
                $normalized[] = $id;
            }
        }

        return $normalized;
    }
}
