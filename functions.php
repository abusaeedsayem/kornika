<?php
/**
 * Kornika Theme Functions
 *
 * @package Kornika
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

/* =========================================================
   CONSTANTS
   ========================================================= */
define( 'KORNIKA_VERSION', '1.0.0' );
define( 'KORNIKA_DIR',     get_template_directory() );
define( 'KORNIKA_URI',     get_template_directory_uri() );

/* =========================================================
   INCLUDES
   ========================================================= */
require_once KORNIKA_DIR . '/inc/nav-fallback.php';
require_once KORNIKA_DIR . '/inc/legal-pages.php';
require_once KORNIKA_DIR . '/inc/submissions.php';

/* =========================================================
   THEME SETUP
   ========================================================= */
function kornika_setup() {
	// Translations
	load_theme_textdomain( 'kornika', KORNIKA_DIR . '/languages' );

	// Title tag managed by WordPress
	add_theme_support( 'title-tag' );

	// Featured images
	add_theme_support( 'post-thumbnails' );
	add_image_size( 'kornika-card',    640, 360, true );
	add_image_size( 'kornika-hero',   1280, 720, true );
	add_image_size( 'kornika-thumb',   300, 200, true );
	add_image_size( 'kornika-square',  400, 400, true );

	// Custom logo
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	// HTML5 support
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	// Responsive embeds
	add_theme_support( 'responsive-embeds' );

	// Block editor stylesheet
	add_theme_support( 'editor-styles' );
	add_editor_style( 'editor-style.css' );

	// Wide / full alignment
	add_theme_support( 'align-wide' );

	// Navigation menus
	register_nav_menus( array(
		'primary'         => __( 'Primary Navigation', 'kornika' ),
		'footer-read'     => __( 'Footer — পড়ুন', 'kornika' ),
		'footer-write'    => __( 'Footer — লিখুন', 'kornika' ),
		'footer-magazine' => __( 'Footer — Magazine', 'kornika' ),
	) );
}
add_action( 'after_setup_theme', 'kornika_setup' );

/* =========================================================
   ENQUEUE SCRIPTS & STYLES
   ========================================================= */
function kornika_enqueue_assets() {
	// Google Fonts — Anek Bangla, Noto Sans Bengali, Noto Serif Bengali, Noto Serif, Galada
	wp_enqueue_style(
		'kornika-google-fonts',
		'https://fonts.googleapis.com/css2?family=Anek+Bangla:wght@400;600;700;800&family=Noto+Sans+Bengali:wght@400;600;700;800&family=Noto+Serif+Bengali:wght@400;700&family=Noto+Serif:ital,wght@0,400;0,700;1,400&family=Galada&display=swap',
		array(),
		null
	);

	// Main stylesheet
	wp_enqueue_style(
		'kornika-style',
		get_stylesheet_uri(),
		array( 'kornika-google-fonts' ),
		KORNIKA_VERSION
	);

	// Inline Customizer CSS variables
	wp_add_inline_style( 'kornika-style', kornika_customizer_css() );

	// Theme JavaScript
	wp_enqueue_script(
		'kornika-main',
		KORNIKA_URI . '/assets/js/main.js',
		array(),
		KORNIKA_VERSION,
		true
	);
	wp_localize_script( 'kornika-main', 'kornikaAjax', array(
		'url'   => admin_url( 'admin-ajax.php' ),
		'nonce' => wp_create_nonce( 'kornika_ajax' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'kornika_enqueue_assets' );

/* =========================================================
   CUSTOMIZER CSS VARIABLES OUTPUT
   ========================================================= */
function kornika_customizer_css() {
	$c = function( $key ) {
		return get_theme_mod( 'kornika_color_' . $key, kornika_color_defaults()[ $key ] );
	};

	return sprintf(
		':root {
			--color-paper:       %1$s;
			--color-navy:        %2$s;
			--color-sky:         %3$s;
			--color-sky-light:   %4$s;
			--color-sky-deep:    %5$s;
			--color-sky-night:   %6$s;
			--color-sky-tint:    %7$s;
			--color-red:         %8$s;
			--color-red-deep:    %9$s;
			--color-red-dark:    %10$s;
			--color-pink:        %11$s;
			--color-peach:       %12$s;
			--color-peach-light: %13$s;
			--color-peach-deep:  %14$s;
			--color-ink2:        %15$s;
			--color-hairline:    %16$s;
		}',
		esc_attr( $c('paper') ),
		esc_attr( $c('navy') ),
		esc_attr( $c('sky') ),
		esc_attr( $c('sky_light') ),
		esc_attr( $c('sky_deep') ),
		esc_attr( $c('sky_night') ),
		esc_attr( $c('sky_tint') ),
		esc_attr( $c('red') ),
		esc_attr( $c('red_deep') ),
		esc_attr( $c('red_dark') ),
		esc_attr( $c('pink') ),
		esc_attr( $c('peach') ),
		esc_attr( $c('peach_light') ),
		esc_attr( $c('peach_deep') ),
		esc_attr( $c('ink2') ),
		esc_attr( $c('hairline') )
	);
}

/* =========================================================
   DEFAULT COLOUR MAP
   ========================================================= */
function kornika_color_defaults() {
	return array(
		'paper'       => '#FFFBF4',
		'navy'        => '#13212C',
		'sky'         => '#2DAAE2',
		'sky_light'   => '#7CCBEE',
		'sky_deep'    => '#1A86C2',
		'sky_night'   => '#12304A',
		'sky_tint'    => '#DDF1FA',
		'red'         => '#CB1B32',
		'red_deep'    => '#B0162B',
		'red_dark'    => '#7A1022',
		'pink'        => '#F08D90',
		'peach'       => '#EFC08D',
		'peach_light' => '#FBEBD8',
		'peach_deep'  => '#E39A6A',
		'ink2'        => '#4D5A63',
		'hairline'    => '#E8DCCB',
	);
}

/* =========================================================
   HOMEPAGE SECTIONS REGISTRY & HELPERS
   ========================================================= */
/**
 * Sanitizes checkbox inputs.
 */
function kornika_sanitize_checkbox( $checked ) {
	return ( ( isset( $checked ) && true === (bool) $checked ) ? true : false );
}

/**
 * Returns all homepage sections and their default configuration.
 */
function kornika_get_homepage_sections() {
	return array(
		'hero' => array(
			'title'           => __( '১. হিরো প্যানেল (Hero)', 'kornika' ),
			'default_show'    => true,
			'default_kicker'  => '',
			'default_heading' => 'বাংলা সাহিত্যের নতুন হাওয়া',
		),
		'ajker_pata' => array(
			'title'           => __( '২. আজকের পাতা', 'kornika' ),
			'default_show'    => true,
			'default_kicker'  => 'আজকের আয়োজন',
			'default_heading' => 'আজকের পাতা',
		),
		'sompadoker_pochondo' => array(
			'title'           => __( '৩. সম্পাদকের পছন্দ', 'kornika' ),
			'default_show'    => true,
			'default_kicker'  => 'নির্বাচিত রচনা',
			'default_heading' => 'সম্পাদকের পছন্দ',
		),
		'dharabahik' => array(
			'title'           => __( '৪. ধারাবাহিক', 'kornika' ),
			'default_show'    => true,
			'default_kicker'  => 'উপন্যাস ও পর্ব',
			'default_heading' => 'ধারাবাহিক',
		),
		'golper_pata' => array(
			'title'           => __( '৫. গল্পের পাতা', 'kornika' ),
			'default_show'    => true,
			'default_kicker'  => 'কথাসাহিত্য',
			'default_heading' => 'গল্পের পাতা',
		),
		'sommanito_lekhok' => array(
			'title'           => __( '৬. সম্মানিত লেখক', 'kornika' ),
			'default_show'    => true,
			'default_kicker'  => 'আমাদের গুণী লেখক',
			'default_heading' => 'সম্মানিত লেখক',
		),
		'kobitar_pata' => array(
			'title'           => __( '৭. কবিতার পাতা', 'kornika' ),
			'default_show'    => true,
			'default_kicker'  => 'পদ্য ও সুর',
			'default_heading' => 'কবিতার পাতা',
		),
		'bhuter_golpo' => array(
			'title'           => __( '৮. ভূতের গল্প', 'kornika' ),
			'default_show'    => true,
			'default_kicker'  => 'রহস্য ও রোমাঞ্চ',
			'default_heading' => 'ভূতের গল্প',
		),
		'chotoder_pata' => array(
			'title'           => __( '৯. ছোটদের পাতা', 'kornika' ),
			'default_show'    => true,
			'default_kicker'  => 'কিশোর সাহিত্য',
			'default_heading' => 'ছোটদের পাতা',
		),
		'pathaker_chithi' => array(
			'title'           => __( '১০. পাঠকের চিঠি', 'kornika' ),
			'default_show'    => true,
			'default_kicker'  => 'মতামত ও প্রতিক্রিয়া',
			'default_heading' => 'পাঠকের চিঠি',
		),
		'newsletter' => array(
			'title'           => __( '১১. নিউজলেটার', 'kornika' ),
			'default_show'    => true,
			'default_kicker'  => 'সরাসরি ইনবক্সে',
			'default_heading' => 'কর্ণিকা সাহিত্য বার্তা',
		),
		'jene_rakhun' => array(
			'title'           => __( '১২. জেনে রাখুন', 'kornika' ),
			'default_show'    => true,
			'default_kicker'  => 'সাহিত্য ও সংস্কৃতি চর্চা',
			'default_heading' => 'জেনে রাখুন',
		),
		'bhramaner_daktikit' => array(
			'title'           => __( '১৩. ভ্রমণের ডাকটিকিট', 'kornika' ),
			'default_show'    => true,
			'default_kicker'  => 'দেশ-বিদেশ',
			'default_heading' => 'ভ্রমণের ডাকটিকিট',
		),
		'notun_kolom' => array(
			'title'           => __( '১৪. নতুন কলম', 'kornika' ),
			'default_show'    => true,
			'default_kicker'  => 'উদীয়মান প্রতিভা',
			'default_heading' => 'নতুন কলম',
		),
		'ajker_khela' => array(
			'title'           => __( '১৫. আজকের খেলা (প্লেসহোল্ডার)', 'kornika' ),
			'default_show'    => true,
			'default_kicker'  => 'বুদ্ধি ও বিনোদন',
			'default_heading' => 'আজকের খেলা',
		),
	);
}

/* =========================================================
   CUSTOMIZER REGISTRATION
   ========================================================= */
function kornika_customizer( $wp_customize ) {

	// ── KORNIKA PANEL ──────────────────────────────────────
	$wp_customize->add_panel( 'kornika_panel', array(
		'title'       => __( 'Kornika Theme Options', 'kornika' ),
		'description' => __( 'Control colours, hero text, wordmark, and labels.', 'kornika' ),
		'priority'    => 10,
	) );

	// ── SECTION: Colour Tokens ─────────────────────────────
	$wp_customize->add_section( 'kornika_colors', array(
		'title'    => __( 'Design Tokens — Colours', 'kornika' ),
		'panel'    => 'kornika_panel',
		'priority' => 10,
	) );

	$colour_tokens = array(
		'paper'       => __( 'Paper (background)', 'kornika' ),
		'navy'        => __( 'Navy (primary text)', 'kornika' ),
		'sky'         => __( 'Sky', 'kornika' ),
		'sky_light'   => __( 'Sky Light', 'kornika' ),
		'sky_deep'    => __( 'Sky Deep', 'kornika' ),
		'sky_night'   => __( 'Sky Night', 'kornika' ),
		'sky_tint'    => __( 'Sky Tint', 'kornika' ),
		'red'         => __( 'Red', 'kornika' ),
		'red_deep'    => __( 'Red Deep', 'kornika' ),
		'red_dark'    => __( 'Red Dark', 'kornika' ),
		'pink'        => __( 'Pink', 'kornika' ),
		'peach'       => __( 'Peach', 'kornika' ),
		'peach_light' => __( 'Peach Light', 'kornika' ),
		'peach_deep'  => __( 'Peach Deep', 'kornika' ),
		'ink2'        => __( 'Ink 2 (secondary text)', 'kornika' ),
		'hairline'    => __( 'Hairline (borders)', 'kornika' ),
	);

	$defaults = kornika_color_defaults();
	$priority = 10;

	foreach ( $colour_tokens as $key => $label ) {
		$setting_id = 'kornika_color_' . $key;

		$wp_customize->add_setting( $setting_id, array(
			'default'           => $defaults[ $key ],
			'sanitize_callback' => 'sanitize_hex_color',
			'transport'         => 'postMessage',
		) );

		$wp_customize->add_control( new WP_Customize_Color_Control(
			$wp_customize,
			$setting_id,
			array(
				'label'    => $label,
				'section'  => 'kornika_colors',
				'priority' => $priority,
			)
		) );

		$priority += 5;
	}

	// ── SECTION: Hero Text ─────────────────────────────────
	$wp_customize->add_section( 'kornika_hero', array(
		'title'    => __( 'Hero Section', 'kornika' ),
		'panel'    => 'kornika_panel',
		'priority' => 20,
	) );

	// Hero show/hide toggle
	$wp_customize->add_setting( 'kornika_show_hero', array(
		'default'           => true,
		'sanitize_callback' => 'kornika_sanitize_checkbox',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'kornika_show_hero', array(
		'label'    => __( 'হিরো সেকশন দেখান (Show Hero)', 'kornika' ),
		'section'  => 'kornika_hero',
		'type'     => 'checkbox',
		'priority' => 5,
	) );

	$hero_texts = array(
		'eyebrow' => array(
			'label'   => __( 'Eyebrow label', 'kornika' ),
			'default' => __( 'বাংলা সাহিত্যের নতুন হাওয়া', 'kornika' ),
		),
		'headline' => array(
			'label'   => __( 'Headline', 'kornika' ),
			'default' => __( 'বাংলা সাহিত্যের নতুন হাওয়া', 'kornika' ),
		),
		'intro' => array(
			'label'   => __( 'Intro paragraph', 'kornika' ),
			'default' => __( 'কবিতা, গল্প, প্রবন্ধ, ভ্রমণকাহিনি — সব মিলিয়ে এক অনন্য সাহিত্যের পত্রিকা। প্রতি সপ্তাহে নতুন লেখা, নতুন কণ্ঠ।', 'kornika' ),
		),
		'btn_primary' => array(
			'label'   => __( 'Primary button label (গল্প)', 'kornika' ),
			'default' => __( 'গল্প পড়ুন →', 'kornika' ),
		),
		'btn_secondary' => array(
			'label'   => __( 'Secondary button label (কবিতা)', 'kornika' ),
			'default' => __( 'কবিতা পড়ুন', 'kornika' ),
		),
	);

	$priority = 10;
	foreach ( $hero_texts as $key => $args ) {
		$setting_id = 'kornika_hero_' . $key;

		$wp_customize->add_setting( $setting_id, array(
			'default'           => $args['default'],
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
		) );

		$wp_customize->add_control( $setting_id, array(
			'label'    => $args['label'],
			'section'  => 'kornika_hero',
			'type'     => 'textarea',
			'priority' => $priority,
		) );

		$priority += 5;
	}

	// ── SECTION: Homepage Sections & Order ────────────────
	$wp_customize->add_section( 'kornika_homepage_sections', array(
		'title'       => __( 'Homepage Sections & Order', 'kornika' ),
		'description' => __( 'হোমপেজের প্রতিটি সেকশন চালু/বন্ধ করুন, শিরোনাম ও কিকার পরিবর্তন করুন এবং সেকশনের ক্রম সাজান।', 'kornika' ),
		'panel'       => 'kornika_panel',
		'priority'    => 22,
	) );

	// Section Order Control
	$all_sections  = kornika_get_homepage_sections();
	$default_order = implode( ',', array_keys( $all_sections ) );

	$wp_customize->add_setting( 'kornika_homepage_section_order', array(
		'default'           => $default_order,
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'kornika_homepage_section_order', array(
		'label'       => __( 'সেকশনগুলোর ক্রম (Section Order)', 'kornika' ),
		'description' => __( 'কমা (,) দিয়ে আলাদা করে সেকশন সাজান: hero, ajker_pata, sompadoker_pochondo, dharabahik, golper_pata, sommanito_lekhok, kobitar_pata, bhuter_golpo, chotoder_pata, pathaker_chithi, newsletter, jene_rakhun, bhramaner_daktikit, notun_kolom, ajker_khela', 'kornika' ),
		'section'     => 'kornika_homepage_sections',
		'type'        => 'textarea',
		'priority'    => 5,
	) );

	// Show/hide toggle + Kicker + Heading controls for each section
	$sp = 10;
	foreach ( $all_sections as $sec_id => $sec_data ) {
		if ( 'hero' === $sec_id ) {
			continue;
		}

		// Toggle
		$wp_customize->add_setting( 'kornika_show_' . $sec_id, array(
			'default'           => $sec_data['default_show'],
			'sanitize_callback' => 'kornika_sanitize_checkbox',
		) );
		$wp_customize->add_control( 'kornika_show_' . $sec_id, array(
			'label'    => sprintf( __( 'দেখান: %s', 'kornika' ), $sec_data['title'] ),
			'section'  => 'kornika_homepage_sections',
			'type'     => 'checkbox',
			'priority' => $sp++,
		) );

		// Kicker & Heading (only if not hero, since hero has its own dedicated section)
		if ( 'hero' !== $sec_id ) {
			$wp_customize->add_setting( 'kornika_kicker_' . $sec_id, array(
				'default'           => $sec_data['default_kicker'],
				'sanitize_callback' => 'sanitize_text_field',
			) );
			$wp_customize->add_control( 'kornika_kicker_' . $sec_id, array(
				'label'    => sprintf( __( '%s — কিকার (Kicker)', 'kornika' ), $sec_data['title'] ),
				'section'  => 'kornika_homepage_sections',
				'type'     => 'text',
				'priority' => $sp++,
			) );

			$wp_customize->add_setting( 'kornika_heading_' . $sec_id, array(
				'default'           => $sec_data['default_heading'],
				'sanitize_callback' => 'sanitize_text_field',
			) );
			$wp_customize->add_control( 'kornika_heading_' . $sec_id, array(
				'label'    => sprintf( __( '%s — মূল শিরোনাম (Heading)', 'kornika' ), $sec_data['title'] ),
				'section'  => 'kornika_homepage_sections',
				'type'     => 'text',
				'priority' => $sp++,
			) );
		}
	}

	// ── SECTION: Wordmark & Labels ─────────────────────────
	$wp_customize->add_section( 'kornika_labels', array(
		'title'    => __( 'Wordmark & Header Labels', 'kornika' ),
		'panel'    => 'kornika_panel',
		'priority' => 30,
	) );

	$wp_customize->add_setting( 'kornika_site_name_en', array(
		'default'           => 'KORNIKA',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'kornika_site_name_en', array(
		'label'       => __( 'English Site Name (Wordmark subtitle)', 'kornika' ),
		'description' => __( 'Displayed in tiny navy capital letters under the Bengali logo.', 'kornika' ),
		'section'     => 'kornika_labels',
		'type'        => 'text',
	) );

	$wp_customize->add_setting( 'kornika_since_year', array(
		'default'           => '২০২৪',
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'kornika_since_year', array(
		'label'   => __( 'Since Year (Footer)', 'kornika' ),
		'section' => 'kornika_labels',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kornika_label_submit', array(
		'default'           => __( 'লেখা পাঠান', 'kornika' ),
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'kornika_label_submit', array(
		'label'   => __( '"Submit Writing" button text', 'kornika' ),
		'section' => 'kornika_labels',
		'type'    => 'text',
	) );

	$wp_customize->add_setting( 'kornika_label_signin', array(
		'default'           => __( 'সাইন ইন', 'kornika' ),
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'kornika_label_signin', array(
		'label'   => __( 'Sign-in link text', 'kornika' ),
		'section' => 'kornika_labels',
		'type'    => 'text',
	) );

	// ── SECTION: Footer ─────────────────────────────────────
	$wp_customize->add_section( 'kornika_footer', array(
		'title'    => __( 'ফুটার (Footer)', 'kornika' ),
		'panel'    => 'kornika_panel',
		'priority' => 35,
	) );

	$wp_customize->add_setting( 'kornika_farewell_line', array(
		'default'           => __( 'আবার আসবেন', 'kornika' ),
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( 'kornika_farewell_line', array(
		'label'   => __( 'বিদায়ী লাইন (Farewell Line)', 'kornika' ),
		'section' => 'kornika_footer',
		'type'    => 'text',
		'priority' => 10,
	) );

	// ── SECTION: Newsletter Form ─────────────────────────────
	$wp_customize->add_section( 'kornika_newsletter', array(
		'title'    => __( 'নিউজলেটার ফর্ম', 'kornika' ),
		'panel'    => 'kornika_panel',
		'priority' => 40,
	) );

	$wp_customize->add_setting( 'kornika_newsletter_action', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'kornika_newsletter_action', array(
		'label'       => __( 'নিউজলেটার প্রোভাইডার ফর্ম ACTION URL', 'kornika' ),
		'description' => __( 'খালি রাখলে কর্ণিকার ডিফল্ট ইমেইল সঞ্চয়কারী হ্যান্ডলার ব্যবহার করা হবে।', 'kornika' ),
		'section'     => 'kornika_newsletter',
		'type'        => 'url',
		'priority'    => 10,
	) );

	// ── SECTION: Submission Page ──────────────────────────────
	$wp_customize->add_section( 'kornika_submission_page', array(
		'title'    => __( 'লেখা পাঠান পৃষ্ঠা', 'kornika' ),
		'panel'    => 'kornika_panel',
		'priority' => 42,
	) );

	$wp_customize->add_setting( 'kornika_submit_heading', array(
		'default'           => __( 'লেখা পাঠান', 'kornika' ),
		'sanitize_callback' => 'sanitize_text_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'kornika_submit_heading', array(
		'label'    => __( 'পৃষ্ঠার শিরোনাম', 'kornika' ),
		'section'  => 'kornika_submission_page',
		'type'     => 'text',
		'priority' => 10,
	) );

	$wp_customize->add_setting( 'kornika_submit_intro', array(
		'default'           => __( 'কর্ণিকায় প্রকাশের জন্য আপনার মৌলিক, অপ্রকাশিত লেখা পাঠান। লেখা প্রকাশ সবসময় বিনামূল্যে। সম্পাদনা পরিষদ প্রয়োজনে বানান, ব্যাকরণ বা বিন্যাসগত পরিমার্জন করতে পারে।', 'kornika' ),
		'sanitize_callback' => 'sanitize_textarea_field',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'kornika_submit_intro', array(
		'label'    => __( 'ভূমিকা ও নির্দেশনা', 'kornika' ),
		'section'  => 'kornika_submission_page',
		'type'     => 'textarea',
		'priority' => 20,
	) );

	$wp_customize->add_setting( 'kornika_submission_email', array(
		'default'           => '',
		'sanitize_callback' => 'sanitize_email',
		'transport'         => 'refresh',
	) );
	$wp_customize->add_control( 'kornika_submission_email', array(
		'label'       => __( 'পাণ্ডুলিপির বিজ্ঞপ্তি পাঠানোর ইমেইল', 'kornika' ),
		'description' => __( 'খালি রাখলে সাইটের অ্যাডমিন ইমেইলে বিজ্ঞপ্তি যাবে।', 'kornika' ),
		'section'     => 'kornika_submission_page',
		'type'        => 'email',
		'priority'    => 30,
	) );

	// ── SECTION: Article Page ─────────────────────────────────
	$wp_customize->add_section( 'kornika_article_page', array(
		'title'    => __( 'নিবন্ধ পৃষ্ঠা (Article Page)', 'kornika' ),
		'panel'    => 'kornika_panel',
		'priority' => 45,
	) );

	$article_toggles = array(
		'kornika_show_reading_toolbar' => array(
			'label'   => __( 'পাঠনার টুলবার দেখান (Reading Toolbar)', 'kornika' ),
			'default' => true,
		),
		'kornika_show_reactions' => array(
			'label'   => __( 'প্রতিক্রিয়া অপশন দেখান (Reactions)', 'kornika' ),
			'default' => true,
		),
		'kornika_show_author_box' => array(
			'label'   => __( 'লেখকের বক্স দেখান (Author Box)', 'kornika' ),
			'default' => true,
		),
	);

	foreach ( $article_toggles as $id => $args ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $args['default'],
			'sanitize_callback' => 'kornika_sanitize_checkbox',
		) );
		$wp_customize->add_control( $id, array(
			'label'    => $args['label'],
			'section'  => 'kornika_article_page',
			'type'     => 'checkbox',
			'priority' => 10,
		) );
	}

	$wp_customize->add_setting( 'kornika_next_story_count', array(
		'default'           => 3,
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( 'kornika_next_story_count', array(
		'label'       => __( 'পরের লেখার সংখ্যা (Next Story Count)', 'kornika' ),
		'description' => __( 'নিবন্ধের পরে কতটি পদের লেখা দেখানো হবে।', 'kornika' ),
		'section'     => 'kornika_article_page',
		'type'        => 'number',
		'priority'    => 20,
	) );

}
add_action( 'customize_register', 'kornika_customizer' );

/* =========================================================
   CUSTOMIZER POSTMESSAGE PREVIEW SCRIPT
   ========================================================= */
function kornika_customizer_preview_js() {
	wp_enqueue_script(
		'kornika-customizer-preview',
		KORNIKA_URI . '/assets/js/customizer-preview.js',
		array( 'customize-preview' ),
		KORNIKA_VERSION,
		true
	);
}
add_action( 'customize_preview_init', 'kornika_customizer_preview_js' );

/* =========================================================
   BENGALI DATE HELPER (West Bengal Calendar)
   ========================================================= */
/**
 * Returns date in the Bengali solar calendar (West Bengal standard).
 *
 * 1 Boishakh falls on 15 April in 2026.
 * Uses wp_date() for time-zone consistency.
 *
 * @param int|null $timestamp Unix timestamp; defaults to current site time.
 * @return array
 */
function kornika_bengali_date( $timestamp = null ) {
	$bn_months = array(
		1  => 'বৈশাখ',
		2  => 'জ্যৈষ্ঠ',
		3  => 'আষাঢ়',
		4  => 'শ্রাবণ',
		5  => 'ভাদ্র',
		6  => 'আশ্বিন',
		7  => 'কার্তিক',
		8  => 'অগ্রহায়ণ',
		9  => 'পৌষ',
		10 => 'মাঘ',
		11 => 'ফাল্গুন',
		12 => 'চৈত্র',
	);

	$bn_weekdays = array(
		'Sunday'    => 'রবিবার',
		'Monday'    => 'সোমবার',
		'Tuesday'   => 'মঙ্গলবার',
		'Wednesday' => 'বুধবার',
		'Thursday'  => 'বৃহস্পতিবার',
		'Friday'    => 'শুক্রবার',
		'Saturday'  => 'শনিবার',
	);

	$seasons = array(
		1  => 'গ্রীষ্ম',
		2  => 'গ্রীষ্ম',
		3  => 'বর্ষা',
		4  => 'বর্ষা',
		5  => 'শরৎ',
		6  => 'শরৎ',
		7  => 'হেমন্ত',
		8  => 'হেমন্ত',
		9  => 'শীত',
		10 => 'শীত',
		11 => 'বসন্ত',
		12 => 'বসন্ত',
	);

	// Extract Gregorian date components using wp_date
	$g_year  = (int) ( null !== $timestamp ? wp_date( 'Y', $timestamp ) : wp_date( 'Y' ) );
	$g_month = (int) ( null !== $timestamp ? wp_date( 'n', $timestamp ) : wp_date( 'n' ) );
	$g_day   = (int) ( null !== $timestamp ? wp_date( 'j', $timestamp ) : wp_date( 'j' ) );
	$weekday = ( null !== $timestamp ? wp_date( 'l', $timestamp ) : wp_date( 'l' ) );

	// In the West Bengal calendar, 1 Boishakh is 15 April
	$bn_start_month = 4;
	$bn_start_day   = 15;

	$current_date    = new DateTimeImmutable( sprintf( '%04d-%02d-%02d 12:00:00', $g_year, $g_month, $g_day ), new DateTimeZone( 'UTC' ) );
	$start_this_year = new DateTimeImmutable( sprintf( '%04d-%02d-%02d 12:00:00', $g_year, $bn_start_month, $bn_start_day ), new DateTimeZone( 'UTC' ) );

	if ( $current_date < $start_this_year ) {
		// Before 15 April: falls in previous Bengali year
		$g_prev          = $g_year - 1;
		$start_date      = new DateTimeImmutable( sprintf( '%04d-%02d-%02d 12:00:00', $g_prev, $bn_start_month, $bn_start_day ), new DateTimeZone( 'UTC' ) );
		$bn_year         = $g_year - 594;
		$leap_check_year = $g_year;
	} else {
		// On or after 15 April
		$start_date      = $start_this_year;
		$bn_year         = $g_year - 593;
		$leap_check_year = $g_year + 1;
	}

	$is_leap = ( ( $leap_check_year % 4 === 0 && $leap_check_year % 100 !== 0 ) || ( $leap_check_year % 400 === 0 ) );

	$diff_days = (int) $start_date->diff( $current_date )->format( '%a' );

	// Month lengths: 31 days for first 5 months, 30 for months 6-11, 30 (or 31 in leap year) for Chaitra
	$days_in_month   = array( 31, 31, 31, 31, 31, 30, 30, 30, 30, 30, 30, ( $is_leap ? 31 : 30 ) );
	$total_year_days = array_sum( $days_in_month );

	// Safeguard for rollover if diff_days equals or exceeds the total days of the Bengali year
	if ( $diff_days >= $total_year_days ) {
		$diff_days -= $total_year_days;
		$bn_year   += 1;
	}

	$remaining = $diff_days;
	$bn_month  = 12;
	$bn_day    = 1;

	for ( $m = 0; $m < 12; $m++ ) {
		if ( $remaining < $days_in_month[ $m ] ) {
			$bn_month = $m + 1;
			$bn_day   = $remaining + 1;
			break;
		}
		$remaining -= $days_in_month[ $m ];
	}

	$bn_numerals = array( '০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯' );
	$to_bn = function( $num ) use ( $bn_numerals ) {
		return strtr( (string) $num, array_combine( range( 0, 9 ), $bn_numerals ) );
	};

	return array(
		'day'        => $bn_day,
		'month_num'  => $bn_month,
		'month_name' => $bn_months[ $bn_month ],
		'year'       => $bn_year,
		'season'     => $seasons[ $bn_month ] ?? '',
		'weekday'    => $bn_weekdays[ $weekday ] ?? $weekday,
		'day_bn'     => $to_bn( $bn_day ),
		'year_bn'    => $to_bn( $bn_year ),
		'display'    => $to_bn( $bn_day ) . ' ' . $bn_months[ $bn_month ] . ' ' . $to_bn( $bn_year ),
	);
}

/**
 * Returns a formatted Bengali date string for the date strip.
 *
 * @param int|null $timestamp
 * @return string
 */
function kornika_bengali_date_string( $timestamp = null ) {
	$d = kornika_bengali_date( $timestamp );
	return sprintf(
		'আজ %s, %s %s %s বঙ্গাব্দ',
		esc_html( $d['weekday'] ),
		esc_html( $d['day_bn'] ),
		esc_html( $d['month_name'] ),
		esc_html( $d['year_bn'] )
	);
}

/* =========================================================
   WIDGET AREAS
   ========================================================= */
function kornika_widgets_init() {
	$shared = array(
		'before_title'  => '<h3 class="sidebar__widget-title">',
		'after_title'   => '</h3>',
		'before_widget' => '<div class="sidebar__widget" id="%1$s">',
		'after_widget'  => '</div>',
	);

	register_sidebar( array_merge( $shared, array(
		'name'        => __( 'Primary Sidebar', 'kornika' ),
		'id'          => 'primary-sidebar',
		'description' => __( 'Appears on archives, blog index, and pages with sidebars.', 'kornika' ),
	) ) );
}
add_action( 'widgets_init', 'kornika_widgets_init' );

/* =========================================================
   EXCERPT TWEAKS
   ========================================================= */
add_filter( 'excerpt_length', fn() => 30 );
add_filter( 'excerpt_more',   fn() => ' …' );

/* =========================================================
   BODY CLASSES
   ========================================================= */
function kornika_body_classes( $classes ) {
	if ( is_singular() ) {
		$classes[] = 'is-singular';
	}
	return $classes;
}
add_filter( 'body_class', 'kornika_body_classes' );

/* =========================================================
   COMMENT FORM DEFAULTS
   ========================================================= */
function kornika_comment_form_defaults( $defaults ) {
	$defaults['title_reply'] = __( 'মন্তব্য করুন', 'kornika' );
	return $defaults;
}
add_filter( 'comment_form_defaults', 'kornika_comment_form_defaults' );

/* =========================================================
   NEWSLETTER SUBSCRIBE HANDLER
   ========================================================= */
add_action( 'admin_post_kornika_subscribe', 'kornika_handle_subscribe' );
add_action( 'admin_post_nopriv_kornika_subscribe', 'kornika_handle_subscribe' );

function kornika_subscribe_redirect( $status ) {
	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	wp_safe_redirect( add_query_arg( 'newsletter', $status, $redirect ) );
	exit;
}

function kornika_handle_subscribe() {
	if ( ! isset( $_POST['kornika_subscribe_nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['kornika_subscribe_nonce'] ), 'kornika_subscribe' ) ) {
		kornika_subscribe_redirect( 'error' );
	}

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		kornika_subscribe_redirect( 'invalid' );
	}

	$subscribers = get_option( 'kornika_newsletter_subscribers', array() );
	if ( ! is_array( $subscribers ) ) {
		$subscribers = array();
	}

	$email    = strtolower( $email );
	$existing = array_map( 'strtolower', array_map( 'strval', $subscribers ) );
	if ( ! in_array( $email, $existing, true ) ) {
		$subscribers[] = $email;
		if ( ! update_option( 'kornika_newsletter_subscribers', $subscribers ) ) {
			kornika_subscribe_redirect( 'error' );
		}
	}

	kornika_subscribe_redirect( 'success' );
}

/* =========================================================
   NEWSLETTER SUBSCRIBERS ADMIN PAGE
   ========================================================= */
add_action( 'admin_menu', 'kornika_newsletter_subscribers_menu' );
add_action( 'admin_post_kornika_export_subscribers', 'kornika_export_subscribers_csv' );

function kornika_newsletter_subscribers_menu() {
	add_menu_page(
		__( 'Newsletter Subscribers', 'kornika' ),
		__( 'নিউজলেটার সাবস্ক্রাইবার', 'kornika' ),
		'manage_options',
		'kornika-newsletter-subscribers',
		'kornika_render_subscribers_page',
		'dashicons-email-alt',
		60
	);
}

function kornika_render_subscribers_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$subscribers = get_option( 'kornika_newsletter_subscribers', array() );
	if ( ! is_array( $subscribers ) ) {
		$subscribers = array();
	}
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'নিউজলেটার সাবস্ক্রাইবার', 'kornika' ); ?></h1>
		<p><?php printf( esc_html__( 'মোট %d জন সাবস্ক্রাইবার আছে।', 'kornika' ), count( $subscribers ) ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-bottom: 1rem;">
			<input type="hidden" name="action" value="kornika_export_subscribers">
			<?php wp_nonce_field( 'kornika_export_subscribers', 'kornika_export_nonce' ); ?>
			<button type="submit" class="button button-primary"><?php esc_html_e( 'CSV এক্সপোর্ট করুন', 'kornika' ); ?></button>
		</form>
		<table class="widefat striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'ইমেইল', 'kornika' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $subscribers ) ) : ?>
					<tr><td><?php esc_html_e( 'কোনো সাবস্ক্রাইবার নেই।', 'kornika' ); ?></td></tr>
				<?php else : ?>
					<?php foreach ( $subscribers as $email ) : ?>
						<tr><td><?php echo esc_html( $email ); ?></td></tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}

function kornika_export_subscribers_csv() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( __( 'Permission denied', 'kornika' ) );
	}
	if ( ! isset( $_POST['kornika_export_nonce'] ) || ! wp_verify_nonce( wp_unslash( $_POST['kornika_export_nonce'] ), 'kornika_export_subscribers' ) ) {
		wp_die( __( 'Invalid request', 'kornika' ) );
	}
	$subscribers = get_option( 'kornika_newsletter_subscribers', array() );
	if ( ! is_array( $subscribers ) ) {
		$subscribers = array();
	}
	header( 'Content-Type: text/csv; charset=UTF-8' );
	header( 'Content-Disposition: attachment; filename="kornika-subscribers.csv"' );
	$output = fopen( 'php://output', 'w' );
	fputcsv( $output, array( 'Email' ) );
	foreach ( $subscribers as $email ) {
		fputcsv( $output, array( $email ) );
	}
	fclose( $output );
	exit;
}

/* =========================================================
   HELPERS: Bengali numerals + reading time
   ========================================================= */
function kornika_bengali_number( $num ) {
	$bn = array( '০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯' );
	return strtr( (string) $num, array_combine( range( 0, 9 ), $bn ) );
}

function kornika_reading_time() {
	global $post;
	if ( ! $post ) {
		return 1;
	}
	$words = count( preg_split( '/\s+/u', trim( strip_tags( $post->post_content ) ), -1, PREG_SPLIT_NO_EMPTY ) );
	$minutes = max( 1, ceil( $words / 200 ) );
	return $minutes;
}

/* =========================================================
   REACTIONS: AJAX handler
   ========================================================= */
$reaction_keys = array( 'touch', 'think', 'laugh', 'wow', 'remember' );

function kornika_get_reaction_counts( $post_id ) {
	$keys = array( 'touch', 'think', 'laugh', 'wow', 'remember' );
	$out = array();
	foreach ( $keys as $k ) {
		$out[ $k ] = (int) get_post_meta( $post_id, 'kornika_reaction_' . $k, true );
	}
	return $out;
}

function kornika_ajax_reaction() {
	$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
	$reaction = isset( $_POST['reaction'] ) ? sanitize_key( wp_unslash( $_POST['reaction'] ) ) : '';
	$allowed  = array( 'touch', 'think', 'laugh', 'wow', 'remember' );

	if ( ! $post_id || ! in_array( $reaction, $allowed, true ) ) {
		wp_send_json_error( array( 'message' => 'invalid' ) );
	}

	$meta_key = 'kornika_reaction_' . $reaction;
	$current  = (int) get_post_meta( $post_id, $meta_key, true );
	update_post_meta( $post_id, $meta_key, $current + 1 );

	wp_send_json_success( kornika_get_reaction_counts( $post_id ) );
}
add_action( 'wp_ajax_kornika_reaction', 'kornika_ajax_reaction' );
add_action( 'wp_ajax_nopriv_kornika_reaction', 'kornika_ajax_reaction' );

function kornika_ajax_reaction_counts() {
	$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
	if ( ! $post_id ) {
		wp_send_json_error();
	}
	wp_send_json_success( kornika_get_reaction_counts( $post_id ) );
}
add_action( 'wp_ajax_kornika_reaction_counts', 'kornika_ajax_reaction_counts' );
add_action( 'wp_ajax_nopriv_kornika_reaction_counts', 'kornika_ajax_reaction_counts' );

/* =========================================================
   আজকের পাতা: AJAX tab endpoint
   ========================================================= */
function kornika_ajax_ajker_pata() {
	$cat = isset( $_POST['cat'] ) ? sanitize_key( wp_unslash( $_POST['cat'] ) ) : 'all';

	$args = array(
		'posts_per_page'      => 5,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
	);
	if ( 'all' !== $cat ) {
		$args['category_name'] = $cat;
	}
	$q = new WP_Query( $args );

	ob_start();
	if ( $q->have_posts() ) {
		$q->the_post();
		$cats = get_the_category();
		$cat_slug = ( ! empty( $cats ) ) ? $cats[0]->slug : 'all';
		$cat_name = ( ! empty( $cats ) ) ? $cats[0]->name : 'সাহিত্য';
		?>
		<article class="card ajker-pata__featured ajker-pata-item" data-category="<?php echo esc_attr( $cat_slug ); ?>">
			<?php if ( has_post_thumbnail() ) : ?>
				<a href="<?php the_permalink(); ?>">
					<?php the_post_thumbnail( 'kornika-hero', array( 'class' => 'card__thumb', 'style' => 'aspect-ratio:16/7;object-fit:cover;' ) ); ?>
				</a>
			<?php else : ?>
				<div class="card__thumb" style="aspect-ratio:16/7;background:var(--color-sky-tint);display:flex;align-items:center;justify-content:center;">
					<span style="font-family:var(--font-heading);font-size:1.5rem;color:var(--color-sky-deep);font-weight:800;"><?php esc_html_e( 'আজকের বিশেষ আয়োজন', 'kornika' ); ?></span>
				</div>
			<?php endif; ?>
			<div class="card__body">
				<span class="tag tag--red" style="margin-bottom:0.75rem;"><?php echo esc_html( $cat_name ); ?></span>
				<h3 class="card__title" style="font-family:var(--font-body);font-size:1.5rem;line-height:1.35;margin-bottom:0.75rem;">
					<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
				</h3>
				<p class="card__excerpt" style="font-size:1rem;line-height:1.75;margin-bottom:1rem;">
					<?php echo wp_trim_words( get_the_excerpt(), 28 ); ?>
				</p>
				<div class="card__meta">
					<span><?php the_author(); ?></span>
					<span class="card__meta-dot" aria-hidden="true"></span>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				</div>
			</div>
		</article>
		<div class="ajker-pata__list">
			<?php
			while ( $q->have_posts() ) :
				$q->the_post();
				$item_cats = get_the_category();
				$item_slug = ( ! empty( $item_cats ) ) ? $item_cats[0]->slug : 'all';
				$item_cat_name = ( ! empty( $item_cats ) ) ? $item_cats[0]->name : 'সাহিত্য';
				?>
				<article class="ajker-pata__item ajker-pata-item" data-category="<?php echo esc_attr( $item_slug ); ?>">
					<?php if ( has_post_thumbnail() ) : ?>
						<a href="<?php the_permalink(); ?>">
							<?php the_post_thumbnail( 'kornika-thumb', array( 'class' => 'ajker-pata__item-thumb' ) ); ?>
						</a>
					<?php else : ?>
						<div class="ajker-pata__item-thumb" style="background:var(--color-peach-light);display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:700;color:var(--color-peach-deep);">
							<?php echo esc_html( $item_cat_name ); ?>
						</div>
					<?php endif; ?>
					<div class="ajker-pata__item-content">
						<span class="tag tag--sky" style="font-size:0.68rem;padding:0.15rem 0.5rem;margin-bottom:0.3rem;"><?php echo esc_html( $item_cat_name ); ?></span>
						<h4 class="ajker-pata__item-title">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h4>
						<div class="ajker-pata__item-meta">
							<span><?php the_author(); ?></span> · <time><?php echo esc_html( get_the_date() ); ?></time>
						</div>
					</div>
				</article>
			<?php endwhile; wp_reset_postdata(); ?>
		</div>
		<?php
	} else {
		echo '<p>' . esc_html__( 'কোনো লেখা পাওয়া যায়নি।', 'kornika' ) . '</p>';
	}
	$html = ob_get_clean();
	wp_send_json_success( array( 'html' => $html ) );
}
add_action( 'wp_ajax_kornika_ajker_pata', 'kornika_ajax_ajker_pata' );
add_action( 'wp_ajax_nopriv_kornika_ajker_pata', 'kornika_ajax_ajker_pata' );
