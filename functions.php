<?php
/**
 * BIOMASS ENERGY & AI — functions.php
 *
 * Architecture (inspired by Astra):
 *  • All settings live in ONE option array: get_option('mitsue_options').
 *  • mitsue_get() / mitsue_rows() read from that array with built-in defaults.
 *  • Customizer controls live in inc/customizer/ config classes.
 *  • Dynamic CSS is generated from option values by Mitsue_Dynamic_CSS.
 *  • Content settings live in Settings → Mitsue Content (inc/admin-page.php).
 *
 * @package Mitsue
 */

if ( ! defined( 'MITSUE_VERSION' ) ) define( 'MITSUE_VERSION', '2.1.1' );
if ( ! defined( 'MITSUE_DIR' ) )     define( 'MITSUE_DIR', get_stylesheet_directory() );
if ( ! defined( 'MITSUE_URI' ) )     define( 'MITSUE_URI', get_stylesheet_directory_uri() );

/* ── Theme supports ─────────────────────────────────────────────────────── */
add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'style', 'script', 'caption', 'comment-list', 'comment-form', 'gallery', 'search-form' ] );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	register_nav_menus( [
		'primary' => __( 'Primary navigation', 'mitsue' ),
		'footer'  => __( 'Footer navigation', 'mitsue' ),
	] );
} );

/* ── Enqueue front-end assets ───────────────────────────────────────────── */
/* JP fonts with font-display:optional — loads without blocking, no swap = no CLS */
add_action( 'wp_head', function () {
	// display=optional: browser uses font only if cached/fast; no swap, no layout shift
	$jp_url = 'https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@400;500&family=Noto+Sans+JP:wght@400&display=optional';
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	echo '<link rel="stylesheet" href="' . esc_url( $jp_url ) . '" media="print" onload="this.media=\'all\'">' . "\n";
	echo '<noscript><link rel="stylesheet" href="' . esc_url( $jp_url ) . '"></noscript>' . "\n";
	// Preload the two most-visible Latin fonts (Cormorant regular + IBM Plex Sans regular)
	echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url( get_stylesheet_directory_uri() . '/assets/fonts/co3bmX5slCNuHLi8bLeY9MK7whWMhyjYqXtK.woff2' ) . '">' . "\n";
	echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url( get_stylesheet_directory_uri() . '/assets/fonts/zYXzKVElMYYaJe8bpLHnCwDKr932-G7dytD-Dmu1syxeKYY.woff2' ) . '">' . "\n";
}, 1 );

/* ── SEO: drop the users sitemap (avoids exposing WP usernames via /author/) ── */
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );

/* ── SEO: title, meta description, Open Graph, canonical ───────────────── */
remove_action( 'wp_head', 'rel_canonical' ); // avoid duplicate <link rel="canonical"> (theme emits its own below)

add_filter( 'document_title_parts', function ( $parts ) {
	if ( is_front_page() ) {
		$parts = [ 'title' => '御杖村バイオマスエネルギー＆AIプロジェクト | 奈良県御杖村' ];
	} else {
		$parts['site'] = '御杖村バイオマス＆AIプロジェクト'; // searchable suffix instead of blogname "BIOMASS ENERGY & AI"
	}
	return $parts;
} );

/* ── SEO: site is Japanese by default (footer JS switches lang on toggle) ── */
add_filter( 'language_attributes', function () {
	return 'lang="ja"';
} );

add_action( 'wp_head', function () {
	$is_home       = is_front_page();
	$is_mitsue_kun = is_page( 'mitsue-kun' );
	$is_join       = is_page( 'join' );
	if ( $is_home ) {
		$desc = '奈良県御杖村で進む地域主導のバイオマスエネルギー＆AIデータセンター構想。森林資源を活用し、再生可能エネルギーと地方創生を両立する25年計画。';
	} elseif ( $is_mitsue_kun ) {
		$desc = 'みつえくん（Mitsue-kun）とは、御杖村バイオマスエネルギー＆AIプロジェクトのCC0マスコットキャラクター。デザインの意味と由来、なかまの べばくん・ひのこちゃん・たこくんを紹介します。';
	} elseif ( $is_join ) {
		$desc = '奈良県御杖村で森を再生し、バイオマスエネルギーとAIデータセンターで村を元気にする仲間を募集しています。林業・移住支援制度の活用もお手伝いします。';
	} else {
		$desc = wp_strip_all_tags( get_the_excerpt() );
	}
	$title   = $is_home ? '御杖村バイオマスエネルギー＆AIプロジェクト | 奈良県御杖村' : wp_get_document_title();
	$url     = $is_home ? home_url( '/' ) : get_permalink();
	if ( $is_mitsue_kun ) {
		$image = MITSUE_URI . '/assets/images/og-mitsue-kun.jpg';
		$img_w = 1200; $img_h = 630; $img_alt = 'みつえくんと なかまたち（べばくん・ひのこちゃん・たこくん）';
	} else {
		$image = MITSUE_URI . '/assets/images/mitsue04.jpg';
		$img_w = 0; $img_h = 0; $img_alt = '御杖村バイオマスエネルギー＆AIプロジェクト';
	}

	echo "\n" . '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	if ( $img_w ) {
		echo '<meta property="og:image:width" content="' . $img_w . '">' . "\n";
		echo '<meta property="og:image:height" content="' . $img_h . '">' . "\n";
	}
	echo '<meta property="og:image:alt" content="' . esc_attr( $img_alt ) . '">' . "\n";
	echo '<meta property="og:site_name" content="御杖村バイオマスエネルギー＆AIプロジェクト">' . "\n";
	echo '<meta property="og:locale" content="ja_JP">' . "\n";
	echo '<meta property="og:locale:alternate" content="en_US">' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:image" content="' . esc_url( $image ) . '">' . "\n";

	if ( $is_home ) {
		echo '<meta name="keywords" content="Rob Oudendijk, ロブ・アウデンダイク, Henry Seiichi Takata, 高田誠一, Ray Ozzie, レイ・オジー, Takuo Dome, 堂目卓生, Elvin Zoet, エルヴィン・ズート, Yoshiko Zoet-Susuki, 鈴木佳子, Joi Ito, 伊藤穰一, 御杖村, Mitsue Village, バイオマスエネルギー, biomass energy, AI data center, 奈良県">' . "\n";

		$json_ld = [
			'@context' => 'https://schema.org',
			'@type'    => 'Organization',
			'name'     => 'BIOMASS ENERGY & AI — Mitsue Village Project',
			'alternateName' => '御杖村バイオマスエネルギー＆AIプロジェクト',
			'url'      => home_url( '/' ),
			'logo'     => MITSUE_URI . '/assets/images/mitsue04.jpg',
			'description' => '森林再生、分散型再生可能エネルギー、地域所有のデータセンターを統合した農山村再生モデル。',
			'address'  => [
				'@type'         => 'PostalAddress',
				'addressLocality' => '御杖村',
				'addressRegion'   => '奈良県',
				'addressCountry'  => 'JP',
			],
			'sameAs'   => [
				'https://www.vill.mitsue.nara.jp/',
			],
			'member'   => [
				[
					'@type'    => 'Person',
					'name'     => 'Rob Oudendijk',
					'alternateName' => 'ロブ・アウデンダイク',
					'jobTitle' => 'Founder',
					'url'      => 'https://about.me/robouden',
				],
				[
					'@type'    => 'Person',
					'name'     => 'Henry Seiichi Takata',
					'alternateName' => '高田誠一',
					'jobTitle' => 'Advisory Board Member',
				],
				[
					'@type'    => 'Person',
					'name'     => 'Ray Ozzie',
					'alternateName' => 'レイ・オジー',
					'jobTitle' => 'Advisory Board Member',
					'url'      => 'https://en.wikipedia.org/wiki/Ray_Ozzie',
				],
				[
					'@type'    => 'Person',
					'name'     => 'Takuo Dome',
					'alternateName' => '堂目卓生',
					'jobTitle' => 'Advisory Board Member',
				],
				[
					'@type'    => 'Person',
					'name'     => 'Elvin Zoet',
					'alternateName' => 'エルヴィン・ズート',
					'jobTitle' => 'Advisory Board Member',
				],
				[
					'@type'    => 'Person',
					'name'     => 'Yoshiko Zoet-Susuki',
					'alternateName' => '鈴木佳子（ズート）',
					'jobTitle' => 'Advisory Board Member',
				],
			],
			'mentions' => [
				[
					'@type'    => 'Person',
					'name'     => 'Joi Ito',
					'alternateName' => '伊藤穰一',
					'description' => 'Referral / inspiration contact for outreach; not yet a formal advisor or partner.',
				],
			],
		];
		echo '<script type="application/ld+json">' . wp_json_encode( $json_ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";

		$site_ld = [
			'@context'      => 'https://schema.org',
			'@type'         => 'WebSite',
			'name'          => '御杖村バイオマスエネルギー＆AIプロジェクト',
			'alternateName' => [ 'Mitsue Village Biomass Energy & AI Project', 'mitsue.it' ],
			'url'           => home_url( '/' ),
			'inLanguage'    => [ 'ja', 'en' ],
		];
		echo '<script type="application/ld+json">' . wp_json_encode( $site_ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}

	if ( $is_mitsue_kun ) {
		$json_ld = [
			'@context'      => 'https://schema.org',
			'@type'         => 'Person',
			'name'          => 'Mitsue-kun',
			'alternateName' => [ 'みつえくん', '御杖くん' ],
			'description'   => 'Mitsue-kun (みつえくん) is a CC0-licensed mascot character created for the Mitsue Village biomass energy & AI data center project, paired with the village\'s official character Tsuemi-chan.',
			'url'           => get_permalink(),
			'image'         => MITSUE_URI . '/assets/images/Mitsue-kun_16-removebg-preview.png',
			'creator'       => [
				'@type' => 'Organization',
				'name'  => 'BIOMASS ENERGY & AI — Mitsue Village Project',
			],
			'knows'         => [
				[ '@type' => 'Person', 'name' => 'Beba-kun', 'alternateName' => 'べばくん', 'description' => 'Beaver harvester who looks after the forest', 'image' => MITSUE_URI . '/assets/images/beba-kun.png' ],
				[ '@type' => 'Person', 'name' => 'Hinoko-chan', 'alternateName' => 'ひのこちゃん', 'description' => 'Firebird of biomass combined heat and power', 'image' => MITSUE_URI . '/assets/images/hinoko-chan.png' ],
				[ '@type' => 'Person', 'name' => 'Tako-kun', 'alternateName' => 'たこくん', 'description' => 'Octopus with eight brains, the AI data center', 'image' => MITSUE_URI . '/assets/images/tako-kun.png' ],
			],
		];
		echo '<script type="application/ld+json">' . wp_json_encode( $json_ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
}, 2 );

add_action( 'wp_enqueue_scripts', function () {
	// Latin fonts self-hosted — no external request, no render block
	wp_enqueue_style(
		'mitsue-fonts',
		MITSUE_URI . '/assets/fonts/latin-fonts.css',
		[], MITSUE_VERSION
	);
	wp_enqueue_style( 'mitsue', get_stylesheet_uri(), [ 'mitsue-fonts' ], MITSUE_VERSION );

	// Dynamic CSS overrides from Customizer (colours, etc.).
	$dynamic = Mitsue_Dynamic_CSS::get_instance()->generate();
	if ( $dynamic ) {
		wp_add_inline_style( 'mitsue', $dynamic );
	}
	wp_enqueue_script( 'mitsue-lightbox', MITSUE_URI . '/assets/lightbox.js', [], MITSUE_VERSION, true );
	wp_enqueue_script( 'mitsue-nav', MITSUE_URI . '/assets/nav.js', [], MITSUE_VERSION, true );
} );

/* ── Options helper ─────────────────────────────────────────────────────── */

/**
 * Central option store — everything in one WP option.
 * Returns the full array, or a single key when $key is given.
 */
function mitsue_options( string $key = '' ) {
	static $opts = null;
	if ( $opts === null ) {
		$opts = (array) get_option( 'mitsue_options', [] );
	}
	if ( $key === '' ) return $opts;
	return $opts[ $key ] ?? null;
}

/**
 * Get a scalar option value, with fallback default.
 */
function mitsue_get( string $key, string $default = '' ): string {
	$val = mitsue_options( $key );
	return ( $val !== null && $val !== '' ) ? (string) $val : $default;
}

/**
 * Get a repeater (returns array of row arrays), with fallback defaults.
 * Stored as a JSON string under the same key.
 */
function mitsue_rows( string $key, array $defaults = [] ): array {
	$raw = mitsue_options( $key );
	if ( is_string( $raw ) && $raw !== '' ) {
		$decoded = json_decode( $raw, true );
		if ( is_array( $decoded ) && count( $decoded ) ) return $decoded;
	}
	return $defaults;
}

/* ── IndexNow (Bing/Yandex/Seznam/Naver instant URL submission) ─────────── */
if ( ! defined( 'MITSUE_INDEXNOW_KEY' ) ) define( 'MITSUE_INDEXNOW_KEY', '0ab6f88106194389a64eec78860dcb0a' );

add_action( 'init', function () {
	add_rewrite_rule( '^' . MITSUE_INDEXNOW_KEY . '\.txt$', 'index.php?mitsue_indexnow=1', 'top' );
	add_rewrite_tag( '%mitsue_indexnow%', '([^&]+)' );
} );

add_action( 'template_redirect', function () {
	if ( get_query_var( 'mitsue_indexnow' ) ) {
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo MITSUE_INDEXNOW_KEY;
		exit;
	}
} );

add_filter( 'redirect_canonical', function ( $redirect_url ) {
	return get_query_var( 'mitsue_indexnow' ) ? false : $redirect_url;
} );

/**
 * Ping IndexNow with the given URLs (fans out to Bing, Yandex, Seznam, Naver).
 */
function mitsue_indexnow_submit( array $urls ) {
	if ( empty( $urls ) ) return;
	wp_remote_post( 'https://api.indexnow.org/indexnow', [
		'timeout'  => 5,
		'blocking' => false,
		'headers'  => [ 'Content-Type' => 'application/json; charset=utf-8' ],
		'body'     => wp_json_encode( [
			'host'        => wp_parse_url( home_url(), PHP_URL_HOST ),
			'key'         => MITSUE_INDEXNOW_KEY,
			'keyLocation' => home_url( '/' . MITSUE_INDEXNOW_KEY . '.txt' ),
			'urlList'     => array_values( $urls ),
		] ),
	] );
}

// Content edited via Settings → Mitsue Content updates this single option — ping on every save.
add_action( 'update_option_mitsue_options', function () {
	mitsue_indexnow_submit( [ home_url( '/' ) ] );
} );

// Cover normal posts/pages too, in case any are added later.
add_action( 'transition_post_status', function ( $new_status, $old_status, $post ) {
	if ( $new_status === 'publish' ) {
		mitsue_indexnow_submit( [ get_permalink( $post ) ] );
	}
}, 10, 3 );

/* ── Redirect old default-WP-install slug "/sample-page/" to "/join/" ───── */
add_action( 'template_redirect', function () {
	if ( untrailingslashit( wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ) ) === '/sample-page' ) {
		wp_safe_redirect( home_url( '/join/' ), 301 );
		exit;
	}
} );

/* ── Load inc files ─────────────────────────────────────────────────────── */
require_once MITSUE_DIR . '/inc/class-mitsue-dynamic-css.php';
require_once MITSUE_DIR . '/inc/class-mitsue-customizer.php';

if ( is_admin() ) {
	require_once MITSUE_DIR . '/inc/class-mitsue-admin-page.php';
}
