<?php
/**
 * Seed original NewsMu demo posts.
 *
 * Run from CLI only:
 * php wp-content/themes/theme-newsmu-v.02/tools/seed-original-demo-posts.php
 */

if ( 'cli' !== PHP_SAPI ) {
    exit;
}

$_SERVER['REQUEST_SCHEME'] = isset( $_SERVER['REQUEST_SCHEME'] ) ? $_SERVER['REQUEST_SCHEME'] : 'http';
$_SERVER['HTTP_HOST']      = isset( $_SERVER['HTTP_HOST'] ) ? $_SERVER['HTTP_HOST'] : 'newsmu.test';

require dirname( __DIR__, 4 ) . '/wp-load.php';

$category_map = array(
    'aisyiyah'             => 'Aisyiyah',
    'kabar-persyarikatan'  => 'Kabar Persyarikatan',
    'pendidikan'           => 'Pendidikan',
    'kesehatan'            => 'Kesehatan',
    'tarjih'               => 'Tarjih',
    'ekonomi'              => 'Ekonomi',
);

$category_ids = array();

foreach ( $category_map as $slug => $name ) {
    $term = get_category_by_slug( $slug );

    if ( ! $term ) {
        $created = wp_insert_term( $name, 'category', array( 'slug' => $slug ) );

        if ( is_wp_error( $created ) ) {
            fwrite( STDERR, $created->get_error_message() . PHP_EOL );
            exit( 1 );
        }

        $category_ids[ $slug ] = (int) $created['term_id'];
    } else {
        $category_ids[ $slug ] = (int) $term->term_id;
    }
}

$posts = array(
    array(
        'slug'     => 'kelas-kader-digital-masjid-menguatkan-literasi-warga',
        'title'    => 'Kelas Kader Digital Masjid Menguatkan Literasi Warga',
        'excerpt'  => 'Program kader digital membantu takmir dan remaja masjid mengelola informasi kegiatan dengan lebih tertib, ringan, dan mudah diakses jamaah.',
        'cats'     => array( 'pendidikan', 'kabar-persyarikatan' ),
        'label'    => 'Laporan Redaksi',
        'featured' => '1',
        'editor'   => '1',
        'breaking' => '1',
        'content'  => array(
            'Kelas kader digital yang digelar di tingkat komunitas menjadi ruang belajar baru bagi takmir, pemuda, dan pengelola amal usaha. Peserta tidak hanya dikenalkan pada cara membuat poster atau unggahan media sosial, tetapi juga pada cara menyusun agenda, mendokumentasikan kegiatan, dan memastikan informasi penting sampai kepada jamaah.',
            'Pendekatan yang dipakai sederhana. Setiap peserta diminta membawa satu kegiatan nyata dari lingkungan masing-masing, lalu mengubahnya menjadi paket informasi yang utuh: judul, ringkasan, jadwal, kontak, dokumentasi, dan tindak lanjut. Dengan cara ini, literasi digital tidak berhenti sebagai pelatihan teknis, tetapi menjadi kebiasaan kerja organisasi.',
            'Redaksi NewsMu melihat model seperti ini penting untuk diperbanyak. Masjid dan komunitas lokal adalah simpul informasi yang dekat dengan warga. Ketika simpul ini mampu menyampaikan kabar secara rapi, gerakan dakwah dan pelayanan sosial akan lebih mudah ditemukan, dipercaya, dan diikuti.',
        ),
    ),
    array(
        'slug'     => 'dapur-komunitas-aisyiyah-mengolah-solidaritas-menjadi-layanan',
        'title'    => 'Dapur Komunitas Aisyiyah Mengolah Solidaritas Menjadi Layanan',
        'excerpt'  => 'Dapur komunitas menjadi contoh kecil bagaimana kerja perempuan, warga, dan relawan bisa disusun menjadi layanan sosial yang terukur.',
        'cats'     => array( 'aisyiyah', 'kabar-persyarikatan' ),
        'label'    => 'Catatan Komunitas',
        'featured' => '',
        'editor'   => '1',
        'breaking' => '',
        'content'  => array(
            'Di banyak tempat, dapur komunitas lahir dari kebutuhan yang sangat dekat: ada keluarga yang sedang sakit, warga yang terdampak banjir, atau anak-anak yang membutuhkan asupan tambahan setelah kegiatan belajar. Aisyiyah memiliki tradisi panjang dalam merawat kerja-kerja seperti ini, bukan sebagai seremoni, melainkan sebagai layanan yang berjalan diam-diam dan konsisten.',
            'Kekuatan dapur komunitas bukan hanya pada makanan yang dibagikan. Di baliknya ada pendataan, pembagian tugas, jadwal belanja, standar kebersihan, dan jejaring donatur kecil. Semua itu membuat solidaritas yang awalnya spontan berubah menjadi sistem pelayanan warga.',
        ),
    ),
    array(
        'slug'     => 'klinik-pratama-persyarikatan-menguatkan-edukasi-pencegahan',
        'title'    => 'Klinik Pratama Persyarikatan Menguatkan Edukasi Pencegahan',
        'excerpt'  => 'Layanan kesehatan primer semakin efektif ketika edukasi pencegahan berjalan bersama pemeriksaan rutin dan pendampingan keluarga.',
        'cats'     => array( 'kesehatan' ),
        'label'    => 'Fokus Layanan',
        'featured' => '',
        'editor'   => '',
        'breaking' => '',
        'content'  => array(
            'Klinik pratama di lingkungan Persyarikatan memiliki posisi penting dalam rantai layanan kesehatan warga. Ia dekat dengan rumah, mengenal kebiasaan pasien, dan sering menjadi pintu pertama ketika keluarga membutuhkan pertolongan. Karena itu, fungsi klinik tidak cukup hanya mengobati keluhan yang sudah muncul.',
            'Edukasi pencegahan mulai diperkuat melalui konsultasi singkat, kelas keluarga sehat, dan pengingat pemeriksaan rutin. Pola ini membantu warga memahami faktor risiko sejak awal, mulai dari tekanan darah, gula darah, pola makan, sampai kebiasaan istirahat.',
        ),
    ),
    array(
        'slug'     => 'tarjih-muda-membaca-ulang-etika-digital-warga-persyarikatan',
        'title'    => 'Tarjih Muda Membaca Ulang Etika Digital Warga Persyarikatan',
        'excerpt'  => 'Percakapan digital membutuhkan adab baru: tabayyun, proporsional, dan menjaga kemaslahatan bersama.',
        'cats'     => array( 'tarjih', 'pendidikan' ),
        'label'    => 'Tarjih Digital',
        'featured' => '',
        'editor'   => '1',
        'breaking' => '1',
        'content'  => array(
            'Ruang digital membuat setiap orang dapat menjadi penyebar informasi. Kelebihan ini membawa manfaat besar, tetapi juga membuka risiko salah kutip, potongan konteks, dan respons tergesa-gesa. Di tengah arus itu, etika digital menjadi bagian dari dakwah yang tidak bisa ditunda.',
            'Semangat tarjih dapat diterjemahkan ke dalam kebiasaan sederhana: memeriksa sumber, membaca utuh sebelum membagikan, membedakan kritik dan hinaan, serta memahami dampak sosial dari sebuah unggahan.',
        ),
    ),
    array(
        'slug'     => 'koperasi-pemuda-muhammadiyah-menghubungkan-usaha-kecil-dan-pasar-lokal',
        'title'    => 'Koperasi Pemuda Muhammadiyah Menghubungkan Usaha Kecil dan Pasar Lokal',
        'excerpt'  => 'Koperasi pemuda dapat menjadi jembatan antara produksi kecil, kebutuhan warga, dan pasar lokal yang lebih adil.',
        'cats'     => array( 'ekonomi', 'kabar-persyarikatan' ),
        'label'    => 'Ekonomi Warga',
        'featured' => '',
        'editor'   => '',
        'breaking' => '1',
        'content'  => array(
            'Usaha kecil di tingkat ranting dan cabang sering memiliki masalah yang sama: produk ada, pembeli ada, tetapi jaringan distribusi belum tertata. Koperasi pemuda dapat mengambil peran sebagai penghubung yang membuat pertemuan antara produsen dan pasar berlangsung lebih teratur.',
            'Model yang mulai dibicarakan adalah katalog bersama, pemesanan kolektif, dan titik ambil di kantor komunitas. Cara ini sederhana, tetapi cukup membantu pelaku usaha rumahan mengurangi biaya promosi dan memastikan produk mereka dilihat oleh warga sekitar.',
        ),
    ),
    array(
        'slug'     => 'relawan-muhammadiyah-menyiapkan-peta-respons-cepat-berbasis-kampung',
        'title'    => 'Relawan Muhammadiyah Menyiapkan Peta Respons Cepat Berbasis Kampung',
        'excerpt'  => 'Peta respons cepat membantu relawan mengenali titik rawan, sumber daya lokal, dan jalur komunikasi ketika keadaan darurat terjadi.',
        'cats'     => array( 'kabar-persyarikatan' ),
        'label'    => 'Kesiapsiagaan',
        'featured' => '1',
        'editor'   => '',
        'breaking' => '1',
        'content'  => array(
            'Kesiapsiagaan tidak selalu dimulai dari alat besar. Sering kali ia dimulai dari peta sederhana: siapa yang memiliki kendaraan, titik mana yang mudah tergenang, rumah mana yang dihuni lansia, dan nomor kontak mana yang harus dihubungi lebih dulu.',
            'Relawan Muhammadiyah di tingkat kampung dapat menyusun peta respons cepat bersama warga. Informasi ini tidak perlu rumit, tetapi harus diperbarui secara berkala. Ketika bencana atau situasi darurat terjadi, relawan tidak memulai dari nol.',
        ),
    ),
    array(
        'slug'     => 'sekolah-sungai-menjadi-ruang-belajar-ekologi-bagi-anak-anak',
        'title'    => 'Sekolah Sungai Menjadi Ruang Belajar Ekologi bagi Anak-Anak',
        'excerpt'  => 'Belajar lingkungan akan lebih melekat ketika anak-anak melihat langsung hubungan antara sungai, sampah, air bersih, dan kehidupan warga.',
        'cats'     => array( 'pendidikan' ),
        'label'    => 'Pendidikan Lingkungan',
        'featured' => '',
        'editor'   => '',
        'breaking' => '',
        'content'  => array(
            'Sekolah sungai mempertemukan anak-anak dengan ekologi yang dekat dengan kehidupan sehari-hari. Mereka belajar bahwa sungai bukan hanya aliran air di belakang rumah, tetapi bagian dari kesehatan kampung, kebersihan lingkungan, dan ketersediaan air bersih.',
            'Kegiatan dapat dibuat sederhana: mengamati warna air, mencatat jenis sampah, mengenal tanaman bantaran, dan berdiskusi tentang kebiasaan warga. Dari pengamatan itu, anak-anak belajar menyusun pertanyaan dan mencari solusi yang mungkin dilakukan di rumah.',
        ),
    ),
    array(
        'slug'     => 'panggung-budaya-ranting-menghidupkan-kembali-ruang-bertemu-warga',
        'title'    => 'Panggung Budaya Ranting Menghidupkan Kembali Ruang Bertemu Warga',
        'excerpt'  => 'Kegiatan budaya di tingkat ranting dapat menjadi cara lembut untuk mempertemukan warga lintas usia dan memperkuat kohesi sosial.',
        'cats'     => array( 'kabar-persyarikatan' ),
        'label'    => 'Budaya Warga',
        'featured' => '',
        'editor'   => '',
        'breaking' => '',
        'content'  => array(
            'Ranting adalah ruang sosial yang sangat dekat dengan warga. Ketika panggung budaya dihidupkan, anak-anak, remaja, orang tua, dan tokoh kampung punya alasan untuk berkumpul tanpa harus menunggu agenda formal yang besar.',
            'Isi panggung tidak harus megah. Pembacaan puisi, musik akustik, pameran karya siswa, cerita sejarah kampung, atau bazar kecil sudah cukup untuk membuka percakapan. Dari sana, warga dapat saling mengenal ulang dan membangun kepercayaan.',
        ),
    ),
    array(
        'slug'     => 'kelas-literasi-keuangan-keluarga-mendorong-keputusan-ekonomi-yang-sehat',
        'title'    => 'Kelas Literasi Keuangan Keluarga Mendorong Keputusan Ekonomi yang Sehat',
        'excerpt'  => 'Literasi keuangan keluarga membantu warga membedakan kebutuhan, keinginan, dana darurat, dan rencana usaha kecil.',
        'cats'     => array( 'ekonomi', 'aisyiyah' ),
        'label'    => 'Literasi Keluarga',
        'featured' => '',
        'editor'   => '',
        'breaking' => '',
        'content'  => array(
            'Banyak keputusan ekonomi keluarga dibuat dalam tekanan harian. Kebutuhan sekolah, biaya kesehatan, cicilan, dan harga bahan pokok sering datang bersamaan. Karena itu, literasi keuangan perlu dibawa ke ruang yang akrab dan tidak menghakimi.',
            'Kelas kecil di tingkat komunitas dapat membahas pencatatan sederhana, pembagian pos kebutuhan, dana darurat, dan risiko pinjaman konsumtif. Materinya tidak perlu rumit; yang penting membantu keluarga melihat pola pengeluaran dan membuat keputusan lebih tenang.',
        ),
    ),
    array(
        'slug'     => 'layanan-konseling-remaja-menguatkan-ruang-aman-di-sekolah',
        'title'    => 'Layanan Konseling Remaja Menguatkan Ruang Aman di Sekolah',
        'excerpt'  => 'Sekolah membutuhkan ruang dengar yang ramah agar remaja dapat bercerita lebih awal sebelum masalah berkembang menjadi krisis.',
        'cats'     => array( 'kesehatan', 'pendidikan' ),
        'label'    => 'Kesehatan Remaja',
        'featured' => '',
        'editor'   => '1',
        'breaking' => '1',
        'content'  => array(
            'Remaja menghadapi tekanan yang tidak selalu terlihat dari luar. Tugas sekolah, relasi pertemanan, ekspektasi keluarga, dan paparan media sosial dapat menumpuk menjadi beban yang sulit diceritakan. Sekolah perlu menyediakan ruang aman yang mudah dijangkau.',
            'Layanan konseling tidak harus menunggu masalah besar. Guru, konselor, dan wali kelas dapat membangun kebiasaan check-in ringan, mengenali perubahan perilaku, dan membuka jalur rujukan ketika diperlukan. Yang paling penting adalah memastikan siswa merasa didengar.',
        ),
    ),
);

$created = 0;
$updated = 0;

foreach ( $posts as $index => $item ) {
    $existing = get_page_by_path( $item['slug'], OBJECT, 'post' );
    $content  = '';

    foreach ( $item['content'] as $paragraph ) {
        $content .= '<p>' . esc_html( $paragraph ) . '</p>' . "\n";
    }

    $timestamp = strtotime( '-' . ( $index + 1 ) . ' hours' );
    $post_data = array(
        'post_title'   => $item['title'],
        'post_name'    => $item['slug'],
        'post_excerpt' => $item['excerpt'],
        'post_content' => $content,
        'post_status'  => 'publish',
        'post_type'    => 'post',
        'post_author'  => 1,
        'post_date'    => date( 'Y-m-d H:i:s', $timestamp ),
        'post_date_gmt' => gmdate( 'Y-m-d H:i:s', $timestamp ),
    );

    if ( $existing ) {
        $post_data['ID'] = $existing->ID;
        $post_id         = wp_update_post( $post_data, true );
        $updated++;
    } else {
        $post_id = wp_insert_post( $post_data, true );
        $created++;
    }

    if ( is_wp_error( $post_id ) ) {
        fwrite( STDERR, $post_id->get_error_message() . PHP_EOL );
        exit( 1 );
    }

    $term_ids = array();

    foreach ( $item['cats'] as $cat_slug ) {
        if ( isset( $category_ids[ $cat_slug ] ) ) {
            $term_ids[] = $category_ids[ $cat_slug ];
        }
    }

    wp_set_post_categories( $post_id, $term_ids, false );

    update_post_meta( $post_id, '_newsmu_demo_content', 'original-newsmu' );
    update_post_meta( $post_id, '_newsmu_original_demo_slug', $item['slug'] );
    update_post_meta( $post_id, '_newsmu_editorial_label', $item['label'] );
    update_post_meta( $post_id, '_newsmu_is_featured', $item['featured'] );
    update_post_meta( $post_id, '_newsmu_is_editor_pick', $item['editor'] );
    update_post_meta( $post_id, '_newsmu_is_breaking', $item['breaking'] );
    delete_post_meta( $post_id, '_newsmu_source_name' );
    delete_post_meta( $post_id, '_newsmu_source_url' );
    delete_post_meta( $post_id, '_newsmu_demo_source_name' );
    delete_post_meta( $post_id, '_newsmu_demo_source_url' );
}

echo sprintf( "original demo posts created=%d updated=%d\n", $created, $updated );
