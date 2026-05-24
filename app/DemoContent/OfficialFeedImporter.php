<?php

namespace NewsMuV2\DemoContent;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class OfficialFeedImporter {
    const SOURCE_FEED = 'https://muhammadiyah.or.id/feed/';

    public function import( $limit = 10 ) {
        $limit  = max( 1, min( 20, absint( $limit ) ) );
        $items  = array_slice( $this->feedItems(), 0, $limit );
        $result = array(
            'created'    => 0,
            'updated'    => 0,
            'skipped'    => 0,
            'categories' => array(),
            'posts'      => array(),
        );

        $this->ensureBaseCategories();
        $this->retireDefaultHelloWorld();

        foreach ( $items as $index => $item ) {
            $category = $this->categoryForItem( $item );
            $termId   = $this->ensureCategory( $category['name'], $category['slug'], $category['description'] );
            $existing = $this->findExistingPost( $item['source_url'] );

            $postData = array(
                'post_title'   => $item['title'],
                'post_name'    => sanitize_title( $item['title'] ),
                'post_excerpt' => $item['excerpt'],
                'post_content' => $this->contentForItem( $item ),
                'post_status'  => 'publish',
                'post_type'    => 'post',
                'post_author'  => $this->authorId(),
                'post_date'    => $item['date'],
            );

            if ( $existing ) {
                $postData['ID'] = $existing;
                $postId         = wp_update_post( wp_slash( $postData ), true );
                $action         = 'updated';
            } else {
                $postId = wp_insert_post( wp_slash( $postData ), true );
                $action = 'created';
            }

            if ( is_wp_error( $postId ) || ! $postId ) {
                $result['skipped']++;
                continue;
            }

            wp_set_post_categories( $postId, array( $termId ), false );
            update_post_meta( $postId, '_newsmu_demo_content', 'official-feed' );
            update_post_meta( $postId, '_newsmu_demo_source_url', esc_url_raw( $item['source_url'] ) );
            update_post_meta( $postId, '_newsmu_demo_source_name', 'Muhammadiyah.or.id' );

            if ( ! has_post_thumbnail( $postId ) ) {
                $attachmentId = $this->createFeaturedImage( $postId, $item, $category, $index );

                if ( $attachmentId ) {
                    set_post_thumbnail( $postId, $attachmentId );
                }
            }

            $result[ $action ]++;
            $result['categories'][ $category['slug'] ] = $category['name'];
            $result['posts'][] = array(
                'id'       => $postId,
                'title'    => $item['title'],
                'category' => $category['name'],
                'action'   => $action,
            );
        }

        return $result;
    }

    public function feedItems() {
        $remote = $this->fetchRemoteFeed();

        if ( ! empty( $remote ) ) {
            return $remote;
        }

        return $this->fallbackItems();
    }

    public function baseCategories() {
        return array(
            array(
                'name'        => 'Kabar Persyarikatan',
                'slug'        => 'kabar-persyarikatan',
                'description' => 'Berita organisasi dan aktivitas resmi Persyarikatan Muhammadiyah.',
            ),
            array(
                'name'        => 'Pendidikan',
                'slug'        => 'pendidikan',
                'description' => 'Pendidikan, sekolah, kampus, PTMA, dan kaderisasi.',
            ),
            array(
                'name'        => 'Kesehatan',
                'slug'        => 'kesehatan',
                'description' => 'Rumah sakit, layanan kesehatan, dan budaya hidup sehat.',
            ),
            array(
                'name'        => 'Tarjih',
                'slug'        => 'tarjih',
                'description' => 'Tuntunan ibadah, tarjih, dan pembinaan keislaman.',
            ),
            array(
                'name'        => 'Aisyiyah',
                'slug'        => 'aisyiyah',
                'description' => 'Gerakan perempuan Muhammadiyah dan dakwah kemanusiaan Aisyiyah.',
            ),
            array(
                'name'        => 'Ekonomi',
                'slug'        => 'ekonomi',
                'description' => 'Ekonomi umat, UMKM, perbankan syariah, dan kemandirian sosial.',
            ),
        );
    }

    private function fetchRemoteFeed() {
        $response = wp_remote_get( self::SOURCE_FEED, array(
            'timeout'    => 20,
            'user-agent' => 'NewsMuV2DemoImporter/' . NEWSMU_V2_VERSION,
        ) );

        if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) {
            return array();
        }

        $body = wp_remote_retrieve_body( $response );

        if ( ! $body ) {
            return array();
        }

        $xml = simplexml_load_string( $body, 'SimpleXMLElement', LIBXML_NOCDATA );

        if ( ! $xml || empty( $xml->channel->item ) ) {
            return array();
        }

        $items = array();

        foreach ( $xml->channel->item as $item ) {
            $description = $this->cleanDescription( (string) $item->description );
            $categories  = array();

            foreach ( $item->category as $category ) {
                $categories[] = sanitize_text_field( (string) $category );
            }

            $items[] = array(
                'title'      => sanitize_text_field( html_entity_decode( (string) $item->title, ENT_QUOTES, get_bloginfo( 'charset' ) ) ),
                'source_url' => esc_url_raw( (string) $item->link ),
                'date'       => get_date_from_gmt( gmdate( 'Y-m-d H:i:s', strtotime( (string) $item->pubDate ) ) ),
                'excerpt'    => wp_trim_words( $description, 34 ),
                'categories' => $categories,
            );
        }

        return $items;
    }

    private function fallbackItems() {
        return array(
            array(
                'title'      => 'Irwan Akib Apresiasi TK ABA Semesta, Ruang Tumbuh Generasi Berkemajuan',
                'source_url' => 'https://muhammadiyah.or.id/2026/05/irwan-akib-apresiasi-tk-aba-semesta-ruang-tumbuh-generasi-berkemajuan/',
                'date'       => '2026-05-19 17:21:03',
                'excerpt'    => 'Ketua Pimpinan Pusat Muhammadiyah, Irwan Akib memberikan apresiasi atas pelaksanaan Soft Launching TK ABA Semesta sebagai ruang tumbuh pendidikan anak usia dini yang unggul dan berkemajuan.',
                'categories' => array( 'Kabar Persyarikatan', 'Pendidikan' ),
            ),
            array(
                'title'      => 'Soft Launching TK ABA Semesta jadi Kado Milad ke-109 Aisyiyah',
                'source_url' => 'https://muhammadiyah.or.id/2026/05/soft-launching-tk-aba-semesta-jadi-kado-milad-ke-109-aisyiyah/',
                'date'       => '2026-05-19 15:32:20',
                'excerpt'    => 'Pimpinan Pusat Aisyiyah melakukan prosesi Soft Launching TK ABA Semesta dalam momentum Milad ke-109 sebagai bagian dari penguatan pendidikan anak usia dini.',
                'categories' => array( 'Aisyiyah', 'Pendidikan' ),
            ),
            array(
                'title'      => 'Haedar Nashir Soroti Pentingnya Modernitas Tengahan untuk Masa Depan Peradaban',
                'source_url' => 'https://muhammadiyah.or.id/2026/05/haedar-nashir-soroti-pentingnya-modernitas-tengahan-untuk-masa-depan-peradaban/',
                'date'       => '2026-05-19 15:24:48',
                'excerpt'    => 'Haedar Nashir menekankan pentingnya menjaga dan mewariskan etos kemajuan sebagai fondasi membangun peradaban yang berkemajuan.',
                'categories' => array( 'Kabar Persyarikatan' ),
            ),
            array(
                'title'      => 'Salmah Orbayinah Soroti Pentingnya Peran Perempuan dalam Membangun Perdamaian',
                'source_url' => 'https://muhammadiyah.or.id/2026/05/salmah-orbayinah-soroti-pentingnya-peran-perempuan-dalam-membangun-perdamaian/',
                'date'       => '2026-05-19 13:57:50',
                'excerpt'    => 'Salmah Orbayinah menegaskan pentingnya memperkokoh dakwah kemanusiaan untuk mewujudkan perdamaian di tengah berbagai krisis kemanusiaan global.',
                'categories' => array( 'Aisyiyah' ),
            ),
            array(
                'title'      => 'Resmikan RS Muhammadiyah di Lombok, Abdul Muti Tekankan Pentingnya Budaya Hidup Sehat',
                'source_url' => 'https://muhammadiyah.or.id/2026/05/resmikan-rs-muhammadiyah-di-lombok-abdul-muti-tekankan-pentingnya-budaya-hidup-sehat/',
                'date'       => '2026-05-19 13:45:20',
                'excerpt'    => 'Abdul Muti meresmikan RS UMMAT PKU Muhammadiyah Lombok Timur dan menekankan pentingnya budaya hidup sehat bagi masyarakat.',
                'categories' => array( 'Kesehatan' ),
            ),
            array(
                'title'      => 'Keutamaan Puasa Arafah dan Anjuran Berpuasa pada Awal Zulhijah',
                'source_url' => 'https://muhammadiyah.or.id/2026/05/keutamaan-puasa-arafah-dan-anjuran-berpuasa-pada-awal-zulhijah/',
                'date'       => '2026-05-19 13:38:09',
                'excerpt'    => 'Puasa Arafah menjadi salah satu ibadah yang dianjurkan bagi kaum muslimin yang tidak sedang menunaikan ibadah haji.',
                'categories' => array( 'Tarjih' ),
            ),
            array(
                'title'      => 'Haedar Nashir Dorong PTMA Kembangkan Kajian Gender Moderat dan Multiperspektif',
                'source_url' => 'https://muhammadiyah.or.id/2026/05/haedar-nashir-dorong-ptma-kembangkan-kajian-gender-moderat-dan-multiperspektif/',
                'date'       => '2026-05-18 20:03:09',
                'excerpt'    => 'Haedar Nashir menyampaikan bahwa sifat tengahan Muhammadiyah menjadi ruh gerakan, termasuk dalam kajian gender di lingkungan PTMA.',
                'categories' => array( 'Pendidikan' ),
            ),
            array(
                'title'      => 'Muhammadiyah Minta Perbankan Syariah Permudah Akses UMKM Naik Kelas',
                'source_url' => 'https://muhammadiyah.or.id/2026/05/muhammadiyah-minta-perbankan-syariah-permudah-akses-umkm-naik-kelas/',
                'date'       => '2026-05-18 15:07:38',
                'excerpt'    => 'Haedar Nashir meminta perbankan syariah menguatkan keberpihakan terhadap kelompok usaha kecil dan menengah agar dapat naik kelas.',
                'categories' => array( 'Ekonomi' ),
            ),
        );
    }

    private function ensureBaseCategories() {
        foreach ( $this->baseCategories() as $category ) {
            $this->ensureCategory( $category['name'], $category['slug'], $category['description'] );
        }
    }

    private function ensureCategory( $name, $slug, $description = '' ) {
        $term = get_category_by_slug( $slug );

        if ( $term ) {
            return (int) $term->term_id;
        }

        $created = wp_insert_term( $name, 'category', array(
            'slug'        => $slug,
            'description' => $description,
        ) );

        if ( is_wp_error( $created ) ) {
            return (int) get_option( 'default_category' );
        }

        return (int) $created['term_id'];
    }

    private function categoryForItem( array $item ) {
        $title      = strtolower( remove_accents( $item['title'] ) );
        $categories = array_map( array( $this, 'normalizeKeyword' ), isset( $item['categories'] ) ? $item['categories'] : array() );
        $haystack   = $title . ' ' . implode( ' ', $categories );

        if ( false !== strpos( $haystack, 'aisyiyah' ) || false !== strpos( $haystack, '’aisyiyah' ) ) {
            return $this->categoryBySlug( 'aisyiyah' );
        }

        if ( false !== strpos( $haystack, 'ptma' ) || false !== strpos( $haystack, 'tk aba' ) || false !== strpos( $haystack, 'pendidikan' ) || false !== strpos( $haystack, 'kampus' ) ) {
            return $this->categoryBySlug( 'pendidikan' );
        }

        if ( false !== strpos( $haystack, 'rs ' ) || false !== strpos( $haystack, 'rumah sakit' ) || false !== strpos( $haystack, 'sehat' ) ) {
            return $this->categoryBySlug( 'kesehatan' );
        }

        if ( false !== strpos( $haystack, 'puasa' ) || false !== strpos( $haystack, 'arafah' ) || false !== strpos( $haystack, 'zulhijah' ) ) {
            return $this->categoryBySlug( 'tarjih' );
        }

        if ( false !== strpos( $haystack, 'umkm' ) || false !== strpos( $haystack, 'syariah' ) || false !== strpos( $haystack, 'perbankan' ) ) {
            return $this->categoryBySlug( 'ekonomi' );
        }

        return $this->categoryBySlug( 'kabar-persyarikatan' );
    }

    private function normalizeKeyword( $value ) {
        return strtolower( remove_accents( (string) $value ) );
    }

    private function categoryBySlug( $slug ) {
        foreach ( $this->baseCategories() as $category ) {
            if ( $slug === $category['slug'] ) {
                return $category;
            }
        }

        return $this->baseCategories()[0];
    }

    private function cleanDescription( $description ) {
        $description = html_entity_decode( wp_strip_all_tags( $description ), ENT_QUOTES, get_bloginfo( 'charset' ) );
        $description = preg_replace( '/The post .* appeared first on Muhammadiyah\./i', '', $description );
        $description = trim( preg_replace( '/\s+/', ' ', $description ) );

        return sanitize_text_field( $description );
    }

    private function contentForItem( array $item ) {
        return sprintf(
            '<p><strong>%s</strong></p><p>%s</p><p><a href="%s" target="_blank" rel="noopener noreferrer nofollow">%s</a></p>',
            esc_html__( 'Demo editorial berbasis feed resmi Muhammadiyah.or.id.', 'newsmu-v2' ),
            esc_html( $item['excerpt'] ),
            esc_url( $item['source_url'] ),
            esc_html__( 'Baca artikel asli di Muhammadiyah.or.id', 'newsmu-v2' )
        );
    }

    private function findExistingPost( $sourceUrl ) {
        $posts = get_posts( array(
            'post_type'      => 'post',
            'post_status'    => array( 'publish', 'draft', 'private' ),
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'meta_key'       => '_newsmu_demo_source_url',
            'meta_value'     => esc_url_raw( $sourceUrl ),
            'no_found_rows'  => true,
        ) );

        return empty( $posts ) ? 0 : (int) $posts[0];
    }

    private function retireDefaultHelloWorld() {
        $posts = get_posts( array(
            'title'          => 'Hello world!',
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => 1,
            'fields'         => 'ids',
            'no_found_rows'  => true,
        ) );

        if ( empty( $posts ) ) {
            return;
        }

        $postId  = (int) $posts[0];
        $content = wp_strip_all_tags( get_post_field( 'post_content', $postId ) );

        if ( false !== strpos( $content, 'Welcome to WordPress. This is your first post.' ) ) {
            wp_update_post( array(
                'ID'          => $postId,
                'post_status' => 'draft',
            ) );
        }
    }

    private function authorId() {
        $admins = get_users( array(
            'role'   => 'administrator',
            'number' => 1,
            'fields' => 'ID',
        ) );

        if ( ! empty( $admins ) ) {
            return (int) $admins[0];
        }

        return 1;
    }

    private function createFeaturedImage( $postId, array $item, array $category, $index ) {
        if ( ! function_exists( 'imagecreatetruecolor' ) ) {
            return 0;
        }

        $upload = wp_upload_dir();

        if ( ! empty( $upload['error'] ) ) {
            return 0;
        }

        $dir = trailingslashit( $upload['basedir'] ) . 'newsmu-demo';

        if ( ! wp_mkdir_p( $dir ) ) {
            return 0;
        }

        $filename = sanitize_file_name( 'newsmu-demo-' . md5( $item['source_url'] ) . '.png' );
        $file     = trailingslashit( $dir ) . $filename;
        $url      = trailingslashit( $upload['baseurl'] ) . 'newsmu-demo/' . $filename;

        if ( ! file_exists( $file ) ) {
            $this->renderPng( $file, $item, $category, $index );
        }

        $attachmentId = attachment_url_to_postid( $url );

        if ( $attachmentId ) {
            return (int) $attachmentId;
        }

        $attachmentId = wp_insert_attachment( array(
            'guid'           => $url,
            'post_mime_type' => 'image/png',
            'post_title'     => $item['title'],
            'post_content'   => '',
            'post_status'    => 'inherit',
        ), $file, $postId );

        if ( is_wp_error( $attachmentId ) || ! $attachmentId ) {
            return 0;
        }

        require_once ABSPATH . 'wp-admin/includes/image.php';

        $metadata = wp_generate_attachment_metadata( $attachmentId, $file );
        wp_update_attachment_metadata( $attachmentId, $metadata );

        return (int) $attachmentId;
    }

    private function renderPng( $file, array $item, array $category, $index ) {
        $width  = 1200;
        $height = 675;
        $image  = imagecreatetruecolor( $width, $height );
        $colors = $this->visualColors( $category['slug'], $index );
        $start  = $this->hexToRgb( $colors[0] );
        $end    = $this->hexToRgb( $colors[1] );

        for ( $y = 0; $y < $height; $y++ ) {
            $ratio = $y / $height;
            $r     = (int) ( $start[0] * ( 1 - $ratio ) + $end[0] * $ratio );
            $g     = (int) ( $start[1] * ( 1 - $ratio ) + $end[1] * $ratio );
            $b     = (int) ( $start[2] * ( 1 - $ratio ) + $end[2] * $ratio );
            imageline( $image, 0, $y, $width, $y, imagecolorallocate( $image, $r, $g, $b ) );
        }

        $white  = imagecolorallocate( $image, 255, 255, 255 );
        $accent = imagecolorallocate( $image, 250, 237, 33 );
        $muted  = imagecolorallocatealpha( $image, 255, 255, 255, 38 );

        imagefilledrectangle( $image, 72, 72, 274, 110, $muted );
        imagestring( $image, 5, 92, 84, strtoupper( $category['name'] ), $white );
        imagestring( $image, 5, 76, 560, 'MUHAMMADIYAH.OR.ID', $accent );

        $title = strtoupper( wp_trim_words( $item['title'], 12, '' ) );
        $lines = explode( "\n", wordwrap( $title, 32 ) );
        $y     = 238;

        foreach ( array_slice( $lines, 0, 3 ) as $line ) {
            imagestring( $image, 5, 76, $y, $line, $white );
            $y += 34;
        }

        imagepng( $image, $file, 8 );
        imagedestroy( $image );
    }

    private function visualColors( $slug, $index ) {
        $colors = array(
            'kabar-persyarikatan' => array( '#008a3d', '#2c3688' ),
            'pendidikan'          => array( '#2c3688', '#008a3d' ),
            'kesehatan'           => array( '#0f766e', '#008a3d' ),
            'tarjih'              => array( '#151a1f', '#2c3688' ),
            'aisyiyah'            => array( '#2c3688', '#0f766e' ),
            'ekonomi'             => array( '#151a1f', '#008a3d' ),
        );

        if ( isset( $colors[ $slug ] ) ) {
            return $colors[ $slug ];
        }

        return 0 === $index % 2 ? array( '#008a3d', '#2c3688' ) : array( '#2c3688', '#151a1f' );
    }

    private function hexToRgb( $hex ) {
        $hex = ltrim( $hex, '#' );

        return array(
            hexdec( substr( $hex, 0, 2 ) ),
            hexdec( substr( $hex, 2, 2 ) ),
            hexdec( substr( $hex, 4, 2 ) ),
        );
    }
}
