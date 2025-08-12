<?php
/**
 * Twenty Twenty functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since Twenty Twenty 1.0
 */

/**
 * Table of Contents:
 * Theme Support
 * Required Files
 * Register Style[-]
 * Register Scripts
 * Register Menus
 * Custom Logo
 * WP Body Open
 * Register Sidebars
 * Enqueue Block Editor Assets
 * Enqueue Classic Editor Styles
 * Block Editor Settings
 */

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 *
 * @since Twenty Twenty 1.0
 */
function twentytwenty_theme_support() {

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	// Custom background color.
	add_theme_support(
		'custom-background',
		array(
			'default-color' => 'f5efe0',
		)
	);

	// Set content-width.
	global $content_width;
	if ( ! isset( $content_width ) ) {
		$content_width = 580;
	}

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support( 'post-thumbnails' );

	// Set post thumbnail size.
	set_post_thumbnail_size( 1200, 9999 );

	// Add custom image size used in Cover Template.
	add_image_size( 'twentytwenty-fullscreen', 1980, 9999 );

	// Custom logo.
	$logo_width  = 120;
	$logo_height = 90;

	// If the retina setting is active, double the recommended width and height.
	if ( get_theme_mod( 'retina_logo', false ) ) {
		$logo_width  = floor( $logo_width * 2 );
		$logo_height = floor( $logo_height * 2 );
	}

	add_theme_support(
		'custom-logo',
		array(
			'height'      => $logo_height,
			'width'       => $logo_width,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support( 'title-tag' );

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'script',
			'style',
			'navigation-widgets',
		)
	);

	// Add support for full and wide align images.
	add_theme_support( 'align-wide' );

	// Add support for responsive embeds.
	add_theme_support( 'responsive-embeds' );

	/*
	 * Adds starter content to highlight the theme on fresh sites.
	 * This is done conditionally to avoid loading the starter content on every
	 * page load, as it is a one-off operation only needed once in the customizer.
	 */
	if ( is_customize_preview() ) {
		require get_template_directory() . '/inc/starter-content.php';
		add_theme_support( 'starter-content', twentytwenty_get_starter_content() );
	}

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/*
	 * Adds `async` and `defer` support for scripts registered or enqueued
	 * by the theme.
	 */
	$loader = new TwentyTwenty_Script_Loader();
	if ( version_compare( $GLOBALS['wp_version'], '6.3', '<' ) ) {
		add_filter( 'script_loader_tag', array( $loader, 'filter_script_loader_tag' ), 10, 2 );
	} else {
		add_filter( 'print_scripts_array', array( $loader, 'migrate_legacy_strategy_script_data' ), 100 );
	}
}

add_action( 'after_setup_theme', 'twentytwenty_theme_support' );

/**
 * REQUIRED FILES
 * Include required files.
 */
require get_template_directory() . '/inc/template-tags.php';

// Handle SVG icons.
require get_template_directory() . '/classes/class-twentytwenty-svg-icons.php';
require get_template_directory() . '/inc/svg-icons.php';

// Handle Customizer settings.
require get_template_directory() . '/classes/class-twentytwenty-customize.php';

// Require Separator Control class.
require get_template_directory() . '/classes/class-twentytwenty-separator-control.php';

// Custom comment walker.
require get_template_directory() . '/classes/class-twentytwenty-walker-comment.php';

// Custom page walker.
require get_template_directory() . '/classes/class-twentytwenty-walker-page.php';

// Custom script loader class.
require get_template_directory() . '/classes/class-twentytwenty-script-loader.php';

// Non-latin language handling.
require get_template_directory() . '/classes/class-twentytwenty-non-latin-languages.php';

// Custom CSS.
require get_template_directory() . '/inc/custom-css.php';

/**
 * Register block patterns and pattern categories.
 *
 * @since Twenty Twenty 2.8
 */
function twentytwenty_register_block_patterns() {
	require get_template_directory() . '/inc/block-patterns.php';
}

add_action( 'init', 'twentytwenty_register_block_patterns' );

/**
 * Register and Enqueue Styles.
 *
 * @since Twenty Twenty 1.0
 * @since Twenty Twenty 2.6 Enqueue the CSS file for the variable font.
 */
function twentytwenty_register_styles() {

	$theme_version = wp_get_theme()->get( 'Version' );

	wp_enqueue_style( 'twentytwenty-style', get_stylesheet_uri(), array(), $theme_version );
	wp_style_add_data( 'twentytwenty-style', 'rtl', 'replace' );

	// Enqueue the CSS file for the variable font, Inter.
	wp_enqueue_style( 'twentytwenty-fonts', get_theme_file_uri( '/assets/css/font-inter.css' ), array(), $theme_version, 'all' );

	// Add output of Customizer settings as inline style.
	$customizer_css = twentytwenty_get_customizer_css( 'front-end' );
	if ( $customizer_css ) {
		wp_add_inline_style( 'twentytwenty-style', $customizer_css );
	}

	// Add print CSS.
	wp_enqueue_style( 'twentytwenty-print-style', get_template_directory_uri() . '/print.css', null, $theme_version, 'print' );
}

add_action( 'wp_enqueue_scripts', 'twentytwenty_register_styles' );

/**
 * Register and Enqueue Scripts.
 *
 * @since Twenty Twenty 1.0
 */
function twentytwenty_register_scripts() {

	$theme_version = wp_get_theme()->get( 'Version' );

	if ( ( ! is_admin() ) && is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	/*
	 * This script is intentionally printed in the head because it involves the page header. The `defer` script loading
	 * strategy ensures that it does not block rendering; being in the head it will start loading earlier so that it
	 * will execute sooner once the DOM has loaded. The $args array is not used here to avoid unintentional footer
	 * placement in WP<6.3; the wp_script_add_data() call is used instead.
	 */
	wp_enqueue_script( 'twentytwenty-js', get_template_directory_uri() . '/assets/js/index.js', array(), $theme_version );
	wp_script_add_data( 'twentytwenty-js', 'strategy', 'defer' );
}

add_action( 'wp_enqueue_scripts', 'twentytwenty_register_scripts' );

/**
 * Fix skip link focus in IE11.
 *
 * This does not enqueue the script because it is tiny and because it is only for IE11,
 * thus it does not warrant having an entire dedicated blocking script being loaded.
 *
 * @since Twenty Twenty 1.0
 * @deprecated Twenty Twenty 2.3 Removed from wp_print_footer_scripts action.
 *
 * @link https://git.io/vWdr2
 */
function twentytwenty_skip_link_focus_fix() {
	// The following is minified via `terser --compress --mangle -- assets/js/skip-link-focus-fix.js`.
	?>
	<script>
	/(trident|msie)/i.test(navigator.userAgent)&&document.getElementById&&window.addEventListener&&window.addEventListener("hashchange",function(){var t,e=location.hash.substring(1);/^[A-z0-9_-]+$/.test(e)&&(t=document.getElementById(e))&&(/^(?:a|select|input|button|textarea)$/i.test(t.tagName)||(t.tabIndex=-1),t.focus())},!1);
	</script>
	<?php
}

/**
 * Enqueue non-latin language styles.
 *
 * @since Twenty Twenty 1.0
 *
 * @return void
 */
function twentytwenty_non_latin_languages() {
	$custom_css = TwentyTwenty_Non_Latin_Languages::get_non_latin_css( 'front-end' );

	if ( $custom_css ) {
		wp_add_inline_style( 'twentytwenty-style', $custom_css );
	}
}

add_action( 'wp_enqueue_scripts', 'twentytwenty_non_latin_languages' );

/**
 * Register navigation menus uses wp_nav_menu in five places.
 *
 * @since Twenty Twenty 1.0
 */
function twentytwenty_menus() {

	$locations = array(
		'primary'  => __( 'Desktop Horizontal Menu', 'twentytwenty' ),
		'expanded' => __( 'Desktop Expanded Menu', 'twentytwenty' ),
		'mobile'   => __( 'Mobile Menu', 'twentytwenty' ),
		'footer'   => __( 'Footer Menu', 'twentytwenty' ),
		'social'   => __( 'Social Menu', 'twentytwenty' ),
	);

	register_nav_menus( $locations );
}

add_action( 'init', 'twentytwenty_menus' );

/**
 * Get the information about the logo.
 *
 * @since Twenty Twenty 1.0
 *
 * @param string $html The HTML output from get_custom_logo (core function).
 * @return string
 */
function twentytwenty_get_custom_logo( $html ) {

	$logo_id = get_theme_mod( 'custom_logo' );

	if ( ! $logo_id ) {
		return $html;
	}

	$logo = wp_get_attachment_image_src( $logo_id, 'full' );

	if ( $logo ) {
		// For clarity.
		$logo_width  = esc_attr( $logo[1] );
		$logo_height = esc_attr( $logo[2] );

		// If the retina logo setting is active, reduce the width/height by half.
		if ( get_theme_mod( 'retina_logo', false ) ) {
			$logo_width  = floor( $logo_width / 2 );
			$logo_height = floor( $logo_height / 2 );

			$search = array(
				'/width=\"\d+\"/iU',
				'/height=\"\d+\"/iU',
			);

			$replace = array(
				"width=\"{$logo_width}\"",
				"height=\"{$logo_height}\"",
			);

			// Add a style attribute with the height, or append the height to the style attribute if the style attribute already exists.
			if ( false === strpos( $html, ' style=' ) ) {
				$search[]  = '/(src=)/';
				$replace[] = "style=\"height: {$logo_height}px;\" src=";
			} else {
				$search[]  = '/(style="[^"]*)/';
				$replace[] = "$1 height: {$logo_height}px;";
			}

			$html = preg_replace( $search, $replace, $html );

		}
	}

	return $html;
}

add_filter( 'get_custom_logo', 'twentytwenty_get_custom_logo' );

if ( ! function_exists( 'wp_body_open' ) ) {

	/**
	 * Shim for wp_body_open, ensuring backward compatibility with versions of WordPress older than 5.2.
	 *
	 * @since Twenty Twenty 1.0
	 */
	function wp_body_open() {
		/** This action is documented in wp-includes/general-template.php */
		do_action( 'wp_body_open' );
	}
}

/**
 * Include a skip to content link at the top of the page so that users can bypass the menu.
 *
 * @since Twenty Twenty 1.0
 */
function twentytwenty_skip_link() {
	echo '<a class="skip-link screen-reader-text" href="#site-content">' .
		/* translators: Hidden accessibility text. */
		__( 'Skip to the content', 'twentytwenty' ) .
	'</a>';
}

add_action( 'wp_body_open', 'twentytwenty_skip_link', 5 );

/**
 * Register widget areas.
 *
 * @since Twenty Twenty 1.0
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function twentytwenty_sidebar_registration() {

	// Arguments used in all register_sidebar() calls.
	$shared_args = array(
		'before_title'  => '<h2 class="widget-title subheading heading-size-3">',
		'after_title'   => '</h2>',
		'before_widget' => '<div class="widget %2$s"><div class="widget-content">',
		'after_widget'  => '</div></div>',
	);

	// Footer #1.
	register_sidebar(
		array_merge(
			$shared_args,
			array(
				'name'        => __( 'Footer #1', 'twentytwenty' ),
				'id'          => 'sidebar-1',
				'description' => __( 'Widgets in this area will be displayed in the first column in the footer.', 'twentytwenty' ),
			)
		)
	);

	// Footer #2.
	register_sidebar(
		array_merge(
			$shared_args,
			array(
				'name'        => __( 'Footer #2', 'twentytwenty' ),
				'id'          => 'sidebar-2',
				'description' => __( 'Widgets in this area will be displayed in the second column in the footer.', 'twentytwenty' ),
			)
		)
	);
}

add_action( 'widgets_init', 'twentytwenty_sidebar_registration' );

/**
 * Enqueue supplemental block editor styles.
 *
 * @since Twenty Twenty 1.0
 * @since Twenty Twenty 2.4 Removed a script related to the obsolete Squared style of Button blocks.
 * @since Twenty Twenty 2.6 Enqueue the CSS file for the variable font.
 */
function twentytwenty_block_editor_styles() {

	$theme_version = wp_get_theme()->get( 'Version' );

	// Enqueue the editor styles.
	wp_enqueue_style( 'twentytwenty-block-editor-styles', get_theme_file_uri( '/assets/css/editor-style-block.css' ), array(), $theme_version, 'all' );
	wp_style_add_data( 'twentytwenty-block-editor-styles', 'rtl', 'replace' );

	// Add inline style from the Customizer.
	$customizer_css = twentytwenty_get_customizer_css( 'block-editor' );
	if ( $customizer_css ) {
		wp_add_inline_style( 'twentytwenty-block-editor-styles', $customizer_css );
	}

	// Enqueue the CSS file for the variable font, Inter.
	wp_enqueue_style( 'twentytwenty-fonts', get_theme_file_uri( '/assets/css/font-inter.css' ), array(), $theme_version, 'all' );

	// Add inline style for non-latin fonts.
	$custom_css = TwentyTwenty_Non_Latin_Languages::get_non_latin_css( 'block-editor' );
	if ( $custom_css ) {
		wp_add_inline_style( 'twentytwenty-block-editor-styles', $custom_css );
	}
}

if ( is_admin() && version_compare( $GLOBALS['wp_version'], '6.3', '>=' ) ) {
	add_action( 'enqueue_block_assets', 'twentytwenty_block_editor_styles', 1, 1 );
} else {
	add_action( 'enqueue_block_editor_assets', 'twentytwenty_block_editor_styles', 1, 1 );
}

/**
 * Enqueue classic editor styles.
 *
 * @since Twenty Twenty 1.0
 * @since Twenty Twenty 2.6 Enqueue the CSS file for the variable font.
 */
function twentytwenty_classic_editor_styles() {

	$classic_editor_styles = array(
		'/assets/css/editor-style-classic.css',
		'/assets/css/font-inter.css',
	);

	add_editor_style( $classic_editor_styles );
}

add_action( 'init', 'twentytwenty_classic_editor_styles' );

/**
 * Output Customizer settings in the classic editor.
 * Adds styles to the head of the TinyMCE iframe. Kudos to @Otto42 for the original solution.
 *
 * @since Twenty Twenty 1.0
 *
 * @param array $mce_init TinyMCE styles.
 * @return array TinyMCE styles.
 */
function twentytwenty_add_classic_editor_customizer_styles( $mce_init ) {

	$styles = twentytwenty_get_customizer_css( 'classic-editor' );

	if ( ! $styles ) {
		return $mce_init;
	}

	if ( ! isset( $mce_init['content_style'] ) ) {
		$mce_init['content_style'] = $styles . ' ';
	} else {
		$mce_init['content_style'] .= ' ' . $styles . ' ';
	}

	return $mce_init;
}

add_filter( 'tiny_mce_before_init', 'twentytwenty_add_classic_editor_customizer_styles' );

/**
 * Output non-latin font styles in the classic editor.
 * Adds styles to the head of the TinyMCE iframe. Kudos to @Otto42 for the original solution.
 *
 * @param array $mce_init TinyMCE styles.
 * @return array TinyMCE styles.
 */
function twentytwenty_add_classic_editor_non_latin_styles( $mce_init ) {

	$styles = TwentyTwenty_Non_Latin_Languages::get_non_latin_css( 'classic-editor' );

	// Return if there are no styles to add.
	if ( ! $styles ) {
		return $mce_init;
	}

	if ( ! isset( $mce_init['content_style'] ) ) {
		$mce_init['content_style'] = $styles . ' ';
	} else {
		$mce_init['content_style'] .= ' ' . $styles . ' ';
	}

	return $mce_init;
}

add_filter( 'tiny_mce_before_init', 'twentytwenty_add_classic_editor_non_latin_styles' );

/**
 * Block Editor Settings.
 * Add custom colors and font sizes to the block editor.
 *
 * @since Twenty Twenty 1.0
 */
function twentytwenty_block_editor_settings() {

	// Block Editor Palette.
	$editor_color_palette = array(
		array(
			'name'  => __( 'Accent Color', 'twentytwenty' ),
			'slug'  => 'accent',
			'color' => twentytwenty_get_color_for_area( 'content', 'accent' ),
		),
		array(
			'name'  => _x( 'Primary', 'color', 'twentytwenty' ),
			'slug'  => 'primary',
			'color' => twentytwenty_get_color_for_area( 'content', 'text' ),
		),
		array(
			'name'  => _x( 'Secondary', 'color', 'twentytwenty' ),
			'slug'  => 'secondary',
			'color' => twentytwenty_get_color_for_area( 'content', 'secondary' ),
		),
		array(
			'name'  => __( 'Subtle Background', 'twentytwenty' ),
			'slug'  => 'subtle-background',
			'color' => twentytwenty_get_color_for_area( 'content', 'borders' ),
		),
	);

	// Add the background option.
	$background_color = get_theme_mod( 'background_color' );
	if ( ! $background_color ) {
		$background_color_arr = get_theme_support( 'custom-background' );
		$background_color     = $background_color_arr[0]['default-color'];
	}
	$editor_color_palette[] = array(
		'name'  => __( 'Background Color', 'twentytwenty' ),
		'slug'  => 'background',
		'color' => '#' . $background_color,
	);

	// If we have accent colors, add them to the block editor palette.
	if ( $editor_color_palette ) {
		add_theme_support( 'editor-color-palette', $editor_color_palette );
	}

	// Block Editor Font Sizes.
	add_theme_support(
		'editor-font-sizes',
		array(
			array(
				'name'      => _x( 'Small', 'Name of the small font size in the block editor', 'twentytwenty' ),
				'shortName' => _x( 'S', 'Short name of the small font size in the block editor.', 'twentytwenty' ),
				'size'      => 18,
				'slug'      => 'small',
			),
			array(
				'name'      => _x( 'Regular', 'Name of the regular font size in the block editor', 'twentytwenty' ),
				'shortName' => _x( 'M', 'Short name of the regular font size in the block editor.', 'twentytwenty' ),
				'size'      => 21,
				'slug'      => 'normal',
			),
			array(
				'name'      => _x( 'Large', 'Name of the large font size in the block editor', 'twentytwenty' ),
				'shortName' => _x( 'L', 'Short name of the large font size in the block editor.', 'twentytwenty' ),
				'size'      => 26.25,
				'slug'      => 'large',
			),
			array(
				'name'      => _x( 'Larger', 'Name of the larger font size in the block editor', 'twentytwenty' ),
				'shortName' => _x( 'XL', 'Short name of the larger font size in the block editor.', 'twentytwenty' ),
				'size'      => 32,
				'slug'      => 'larger',
			),
		)
	);

	add_theme_support( 'editor-styles' );

	// If we have a dark background color then add support for dark editor style.
	// We can determine if the background color is dark by checking if the text-color is white.
	if ( '#ffffff' === strtolower( twentytwenty_get_color_for_area( 'content', 'text' ) ) ) {
		add_theme_support( 'dark-editor-style' );
	}
}

add_action( 'after_setup_theme', 'twentytwenty_block_editor_settings' );

/**
 * Overwrite default more tag with styling and screen reader markup.
 *
 * @param string $html The default output HTML for the more tag.
 * @return string
 */
function twentytwenty_read_more_tag( $html ) {
	return preg_replace( '/<a(.*)>(.*)<\/a>/iU', sprintf( '<div class="read-more-button-wrap"><a$1><span class="faux-button">$2</span> <span class="screen-reader-text">"%1$s"</span></a></div>', get_the_title( get_the_ID() ) ), $html );
}

add_filter( 'the_content_more_link', 'twentytwenty_read_more_tag' );

/**
 * Enqueues scripts for customizer controls & settings.
 *
 * @since Twenty Twenty 1.0
 *
 * @return void
 */
function twentytwenty_customize_controls_enqueue_scripts() {
	$theme_version = wp_get_theme()->get( 'Version' );

	// Add main customizer js file.
	wp_enqueue_script( 'twentytwenty-customize', get_template_directory_uri() . '/assets/js/customize.js', array( 'jquery' ), $theme_version );

	// Add script for color calculations.
	wp_enqueue_script( 'twentytwenty-color-calculations', get_template_directory_uri() . '/assets/js/color-calculations.js', array( 'wp-color-picker' ), $theme_version );

	// Add script for controls.
	wp_enqueue_script( 'twentytwenty-customize-controls', get_template_directory_uri() . '/assets/js/customize-controls.js', array( 'twentytwenty-color-calculations', 'customize-controls', 'underscore', 'jquery' ), $theme_version );
	wp_localize_script( 'twentytwenty-customize-controls', 'twentyTwentyBgColors', twentytwenty_get_customizer_color_vars() );
}

add_action( 'customize_controls_enqueue_scripts', 'twentytwenty_customize_controls_enqueue_scripts' );

/**
 * Enqueue scripts for the customizer preview.
 *
 * @since Twenty Twenty 1.0
 *
 * @return void
 */
function twentytwenty_customize_preview_init() {
	$theme_version = wp_get_theme()->get( 'Version' );

	wp_enqueue_script( 'twentytwenty-customize-preview', get_theme_file_uri( '/assets/js/customize-preview.js' ), array( 'customize-preview', 'customize-selective-refresh', 'jquery' ), $theme_version, array( 'in_footer' => true ) );
	wp_localize_script( 'twentytwenty-customize-preview', 'twentyTwentyBgColors', twentytwenty_get_customizer_color_vars() );
	wp_localize_script( 'twentytwenty-customize-preview', 'twentyTwentyPreviewEls', twentytwenty_get_elements_array() );

	wp_add_inline_script(
		'twentytwenty-customize-preview',
		sprintf(
			'wp.customize.selectiveRefresh.partialConstructor[ %1$s ].prototype.attrs = %2$s;',
			wp_json_encode( 'cover_opacity' ),
			wp_json_encode( twentytwenty_customize_opacity_range() )
		)
	);
}

add_action( 'customize_preview_init', 'twentytwenty_customize_preview_init' );

/**
 * Get accessible color for an area.
 *
 * @since Twenty Twenty 1.0
 *
 * @param string $area    The area we want to get the colors for.
 * @param string $context Can be 'text' or 'accent'.
 * @return string Returns a HEX color.
 */
function twentytwenty_get_color_for_area( $area = 'content', $context = 'text' ) {

	// Get the value from the theme-mod.
	$settings = get_theme_mod(
		'accent_accessible_colors',
		array(
			'content'       => array(
				'text'      => '#000000',
				'accent'    => '#cd2653',
				'secondary' => '#6d6d6d',
				'borders'   => '#dcd7ca',
			),
			'header-footer' => array(
				'text'      => '#000000',
				'accent'    => '#cd2653',
				'secondary' => '#6d6d6d',
				'borders'   => '#dcd7ca',
			),
		)
	);

	// If we have a value return it.
	if ( isset( $settings[ $area ] ) && isset( $settings[ $area ][ $context ] ) ) {
		return $settings[ $area ][ $context ];
	}

	// Return false if the option doesn't exist.
	return false;
}

/**
 * Returns an array of variables for the customizer preview.
 *
 * @since Twenty Twenty 1.0
 *
 * @return array
 */
function twentytwenty_get_customizer_color_vars() {
	$colors = array(
		'content'       => array(
			'setting' => 'background_color',
		),
		'header-footer' => array(
			'setting' => 'header_footer_background_color',
		),
	);
	return $colors;
}

/**
 * Get an array of elements.
 *
 * @since Twenty Twenty 1.0
 *
 * @return array
 */
function twentytwenty_get_elements_array() {

	// The array is formatted like this:
	// [key-in-saved-setting][sub-key-in-setting][css-property] = [elements].
	$elements = array(
		'content'       => array(
			'accent'     => array(
				'color'            => array( '.color-accent', '.color-accent-hover:hover', '.color-accent-hover:focus', ':root .has-accent-color', '.has-drop-cap:not(:focus):first-letter', '.wp-block-button.is-style-outline', 'a' ),
				'border-color'     => array( 'blockquote', '.border-color-accent', '.border-color-accent-hover:hover', '.border-color-accent-hover:focus' ),
				'background-color' => array( 'button', '.button', '.faux-button', '.wp-block-button__link', '.wp-block-file .wp-block-file__button', 'input[type="button"]', 'input[type="reset"]', 'input[type="submit"]', '.bg-accent', '.bg-accent-hover:hover', '.bg-accent-hover:focus', ':root .has-accent-background-color', '.comment-reply-link' ),
				'fill'             => array( '.fill-children-accent', '.fill-children-accent *' ),
			),
			'background' => array(
				'color'            => array( ':root .has-background-color', 'button', '.button', '.faux-button', '.wp-block-button__link', '.wp-block-file__button', 'input[type="button"]', 'input[type="reset"]', 'input[type="submit"]', '.wp-block-button', '.comment-reply-link', '.has-background.has-primary-background-color:not(.has-text-color)', '.has-background.has-primary-background-color *:not(.has-text-color)', '.has-background.has-accent-background-color:not(.has-text-color)', '.has-background.has-accent-background-color *:not(.has-text-color)' ),
				'background-color' => array( ':root .has-background-background-color' ),
			),
			'text'       => array(
				'color'            => array( 'body', '.entry-title a', ':root .has-primary-color' ),
				'background-color' => array( ':root .has-primary-background-color' ),
			),
			'secondary'  => array(
				'color'            => array( 'cite', 'figcaption', '.wp-caption-text', '.post-meta', '.entry-content .wp-block-archives li', '.entry-content .wp-block-categories li', '.entry-content .wp-block-latest-posts li', '.wp-block-latest-comments__comment-date', '.wp-block-latest-posts__post-date', '.wp-block-embed figcaption', '.wp-block-image figcaption', '.wp-block-pullquote cite', '.comment-metadata', '.comment-respond .comment-notes', '.comment-respond .logged-in-as', '.pagination .dots', '.entry-content hr:not(.has-background)', 'hr.styled-separator', ':root .has-secondary-color' ),
				'background-color' => array( ':root .has-secondary-background-color' ),
			),
			'borders'    => array(
				'border-color'        => array( 'pre', 'fieldset', 'input', 'textarea', 'table', 'table *', 'hr' ),
				'background-color'    => array( 'caption', 'code', 'code', 'kbd', 'samp', '.wp-block-table.is-style-stripes tbody tr:nth-child(odd)', ':root .has-subtle-background-background-color' ),
				'border-bottom-color' => array( '.wp-block-table.is-style-stripes' ),
				'border-top-color'    => array( '.wp-block-latest-posts.is-grid li' ),
				'color'               => array( ':root .has-subtle-background-color' ),
			),
		),
		'header-footer' => array(
			'accent'     => array(
				'color'            => array( 'body:not(.overlay-header) .primary-menu > li > a', 'body:not(.overlay-header) .primary-menu > li > .icon', '.modal-menu a', '.footer-menu a, .footer-widgets a:where(:not(.wp-block-button__link))', '#site-footer .wp-block-button.is-style-outline', '.wp-block-pullquote:before', '.singular:not(.overlay-header) .entry-header a', '.archive-header a', '.header-footer-group .color-accent', '.header-footer-group .color-accent-hover:hover' ),
				'background-color' => array( '.social-icons a', '#site-footer button:not(.toggle)', '#site-footer .button', '#site-footer .faux-button', '#site-footer .wp-block-button__link', '#site-footer .wp-block-file__button', '#site-footer input[type="button"]', '#site-footer input[type="reset"]', '#site-footer input[type="submit"]' ),
			),
			'background' => array(
				'color'            => array( '.social-icons a', 'body:not(.overlay-header) .primary-menu ul', '.header-footer-group button', '.header-footer-group .button', '.header-footer-group .faux-button', '.header-footer-group .wp-block-button:not(.is-style-outline) .wp-block-button__link', '.header-footer-group .wp-block-file__button', '.header-footer-group input[type="button"]', '.header-footer-group input[type="reset"]', '.header-footer-group input[type="submit"]' ),
				'background-color' => array( '#site-header', '.footer-nav-widgets-wrapper', '#site-footer', '.menu-modal', '.menu-modal-inner', '.search-modal-inner', '.archive-header', '.singular .entry-header', '.singular .featured-media:before', '.wp-block-pullquote:before' ),
			),
			'text'       => array(
				'color'               => array( '.header-footer-group', 'body:not(.overlay-header) #site-header .toggle', '.menu-modal .toggle' ),
				'background-color'    => array( 'body:not(.overlay-header) .primary-menu ul' ),
				'border-bottom-color' => array( 'body:not(.overlay-header) .primary-menu > li > ul:after' ),
				'border-left-color'   => array( 'body:not(.overlay-header) .primary-menu ul ul:after' ),
			),
			'secondary'  => array(
				'color' => array( '.site-description', 'body:not(.overlay-header) .toggle-inner .toggle-text', '.widget .post-date', '.widget .rss-date', '.widget_archive li', '.widget_categories li', '.widget cite', '.widget_pages li', '.widget_meta li', '.widget_nav_menu li', '.powered-by-wordpress', '.footer-credits .privacy-policy', '.to-the-top', '.singular .entry-header .post-meta', '.singular:not(.overlay-header) .entry-header .post-meta a' ),
			),
			'borders'    => array(
				'border-color'     => array( '.header-footer-group pre', '.header-footer-group fieldset', '.header-footer-group input', '.header-footer-group textarea', '.header-footer-group table', '.header-footer-group table *', '.footer-nav-widgets-wrapper', '#site-footer', '.menu-modal nav *', '.footer-widgets-outer-wrapper', '.footer-top' ),
				'background-color' => array( '.header-footer-group table caption', 'body:not(.overlay-header) .header-inner .toggle-wrapper::before' ),
			),
		),
	);

	/**
	 * Filters Twenty Twenty theme elements.
	 *
	 * @since Twenty Twenty 1.0
	 *
	 * @param array Array of elements.
	 */
	return apply_filters( 'twentytwenty_get_elements_array', $elements );
}
// add_filter('rest_post_dispatch', function ($response, $server, $request) {
//     if ($request->get_route() === '/wc/v3/orders' && is_array($response->get_data())) {
//         $data = $response->get_data();

//         $objectResponse = new stdClass();
        
//         foreach ($data as $order) {
//             $objectResponse->{$order['id']} = $order;
//         }

//         $objectResponse->SALESORDER = $data;
//         return new WP_REST_Response($objectResponse, 200);
//     }
//     return $response;
// }, 10, 3);


add_filter('rest_post_dispatch', function ($response, $server, $request) {
    if ($request->get_route() === '/wc/v3/orders' && is_array($response->get_data())) {
        $data = $response->get_data();

        $objectResponse = new stdClass();
        $objectResponse->SALESORDER = $data;

        return new WP_REST_Response($objectResponse, 200);
    }
    return $response;
}, 10, 3);




/**************CUSTOM FUNCTIONS********************/

function get_order_data_by_date() {
    if (isset($_POST['date'])) {
        $date = sanitize_text_field($_POST['date']);
        $date_start = date('Y-m-d 00:00:00', strtotime($date));
        $date_end = date('Y-m-d 23:59:59', strtotime($date));

        // Fetch Completed Orders
        $completed_orders = wc_get_orders(array(
            'status' => 'completed',
            'date_created' => $date_start . '...' . $date_end,
        ));

        // Fetch Refunded Orders
        $refunded_orders = wc_get_orders(array(
            'status' => 'refunded',
            'date_created' => $date_start . '...' . $date_end,
        ));

        // Initialize variables
        $total_count = count($completed_orders);
        $total_amount = 0;
        $total_returns = count($refunded_orders);
        $total_return_value = 0;

        // Calculate total completed order amount
        foreach ($completed_orders as $order) {
            $total_amount += floatval($order->get_total()); // Ensure it's a numeric value
        }

        // Calculate total return order value
        foreach ($refunded_orders as $order) {
            $total_return_value += floatval($order->get_total()); // Ensure it's a numeric value
        }

        // Return data as JSON (without formatting)
        wp_send_json_success([
            'count' => $total_count,
            'total' => $total_amount, // Raw number
            'returns' => $total_returns,
            'return_value' => $total_return_value // Raw number
        ]);
    }
    wp_die();
}

add_action('wp_ajax_get_order_data_by_date', 'get_order_data_by_date');
add_action('wp_ajax_nopriv_get_order_data_by_date', 'get_order_data_by_date');


// Function to get the total order amount of completed orders
function get_total_completed_order_amount() {

    // Get completed orders
    $completed_orders = wc_get_orders( array(
        'status' => 'completed',
        'type'   => 'shop_order',

    ) );


    // Initialize total amount

    $total_amount = 0;

    // Loop through completed orders and sum the total amount

    foreach ( $completed_orders as $order ) {

        $total_amount += $order->get_total();

    }

    // Return the total amount
    return $total_amount;

}



// Function to display the total completed order amount using shortcode

function display_total_completed_order_amount_shortcode() {

    $total_amount = get_total_completed_order_amount();

    return '<p>' . wc_price( $total_amount ) . '</p>';

}



// Function to get the total number of completed orders

function get_total_completed_orders_count() {

    // Get completed orders

    $completed_orders = wc_get_orders( array(

        'status' => 'completed',

        'type'   => 'shop_order',

    ) );



    // Count completed orders

    $total_count = count( $completed_orders );



    // Return the total count
    return $total_count;
}

// Function to display the total completed order count using shortcode

function display_total_completed_orders_count_shortcode() {

    $total_count = get_total_completed_orders_count();

    return '<p>' . $total_count . '</p>';

}

// Register the shortcode

add_shortcode( 'total_completed_orders_count', 'display_total_completed_orders_count_shortcode' );





// Function to get the total value of returned orders

function get_total_returned_order_value() {

    // Get returned orders

    $returned_orders = wc_get_orders( array(

        'status' => 'refunded', // Assuming the status for returned orders is 'wc-refunded'

        'type'   => 'shop_order',

    ) );



    // Initialize total value

    $total_value = 0;



    // Loop through returned orders and sum the total value

    foreach ( $returned_orders as $order ) {

        $total_value += $order->get_total();

    }



    // Return the total value

    return $total_value;

}



// Function to display the total returned order value using shortcode

function display_total_returned_order_value_shortcode() {

    $total_value = get_total_returned_order_value();

    return '<p>' . wc_price( $total_value ) . '</p>';

}



// Register the shortcode

add_shortcode( 'total_returned_order_value', 'display_total_returned_order_value_shortcode' );



// Function to get the total number of returned orders

function get_total_returned_order_number() {

    // Get returned orders

    $returned_orders = wc_get_orders( array(

        'status' => 'wc-refunded', // Assuming the status for returned orders is 'wc-refunded'

        'type'   => 'shop_order',

    ) );



    // Count returned orders

    $total_number = count( $returned_orders );



    // Return the total number

    return $total_number;

}



// Function to display the total returned order number using shortcode

function display_total_returned_order_number_shortcode() {

    $total_number = get_total_returned_order_number();

    return '<p>' . $total_number . '</p>';

}



// Register the shortcode

add_shortcode( 'total_returned_order_number', 'display_total_returned_order_number_shortcode' );



// Function to display the net total ordered value using shortcode

function display_net_total_ordered_value_shortcode() {

    // Calculate total ordered value and total returned value

    $total_ordered_value = get_total_completed_order_amount();

    $total_returned_value = get_total_returned_order_value();



    // Calculate net total ordered value

    $net_total_ordered_value = $total_ordered_value - $total_returned_value;

    // Return the net total ordered value

    return '<p class="text-white">' . wc_price( $net_total_ordered_value ) . '</p>';

}



add_shortcode( 'net_total_ordered_value', 'display_net_total_ordered_value_shortcode' );


//Function to display the shipping address of a user using shortcode
function display_shipping_address_shortcode() {
    // Check if the user is logged in
    if (is_user_logged_in()) {
        $user_id = get_current_user_id();

        // Get user meta data for shipping address
        $shipping_address = array(
            'first_name' => get_user_meta($user_id, 'billing_first_name', true),
            'last_name'  => get_user_meta($user_id, 'shipping_last_name', true),
			'distributor_code'    => get_user_meta($user_id, 'shipping_distributor_code', true),
			'address_1'  => get_user_meta($user_id, 'shipping_address_1', true),
			'state'      => get_user_meta($user_id, 'shipping_state', true),
            'location'    => get_user_meta($user_id, 'shipping_location', true),
            'pin'       => get_user_meta($user_id, 'shipping_pin', true),            
            'gst'   => get_user_meta($user_id, 'shipping_gst', true),
            'email'    => get_user_meta($user_id, 'shipping_email', true),
			'contact_person'    => get_user_meta($user_id, 'shipping_contact_person', true),
			'mobile'    => get_user_meta($user_id, 'shipping_mobile', true),
        );

        // Format the address
        $formatted_address = WC()->countries->get_formatted_address($shipping_address);

        // Return the formatted address as HTML
        return '<div class="user-shipping-address">' . $formatted_address . '</div>';
    } else {
        return '<div class="user-shipping-address">Please log in to view your shipping address.</div>';
    }
}

// Register the shortcode
add_shortcode('display_shipping_address', 'display_shipping_address_shortcode');


//Function to display the billing address of a user using shortcode
function display_billing_address_shortcode() {
    // Check if the user is logged in
    if (is_user_logged_in()) {
        $user_id = get_current_user_id();

        // Get user meta data for billing address
        $billing_address = array(
           'first_name' => get_user_meta($user_id, 'shipping_first_name', true),
            'last_name'  => get_user_meta($user_id, 'shipping_last_name', true),
			'address_1'  => get_user_meta($user_id, 'shipping_address_1', true),
			'state'      => get_user_meta($user_id, 'shipping_state', true),
            'location'    => get_user_meta($user_id, 'shipping_location', true),
            'pin'       => get_user_meta($user_id, 'shipping_pin', true),            
            'gst'   => get_user_meta($user_id, 'shipping_gst', true),
            'email'    => get_user_meta($user_id, 'shipping_email', true),
			'contact_person'    => get_user_meta($user_id, 'shipping_contact_person', true),
			'mobile'    => get_user_meta($user_id, 'shipping_mobile', true),
        );

        // Format the address
        $formatted_address = WC()->countries->get_formatted_address($billing_address);

        // Return the formatted address as HTML
        return '<div class="user-billing-address">' . $formatted_address . '</div>';
    } else {
        return '<div class="user-billing-address">Please log in to view your billing address.</div>';
    }
}

// Register the shortcode
add_shortcode('display_billing_address', 'display_billing_address_shortcode');



//Add Custom Fields in user profile (For New Billing Address)
add_action( 'show_user_profile', 'cxc_extra_user_profile_fields' );
add_action( 'edit_user_profile', 'cxc_extra_user_profile_fields' );

function cxc_extra_user_profile_fields( $user ) {
	$name = get_user_meta( $user->ID , 'name', true );
    $distributor_code = get_user_meta( $user->ID , 'distributor_code', true );
    $address = get_user_meta( $user->ID , 'address', true );
    $address = get_user_meta( $user->ID , 'address', true );
    $state = get_user_meta( $user->ID , 'state', true );
    $location = get_user_meta( $user->ID, 'location', true );
	$pin = get_user_meta( $user->ID , 'pin', true );
    $gst = get_user_meta( $user->ID , 'gst', true );
    $email = get_user_meta( $user->ID , 'email', true );
    $contact_person = get_user_meta( $user->ID , 'contact_person', true );
    $mobile = get_user_meta( $user->ID , 'mobile', true );
	?>

	<h3><?php _e( "New Billing Information", "cxc-codexcoach" ); ?></h3>
	<table class="form-table">
		<tr>
			<th><label for="name"><?php _e("Distributor Name"); ?></label></th>
			<td>
				<input type="text" name="name" id="name" value="<?php echo $name; ?>" class="regular-text" /><br />
				<span class="description"><?php _e("Please enter your name."); ?></span>
			</td>
		</tr>
        <tr>
			<th><label for="distributor_code"><?php _e("Distributor Code"); ?></label></th>
			<td>
				<input type="number" name="distributor_code" id="distributor_code" value="<?php echo $distributor_code; ?>" class="regular-text" /><br />
				<span class="description"><?php _e("Please enter your code."); ?></span>
			</td>
		</tr>
        <tr>
			<th><label for="address"><?php _e("Address"); ?></label></th>
			<td>
				<input type="text" name="address" id="address" value="<?php echo $address; ?>" class="regular-text" /><br />
				<span class="description"><?php _e("Please enter your address."); ?></span>
			</td>
		</tr>
        <tr>
			<th><label for="address"><?php _e("Address"); ?></label></th>
			<td>
				<input type="text" name="address" id="address" value="<?php echo $address; ?>" class="regular-text" /><br />
				<span class="description"><?php _e("Please enter your address."); ?></span>
			</td>
		</tr>
        <tr>
			<th><label for="state"><?php _e("State"); ?></label></th>
			<td>
				<input type="text" name="state" id="state" value="<?php echo $state; ?>" class="regular-text" /><br />
				<span class="description"><?php _e("Please enter your state."); ?></span>
			</td>
		</tr>
		<tr>
			<th><label for="location"><?php _e("Location"); ?></label></th>
			<td>
				<input type="text" name="location" id="location" value="<?php echo $location; ?>" class="regular-text" /><br />
				<span class="description"><?php _e("Please enter your location."); ?></span>
			</td>
		</tr>
		<tr>
			<th><label for="pin"><?php _e("Pin"); ?></label></th>
			<td>
				<input type="number" name="pin" id="pin" value="<?php echo $pin; ?>" class="regular-text" /><br />
				<span class="description"><?php _e("Please enter your pin."); ?></span>
			</td>
		</tr>
		<tr>
			<th><label for="gst"><?php _e("GST"); ?></label></th>
			<td>
				<input type="text" name="gst" id="gst" value="<?php echo $gst; ?>" class="regular-text" /><br />
				<span class="description"><?php _e("Please enter your gst."); ?></span>
			</td>
		</tr>
        <tr>
			<th><label for="email"><?php _e("Email"); ?></label></th>
			<td>
				<input type="email" name="email" id="email" value="<?php echo $email; ?>" class="regular-text" /><br />
				<span class="description"><?php _e("Please enter your email."); ?></span>
			</td>
		</tr>
        <tr>
			<th><label for="contact_person"><?php _e("Contact Person"); ?></label></th>
			<td>
				<input type="text" name="contact_person" id="contact_person" value="<?php echo $contact_person; ?>" class="regular-text" /><br />
				<span class="description"><?php _e("Please enter your contact person."); ?></span>
			</td>
		</tr>
        <tr>
			<th><label for="mobile"><?php _e("Mobile"); ?></label></th>
			<td>
				<input type="tel" name="mobile" id="mobile" value="<?php echo $mobile; ?>" class="regular-text" /><br />
				<span class="description"><?php _e("Please enter your mobile number."); ?></span>
			</td>
		</tr>
	</table>
	<?php
}


add_action( 'personal_options_update', 'cxc_save_extra_user_profile_fields' );
add_action( 'edit_user_profile_update', 'cxc_save_extra_user_profile_fields' );

function cxc_save_extra_user_profile_fields( $user_id ) {
	
	if( ! isset( $_POST[ '_wpnonce' ] ) || ! wp_verify_nonce( $_POST[ '_wpnonce' ], 'update-user_' . $user_id ) ) {
		return;
	}
	
	if( ! current_user_can( 'edit_user', $user_id ) ) {
		return;
	}

	update_user_meta( $user_id, 'name', sanitize_text_field( $_POST[ 'name' ] ) );
	update_user_meta( $user_id, 'distributor_code', sanitize_text_field( $_POST[ 'distributor_code' ] ) );
    update_user_meta( $user_id, 'address', sanitize_text_field( $_POST[ 'address' ] ) );
    update_user_meta( $user_id, 'address', sanitize_text_field( $_POST[ 'address' ] ) );
	update_user_meta( $user_id, 'state', sanitize_text_field( $_POST[ 'state' ] ) );
	update_user_meta( $user_id, 'location', sanitize_text_field( $_POST[ 'location' ] ) );
    update_user_meta( $user_id, 'pin', sanitize_text_field( $_POST[ 'pin' ] ) );
	update_user_meta( $user_id, 'gst', sanitize_text_field( $_POST[ 'gst' ] ) );
	update_user_meta( $user_id, 'email', sanitize_text_field( $_POST[ 'email' ] ) );
	update_user_meta( $user_id, 'contact_person', sanitize_text_field( $_POST[ 'contact_person' ] ) );
    update_user_meta( $user_id, 'mobile', sanitize_text_field( $_POST[ 'mobile' ] ) );

}




// Create shortcode to display custom user profile fields data
add_shortcode( 'custom_user_profile_fields_data', 'cxc_custom_user_profile_fields_data_shortcode' );
function cxc_custom_user_profile_fields_data_shortcode() {
    ob_start();
  $user_id = get_current_user_id();

    // Helper function to return value or NA
    function val_or_na($value) {
        return !empty($value) ? esc_html($value) : 'NILL';
    }
    // Fetch and handle user meta
    $name = val_or_na(get_user_meta($user_id, 'billing_first_name', true));
    $distributor_code = val_or_na(get_user_meta($user_id, 'distributor_code', true));
    $address = val_or_na(get_user_meta($user_id, 'address', true));
    $state = val_or_na(get_user_meta($user_id, 'state', true));
    $location = val_or_na(get_user_meta($user_id, 'location', true));
    $pin = val_or_na(get_user_meta($user_id, 'pin', true));
    $gst = val_or_na(get_user_meta($user_id, 'gst', true));
    $email = val_or_na(get_user_meta($user_id, 'email', true));
    $contact_person = val_or_na(get_user_meta($user_id, 'contact_person', true));
    $mobile = val_or_na(get_user_meta($user_id, 'mobile', true));
    $pan_number = val_or_na(get_user_meta($user_id, 'billing_pan_number', true));
    $alternate_contact_person_1 = val_or_na(get_user_meta($user_id, 'billing_alternate_contact_person_1', true));
    $alternate_mobile_1 = val_or_na(get_user_meta($user_id, 'billing_alternate_mobile_1', true));
    $alternate_contact_person_2 = val_or_na(get_user_meta($user_id, 'billing_alternate_contact_person_2', true));
    $alternate_mobile_2 = val_or_na(get_user_meta($user_id, 'billing_alternate_mobile_2', true));
    $payment_term = val_or_na(get_user_meta($user_id, 'billing_payment_term', true));

    ?>

<div class="user-profile-grid">
    <div class="user-profile-item"><span class="user-profile-label">Distributor Name:</span> <span class="user-profile-data"><?php echo esc_html( $name ); ?></span></div>
    <div class="user-profile-item"><span class="user-profile-label">Distributor Code:</span> <span class="user-profile-data"><?php echo esc_html( $distributor_code ); ?></span></div>
    <div class="user-profile-item"><span class="user-profile-label">Address:</span> <span class="user-profile-data"><?php echo esc_html( $address ); ?></span></div>
	<div class="user-profile-item"><span class="user-profile-label">City:</span> <span class="user-profile-data"><?php echo esc_html( $location ); ?></span></div>
    <div class="user-profile-item"><span class="user-profile-label">State:</span> <span class="user-profile-data"><?php echo esc_html( $state ); ?></span></div>
    
    <div class="user-profile-item"><span class="user-profile-label">Pin Code:</span> <span class="user-profile-data"><?php echo esc_html( $pin ); ?></span></div>
    <div class="user-profile-item"><span class="user-profile-label">GST Number:</span> <span class="user-profile-data"><?php echo esc_html( $gst ); ?></span></div>
    <div class="user-profile-item"><span class="user-profile-label">PAN Number:</span> <span class="user-profile-data"><?php echo esc_html( $pan_number ); ?></span></div>
    <div class="user-profile-item"><span class="user-profile-label">Email:</span> <span class="user-profile-data"><?php echo esc_html( $email ); ?></span></div>
    <div class="user-profile-item"><span class="user-profile-label">Contact Person Name:</span> <span class="user-profile-data"><?php echo esc_html( $contact_person ); ?></span></div>
    <div class="user-profile-item"><span class="user-profile-label">Contact Person Mobile:</span> <span class="user-profile-data"><?php echo esc_html( $mobile ); ?></span></div>
    <div class="user-profile-item"><span class="user-profile-label">Alternate Contact Person Name:</span> <span class="user-profile-data"><?php echo esc_html( $alternate_contact_person_1 ); ?></span></div>
    <div class="user-profile-item"><span class="user-profile-label">Alternate Mobile No:</span> <span class="user-profile-data"><?php echo esc_html( $alternate_mobile_1 ); ?></span></div>
    <div class="user-profile-item"><span class="user-profile-label">Alternate Contact Person Name:</span> <span class="user-profile-data"><?php echo esc_html( $alternate_contact_person_2 ); ?></span></div>
    <div class="user-profile-item"><span class="user-profile-label">Alternate Mobile No:</span> <span class="user-profile-data"><?php echo esc_html( $alternate_mobile_2 ); ?></span></div>
    <div class="user-profile-item"><span class="user-profile-label">Payment Term:</span> <span class="user-profile-data"><?php echo esc_html( $payment_term ); ?></span></div>
</div>

    <?php

    return ob_get_clean();
}


// Display product main description below price in product card
add_action( 'woocommerce_after_shop_loop_item_title', 'custom_product_main_description', 10 );
function custom_product_main_description() {
    global $product;

    if ( ! $product->get_description() ) {
        return;
    }

    echo '<div class="woocommerce-product-details__description">' . $product->get_description() . '</div>';
}



// Hide product price for non-logged-in users
add_filter( 'woocommerce_get_price_html', 'hide_price_not_logged_in', 10, 2 );
function hide_price_not_logged_in( $price, $product ) {
    if ( ! is_user_logged_in() ) {
        $price = '';
    }
    return $price;
}


// Hide add to cart button for non-logged-in users
add_filter( 'woocommerce_is_purchasable', 'hide_add_to_cart_not_logged_in', 10, 2 );
function hide_add_to_cart_not_logged_in( $purchasable, $product ) {
    if ( ! is_user_logged_in() ) {
        $purchasable = false;
    }
    return $purchasable;
}

/**
 * Display the "qib-container" button based on user login status.
 */
function display_qib_button() {
    if ( is_user_logged_in() ) {
        // Show the button for logged-in users
        echo '<div class="qib-container">Your button content here</div>';
    }
    // Continue with other content or logic
}



add_action( 'woocommerce_before_add_to_cart_button', 'hide_variation_add_to_cart_not_logged_in' );
function hide_variation_add_to_cart_not_logged_in() {
    if ( ! is_user_logged_in() ) {
        ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var addToCartDiv = document.querySelector('.woocommerce-variation-add-to-cart');
                if (addToCartDiv) {
                    addToCartDiv.style.display = 'none';
                }
            });
        </script>
        <?php
    }
}




add_filter( 'woocommerce_dropdown_variation_attribute_options_html', 'change_variation_option_text', 10, 2 );

function change_variation_option_text( $html, $args ) {
    if ( 'pa_size' === $args['attribute'] ) {
        $html = str_replace( 'Choose an option', 'Size', $html );
    }
    return $html;
}


add_action( 'wp_footer', 'hide_product_variation_form_not_logged_in' );
function hide_product_variation_form_not_logged_in() {
    // Check if user is not logged in
    if ( ! is_user_logged_in() ) {
        ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var variationForm = document.querySelector('.swatch-align-center');
                if (variationForm) {
                    variationForm.style.display = 'none';
                }
            });
        </script>
        <?php
    }
}


add_filter('woocommerce_variable_sale_price_html', 'show_minimum_variation_price', 10, 2 );
add_filter('woocommerce_variable_price_html', 'show_minimum_variation_price', 10, 2 );

function show_minimum_variation_price( $price, $product ) {
    $prices = $product->get_variation_prices( true );
    $min_price = current( $prices['price'] );
    $price = '<span class="woocommerce-Price-amount amount"><bdi>' . wc_price( $min_price ) . '</bdi></span>';
    return $price;
}

add_filter('woocommerce_currency_symbol', 'change_currency_symbol', 10, 2);

function change_currency_symbol( $currency_symbol, $currency ) {
    switch( $currency ) {
        case 'INR': 
            return 'INR ';
        default:
            return $currency_symbol;
    }
}



add_filter('woocommerce_get_price_html', 'add_pair_after_price', 10, 2);

function add_pair_after_price($price_html, $product) {
    if (is_product_category()) {
        $price_html = str_replace('</bdi></span></bdi></span>', '</bdi></span> /Pair</bdi></span>', $price_html);
    }
    return $price_html;
}


add_filter('woocommerce_get_image_size_thumbnail', 'custom_woocommerce_thumbnail_crop_top');
function custom_woocommerce_thumbnail_crop_top($size) {
    return array(
      
        'width'  => 300,   // Adjust the width as needed
        'height' => 300,   // Adjust the height as needed
        'crop'   => array('center', 'top')  // Crop the top part of the image
    );
}

//Add Billing gst_number and contact_person
function rename_billing_address_section($translated_text, $text, $domain) {
    if ($text === 'Customer billing address' && $domain === 'woocommerce') {
        return __('Distributor Billing Address', 'woocommerce');
    }
    return $translated_text;
}
add_filter('gettext', 'rename_billing_address_section', 20, 3);
// Add custom fields to My Account > Billing & Admin User Profile
function add_custom_fields_to_billing_address_section($fields) {
    $fields['billing']['fields']['billing_gst_number'] = array(
        'label'       => __('GST Number', 'woocommerce'),
        'description' => __('Enter the distributor GST number.', 'woocommerce'),
        'type'        => 'text',
        'required'    => false,
        'show'        => true,
    );

    $fields['billing']['fields']['billing_contact_person'] = array(
        'label'       => __('Contact Person', 'woocommerce'),
        'description' => __('Enter the contact person for billing.', 'woocommerce'),
        'type'        => 'text',
        'required'    => false,
        'show'        => true,
    );

    $fields['billing']['fields']['billing_pan_number'] = array(
        'label'       => __('PAN Number', 'woocommerce'),
        'description' => __('Enter the PAN number.', 'woocommerce'),
        'type'        => 'text',
        'required'    => false,
        'show'        => true,
    );

    // First Alternate Contact & Mobile
    $fields['billing']['fields']['billing_alternate_contact_person_1'] = array(
        'label'       => __('Alternate Contact Person 1', 'woocommerce'),
        'description' => __('Enter the first alternate contact person.', 'woocommerce'),
        'type'        => 'text',
        'required'    => false,
        'show'        => true,
    );

    $fields['billing']['fields']['billing_alternate_mobile_1'] = array(
        'label'       => __('Alternate Mobile Number 1', 'woocommerce'),
        'description' => __('Enter the first alternate mobile number.', 'woocommerce'),
        'type'        => 'text',
        'required'    => false,
        'show'        => true,
    );

    // Second Alternate Contact & Mobile
    $fields['billing']['fields']['billing_alternate_contact_person_2'] = array(
        'label'       => __('Alternate Contact Person 2', 'woocommerce'),
        'description' => __('Enter the second alternate contact person.', 'woocommerce'),
        'type'        => 'text',
        'required'    => false,
        'show'        => true,
    );

    $fields['billing']['fields']['billing_alternate_mobile_2'] = array(
        'label'       => __('Alternate Mobile Number 2', 'woocommerce'),
        'description' => __('Enter the second alternate mobile number.', 'woocommerce'),
        'type'        => 'text',
        'required'    => false,
        'show'        => true,
    );

    // Payment Term
    $fields['billing']['fields']['billing_payment_term'] = array(
        'label'       => __('Payment Term', 'woocommerce'),
        'description' => __('Enter the payment term.', 'woocommerce'),
        'type'        => 'text',
        'required'    => false,
        'show'        => true,
    );

    return $fields;
}
add_filter('woocommerce_customer_meta_fields', 'add_custom_fields_to_billing_address_section');

// Save custom fields data in user meta
function save_distributor_billing_fields($user_id) {
    $fields = [
        'billing_gst_number', 
        'billing_contact_person', 
        'billing_pan_number', 
        'billing_alternate_contact_person_1', 
        'billing_alternate_mobile_1', 
        'billing_alternate_contact_person_2', 
        'billing_alternate_mobile_2',
        'billing_payment_term'
    ];

    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_user_meta($user_id, $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('personal_options_update', 'save_distributor_billing_fields');
add_action('edit_user_profile_update', 'save_distributor_billing_fields');

// Add custom fields to WooCommerce Checkout
function custom_billing_fields($fields) {
    $fields['billing']['billing_gst_number'] = array(
        'type'        => 'text',
        'label'       => __('GST Number', 'woocommerce'),
        'placeholder' => __('Enter GST Number', 'woocommerce'),
        'required'    => false,
        'class'       => array('form-row-wide'),
        'priority'    => 110,
    );

    $fields['billing']['billing_contact_person'] = array(
        'type'        => 'text',
        'label'       => __('Contact Person', 'woocommerce'),
        'placeholder' => __('Enter Contact Person', 'woocommerce'),
        'required'    => false,
        'class'       => array('form-row-wide'),
        'priority'    => 120,
    );

    $fields['billing']['billing_pan_number'] = array(
        'type'        => 'text',
        'label'       => __('PAN Number', 'woocommerce'),
        'placeholder' => __('Enter PAN Number', 'woocommerce'),
        'required'    => false,
        'class'       => array('form-row-wide'),
        'priority'    => 130,
    );

    // First Alternate Contact & Mobile
    $fields['billing']['billing_alternate_contact_person_1'] = array(
        'type'        => 'text',
        'label'       => __('Alternate Contact Person 1', 'woocommerce'),
        'placeholder' => __('Enter Alternate Contact Person 1', 'woocommerce'),
        'required'    => false,
        'class'       => array('form-row-wide'),
        'priority'    => 140,
    );

    $fields['billing']['billing_alternate_mobile_1'] = array(
        'type'        => 'text',
        'label'       => __('Alternate Mobile Number 1', 'woocommerce'),
        'placeholder' => __('Enter Alternate Mobile Number 1', 'woocommerce'),
        'required'    => false,
        'class'       => array('form-row-wide'),
        'priority'    => 150,
    );

    // Second Alternate Contact & Mobile
    $fields['billing']['billing_alternate_contact_person_2'] = array(
        'type'        => 'text',
        'label'       => __('Alternate Contact Person 2', 'woocommerce'),
        'placeholder' => __('Enter Alternate Contact Person 2', 'woocommerce'),
        'required'    => false,
        'class'       => array('form-row-wide'),
        'priority'    => 160,
    );

    $fields['billing']['billing_alternate_mobile_2'] = array(
        'type'        => 'text',
        'label'       => __('Alternate Mobile Number 2', 'woocommerce'),
        'placeholder' => __('Enter Alternate Mobile Number 2', 'woocommerce'),
        'required'    => false,
        'class'       => array('form-row-wide'),
        'priority'    => 170,
    );

    // Payment Term
    $fields['billing']['billing_payment_term'] = array(
        'type'        => 'text',
        'label'       => __('Payment Term', 'woocommerce'),
        'placeholder' => __('Enter Payment Term', 'woocommerce'),
        'required'    => false,
        'class'       => array('form-row-wide'),
        'priority'    => 180,
    );

    return $fields;
}
add_filter('woocommerce_checkout_fields', 'custom_billing_fields');

add_action('woocommerce_checkout_update_order_meta', 'save_custom_checkout_fields');
function save_custom_checkout_fields($order_id) {
    if (!empty($_POST['billing_gst_number'])) {
        update_post_meta($order_id, 'billing_gst_number', sanitize_text_field($_POST['billing_gst_number']));
    }
    if (!empty($_POST['billing_contact_person'])) {
        update_post_meta($order_id, 'billing_contact_person', sanitize_text_field($_POST['billing_contact_person']));
    }
}
add_action('woocommerce_admin_order_data_after_billing_address', 'display_custom_checkout_fields_in_admin', 10, 1);
function display_custom_checkout_fields_in_admin($order){
    $gst_number = get_post_meta($order->get_id(), 'billing_gst_number', true);
    $contact_person = get_post_meta($order->get_id(), 'billing_contact_person', true);

    if ($gst_number) {
        echo '<p><strong>' . __('GST Number') . ':</strong> ' . $gst_number . '</p>';
    }
    if ($contact_person) {
        echo '<p><strong>' . __('Contact Person') . ':</strong> ' . $contact_person . '</p>';
    }
}

function distributor_billing_details_shortcode($atts) {
    // Get the current user ID
    $user_id = get_current_user_id();
    
    if (!$user_id) {
        return '<p>Please log in to view billing details.</p>';
    }

    // Get WooCommerce user meta for billing details
    $billing_data = [
        'Name' => get_user_meta($user_id, 'billing_first_name', true) . ' ' . get_user_meta($user_id, 'billing_last_name', true),
//         'Company' => get_user_meta($user_id, 'billing_company', true),
        'Address' => get_user_meta($user_id, 'billing_address_1', true) . ' ' . get_user_meta($user_id, 'billing_address_2', true),
        'City' => get_user_meta($user_id, 'billing_city', true),
        'State' => WC()->countries->states[get_user_meta($user_id, 'billing_country', true)][get_user_meta($user_id, 'billing_state', true)] ?? get_user_meta($user_id, 'billing_state', true),
        'Postcode' => get_user_meta($user_id, 'billing_postcode', true),
        'Country' => WC()->countries->countries[get_user_meta($user_id, 'billing_country', true)] ?? get_user_meta($user_id, 'billing_country', true),
        'Phone' => get_user_meta($user_id, 'billing_phone', true),
        'Email' => get_user_meta($user_id, 'billing_email', true),
        'GST Number' => get_user_meta($user_id, 'billing_gst_number', true),
        'Contact Person' => get_user_meta($user_id, 'billing_contact_person', true),
    ];

	foreach ($billing_data as $key => $value) {
    $billing_data[$key] = !empty($value) ? esc_html($value) : 'NILL';
}
	
    ob_start();
    ?>



    <div class="billing-details">
        <?php foreach ($billing_data as $label => $value) : ?>
            <div class="billing-row">
                <div class="billing-label"><?php echo esc_html($label); ?>:</div>
                <div class="billing-data"><?php echo esc_html($value); ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php
    return ob_get_clean();
}

add_shortcode('distributor_billing_details', 'distributor_billing_details_shortcode');

// Add additional shipping addresses below the default WooCommerce shipping address
add_action('show_user_profile', 'add_custom_shipping_addresses_section');
add_action('edit_user_profile', 'add_custom_shipping_addresses_section');

function add_custom_shipping_addresses_section($user) {
    // Get stored additional addresses
    $addresses = get_user_meta($user->ID, 'additional_shipping_addresses', true);
    $addresses = !empty($addresses) ? maybe_unserialize($addresses) : [];

    ?>
    <h2><?php _e('Additional Shipping Addresses', 'woocommerce'); ?></h2>
    <table class="form-table" id="additional-shipping-addresses">
        <tbody>
        <?php foreach ($addresses as $index => $address) : ?>
            <tr><th><label>Address <?php echo $index + 1; ?></label></th></tr>
			<tr><th><label for="shipping_first_name">First Name</label></th>
				<td><input type="text" name="shipping_addresses[<?php echo $index; ?>][first_name]" value="<?php echo esc_attr($address['first_name']); ?>" placeholder="First Name"></td>
			</tr>
			<tr><th><label for="shipping_first_name">Last Name</label></th>
				<td><input type="text" name="shipping_addresses[<?php echo $index; ?>][last_name]" value="<?php echo esc_attr($address['last_name']); ?>" placeholder="Last Name"></td>
			</tr>
			<tr><th><label for="shipping_company">Company Name</label></th>
				<td> <input type="text" name="shipping_addresses[<?php echo $index; ?>][shippingcompany]" value="<?php echo esc_attr($address['shippingcompany']); ?>" placeholder="Shipping Company"></td>
			</tr>
			<tr><th><label for="shipping_address_1">Address Line 1</label></th>
				<td>  <input type="text" name="shipping_addresses[<?php echo $index; ?>][address_1]" value="<?php echo esc_attr($address['address_1']); ?>" placeholder="Address Line 1"></td>
			</tr>
			<tr><th><label for="shipping_address_2">Address Line 2</label></th>
				<td>  <input type="text" name="shipping_addresses[<?php echo $index; ?>][address_2]" value="<?php echo esc_attr($address['address_2']); ?>" placeholder="Address Line 2"></td>
			</tr>
			<tr><th><label for="shipping_city">City</label></th>
				<td>  <input type="text" name="shipping_addresses[<?php echo $index; ?>][city]" value="<?php echo esc_attr($address['city']); ?>" placeholder="City"></td>
			</tr>
			<tr>
    <th><label for="shipping_country">Country</label></th>
    <td>
        <?php 
        $countries_obj = new WC_Countries();
        $countries = $countries_obj->get_countries();
        ?>
        <select name="shipping_addresses[<?php echo $index; ?>][country]" class="country-dropdown">
            <?php foreach ($countries as $code => $name) : ?>
                <option value="<?php echo esc_attr($code); ?>" <?php selected($address['country'], $code); ?>>
                    <?php echo esc_html($name); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </td>
</tr>

<tr>
    <th><label for="shipping_state">State</label></th>
    <td>
        <select name="shipping_addresses[<?php echo $index; ?>][state]" class="state-dropdown">
            <?php 
            $selected_country = !empty($address['country']) ? $address['country'] : 'IN';
            $states = $countries_obj->get_states($selected_country);
            ?>
            <option value=""><?php _e('Select a state', 'woocommerce'); ?></option>
            <?php if (!empty($states)) : ?>
                <?php foreach ($states as $code => $name) : ?>
                    <option value="<?php echo esc_attr($code); ?>" <?php selected($address['state'], $code); ?>>
                        <?php echo esc_html($name); ?>
                    </option>
                <?php endforeach; ?>
            <?php else : ?>
                <option value=""><?php _e('No states available', 'woocommerce'); ?></option>
            <?php endif; ?>
        </select>
    </td>
</tr>

<tr>
    <th><label for="shipping_postcode">Postcode</label></th>
    <td>
        <input type="text" name="shipping_addresses[<?php echo $index; ?>][postcode]" 
               value="<?php echo esc_attr($address['postcode']); ?>" 
               placeholder="Postcode">
    </td>
</tr>
			<tr><th><label for="shipping_phone">Shipping Phone Number</label></th>
				<td>  <input type="text" name="shipping_addresses[<?php echo $index; ?>][shippingphone]" value="<?php echo esc_attr($address['shippingphone']); ?>" placeholder="Phone"></td>
			</tr>
			<tr>
    <th><label for="shipping_postcode">Shipping GST Number</label></th>
    <td>
        
					 <input type="text" name="shipping_addresses[<?php echo $index; ?>][shippinggst]" value="<?php echo esc_attr($address['shippinggst']); ?>" placeholder="Shipping GST Number">
    </td>
</tr>

					
                
        <?php endforeach; ?>
        </tbody>
    </table>
    <button type="button" id="add-new-shipping-address" class="button">Add New Address</button>
<script>
jQuery(document).ready(function($) {
    $('.country-dropdown').change(function() {
        var country = $(this).val();
        var stateDropdown = $(this).closest('tr').next().find('.state-dropdown');

        $.ajax({
            url: '<?php echo admin_url("admin-ajax.php"); ?>',
            type: 'POST',
            data: {
                action: 'get_states_by_country',
                country: country
            },
            beforeSend: function() {
                stateDropdown.html('<option>Loading...</option>'); // Show loading
            },
            success: function(response) {
                stateDropdown.html(response);
            }
        });
    });
});
</script>

    <script>
        jQuery(document).ready(function($) {
            $("#add-new-shipping-address").click(function() {
                let index = $("#additional-shipping-addresses tbody tr").length;
                $("#additional-shipping-addresses tbody").append(`
                    <tr><th><label>Address ` + (index + 1) + `</label></th></tr>
					<tr><th><label>First Name</label></th><td><input type="text" name="shipping_addresses[` + index + `][first_name]" placeholder="First Name"></td></tr>
                        <td>
                            <input type="text" name="shipping_addresses[` + index + `][last_name]" placeholder="Last Name"><br>
                            <input type="text" name="shipping_addresses[` + index + `][address_1]" placeholder="Address Line 1"><br>
                            <input type="text" name="shipping_addresses[` + index + `][address_2]" placeholder="Address Line 2"><br>
                            <input type="text" name="shipping_addresses[` + index + `][city]" placeholder="City"><br>
                            <input type="text" name="shipping_addresses[` + index + `][state]" placeholder="State"><br>
                            <input type="text" name="shipping_addresses[` + index + `][postcode]" placeholder="Postcode"><br>
                            <input type="text" name="shipping_addresses[` + index + `][country]" placeholder="Country">
							<input type="text" name="shipping_addresses[` + index + `][shippingcompany]" placeholder="Company Name">
<input type="tel" name="shipping_addresses[` + index + `][shippingphone]" placeholder="Shipping Phone">
							<input type="text" name="shipping_addresses[` + index + `][shippinggst]" placeholder="GST Number">
                        </td>
                    
                `);
            });
        });
    </script>
    <?php
}

add_action('wp_ajax_get_states_by_country', 'get_states_by_country_callback');
add_action('wp_ajax_nopriv_get_states_by_country', 'get_states_by_country_callback');

function get_states_by_country_callback() {
    if (isset($_POST['country'])) {
        $country = sanitize_text_field($_POST['country']);
        $countries_obj = new WC_Countries();
        $states = $countries_obj->get_states($country);

        if (!empty($states)) {
            foreach ($states as $code => $name) {
                echo '<option value="' . esc_attr($code) . '">' . esc_html($name) . '</option>';
            }
        } else {
            echo '<option value="">' . __('No states available', 'woocommerce') . '</option>';
        }
    }
    wp_die();
}


// Save Additional Shipping Addresses
add_action('personal_options_update', 'save_custom_shipping_addresses');
add_action('edit_user_profile_update', 'save_custom_shipping_addresses');

function save_custom_shipping_addresses($user_id) {
    if (isset($_POST['shipping_addresses'])) {
        update_user_meta($user_id, 'additional_shipping_addresses', maybe_serialize($_POST['shipping_addresses']));
    }
}

// Change "Customer Shipping Address" to "Distributor Shipping Address" in Admin Panel
add_filter('woocommerce_customer_meta_fields', 'rename_woocommerce_shipping_address_label');

function rename_woocommerce_shipping_address_label($fields) {
    if (isset($fields['shipping'])) {
        $fields['shipping']['title'] = __('Distributor Shipping Address', 'woocommerce');
    }
    return $fields;
}


//////////
function get_user_shipping_addresses_with_selection() {
    if (!is_user_logged_in()) {
        return '<p>Please log in to manage your shipping addresses.</p>';
    }

    $user_id = get_current_user_id();
	$countries     = new \WC_Countries();
	$country_code  = get_user_meta($user_id, 'shipping_country', true);
	$state_code    = get_user_meta($user_id, 'shipping_state', true);
	$full_country_name = $countries->countries[ $country_code ] ?? $country_code;
	$full_state_name = $countries->states[ $country_code ][ $state_code ] ?? $state_code;

	
    $default_address = [
       
        'Name'    => get_user_meta($user_id, 'shipping_company', true),
        'Address'    => get_user_meta($user_id, 'shipping_address_1', true) . ' ' . get_user_meta($user_id, 'shipping_address_2', true),
        'City'       => get_user_meta($user_id, 'shipping_city', true),
        'State'      => $full_state_name,
        'Postcode'   => get_user_meta($user_id, 'shipping_postcode', true),
        'Country'    => $full_country_name,
        'GST'        => get_user_meta($user_id, 'shipping_gst_number', true),
		 'Contact Person' => get_user_meta($user_id, 'shipping_first_name', true) . ' ' . get_user_meta($user_id, 'shipping_last_name', true),
        'Phone'      => get_user_meta($user_id, 'shipping_phone', true),
        'Email'      => get_user_meta($user_id, 'billing_email', true),
    ];
	foreach ($default_address as $key => $value) {
    $default_address[$key] = !empty($value) ? esc_html($value) : 'NILL';
}

    $additional_addresses = maybe_unserialize(get_user_meta($user_id, 'additional_shipping_addresses', true));
    $additional_addresses = !empty($additional_addresses) ? $additional_addresses : [];

    $default_index = get_user_meta($user_id, 'default_shipping_address', true);

    ob_start();
    ?>

   <div class="shipping-address-grid">

        <label class="clickable shipping-box shipmain-box <?php echo ($default_index === 'woocommerce') ? 'highlighted-default' : ''; ?>">
            <input type="radio" name="default_address" value="woocommerce" class="set-default-address" <?php checked($default_index, 'woocommerce'); ?>>
            <?php foreach ($default_address as $label => $value) : ?>
			<div class="shipping-row">
				 <div class="shipping-label"> <?php echo esc_html($label); ?>:</div>
                <div class="shipping-data"> <?php echo esc_html($value); ?> </div>
			</div>
               
            <?php endforeach; ?>
        </label>

    <?php
// Custom labels for renaming keys
$custom_labels = [
    'shippingcompany' => 'Name',
    'full_address' => 'Address',
    'city' => 'City',
    'state' => 'State',
    'postcode' => 'Postal Code',
    'country' => 'Country',
    'shippinggst' => 'GST Number',
    'full_name' => 'Contact Person',
    'shippingphone' => 'Phone Number',
    'billing_email' => 'Email'
];

// Define the desired order of fields
$custom_order = [
    'shippingcompany',
    'full_address',
    'city',
    'state',
    'postcode',
    'country',
    'shippinggst',
    'full_name',
    'shippingphone',
    'billing_email'
];
?>

<?php if (!empty($additional_addresses)) : ?>
    <?php
    $countries = new \WC_Countries();

    foreach ($additional_addresses as $index => $address) :

        // Store original country code before it's changed
        $original_country = $address['country'] ?? '';

        // Merge First & Last Name
        if (isset($address['first_name'], $address['last_name'])) {
            $address['full_name'] = trim($address['first_name'] . ' ' . $address['last_name']);
            unset($address['first_name'], $address['last_name']);
        }

        // Merge Address 1 & Address 2
        if (isset($address['address_1'], $address['address_2'])) {
            $address['full_address'] = trim($address['address_1'] . ', ' . $address['address_2']);
            unset($address['address_1'], $address['address_2']);
        }

        // Replace country code with full name
        if (!empty($address['country'])) {
            $address['country'] = $countries->countries[$address['country']] ?? $address['country'];
        }

        // Replace state code with full name
        if (!empty($original_country) && !empty($address['state'])) {
            $address['state'] = $countries->states[$original_country][$address['state']] ?? $address['state'];
        }

        // Replace empty fields with 'NILL'
        foreach ($address as $key => $value) {
            $address[$key] = !empty($value) ? esc_html($value) : 'NILL';
        }
    ?>
        <label class="clickable shipping-box shipmain-box <?php echo ($index == $default_index) ? 'highlighted-default' : ''; ?>">
            <input type="radio" name="default_address" value="<?php echo esc_attr($index); ?>" class="set-default-address" <?php checked($index, $default_index); ?>>
            <div class="shipping-details-grid">
                <?php foreach ($custom_order as $key) : ?>
                    <?php if (isset($address[$key])) : ?>
                        <div class="shipping-row">
                            <div class="shipping-label">
                                <?php echo isset($custom_labels[$key]) ? esc_html($custom_labels[$key]) : esc_html(ucwords(str_replace('_', ' ', $key))); ?>:
                            </div>
                            <div class="shipping-data"><?php echo $address[$key]; ?></div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </label>
    <?php endforeach; ?>
<?php endif; ?>




    </div>

    <script>
        jQuery(document).ready(function($) {
            $('.set-default-address').on('change', function() {
                var defaultAddress = $(this).val();
                $.ajax({
                    type: 'POST',
                    url: '<?php echo admin_url("admin-ajax.php"); ?>',
                    data: {
                        action: 'set_default_shipping_address',
                        address_index: defaultAddress,
                        security: '<?php echo wp_create_nonce("set_default_address_nonce"); ?>'
                    },
                    success: function(response) {
                        location.reload();
                    }
                });
            });
        });
    </script>
    <?php
    return ob_get_clean();
}

add_shortcode('user_shipping_addresses_select', 'get_user_shipping_addresses_with_selection');

function set_default_shipping_address() {
    if (!is_user_logged_in() || !isset($_POST['address_index']) || !wp_verify_nonce($_POST['security'], 'set_default_address_nonce')) {
        wp_send_json_error('Invalid request.');
    }

    $user_id = get_current_user_id();
    $new_default = sanitize_text_field($_POST['address_index']);

    // Save the new default address
    update_user_meta($user_id, 'default_shipping_address', $new_default);

    wp_send_json_success('Default address updated.');
}
add_action('wp_ajax_set_default_shipping_address', 'set_default_shipping_address');
add_action('wp_ajax_nopriv_set_default_shipping_address', '__return_false'); // Prevent access for non-logged-in users

// Add GST Number field inside Default Shipping Address in Admin Panel
add_filter('woocommerce_customer_meta_fields', 'add_gst_to_woocommerce_shipping_address');

function add_gst_to_woocommerce_shipping_address($fields) {
    $fields['shipping']['fields']['shipping_gst_number'] = array(
        'label'       => __('GST Number', 'woocommerce'),
        'description' => __('Enter your GST Number for shipping.', 'woocommerce'),
        'type'        => 'text',
        'description_tip' => true
    );
    return $fields;
}

add_action('personal_options_update', 'save_woocommerce_shipping_gst');
add_action('edit_user_profile_update', 'save_woocommerce_shipping_gst');

function save_woocommerce_shipping_gst($user_id) {
    if (isset($_POST['shipping_gst_number'])) {
        update_user_meta($user_id, 'shipping_gst_number', sanitize_text_field($_POST['shipping_gst_number']));
    }
}

// Woocommerce MY order
// Add this function to your functions.php or plugin file
/**
 * Export orders to CSV with proper error handling
 */
function export_orders_to_excel() {
    try {
        // Debugging log
        $debug_log = array();
        $debug_log[] = "Starting export function";
        
        // Start output buffering to catch any potential errors or warnings
        ob_start();
        
        // Check if user is logged in
        if (!is_user_logged_in()) {
            wp_die('You must be logged in to export orders');
        }
        
        // Get filter parameters
        $order_id = isset($_GET['order_id']) ? sanitize_text_field($_GET['order_id']) : '';
        $start_date = isset($_GET['start_date']) ? sanitize_text_field($_GET['start_date']) : '';
        $end_date = isset($_GET['end_date']) ? sanitize_text_field($_GET['end_date']) : '';
        
        // Set up query args
        $args = array(
            'customer' => get_current_user_id(),
            'orderby' => 'date',
            'order' => 'DESC',
            'limit' => -1, // No limit for export
        );
        
        // Filter by Order ID
        if (!empty($order_id)) {
            $args['post__in'] = array(absint($order_id));
        }
        
        // Filter by Date Range
        if ($start_date && $end_date) {
            $args['date_created'] = $start_date . '...' . $end_date;
        }
        
        // Get orders
        $customer_orders = wc_get_orders($args);
        $debug_log[] = "Found " . count($customer_orders) . " orders";
        
        // If no orders, return error
        if (empty($customer_orders)) {
            wp_die('No orders found to export');
        }
        
        // Set up the CSV file
        $filename = 'orders-export-' . date('Y-m-d') . '.csv';
        
        // Collect data first before sending headers
        $csv_data = array();
        
        // CSV header row - Include all requested fields
        $headers = array(
            'SL Number',
            'PO Number',
            'PO Date',
            'PI NO',
            'PI Date',
            'Commercial Invoice No',
            'Inv Date',
            'Channel Partner Name',
            'Channel Partner Code',
            'Delivery State',
            'Pin Code',
            'GST',
            'Model No',
            'SKU',
            'HSN',
            'Description',
            'PO Qty',
            'Invoice Qty',
            'Unit Price',
            'Basic Amount',
            'GST %',
            'GST Value',
            'Shipping Charge',
            'GST On Shipping Charge',
            'Total',
            'Pending Qty',
            'Pending Value',
            'Dispatch From',
            'Bison GST',
            'LR Copy',
            'Shipment Status',
            'POD Upload'
        );
        
        $csv_data[] = $headers;
        
        // Counter for serial number
        $sl_number = 1;
        
        // Add data rows
        foreach ($customer_orders as $order) {
            // Basic order data
            $order_id = $order->get_id();
            $order_date = $order->get_date_created() ? $order->get_date_created()->date('d-m-Y') : 'N/A';
            
            // Get order meta information
            $po_number = get_post_meta($order_id, '_po_number', true) ?: $order_id;
            $po_date = $order_date; // Using order date as PO date unless you have specific PO date meta
            
            // PI (Proforma Invoice) information
            $pi_number = get_post_meta($order_id, '_pi_number', true) ?: '';
			
			$pi_date_raw = get_post_meta($order_id, '_pi_generation_date', true) ?: '';

			$pi_date = '';
			if (!empty($pi_date_raw)) {
				$pi_date = date('d-m-Y', strtotime($pi_date_raw));
			}

            
            // Commercial Invoice information
            $invoice_number = get_post_meta($order_id, '_sales_invoice_number', true) ?: '';
            
            // Get invoice date based on completion date
            $invoice_date = '';
            if ($order->get_status() === 'completed') {
                $stored_invoice_date = get_post_meta($order_id, '_sales_invoice_date', true);
                if (!empty($stored_invoice_date)) {
                    $invoice_date = $stored_invoice_date;
                } else {
                    $completed_date = $order->get_date_completed();
                    if ($completed_date) {
                        $invoice_date = $completed_date->date('d-m-Y');
                    }
                }
            }
            
            // Channel Partner information
            $channel_partner_name = get_post_meta($order_id, '_channel_partner_name', true) ?: $order->get_billing_company();
//             $channel_partner_code = get_post_meta($order_id, '_channel_partner_code', true) ?: '';
			$user_id = $order->get_user_id();             
            $channel_partner_code = get_user_meta($user_id, 'distributor_code', true) ?: '';

            // Delivery information
            $delivery_state = $order->get_shipping_state() ?: $order->get_billing_state();
            $pin_code = $order->get_shipping_postcode() ?: $order->get_billing_postcode();
            $gst = get_post_meta($order_id, '_billing_gst_number', true) ?: $order->get_meta('_billing_gst_number');
            
            // Shipping and dispatch information
            $shipping_charge = $order->get_shipping_total();
            $shipping_tax = $order->get_shipping_tax();
            $dispatch_from = get_post_meta($order_id, '_dispatch_from', true) ?: '';
            $bison_gst = get_post_meta($order_id, '_bison_gst', true) ?: '';
            
            // LR Copy and Shipment Status
			$lr_copy = get_field('lr_copy', $order_id);

			if ($lr_copy && isset($lr_copy['url'])) {
				$lr_copy_url = $lr_copy['url'];
			} else {
				$lr_copy_url = 'Not Available';
			}			

            $shipment_status = get_post_meta($order_id, '_shipment_status', true) ?: wc_get_order_status_name($order->get_status());
            
            // POD information
            
			$pod_upload = get_field('pod_copy', $order_id);

			if ($lr_copy && isset($lr_copy['url'])) {
				$lr_copy_url = $lr_copy['url'];
			} else {
				$lr_copy_url = 'Not Available';
			}			

            
            // Get locations if needed for dispatch_from if not already set
            if (empty($dispatch_from)) {
                $locations = array();
                foreach ($order->get_items() as $item_id => $item) {
                    $item_location = $item->get_meta('_fulfillment_location', true);
                    if (!empty($item_location) && !in_array($item_location, $locations)) {
                        $locations[] = $item_location;
                        $debug_log[] = "Found fulfillment location: " . $item_location . " for item ID: " . $item_id;
                    }
                }
                $dispatch_from = !empty($locations) ? implode(', ', $locations) : '';
                $debug_log[] = "Final dispatch_from value: " . $dispatch_from;
            }
            
            // Process each order item
            foreach ($order->get_items() as $item) {
                $product = $item->get_product();
                
                // Get item-specific dispatch location
                $item_location = $item->get_meta('_fulfillment_location', true);
                $item_dispatch = !empty($item_location) ? $item_location : $dispatch_from;
                $debug_log[] = "Item-level dispatch location: " . $item_dispatch;
                
                // Set Bison GST based on dispatch location
                $location_gst_mapping = array(
                    'mumbai' => '27AALCB7282M1Z4',
                    'bangalore' => '29AALCB7282M1ZV',
                    'chennai' => '33AALCB7282M1Z2',
                    // Add more locations and their corresponding GST numbers as needed
                );
                
                // Convert location to lowercase for case-insensitive comparison
                $location_key = strtolower($item_dispatch);
                
                // Get GST number based on location, or use default bison_gst if not found
                $item_bison_gst = isset($location_gst_mapping[$location_key]) 
                    ? $location_gst_mapping[$location_key] 
                    : $bison_gst;
                
                $debug_log[] = "Dispatch location: {$item_dispatch}, Using GST: {$item_bison_gst}";
                
                // Product details - DIRECT ACCESS APPROACH
                $model_no = '';
                $hsn = '';
                $product_id = 0;
                
                if ($product) {
                    $product_id = $product->get_id();
                    $debug_log[] = "Processing product ID: " . $product_id;
                    
                    // Get product type for debugging
                    $product_type = $product->get_type();
                    $debug_log[] = "Product type: " . $product_type;
                    
                    // If it's a variation, try parent product
                    if ($product_type === 'variation') {
                        $parent_id = $product->get_parent_id();
                        $debug_log[] = "This is a variation, parent ID: " . $parent_id;
                        
                        if (!empty($parent_id)) {
                            // Try HSN from parent
                            $hsn = get_post_meta($parent_id, 'hsn', true);
                            
                            // Try model number from parent
                            $model_no = get_post_meta($parent_id, 'model_no', true);
                            
                            $debug_log[] = "From parent - HSN: " . $hsn . ", Model No: " . $model_no;
                        }
                    }
                    
                    // If still empty, try the variation itself
                    if (empty($model_no) || empty($hsn)) {
                        // DIRECT FROM DATABASE APPROACH
                        global $wpdb;
                        
                        // Try to get hsn directly from database
                        $hsn_db = $wpdb->get_var($wpdb->prepare(
                            "SELECT meta_value FROM $wpdb->postmeta WHERE post_id = %d AND meta_key = %s",
                            $product_id,
                            'hsn'
                        ));
                        
                        if (!empty($hsn_db)) {
                            $hsn = $hsn_db;
                            $debug_log[] = "Got HSN from database: " . $hsn;
                        }
                        
                        // Try to get model_no directly from database
                        $model_db = $wpdb->get_var($wpdb->prepare(
                            "SELECT meta_value FROM $wpdb->postmeta WHERE post_id = %d AND meta_key = %s",
                            $product_id,
                            'model_no'
                        ));
                        
                        if (!empty($model_db)) {
                            $model_no = $model_db;
                            $debug_log[] = "Got Model No from database: " . $model_no;
                        }
                        
                        // If either is still empty, try with ACF field key pattern
                        if (empty($hsn) || empty($model_no)) {
                            // Try to find ANY meta key that might contain HSN data
                            $hsn_results = $wpdb->get_results($wpdb->prepare(
                                "SELECT meta_key, meta_value FROM $wpdb->postmeta 
                                WHERE post_id = %d AND (meta_key LIKE %s OR meta_value LIKE %s)",
                                $product_id,
                                '%hsn%',
                                '%hsn%'
                            ));
                            
                            if (!empty($hsn_results)) {
                                $debug_log[] = "Found HSN-like meta keys: " . print_r($hsn_results, true);
                                // Use the first one with a non-empty value
                                foreach ($hsn_results as $result) {
                                    if (!empty($result->meta_value) && $result->meta_value !== 'field_68026b14efffb') {
                                        $hsn = $result->meta_value;
                                        $debug_log[] = "Using HSN from meta_key {$result->meta_key}: {$hsn}";
                                        break;
                                    }
                                }
                            }
                            
                            // Try to find ANY meta key that might contain model data
                            $model_results = $wpdb->get_results($wpdb->prepare(
                                "SELECT meta_key, meta_value FROM $wpdb->postmeta 
                                WHERE post_id = %d AND (meta_key LIKE %s OR meta_value LIKE %s)",
                                $product_id,
                                '%model%',
                                '%model%'
                            ));
                            
                            if (!empty($model_results)) {
                                $debug_log[] = "Found model-like meta keys: " . print_r($model_results, true);
                                // Use the first one with a non-empty value
                                foreach ($model_results as $result) {
                                    if (!empty($result->meta_value) && $result->meta_value !== 'field_680622469011') {
                                        $model_no = $result->meta_value;
                                        $debug_log[] = "Using model from meta_key {$result->meta_key}: {$model_no}";
                                        break;
                                    }
                                }
                            }
                        }
                    }
                    
                
                    
                    $debug_log[] = "Final values - HSN: " . $hsn . ", Model No: " . $model_no;
                } else {
                    $debug_log[] = "No product object available for this item";
                }
                
                $sku = $product ? $product->get_sku() : '';
                $description = $item->get_name();
                
                // Quantity information
                $po_qty = $item->get_quantity();
                $invoice_qty = get_post_meta($order_id, '_invoice_qty_' . $item->get_id(), true) ?: $po_qty;
                $pending_qty = max(0, $po_qty - $invoice_qty);
                
                // Price information - with error checking
                $unit_price = 0;
                if ($po_qty > 0) {
                    $unit_price = $item->get_subtotal() / $po_qty;
                }
                
                $basic_amount = $item->get_subtotal();
                
                // Avoid division by zero
                $gst_percent = 0;
                if ($basic_amount > 0 && $item->get_total_tax() > 0) {
                    $gst_percent = ($item->get_total_tax() / $basic_amount) * 100;
                }
                
                $gst_value = $item->get_total_tax();
                $total_item = $item->get_total() + $item->get_total_tax();
                $pending_value = $pending_qty * $unit_price;
                
                // Format row data for CSV - ensure all values are strings to avoid formatting issues
                $row_data = array(
                    (string)$sl_number,
                    (string)$po_number,
                    (string)$po_date,
                    (string)$pi_number,
                    (string)$pi_date,
                    (string)$invoice_number,
                    (string)$invoice_date,
                    (string)$channel_partner_name,
                    (string)$channel_partner_code,
                    (string)$delivery_state,
                    (string)$pin_code,
                    (string)$gst,
                    (string)$model_no,
                    (string)$sku,
                    (string)$hsn,
                    (string)$description,
                    (string)$po_qty,
                    (string)$invoice_qty,
                    (string)number_format($unit_price, 2),
                    (string)number_format($basic_amount, 2),
                    (string)number_format($gst_percent, 2) . '%',
                    (string)number_format($gst_value, 2),
                    (string)number_format($shipping_charge, 2),
                    (string)number_format($shipping_tax, 2),
                    (string)number_format($total_item, 2),
                    (string)$pending_qty,
                    (string)number_format($pending_value, 2),
                    (string)$item_dispatch, // Use item-specific dispatch location
                    (string)$item_bison_gst, // Use location-specific GST number
                    (string)$lr_copy,
                    (string)$shipment_status,
                    (string)$pod_upload
                );
                
                $csv_data[] = $row_data;
                
                // Increment serial number
                $sl_number++;
            }
        }
        
        // Clean the output buffer
        ob_end_clean();
        
        // DEBUG MODE CHECK
        if (isset($_GET['debug']) && $_GET['debug'] === 'true') {
            header('Content-Type: text/html; charset=utf-8');
            echo '<h1>Export Debug Info</h1>';
            echo '<pre>';
            print_r($debug_log);
            echo '</pre>';
            exit;
        }
        
        // Set headers to force download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        
        // Create output stream
        $output = fopen('php://output', 'w');
        
        // Add UTF-8 BOM for Excel to properly handle UTF-8
        fputs($output, "\xEF\xBB\xBF");
        
        // Write all rows
        foreach ($csv_data as $row) {
            fputcsv($output, $row);
        }
        
        // Close the output stream
        fclose($output);
        
    } catch (Exception $e) {
        // If an error occurs, log it and display a friendly message
        error_log('Export error: ' . $e->getMessage());
        error_log('Export error stack trace: ' . $e->getTraceAsString());
        wp_die('An error occurred during export: ' . $e->getMessage());
    }
    
    exit;
}
add_action('wp_ajax_export_orders_to_excel', 'export_orders_to_excel');
/**
 * Update the export button to open in a new tab and handle errors better
 */
function update_export_button_js() {
    ?>
    <script>
        jQuery(document).ready(function($) {
            // Export to Excel - with better error handling
            $('#export-excel').on('click', function(e) {
                e.preventDefault();
                
                // Show loading state
                var $button = $(this);
                var originalText = $button.text();
                $button.text('Exporting...').prop('disabled', true);
                
                var order_id = $('#order_id').val();
                var start_date = $('#start_date').val();
                var end_date = $('#end_date').val();
                
                var exportUrl = '<?php echo admin_url('admin-ajax.php'); ?>' + 
                    '?action=export_orders_to_excel' + 
                    '&order_id=' + encodeURIComponent(order_id) + 
                    '&start_date=' + encodeURIComponent(start_date) + 
                    '&end_date=' + encodeURIComponent(end_date);
                
                // Create a form to submit instead of opening a new window
                var $form = $('<form>', {
                    action: exportUrl,
                    method: 'post',
                    target: '_blank'
                });
                
                $('body').append($form);
                $form.submit();
                $form.remove();
                
                // Reset button after a short delay
                setTimeout(function() {
                    $button.text(originalText).prop('disabled', false);
                }, 2000);
            });
        });
    </script>
    <?php
}
add_action('wp_footer', 'update_export_button_js');
// Update your shortcode to include the export button
function custom_my_orders_shortcode() {
    ob_start();
    ?>
    <div class="order-filter">
  <div class="filter-inputs">
    <input type="text" id="order_id" placeholder="Enter Order ID">
    <input type="date" id="start_date">
    <input type="date" id="end_date">
  </div>
  <div class="filter-buttons">
    <button id="reset-filter">Reset</button>
    <button id="export-excel" class="export-button">Export to Excel</button>
  </div>
</div>

<!--     <div class="order-filter">
        <input type="text" id="order_id" placeholder="Enter Order ID">
        <input type="date" id="start_date">
        <input type="date" id="end_date">
        <button id="reset-filter">Reset</button>
        <button id="export-excel" class="export-button" style="display: none;">Export to Excel</button>
    </div> -->

    <div id="order-results">
        <p class="place-msg">Enter the Order Number or Date to Show the Orders</p>
    </div>

    <div id="pagination-controls" style="display: none;">
        <button id="prev-page">Previous</button>
        <span id="page-info"></span>
        <button id="next-page">Next</button>
    </div>

    <script>
        jQuery(document).ready(function($) {
            let currentPage = 1;

            function fetchOrders(page = 1) {
                var order_id = $('#order_id').val();
                var start_date = $('#start_date').val();
                var end_date = $('#end_date').val();

                // Only fetch if a filter is applied
                if (order_id || (start_date && end_date)) {
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo admin_url('admin-ajax.php'); ?>',
                        data: {
                            action: 'filter_orders',
                            order_id: order_id,
                            start_date: start_date,
                            end_date: end_date,
                            page: page
                        },
                        success: function(response) {
                            $('#order-results').html(response.data.html);
                            $('#page-info').text('Page ' + response.data.current_page + ' of ' + response.data.total_pages);

                            // Show/hide pagination controls
                            if (response.data.total_pages > 1) {
                                $('#pagination-controls').show();
                            } else {
                                $('#pagination-controls').hide();
                            }

                            // Enable/disable pagination buttons
                            $('#prev-page').toggle(response.data.current_page > 1);
                            $('#next-page').toggle(response.data.current_page < response.data.total_pages);
                            
                            // Show export button if we have results
                            if (response.data.total_pages > 0) {
                                $('#export-excel').show();
                            } else {
                                $('#export-excel').hide();
                            }
                        }
                    });
                } else {
                    $('#order-results').html('<p class="place-msg">Enter the Order Number or Date to Show the Orders</p>');
                    $('#pagination-controls').hide();
                    $('#export-excel').hide();
                }
            }

            // Fetch orders when input changes
            $('#order_id, #start_date, #end_date').on('input change', function() {
                currentPage = 1;
                fetchOrders(currentPage);
            });

            // Pagination buttons
            $('#prev-page').on('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    fetchOrders(currentPage);
                }
            });

            $('#next-page').on('click', function() {
                currentPage++;
                fetchOrders(currentPage);
            });

            // Reset filters
            $('#reset-filter').on('click', function() {
                $('#order_id').val('');
                $('#start_date').val('');
                $('#end_date').val('');
                $('#order-results').html('<p class="place-msg">Enter the Order Number or Date to Show the Orders</p>');
                $('#page-info').text('');
                $('#pagination-controls').hide();
                $('#export-excel').hide();
            });
            
            // Export to Excel
            $('#export-excel').on('click', function(e) {
                e.preventDefault();
                
                // Show loading state
                var $button = $(this);
                var originalText = $button.text();
                $button.text('Exporting...').prop('disabled', true);
                
                var order_id = $('#order_id').val();
                var start_date = $('#start_date').val();
                var end_date = $('#end_date').val();
                
                var exportUrl = '<?php echo admin_url('admin-ajax.php'); ?>' + 
                    '?action=export_orders_to_excel' + 
                    '&order_id=' + encodeURIComponent(order_id) + 
                    '&start_date=' + encodeURIComponent(start_date) + 
                    '&end_date=' + encodeURIComponent(end_date);
                
                // Open in new window to prevent page navigation issues
                var exportWindow = window.open(exportUrl, '_blank');
                
                // Reset button after a short delay
                setTimeout(function() {
                    $button.text(originalText).prop('disabled', false);
                    
                    // If window was blocked, alert the user
                    if (!exportWindow || exportWindow.closed || typeof exportWindow.closed == 'undefined') {
                        alert('Pop-up blocked! Please allow pop-ups for this site to download the export.');
                    }
                }, 2000);
            });
        });
    </script>
    
    <style>
        .export-button {
            background-color: #b72c34;
            color: white;
            border: none;
            padding: 10px 16px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            margin: 0px;
            cursor: pointer;
            border-radius: 0;
        }
        
        .export-button:hover {
            background-color: #45a049;
        }
        
        .export-button:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }
    </style>

    <?php
    return ob_get_clean();
}

add_shortcode('custom_my_orders', 'custom_my_orders_shortcode');

function filter_orders() {
    $order_id = isset($_POST['order_id']) ? sanitize_text_field($_POST['order_id']) : '';
    $start_date = isset($_POST['start_date']) ? sanitize_text_field($_POST['start_date']) : '';
    $end_date = isset($_POST['end_date']) ? sanitize_text_field($_POST['end_date']) : '';
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $orders_per_page = 2;

    $args = array(
        'customer' => get_current_user_id(),
        'orderby' => 'date',
        'order' => 'DESC',
        'paginate' => true,
        'limit' => $orders_per_page,
        'paged' => $page,
    );

    // Filter by Order ID
    if (!empty($order_id)) {
        $args['post__in'] = array(absint($order_id));
    }

    // Filter by Date Range
    if ($start_date && $end_date) {
        $args['date_created'] = $start_date . '...' . $end_date;
    }

    $customer_orders = wc_get_orders($args);

    $html = '';
    if (!empty($customer_orders->orders)) {
        $html .= '<table class="shop_table shop_table_responsive my_account_orders">';
        $html .= '<thead>
                    <tr>
                        <th>Order</th>
                        <th>Shipping Address</th>
                        <th class="total-th">Total</th>
                        <th></th>
                    </tr>
                  </thead><tbody>';

        foreach ($customer_orders->orders as $order) {
            $shipping_address = $order->get_formatted_shipping_address();
            
            // Get available locations for proforma invoice
            $locations = array();
            foreach ($order->get_items() as $item_id => $item) {
                $item_location = $item->get_meta('_fulfillment_location', true);
                if (!empty($item_location) && !in_array($item_location, $locations)) {
                    $locations[] = $item_location;
                }
            }
            
            // Start building the PI download links
        $pi_links = '';
$can_download_pi = get_post_meta($order->get_id(), 'enable_pi_download', true) === 'yes';

// First check if admin has enabled the feature for this order
if ($can_download_pi) {
    if (!empty($locations)) {
        if (count($locations) == 1) {
            // Only one location, create a single link
            $location = strtolower($locations[0]);
            $download_url = wp_nonce_url(
                add_query_arg(array(
                    'download_proforma_invoice' => '1',
                    'order_id' => $order->get_id(),
                    'location' => $location,
                    'format' => 'pdf'
                ), home_url()),
                'download_proforma_invoice_' . $order->get_id()
            );
            $pi_links = '<a href="' . esc_url($download_url) . '" target="_blank">Download PI</a><br>';
        } else {
            // Multiple locations, create a dropdown
            $pi_links = '<div class="pi-dropdown">';
            $pi_links .= '<a href="#" class="pi-dropdown-toggle">Download PI</a>';
            $pi_links .= '<div class="pi-dropdown-menu" style="display:none;">';
            
            foreach ($locations as $location) {
                $location_lower = strtolower($location);
                $download_url = wp_nonce_url(
                    add_query_arg(array(
                        'download_proforma_invoice' => '1',
                        'order_id' => $order->get_id(),
                        'location' => $location_lower,
                        'format' => 'pdf'
                    ), home_url()),
                    'download_proforma_invoice_' . $order->get_id()
                );
                $pi_links .= '<a href="' . esc_url($download_url) . '" target="_blank">' . ucfirst($location) . '</a>';
            }
            
            $pi_links .= '</div></div><br>';
        }
    } else {
        $pi_links = '<a href="#" class="disabled-link" title="No locations available">Download PI</a><br>';
    }
} else {
    // PI download not enabled for this order
    $pi_links = '<a href="#" class="disabled-link" title="Download not available for this order">Download PI</a><br>';
}
			
         $html .= '<tr class="ordertr">';
$html .= '<td> <a href="' . site_url('/order-detail?order_id=' . $order->get_id()) . '"><span class="color-text"> Order No.' . $order->get_id() . '</span><br>' 
    . wc_format_datetime($order->get_date_created()) . '<br><br>' 
    . wc_get_order_status_name($order->get_status()) . '<br>' 
    . count($order->get_items()) . ' items</a></td>';
$html .= '<td>' . (!empty($shipping_address) ? $shipping_address : 'No shipping address') . '</td>';
$html .= '<td>'. wc_price($order->get_total()) .' </td>';
// Generate the Purchase Order links
$po_links = '';
// Get locations for this order
$locations = array();
foreach ($order->get_items() as $item) {
    $item_location = $item->get_meta('_fulfillment_location', true);
    if (!empty($item_location) && !in_array($item_location, $locations)) {
        $locations[] = $item_location;
    }
}

if (!empty($locations)) {
    if (count($locations) == 1) {
        // Only one location, create a single link
        $location = strtolower($locations[0]);
        
        // Check if Purchase Order exists, if not, try to generate it
        if (!purchase_order_exists($order->get_id(), $location)) {
            generate_purchase_order($order->get_id(), $location);
        }
        
        if (purchase_order_exists($order->get_id(), $location)) {
            $download_url = wp_nonce_url(
                add_query_arg(array(
                    'download_purchase_order' => '1',
                    'order_id' => $order->get_id(),
                    'location' => $location,
                    'format' => 'pdf'
                ), home_url()),
                'download_purchase_order_' . $order->get_id()
            );
            $po_links = '<a href="' . esc_url($download_url) . '" target="_blank">Download PO</a><br>';
        } else {
            $po_links = '<a href="#" class="disabled-link" title="Purchase Order not available">Download PO</a><br>';
        }
    } else {
        // Multiple locations, create a dropdown
        $po_links = '<div class="po-dropdown">';
        $po_links .= '<a href="#" class="po-dropdown-toggle">Download PO</a>';
        $po_links .= '<div class="po-dropdown-menu" style="display:none;">';
        
        foreach ($locations as $location) {
            $location_lower = strtolower($location);
            
            // Check if Purchase Order exists, if not, try to generate it
            if (!purchase_order_exists($order->get_id(), $location_lower)) {
                generate_purchase_order($order->get_id(), $location_lower);
            }
            
            if (purchase_order_exists($order->get_id(), $location_lower)) {
                $download_url = wp_nonce_url(
                    add_query_arg(array(
                        'download_purchase_order' => '1',
                        'order_id' => $order->get_id(),
                        'location' => $location_lower,
                        'format' => 'pdf'
                    ), home_url()),
                    'download_purchase_order_' . $order->get_id()
                );
                $po_links .= '<a href="' . esc_url($download_url) . '" target="_blank">' . ucfirst($location) . '</a>';
            } else {
                $po_links .= '<a href="#" class="disabled-link" title="Purchase Order not available">' . ucfirst($location) . '</a>';
            }
        }
        
        $po_links .= '</div></div><br>';
    }
} else {
    $po_links = '<a href="#" class="disabled-link" title="No locations available">Download PO</a><br>';
}

// Generate the invoice download links based on order status
$invoice_links = '';
if ($order->get_status() == 'completed') {
    // Get locations for this order
    $locations = array();
    foreach ($order->get_items() as $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (!empty($item_location) && !in_array($item_location, $locations)) {
            $locations[] = $item_location;
        }
    }
    
    if (!empty($locations)) {
        if (count($locations) == 1) {
            // Only one location, create a single link
            $location = strtolower($locations[0]);
            $download_url = wp_nonce_url(
                add_query_arg(array(
                    'action' => 'download_sales_invoice',
                    'order_id' => $order->get_id(),
                    'location' => $location,
                    'format' => 'pdf'
                ), admin_url('admin-ajax.php')),
                'download_sales_invoice_' . $order->get_id()
            );
            $invoice_links = '<a href="' . esc_url($download_url) . '" target="_blank">Download Invoice</a><br>';
        } else {
            // Multiple locations, create a dropdown
            $invoice_links = '<div class="invoice-dropdown">';
            $invoice_links .= '<a href="#" class="invoice-dropdown-toggle">Download Invoice</a>';
            $invoice_links .= '<div class="invoice-dropdown-menu" style="display:none;">';
            
            foreach ($locations as $location) {
                $location_lower = strtolower($location);
                $download_url = wp_nonce_url(
                    add_query_arg(array(
                        'action' => 'download_sales_invoice',
                        'order_id' => $order->get_id(),
                        'location' => $location_lower,
                        'format' => 'pdf'
                    ), admin_url('admin-ajax.php')),
                    'download_sales_invoice_' . $order->get_id()
                );
                $invoice_links .= '<a href="' . esc_url($download_url) . '" target="_blank">' . ucfirst($location) . '</a>';
            }
            
            $invoice_links .= '</div></div><br>';
        }
    } else {
        $invoice_links = '<a href="#" class="disabled-link" title="No locations available">Download Invoice</a><br>';
    }
} else {
    $invoice_links = '<a href="#" class="disabled-link" title="Available for completed orders only">Download Invoice</a><br>';
}

// Get POD file information using WordPress core functions
$pod_file_id = get_post_meta($order->get_id(), 'pod_copy', true);
$pod_link = '';

if (!empty($pod_file_id)) {
    $pod_url = wp_get_attachment_url($pod_file_id);
    if ($pod_url) {
        $pod_link = '<a href="' . esc_url($pod_url) . '" target="_blank">Download POD</a>';
    } else {
        $pod_link = '<a href="#" class="disabled-link" title="POD file not found">Download POD</a>';
    }
} else {
    $pod_link = '<a href="#" class="disabled-link" title="No POD available">Download POD</a>';
}

// Generate the tracking links based on order locations
$tracking_links = '';
// Get locations for this order
$locations = array();
foreach ($order->get_items() as $item) {
    $item_location = $item->get_meta('_fulfillment_location', true);
    if (!empty($item_location) && !in_array($item_location, $locations)) {
        $locations[] = $item_location;
    }
}

if (!empty($locations)) {
    if (count($locations) == 1) {
        // Only one location, create a single link
        $location = strtolower($locations[0]);
        $field_name = 'shipping_tracking_' . $location;
        $tracking_url = get_field($field_name, $order->get_id()); // Get ACF tracking link for this location
        
        if (!empty($tracking_url)) {
            $tracking_links = '<a href="' . esc_url($tracking_url) . '" target="_blank">Track Order</a><br>';
        } else {
            $tracking_links = '<a href="#" class="disabled-link" title="No tracking available for this location">Track Order</a><br>';
        }
    } else {
        // Multiple locations, create a dropdown
        $tracking_links = '<div class="tracking-dropdown">';
        $tracking_links .= '<a href="#" class="tracking-dropdown-toggle">Track Order</a>';
        $tracking_links .= '<div class="tracking-dropdown-menu" style="display:none;">';
        
        foreach ($locations as $location) {
            $location_lower = strtolower($location);
            $field_name = 'shipping_tracking_' . $location_lower;
            $tracking_url = get_field($field_name, $order->get_id()); // Get ACF tracking link for this location
            
            if (!empty($tracking_url)) {
                $tracking_links .= '<a href="' . esc_url($tracking_url) . '" target="_blank">' . ucfirst($location) . '</a>';
            } else {
                $tracking_links .= '<a href="#" class="disabled-link" title="No tracking available">' . ucfirst($location) . '</a>';
            }
        }
        
        $tracking_links .= '</div></div><br>';
    }
} else {
    $tracking_links = '<a href="#" class="disabled-link" title="No locations available">Track Order</a><br>';
}
			
$html .= '<td class="action-text">
    <a href="' . site_url('/order-detail?order_id=' . $order->get_id()) . '">View Details</a><br>
    ' . $tracking_links .'
    ' . $po_links . '
    ' . $pi_links . '
    ' . $invoice_links . '
    ' . $pod_link . '
</td>';
$html .= '</tr>';
        }

        $html .= '</tbody></table>';
        
        // Add CSS and JS for the dropdown
        $html .= '
        <style>
    /* Combined styles for all dropdowns */
    .pi-dropdown, .invoice-dropdown, .tracking-dropdown {
        position: relative;
        display: inline-block;
    }
    .pi-dropdown-toggle, .invoice-dropdown-toggle, .tracking-dropdown-toggle {
        cursor: pointer;
    }
    .pi-dropdown-menu, .invoice-dropdown-menu, .tracking-dropdown-menu {
        position: absolute;
        background-color: #f9f9f9;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        z-index: 1;
        text-align: left;
        left: 0;
    }
    .pi-dropdown-menu a, .invoice-dropdown-menu a, .tracking-dropdown-menu a {
        color: black;
        padding: 6px 10px;
        text-decoration: none;
        display: block;
    }
    .pi-dropdown-menu a:hover, .invoice-dropdown-menu a:hover, .tracking-dropdown-menu a:hover {
        background-color: #f1f1f1;
    }
    .disabled-link {
        color: #999;
        cursor: not-allowed;
        text-decoration: none;
    }
	.po-dropdown {
    position: relative;
    display: inline-block;
}
.po-dropdown-toggle {
    cursor: pointer;
}
.po-dropdown-menu {
    position: absolute;
    background-color: #f9f9f9;
    min-width: 160px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
    z-index: 1;
    text-align: left;
    left: 0;
}
.po-dropdown-menu a {
    color: black;
    padding: 6px 10px;
    text-decoration: none;
    display: block;
}
.po-dropdown-menu a:hover {
    background-color: #f1f1f1;
}
</style>
<script>
    jQuery(document).ready(function($) {
        // Click event for all dropdown toggles
        $(".pi-dropdown-toggle, .invoice-dropdown-toggle, .tracking-dropdown-toggle, .po-dropdown-toggle").click(function(e) {
            e.preventDefault();
            $(this).siblings(".pi-dropdown-menu, .invoice-dropdown-menu, .tracking-dropdown-menu, .po-dropdown-menu").toggle();
        });
        
        // Close all dropdowns if clicked outside
        $(document).click(function(e) {
            if (!$(e.target).closest(".pi-dropdown, .invoice-dropdown, .tracking-dropdown, .po-dropdown").length) {
                $(".pi-dropdown-menu, .invoice-dropdown-menu, .tracking-dropdown-menu, .po-dropdown-menu").hide();
            }
        });
    });
</script>';
    } else {
        $html .= '<p class="place-msg">No orders found.</p>';
    }

    wp_send_json_success([
        'html' => $html,
        'current_page' => $page,
        'total_pages' => $customer_orders->max_num_pages
    ]);

    wp_die();
}
add_action('wp_ajax_filter_orders', 'filter_orders');
add_action('wp_ajax_nopriv_filter_orders', 'filter_orders');

/*******Order detail page function **********/

function custom_order_details_shortcode() {
    if (!is_user_logged_in()) {
        return '<p>You need to log in to view your order details.</p>';
    }

    // Get the order ID from URL
    $order_id = isset($_GET['order_id']) ? absint($_GET['order_id']) : 0;

    // Load order details
    $order = wc_get_order($order_id);

    if (!$order) {
        return '<p>Invalid order.</p>';
    }

    // Get available locations for proforma invoice
    $locations = array();
    foreach ($order->get_items() as $item_id => $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (!empty($item_location) && !in_array($item_location, $locations)) {
            $locations[] = $item_location;
        }
    }
    
    ob_start(); // Start output buffering
    ?>
    <div class="order-details-container">
        <div class="order-no-bar">
            <div class="order-no-barleft">
				
                <h4>Order No. #<?php echo $order->get_id(); ?></h4>
                <h4>Order Status: <?php echo wc_get_order_status_name($order->get_status()); ?></h4>
            </div>
           <div class="order-no-barright">
               <?php 
// Get locations for this order
$locations = array();
foreach ($order->get_items() as $item) {
    $item_location = $item->get_meta('_fulfillment_location', true);
    if (!empty($item_location) && !in_array($item_location, $locations)) {
        $locations[] = $item_location;
    }
}

if (!empty($locations)): 
    if (count($locations) == 1): 
        // Only one location, check if tracking is available
        $location = strtolower($locations[0]);
        $field_name = 'shipping_tracking_' . $location;
        $tracking_url = get_field($field_name, $order->get_id());
        
        if (!empty($tracking_url)): 
            ?>
            <a href="<?php echo esc_url($tracking_url); ?>" target="_blank">Track Order</a>
        <?php else: ?>
            <a href="<?php echo esc_url($order->get_view_order_url()); ?>">View Status</a>
        <?php endif; ?>
    <?php else: ?>
        <!-- Multiple locations, create a dropdown -->
        <?php 
        // Check if any location has tracking
        $has_tracking = false;
        foreach ($locations as $location) {
            $field_name = 'shipping_tracking_' . strtolower($location);
            if (!empty(get_field($field_name, $order->get_id()))) {
                $has_tracking = true;
                break;
            }
        }
        
        if ($has_tracking): 
        ?>
            <div class="tracking-dropdown">
                <a href="#" class="tracking-dropdown-toggle">Track Order</a>
                <div class="tracking-dropdown-menu" style="display:none;">
                    <?php foreach ($locations as $location): 
                        $location_lower = strtolower($location);
                        $field_name = 'shipping_tracking_' . $location_lower;
                        $tracking_url = get_field($field_name, $order->get_id());
                        
                        if (!empty($tracking_url)): 
                        ?>
                            <a href="<?php echo esc_url($tracking_url); ?>" target="_blank"><?php echo ucfirst($location); ?></a>
                        <?php else: ?>
                            <a href="#" class="disabled-link" title="No tracking available"><?php echo ucfirst($location); ?></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <a class="disabled-link" href="<?php echo esc_url($order->get_view_order_url()); ?>">View Status</a>
        <?php endif; ?>
    <?php endif; ?>
<?php else: ?>
    <a href="<?php echo esc_url($order->get_view_order_url()); ?>">View Status</a>
<?php endif; ?> |
                <a href="<?php 
// First, check if ACF functions exist
if(function_exists('get_field')) {
    // Get the field - print the raw value to debug
    $pod_file = get_field('pod_copy', $order->get_id());
    
    // Check what we're getting
    if(!empty($pod_file)) {
        // We have something - is it an array with URL?
        if(is_array($pod_file) && isset($pod_file['url'])) {
            echo esc_url($pod_file['url']);
        } 
        // Is it just a URL string?
        else if(is_string($pod_file)) {
            echo esc_url($pod_file);
        }
        // Something else - use fallback
        else {
            echo '#';
        }
    } else {
        echo '#';
    }
} else {
    // ACF not available
    echo '#';
}
?>" 
<?php 
// Set appropriate attributes
if(empty($pod_file) || (!is_array($pod_file) && !is_string($pod_file)) || (is_array($pod_file) && empty($pod_file['url']))) {
    echo 'class="disabled-link" title="No POD copy available (File uploaded but not detected)"';
} else {
    echo 'target="_blank"';
}
?>>Download POD</a> |
			<a href="<?php 
// First, check if ACF functions exist
if(function_exists('get_field')) {
    // Get the field - print the raw value to debug
    $lr_file = get_field('lr_copy', $order->get_id());
    
    // Check what we're getting
    if(!empty($lr_file)) {
        // We have something - is it an array with URL?
        if(is_array($lr_file) && isset($lr_file['url'])) {
            echo esc_url($lr_file['url']);
        } 
        // Is it just a URL string?
        else if(is_string($lr_file)) {
            echo esc_url($lr_file);
        }
        // Something else - use fallback
        else {
            echo '#';
        }
    } else {
        echo '#';
    }
} else {
    // ACF not available
    echo '#';
}
?>" 
<?php 
// Set appropriate attributes
if(empty($lr_file) || (!is_array($lr_file) && !is_string($lr_file)) || (is_array($lr_file) && empty($lr_file['url']))) {
    echo 'class="disabled-link" title="No LR copy available (File uploaded but not detected)"';
} else {
    echo 'target="_blank"';
}
?>>Download LR Copy</a> |
                
         <?php
// Check if PI download is enabled for this order
$can_download_pi = get_post_meta($order->get_id(), 'enable_pi_download', true) === 'yes';

// Only show download options if enabled for this order
if ($can_download_pi): ?>
    <?php if (!empty($locations)): ?>
        <?php if (count($locations) == 1): ?>
            <?php 
            // Only one location, create a single link
            $location = strtolower($locations[0]);
            $download_url = wp_nonce_url(
                add_query_arg(array(
                    'download_proforma_invoice' => '1',
                    'order_id' => $order->get_id(),
                    'location' => $location,
                    'format' => 'pdf'
                ), home_url()),
                'download_proforma_invoice_' . $order->get_id()
            );
            ?>
            <a href="<?php echo esc_url($download_url); ?>" class="" target="_blank">Download PI</a>
        <?php else: ?>
            <!-- Multiple locations, create a dropdown -->
            <div class="pi-dropdown">
                <a href="#" class="pi-dropdown-toggle">Download PI</a>
                <div class="pi-dropdown-menu" style="display:none;">
                    <?php foreach ($locations as $location): 
                        $location_lower = strtolower($location);
                        $download_url = wp_nonce_url(
                            add_query_arg(array(
                                'download_proforma_invoice' => '1',
                                'order_id' => $order->get_id(),
                                'location' => $location_lower,
                                'format' => 'pdf'
                            ), home_url()),
                            'download_proforma_invoice_' . $order->get_id()
                        );
                    ?>
                        <a href="<?php echo esc_url($download_url); ?>" target="_blank"><?php echo ucfirst($location); ?></a> 
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        |
    <?php else: ?>
        <a href="#" class="disabled-link button" title="No locations available">Download PI</a> |
    <?php endif; ?>
<?php else: ?>
    <!-- PI download not enabled for this order -->
    <a href="#" class="disabled-link button" title="Download not available for this order">Download PI</a> |
<?php endif; ?>
<?php 
// Only show Sales Invoice link for completed orders
if ($order->get_status() == 'completed'): 
    if (!empty($locations)): 
        if (count($locations) == 1): 
            // Only one location, create a single link
            $location = strtolower($locations[0]);
            $download_url = wp_nonce_url(
                add_query_arg(array(
                    'action' => 'download_sales_invoice',
                    'order_id' => $order->get_id(),
                    'location' => $location,
                    'format' => 'pdf'
                ), admin_url('admin-ajax.php')),
                'download_sales_invoice_' . $order->get_id()
            );
            ?>
            <a href="<?php echo esc_url($download_url); ?>" target="_blank">Download Invoice</a>
        <?php else: ?>
            <!-- Multiple locations, create a dropdown -->
            <div class="invoice-dropdown">
                <a href="#" class="invoice-dropdown-toggle">Download Invoice</a>
                <div class="invoice-dropdown-menu" style="display:none;">
                    <?php foreach ($locations as $location): 
                        $location_lower = strtolower($location);
                        $download_url = wp_nonce_url(
                            add_query_arg(array(
                                'action' => 'download_sales_invoice',
                                'order_id' => $order->get_id(),
                                'location' => $location_lower,
                                'format' => 'pdf'
                            ), admin_url('admin-ajax.php')),
                            'download_sales_invoice_' . $order->get_id()
                        );
                    ?>
                        <a href="<?php echo esc_url($download_url); ?>" target="_blank"><?php echo ucfirst($location); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <a href="#" class="disabled-link" title="No locations available">Download Invoice</a>
    <?php endif; 
else: 
?>
    <a href="#" class="disabled-link" title="Available for completed orders only">Download Invoice</a>
<?php endif; ?>
            </div>
        </div>
        
        <div class="order-container">
            <table class="order-items">
                <thead>
                    <tr>
                        <th></th>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>GST</th>
                        <th>Price</th>
                        <th>Discount</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order->get_items() as $item_id => $item): ?>
                        <?php
                        $product = $item->get_product();
                        $image = $product ? wp_get_attachment_image($product->get_image_id(), 'thumbnail') : '';
                        $gst_number = get_post_meta($product->get_id(), 'gst_number', true) ?: 'N/A';

                        // Calculate discount per line item
                        $line_subtotal = $item->get_subtotal(); // Price before discount
                        $line_total = $item->get_total();       // Price after discount
                        $line_discount = $line_subtotal - $line_total;
                        ?>
                        <tr>
                            <td class="order-detail-pimage"><?php echo $image; ?></td>
                            <td><?php echo $item->get_name(); ?></td>
                            <td><?php echo $item->get_quantity(); ?></td>
                            <td><?php echo wc_price($item->get_total_tax()); ?></td>
                            <td><?php echo wc_price($line_subtotal); ?></td>
                            <td class="order-detail-dis">- <?php echo $line_discount > 0 ? wc_price($line_discount) : '—'; ?></td>
                            <td><?php echo wc_price($line_total); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="order-summary">
                <div class="order-summary-container">
                    <div class="order-summary-header">
                        <h2>Order Summary</h2>
                        <p>Placed: <strong><?php echo wc_format_datetime($order->get_date_created()); ?></strong></p>
                    </div>

                    <div class="order-section">
                        <h3>Billing Information</h3>
                        <?php 
                        $order_id = $order->get_id(); // Get order ID
                        $gst_number = $order->get_meta('billing_gst_number'); // Get GST number
                        $first_name = $order->get_billing_first_name(); // Get first name
                        $last_name = $order->get_billing_last_name(); // Get last name
                        $company = $order->get_billing_company(); // Get company name (if any)
                        $address_1 = $order->get_billing_address_1(); // Get first address line
                        $address_2 = $order->get_billing_address_2(); // Get second address line
                        $city = $order->get_billing_city(); // Get city
                        $state_code = $order->get_billing_state(); // Get state
                        $postcode = $order->get_billing_postcode(); // Get postcode
                        $country_code = $order->get_billing_country(); // Get country
                        $phone = $order->get_billing_phone(); // Get phone number
                        $email = $order->get_billing_email(); // Get billing email
                        // Convert state code to full name
                        $states = WC()->countries->states;
                        $state_name = isset($states[$country_code][$state_code]) ? $states[$country_code][$state_code] : $state_code;

                        // Convert country code to full name
                        $countries = WC()->countries->countries;
                        $country_name = isset($countries[$country_code]) ? $countries[$country_code] : $country_code;
                        ?>
                        <p><?php
                        if (!empty($company)) {
                            echo '' . esc_html($company) . '<br>';
                        }
                        echo '' . esc_html($address_1) . '<br>';
                        if (!empty($address_2)) {
                            echo ' ' . esc_html($address_2) . '<br>';
                        }
                        echo '' . esc_html($city) . '<br>';
                        echo '' . esc_html($state_name) . '<br>';
                        echo '' . esc_html($postcode) . '<br>';
                        echo '' . esc_html($country_name) . '<br>';
                        echo'' . esc_html($first_name) . ' ';
                        echo '' . esc_html($last_name) . '<br>';
                        echo '' . esc_html($phone) . '<br>';?></p>
                        <p><strong>GST - <?php echo get_post_meta($order->get_id(), 'billing_gst_number', true) ?: 'No GST Number'; ?>
                        </strong></p>
                    </div>
                    
                    <?php 
                    $gst_number = $order->get_meta('shipping_gst_number'); // Get GST number
                    $first_name = $order->get_shipping_first_name(); // Get first name
                    $last_name = $order->get_shipping_last_name(); // Get last name
                    $company = $order->get_shipping_company(); // Get company name (if any)
                    $address_1 = $order->get_shipping_address_1(); // Get first address line
                    $address_2 = $order->get_shipping_address_2(); // Get second address line
                    $city = $order->get_shipping_city(); // Get city
                    $state_code = $order->get_shipping_state(); // Get state code
                    $country_code = $order->get_shipping_country(); // Get country code
                    $postcode = $order->get_shipping_postcode(); // Get postcode
                    $phone = $order->get_billing_phone(); // Phone is usually under billing details
                    $email = $order->get_billing_email(); // Email is usually under billing details

                    // Convert state code to full name
                    $states = WC()->countries->states;
                    $state_name = isset($states[$country_code][$state_code]) ? $states[$country_code][$state_code] : $state_code;

                    // Convert country code to full name
                    $countries = WC()->countries->countries;
                    $country_name = isset($countries[$country_code]) ? $countries[$country_code] : $country_code;
                    ?>

                    <div class="order-section">
                        <h3>Shipping Information</h3>
                         <p><?php
                        if (!empty($company)) {
                            echo '' . esc_html($company) . '<br>';
                        }
                        echo '' . esc_html($address_1) . '<br>';
                        if (!empty($address_2)) {
                            echo ' ' . esc_html($address_2) . '<br>';
                        }
                        echo '' . esc_html($city) . '<br>';
                        echo '' . esc_html($state_name) . '<br>';
                        echo '' . esc_html($postcode) . '<br>';
                        echo '' . esc_html($country_name) . '<br>';
                        echo'' . esc_html($first_name) . ' ';
                        echo '' . esc_html($last_name) . '<br>';
                        echo '' . esc_html($phone) . '<br>';?></p>
                        <p><strong>GST - <?php echo get_post_meta($order->get_id(), 'billing_gst_number', true) ?: 'No GST Number'; ?>
                        </strong></p>
                    </div>

                    <div class="order-section">
                        <h3>Transportation Mode</h3>
                        <p>Surface</p>
                    </div>

                    <table class="order-summary-table">
                        <tr>
                            <td>Subtotal</td>
                            <td><?php echo wc_price($order->get_subtotal()); ?></td>
                        </tr>
                        <tr>
                            <td>Shipping & Handling</td>
                            <td><?php echo wc_price($order->get_shipping_total()); ?></td>
                        </tr>
                       <?php
                        $coupon_items = $order->get_items('coupon');

                        if (!empty($coupon_items)) :
                            // Get the first coupon item object
                            $first_coupon_item = reset($coupon_items);
                            $first_coupon_code = $first_coupon_item->get_code();
                            $discount_total = $first_coupon_item->get_discount(); // Accurate discount amount
                        ?>
                        <tr>
                            <td>Discount <span class="ccode">(<?php echo esc_html($first_coupon_code); ?>)</span></td>
                            <td>- <?php echo wc_price($order->get_total_discount()); ?></td>
                        </tr>
                        <?php endif; ?>

                        <tr>
                            <td>Estimated Tax</td>
							<?php
// Get the order's total tax (this only includes product taxes by default)
$base_total_tax = $order->get_total_tax();

// Get shipping cost from ACF field
$shipping_cost = get_field('actual_shipping_cost', $order->get_id());

// Calculate 18% IGST on shipping cost (if shipping cost exists)
$shipping_tax = 0;
if ($shipping_cost && $shipping_cost > 0) {
    $shipping_tax = $shipping_cost * 0.18; // 18% IGST
}

// Add shipping tax to total tax
$complete_total_tax = $base_total_tax + $shipping_tax;
?>
                            <td><?php echo wc_price($complete_total_tax); ?></td>
                        </tr>
                        <tr class="order-total">
                            <td><strong>Total</strong></td>
                            <td><strong><?php echo wc_price($order->get_total()); ?></strong></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Add CSS for dropdown -->
   <style>
    /* Combined styles for all dropdowns */
    .pi-dropdown, .invoice-dropdown, .tracking-dropdown {
        position: relative;
        display: inline-block;
    }
    .pi-dropdown-toggle, .invoice-dropdown-toggle, .tracking-dropdown-toggle {
        cursor: pointer;
    }
    .pi-dropdown-menu, .invoice-dropdown-menu, .tracking-dropdown-menu {
        position: absolute;
        background-color: #f9f9f9;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
        z-index: 1;
        text-align: left;
        left: 0;
    }
    .pi-dropdown-menu a, .invoice-dropdown-menu a, .tracking-dropdown-menu a {
        color: black;
        padding: 6px 10px;
        text-decoration: none;
        display: block;
    }
    .pi-dropdown-menu a:hover, .invoice-dropdown-menu a:hover, .tracking-dropdown-menu a:hover {
        background-color: #f1f1f1;
    }
    .disabled-link {
        color: #999 !important;
        cursor: not-allowed;
        text-decoration: none !important;
    }
</style>
<script>
    jQuery(document).ready(function($) {
        // Click event for all dropdown toggles
        $(".pi-dropdown-toggle, .invoice-dropdown-toggle, .tracking-dropdown-toggle").click(function(e) {
            e.preventDefault();
            $(this).siblings(".pi-dropdown-menu, .invoice-dropdown-menu, .tracking-dropdown-menu").toggle();
        });
        
        // Close all dropdowns if clicked outside
        $(document).click(function(e) {
            if (!$(e.target).closest(".pi-dropdown, .invoice-dropdown, .tracking-dropdown").length) {
                $(".pi-dropdown-menu, .invoice-dropdown-menu, .tracking-dropdown-menu").hide();
            }
        });
    });
</script>
    <?php
    return ob_get_clean(); // Return the output buffer
}

add_shortcode('order_details', 'custom_order_details_shortcode');

// Billing address display function
add_action('woocommerce_before_checkout_form', 'display_customer_billing_address');
function display_customer_billing_address() {
    if (is_user_logged_in()) {
        $user_id = get_current_user_id();
        
        // Get default WooCommerce billing address
        $default_billing = WC()->customer->get_billing();
        
        // Get GST number if available
        $default_billing['gst_number'] = get_user_meta($user_id, 'billing_gst_number', true);
        
        // Only display if we have some address data
        if (!empty($default_billing['address_1']) || !empty($default_billing['city'])) {
            echo '<div class="address-box">';
            echo '<div class="customer-billing-address">';
            echo '<h3>Your Billing Address</h3>';
            echo '<div class="billing-address-box">';
            
            // Company
            if (!empty($default_billing['company'])) {
                echo '<p>' . esc_html($default_billing['company']) . '</p>';
            }
            
           
            // Address line 1
            if (!empty($default_billing['address_1'])) {
                echo '<p>' . esc_html($default_billing['address_1']) . '</p>';
            }
            
            // Address line 2
            if (!empty($default_billing['address_2'])) {
                echo '<p>' . esc_html($default_billing['address_2']) . '</p>';
            }
            
            // City, State, Postcode
            echo '<p>';
            if (!empty($default_billing['city'])) {
                echo esc_html($default_billing['city']);
            }
            echo '</p>';
            echo '<p>';
            // State (full name)
            if (!empty($default_billing['state']) && !empty($default_billing['country'])) {
                $states = WC()->countries->get_states($default_billing['country']);
                if (isset($states[$default_billing['state']])) {
                    echo esc_html($states[$default_billing['state']]);
                } else {
                    echo esc_html($default_billing['state']);
                }
            }
            echo '</p>';
            echo '<p>';
            // Postcode
            if (!empty($default_billing['postcode'])) {
                echo ' ' . esc_html($default_billing['postcode']);
            }
            echo '</p>';
            
            // Country (full name)
            if (!empty($default_billing['country'])) {
                echo '<p>' . esc_html(WC()->countries->countries[$default_billing['country']]) . '</p>';
            }
            // GST number
            if (!empty($default_billing['gst_number'])) {
                echo '<p>GST: ' . esc_html($default_billing['gst_number']) . '</p>';
            }
            // Email
            if (!empty($default_billing['email'])) {
                echo '<p>' . esc_html($default_billing['email']) . '</p>';
            }
            
            // Name
            echo '<p>' . esc_html($default_billing['first_name'] . ' ' . $default_billing['last_name']) . '</p>';
            
            
            // Phone
            if (!empty($default_billing['phone'])) {
                echo '<p>' . esc_html($default_billing['phone']) . '</p>';
            }
            
            echo '</div>'; // End billing-address-box
            echo '</div>'; // End customer-billing-address
          
        }
    }
}



// Shipping address selection display
add_action('woocommerce_before_checkout_form', 'display_additional_shipping_addresses');
function display_additional_shipping_addresses() {
    if (is_user_logged_in()) {
        $user_id = get_current_user_id();
        $addresses = get_user_meta($user_id, 'additional_shipping_addresses', true);
        $addresses = !empty($addresses) ? maybe_unserialize($addresses) : [];
        
        if (!empty($addresses)) {
            // Store original address if not already stored
            if (!WC()->session->get('original_shipping_address')) {
                $original_address = [
                    'first_name' => get_user_meta($user_id, 'shipping_first_name', true),
                    'last_name' => get_user_meta($user_id, 'shipping_last_name', true),
                    'company' => get_user_meta($user_id, 'shipping_company', true),
                    'address_1' => get_user_meta($user_id, 'shipping_address_1', true),
                    'address_2' => get_user_meta($user_id, 'shipping_address_2', true),
                    'city' => get_user_meta($user_id, 'shipping_city', true),
                    'state' => get_user_meta($user_id, 'shipping_state', true),
                    'postcode' => get_user_meta($user_id, 'shipping_postcode', true),
                    'country' => get_user_meta($user_id, 'shipping_country', true),
                    'phone' => get_user_meta($user_id, 'shipping_phone', true),
                ];
                WC()->session->set('original_shipping_address', $original_address);
            }
            
            // Get the original address from session
            $default_shipping = WC()->session->get('original_shipping_address');
            
            // If session is empty, use current customer data as fallback
            if (empty($default_shipping)) {
                $default_shipping = WC()->customer->get_shipping();
            }
            
            // Add GST number
            $default_shipping['gst_number'] = get_user_meta($user_id, 'shipping_gst_number', true);
            
            echo '<div class="customer-shipping-address">';
            echo '<h3>Select a Shipping Address</h3>';
            echo '<div class="shipping-address-selection">';
            
            // Default WooCommerce shipping address
            echo '<div class="shipping-box" onclick="document.getElementById(\'shipping_default\').click();">';
            echo '<input type="radio" id="shipping_default" name="selected_shipping_address" value="default" checked>';
            echo '<div class="shipping-box-content">';
            echo esc_html($default_shipping['company']) . '<br>';
            echo esc_html($default_shipping['address_1']) . '<br>';
            echo esc_html($default_shipping['address_2']) . '<br>';
            echo esc_html($default_shipping['city']) . '<br>';
            
            // Get full state name
            if (!empty($default_shipping['state']) && !empty($default_shipping['country'])) {
                echo esc_html(WC()->countries->get_states($default_shipping['country'])[$default_shipping['state']]) . '<br>';
            } else {
                echo esc_html($default_shipping['state']) . '<br>';
            }
            
            echo esc_html($default_shipping['postcode']) .'<br>';
            
            // Get full country name
            echo esc_html(WC()->countries->countries[$default_shipping['country']]) . '<br>';
            echo esc_html($default_shipping['gst_number']) .'<br>';
            echo esc_html($default_shipping['first_name'] . ' ' . $default_shipping['last_name']) . '<br>';
            echo esc_html($default_shipping['phone']);
            echo '</div>';
            echo '</div>';
            
            // Additional addresses
            foreach ($addresses as $index => $address) {
                echo '<div class="shipping-box" onclick="document.getElementById(\'shipping_' . esc_attr($index) . '\').click();">';
                echo '<input type="radio" id="shipping_' . esc_attr($index) . '" name="selected_shipping_address" value="' . esc_attr($index) . '">';
                echo '<div class="shipping-box-content">';
                echo esc_html($address['shippingcompany']) . '<br>';
                echo esc_html($address['address_1']) . '<br>';
                echo esc_html($address['address_2']) . '<br>';
                echo esc_html($address['city']) . '<br> ';
                
                if (!empty($address['state']) && !empty($address['country'])) {
                    echo esc_html(WC()->countries->get_states($address['country'])[$address['state']]) . '<br>';
                } else {
                    echo esc_html($address['state']) . '<br>';
                }
                
                echo esc_html($address['postcode']) .'<br>';
                echo esc_html(WC()->countries->countries[$address['country']]) . '<br>';
                echo esc_html($address['shippinggst']) . '<br>';
                echo esc_html($address['first_name'] . ' ' . $address['last_name']) . '<br>';
                echo esc_html($address['shippingphone']);
                echo '</div>';
                echo '</div>';
            }
            
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
    }
}

// Add new AJAX handler for getting address data
add_action('wp_ajax_get_shipping_address_data', 'get_shipping_address_data_ajax');
add_action('wp_ajax_nopriv_get_shipping_address_data', 'get_shipping_address_data_ajax');
function get_shipping_address_data_ajax() {
    if (isset($_POST['selected_shipping'])) {
        $user_id = get_current_user_id();
        $selected_shipping = sanitize_text_field($_POST['selected_shipping']);
        
        if ($selected_shipping === 'default') {
            // Get default shipping address
            $customer = new WC_Customer($user_id);
            $shipping = $customer->get_shipping();
            $shipping['gst_number'] = get_user_meta($user_id, 'shipping_gst_number', true);
            
            wp_send_json_success($shipping);
        } else {
            // Get custom shipping address
            $addresses = get_user_meta($user_id, 'additional_shipping_addresses', true);
            $addresses = !empty($addresses) ? maybe_unserialize($addresses) : [];
            
            if (isset($addresses[$selected_shipping])) {
                wp_send_json_success($addresses[$selected_shipping]);
            }
        }
    }
    
    wp_send_json_error();
    wp_die();
}
add_action('woocommerce_checkout_create_order', 'store_selected_shipping_temp_flag', 10, 2);
function store_selected_shipping_temp_flag($order, $data) {
    if (!empty($_POST['selected_shipping_address']) && $_POST['selected_shipping_address'] !== 'default') {
        WC()->session->set('use_custom_shipping_address', true);
    } else {
        WC()->session->set('use_custom_shipping_address', false);
    }
}


// Handle shipping address update
add_action('wp_ajax_update_checkout_shipping', 'update_checkout_shipping_address');
add_action('wp_ajax_nopriv_update_checkout_shipping', 'update_checkout_shipping_address');
function update_checkout_shipping_address() {
    if (isset($_POST['selected_shipping'])) {
        $user_id = get_current_user_id();
        $selected_shipping = sanitize_text_field($_POST['selected_shipping']);
        
        // Store the selection in a session variable
//         WC()->session->set('chosen_shipping_address', $selected_shipping);
        
        if ($selected_shipping === 'default') {
            // Use default WooCommerce shipping address
            $customer = new WC_Customer($user_id);
            $shipping = $customer->get_shipping();
            
            // Update session data with default address
//             WC()->session->set('chosen_shipping_data', $shipping);
            
            // Update checkout fields directly
//             WC()->customer->set_props([
//                 'shipping_first_name' => $shipping['first_name'],
//                 'shipping_last_name'  => $shipping['last_name'],
//                 'shipping_company'    => $shipping['company'],
//                 'shipping_address_1'  => $shipping['address_1'],
//                 'shipping_address_2'  => $shipping['address_2'],
//                 'shipping_city'       => $shipping['city'],
//                 'shipping_state'      => $shipping['state'],
//                 'shipping_postcode'   => $shipping['postcode'],
//                 'shipping_country'    => $shipping['country'],
//                 'shipping_phone'      => $shipping['phone'],
//             ]);
            
        } else {
            // Use additional shipping address
            $addresses = get_user_meta($user_id, 'additional_shipping_addresses', true);
            $addresses = !empty($addresses) ? maybe_unserialize($addresses) : [];
            
            if (isset($addresses[$selected_shipping])) {
                $address = $addresses[$selected_shipping];
//                 alert("sf");
                // Store the address data in session
//                 WC()->session->set('chosen_shipping_data', $address);
                
                // Update checkout fields directly
//                 WC()->customer->set_props([
//                     'shipping_first_name' => $address['first_name'],
//                     'shipping_last_name'  => $address['last_name'],
//                     'shipping_company'    => $address['shippingcompany'],
//                     'shipping_address_1'  => $address['address_1'],
//                     'shipping_address_2'  => $address['address_2'],
//                     'shipping_city'       => $address['city'],
//                     'shipping_state'      => $address['state'],
//                     'shipping_postcode'   => $address['postcode'],
//                     'shipping_country'    => $address['country'],
//                     'shipping_phone'      => isset($address['shippingphone']) ? $address['shippingphone'] : '',
//                 ]);
            }
        }
        
        // Save the customer data
        WC()->customer->save();
        
        wp_send_json_success();
    }
    
    wp_send_json_error();
    wp_die();
}

// Prepopulate checkout fields with selected address
add_filter('woocommerce_checkout_get_value', 'pre_populate_checkout_fields', 10, 2);
function pre_populate_checkout_fields($value, $input) {
    // Only modify shipping fields
    if (!is_checkout() || strpos($input, 'shipping_') !== 0) {
        return $value;
    }
    
    // Check if we have a chosen shipping address
    $chosen_shipping = WC()->session->get('chosen_shipping_address');
    if (!$chosen_shipping) {
        return $value;
    }
    
    $chosen_data = WC()->session->get('chosen_shipping_data');
    if (!$chosen_data) {
        return $value;
    }
    
    // Map WooCommerce field names to our custom address keys
    $field_mapping = [
        'shipping_first_name' => 'first_name',
        'shipping_last_name'  => 'last_name',
        'shipping_company'    => $chosen_shipping === 'default' ? 'company' : 'shippingcompany',
        'shipping_address_1'  => 'address_1',
        'shipping_address_2'  => 'address_2',
        'shipping_city'       => 'city',
        'shipping_state'      => 'state',
        'shipping_postcode'   => 'postcode',
        'shipping_country'    => 'country',
        'shipping_phone'      => $chosen_shipping === 'default' ? 'phone' : 'shippingphone',
    ];
    
    // Return the chosen address value if it exists
    if (isset($field_mapping[$input]) && isset($chosen_data[$field_mapping[$input]])) {
        return $chosen_data[$field_mapping[$input]];
    }
    
    return $value;
}

// Make fields read-only when custom address is selected
add_filter('woocommerce_checkout_fields', 'make_shipping_fields_readonly');
function make_shipping_fields_readonly($fields) {
    $chosen_shipping = WC()->session->get('chosen_shipping_address');
    
    // If a shipping address is selected, make the fields read-only
    if ($chosen_shipping) {
        // Make all shipping fields read-only
        foreach ($fields['shipping'] as $key => $field) {
            $fields['shipping'][$key]['custom_attributes']['readonly'] = 'readonly';
            $fields['shipping'][$key]['class'][] = 'shipping-address-readonly';
        }
        
        // Add notice about selected address
        wc_add_notice(__('You are using a saved shipping address. To change it, please select a different address above.', 'woocommerce'), 'notice');
    }
    
    return $fields;
}

// Save selected address to order
add_action('woocommerce_checkout_create_order', 'save_selected_shipping_to_order', 10, 2);
function save_selected_shipping_to_order($order, $data) {
    $chosen_shipping = WC()->session->get('chosen_shipping_address');
    if ($chosen_shipping) {
        // Save the selection to order meta
        $order->update_meta_data('_chosen_shipping_address', $chosen_shipping);
        
        // If it's a custom address, ensure the order has the correct address
        if ($chosen_shipping !== 'default') {
            $chosen_data = WC()->session->get('chosen_shipping_data');
            if ($chosen_data) {
                $order->set_shipping_first_name($chosen_data['first_name']);
                $order->set_shipping_last_name($chosen_data['last_name']);
                $order->set_shipping_company($chosen_data['shippingcompany']);
                $order->set_shipping_address_1($chosen_data['address_1']);
                $order->set_shipping_address_2($chosen_data['address_2']);
                $order->set_shipping_city($chosen_data['city']);
                $order->set_shipping_state($chosen_data['state']);
                $order->set_shipping_postcode($chosen_data['postcode']);
                $order->set_shipping_country($chosen_data['country']);
                if (isset($chosen_data['shippingphone'])) {
                    $order->set_shipping_phone($chosen_data['shippingphone']);
                }
            }
        }
    }
}

// JavaScript to update checkout form fields directly
add_action('wp_footer', 'shipping_address_selection_script');
function shipping_address_selection_script() {
    if (!is_checkout()) return;
    ?>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            // Store original address values when page loads
            var originalFields = {};
            var defaultShippingGST = '';
            
            // Add this function to load default shipping GST
            function loadDefaultShippingGST() {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo admin_url('admin-ajax.php'); ?>',
                    data: {
                        action: 'get_default_shipping_gst'
                    },
                    success: function(response) {
                        if (response.success && response.data) {
                            defaultShippingGST = response.data;
                            console.log('Default shipping GST loaded:', defaultShippingGST);
                        }
                    }
                });
            }
            
            // Load the default shipping GST when page loads
            loadDefaultShippingGST();
            
            $('input[name="selected_shipping_address"]').on('change', function() {
                $('body').trigger('update_checkout');
            });
            
            // Capture original field values
            function storeOriginalFields() {
                originalFields = {
                    first_name: $('#shipping_first_name').val(),
                    last_name: $('#shipping_last_name').val(),
                    company: $('#shipping_company').val(),
                    address_1: $('#shipping_address_1').val(),
                    address_2: $('#shipping_address_2').val(),
                    city: $('#shipping_city').val(),
                    state: $('#shipping_state').val(),
                    postcode: $('#shipping_postcode').val(),
                    country: $('#shipping_country').val(),
                    phone: $('#shipping_phone').val(),
                    gst_number: defaultShippingGST // Store the loaded GST number
                };
                console.log('Stored original fields with GST:', originalFields);
            }
            
            // Store original values on page load - but delay slightly to ensure defaultShippingGST is loaded
            setTimeout(storeOriginalFields, 1000);
            
            // Function to restore original fields
            function restoreOriginalFields() {
                if (originalFields.first_name) $('#shipping_first_name').val(originalFields.first_name);
                if (originalFields.last_name) $('#shipping_last_name').val(originalFields.last_name);
                if (originalFields.company) $('#shipping_company').val(originalFields.company);
                if (originalFields.address_1) $('#shipping_address_1').val(originalFields.address_1);
                if (originalFields.address_2) $('#shipping_address_2').val(originalFields.address_2);
                if (originalFields.city) $('#shipping_city').val(originalFields.city);
                if (originalFields.postcode) $('#shipping_postcode').val(originalFields.postcode);
                if (originalFields.country) $('#shipping_country').val(originalFields.country).trigger('change');
                
                // Wait for country change to complete before setting state
                setTimeout(function() {
                    if (originalFields.state) $('#shipping_state').val(originalFields.state);
                    if (originalFields.phone) $('#shipping_phone').val(originalFields.phone);
                }, 500);
                
                console.log('Restored original fields with GST:', originalFields);
            }
            
            // Function to directly update checkout form fields
            function updateCheckoutFields(address, isDefault) {
                // Store original values if not already stored
                if (Object.keys(originalFields).length === 0) {
                    storeOriginalFields();
                }
                
                // Map fields correctly based on default vs custom address
                var companyField = isDefault ? address.company : address.shippingcompany;
                var phoneField = isDefault ? address.phone : address.shippingphone;
                
                // For GST, use different sources for default vs custom
                var gstField;
                if (isDefault) {
                    gstField = defaultShippingGST; // Use the GST we loaded via AJAX
                    console.log('Using default GST for hidden field:', gstField);
                } else {
                    gstField = address.shippinggst || '';
                    console.log('Using custom address GST for hidden field:', gstField);
                }
                
                console.log('Full address object:', address);
                console.log('isDefault:', isDefault);
                console.log('Company field:', companyField);
                console.log('Phone field:', phoneField);
                console.log('GST field:', gstField);
                
                // Create hidden fields instead of modifying visible form fields
                var $hiddenContainer = $('.hidden-shipping-fields');
                if ($hiddenContainer.length === 0) {
                    $hiddenContainer = $('<div class="hidden-shipping-fields" style="display:none;"></div>');
                    $('form.checkout').append($hiddenContainer);
                }
                
                // Clear previous hidden fields
                $hiddenContainer.empty();
                
                // Create hidden fields for the selected address
                $('<input type="hidden" name="selected_shipping_address_id" value="' + (isDefault ? 'default' : address.id) + '">').appendTo($hiddenContainer);
                $('<input type="hidden" name="custom_shipping_first_name" value="' + (address.first_name || '') + '">').appendTo($hiddenContainer);
                $('<input type="hidden" name="custom_shipping_last_name" value="' + (address.last_name || '') + '">').appendTo($hiddenContainer);
                $('<input type="hidden" name="custom_shipping_company" value="' + (companyField || '') + '">').appendTo($hiddenContainer);
                $('<input type="hidden" name="custom_shipping_address_1" value="' + (address.address_1 || '') + '">').appendTo($hiddenContainer);
                $('<input type="hidden" name="custom_shipping_address_2" value="' + (address.address_2 || '') + '">').appendTo($hiddenContainer);
                $('<input type="hidden" name="custom_shipping_city" value="' + (address.city || '') + '">').appendTo($hiddenContainer);
                $('<input type="hidden" name="custom_shipping_state" value="' + (address.state || '') + '">').appendTo($hiddenContainer);
                $('<input type="hidden" name="custom_shipping_postcode" value="' + (address.postcode || '') + '">').appendTo($hiddenContainer);
                $('<input type="hidden" name="custom_shipping_country" value="' + (address.country || '') + '">').appendTo($hiddenContainer);
                $('<input type="hidden" name="custom_shipping_phone" value="' + (phoneField || '') + '">').appendTo($hiddenContainer);
                $('<input type="hidden" name="custom_shipping_gst" value="' + (gstField || '') + '">').appendTo($hiddenContainer);

                console.log('Hidden fields created with values:');
                console.log('- Phone:', phoneField);
                console.log('- GST:', gstField);
                
                // For visual purposes, update the form fields but restore them before submission
                if (address.first_name) $('#shipping_first_name').val(address.first_name);
                if (address.last_name) $('#shipping_last_name').val(address.last_name);
                if (companyField) $('#shipping_company').val(companyField);
                if (address.address_1) $('#shipping_address_1').val(address.address_1);
                if (address.address_2) $('#shipping_address_2').val(address.address_2);
                if (address.city) $('#shipping_city').val(address.city);
                if (address.postcode) $('#shipping_postcode').val(address.postcode);
                
                // Country may be a select dropdown
                if (address.country) {
                    $('#shipping_country').val(address.country).trigger('change');
                    
                    // Wait for country change to complete before setting state
                    setTimeout(function() {
                        if (address.state) {
                            $('#shipping_state').val(address.state);
                        }
                        
                        // Make fields read-only but not disabled (so they still submit)
                        $('.woocommerce-shipping-fields input').prop('readonly', true);
                    }, 500);
                }
                
                // Log what was updated for debugging
                console.log('Updated shipping address to:', address);
            }
            
            // Function to select the saved address on page load
            function selectSavedAddress() {
                // Get the saved address index from the session
                var savedIndex = '<?php echo WC()->session->get("chosen_shipping_address", "default"); ?>';
                console.log('Saved shipping address index:', savedIndex);
                
                if (savedIndex && savedIndex !== 'default') {
                    // If a non-default address was selected, select the radio button
                    var $radioButton = $('#shipping_' + savedIndex);
                    if ($radioButton.length) {
                        $radioButton.prop('checked', true);
                        $('.shipping-box').removeClass('shipping-box-selected');
                        $radioButton.closest('.shipping-box').addClass('shipping-box-selected');
                        
                        // Get the address data for the saved selection
                        $.ajax({
                            type: 'POST',
                            url: '<?php echo admin_url('admin-ajax.php'); ?>',
                            data: {
                                action: 'get_shipping_address_data',
                                selected_shipping: savedIndex
                            },
                            success: function(response) {
                                if (response.success && response.data) {
                                    // Update form fields with the saved address
                                    updateCheckoutFields(response.data, false);
                                }
                            }
                        });
                    }
                } else {
                    // Default address is selected - ensure original fields are used
                    $('#shipping_default').prop('checked', true);
                    $('.shipping-box').removeClass('shipping-box-selected');
                    $('#shipping_default').closest('.shipping-box').addClass('shipping-box-selected');
                    
                    // For default address, get the user's default data
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo admin_url('admin-ajax.php'); ?>',
                        data: {
                            action: 'get_default_shipping_data'
                        },
                        success: function(response) {
                            if (response.success && response.data) {
                                // Just for hidden fields, not visual
                                updateCheckoutFields(response.data, true);
                            }
                        }
                    });
                }
            }
            
            // Select the saved address when the page loads
            selectSavedAddress();
            
            // Handle shipping address selection
            $('input[name="selected_shipping_address"]').change(function() {
                var selectedIndex = $(this).val();
                var isDefault = (selectedIndex === 'default');
                
                // Update visual selection
                $('.shipping-box').removeClass('shipping-box-selected');
                $(this).closest('.shipping-box').addClass('shipping-box-selected');
                
                if (isDefault) {
                    // For default address, restore the original fields
                    restoreOriginalFields();
                    
                    // Get default shipping data for hidden fields
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo admin_url('admin-ajax.php'); ?>',
                        data: {
                            action: 'get_default_shipping_data'
                        },
                        success: function(response) {
                            if (response.success && response.data) {
                                // Just update hidden fields
                                updateCheckoutFields(response.data, true);
                                
                                // Then update backend
                                $.ajax({
                                    type: 'POST',
                                    url: '<?php echo admin_url('admin-ajax.php'); ?>',
                                    data: {
                                        action: 'update_checkout_shipping',
                                        selected_shipping: selectedIndex
                                    },
                                    success: function() {
                                        // Force reload checkout
                                        $('body').trigger('update_checkout');
                                    }
                                });
                            }
                        }
                    });
                } else {
                    // For custom address, get the address data
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo admin_url('admin-ajax.php'); ?>',
                        data: {
                            action: 'get_shipping_address_data',
                            selected_shipping: selectedIndex
                        },
                        success: function(response) {
                            if (response.success && response.data) {
                                // Update form fields directly with the address data
                                updateCheckoutFields(response.data, false);
                                
                                // Then update backend and refresh checkout
                                $.ajax({
                                    type: 'POST',
                                    url: '<?php echo admin_url('admin-ajax.php'); ?>',
                                    data: {
                                        action: 'update_checkout_shipping',
                                        selected_shipping: selectedIndex
                                    },
                                    success: function() {
                                        // Force reload checkout
                                        $('body').trigger('update_checkout');
                                    }
                                });
                            } else {
                                console.error('Failed to get address data');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('AJAX error:', error);
                        }
                    });
                }
            });
            
            // Handle form submission to ensure correct address is used
            $('form.checkout').on('submit', function() {
                var selectedIndex = $('input[name="selected_shipping_address"]:checked').val();
                
                // If default is selected, restore original fields before submit
                if (selectedIndex === 'default') {
                    restoreOriginalFields();
                }
                
                return true;
            });
        });
    </script>
    <?php
}
// Add AJAX handler to get default shipping GST
add_action('wp_ajax_get_default_shipping_gst', 'get_default_shipping_gst_ajax');
add_action('wp_ajax_nopriv_get_default_shipping_gst', 'get_default_shipping_gst_ajax');
function get_default_shipping_gst_ajax() {
    if (is_user_logged_in()) {
        $user_id = get_current_user_id();
        $shipping_gst = get_user_meta($user_id, 'shipping_gst_number', true);
        wp_send_json_success($shipping_gst);
    } else {
        wp_send_json_error('User not logged in');
    }
    wp_die();
}

// Add AJAX handler to get default shipping data
add_action('wp_ajax_get_default_shipping_data', 'get_default_shipping_data_ajax');
add_action('wp_ajax_nopriv_get_default_shipping_data', 'get_default_shipping_data_ajax');
function get_default_shipping_data_ajax() {
    if (is_user_logged_in()) {
        $user_id = get_current_user_id();
        
        // Get all default shipping fields
        $data = array(
            'first_name' => get_user_meta($user_id, 'shipping_first_name', true),
            'last_name' => get_user_meta($user_id, 'shipping_last_name', true),
            'company' => get_user_meta($user_id, 'shipping_company', true),
            'address_1' => get_user_meta($user_id, 'shipping_address_1', true),
            'address_2' => get_user_meta($user_id, 'shipping_address_2', true),
            'city' => get_user_meta($user_id, 'shipping_city', true),
            'state' => get_user_meta($user_id, 'shipping_state', true),
            'postcode' => get_user_meta($user_id, 'shipping_postcode', true),
            'country' => get_user_meta($user_id, 'shipping_country', true),
            'phone' => get_user_meta($user_id, 'shipping_phone', true),
            'gst_number' => get_user_meta($user_id, 'shipping_gst_number', true)
        );
        
        wp_send_json_success($data);
    } else {
        wp_send_json_error('User not logged in');
    }
    wp_die();
}
// Make sure the selected shipping address is passed in the checkout process
add_action('woocommerce_checkout_update_order_review', 'preserve_selected_shipping_address');
function preserve_selected_shipping_address($post_data) {
    parse_str($post_data, $data);
    
    if (isset($data['selected_shipping_address'])) {
        WC()->session->set('selected_shipping_address', $data['selected_shipping_address']);
    }
}

// Use the preserved session data when creating the order
add_action('woocommerce_checkout_create_order', 'apply_selected_shipping_address', 10, 2);
function apply_selected_shipping_address($order, $data) {
    $selected_address = WC()->session->get('selected_shipping_address');
    
    if ($selected_address) {
        $user_id = get_current_user_id();
        
        if ($selected_address === 'default') {
            $shipping_gst = get_user_meta($user_id, 'shipping_gst_number', true);
        } else {
            $addresses = get_user_meta($user_id, 'additional_shipping_addresses', true);
            $addresses = !empty($addresses) ? maybe_unserialize($addresses) : [];
            
            if (isset($addresses[$selected_address])) {
                $shipping_gst = $addresses[$selected_address]['shippinggst'];
            }
        }
        
        if (!empty($shipping_gst)) {
            $order->update_meta_data('_shipping_gst_number', $shipping_gst);
            $order->update_meta_data('shippinggst', $shipping_gst);
        }
    }
}

// Use the hidden custom shipping fields during checkout
add_filter('woocommerce_checkout_posted_data', 'use_custom_shipping_fields', 10, 1);
function use_custom_shipping_fields($posted_data) {
    // Check if we have a selected shipping address
    if (isset($posted_data['selected_shipping_address_id']) && $posted_data['selected_shipping_address_id'] !== 'default') {
        // Map custom fields to the standard shipping fields
        $field_mapping = [
            'shipping_first_name' => 'custom_shipping_first_name',
            'shipping_last_name'  => 'custom_shipping_last_name',
            'shipping_company'    => 'custom_shipping_company',
            'shipping_address_1'  => 'custom_shipping_address_1',
            'shipping_address_2'  => 'custom_shipping_address_2',
            'shipping_city'       => 'custom_shipping_city',
            'shipping_state'      => 'custom_shipping_state',
            'shipping_postcode'   => 'custom_shipping_postcode',
            'shipping_country'    => 'custom_shipping_country',
            'shipping_phone'      => 'custom_shipping_phone',
        ];
        
        foreach ($field_mapping as $standard_field => $custom_field) {
            if (isset($posted_data[$custom_field]) && !empty($posted_data[$custom_field])) {
                $posted_data[$standard_field] = $posted_data[$custom_field];
            }
        }
    }
    
    return $posted_data;
}
// Store original address at the start of checkout
add_action('woocommerce_before_checkout_form', 'store_original_shipping_address', 5);
function store_original_shipping_address() {
    if (is_user_logged_in()) {
        $user_id = get_current_user_id();
        
        // Only store once per session
        if (!WC()->session->get('original_shipping_address')) {
            // Get original address from user meta directly
            $original_address = [
                'first_name' => get_user_meta($user_id, 'shipping_first_name', true),
                'last_name' => get_user_meta($user_id, 'shipping_last_name', true),
                'company' => get_user_meta($user_id, 'shipping_company', true),
                'address_1' => get_user_meta($user_id, 'shipping_address_1', true),
                'address_2' => get_user_meta($user_id, 'shipping_address_2', true),
                'city' => get_user_meta($user_id, 'shipping_city', true),
                'state' => get_user_meta($user_id, 'shipping_state', true),
                'postcode' => get_user_meta($user_id, 'shipping_postcode', true),
                'country' => get_user_meta($user_id, 'shipping_country', true),
                'phone' => get_user_meta($user_id, 'shipping_phone', true),
            ];
            
            // Store in session
            WC()->session->set('original_shipping_address', $original_address);
        }
    }
}
// Make sure custom fields are properly mapped to regular fields during checkout
add_filter('woocommerce_checkout_posted_data', 'use_custom_shipping_gst_and_phone', 10, 1);
function use_custom_shipping_gst_and_phone($posted_data) {
    // Add the custom shipping GST and phone to the posted data
    if (isset($_POST['custom_shipping_gst']) && !empty($_POST['custom_shipping_gst'])) {
        $posted_data['shipping_gst'] = sanitize_text_field($_POST['custom_shipping_gst']);
    }
    
    if (isset($_POST['custom_shipping_phone']) && !empty($_POST['custom_shipping_phone'])) {
        $posted_data['shipping_phone'] = sanitize_text_field($_POST['custom_shipping_phone']);
    }
    
    return $posted_data;
}
// Updated function to save GST and phone directly
add_action('woocommerce_checkout_create_order', 'save_shipping_gst_and_phone_to_order', 20, 2);
function save_shipping_gst_and_phone_to_order($order, $data) {
    // Get shipping GST and phone directly from POST data
    if (isset($_POST['custom_shipping_gst']) && !empty($_POST['custom_shipping_gst'])) {
        $shipping_gst = sanitize_text_field($_POST['custom_shipping_gst']);
        $order->update_meta_data('_shipping_gst_number', $shipping_gst);
    }
    
    if (isset($_POST['custom_shipping_phone']) && !empty($_POST['custom_shipping_phone'])) {
        $shipping_phone = sanitize_text_field($_POST['custom_shipping_phone']);
        $order->update_meta_data('_shipping_phone', $shipping_phone);
    }
}
// Restore original shipping address after order is processed
add_action('woocommerce_checkout_order_processed', 'restore_original_shipping_address', 100);
function restore_original_shipping_address($order_id) {
    if (is_user_logged_in()) {
        $user_id = get_current_user_id();
        $original_address = WC()->session->get('original_shipping_address');
        
        if ($original_address) {
            // Restore original address directly to user meta
            update_user_meta($user_id, 'shipping_first_name', $original_address['first_name']);
            update_user_meta($user_id, 'shipping_last_name', $original_address['last_name']);
            update_user_meta($user_id, 'shipping_company', $original_address['company']);
            update_user_meta($user_id, 'shipping_address_1', $original_address['address_1']);
            update_user_meta($user_id, 'shipping_address_2', $original_address['address_2']);
            update_user_meta($user_id, 'shipping_city', $original_address['city']);
            update_user_meta($user_id, 'shipping_state', $original_address['state']);
            update_user_meta($user_id, 'shipping_postcode', $original_address['postcode']);
            update_user_meta($user_id, 'shipping_country', $original_address['country']);
            update_user_meta($user_id, 'shipping_phone', $original_address['phone']);
        }
    }
}
// Also restore original address on thank you page
add_action('woocommerce_thankyou', 'restore_original_shipping_address_thankyou', 10);
function restore_original_shipping_address_thankyou($order_id) {
    restore_original_shipping_address($order_id);
}
// Prevent customer shipping address from being updated during checkout
add_filter('woocommerce_checkout_update_customer_data', 'prevent_shipping_address_update', 10, 2);
function prevent_shipping_address_update($update_data, $customer) {
    // Get the chosen shipping address
    $chosen_shipping = WC()->session->get('chosen_shipping_address');
    
    // If a non-default address was chosen, don't update the customer data
    if ($chosen_shipping && $chosen_shipping !== 'default') {
        return false;
    }
    
    return $update_data;
}

// This function adds a class to shipping boxes - kept for backwards compatibility
add_action('wp_footer', 'shipping_box_click_script');
function shipping_box_click_script() {
    if (!is_checkout()) return;
    ?>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            // Add selected class to initially checked box
            $('.shipping-box:has(input[type="radio"]:checked)').addClass('shipping-box-selected');
        });
    </script>
    <?php
}
// Update existing function to save both GST and phone
// Update your save_shipping_gst_to_order function with visible debugging
// Updated function to save shipping GST to order meta
add_action('woocommerce_checkout_create_order', 'save_shipping_gst_to_order', 20, 2);
function save_shipping_gst_to_order($order, $data) {
    // Check if custom shipping address was selected
    if (isset($_POST['selected_shipping_address'])) {
        $selected_address = sanitize_text_field($_POST['selected_shipping_address']);
        $user_id = get_current_user_id();
        
        // Direct access to the POST data for custom_shipping_gst
        if (isset($_POST['custom_shipping_gst']) && !empty($_POST['custom_shipping_gst'])) {
            $shipping_gst = sanitize_text_field($_POST['custom_shipping_gst']);
            // Add debugging note
            $order->add_order_note('Setting GST from custom_shipping_gst POST value: ' . $shipping_gst);
            // Save the value to order meta
            $order->update_meta_data('_shipping_gst_number', $shipping_gst);
        } else if ($selected_address === 'default') {
            // Get default shipping GST
            $shipping_gst = get_user_meta($user_id, 'shipping_gst_number', true);
            if (!empty($shipping_gst)) {
                $order->add_order_note('Setting GST from user default: ' . $shipping_gst);
                $order->update_meta_data('_shipping_gst_number', $shipping_gst);
            }
        } else {
            // Get GST from additional addresses
            $addresses = get_user_meta($user_id, 'additional_shipping_addresses', true);
            $addresses = !empty($addresses) ? maybe_unserialize($addresses) : [];
            
            if (isset($addresses[$selected_address]) && isset($addresses[$selected_address]['shippinggst'])) {
                $shipping_gst = $addresses[$selected_address]['shippinggst'];
                $order->add_order_note('Setting GST from saved address: ' . $shipping_gst);
                $order->update_meta_data('_shipping_gst_number', $shipping_gst);
            }
        }
    }
}

add_filter('woocommerce_checkout_get_value', 'update_checkout_field_values', 10, 2);
function update_checkout_field_values($value, $input) {
    if ($input === 'shipping_gst_number') {
        $selected_address = isset($_POST['selected_shipping_address']) ? $_POST['selected_shipping_address'] : '';
        $user_id = get_current_user_id();
        
        if ($selected_address && $selected_address !== 'default') {
            $addresses = get_user_meta($user_id, 'additional_shipping_addresses', true);
            $addresses = !empty($addresses) ? maybe_unserialize($addresses) : [];
            
            if (isset($addresses[$selected_address])) {
                return $addresses[$selected_address]['shippinggst'];
            }
        }
    }
    return $value;
}

add_action('woocommerce_admin_order_data_after_shipping_address', 'display_shipping_gst_in_admin_order', 10, 1);
function display_shipping_gst_in_admin_order($order) {
    $gst_number = get_post_meta($order->get_id(), 'shipping_gst_number', true);
    if (!empty($gst_number)) {
        echo '<p><strong>GST Number:</strong> ' . esc_html($gst_number) . '</p>';
    }
}
// Add cart table to the checkout page
// First, let's modify the hooks to ensure both elements are in the same container
add_action('woocommerce_checkout_before_customer_details', 'start_custom_checkout_layout', 1);
function start_custom_checkout_layout() {
    echo '<div class="custom-checkout-layout">';
    echo '<div class="checkout-main-column">';
}

// Add cart table to the checkout page (70% column)
add_action('woocommerce_checkout_before_customer_details', 'display_cart_table_on_checkout', 5);
function display_cart_table_on_checkout() {
    // Only display if we're on the checkout page and cart is not empty
    if (!is_checkout() || WC()->cart->is_empty()) return;
    
    echo '<div class="checkout-cart-table-wrapper">';
    echo '<table class="checkout-cart-table">';
    
    // Table header
    echo '<thead>';
    echo '<tr>';
    echo '<th class="product-name">Item</th>';
    echo '<th class="product-quantity">Qty</th>';
	echo '<th class="product-price">Price (INR)</th>';
	echo '<th class="discount-header">Discount (INR)</th>';
	echo '<th class="product-tax">Basic (INR)</th>'; 
    echo '<th class="product-tax">GST (INR)</th>'; 
    echo '<th class="product-total">Total (INR)</th>';
    echo '</tr>';
    echo '</thead>';
    
    echo '<tbody>';
    
    // Loop through cart items
    foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
        $_product = $cart_item['data'];
        $quantity = $cart_item['quantity'];
        
        // Calculate prices and taxes
        $product_price = $_product->get_price();
        $line_subtotal = $cart_item['line_subtotal'];
        $line_total = $cart_item['line_total'];
        
        // Calculate GST (Tax)
        $tax_display = get_option('woocommerce_tax_display_cart');
        $line_tax_data = isset($cart_item['line_tax_data']) ? $cart_item['line_tax_data'] : array();
        
        if ('excl' === $tax_display) {
            $line_tax = isset($line_tax_data['total']) ? array_sum($line_tax_data['total']) : 0;
        } else {
            $line_tax = isset($line_tax_data['subtotal']) ? array_sum($line_tax_data['subtotal']) : 0;
        }
        
        // Calculate discount
        $has_discount = $line_subtotal > $line_total;
        $discount_amount = $has_discount ? $line_subtotal - $line_total : 0;
        
        echo '<tr class="cart-item">';
        
        // Product info (item column)
        echo '<td class="product-name">';
        echo '<div class="product-info">';
        
        // Product image
        echo '<div class="product-image">';
        echo $_product->get_image(array(80, 80));
        echo '</div>';
        
        // Product details
        echo '<div class="product-details">';
        echo '<div class="product-title">' . $_product->get_name() . '</div>';
        
        // Display SKU if available
        if ($_product->get_sku()) {
            echo '<div class="product-sku">' . $_product->get_sku() . '</div>';
        }
        
        // Display variation details
        if ($_product->is_type('variation')) {
            $variation_data = $_product->get_variation_attributes();
            foreach ($variation_data as $name => $value) {
				
             // Remove the 'attribute_' prefix from the attribute name
$taxonomy = str_replace('attribute_', '', $name);

// Get the label for the taxonomy (e.g., "Size" for 'pa_size')
$label = wc_attribute_label($taxonomy);

// Display the variation label
echo '<div class="product-variation">' . esc_html($label) . ' – ' . esc_html($value) . '</div>';
;

            }
        }
        
        echo '</div>'; // End product-details
        echo '</div>'; // End product-info
        echo '</td>';
        
        // Quantity
      echo '<td class="product-quantity">';
		// Get unit label from product meta
		$unit_label = get_post_meta($product_id, 'unit_label', true);
		// Try fallback from parent if empty
		if (!$unit_label && $_product->is_type('variation')) {
			$parent_id = $_product->get_parent_id();
			$unit_label = get_post_meta($parent_id, 'unit_label', true);
		}
		$unit_text = $unit_label ? ' ' . esc_html($unit_label) : '';

		// Get MOQ from ACF field
		$moq = 0;
		if (function_exists('get_field')) {
			$moq = intval(get_field('minimum_order_quanity', $product_id));
			// Try to get from parent if this is a variation and MOQ is not set
			if ($moq <= 0 && $_product->is_type('variation')) {
				$parent_id = $_product->get_parent_id();
				$moq = intval(get_field('minimum_order_quanity', $parent_id));
			}
		} else {
			// Fallback if ACF function doesn't exist
			$moq = intval(get_post_meta($product_id, 'minimum_order_quanity', true));
			if ($moq <= 0 && $_product->is_type('variation')) {
				$parent_id = $_product->get_parent_id();
				$moq = intval(get_post_meta($parent_id, 'minimum_order_quanity', true));
			}
		}

		// Default to 1 if MOQ is still not valid
		$moq = ($moq > 0) ? $moq : 1;

		// Display quantity and unit
		echo $quantity . $unit_text;

		// Calculate and display cases
		if ($moq > 1 && $quantity >= $moq) {
			$cases = floor($quantity / $moq);
			if ($cases > 0) {
				echo ' <span class="case-info">(' . $cases . ' case' . ($cases != 1 ? 's' : '') . ')</span>';
			}
		}

		echo '</td>';
        
		
		 // Price
        echo '<td class="product-price">';
        echo wc_price($product_price);
        echo '</td>';
		
		 echo '<td class="discount-amount">-' . wc_price($discount_amount) . '</td>';
          
		// Subtotal
        echo '<td class="product-subtotal">';
        echo wc_price($line_subtotal);
        echo '</td>';
         
		
        // GST
        echo '<td class="product-tax">';
        if ( $line_total > 0 ) {
			$tax_percentage = ($line_tax / $line_total) * 100;
			echo wc_price($line_tax) . ' (' . round($tax_percentage, 2) . '%)';
		} else {
			echo wc_price($line_tax);
		}
        echo '</td>';
         
           
        // Total
        echo '<td class="product-total">';
		
        echo wc_price($line_subtotal + $line_tax - $discount_amount);
        echo '</td>';
        
        echo '</tr>';
        
        // Show discount if applicable
       
    }
    
    echo '</tbody>';
    echo '</table>';
    echo '</div>'; // End checkout-cart-table-wrapper
    echo '</div>'; // End checkout-main-column
}

// Add custom payment summary section to checkout (30% column)
add_action('woocommerce_checkout_before_customer_details', 'add_custom_payment_summary', 15);
function add_custom_payment_summary() {
    // Get cart totals
    $cart = WC()->cart;
    
    // Get payment method if available (for payment terms)
    $available_gateways = WC()->payment_gateways->get_available_payment_gateways();
    $current_gateway = WC()->session->get('chosen_payment_method');
	$user_id = get_current_user_id();
    $payment_terms = '';
	if ($user_id > 0) {
        // Get payment terms from user meta
        $payment_terms = get_user_meta($user_id, 'billing_payment_term', true);
    }
    $payment_method_title = isset($available_gateways[$current_gateway]) ? $available_gateways[$current_gateway]->get_title() : 'Payment Terms - 30 Days credit';
    $transportation_mode = WC()->session->get('transportation_mode', 'Surface'); 
    // Output the payment summary section
    // 
    $total = $cart->get_cart_contents_total()
       + $cart->get_fee_total()
       + $cart->get_shipping_total()
       + $cart->get_taxes_total()
       - $cart->get_discount_total();
    ?>
    <div class="payment-summary-column">
        <div class="custom-payment-summary">
            <h3>Payment</h3>
            
            <div class="payment-terms">
                <span>Payment Terms - <?php echo esc_html($payment_terms); ?></span>
            </div>
            
            <div class="payment-summary-row">
                <span class="summary-label">Transportation Mode</span>
                <span class="summary-value"><?php echo esc_html($transportation_mode); ?></span>
            </div>
            
            <div class="payment-summary-row">
                <span class="summary-label">Subtotal</span>
                <span class="summary-value"><?php echo $cart->get_cart_subtotal(); ?></span>
            </div>
            
            <div class="payment-summary-row">
                <span class="summary-label">Shipping & Handling</span>
                <span class="summary-value">As Per Actual</span>
            </div>
            
            <?php if ($cart->get_discount_total() > 0) : ?>
            <div class="payment-summary-row">
                <span class="summary-label">Discount
				<span class="couponname-side"><?php
    $coupons = $cart->get_applied_coupons();
    if (!empty($coupons)) {
        echo '(' . esc_html($coupons[0]) . ')';
    }
?></span>

				</span>
                <span class="summary-value">- <?php echo wc_price($cart->get_discount_total()); ?></span>
            </div>
            <?php endif; ?>
            
            <div class="payment-summary-row">
                <span class="summary-label">Estimated Tax</span>
                <span class="summary-value"><?php echo wc_price($cart->get_total_tax()); ?></span>
            </div>
            
            <div class="payment-summary-row total-row">
                <span class="summary-label">Total</span>
                <span class="summary-value"><?php echo $cart->get_total(); ?></span>
            </div>
        </div>
        
        <div class="custom-place-order">
            <div class="terms-checkbox">
                <label>
                    <input type="checkbox" name="terms" id="terms" required> 
                    I hereby agree to the terms & conditions of Bison Life
                </label>
				
					<ol class="terms-list">
						<li><b>Payment Terms:</b> As per agreement</li>
						<li><b>Taxes:</b> GST is charged as applicable under the Goods and Services Tax Act. </li>
						<li> <b>Delivery:</b> The seller is not responsible for any delays caused due to unforeseen circumstances or third-party logistics.</li>
						<li><b>Returns & Refunds:</b> Goods once sold will not be taken back or exchanged unless 
  there is a manufacturing defect. Any claims must be made within 7 days of 
  receipt.</li>
						<li><b>Ownership of Goods:</b> Ownership of goods remains with the seller until full payment 
  is received. </li>
						<li><b>Cancellation Policy:</b> Orders once confirmed cannot be cancelled. Any exceptions are 
  at the discretion of the seller.</li>
				</ol>
					
            </div>
            
            <button type="submit" class="custom-order-button" id="place_order" name="woocommerce_checkout_place_order">
                Place Order Now
            </button>
        </div>
    </div>
    <?php

    // Close the custom layout container
    echo '</div>'; // End custom-checkout-layout
}

// Add styles for the layout
add_action('wp_head', 'add_custom_checkout_styles');
function add_custom_checkout_styles() {
    if (!is_checkout()) return;
    ?>
    <style>
        /* Custom Checkout Layout */
        .custom-checkout-layout {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 30px;
            gap: 20px;
			color: #000;
        }
        
        .checkout-main-column {
            flex: 1 1 70%;
            max-width: 70%;
        }
        
        .payment-summary-column {
            flex: 1 1 100%;
            max-width: 100%;
        }
        
        /* Cart Table Styles */
        .checkout-cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
		.e-checkout__container{
			display: block !important;
		}
        
        .checkout-cart-table th, 
        .checkout-cart-table td {
            padding: 12px 15px;
            border: 1px solid #e1e1e1;
            text-align: center;
        }
        
        .checkout-cart-table th {
            background-color: #f8f8f8;
            font-weight: 600;
        }
        
        .checkout-cart-table th.product-name,
        .checkout-cart-table td.product-name {
            text-align: left;
        }
        
        .product-info {
            display: flex;
            align-items: center;
        }
        
        .product-image {
            margin-right: 15px;
            width: 80px;
        }
        
        .product-details {
            flex: 1;
        }
        
        .product-title {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .product-sku, .product-variation {
            font-size: 13px;
            color: #666;
			text-transform: capitalize;
        }
        
        .cart-discount td {
            border-top: none;
            text-align: right;
        }
        
        .discount-label {
            color: #e03131;
            text-align: right;
            font-weight: 600;
        }
        
        .discount-amount {
            color: #e03131;
            font-weight: 600;
        }
        
        /* Payment Summary Styles */
        .custom-payment-summary {
            background-color: #f8f8f8;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        
        .custom-payment-summary h3 {
            margin-top: 0;
            margin-bottom: 10px !important;
            font-size: 18px;
            font-weight: 600;
        }
        
        .payment-terms {
            margin-bottom: 15px;
            font-weight: 600;
        }
        
        .payment-summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .total-row {
            border-top: 1px solid #ddd;
            padding-top: 10px;
            margin-top: 10px;
            font-weight: 600;
        }
        
        /* Place Order Button Styles */
        .custom-place-order {
            margin-top: 20px;
        }
        
        .terms-checkbox {
            margin-bottom: 15px;
        }
        
        .custom-order-button {
            background-color: #b62b34;
            color: white;
            padding: 12px 30px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        
        .custom-order-button:hover {
            background-color: #9e2329;
        }
        
        /* Hide the default WooCommerce elements we're replacing */
        .woocommerce-checkout-review-order-table {
            display: none;
        }
        
        #place_order:not(.custom-order-button) {
            display: none;
        }
        
        /* Responsive styles */
        @media (max-width: 992px) {
            .checkout-main-column,
            .payment-summary-column {
                flex: 1 1 100%;
                max-width: 100%;
            }
            
            .checkout-cart-table {
                display: block;
                overflow-x: auto;
            }
        }
    </style>
    <?php
}

// Ensure terms are checked before proceeding
add_action('woocommerce_checkout_process', 'check_custom_terms_checkbox');
function check_custom_terms_checkbox() {
    if (!isset($_POST['terms'])) {
        wc_add_notice('Please agree to the terms and conditions to proceed.', 'error');
    }
}
/******** Reset Password **********/
add_action('template_redirect', function() {
    if (isset($_POST['wc_reset_password'])) {
        $user_login = sanitize_text_field($_POST['user_login']);

        if (empty($user_login)) {
            wc_add_notice('Please enter a valid email address.', 'error');
        } else {
            $user_data = get_user_by('email', $user_login);
            if ($user_data) {
                WC_Shortcode_My_Account::retrieve_password();
            } else {
                wc_add_notice('No user found with this email address.', 'error');
            }
        }
    }
});


/*********Pricing**************/
// Add custom meta box to variable products for variant-specific pricing
function add_quantity_pricing_meta_box() {
    add_meta_box(
        'wc_quantity_pricing_meta_box',
        'Quantity-Based Pricing',
        'render_quantity_pricing_meta_box',
        'product',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'add_quantity_pricing_meta_box');

// Render the meta box content
function render_quantity_pricing_meta_box($post) {
    $product = wc_get_product($post->ID);
    
    // Default pricing rules template
    $default_pricing_rules = array(
        array('min' => 1, 'max' => 1439, 'price' => ''),
        array('min' => 1440, 'max' => 2800, 'price' => ''),
        array('min' => 2801, 'max' => 7200, 'price' => ''),
        array('min' => 7201, 'max' => 14400, 'price' => '')
    );
    
    wp_nonce_field('save_quantity_pricing', 'quantity_pricing_nonce');
    
    if ($product->is_type('variable')) {
        // Variable product handling
        // Get product variations
        $variations = $product->get_available_variations();
        
        // Add tabs for each variation
        echo '<div class="variation-pricing-tabs">';
        echo '<ul class="variation-tab-nav">';
        echo '<li class="active"><a href="#default-pricing">Default Pricing</a></li>';
        
        foreach ($variations as $variation) {
            $variation_id = $variation['variation_id'];
            $variation_obj = wc_get_product($variation_id);
            $attributes_text = [];
            
            foreach ($variation['attributes'] as $key => $value) {
                $taxonomy = str_replace('attribute_', '', $key);
                $term = get_term_by('slug', $value, $taxonomy);
                $attribute_name = $term ? $term->name : $value;
                $attributes_text[] = $attribute_name;
            }
            
            $variation_name = implode(', ', $attributes_text);
            echo '<li><a href="#variation-' . esc_attr($variation_id) . '">' . esc_html($variation_name) . '</a></li>';
        }
        
        echo '</ul>';
        
        // Default pricing tab content
        echo '<div class="variation-tab-content active" id="default-pricing">';
        echo '<h3>Default Pricing Rules (Applied to all variations unless overridden)</h3>';
        
        // Get existing default pricing rules
        $pricing_rules = get_post_meta($post->ID, '_quantity_pricing_rules', true);
        if (!$pricing_rules) {
            $pricing_rules = $default_pricing_rules;
        }
        
        echo '<table class="widefat pricing-table" id="default_pricing_table">';
        echo '<thead><tr>';
        echo '<th>Min Quantity</th>';
        echo '<th>Max Quantity</th>';
        echo '<th>Price per Item</th>';
        echo '<th>Actions</th>';
        echo '</tr></thead>';
        echo '<tbody>';
        
        foreach ($pricing_rules as $index => $rule) {
			
            echo '<tr>';
            echo '<td><input type="number" name="default_pricing[' . $index . '][min]" value="' . esc_attr($rule['min']) . '" /></td>';
            echo '<td><input type="number" name="default_pricing[' . $index . '][max]" value="' . esc_attr($rule['max']) . '" /></td>';
            echo '<td><input type="text" name="default_pricing[' . $index . '][price]" value="' . esc_attr(isset($rule['price']) ? $rule['price'] : '') . '" placeholder="Leave empty for default price" /></td>';
            echo '<td><button type="button" class="remove_pricing_rule button">Remove</button></td>';
            echo '</tr>';
        }
        
        echo '</tbody>';
        echo '<tfoot>';
        echo '<tr><td colspan="4"><button type="button" class="add_pricing_rule button" data-target="default_pricing_table">Add Pricing Rule</button></td></tr>';
        echo '</tfoot>';
        echo '</table>';
        echo '</div>';
        
        // Variation-specific pricing tabs
        foreach ($variations as $variation) {
            $variation_id = $variation['variation_id'];
            $variation_obj = wc_get_product($variation_id);
            echo '<div class="variation-tab-content" id="variation-' . esc_attr($variation_id) . '">';
            
            // Get attributes text for heading
            $attributes_text = [];
            foreach ($variation['attributes'] as $key => $value) {
                $taxonomy = str_replace('attribute_', '', $key);
                $term = get_term_by('slug', $value, $taxonomy);
                $attribute_name = $term ? $term->name : $value;
                $attributes_text[] = $attribute_name;
            }
            $variation_name = implode(', ', $attributes_text);
            
            echo '<h3>Pricing Rules for ' . esc_html($variation_name) . '</h3>';
            echo '<p>Regular Price: ' . wc_price($variation_obj->get_regular_price()) . '</p>';
            
            // Option to use default pricing
            $use_default = get_post_meta($variation_id, '_use_default_pricing', true);
            if ($use_default === '') {
                $use_default = 'yes'; // Default to using parent pricing
            }
            
            echo '<p><label>';
            echo '<input type="checkbox" name="use_default_pricing[' . esc_attr($variation_id) . ']" value="yes" ' . checked($use_default, 'yes', false) . ' class="use-default-pricing" data-target="variation_' . esc_attr($variation_id) . '_pricing_table">';
            echo ' Use default pricing rules for this variation</label></p>';
            
            // Variation-specific pricing rules
            $variation_pricing = get_post_meta($variation_id, '_quantity_pricing_rules', true);
            if (!$variation_pricing) {
                $variation_pricing = $default_pricing_rules;
            }
            
            $display_style = $use_default === 'yes' ? 'style="display:none;"' : '';
            
            echo '<div class="variation-specific-pricing" ' . $display_style . '>';
            echo '<table class="widefat pricing-table" id="variation_' . esc_attr($variation_id) . '_pricing_table">';
            echo '<thead><tr>';
            echo '<th>Min Quantity</th>';
            echo '<th>Max Quantity</th>';
            echo '<th>Price per Item</th>';
            echo '<th>Actions</th>';
            echo '</tr></thead>';
            echo '<tbody>';
            
            foreach ($variation_pricing as $index => $rule) {
				 
				
                $disabled = $use_default === 'yes' ? 'disabled="disabled"' : '';
                echo '<tr>';
                echo '<td><input type="number" name="variation_pricing[' . esc_attr($variation_id) . '][' . $index . '][min]" value="' . esc_attr($rule['min']) . '" ' . $disabled . ' /></td>';
                echo '<td><input type="number" name="variation_pricing[' . esc_attr($variation_id) . '][' . $index . '][max]" value="' . esc_attr($rule['max']) . '" ' . $disabled . ' /></td>';
                echo '<td><input type="text" name="variation_pricing[' . esc_attr($variation_id) . '][' . $index . '][price]" value="' . esc_attr(isset($rule['price']) ? $rule['price'] : '') . '" placeholder="Leave empty for default price" ' . $disabled . ' /></td>';
                echo '<td><button type="button" class="remove_pricing_rule button">Remove</button></td>';
                echo '</tr>';
            }
            
            echo '</tbody>';
            echo '<tfoot>';
            echo '<tr><td colspan="4"><button type="button" class="add_pricing_rule button" data-target="variation_' . esc_attr($variation_id) . '_pricing_table">Add Pricing Rule</button></td></tr>';
            echo '</tfoot>';
            echo '</table>';
            echo '</div>';
            
            echo '</div>';
        }
        
        echo '</div>'; // Close variation-pricing-tabs
        
        // Add styles for tabs
        echo '<style>
            .variation-pricing-tabs { margin-top: 15px; }
            .variation-tab-nav { display: flex; border-bottom: 1px solid #ccc; margin: 0; padding: 0; list-style: none; }
            .variation-tab-nav li { margin: 0 0 -1px 0; }
            .variation-tab-nav li a { display: block; padding: 10px 15px; text-decoration: none; border: 1px solid transparent; }
            .variation-tab-nav li.active a { border: 1px solid #ccc; border-bottom-color: #fff; background: #fff; }
            .variation-tab-content { display: none; padding: 15px; border: 1px solid #ccc; border-top: none; }
            .variation-tab-content.active { display: block; }
            .pricing-table { margin-top: 10px; }
        </style>';
        
        // Add inline JavaScript for admin panel functionality
        echo '<script type="text/javascript">
            jQuery(document).ready(function($) {
                // Tab functionality
                $(".variation-tab-nav li a").on("click", function(e) {
                    e.preventDefault();
                    
                    // Remove active class from all tabs
                    $(".variation-tab-nav li").removeClass("active");
                    $(".variation-tab-content").removeClass("active");
                    
                    // Add active class to current tab
                    $(this).parent("li").addClass("active");
                    $($(this).attr("href")).addClass("active");
                });
                
                // Add pricing rule row
                $(".add_pricing_rule").on("click", function() {
                    var target_table = $(this).data("target");
                    var $table = $("#" + target_table);
                    var row_index = $table.find("tbody tr").length;
                    var table_id = $table.attr("id");
                    var name_prefix;
                    
                    // Determine the correct name prefix based on the table ID
                    if (table_id === "default_pricing_table") {
                        name_prefix = "default_pricing";
                    } else {
                        // Extract variation ID from the table ID
                        var variation_id = table_id.replace("variation_", "").replace("_pricing_table", "");
                        name_prefix = "variation_pricing[" + variation_id + "]";
                    }
                    
                    var new_row = "<tr>" +
                        "<td><input type=\"number\" name=\"" + name_prefix + "[" + row_index + "][min]\" value=\"1\" /></td>" +
                        "<td><input type=\"number\" name=\"" + name_prefix + "[" + row_index + "][max]\" value=\"9999\" /></td>" +
                        "<td><input type=\"text\" name=\"" + name_prefix + "[" + row_index + "][price]\" value=\"\" placeholder=\"Leave empty for default price\" /></td>" +
                        "<td><button type=\"button\" class=\"remove_pricing_rule button\">Remove</button></td>" +
                        "</tr>";
                    
                    $table.find("tbody").append(new_row);
                });
                
                // Remove pricing rule row
                $(document).on("click", ".remove_pricing_rule", function() {
                    $(this).closest("tr").remove();
                });
                
                // Toggle variation-specific pricing
                $(".use-default-pricing").on("change", function() {
                    var $pricing_section = $(this).closest(".variation-tab-content").find(".variation-specific-pricing");
                    
                    if ($(this).is(":checked")) {
                        // Disable all inputs in the pricing section when using default pricing
                        $pricing_section.find("input").prop("disabled", true);
                        $pricing_section.hide();
                    } else {
                        // Enable inputs when not using default pricing
                        $pricing_section.find("input").prop("disabled", false);
                        $pricing_section.show();
                    }
                });
                
                // Initial setup - disable inputs for any checked "use default pricing"
                $(".use-default-pricing:checked").each(function() {
                    var $pricing_section = $(this).closest(".variation-tab-content").find(".variation-specific-pricing");
                    $pricing_section.find("input").prop("disabled", true);
                });
            });
        </script>';
    } else {
        // Simple product handling
        echo '<h3>Quantity-Based Pricing Rules</h3>';
        echo '<p>Set different prices based on the quantity ordered.</p>';
        
        // Get pricing rules for simple product
        $pricing_rules = get_post_meta($post->ID, '_quantity_pricing_rules', true);
        if (!$pricing_rules) {
            $pricing_rules = $default_pricing_rules;
        }
        
        echo '<div class="simple-product-pricing">';
        echo '<table class="widefat pricing-table" id="simple_pricing_table">';
        echo '<thead><tr>';
        echo '<th>Min Quantity</th>';
        echo '<th>Max Quantity</th>';
        echo '<th>Price per Item</th>';
        echo '<th>Actions</th>';
        echo '</tr></thead>';
        echo '<tbody>';
        
        foreach ($pricing_rules as $index => $rule) {
			
            echo '<tr>';
            echo '<td><input type="number" name="simple_pricing[' . $index . '][min]" value="' . esc_attr($rule['min']) . '" /></td>';
            echo '<td><input type="number" name="simple_pricing[' . $index . '][max]" value="' . esc_attr($rule['max']) . '" /></td>';
            echo '<td><input type="text" name="simple_pricing[' . $index . '][price]" value="' . esc_attr(isset($rule['price']) ? $rule['price'] : '') . '" placeholder="Leave empty for default price" /></td>';
            echo '<td><button type="button" class="remove_pricing_rule button">Remove</button></td>';
            echo '</tr>';
        }
        
        echo '</tbody>';
        echo '<tfoot>';
        echo '<tr><td colspan="4"><button type="button" class="add_pricing_rule button" data-target="simple_pricing_table">Add Pricing Rule</button></td></tr>';
        echo '</tfoot>';
        echo '</table>';
        echo '</div>';
        
        // Add JavaScript for simple product pricing
        echo '<script type="text/javascript">
            jQuery(document).ready(function($) {
                // Add pricing rule row
                $(".add_pricing_rule").on("click", function() {
                    var row_index = $("#simple_pricing_table tbody tr").length;
                    
                    var new_row = "<tr>" +
                        "<td><input type=\"number\" name=\"simple_pricing[" + row_index + "][min]\" value=\"1\" /></td>" +
                        "<td><input type=\"number\" name=\"simple_pricing[" + row_index + "][max]\" value=\"9999\" /></td>" +
                        "<td><input type=\"text\" name=\"simple_pricing[" + row_index + "][price]\" value=\"\" placeholder=\"Leave empty for default price\" /></td>" +
                        "<td><button type=\"button\" class=\"remove_pricing_rule button\">Remove</button></td>" +
                        "</tr>";
                    
                    $("#simple_pricing_table tbody").append(new_row);
                });
                
                // Remove pricing rule row
                $(document).on("click", ".remove_pricing_rule", function() {
                    $(this).closest("tr").remove();
                });
            });
        </script>';
    }
}

// Update the save function to handle both simple and variable products
function save_quantity_pricing_meta_box($post_id) {
    // Check if our nonce is set and verify it
    if (!isset($_POST['quantity_pricing_nonce']) || !wp_verify_nonce($_POST['quantity_pricing_nonce'], 'save_quantity_pricing')) {
        return;
    }
    
    // If this is an autosave, we don't want to do anything
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // Check the user's permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    $product = wc_get_product($post_id);
    
    if ($product->is_type('variable')) {
        // Save for variable product
        
        // Save the default quantity pricing rules
        if (isset($_POST['default_pricing'])) {
            $pricing_rules = array_values($_POST['default_pricing']);
            // Sort by min quantity
            usort($pricing_rules, function($a, $b) {
                return $a['min'] - $b['min'];
            });
            update_post_meta($post_id, '_quantity_pricing_rules', $pricing_rules);
        }
        
        // Save variation-specific pricing
        $variations = $product->get_children();
        
        foreach ($variations as $variation_id) {
            // Save whether to use default pricing or not
            $use_default = isset($_POST['use_default_pricing'][$variation_id]) ? 'yes' : 'no';
            update_post_meta($variation_id, '_use_default_pricing', $use_default);
            
            // Save variation-specific pricing rules if not using default
            if ($use_default === 'no' && isset($_POST['variation_pricing'][$variation_id])) {
                $variation_pricing = array_values($_POST['variation_pricing'][$variation_id]);
                
                // Sort by min quantity
                usort($variation_pricing, function($a, $b) {
                    return $a['min'] - $b['min'];
                });
                
                update_post_meta($variation_id, '_quantity_pricing_rules', $variation_pricing);
            }
        }
    } else {
        // Save for simple product
        if (isset($_POST['simple_pricing'])) {
            $pricing_rules = array_values($_POST['simple_pricing']);
            // Sort by min quantity
            usort($pricing_rules, function($a, $b) {
                return $a['min'] - $b['min'];
            });
            update_post_meta($post_id, '_quantity_pricing_rules', $pricing_rules);
        }
    }
}
add_action('save_post_product', 'save_quantity_pricing_meta_box', 10, 1);

// Get pricing rules for a product or variation
function get_product_pricing_rules($product_id, $variation_id = 0) {
    $pricing_rules = array();
    
    if ($variation_id > 0) {
        // Check if this variation uses default pricing
        $use_default = get_post_meta($variation_id, '_use_default_pricing', true);
        
        if ($use_default === 'no') {
            // Get variation-specific pricing
            $pricing_rules = get_post_meta($variation_id, '_quantity_pricing_rules', true);
        }
        
        // If no variation-specific pricing or using default, get parent pricing
        if (empty($pricing_rules) || $use_default === 'yes') {
            $pricing_rules = get_post_meta($product_id, '_quantity_pricing_rules', true);
        }
    } else {
        // For simple products or when no variation is specified
        $pricing_rules = get_post_meta($product_id, '_quantity_pricing_rules', true);
    }
    
    return $pricing_rules;
}

// Get minimum quantity for a product or variation
function get_min_quantity($product_id, $variation_id = 0) {
//     $pricing_rules = get_product_pricing_rules($product_id, $variation_id);
    
//     if (!empty($pricing_rules)) {
//         usort($pricing_rules, function($a, $b) {
//             return $a['min'] - $b['min'];
//         });
        
//         return isset($pricing_rules[0]['min']) ? intval($pricing_rules[0]['min']) : 1;
//     }
    
    return 1;
}


// Calculate adjusted price based on quantity and pricing rules
function calculate_quantity_based_price($cart_item_data, $product_id, $variation_id) {
    // Get quantity
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    // Get the product
    if ($variation_id > 0) {
        $product = wc_get_product($variation_id);
    } else {
        $product = wc_get_product($product_id);
    }
    
    if (!$product) {
        return $cart_item_data;
    }
    
    // Get pricing rules for this product/variation
    $pricing_rules = get_product_pricing_rules($product_id, $variation_id);
    
    if ($pricing_rules) {
        $regular_price = $product->get_price();
        
        // Find the right pricing rule for the quantity
        foreach ($pricing_rules as $rule) {
            if ($quantity >= $rule['min'] && $quantity <= $rule['max']) {
                // If a specific price is set for this range, use it
                if (!empty($rule['price'])) {
                    $cart_item_data['quantity_pricing'] = array(
                        'original_price' => $regular_price,
                        'final_price' => $rule['price']
                    );
                }
                break;
            }
        }
    }
    
    return $cart_item_data;
}
add_filter('woocommerce_add_cart_item_data', 'calculate_quantity_based_price', 10, 3);

// Apply the adjusted price to the cart
function apply_quantity_pricing_to_cart_item($cart_item) {
    if (isset($cart_item['quantity_pricing'])) {
        $cart_item['data']->set_price($cart_item['quantity_pricing']['final_price']);
    }
    return $cart_item;
}
add_filter('woocommerce_get_cart_item_from_session', 'apply_quantity_pricing_to_cart_item', 10, 1);

// AJAX handler to get min quantity for variations
function get_variation_min_quantity_ajax() {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $variation_id = isset($_POST['variation_id']) ? intval($_POST['variation_id']) : 0;
    
    if ($product_id && $variation_id) {
        $min_quantity = get_min_quantity($product_id, $variation_id);
        
        wp_send_json_success(array(
            'min_quantity' => $min_quantity
        ));
    }
    
    wp_send_json_error();
}
add_action('wp_ajax_get_variation_min_quantity', 'get_variation_min_quantity_ajax');
add_action('wp_ajax_nopriv_get_variation_min_quantity', 'get_variation_min_quantity_ajax');

// Add validation to ensure minimum quantity is met
function validate_minimum_quantity($passed, $product_id, $quantity) {
    // Get the product
    $product = wc_get_product($product_id);
    
    if (!$product) {
        return $passed;
    }
    
    if ($product->is_type('variation')) {
        $variation_id = $product_id;
        $product_id = $product->get_parent_id();
    } else {
        $variation_id = isset($_POST['variation_id']) ? intval($_POST['variation_id']) : 0;
    }
    
    // Get minimum quantity for this product/variation
    $min_quantity = get_min_quantity($product_id, $variation_id);
    
    // Check if the selected quantity meets the minimum requirement
    if ($quantity < $min_quantity) {
        $passed = false;
        wc_add_notice(sprintf(__('The minimum order quantity for this product is %s. Please increase the quantity.', 'woocommerce'), $min_quantity), 'error');
    }
    
    return $passed;
}
add_filter('woocommerce_add_to_cart_validation', 'validate_minimum_quantity', 10, 3);

// Add minimum quantity notice on the product page
function display_min_quantity_notice() {
    global $product;
    
    if (!$product) {
        return;
    }
    
    // Only show for variable products or simple products with quantity pricing
    if (!$product->is_type('variable') && !get_post_meta($product->get_id(), '_quantity_pricing_rules', true)) {
        return;
    }
    
    $min_quantity = get_min_quantity($product->get_id());
    
    if ($min_quantity > 1) {
        echo '<div class="woocommerce-info min-quantity-notice" style="clear: both; margin-bottom: 20px;">';
        echo sprintf(__('The minimum order quantity for this product is %s.', 'woocommerce'), '<strong>' . $min_quantity . '</strong>');
        echo '</div>';
    }
}
add_action('woocommerce_single_product_summmary', 'display_min_quantity_notice', 20);

// Modify quantity input arguments to set min attribute
function set_quantity_input_args($args, $product) {
    if (!$product) {
        return $args;
    }
    
    $product_id = $product->get_id();
    $variation_id = 0;
    
    if ($product->is_type('variation')) {
        $variation_id = $product_id;
        $product_id = $product->get_parent_id();
    }
    
    $min_quantity = get_min_quantity($product_id, $variation_id);
    
    if ($min_quantity > 1) {
        $args['min_value'] = $min_quantity;
        
        // If current value is less than min, set it to min
        if ($args['input_value'] < $min_quantity) {
            $args['input_value'] = $min_quantity;
        }
    }
    
    return $args;
}
add_filter('woocommerce_quantity_input_args', 'set_quantity_input_args', 10, 2);

// Add custom columns to WooCommerce product export
function add_quantity_pricing_export_columns($columns) {
    $columns['quantity_pricing_rules'] = 'Quantity Pricing Rules';
    $columns['min_order_quantity'] = 'Minimum Order Quantity';
    return $columns;
}
add_filter('woocommerce_product_export_column_names', 'add_quantity_pricing_export_columns');
add_filter('woocommerce_product_export_product_default_columns', 'add_quantity_pricing_export_columns');

// Add quantity pricing data to export
function add_quantity_pricing_export_data($value, $product, $column_name) {
    $product_id = $product->get_id();
    
    if ($column_name === 'quantity_pricing_rules') {
        if ($product->is_type('variable')) {
            // For variable products
            $data = array(
                'default_rules' => get_post_meta($product_id, '_quantity_pricing_rules', true)
            );
            
            // Get variation-specific rules
            $variations = $product->get_children();
            foreach ($variations as $variation_id) {
                $use_default = get_post_meta($variation_id, '_use_default_pricing', true);
                
                // Get variation attributes for identification
                $variation_obj = wc_get_product($variation_id);
                $variation_attributes = $variation_obj->get_attributes();
                $variation_name = array();
                
                foreach ($variation_attributes as $attr_name => $attr_value) {
                    $taxonomy = str_replace('attribute_', '', $attr_name);
                    $term = get_term_by('slug', $attr_value, $taxonomy);
                    $attribute_label = $term ? $term->name : $attr_value;
                    $variation_name[] = $attribute_label;
                }
                
                $data['variations'][$variation_id] = array(
                    'attributes' => implode(', ', $variation_name),
                    'use_default' => $use_default,
                    'rules' => ($use_default === 'no') ? get_post_meta($variation_id, '_quantity_pricing_rules', true) : 'default'
                );
            }
            
            return json_encode($data);
        } else {
            // For simple products
            $pricing_rules = get_post_meta($product_id, '_quantity_pricing_rules', true);
            return $pricing_rules ? json_encode($pricing_rules) : '';
        }
    }
    
    if ($column_name === 'min_order_quantity') {
        // Find minimum quantity from pricing rules
        if ($product->is_type('variable')) {
            $default_rules = get_post_meta($product_id, '_quantity_pricing_rules', true);
            $min_qty = isset($default_rules[0]['min']) ? $default_rules[0]['min'] : 1;
            
            // Check all variations for potential lower minimum quantities
            $variations = $product->get_children();
            foreach ($variations as $variation_id) {
                $use_default = get_post_meta($variation_id, '_use_default_pricing', true);
                
                if ($use_default === 'no') {
                    $variation_rules = get_post_meta($variation_id, '_quantity_pricing_rules', true);
                    if ($variation_rules && isset($variation_rules[0]['min'])) {
                        $variation_min = $variation_rules[0]['min'];
                        $min_qty = min($min_qty, $variation_min);
                    }
                }
            }
            
            return $min_qty;
        } else {
            $pricing_rules = get_post_meta($product_id, '_quantity_pricing_rules', true);
            return $pricing_rules && isset($pricing_rules[0]['min']) ? $pricing_rules[0]['min'] : 1;
        }
    }
    
    return $value;
}
add_filter('woocommerce_product_export_product_column_quantity_pricing_rules', 'add_quantity_pricing_export_data', 10, 3);
add_filter('woocommerce_product_export_product_column_min_order_quantity', 'add_quantity_pricing_export_data', 10, 3);

function add_variation_selection_to_category_page() {
    global $product;
    
    if (!$product) {
        return;
    }
    
    // 
    //  a unique ID for this product form
    $form_id = 'product-form-' . $product->get_id();
    
    // Display common product details container
    echo '<div class="category-product-details" id="' . esc_attr($form_id) . '">';
    
    echo '<h2 class="category-product-title">' . $product->get_description() . '</h2>';
    // Replace the variable product section in add_variation_selection_to_category_page function
    if ($product->is_type('variable')) {
    // VARIABLE PRODUCT HANDLING
    $unit_label = get_post_meta($product->get_id(), 'unit_label', true);

    // Determine what to show after price
    $unit_display = $unit_label ? '/' . esc_html($unit_label) : '';
    
    // Get pricing rules
    $pricing_rules = get_product_pricing_rules($product->get_id());
    
    // Get ACF minimum order quantity or use default from pricing rules
    global $product;
$acf_min_quantity = get_field('minimum_order_quanity', $product->get_id());

    $default_min_qty = $acf_min_quantity ? intval($acf_min_quantity) : get_min_quantity($product->get_id());
    
    // Get the default variation for initial price display
    $variations = $product->get_available_variations();
    $default_variation = !empty($variations) ? wc_get_product($variations[0]['variation_id']) : null;
    $default_price = $default_variation ? $default_variation->get_price() : $product->get_price();
    
    // Display price information
    if ($pricing_rules && !empty($pricing_rules)) {
        echo '<div class="category-pricing-info">';
        echo '<p class="price-title">' . get_woocommerce_currency_symbol() . ' ' . $default_price . $unit_display . '</p>';
        
        foreach ($pricing_rules as $rule) {
            $price_text = !empty($rule['price']) ? wc_price($rule['price']) : wc_price($default_price);
            echo '<p class="qty-price-row">' . esc_html($rule['min']) . ' - ' . esc_html($rule['max']) . ' ' . esc_html($unit_label) . 's — ' . $price_text . $unit_display . '</p>';
        }
        echo '</div>';
    }
    
    // Get total stock information for display
    $total_stock_html = '';
    if ($default_variation) {
        $bangalore_stock = intval(get_post_meta($default_variation->get_id(), 'bangalore_stock', true));
        $chennai_stock = intval(get_post_meta($default_variation->get_id(), 'chennai_stock', true));
        $mumbai_stock = intval(get_post_meta($default_variation->get_id(), 'mumbai_stock', true));
        $total_stock = $bangalore_stock + $chennai_stock + $mumbai_stock;
        
        if ($total_stock > 0) {
            $total_stock_html = '<div class="stock-info">In Stock: ' . $total_stock . ' Qty</div>';
        } else {
            $total_stock_html = '<div class="stock-info out-of-stock">Out of stock</div>';
        }
    }
    echo $total_stock_html;
    
    // Display minimum quantity notice
    if ($default_min_qty > 1) {
        echo '<div class="min-qty-notice">Minimum order quantity: ' . $acf_min_quantity . '</div>';
    }
    
    // Form and fields
    echo '<form class="category-variations-form" data-product_id="' . esc_attr($product->get_id()) . '" data-product_type="variable">';
    
    // Order fields table
    echo '<div class="order-fields-table">';
    
    // Qty row
    echo '<div class="order-field-row qty-row">';
    echo '<div class="field-label">Qty</div>';
    echo '<div class="field-input">';
    echo '<input type="number" name="quantity" value="' . $acf_min_quantity . '" min="' . $acf_min_quantity . '" class="qty-input" />';
    echo '</div>'; // Close field-input
    echo '</div>'; // Close order-field-row
    global $product;
$attributes = $product->get_attributes();

foreach ( $attributes as $attribute_name => $attribute ) {
    if ( $attribute->get_variation() ) {
        $label = wc_attribute_label( $attribute_name ); // Get the label like "Size", "Shoe Size"
        
        echo '<div class="order-field-row size-row">';
        echo '<div class="field-label">' . esc_html($label) . '</div>';
        echo '<div class="field-input">';
    echo '<select name="variation_id" class="variation-dropdown">';
    echo '<option value="">Select Variant</option>';
    }
}


    // Create an array to store variation data for JS
    $variation_data = array();
    
    foreach ($variations as $variation) {
        $variation_id = $variation['variation_id'];
        $variation_obj = wc_get_product($variation_id);
        
        // Get stock data for this variation
        $var_bangalore_stock = intval(get_post_meta($variation_id, 'bangalore_stock', true));
        $var_chennai_stock = intval(get_post_meta($variation_id, 'chennai_stock', true));
        $var_mumbai_stock = intval(get_post_meta($variation_id, 'mumbai_stock', true));
        $var_total_stock = $var_bangalore_stock + $var_chennai_stock + $var_mumbai_stock;
        
        // Get variation-specific ACF minimum order quantity if it exists
        $var_acf_min_qty = get_field('minimum_order_quantity', $variation_id);
        $var_min_qty = $var_acf_min_qty;
        
        $attributes_text = [];
        foreach ($variation['attributes'] as $key => $value) {
            $taxonomy = str_replace('attribute_', '', $key);
            $term = get_term_by('slug', $value, $taxonomy);
            $attribute_name = $term ? $term->name : $value;
            $attributes_text[] = $attribute_name;
        }
        
        $variation_text = implode(', ', $attributes_text);
        
        // Add stock info to variation text if stock is low
        if ($var_total_stock <= 5 && $var_total_stock > 0) {
            $variation_text .= ' (Only ' . $var_total_stock . ' left)';
        } elseif ($var_total_stock <= 0) {
            $variation_text .= ' (Out of stock)';
        }
        
        echo '<option value="' . esc_attr($variation_id) . '" data-stock="' . esc_attr($var_total_stock) . '">' . esc_html($variation_text) . '</option>';
        
        // Get variation-specific pricing rules
        $variation_pricing_rules = get_product_pricing_rules($product->get_id(), $variation_id);
        
        // Store variation data for JS
        $variation_data[$variation_id] = array(
            'regular_price' => $variation_obj->get_regular_price(),
            'sale_price' => $variation_obj->get_sale_price(),
            'price' => $variation_obj->get_price(),
            'formatted_price' => wc_price($variation_obj->get_price()),
            'pricing_rules' => $variation_pricing_rules,
            'bangalore_stock' => $var_bangalore_stock,
            'chennai_stock' => $var_chennai_stock,
            'mumbai_stock' => $var_mumbai_stock,
            'total_stock' => $var_total_stock,
            'min_quantity' => $var_min_qty
        );
    }
    
    echo '</select>';
    echo '</div>'; // Close field-input
    echo '</div>'; // Close order-field-row
    
    echo '</div>'; // Close order-fields-table
    
    // Add to cart button
    echo '<div class="add-to-cart-container">';
    echo '<button type="button" class="category-add-to-cart-button">Add to Cart</button>';
    echo '</div>';
    
    // Add hidden field with variation data
    echo '<input type="hidden" class="variation-data" value="' . esc_attr(json_encode($variation_data)) . '" />';
    echo '<input type="hidden" class="default-min-qty" value="' . esc_attr($default_min_qty) . '" />';
    
    echo '</form>';
    
    // Add Javascript for stock validation and min quantity - SCOPED TO THIS PRODUCT
    ?>
    <script type="text/javascript">
		
   jQuery(document).ready(function($) {
	   (function() {
    var originalAlert = window.alert;
    window.alert = function(message) {
        console.log('Alert called with message:', message);
        console.trace(); // This will show the call stack
        originalAlert.apply(window, arguments);
    };
})();
    // Use the product-specific container to scope all selectors
    var $container = $('#<?php echo esc_js($form_id); ?>');
    var defaultMinQty = parseInt($container.find('.default-min-qty').val());
    
    // Handle variation selection
    $container.find('.variation-dropdown').on('change', function() {
	
        var variationId = $(this).val();
        if (!variationId) return;
        
        var $form = $(this).closest('form');
        var variationData = JSON.parse($form.find('.variation-data').val());
        var selectedVariation = variationData[variationId];
        
        if (selectedVariation) {
            var maxStock = selectedVariation.total_stock;
            var minQty = defaultMinQty;
            var $qtyInput = $form.find('.qty-input');
            var currentQty = parseInt($qtyInput.val());
            
            // Set min, max and step attributes
            $qtyInput.attr({
                'min': minQty,
                'max': maxStock,
                'step': 2 // Set step to min quantity for increment/decrement
            });
            
            // Update minimum quantity notice
            if (minQty > 1) {
                if ($container.find('.min-qty-notice').length) {
                    $container.find('.min-qty-notice').html('Minimum order quantity: ' + minQty).hide();
                } else {
                    $container.find('.stock-info').after('<div class="min-qty-notice">Minimum order quantity: ' + minQty + '</div>');
                }
            } else {
                $container.find('.min-qty-notice').hide();
            }
            
            // Update stock display
            if (maxStock > 0) {
                $container.find('.stock-info').html('In Stock: ' + maxStock + ' Qty').removeClass('out-of-stock');
            } else {
                $container.find('.stock-info').html('Out of stock').addClass('out-of-stock');
                // Reset quantity to 0 if out of stock
                $qtyInput.val(0);
            }
            
            // Disable add to cart if no stock
            if (maxStock <= 0) {
                $form.find('.category-add-to-cart-button').prop('disabled', true).addClass('disabled');
            } else {
                $form.find('.category-add-to-cart-button').prop('disabled', false).removeClass('disabled');
                
                // Ensure we have a valid number
                if (isNaN(currentQty) || currentQty < 0) {
                    currentQty = minQty;
                }
                
                // Adjust quantity to be at minimum if less than min
                if (currentQty < minQty) {
                    $qtyInput.val(minQty);
                } 
                // Adjust to nearest multiple of minQty
                else if (currentQty % minQty !== 0) {
                    // Round to nearest step - this works for both increasing and decreasing
                    var remainder = currentQty % minQty;
                    
                    // If closer to previous step, go down; if closer to next step, go up
                    var newQty;
                    if (remainder < minQty / 2) {
                        // Closer to previous step
                        newQty = currentQty - remainder;
                    } else {
                        // Closer to next step
                        newQty = currentQty + (minQty - remainder);
                    }
                    
                    // Ensure we don't go below minimum
                    if (newQty < minQty) {
                        newQty = minQty;
                    }
                    
                    // Make sure it doesn't exceed max stock
                    if (newQty > maxStock) {
                        newQty = Math.floor(maxStock / minQty) * minQty;
                        if (newQty < minQty) newQty = minQty;
                    }
                    $qtyInput.val(newQty);
                }
                // Cap at max stock
                else if (currentQty > maxStock) {
                    var newQty = Math.floor(maxStock / minQty) * minQty;
                    if (newQty < minQty) newQty = minQty;
                    $qtyInput.val(newQty);
                }
            }
        }
    });
    
	   // Add this code to automatically select the first variant
$container.find('.variation-dropdown').each(function() {
    var $dropdown = $(this);
    
    // Check if there's already a selected option (from admin panel)
    var selectedOption = $dropdown.find('option:selected');
    
    // If no option is selected, or the selected option has no value
    if (!selectedOption.length || !selectedOption.val()) {
        // Find the first option with a value
        var firstOption = $dropdown.find('option[value!=""]:first');
        
        if (firstOption.length) {
            // Select the first option and trigger the change event
            firstOption.prop('selected', true);
            $dropdown.trigger('change');
        }
    } else {
        // If there's already a selected option, just trigger the change event
        $dropdown.trigger('change');
    }
});
	   
    // Quantity input validation
    // Debounce function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func.apply(this, args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Create debounced validation function
var validateQuantity = debounce(function($input) {
    var $form = $input.closest('form');
    var $variationDropdown = $form.find('.variation-dropdown');
    var variationId = $variationDropdown.val();
    console.log(variationId);
    if (!variationId) return;
    
    var variationData = JSON.parse($form.find('.variation-data').val());
    console.log(variationData);
    var selectedVariation = variationData[variationId];
    
    if (selectedVariation) {
        var maxStock = selectedVariation.total_stock;
        var minQty = defaultMinQty;
        var currentQty = parseInt($input.val());
        console.log(minQty);
        
        // Ensure we have a valid number
        if (isNaN(currentQty) || currentQty < 0) {
            currentQty = minQty;
            $input.val(minQty);
            return;
        }
        
        // For both increment and decrement, ensure we're on a valid step
        if (currentQty % minQty !== 0) {
            // Round to nearest step - this works for both increasing and decreasing
            var remainder = currentQty % minQty;
            
            // If closer to previous step, go down; if closer to next step, go up
            var newQty;
            if (remainder < minQty / 2) {
                // Closer to previous step
                newQty = currentQty - remainder;
            } else {
                // Closer to next step
                newQty = currentQty + (minQty - remainder);
            }
            
            // Ensure we don't go below minimum
            if (newQty < minQty) {
                newQty = minQty;
            }
            
            // Ensure we don't exceed maximum
            if (newQty > maxStock) {
                newQty = Math.floor(maxStock / minQty) * minQty;
                if (newQty < minQty) newQty = minQty;
            }
            
            $input.val(newQty);
            currentQty = newQty;
        }
        
        // Additional validation for minimum
        if (currentQty < minQty && maxStock > 0) {
            $input.val(minQty);
            $container.find('.min-qty-notice')
                .html('The minimum order quantity for this product is ' + minQty)
                .addClass('highlighted')
                .show();
                
            setTimeout(function() {
                $container.find('.min-qty-notice').removeClass('highlighted');
            }, 2000);
        }
        
        // Additional validation for maximum
        if (currentQty > maxStock) {
            var newQty = Math.floor(maxStock / minQty) * minQty;
            if (newQty < minQty) newQty = minQty;
            $input.val(newQty);
            $container.find('.stock-info')
                .html('Only ' + maxStock + ' Qty in stock (adjusted to ' + newQty + ')')
                .addClass('highlighted')
                .show();
                
            setTimeout(function() {
                $container.find('.stock-info').removeClass('highlighted');
            }, 2000);
        }
    }
}, 500); // Wait 500ms after user stops typing

// Immediate validation function (for buttons and blur)
function validateImmediately($input) {
    validateQuantity.cancel && validateQuantity.cancel(); // Cancel pending validation if exists
    validateQuantity($input); // Run immediately
}

// Bind events for quantity input
$container.find('.qty-input').on('input', function() {
    validateQuantity($(this));
});

// For blur and button clicks, validate immediately
$container.find('.qty-input').on('blur', function() {
    validateImmediately($(this));
});

// For change events (from increment/decrement buttons)
$container.find('.qty-input').on('change', function() {
    if ($(this).data('trigger-immediate')) {
        validateImmediately($(this));
        $(this).removeData('trigger-immediate');
    }
});

// Add custom increment/decrement buttons
$container.find('.qty-input').after(
    '<div class="quantity-controls">' +
   '<button type="button" class="qty-increase">+</button>' +    
'<button type="button" class="qty-decrease">-</button>' +
 
    '</div>'
);

// Handle custom decrement button
$container.find('.qty-decrease').on('click', function() {
    var $qtyInput = $(this).closest('.field-input').find('.qty-input');
    var currentQty = parseInt($qtyInput.val());
    var minQty = parseInt($qtyInput.attr('min')) || defaultMinQty;
    
    // Calculate the new quantity (decrease by one step)
    var newQty = currentQty - minQty;
    
    // Ensure we don't go below minimum
    if (newQty < minQty) {
        newQty = minQty;
    }
    
    $qtyInput.val(newQty).data('trigger-immediate', true).trigger('change');
});

// Handle custom increment button
$container.find('.qty-increase').on('click', function() {
    var $qtyInput = $(this).closest('.field-input').find('.qty-input');
    var currentQty = parseInt($qtyInput.val());
    var minQty = parseInt($qtyInput.attr('min')) || defaultMinQty;
    var maxQty = parseInt($qtyInput.attr('max'));
    
    // Calculate the new quantity (increase by one step)
    var newQty = currentQty + minQty;
    
    // Ensure we don't exceed maximum
    if (newQty > maxQty) {
        var validQty = Math.floor(maxQty / minQty) * minQty;
        if (validQty < minQty) validQty = minQty;
        newQty = validQty;
    }
    
    $qtyInput.val(newQty).data('trigger-immediate', true).trigger('change');
});
    
    // Handle Add to Cart button
$container.find('.category-add-to-cart-button').on('click', function() {
    var $form = $(this).closest('form');
    var $variationDropdown = $form.find('.variation-dropdown');
    var variationId = $variationDropdown.val();
    var $button = $(this);
    
    if (!variationId) {
        alert('Please select a variation');
        return;
    }
    
    var variationData = JSON.parse($form.find('.variation-data').val());
    var selectedVariation = variationData[variationId];
    var quantity = parseInt($form.find('.qty-input').val());
    
    if (selectedVariation) {
        var maxStock = selectedVariation.total_stock;
        var minQty = selectedVariation.min_quantity || defaultMinQty;
        
        // Calculate maximum valid quantity
        var maxValidQty = Math.floor(maxStock / minQty) * minQty;
        
        // Basic validation
        if (quantity < minQty) {
            alert('The minimum order quantity for this product is ' + minQty);
            $form.find('.qty-input').val(minQty);
            return;
        }
        
        if (quantity % minQty !== 0) {
            var newQty = Math.ceil(quantity / minQty) * minQty;
            if (newQty > maxValidQty) {
                newQty = maxValidQty;
            }
            alert('Quantity adjusted to ' + newQty + ' (multiples of ' + minQty + ')');
            $form.find('.qty-input').val(newQty);
            quantity = newQty;
        }
        
        if (quantity > maxValidQty) {
            alert('Maximum allowed quantity is ' + maxValidQty);
            $form.find('.qty-input').val(maxValidQty);
            return;
        }
        
        // Proceed with adding to cart
        var data = {
            action: 'category_add_to_cart',
            product_id: $form.data('product_id'),
            variation_id: variationId,
            quantity: quantity
        };
        
        $button.prop('disabled', true).text('Adding...');
        
        $.ajax({
            type: 'POST',
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            data: data,
            dataType: 'json',
            success: function(response) {
                // Check if debug exists before trying to access it
                if (response.debug) {
                    console.log('=== Cart Debug Info ===');
                    // ... debug logging code ...
                }
                
                if (response.success === true) {
                    $button.text('Added!');
                    
                    // Update cart fragments
                    if (response.fragments) {
                        $.each(response.fragments, function(key, value) {
                            $(key).replaceWith(value);
                        });
                    }
                    
                    // Trigger WooCommerce cart update
                    $(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $button]);
                    
                    setTimeout(function() {
                        $button.prop('disabled', false).text('Add to Cart');
                    }, 2000);
                }
               else if (response.success === false) {
    console.error('Add to cart failed:', response);
    
    // Specifically handle the response structure you're getting
    var errorMessage = '';
    
    if (response.data && response.data.message) {
        errorMessage = response.data.message;
    } else {
        errorMessage = 'Error adding to cart. Please try again.';
    }
    
    // Create WooCommerce-style error notice
   var $errorContainer = $form.find('.woocommerce-error');
if ($errorContainer.length === 0) {
    $errorContainer = $('<div class="woocommerce-error ccategory" role="alert"></div>');
    $form.find('.add-to-cart-container').before($errorContainer);
}
    
    // Display the error message
    $errorContainer.html('<ul><li>' + errorMessage + '</li></ul>').show();
    
    // Scroll to the error message
    $('html, body').animate({
        scrollTop: $errorContainer.offset().top - 100
    }, 500);
    
    // Optionally, hide the error message after a few seconds
    setTimeout(function() {
        $errorContainer.fadeOut();
    }, 7000); // Hide after 7 seconds
    
    $button.prop('disabled', false).text('Add to Cart');
}
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', {
                    status: status,
                    error: error,
                    response: xhr.responseText
                });
                
                alert('Error occurred. Please try again.');
                $button.prop('disabled', false).text('Add to Cart');
            }
        });
    }
});
   
});
    </script>
    <?php
} else {
        // SIMPLE PRODUCT HANDLING
        
        // Get stock information for simple product
        $bangalore_stock = intval(get_post_meta($product->get_id(), 'bangalore_stock', true));
        $chennai_stock = intval(get_post_meta($product->get_id(), 'chennai_stock', true));
        $total_stock = $bangalore_stock + $chennai_stock;
        
        // Get pricing rules for simple product
        $pricing_rules = get_product_pricing_rules($product->get_id());
        
        // Display price information if available
        if ($pricing_rules && !empty($pricing_rules)) {
            echo '<div class="category-pricing-info">';
            echo '<p class="price-title">' . get_woocommerce_currency_symbol() . ' ' . $product->get_price() . '/Item</p>';
            
            foreach ($pricing_rules as $rule) {
                $price_text = !empty($rule['price']) ? wc_price($rule['price']) : wc_price($product->get_price());
                echo '<p class="qty-price-row">' . esc_html($rule['min']) . ' - ' . esc_html($rule['max']) . ' Items — ' . $price_text . '/Item</p>';
            }
            echo '</div>';
        } else {
            // Just show the regular price if no quantity pricing
            echo '<div class="category-pricing-info">';
            echo '<p class="price-title">' . $product->get_price_html() . '</p>';
            echo '</div>';
        }
        
        // Display stock information
        if ($total_stock > 0) {
            echo '<div class="stock-info">Available: ' . $total_stock . '</div>';
        } else {
            echo '<div class="stock-info out-of-stock">Out of stock</div>';
        }
        
        // Order fields table
        echo '<div class="order-fields-table">';
        
        // Qty row
        echo '<div class="order-field-row qty-row">';
        echo '<div class="field-label">Qty</div>';
        echo '<div class="field-input">';
        echo '<form class="category-variations-form" data-product_id="' . esc_attr($product->get_id()) . '" data-product_type="simple">';
        echo '<input type="number" name="quantity" value="1" min="1" max="' . esc_attr($total_stock) . '" class="qty-input" ' . ($total_stock <= 0 ? 'disabled' : '') . '/>';
        echo '</div>'; // Close field-input
        echo '</div>'; // Close order-field-row
        
        // Add to cart button
        echo '<div class="add-to-cart-container">';
        echo '<button type="button" class="category-add-to-cart-button" ' . ($total_stock <= 0 ? 'disabled' : '') . '>Add to Cart</button>';
        
        // Add hidden stock data
        echo '<input type="hidden" class="stock-data" value="' . esc_attr($total_stock) . '" />';
        
        echo '</div>';
        
        echo '</form>';
        echo '</div>'; // Close order-fields-table
        
        // Add Javascript for simple product stock validation - SCOPED TO THIS PRODUCT
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            // Use the product-specific container to scope all selectors
            var $container = $('#<?php echo esc_js($form_id); ?>');
            var $form = $container.find('.category-variations-form');
            var maxStock = parseInt($form.find('.stock-data').val());
            
            // Quantity validation
            $form.find('.qty-input').on('change', function() {
                var currentQty = parseInt($(this).val());
                
                // Cap quantity at max stock
                if (currentQty > maxStock) {
                    $(this).val(maxStock);
                    alert('Maximum available quantity is ' + maxStock);
                }
                
                // Ensure minimum is 1
                if (currentQty < 1 && maxStock > 0) {
                    $(this).val(1);
                }
            });
            
            // Handle Add to Cart button
            $form.find('.category-add-to-cart-button').on('click', function() {
                var quantity = parseInt($form.find('.qty-input').val());
                
                // Final check before adding to cart
                if (quantity > maxStock) {
                    alert('Sorry, only ' + maxStock + ' units available');
                    $form.find('.qty-input').val(maxStock);
                    return;
                }
                
                if (quantity <= 0 || maxStock <= 0) {
                    alert('Item is out of stock');
                    return;
                }
                
                // Proceed with adding to cart
                // Your existing cart add code here
            });
        });
        </script>
        <?php
    }
    
    echo '</div>'; // Close category-product-details
}
add_action('wp_ajax_category_add_to_cart', 'handle_category_add_to_cart');
add_action('wp_ajax_nopriv_category_add_to_cart', 'handle_category_add_to_cart');

function handle_category_add_to_cart() {
    try {
        // Basic validation
        $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
        $variation_id = isset($_POST['variation_id']) ? intval($_POST['variation_id']) : 0;
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;
        
        if (!$product_id || $quantity <= 0) {
            wp_send_json_error(array('message' => 'Invalid product or quantity.'));
            return;
        }
        
        // Check if WooCommerce is active
        if (!class_exists('WooCommerce')) {
            wp_send_json_error(array('message' => 'WooCommerce is not active'));
            return;
        }
        
        // Initialize WooCommerce cart if needed
        if (WC()->cart === null) {
            WC()->session = new WC_Session_Handler();
            WC()->session->init();
            WC()->cart = new WC_Cart();
            WC()->customer = new WC_Customer(get_current_user_id(), true);
        }
        
        // Get product object
        $product = wc_get_product($product_id);
        if (!$product) {
            wp_send_json_error(array('message' => 'Product not found'));
            return;
        }
        
        // Get minimum order quantity from ACF or default
       
$min_quantity = get_field('minimum_order_quanity', $product->get_id());

        
        // Check if this product/variation is already in cart
        $cart_item_key = null;
        $cart_quantity = 0;
        
        foreach (WC()->cart->get_cart() as $key => $cart_item) {
            if ($variation_id > 0) {
                if ($cart_item['variation_id'] == $variation_id) {
                    $cart_item_key = $key;
                    $cart_quantity = $cart_item['quantity'];
                    break;
                }
            } else {
                if ($cart_item['product_id'] == $product_id && empty($cart_item['variation_id'])) {
                    $cart_item_key = $key;
                    $cart_quantity = $cart_item['quantity'];
                    break;
                }
            }
        }
        
        // Get total stock
        if ($variation_id > 0) {
            $bangalore_stock = intval(get_post_meta($variation_id, 'bangalore_stock', true));
            $chennai_stock = intval(get_post_meta($variation_id, 'chennai_stock', true));
            $mumbai_stock = intval(get_post_meta($variation_id, 'mumbai_stock', true));
            $total_stock = $bangalore_stock + $chennai_stock + $mumbai_stock;
        } else {
            $bangalore_stock = intval(get_post_meta($product_id, 'bangalore_stock', true));
            $chennai_stock = intval(get_post_meta($product_id, 'chennai_stock', true));
            $mumbai_stock = intval(get_post_meta($product_id, 'mumbai_stock', true));
            $total_stock = $bangalore_stock + $chennai_stock + $mumbai_stock;
        }
        
        // Calculate the maximum valid quantity based on stock and min_quantity
        $max_valid_quantity = floor($total_stock / $min_quantity) * $min_quantity;
        
        // Ensure quantity is a multiple of min_quantity
        if ($quantity % $min_quantity !== 0) {
            $quantity = ceil($quantity / $min_quantity) * $min_quantity;
        }
        
        // Check if we can add this quantity
        $new_total_quantity = $cart_quantity + $quantity;
        
        // Debug info for console
        $debug_info = array(
            'max_valid_quantity' => $max_valid_quantity,
            'new_total_quantity' => $new_total_quantity,
            'cart_quantity' => $cart_quantity,
            'adding_quantity' => $quantity,
            'min_quantity' => $min_quantity,
            'total_stock' => $total_stock
        );
        
        // If the new total would exceed the maximum valid quantity
        if ($new_total_quantity >= $max_valid_quantity) {
            // Calculate the remaining quantity we can add
            $remaining = $max_valid_quantity - $cart_quantity;
            
            // Add remaining to debug info
            $debug_info['remaining'] = $remaining;
            
            // If remaining is less than min_quantity or not a multiple of min_quantity, we can't add more
            if ($remaining < $min_quantity || ($remaining % $min_quantity !== 0)) {
                wp_send_json_error(array(
                    'message' => sprintf(
                        'You already have %d in your cart. The maximum allowed is %d.',
                        $cart_quantity,
                        $max_valid_quantity,
                        $min_quantity
                    ),
                    'debug' => $debug_info
                ));
                return;
            }
            
            // This code should not be reached if checks above work properly
            // But keeping it as a safeguard
            $quantity = $remaining;
            $new_total_quantity = $cart_quantity + $quantity;
            
            // Update debug info
            $debug_info['adjusted_quantity'] = $quantity;
            $debug_info['adjusted_new_total_quantity'] = $new_total_quantity;
            
            $adjusted_message = sprintf(
                'Quantity adjusted to %d. Maximum allowed is %d (total in cart: %d).',
                $quantity,
                $max_valid_quantity,
                $new_total_quantity
            );
        }
        
        // Clear previous notices
        wc_clear_notices();
        
        // If item already exists in cart, update quantity
        if ($cart_item_key) {
            $updated = WC()->cart->set_quantity($cart_item_key, $new_total_quantity, true);
            $added = $updated;
        } else {
            // Add to cart as new item
            if ($variation_id > 0) {
                // Get variation attributes
                $variation = wc_get_product($variation_id);
                if (!$variation) {
                    wp_send_json_error(array('message' => 'Variation not found'));
                    return;
                }
                
                $variation_attributes = array();
                foreach ($variation->get_variation_attributes() as $attribute_name => $attribute_value) {
                    $variation_attributes['attribute_' . $attribute_name] = $attribute_value;
                }
                
                // Add variable product to cart
                $added = WC()->cart->add_to_cart($product_id, $quantity, $variation_id, $variation_attributes);
            } else {
                // Add simple product to cart
                $added = WC()->cart->add_to_cart($product_id, $quantity);
            }
        }
        
        if ($added) {
            // Recalculate cart prices to apply quantity-based pricing
            WC()->cart->calculate_totals();
            
            // Get cart fragments
            $data = array(
                'success' => true,
                'fragments' => apply_filters('woocommerce_add_to_cart_fragments', array(
                    'div.widget_shopping_cart_content' => '<div class="widget_shopping_cart_content">' . wc_get_template_html('cart/mini-cart.php') . '</div>'
                )),
                'cart_hash' => WC()->cart->get_cart_hash(),
                'message' => isset($adjusted_message) ? $adjusted_message : ($cart_item_key ? 'Quantity updated in cart' : 'Product added to cart'),
                'adjusted_quantity' => $quantity,
                'new_total_quantity' => $new_total_quantity,
                'debug' => $debug_info
            );
            
            wp_send_json($data);
        } else {
            $notices = wc_get_notices('error');
            $error_message = !empty($notices) ? strip_tags(implode(', ', $notices)) : 'Failed to add product to cart';
            wp_send_json_error(array(
                'message' => $error_message,
                'debug' => $debug_info
            ));
        }
        
    } catch (Exception $e) {
        wp_send_json_error(array('message' => 'Error: ' . $e->getMessage()));
    }
}

// Update cart price when quantity changes to apply quantity-based pricing
function update_cart_price_for_quantity_pricing($cart) {
    if (is_admin() && !defined('DOING_AJAX')) {
        return;
    }

    // Avoid infinite loops
    if (did_action('woocommerce_before_calculate_totals') >= 2) {
        return;
    }

    foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
        $product_id = $cart_item['product_id'];
        $variation_id = isset($cart_item['variation_id']) ? $cart_item['variation_id'] : 0;
        $quantity = $cart_item['quantity'];
        
        // Get product
        if ($variation_id > 0) {
            $product = wc_get_product($variation_id);
        } else {
            $product = wc_get_product($product_id);
        }
        
        if (!$product) {
            continue;
        }
        
        // Get pricing rules
        $pricing_rules = get_product_pricing_rules($product_id, $variation_id);
        
        if ($pricing_rules) {
            $regular_price = $product->get_regular_price();
            $new_price = $regular_price;
            
            // Find the right pricing rule for the quantity
            foreach ($pricing_rules as $rule) {
                if ($quantity >= $rule['min'] && $quantity <= $rule['max']) {
                    // If a specific price is set for this range, use it
                    if (!empty($rule['price'])) {
                        $new_price = $rule['price'];
                    }
                    break;
                }
            }
            
            // Set the price for this cart item
            $cart_item['data']->set_price($new_price);
        }
    }
}
add_action('woocommerce_before_calculate_totals', 'update_cart_price_for_quantity_pricing', 10, 1);

// Ensure quantity-based pricing is applied when cart is loaded
function apply_quantity_pricing_on_cart_loaded($cart_item_data, $cart_item_session_data, $cart_item_key) {
    $product_id = $cart_item_session_data['product_id'];
    $variation_id = isset($cart_item_session_data['variation_id']) ? $cart_item_session_data['variation_id'] : 0;
    $quantity = $cart_item_session_data['quantity'];
    
    // Get product
    if ($variation_id > 0) {
        $product = wc_get_product($variation_id);
    } else {
        $product = wc_get_product($product_id);
    }
    
    if (!$product) {
        return $cart_item_data;
    }
    
    // Get pricing rules
    $pricing_rules = get_product_pricing_rules($product_id, $variation_id);
    
    if ($pricing_rules) {
        $regular_price = $product->get_regular_price();
        
        // Find the right pricing rule for the quantity
        foreach ($pricing_rules as $rule) {
            if ($quantity >= $rule['min'] && $quantity <= $rule['max']) {
                // If a specific price is set for this range, use it
                if (!empty($rule['price'])) {
                    $cart_item_data['quantity_pricing'] = array(
                        'original_price' => $regular_price,
                        'final_price' => $rule['price']
                    );
                }
                break;
            }
        }
    }
    
    return $cart_item_data;
}
add_filter('woocommerce_get_cart_item_from_session', 'apply_quantity_pricing_on_cart_loaded', 10, 3);
// Apply custom price to cart items when set
add_action('woocommerce_before_calculate_totals', 'apply_custom_price_to_cart_item', 10, 1);

function apply_custom_price_to_cart_item($cart) {
    // Avoid infinite loops
    if (is_admin() && !defined('DOING_AJAX')) {
        return;
    }
    
    // Already calculated
    if (did_action('woocommerce_before_calculate_totals') >= 2) {
        return;
    }
    
    // Loop through cart items
    foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
        if (isset($cart_item['custom_price'])) {
            // Set the custom price
            $cart_item['data']->set_price($cart_item['custom_price']);
        }
    }
}

// Remove regular add to cart button on category page
remove_action('woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10);
// Add our custom implementation
add_action('woocommerce_after_shop_loop_item', 'add_variation_selection_to_category_page', 10);

// Add custom AJAX handler for adding to cart



// Add necessary script variables to footer
function add_variations_script_variables() {
    ?>
    <script type="text/javascript">
    /* Variables for category variations script */
    var category_variations_params = {
        ajax_url: '<?php echo admin_url('admin-ajax.php'); ?>',
        wc_ajax_url: '<?php echo WC_AJAX::get_endpoint('%%endpoint%%'); ?>',
        nonce: '<?php echo wp_create_nonce('add-to-cart'); ?>',
        currency_symbol: '<?php echo get_woocommerce_currency_symbol(); ?>'
    };
    </script>
    <?php
}
add_action('wp_footer', 'add_variations_script_variables', 5);
// Add CSS for styling
function add_category_variation_styles() {
    ?>
    <style type="text/css">
        /* Main container */
        .category-product-details {
           text-align: center;
    width: 100%;
        }
        
        /* Product title */
        .category-product-title {
                font-size: 14px;
    font-weight: 400;
    margin-bottom: 5px;
    text-align: center;
    margin-top: -7px;
        }
        
        /* Model number styling */
        .product-model-number {
            font-size: 16px;
            color: #333;
            text-align: center;
            margin-bottom: 15px;
        }
        
        /* Pricing info */
        .category-pricing-info {
            margin-bottom: 0px;
            padding-bottom: 15px;
        }
        
        .price-title {
          font-weight: bold;
			color: #c1272d;
			font-size: 18px;
			margin-bottom: 15px;
			text-align: center;
			margin-top: -2px;
        }
        
        .qty-price-row {
            margin: 5px 0;
            color: #333;
            text-align: center;
            font-size: 14px;
        }
        
        /* Order fields table */
        .order-fields-table {
            width: 100%;
            margin-bottom: 15px;
        }
        
        .order-field-row {
            display: flex;
            margin-bottom: 10px;
            border: 1px solid #e0e0e0;
        }
        
        .field-label {
            flex: 0 0 30%;
            background: #f5f5f5;
            padding: 10px;
            font-weight: bold;
            border-right: 1px solid #e0e0e0;
            display: flex;
			text-transform: capitalize;
            align-items: center;
        }
        
        .field-input {
            flex: 0 0 70%;
            padding: 5px;
        }
        
        /* Form inputs */
        .qty-input,
        .variation-dropdown {
            width: 100%;
            padding: 8px;
            border: none;
            background: white;
        }
        
       /* Add to cart button */
        .add-to-cart-container {
            text-align: center;
            margin-top: 15px;
        }
        
        .category-add-to-cart-button {
            width: 100%;
            padding: 12px;
            background-color: #c1272d;
            color: white;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            text-transform: uppercase;
            font-size: 16px;
        }
        
        .category-add-to-cart-button:hover {
            background-color: #a61f24;
        }
        
        /* Visual feedback */
/*         .add-to-cart-success {
            background-color: #4CAF50 !important;
            transition: background-color 0.5s;
        } */
    </style>
    <?php
}
add_action('wp_head', 'add_category_variation_styles');


function custom_woocommerce_products_shortcode($atts) {
    $atts = shortcode_atts(
        array(
            'limit'    => 12, // Products per page
            'columns'  => 4,
            'category' => '',
            'paged'    => max(1, get_query_var('paged')),
        ), 
        $atts
    );

    $query_args = array(
        'post_type'      => 'product',
        'posts_per_page' => intval($atts['limit']),
        'paged'          => $atts['paged'],
        'tax_query'      => array(
            array(
                'taxonomy' => 'product_cat',
                'field'    => 'slug',
                'terms'    => explode(',', $atts['category']),
            ),
        ),
    );

    $products = new WP_Query($query_args);
    ob_start();

    if ($products->have_posts()) {
        echo '<div class="woocommerce columns-' . esc_attr($atts['columns']) . '">';
        woocommerce_product_loop_start();

        while ($products->have_posts()) {
            $products->the_post();
            wc_get_template_part('content', 'product');
        }

        woocommerce_product_loop_end();
        echo '</div>';

        // Add pagination
        echo '<div class="woocommerce-pagination">';
        echo paginate_links(array(
            'total'   => $products->max_num_pages,
            'current' => $atts['paged'],
        ));
        echo '</div>';
    }

    wp_reset_postdata();
    return ob_get_clean();
}

add_shortcode('custom_products', 'custom_woocommerce_products_shortcode');


// Register custom Elementor widget
function register_quantity_pricing_widget() {
    class Elementor_Quantity_Pricing_Widget extends \Elementor\Widget_Base {
        public function get_name() {
            return 'quantity_pricing';
        }

        public function get_title() {
            return 'Quantity-Based Pricing';
        }

        public function get_icon() {
            return 'eicon-price-table';
        }

        public function get_categories() {
            return ['basic'];
        }

        protected function _register_controls() {
            $this->start_controls_section(
                'content_section',
                [
                    'label' => 'Content',
                    'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
                ]
            );

            $this->add_control(
                'title',
                [
                    'label' => 'Title',
                    'type' => \Elementor\Controls_Manager::TEXT,
                    'default' => 'Quantity-Based Pricing',
                ]
            );

            $this->end_controls_section();

            // Add style controls
            $this->start_controls_section(
                'style_section',
                [
                    'label' => 'Style',
                    'tab' => \Elementor\Controls_Manager::TAB_STYLE,
                ]
            );

            $this->add_control(
                'title_color',
                [
                    'label' => 'Title Color',
                    'type' => \Elementor\Controls_Manager::COLOR,
                    'default' => '#333333',
                    'selectors' => [
                        '{{WRAPPER}} .quantity-pricing-title' => 'color: {{VALUE}}',
                    ],
                ]
            );

            $this->add_control(
                'header_bg_color',
                [
                    'label' => 'Header Background',
                    'type' => \Elementor\Controls_Manager::COLOR,
                    'default' => '#f5f5f5',
                    'selectors' => [
                        '{{WRAPPER}} .quantity-pricing-header' => 'background-color: {{VALUE}}',
                    ],
                ]
            );

            $this->end_controls_section();
        }

        protected function render() {
            $settings = $this->get_settings_for_display();
            
            global $product;
            
            if (!$product) {
                $product = wc_get_product(get_the_ID());
            }
            
            if (!$product) {
                return;
            }
            
            // Display common product details container
            echo '<div class="single-product-pricing-details">';
            
            if (!empty($settings['title'])) {
                echo '<h4 class="quantity-pricing-title">' . esc_html($settings['title']) . '</h4>';
            }
            
           if ($product->is_type('variable')) {
    // VARIABLE PRODUCT HANDLING
    
    // Get the product categories
    $product_categories = wp_get_post_terms($product->get_id(), 'product_cat', array('fields' => 'ids'));
    
    // Define categories where you want to hide the pricing table
    $categories_to_hide = array(131, 123); // Replace with your actual category IDs
    
    // Check if the product belongs to any of the categories to hide
    $should_hide = false;
    foreach ($categories_to_hide as $category_id) {
        if (in_array($category_id, $product_categories)) {
            $should_hide = true;
            break;
        }
    }
    
    // Only show pricing table if not in excluded categories
    if (!$should_hide) {
        // Get pricing rules
        $pricing_rules = get_product_pricing_rules($product->get_id());
        
        // Get the default variation for initial price display
        $variations = $product->get_available_variations();
        $default_variation = !empty($variations) ? wc_get_product($variations[0]['variation_id']) : null;
        $default_price = $default_variation ? $default_variation->get_price() : $product->get_price();
        
        // Display price information
        if ($pricing_rules && !empty($pricing_rules)) {
            echo '<div class="single-product-pricing-info">';
            // Add a data attribute to the pricing table
            echo '<div class="quantity-pricing-table" data-product-id="' . esc_attr($product->get_id()) . '">';
            
            echo '<div class="quantity-pricing-header">';
            echo '<div class="quantity-column">Quantity Range</div>';
            echo '<div class="price-column">Price per Item</div>';
            echo '</div>';
            
            foreach ($pricing_rules as $rule) {
                $price_text = !empty($rule['price']) ? wc_price($rule['price']) : wc_price($default_price);
                $unit_display = $unit_label ? '/' . esc_html($unit_label) : '';
                $unit_text = $unit_label ? esc_html($unit_label) . 's' : ''; // plural if needed
                echo '<div class="quantity-pricing-row">';
                echo '<div class="quantity-column">' . esc_html($rule['min']) . ' - ' . esc_html($rule['max']) . '</div>';
                echo '<div class="price-column">' . $price_text . '</div>';
                echo '</div>';
            }
            
            echo '</div>'; // Close quantity-pricing-table
            echo '</div>'; // Close single-product-pricing-info
        }
    }
} else {
                // SIMPLE PRODUCT HANDLING
                
                // Get pricing rules for simple product
                $pricing_rules = get_product_pricing_rules($product->get_id());
                
                // Display price information if available
                if ($pricing_rules && !empty($pricing_rules)) {
                    echo '<div class="single-product-pricing-info">';
                    echo '<div class="quantity-pricing-table">';
                    
                    echo '<div class="quantity-pricing-header">';
                    echo '<div class="quantity-column">Quantity Range</div>';
                    echo '<div class="price-column">Price per Item</div>';
                    echo '</div>';
                    
                    foreach ($pricing_rules as $rule) {
                        $price_text = !empty($rule['price']) ? wc_price($rule['price']) : wc_price($product->get_price());
                        
                        echo '<div class="quantity-pricing-row">';
                        echo '<div class="quantity-column">' . esc_html($rule['min']) . ' - ' . esc_html($rule['max']) . '</div>';
                        echo '<div class="price-column">' . $price_text . '</div>';
                        echo '</div>';
                    }
                    
                    echo '</div>'; // Close quantity-pricing-table
                    echo '</div>'; // Close single-product-pricing-info
                }
            }
            
            echo '</div>'; // Close single-product-pricing-details
        }
    }

    \Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Elementor_Quantity_Pricing_Widget());
}
add_action('elementor/widgets/widgets_registered', 'register_quantity_pricing_widget');

// Add the necessary CSS
function quantity_pricing_styles() {
    if (is_product()) {
        ?>
        <style type="text/css">
            .single-product-pricing-details {
                margin: 20px 0;
            }

            .quantity-pricing-title {
                font-size: 18px;
                margin-bottom: 10px;
                font-weight: bold;
            }

            .quantity-pricing-table {
                border: 1px solid #e0e0e0;
                border-radius: 4px;
                overflow: hidden;
                width: 100%;
            }

            .quantity-pricing-header {
                display: flex;
                background-color: #f5f5f5;
                font-weight: bold;
                border-bottom: 1px solid #e0e0e0;
            }

            .quantity-pricing-row {
                display: flex;
                border-bottom: 1px solid #e0e0e0;
            }

            .quantity-pricing-row:last-child {
                border-bottom: none;
            }

            .quantity-column, .price-column {
                padding: 10px;
                flex: 1;
            }

            .quantity-column {
                border-right: 1px solid #e0e0e0;
            }
        </style>
        <?php
    }
}
add_action('wp_head', 'quantity_pricing_styles');
// Add this function to your functions.php
// 
function add_variation_pricing_update_script() {
    if (is_product()) {
        global $product;
        $unit_label = get_post_meta($product->get_id(), 'unit_label', true);
        $unit_text = $unit_label ? esc_html($unit_label) : '';
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            console.log('Variation pricing script loaded');
            
            var unitText = <?php echo json_encode($unit_text); ?>; // Pass unit text from PHP

            // When variation is selected
            $('.variations_form').on('show_variation', function(event, variation) {
                console.log('Variation selected:', variation);
                
                var variation_id = variation.variation_id;
                var product_id = $('.quantity-pricing-table').data('product-id');
                
                console.log('Making AJAX request with:', {
                    product_id: product_id,
                    variation_id: variation_id
                });
                
                // AJAX request to get pricing rules
                $.ajax({
                    type: 'POST',
                    url: '<?php echo admin_url('admin-ajax.php'); ?>',
                    data: {
                        action: 'get_variation_pricing_rules',
                        product_id: product_id,
                        variation_id: variation_id,
                        nonce: '<?php echo wp_create_nonce('product-pricing'); ?>'
                    },
                    success: function(response) {
                        console.log('AJAX success:', response);
                        if (response.success && response.data.pricing_rules) {
                            updatePricingTable(response.data.pricing_rules, variation.display_price);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX error:', {
                            status: status,
                            error: error,
                            response: xhr.responseText
                        });
                    }
                });
            });
            
            // Function to update the pricing table
            function updatePricingTable(pricing_rules, default_price) {
                var $table = $('.quantity-pricing-table');
                console.log('Updating pricing table with:', pricing_rules);

                $table.find('.quantity-pricing-row').remove(); // Clear previous rows

                for (var i = 0; i < pricing_rules.length; i++) {
                    var rule = pricing_rules[i];
                    var price_text;

                    if (rule.price) {
                        price_text = '<?php echo get_woocommerce_currency_symbol(); ?> ' + parseFloat(rule.price).toFixed(2);
                    } else {
                        price_text = '<?php echo get_woocommerce_currency_symbol(); ?> ' + parseFloat(default_price).toFixed(2);
                    }

                    // Append unit if it's available
                    if (unitText) {
                        price_text += '/' + unitText;
                    }

                    var qty_range = rule.min + ' - ' + rule.max;
                    if (unitText) {
                        qty_range += ' ' + unitText;
                    }

                    var row_html = '<div class="quantity-pricing-row">' +
                        '<div class="quantity-column">' + qty_range + '</div>' +
                        '<div class="price-column">' + price_text + '</div>' +
                        '</div>';

                    $table.append(row_html);
                }
            }
        });
        </script>
        <?php
    }
}

add_action('wp_footer', 'add_variation_pricing_update_script', 20);
// AJAX handler to get variation pricing rules
function get_variation_pricing_rules_ajax_handler() {
    // Add better error handling
    header('Content-Type: application/json');
    
    // Check if all required parameters are present
    if (!isset($_POST['action']) || $_POST['action'] !== 'get_variation_pricing_rules') {
        echo json_encode(['success' => false, 'message' => 'Invalid action parameter']);
        exit;
    }
    
    if (!isset($_POST['nonce'])) {
        echo json_encode(['success' => false, 'message' => 'Missing nonce parameter']);
        exit;
    }
    
    // Check nonce
    if (!wp_verify_nonce($_POST['nonce'], 'product-pricing')) {
        echo json_encode(['success' => false, 'message' => 'Invalid security nonce']);
        exit;
    }
    
    if (!isset($_POST['product_id']) || !is_numeric($_POST['product_id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
        exit;
    }
    
    if (!isset($_POST['variation_id']) || !is_numeric($_POST['variation_id'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid variation ID']);
        exit;
    }
    
    $product_id = absint($_POST['product_id']);
    $variation_id = absint($_POST['variation_id']);
    
    // Log the received parameters
    error_log('Received AJAX request: product_id=' . $product_id . ', variation_id=' . $variation_id);
    
    // Check if product exists
    $product = wc_get_product($product_id);
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }
    
    // Check if variation exists
    if ($variation_id > 0) {
        $variation = wc_get_product($variation_id);
        if (!$variation) {
            echo json_encode(['success' => false, 'message' => 'Variation not found']);
            exit;
        }
    }
    
    // Get pricing rules
    $pricing_rules = get_product_pricing_rules($product_id, $variation_id);
    if (empty($pricing_rules)) {
        echo json_encode(['success' => false, 'message' => 'No pricing rules found']);
        exit;
    }
    
    // Success response
    echo json_encode([
        'success' => true,
        'data' => [
            'pricing_rules' => $pricing_rules
        ]
    ]);
    exit;
}
add_action('wp_ajax_get_variation_pricing_rules', 'get_variation_pricing_rules_ajax_handler');
add_action('wp_ajax_nopriv_get_variation_pricing_rules', 'get_variation_pricing_rules_ajax_handler');


function custom_woocommerce_cart_layout() {
    // Remove standard cart actions
    remove_action('woocommerce_before_cart', 'woocommerce_output_all_notices', 10);
    remove_action('woocommerce_before_cart_table', 'woocommerce_output_all_notices', 10);
    
    // Add our custom cart layout
    add_action('woocommerce_before_cart', 'custom_cart_table_start', 10);
    add_action('woocommerce_after_cart', 'custom_cart_table_end', 5);
    add_action('woocommerce_cart_contents', 'custom_cart_contents', 5);
	
    add_action('woocommerce_after_cart', 'display_checkout_summary', 5);
    
    // Remove default cart contents
    remove_action('woocommerce_cart_contents', 'woocommerce_cart_contents');
}
add_action('template_redirect', 'custom_woocommerce_cart_layout');

// Display checkout summary with billing and shipping information
function display_checkout_summary() {
    echo '<div class="cart-checkout-container">';
    echo '<div class="cart-main-header">';
    echo '<div class="checkout-now-button">';
    echo '<a href="' . wc_get_checkout_url() . '" class="checkout-button button alt wc-forward">' . __('Checkout Now', 'woocommerce') . '</a>';
    echo '</div>';
    echo '</div>';
    
    echo '<div class="checkout-summary">';
    echo '<h3>Checkout Summary</h3>';
    
    // Get customer information
    $customer_id = get_current_user_id();
    
    // Get formatted billing address directly from WooCommerce
    echo '<div class="billing-information">';
    echo '<h4>Billing Information</h4>';
    
    // Get formatted billing address
    if ($customer_id) {
        // For logged in users, use WC_Customer
        $customer = new WC_Customer($customer_id);
        $billing_address = $customer->get_billing();
       
        // Format address parts
        if (!empty($billing_address) && (!empty($billing_address['address_1']) || !empty($billing_address['city']))) {
            // Format the address using WooCommerce's formatter
            echo WC()->countries->get_formatted_address($billing_address);
            
            // Display GST number if available
            if (get_option('woocommerce_calc_taxes') === 'yes') {
               $gst = get_user_meta($customer_id, 'gst', true);
                if (!empty($gst)) {
                    echo '<div class="gst-info">GST - ' . esc_html($gst) . '</div>';
                }
            }
        } else {
            echo '<p>No billing address available.</p>';
        }
    } else {
        echo '<p>Please <a href="' . get_permalink(get_option('woocommerce_myaccount_page_id')) . '">log in</a> to see your saved addresses.</p>';
    }
    echo '</div>'; // End billing-information
    
    // Get formatted shipping address
    echo '<div class="shipping-information">';
    echo '<h4>Shipping Information</h4>';
    
    if ($customer_id) {
        // For logged in users, use WC_Customer
        $customer = new WC_Customer($customer_id);
        $shipping_address = $customer->get_shipping();
        
        // If shipping address is empty, use billing
        if (empty($shipping_address['address_1']) && empty($shipping_address['city'])) {
            $shipping_address = $customer->get_billing();
        }
        
        // Format address parts
        if (!empty($shipping_address) && (!empty($shipping_address['address_1']) || !empty($shipping_address['city']))) {
            // Format the address using WooCommerce's formatter
            echo WC()->countries->get_formatted_address($shipping_address);
            
            // Display GST number if available
            if (get_option('woocommerce_calc_taxes') === 'yes') {
                $shipping_gst_number = get_user_meta($customer_id, 'shipping_gst_number', true);
                if (!empty($shipping_gst_number)) {
                    echo '<div class="gst-info">GST - ' . esc_html($shipping_gst_number) . '</div>';
                }
            }
        } else {
            echo '<p>No shipping address available</p>';
        }
    } else {
        echo '<p>Please <a href="' . get_permalink(get_option('woocommerce_myaccount_page_id')) . '">log in</a> to see your saved addresses.</p>';
    }
    echo '</div>'; // End shipping-information
    
    // Get saved transportation mode from session or use default
    $saved_transportation_mode = WC()->session->get('transportation_mode') ? WC()->session->get('transportation_mode') : 'Surface';
    
    // Display transportation mode with AJAX for saving
    echo '<div class="transportation-info">';
    echo '<div class="transportation-row">';
    echo '<label for="transportation_mode" class="transportation-label">Transportation Mode</label>';
    echo '<select name="transportation_mode" id="transportation_mode" class="transportation-select">';
    echo '<option value="Surface"' . selected($saved_transportation_mode, 'Surface', false) . '>Surface</option>';
    echo '<option value="Air"' . selected($saved_transportation_mode, 'Air', false) . '>Air</option>';
    echo '</select>';
    echo '</div>';
    echo '</div>';
    
    // Add JavaScript to save transportation mode when changed
    echo '<script type="text/javascript">
        jQuery(document).ready(function($) {
            $("#transportation_mode").on("change", function() {
                var selectedMode = $(this).val();
                
                $.ajax({
                    type: "POST",
                    url: wc_cart_params.ajax_url,
                    data: {
                        action: "save_transportation_mode",
                        transportation_mode: selectedMode,
                        security: "' . wp_create_nonce('save-transportation-mode') . '"
                    },
                    success: function(response) {
                        if(response.success) {
                            console.log("Transportation mode saved: " + selectedMode);
                        }
                    }
                });
            });
        });
    </script>';
    
    // Display order summary
    $cart = WC()->cart;
    
    echo '<div class="order-summary">';
    echo '<div class="summary-row">';
    echo '<span class="summary-label">Subtotal</span>';
    echo '<span class="summary-value">' . $cart->get_cart_subtotal() . '</span>';
    echo '</div>';
    
    echo '<div class="summary-row">';
    echo '<span class="summary-label">Shipping & Handling</span>';
    echo '<span class="summary-value">As Per Actual</span>';
    echo '</div>';
    
    if ($cart->get_discount_total() > 0) {
        echo '<div class="summary-row">';
        echo '<span class="summary-label">Discount</span>';
        echo '<span class="summary-value">-' . wc_price($cart->get_discount_total()) . '</span>';
        echo '</div>';
    }
    
    echo '<div class="summary-row">';
    echo '<span class="summary-label">Estimated Tax</span>';
    echo '<span class="summary-value">' . wc_price($cart->get_cart_contents_tax() + $cart->get_shipping_tax()) . '</span>';
    echo '</div>';
    
    echo '<div class="summary-row total-row">';
    echo '<span class="summary-label">Total</span>';
    echo '<span class="summary-value">' . $cart->get_total() . '</span>';
    echo '</div>';
    echo '</div>'; // End order-summary
    
    // Enhanced Coupon System
    // First, handle actions for storing coupons
    $current_url = esc_url(remove_query_arg(array('apply_stored_coupon', 'remove_stored_coupon')));
    
    // Process store coupon action
    if (isset($_POST['store_coupon']) && isset($_POST['coupon_code']) && !empty($_POST['coupon_code'])) {
        $coupon_code = sanitize_text_field($_POST['coupon_code']);
        store_user_coupon($customer_id, $coupon_code);
        wc_add_notice(sprintf(__('Coupon "%s" has been stored for later use.', 'woocommerce'), $coupon_code), 'success');
    }
    // Process apply stored coupon action
    elseif (isset($_GET['apply_stored_coupon']) && !empty($_GET['apply_stored_coupon'])) {
        $coupon_code = sanitize_text_field($_GET['apply_stored_coupon']);
        WC()->cart->apply_coupon($coupon_code);
    }
    // Process remove stored coupon action
    elseif (isset($_GET['remove_stored_coupon']) && !empty($_GET['remove_stored_coupon'])) {
        $coupon_code = sanitize_text_field($_GET['remove_stored_coupon']);
        remove_stored_coupon($customer_id, $coupon_code);
        wc_add_notice(sprintf(__('Coupon "%s" has been removed from your stored coupons.', 'woocommerce'), $coupon_code), 'success');
    }
    
    echo '<div class="coupon-form-container">';
    
    // 1. Display Applied Coupons Section
    $applied_coupons = WC()->cart->get_applied_coupons();
    if (!empty($applied_coupons)) {
        echo '<div class="applied-coupons">';
        echo '<h4>' . esc_html__('Applied Coupons', 'woocommerce') . '</h4>';
        echo '<ul class="coupon-list">';
        
        foreach ($applied_coupons as $coupon) {
            echo '<li class="applied-coupon">';
            echo '<span class="coupon-code">' . esc_html($coupon) . '</span>';
            echo '<a href="' . esc_url(add_query_arg('remove_coupon', urlencode($coupon), $current_url)) . '" 
                    class="remove-coupon" 
                    aria-label="' . esc_attr__('Remove this coupon', 'woocommerce') . '">' 
                    . esc_html__('Remove', 'woocommerce') . '</a>';
            echo '</li>';
        }
        
        echo '</ul>';
        echo '</div>';
    }
    
    // 2. Display Stored Coupons Section
    $stored_coupons = get_stored_coupons($customer_id);
    if (!empty($stored_coupons)) {
        echo '<div class="stored-coupons">';
        echo '<h4>' . esc_html__('Your Stored Coupons', 'woocommerce') . '</h4>';
        echo '<ul class="stored-coupon-list">';
        
        foreach ($stored_coupons as $coupon) {
            // Skip if already applied
            if (in_array($coupon, $applied_coupons)) {
                continue;
            }
            
            echo '<li class="stored-coupon-item">';
            echo '<span class="coupon-code">' . esc_html($coupon) . '</span>';
            echo '<div class="coupon-actions">';
            echo '<a href="' . esc_url(add_query_arg('apply_stored_coupon', urlencode($coupon), $current_url)) . '" 
                    class="apply-stored-coupon" 
                    aria-label="' . esc_attr__('Apply this coupon', 'woocommerce') . '">' 
                    . esc_html__('Apply Now', 'woocommerce') . '</a>';
            echo '<a href="' . esc_url(add_query_arg('remove_stored_coupon', urlencode($coupon), $current_url)) . '" 
                    class="remove-stored-coupon" 
                    aria-label="' . esc_attr__('Delete this coupon', 'woocommerce') . '">' 
                    . esc_html__('Delete', 'woocommerce') . '</a>';
            echo '</div>';
            echo '</li>';
        }
        
        echo '</ul>';
        echo '</div>';
    }
    
    wc_print_notices();
    wc_clear_notices();
    // 3. Display Coupon Form with Store option
    echo '<form class="checkout_coupon" method="post" action="' . esc_url($current_url) . '">';
    echo '<p>' . esc_html__('If you have a coupon code, please apply it below.', 'woocommerce') . '</p>';
    echo '<div class="coupon-input-row">';
    echo '<input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="' . esc_attr__('Coupon code', 'woocommerce') . '" />';
    echo '<button type="submit" class="button apply-coupon-button" name="apply_coupon" value="apply_coupon">' . esc_html__('Apply Coupon', 'woocommerce') . '</button>';
    echo '</div>';

    echo '<div class="coupon-button-row">';
    echo '<input type="hidden" name="wc_cart_nonce" value="' . wp_create_nonce('woocommerce-cart') . '" />';
    echo '</form>';
    
    echo '</div>'; 
    
    echo '</div>'; 
    echo '</div>'; // End cart-checkout-container
    
    echo '<script>
        document.addEventListener("DOMContentLoaded", function () {
            const notices = document.querySelectorAll(".woocommerce-error, .woocommerce-message, .woocommerce-info");
            if (notices.length > 0) {
                setTimeout(() => {
                    notices.forEach(function(el) {
                        el.style.transition = "opacity 0.5s ease";
                        el.style.opacity = "0";
                        setTimeout(() => {
                            el.remove();
                        }, 500);
                    });
                }, 3000);
            }
        });
    </script>';
}

// AJAX handler to save transportation mode
add_action('wp_ajax_save_transportation_mode', 'ajax_save_transportation_mode');
add_action('wp_ajax_nopriv_save_transportation_mode', 'ajax_save_transportation_mode');
function ajax_save_transportation_mode() {
    check_ajax_referer('save-transportation-mode', 'security');
    
    if (isset($_POST['transportation_mode'])) {
        $mode = sanitize_text_field($_POST['transportation_mode']);
        WC()->session->set('transportation_mode', $mode);
        wp_send_json_success();
    } else {
        wp_send_json_error();
    }
    
    wp_die();
}

// Save transportation mode when updating order review during checkout
add_action('woocommerce_checkout_update_order_review', 'save_transportation_mode_to_session');
function save_transportation_mode_to_session($posted_data) {
    parse_str($posted_data, $parsed_data);
    if (!empty($parsed_data['transportation_mode'])) {
        WC()->session->set('transportation_mode', sanitize_text_field($parsed_data['transportation_mode']));
    }
}

// Add transportation mode to order meta when creating order
add_action('woocommerce_checkout_create_order', 'add_transportation_mode_to_order', 20, 2);
function add_transportation_mode_to_order($order, $data) {
    if ($mode = WC()->session->get('transportation_mode')) {
        $order->update_meta_data('transportation_mode', $mode);
    } else {
        // Default to Surface if not set
        $order->update_meta_data('transportation_mode', 'Surface');
    }
}
// Make sure transportation mode is included in checkout fields
add_filter('woocommerce_checkout_fields', 'add_transportation_mode_to_checkout_fields');
function add_transportation_mode_to_checkout_fields($fields) {
    $fields['order']['transportation_mode'] = array(
        'type'     => 'select',
        'label'    => __('Transportation Mode', 'woocommerce'),
        'required' => false,
        'class'    => array('form-row-wide'),
        'options'  => array(
            'Surface' => __('Surface', 'woocommerce'),
            'Air'     => __('Air', 'woocommerce'),
        ),
        'default'  => WC()->session->get('transportation_mode') ? WC()->session->get('transportation_mode') : 'Surface',
    );
    
    return $fields;
}

// Add transportation mode display on checkout page
add_action('woocommerce_checkout_before_order_review', 'display_transportation_mode_in_checkout', 20);
function display_transportation_mode_in_checkout() {
    $transportation_mode = WC()->session->get('transportation_mode') ? WC()->session->get('transportation_mode') : 'Surface';
    
    echo '<div class="transportation-checkout-info">';
    echo '<h3>' . __('Transportation Details', 'woocommerce') . '</h3>';
    echo '<p><strong>' . __('Selected Transportation Mode', 'woocommerce') . ':</strong> ' . esc_html($transportation_mode) . '</p>';
    echo '</div>';
}

// Display transportation mode in thank you page
add_action('woocommerce_thankyou', 'display_transportation_mode_in_thankyou', 20);
function display_transportation_mode_in_thankyou($order_id) {
    if (!$order_id) {
        return;
    }
    
    $order = wc_get_order($order_id);
    $transportation_mode = $order->get_meta('transportation_mode') ? $order->get_meta('transportation_mode') : 'Surface';
    
    echo '<div class="transportation-thankyou-info">';
    echo '<h2>' . __('Transportation Details', 'woocommerce') . '</h2>';
    echo '<p><strong>' . __('Transportation Mode', 'woocommerce') . ':</strong> ' . esc_html($transportation_mode) . '</p>';
    echo '</div>';
}

// Display transportation mode in order details (My Account)
add_action('woocommerce_order_details_after_order_table', 'display_transportation_mode_in_order_details', 20);
function display_transportation_mode_in_order_details($order) {
    $transportation_mode = $order->get_meta('transportation_mode') ? $order->get_meta('transportation_mode') : 'Surface';
    
    echo '<section class="woocommerce-transportation-mode">';
    echo '<h2 class="woocommerce-transportation-mode-title">' . __('Transportation Details', 'woocommerce') . '</h2>';
    echo '<p><strong>' . __('Transportation Mode', 'woocommerce') . ':</strong> ' . esc_html($transportation_mode) . '</p>';
    echo '</section>';
}

// Add CSS for transportation mode styling
add_action('wp_head', 'add_transportation_mode_styles');
function add_transportation_mode_styles() {
    ?>
    <style>
        .transportation-info {
            margin: 15px 0;
        }
        
        .transportation-row {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .transportation-label {
            font-weight: bold;
            flex: 0 0 150px;
        }
        
        #transportation_mode {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            flex: 1;
        }
        
        .transportation-checkout-info,
        .transportation-thankyou-info,
        .woocommerce-transportation-mode {
            margin: 20px 0;
            padding: 15px;
            background-color: #f8f8f8;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        
        .transportation-checkout-info h3,
        .transportation-thankyou-info h2,
        .woocommerce-transportation-mode-title {
            margin-top: 0;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }
    </style>
 <?php
}
add_action('woocommerce_admin_order_data_after_shipping_address', 'display_transportation_mode_in_admin_order', 10, 1);
function display_transportation_mode_in_admin_order($order) {
    // Get transportation mode from order meta
    $transportation_mode = $order->get_meta('transportation_mode');
    
    // If no transportation mode is set, default to Surface
    if (empty($transportation_mode)) {
        $transportation_mode = 'Surface';
    }
    
    // Display transportation mode with label
    echo '<div class="order-transportation-section" style="margin-top: 10px; padding-top: 10px; border-top: 1px solid #eee;">';
    echo '<p><strong>' . __('Transportation Mode:', 'woocommerce') . '</strong> ' . esc_html($transportation_mode) . '</p>';
    echo '</div>';
}

// 2. Make transportation mode editable in admin
add_action('woocommerce_admin_order_data_after_shipping_address', 'add_transportation_mode_admin_field', 20, 1);
function add_transportation_mode_admin_field($order) {
    // Get current transportation mode
    $transportation_mode = $order->get_meta('transportation_mode');
    
    // If no transportation mode is set, default to Surface
    if (empty($transportation_mode)) {
        $transportation_mode = 'Surface';
    }
    
    // Create editable dropdown for transportation mode
    woocommerce_wp_select(
        array(
            'id' => 'transportation_mode',
            'label' => __('Edit Transportation Mode:', 'woocommerce'),
            'description' => __('Change the transportation mode for this order', 'woocommerce'),
            'value' => $transportation_mode,
            'options' => array(
                'Surface' => __('Surface', 'woocommerce'),
                'Air' => __('Air', 'woocommerce')
            ),
            'desc_tip' => true,
        )
    );
}

// 3. Save the transportation mode when admin updates an order
add_action('woocommerce_process_shop_order_meta', 'save_transportation_mode_admin_order', 10, 1);
function save_transportation_mode_admin_order($order_id) {
    if (isset($_POST['transportation_mode'])) {
        update_post_meta($order_id, 'transportation_mode', wc_clean($_POST['transportation_mode']));
    }
}


// 5. Display transportation mode in the admin orders list column
add_action('manage_shop_order_posts_custom_column', 'display_transportation_mode_in_order_list_column');
function display_transportation_mode_in_order_list_column($column) {
    global $post;
    
    if ('transportation_mode' === $column) {
        $order = wc_get_order($post->ID);
        $transportation_mode = $order->get_meta('transportation_mode');
        
        // If no transportation mode is set, default to Surface
        if (empty($transportation_mode)) {
            $transportation_mode = 'Surface';
        }
        
        // Display with color coding based on mode
        if ($transportation_mode === 'Air') {
            echo '<mark class="air" style="background-color:#c6e1c6; color:#5b841b; padding:3px 5px; border-radius:3px;">' . esc_html($transportation_mode) . '</mark>';
        } else {
            echo '<mark class="surface" style="background-color:#f8dda7; color:#94660c; padding:3px 5px; border-radius:3px;">' . esc_html($transportation_mode) . '</mark>';
        }
    }
}

// 6. Make transportation mode column sortable in admin orders list
add_filter('manage_edit-shop_order_sortable_columns', 'make_transportation_mode_column_sortable');
function make_transportation_mode_column_sortable($columns) {
    $columns['transportation_mode'] = 'transportation_mode';
    return $columns;
}

// 7. Add transportation mode filter to the admin orders list
add_action('restrict_manage_posts', 'add_transportation_mode_filter_to_orders');
function add_transportation_mode_filter_to_orders() {
    global $typenow;
    
    if ('shop_order' === $typenow) {
        $current_mode = isset($_GET['transportation_mode']) ? wc_clean($_GET['transportation_mode']) : '';
        ?>
        <select name="transportation_mode" class="transportation-mode-filter">
            <option value=""><?php _e('All Transportation Modes', 'woocommerce'); ?></option>
            <option value="Surface" <?php selected($current_mode, 'Surface'); ?>><?php _e('Surface', 'woocommerce'); ?></option>
            <option value="Air" <?php selected($current_mode, 'Air'); ?>><?php _e('Air', 'woocommerce'); ?></option>
        </select>
        <?php
    }
}

// 8. Handle transportation mode filter query
add_filter('parse_query', 'transportation_mode_filter_orders_query');
function transportation_mode_filter_orders_query($query) {
    global $pagenow, $typenow;
    
    if ('edit.php' === $pagenow && 'shop_order' === $typenow && isset($_GET['transportation_mode']) && !empty($_GET['transportation_mode'])) {
        $query->query_vars['meta_key'] = 'transportation_mode';
        $query->query_vars['meta_value'] = wc_clean($_GET['transportation_mode']);
    }
}

// 9. Add transportation mode to order preview
add_filter('woocommerce_admin_order_preview_get_order_details', 'add_transportation_mode_to_order_preview', 10, 2);
function add_transportation_mode_to_order_preview($data, $order) {
    $transportation_mode = $order->get_meta('transportation_mode');
    
    // If no transportation mode is set, default to Surface
    if (empty($transportation_mode)) {
        $transportation_mode = 'Surface';
    }
    
    // Add to order data for preview
    $data['transportation_mode'] = $transportation_mode;
    
    return $data;
}

// 10. Show transportation mode in order preview template


// Customize the coupon error message
function custom_coupon_error_message($valid, $coupon) {
    if (!$valid) {
        // Set a custom error message when the coupon is invalid
        WC()->session->set('coupon_message', __('Oops! This coupon code is invalid. Please try again.', 'woocommerce'));
    }
    return $valid;
}

add_filter('woocommerce_coupon_is_valid', 'custom_coupon_error_message', 10, 2);

/**
 * Store a coupon for the user
 */
function store_user_coupon($user_id, $coupon_code) {
    if (empty($user_id)) {
        // For guest users, store in session
        $stored_coupons = WC()->session->get('stored_coupons', array());
        if (!in_array($coupon_code, $stored_coupons)) {
            $stored_coupons[] = $coupon_code;
            WC()->session->set('stored_coupons', $stored_coupons);
        }
    } else {
        // For logged in users, store in user meta
        $stored_coupons = get_user_meta($user_id, 'stored_coupons', true);
        if (empty($stored_coupons)) {
            $stored_coupons = array();
        }
        
        if (!in_array($coupon_code, $stored_coupons)) {
            $stored_coupons[] = $coupon_code;
            update_user_meta($user_id, 'stored_coupons', $stored_coupons);
        }
    }
}

/**
 * Remove a stored coupon
 */
function remove_stored_coupon($user_id, $coupon_code) {
    if (empty($user_id)) {
        // For guest users, remove from session
        $stored_coupons = WC()->session->get('stored_coupons', array());
        if (($key = array_search($coupon_code, $stored_coupons)) !== false) {
            unset($stored_coupons[$key]);
            WC()->session->set('stored_coupons', array_values($stored_coupons));
        }
    } else {
        // For logged in users, remove from user meta
        $stored_coupons = get_user_meta($user_id, 'stored_coupons', true);
        if (!empty($stored_coupons)) {
            if (($key = array_search($coupon_code, $stored_coupons)) !== false) {
                unset($stored_coupons[$key]);
                update_user_meta($user_id, 'stored_coupons', array_values($stored_coupons));
            }
        }
    }
}

/**
 * Get stored coupons for the user
 */
function get_stored_coupons($user_id) {
    if (empty($user_id)) {
        // For guest users, get from session
        return WC()->session->get('stored_coupons', array());
    } else {
        // For logged in users, get from user meta
        $stored_coupons = get_user_meta($user_id, 'stored_coupons', true);
        return empty($stored_coupons) ? array() : $stored_coupons;
    }
}

// Start custom cart layout
function custom_cart_table_start() {
    echo '<div class="custom-cart-wrapper">';
    echo '<table class="custom-cart-table">';
    echo '<thead>';
    echo '<tr>';
    echo '<th class="product-header">Item</th>';
    echo '<th class="qty-header">Qty</th>';
	  echo '<th class="price-header">Price (INR)</th>';
    echo '<th class="gst-header">GST</th>';
  
    echo '<th class="total-header">Total (INR)</th>';
    echo '<th class="remove-header"></th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';
}

// End custom cart layout
function custom_cart_table_end() {
    echo '</tbody>';
    echo '</table>';
    
    // Display total at the bottom
    echo '<div class="cart-totals-footer">';
    echo '<div class="cart-total-row">';
    echo '<span class="total-label">Total</span>';
    echo '<span class="total-value">' . WC()->cart->get_total() . '</span>';
    echo '</div>';
    echo '</div>';
    
    echo '</div>'; // End custom-cart-wrapper
    echo '</div>'; // End cart-checkout-container
}

// Custom cart contents display
function custom_cart_contents() {
    $cart_items = WC()->cart->get_cart();
    
    foreach($cart_items as $cart_item_key => $cart_item) {
        $_product = $cart_item['data'];
        $product_id = $_product->get_id();
        $sku = $_product->get_sku();
        $quantity = $cart_item['quantity'];

        
        // Calculate prices and taxes
        $product_price = $_product->get_price();
        $line_subtotal = $cart_item['line_subtotal'];
        $line_total = $cart_item['line_total'];
        
        // Calculate GST (Tax)
        $tax_display = get_option('woocommerce_tax_display_cart');
        $line_tax_data = isset($cart_item['line_tax_data']) ? $cart_item['line_tax_data'] : array();
        
        if ('excl' === $tax_display) {
            $line_tax = isset($line_tax_data['total']) ? array_sum($line_tax_data['total']) : 0;
        } else {
            $line_tax = isset($line_tax_data['subtotal']) ? array_sum($line_tax_data['subtotal']) : 0;
        }
        
        // If tax is still 0 and taxes are enabled, try to calculate manually
        if ($line_tax == 0 && wc_tax_enabled()) {
            $tax_rates = WC_Tax::get_rates($_product->get_tax_class());
            
            if ('excl' === $tax_display) {
                $taxes = WC_Tax::calc_exclusive_tax($line_total, $tax_rates);
                $line_tax = array_sum($taxes);
            } else {
                $taxes = WC_Tax::calc_inclusive_tax($line_total, $tax_rates);
                $line_tax = array_sum($taxes);
            }
        }
        
        // Calculate discount
        $has_discount = $line_subtotal > $line_total;
        $discount_amount = $has_discount ? $line_subtotal - $line_total : 0;
       
        echo '<tr class="cart-item">';
        
        // Item column with image and details
        echo '<td class="product-info">';
        echo '<div class="cart-item-info">';
        echo '<div class="cart-item-image">' . $_product->get_image(array(80, 80)) . '</div>';
        echo '<div class="cart-item-details">';
        echo '<span class="item-title">' . $_product->get_name() . '</span>';
        
        // Add SKU if available
        if ($sku) {
            echo '<span class="item-sku">' . $sku . '</span>';
        }
        
        // Get product description or short description
        $description = $_product->get_short_description();
        if (!empty($description)) {
            echo '<span class="item-desc">' . wp_trim_words($description, 10) . '</span>';
        }
        
        // Add variation data (like Size - Medium)
        if ($_product->is_type('variation')) {
            $variation_data = $_product->get_variation_attributes();
            foreach ($variation_data as $attribute => $value) {
                $taxonomy = str_replace('attribute_', '', $attribute);
                $label = wc_attribute_label($taxonomy);
                echo '<span class="item-variation">'.$label.' - ' . $value . '</span>';
            }
        }
        
      
        
        echo '</div>'; // End cart-item-details
        echo '</div>'; // End cart-item-info
        echo '</td>';
        
        // Quantity column
    echo '<td class="product-quantity we">';
// Get unit label from product meta
$unit_label = get_post_meta($product_id, 'unit_label', true);
// Try fallback from parent if empty
if (!$unit_label && $_product->is_type('variation')) {
    $parent_id = $_product->get_parent_id();
    $unit_label = get_post_meta($parent_id, 'unit_label', true);
}
$unit_text = $unit_label ? ' ' . esc_html($unit_label) : '';

// Get MOQ from ACF field
$moq = 0;
if (function_exists('get_field')) {
    $moq = intval(get_field('minimum_order_quanity', $product_id));
    // Try to get from parent if this is a variation and MOQ is not set
    if ($moq <= 0 && $_product->is_type('variation')) {
        $parent_id = $_product->get_parent_id();
        $moq = intval(get_field('minimum_order_quanity', $parent_id));
    }
} else {
    // Fallback if ACF function doesn't exist
    $moq = intval(get_post_meta($product_id, 'minimum_order_quanity', true));
    if ($moq <= 0 && $_product->is_type('variation')) {
        $parent_id = $_product->get_parent_id();
        $moq = intval(get_post_meta($parent_id, 'minimum_order_quanity', true));
    }
}

// Default to 1 if MOQ is still not valid
$moq = ($moq > 0) ? $moq : 1;

// Display quantity and unit
// echo $quantity . $unit_text;

// Calculate and display cases
if ($moq > 1 && $quantity >= $moq) {
    $cases = floor($quantity / $moq);
    if ($cases > 0) {
        echo ' <span class="case-info">' . $quantity . $unit_text . ' - ' . $cases . ' case' . ($cases != 1 ? 's' : '') . '</span>';
    }
}

// For debugging - uncomment if needed
echo ' <!-- ACF MOQ: ' . $moq . ', Quantity: ' . $quantity . ', Cases: ' . floor($quantity / $moq) . ' -->';

echo '</td>';
        
		 // Price column (single item price)
        echo '<td class="product-price">';
        echo wc_price($product_price);
        echo '</td>';
		
		  // Discount column - Added before total as requested
        echo '<td class="product-discount">';
        if ($has_discount) {
            echo '-' . wc_price($discount_amount);
        } else {
            echo wc_price(0);
        }
        echo '</td>';
		
		 // GST column
        echo '<td class="product-basic">';
        echo wc_price($line_subtotal);
        echo '</td>';
		
        // GST column
        echo '<td class="product-gst">';
        if ( $line_total > 0 ) {
    $tax_percentage = ($line_tax / $line_total) * 100;
    echo wc_price($line_tax) . ' (' . round($tax_percentage, 2) . '%)';
} else {
    echo wc_price($line_tax);
}
        echo '</td>';
        
      
        $custom_line_total = $line_subtotal + $line_tax - $discount_amount;

        // Total column (line total including quantity)
        echo '<td class="product-total we">';
        echo wc_price($custom_line_total);
        echo '</td>';
        
        // Remove column
        echo '<td class="product-remove">';
        echo '<a href="' . esc_url(wc_get_cart_remove_url($cart_item_key)) . '" class="remove" aria-label="' . esc_html__('Remove this item', 'woocommerce') . '">×</a>';
        echo '</td>';
        
        echo '</tr>';
    }
    
    // Display applied coupons - but keeping this minimal as requested
    $applied_coupons = WC()->cart->get_applied_coupons();

}

// Add custom styles
function custom_cart_styles() {
    if (!is_cart()) return;
    ?>

    <?php
}
add_action('wp_head', 'custom_cart_styles');

// Add "Save for later" functionality
function save_for_later_script() {
    if (!is_cart()) return;
    ?>
    <script>
    jQuery(document).ready(function($) {
        $('.save-for-later').on('click', function(e) {
            e.preventDefault();
            var product_id = $(this).data('product');
            var cart_key = $(this).data('key');
            
            // Here you would implement the "Save for later" functionality
            // This is just a placeholder - you would need to implement AJAX to save to user meta
            $.ajax({
                type: 'POST',
                url: wc_add_to_cart_params.ajax_url,
                data: {
                    action: 'save_item_for_later',
                    product_id: product_id,
                    cart_key: cart_key,
                    security: '<?php echo wp_create_nonce('save-for-later-nonce'); ?>'
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
//                         alert('Error: Could not save item for later.');
                    }
                }
            });
        });
    });
    </script>
    <?php
}
add_action('wp_footer', 'save_for_later_script');

// AJAX handler for "Save for later"
function save_item_for_later_ajax() {
    check_ajax_referer('save-for-later-nonce', 'security');
    
    if (!isset($_POST['product_id']) || !isset($_POST['cart_key'])) {
        wp_send_json_error();
        return;
    }
    
    $product_id = intval($_POST['product_id']);
    $cart_key = sanitize_text_field($_POST['cart_key']);
    $user_id = get_current_user_id();
    
    // Get the current cart item before removing it
    $cart = WC()->cart->get_cart();
    if (!isset($cart[$cart_key])) {
        wp_send_json_error();
        return;
    }
    
    $cart_item = $cart[$cart_key];
    
    // Save to user meta (if logged in)
    if ($user_id > 0) {
        $saved_items = get_user_meta($user_id, 'saved_for_later', true);
        if (!is_array($saved_items)) {
            $saved_items = array();
        }
        
        // Add to saved items
        $saved_items[] = array(
            'product_id' => $product_id,
            'quantity' => $cart_item['quantity'],
            'variation_id' => isset($cart_item['variation_id']) ? $cart_item['variation_id'] : 0,
            'variation' => isset($cart_item['variation']) ? $cart_item['variation'] : array(),
        );
        
        update_user_meta($user_id, 'saved_for_later', $saved_items);
    } else {
        // For non-logged in users, you could use a cookie or session
        $saved_items = isset($_COOKIE['saved_for_later']) ? json_decode(stripslashes($_COOKIE['saved_for_later']), true) : array();
        
        $saved_items[] = array(
            'product_id' => $product_id,
            'quantity' => $cart_item['quantity'],
            'variation_id' => isset($cart_item['variation_id']) ? $cart_item['variation_id'] : 0,
        );
        
        setcookie('saved_for_later', json_encode($saved_items), time() + (86400 * 30), '/');
    }
    
    // Remove from cart
    WC()->cart->remove_cart_item($cart_key);
    
    wp_send_json_success();
    wp_die();
}
add_action('wp_ajax_save_item_for_later', 'save_item_for_later_ajax');
add_action('wp_ajax_nopriv_save_item_for_later', 'save_item_for_later_ajax');


/*****Thank you page*********/
/**
 * Direct override for Order Received page
 * Add this to your theme's functions.php file
 */

// Direct filter to replace the entire content on the order-received endpoint
add_filter('the_content', 'bison_override_order_received_content', 999);

function bison_override_order_received_content($content) {
    // Check if we're on the order-received endpoint
    if (!is_wc_endpoint_url('order-received')) {
        return $content;
    }
    
    // Get order ID from query string
    global $wp;
    $order_id = absint($wp->query_vars['order-received']);
    
    if (!$order_id) {
        return $content;
    }
    
    // Get the order
    $order = wc_get_order($order_id);
    if (!$order) {
        return $content;
    }
    
    // Buffer the output so we can return it as a string
    ob_start();
    
    // Add order details HTML
    bison_output_custom_order_content($order);
    
    // Get the buffered content
    $new_content = ob_get_clean();
    
    // Add the styles
    add_action('wp_footer', 'bison_order_received_styles');
    
    // Return the new content
    return $new_content;
}

/**
 * Outputs the custom order content HTML
 */
function bison_output_custom_order_content($order) {
    // Get order details
    $order_number = $order->get_order_number();
    $order_date = wc_format_datetime($order->get_date_created());
    $order_status = wc_get_order_status_name($order->get_status());
    
    if ($order->has_status('failed')) {
        // Keep the standard failed order notice
        echo '<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed">' . 
             __('Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.', 'woocommerce') . 
             '</p>';
        return;
    }
	echo "<div class='thanks-gif'><img src='https://bisonlife.in/dplogin/wp-content/uploads/2025/04/thanks.gif'></div>";
    
    // Order success message
    echo '<p class="woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received text-center">' . 
         apply_filters('woocommerce_thankyou_order_received_text', __('Thank you. Your order has been received.', 'woocommerce'), $order) . 
         '</p>';
    
    // Start custom order received output
    ?>
  <!-- Actions section -->
    <div class="bison-order-received-actions">
        <a href="https://bisonlife.in/dplogin/new-order/" class="bison-button bison-continue-shopping">
            Continue Shopping
        </a>
        <a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>" class="bison-button bison-view-account">
            View My Account
        </a>
    </div>
    <div class="bison-order-details-header">
        <div class="bison-order-no-bar">
            <div class="bison-order-no-barleft">
                <h4>Order No. #<?php echo esc_html($order_number); ?></h4>
                <h4>Order Status: <?php echo esc_html($order_status); ?></h4>
            </div>
           <div class="bison-order-no-barright">
                <?php
// Get all unique locations from order items
$locations = array();
foreach ($order->get_items() as $item) {
    $item_location = $item->get_meta('_fulfillment_location', true);
    if (!empty($item_location) && !in_array($item_location, $locations)) {
        $locations[] = $item_location;
    }
}

// If we found locations, display the dropdown or single link
if (!empty($locations)) {
    if (count($locations) == 1) {
        // Only one location, create a single link
        $location = $locations[0];
        $location_lower = strtolower($location);
        
        // Create the download URL
        $download_url = wp_nonce_url(
            add_query_arg(array(
                'download_purchase_order' => '1',
                'order_id' => $order->get_id(),
                'location' => $location_lower
            ), home_url()),
            'download_purchase_order_' . $order->get_id()
        );
        
        // Output a simple link
        echo ' <a href="' . esc_url($download_url) . '">Download Purchase Order</a>';
    } else {
        // Multiple locations, create a dropdown
        echo '  <div class="po-dropdown">';
        echo '<a href="#" class="po-dropdown-toggle">Download Purchase Order</a>';
        echo '<div class="po-dropdown-menu" style="display:none;">';
        
        foreach ($locations as $location) {
            $location_lower = strtolower($location);
            
            // Create the download URL
            $download_url = wp_nonce_url(
                add_query_arg(array(
                    'download_purchase_order' => '1',
                    'order_id' => $order->get_id(),
                    'location' => $location_lower
                ), home_url()),
                'download_purchase_order_' . $order->get_id()
            );
            
            echo '<a href="' . esc_url($download_url) . '" target="_blank">' . ucfirst($location) . '</a>';
        }
        
        echo '</div></div>';
        
        // Add dropdown JavaScript if not already added
        ?>
        <script>
            jQuery(document).ready(function($) {
                // Click event for Purchase Order dropdown toggle
                if (!window.poDropdownInitialized) {
                    $(document).on('click', '.po-dropdown-toggle', function(e) {
                        e.preventDefault();
                        $(this).siblings('.po-dropdown-menu').toggle();
                    });
                    
                    // Close the dropdown if clicked outside
                    $(document).click(function(e) {
                        if (!$(e.target).closest('.po-dropdown').length) {
                            $('.po-dropdown-menu').hide();
                        }
                    });
                    
                    window.poDropdownInitialized = true;
                }
            });
        </script>
        <style>
            /* Dropdown styles for Purchase Order */
            .po-dropdown {
                position: relative;
                display: inline-block;
            }
            .po-dropdown-toggle {
                cursor: pointer;
            }
            .po-dropdown-menu {
                position: absolute;
                background-color: #f9f9f9;
                min-width: 160px;
                box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
                z-index: 1;
                text-align: left;
                left: 0;
            }
            .po-dropdown-menu a {
                color: black;
                padding: 6px 10px;
                text-decoration: none;
                display: block;
            }
            .po-dropdown-menu a:hover {
                background-color: #f1f1f1;
            }
        </style>
        <?php
    }
}
?>
            </div>
        </div>
    </div>
    
    <div class="bison-order-container">
        <!-- Order Items Table -->
        <table class="bison-order-items">
    <thead>
        <tr>
            <th></th>
            <th>Item</th>
			<th class="bison-order-qty">Qty</th>
			<th>Price (INR)</th>
            <th>Discount (INR)</th>
			<th>Basic (INR)</th>
            <th>GST (INR)</th>
            <th>Total (INR)</th>
        </tr>
    </thead>
    <tbody>
       <?php
        // Loop through order items
      foreach ($order->get_items() as $item_id => $item) {
    $product = $item->get_product();
    
    // Skip if product doesn't exist
    if (!$product) {
        continue;
    }
    
    // Get product image
    $image = $product ? wp_get_attachment_image($product->get_image_id(), 'thumbnail') : '';
    
    // Get item tax data
    $line_tax = $item->get_total_tax();
    $unit_price = $item->get_quantity() > 0 ? $item->get_subtotal() / $item->get_quantity() : 0;
    $total_price = $item->get_total() + $line_tax;
    $line_subtotal = $item->get_subtotal(); 
    // Calculate the discount
    $discount = $item->get_subtotal() - $item->get_total(); // Discount is the difference between subtotal and total
    $discount_price = $unit_price - ($discount / $item->get_quantity()); // Discounted price per unit
    
    // Get unit label from product meta - more thorough approach
    $product_id = $product->get_id();
    $unit_label = get_post_meta($product_id, 'unit_label', true);
    
    // Try fallback from parent if empty
    if (empty($unit_label) && $product->is_type('variation')) {
        $parent_id = $product->get_parent_id();
        $unit_label = get_post_meta($parent_id, 'unit_label', true);
    }
    
    // Try ACF if available and still empty
    if (empty($unit_label) && function_exists('get_field')) {
        $unit_label = get_field('unit_label', $product_id);
        if (empty($unit_label) && $product->is_type('variation')) {
            $parent_id = $product->get_parent_id();
            $unit_label = get_field('unit_label', $parent_id);
        }
    }
    
    // Default unit label if still empty
    $unit_label = !empty($unit_label) ? $unit_label : 'Paris'; // Default to 'Paris' if no unit label found
    $unit_text = ' ' . esc_html($unit_label);
    
    // Get MOQ from ACF field for case calculation
    $moq = 0;
    if (function_exists('get_field')) {
        $moq = intval(get_field('minimum_order_quanity', $product_id));
        // Try to get from parent if this is a variation and MOQ is not set
        if ($moq <= 0 && $product->is_type('variation')) {
            $parent_id = $product->get_parent_id();
            $moq = intval(get_field('minimum_order_quanity', $parent_id));
        }
    } else {
        // Fallback if ACF function doesn't exist
        $moq = intval(get_post_meta($product_id, 'minimum_order_quanity', true));
        if ($moq <= 0 && $product->is_type('variation')) {
            $parent_id = $product->get_parent_id();
            $moq = intval(get_post_meta($parent_id, 'minimum_order_quanity', true));
        }
    }
    
    // Debug information - uncomment to troubleshoot
    // error_log("Product ID: $product_id, Unit Label: $unit_label, MOQ: $moq");
    
    // Default to 1 if MOQ is still not valid
    $moq = ($moq > 0) ? $moq : 1;
    
    // Calculate cases
    $quantity = $item->get_quantity();
    $cases_html = '';
    if ($moq > 1 && $quantity >= $moq) {
        $cases = floor($quantity / $moq);
        if ($cases > 0) {
            $cases_html = ' <span class="case-info">(' . $cases . ' case' . ($cases != 1 ? 's' : '') . ')</span>';
        }
    }
    ?>
    <tr>
        <td class="bison-order-detail-pimage"><?php echo $image; ?></td>
        
        <td class="bison-order-item-name"><?php echo esc_html($item->get_name()); ?></td>
        <td class="bison-order-item-qty"><?php echo esc_html($quantity) . $unit_text . $cases_html; ?></td>
        <td class="bison-order-item-price"><?php echo wc_price($unit_price); ?></td>
        <!-- Discount Price Column -->
        
        <td class="bison-order-item-discount">- <?php echo wc_price($discount); ?></td>
        <td class="bison-order-item-gst"><?php echo wc_price($line_subtotal); ?></td>
       
        
        <td class="bison-order-item-gst">
		<?php 
    $line_total = $item->get_total(); // <-- Add this line
    if ( $line_total > 0 ) {
        $tax_percentage = ($line_tax / $line_total) * 100;
        echo wc_price($line_tax) . ' (' . round($tax_percentage, 2) . '%)';
    } else {
        echo wc_price($line_tax);
    }
?>

		</td>
   
        
        <td class="bison-order-item-total"><?php echo wc_price($total_price); ?></td>
    </tr>
    <?php
}
        ?>

    </tbody>
</table>

        
        <!-- Order Summary -->
        <div class="bison-order-summary">
            <div class="bison-order-summary-container">
                <div class="bison-order-summary-header">
                    <h2>Order Summary</h2>
                    <p>Placed: <strong><?php echo esc_html($order_date); ?></strong></p>
                </div>
                
                <!-- Billing Information -->
                <div class="bison-order-section">
                    <h3>Billing Information</h3>
                    <?php
                    // Get billing information
                    $gst_number = $order->get_meta('billing_gst_number');
                    $first_name = $order->get_billing_first_name();
                    $last_name = $order->get_billing_last_name();
                    $company = $order->get_billing_company();
                    $address_1 = $order->get_billing_address_1();
                    $address_2 = $order->get_billing_address_2();
                    $city = $order->get_billing_city();
                    $state_code = $order->get_billing_state();
                    $postcode = $order->get_billing_postcode();
                    $country_code = $order->get_billing_country();
                    $phone = $order->get_billing_phone();
                    $email = $order->get_billing_email();
                    
                    // Convert state code to full name
                    $states = WC()->countries->states;
                    $state_name = isset($states[$country_code][$state_code]) ? $states[$country_code][$state_code] : $state_code;
                    
                    // Convert country code to full name
                    $countries = WC()->countries->countries;
                    $country_name = isset($countries[$country_code]) ? $countries[$country_code] : $country_code;
                    ?>
                    <p>
                        <?php if (!empty($company)) : ?>
                            <?php echo esc_html($company); ?><br>
                        <?php endif; ?>
                        <?php echo esc_html($address_1); ?><br>
                        <?php if (!empty($address_2)) : ?>
                            <?php echo esc_html($address_2); ?><br>
                        <?php endif; ?>
                        <?php echo esc_html($city); ?><br>
                        <?php echo esc_html($state_name); ?><br>
                        <?php echo esc_html($postcode); ?><br>
                        <?php echo esc_html($country_name); ?><br>
                        <?php echo esc_html($first_name . ' ' . $last_name); ?><br>
                        <?php echo esc_html($phone); ?><br>
                    </p>
                    <p><strong>GST - <?php echo esc_html($gst_number ?: 'No GST Number'); ?></strong></p>
                </div>
                
                <!-- Shipping Information -->
                <div class="bison-order-section">
                    <h3>Shipping Information</h3>
                    <?php
                    // Get shipping information
                    
                    $shipping_gst = $order->get_meta('_shipping_gst');
                    $shipping_first_name = $order->get_shipping_first_name();
                    $shipping_last_name = $order->get_shipping_last_name();
                    $shipping_company = $order->get_shipping_company();
                    $shipping_address_1 = $order->get_shipping_address_1();
                    $shipping_address_2 = $order->get_shipping_address_2();
                    $shipping_city = $order->get_shipping_city();
                    $shipping_state_code = $order->get_shipping_state();
                    $shipping_postcode = $order->get_shipping_postcode();
                    $shipping_country_code = $order->get_shipping_country();
                    
                    // Convert state code to full name
                    $shipping_state_name = isset($states[$shipping_country_code][$shipping_state_code]) 
                        ? $states[$shipping_country_code][$shipping_state_code] 
                        : $shipping_state_code;
                    
                    // Convert country code to full name
                    $shipping_country_name = isset($countries[$shipping_country_code]) 
                        ? $countries[$shipping_country_code] 
                        : $shipping_country_code;
                    ?>
                    <p>
                        <?php if (!empty($shipping_company)) : ?>
                            <?php echo esc_html($shipping_company); ?><br>
                        <?php endif; ?>
                        <?php echo esc_html($shipping_address_1); ?><br>
                        <?php if (!empty($shipping_address_2)) : ?>
                            <?php echo esc_html($shipping_address_2); ?><br>
                        <?php endif; ?>
                        <?php echo esc_html($shipping_city); ?><br>
                        <?php echo esc_html($shipping_state_name); ?><br>
                        <?php echo esc_html($shipping_postcode); ?><br>
                        <?php echo esc_html($shipping_country_name); ?><br>
                        <?php echo esc_html($shipping_first_name . ' ' . $shipping_last_name); ?><br>
                        <?php echo esc_html($phone); ?><br>
						
                    </p>
					 <p><strong>GST - <?php echo esc_html($shipping_gst ?: 'No GST Number'); ?></strong></p>
                </div>
                
                <!-- Transportation Mode -->
               <div class="bison-order-section">
            <h3>Transportation Mode</h3>
            <?php
            // Get transportation mode from order meta
            $transportation_mode = $order->get_meta('transportation_mode');
            
            // If no transportation mode is set, default to Surface
            if (empty($transportation_mode)) {
                $transportation_mode = 'Surface';
            }
            ?>
            <p><?php echo esc_html($transportation_mode); ?></p>
        </div>
        
                
                <!-- Order Summary Table -->
                <table class="bison-order-summary-table">
                    <tr>
                        <td>Subtotal</td>
                        <td><?php echo wc_price($order->get_subtotal()); ?></td>
                    </tr>
                    <tr>
                        <td>Shipping & Handling</td>
                        <td>As Per Actual</td>
                    </tr>
                    <?php if ($order->get_total_discount() > 0) : ?>
					
					
                    <tr>
                        <td>Discount</td>
                        <td>-<?php echo wc_price($order->get_total_discount()); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <td>Estimated Tax</td>
                        <td><?php echo wc_price($order->get_total_tax()); ?></td>
                    </tr>
                    <tr class="bison-order-total">
                        <td><strong>Total</strong></td>
                        <td><strong><?php echo wc_price($order->get_total()); ?></strong></td>
                    </tr>

                </table>
            </div>
        </div>
    </div>
    
  
    <?php
}

/**
 * Add custom styling for the order received page
 */
function bison_order_received_styles() {
    ?>
    <style type="text/css">
        /* Order Received Page Styles */
       
        
        /* Order Header Styles */
        .bison-order-details-header {
            margin-bottom: 30px;
        }
        
        .bison-order-no-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background-color: #f8f8f8;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
        }
        
        .bison-order-no-barleft h4, 
        .bison-order-no-barright h4 {
            margin: 0 0 10px 0;
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }
        
        .bison-order-no-barright a {
            color: #b62b34;
            text-decoration: none;
            font-weight: 600;
        }
        
        .bison-order-no-barright a:hover {
            text-decoration: underline;
        }
        
        /* Order Container */
        .bison-order-container {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        /* Order Items Table Styles */
        .bison-order-items {
            flex: 1 1 70%;
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
			height: 100%;
        }
        
        .bison-order-items th, 
        .bison-order-items td {
            padding: 12px 15px;
            border: 1px solid #e1e1e1;
            text-align: center;
        }
        
        .bison-order-items th {
            background-color: #f8f8f8;
            font-weight: 600;
        }
        
        .bison-order-detail-pimage img{
                width: 100px;
    height: auto;
        }
        
        .bison-order-items th:first-child,
        .bison-order-items td:first-child {
            text-align: center;
        }
        
        /* Order Summary Styles */
        .bison-order-summary {
            flex: 1 1 27%;
        }
        
        .bison-order-summary-container {
            background-color: #f8f8f8;
            padding: 20px;
            border-radius: 4px;
            border: 1px solid #e0e0e0;
        }
        
        .bison-order-summary-header {
            margin-bottom: 20px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 10px;
        }
        
        .bison-order-summary-header h2 {
            margin-top: 0;
            margin-bottom: 5px;
            font-size: 20px;
            color: #333;
        }
        
        .bison-order-section {
            margin-bottom: 20px;
        }
        
        .bison-order-section h3 {
            font-size: 16px;
            margin-bottom: 10px;
            color: #333;
        }
        
        .bison-order-section p {
            margin: 0 0 5px 0;
            font-size: 14px;
            line-height: 1.5;
        }
        
        /* Order Summary Table */
        .bison-order-summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        .bison-order-summary-table tr {
            border-bottom: 1px solid #e0e0e0;
        }
        
        .bison-order-summary-table tr:last-child {
            border-bottom: none;
        }
        
        .bison-order-summary-table td {
            padding: 8px 0;
        }
        
        .bison-order-summary-table td:last-child {
            text-align: right;
        }
        
        .bison-order-total {
            font-weight: 600;
            font-size: 16px;
            color: #b62b34;
        }
        
        /* Action Buttons */
        .bison-order-received-actions {
                display: flex
;
    justify-content: center;
    margin-top: 0px;
    gap: 16px;
    margin-bottom: 40px;
        }
        
        .bison-button {
            padding: 12px 25px;
            background-color: #b62b34;
            color: white !important;
            text-decoration: none;
            font-weight: 600;
            border-radius: 4px;
            display: inline-block;
        }
        
        .bison-button:hover {
            background-color: #9e2329;
            color: white !important;
            text-decoration: none;
        }
        
        /* Hide default WooCommerce elements */
        .woocommerce-order-details,
        .woocommerce-customer-details,
        .woocommerce-order-downloads,
        .woocommerce-bacs-bank-details,
        .woocommerce-order-overview {
            display: none !important;
        }
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .bison-order-container {
                flex-direction: column;
            }
            
            .bison-order-items, 
            .bison-order-summary {
                flex: 1 1 100%;
            }
            
            .bison-order-no-bar {
                flex-direction: column;
                text-align: center;
            }
            
            .bison-order-no-barright {
                margin-top: 10px;
            }
            
            .bison-order-received-actions {
                flex-direction: column;
                gap: 15px;
            }
            
            .bison-button {
                text-align: center;
            }
        }
    </style>
    <?php
}

// Add a script to hide any remaining default WooCommerce elements
add_action('wp_footer', 'bison_hide_default_order_received_elements');
function bison_hide_default_order_received_elements() {
    if (!is_wc_endpoint_url('order-received')) {
        return;
    }
    ?>
    <script type="text/javascript">
    jQuery(document).ready(function($) {
        // Hide any remaining WooCommerce elements
        $('.woocommerce-order-overview, .woocommerce-order > p:first-child').hide();
        $('.woocommerce-order-details, .woocommerce-customer-details').hide();
    });
    </script>
    <?php
}

// Finally, disable WooCommerce styles on the order-received page to prevent conflicts
add_action('wp_enqueue_scripts', 'bison_disable_woocommerce_styles_on_order_received', 100);
function bison_disable_woocommerce_styles_on_order_received() {
    if (is_wc_endpoint_url('order-received')) {
        wp_dequeue_style('woocommerce-layout');
        wp_dequeue_style('woocommerce-smallscreen');
        wp_dequeue_style('woocommerce-general');
    }
}

/***********Perfoma Invoice***************/



/**********Version 2 Multi location inventory management****************/

/**
 * Multi-Location Inventory Management for WooCommerce
 * 
 * This extension adds the ability to:
 * 1. Define multiple inventory locations
 * 2. Manage stock per location
 * 3. Import/export location inventory data via CSV
 * 4. Generate location-specific proforma invoices
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Location Management
 */
class BisonLife_Multi_Location {
    private static $instance = null;
    
    public static function get_instance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    

    
    /**
     * Add admin menu items
     */
   /**
 * Fix for Admin Menu Registration - Corrected Syntax
 */

// In your BisonLife_Multi_Location class, make these changes:

private function __construct() {
    // Admin menu
    add_action('admin_menu', array($this, 'add_admin_menu'));
    
    // Add product meta fields
    add_action('woocommerce_product_options_inventory_product_data', array($this, 'add_location_inventory_fileds'));
    add_action('woocommerce_process_product_meta', array($this, 'save_location_inventory_fields'));
    
    // Manage stock during order processing
    add_action('woocommerce_reduce_order_stock', array($this, 'reduce_location_stock_from_order'));
    add_action('woocommerce_restore_order_stock', array($this, 'restore_location_stock_from_order'));
    
    // Register Ajax handlers for bulk imports/exports
    add_action('wp_ajax_bisonlife_export_location_inventory', array($this, 'handle_export_location_inventory'));
    add_action('wp_ajax_bisonlife_import_location_inventory', array($this, 'handle_import_location_inventory'));
    
    // Enqueue admin scripts
    add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
    
    // Add this filter within the method, not directly in the class
    add_action('admin_init', array($this, 'handle_admin_init'));
}

// Add this new method to your class
public function handle_admin_init() {
    if (isset($_GET['page']) && strpos($_GET['page'], 'bisonlife-locations') === 0) {
        // Handle the tab parameter for submenu links
        if (isset($_GET['page']) && $_GET['page'] !== 'bisonlife-locations') {
            $parts = explode('&', $_GET['page']);
            if (count($parts) > 1) {
                $_GET['page'] = $parts[0];
                parse_str($parts[1], $vars);
                foreach ($vars as $key => $value) {
                    $_GET[$key] = $value;
                }
            }
        }
    }
}

// Update your menu registration method
public function add_admin_menu() {
    // This is the corrected code that will make the menu appear
    add_menu_page(
        'Location Inventory', 
        'Location Inventory', 
        'manage_woocommerce', 
        'bisonlife-locations', 
        array($this, 'locations_page'),
        'dashicons-location',
        58  // Position after WooCommerce
    );
    
    // Add submenu items
    add_submenu_page(
        'bisonlife-locations',
        'Manage Locations',
        'Manage Locations',
        'manage_woocommerce',
        'bisonlife-locations',
        array($this, 'locations_page')
    );
    
    add_submenu_page(
        'bisonlife-locations',
        'Import/Export',
        'Import/Export',
        'manage_woocommerce',
        'bisonlife-locations&tab=import-export',
        array($this, 'locations_page')
    );
    
    add_submenu_page(
        'bisonlife-locations',
        'Settings',
        'Settings',
        'manage_woocommerce',
        'bisonlife-locations&tab=settings',
        array($this, 'locations_page')
    );
}
    
    /**
     * Enqueue admin scripts
     */
    public function enqueue_admin_scripts($hook) {
        if ($hook == 'woocommerce_page_bisonlife-locations' || $hook == 'post.php') {
            wp_enqueue_script('bisonlife-location-inventory', plugins_url('assets/js/location-inventory.js', __FILE__), array('jquery'), '1.0.0', true);
            wp_localize_script('bisonlife-location-inventory', 'bisonlifeLocations', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('bisonlife-location-inventory'),
                'locations' => $this->get_all_locations()
            ));
            
            wp_enqueue_style('bisonlife-admin-css', plugins_url('assets/css/admin.css', __FILE__));
        }
    }
    
    /**
     * Display locations management page
     */
    public function locations_page() {
        $tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'locations';
        
        ?>
        <div class="wrap bisonlife-locations">
            <h1>Location Inventory Management</h1>
            
            <nav class="nav-tab-wrapper woo-nav-tab-wrapper">
                <a href="<?php echo admin_url('admin.php?page=bisonlife-locations&tab=locations'); ?>" class="nav-tab <?php echo $tab == 'locations' ? 'nav-tab-active' : ''; ?>">Manage Locations</a>
                <a href="<?php echo admin_url('admin.php?page=bisonlife-locations&tab=import-export'); ?>" class="nav-tab <?php echo $tab == 'import-export' ? 'nav-tab-active' : ''; ?>">Import/Export</a>
                <a href="<?php echo admin_url('admin.php?page=bisonlife-locations&tab=settings'); ?>" class="nav-tab <?php echo $tab == 'settings' ? 'nav-tab-active' : ''; ?>">Settings</a>
            </nav>
            
            <div class="tab-content">
                <?php
                if ($tab == 'locations') {
                    $this->locations_tab();
                } else if ($tab == 'import-export') {
                    $this->import_export_tab();
                } else if ($tab == 'settings') {
                    $this->settings_tab();
                }
                ?>
            </div>
        </div>
        <?php
    }
    
    /**
     * Display Locations Tab
     */
    public function locations_tab() {
        // Handle location CRUD operations
        if (isset($_POST['bisonlife_add_location']) && wp_verify_nonce($_POST['bisonlife_location_nonce'], 'bisonlife_location_actions')) {
            $this->add_location($_POST['location_name'], $_POST['location_address']);
            echo '<div class="notice notice-success"><p>Location added successfully.</p></div>';
        }
        
        if (isset($_POST['bisonlife_edit_location']) && wp_verify_nonce($_POST['bisonlife_location_nonce'], 'bisonlife_location_actions')) {
            $this->update_location($_POST['location_id'], $_POST['location_name'], $_POST['location_address']);
            echo '<div class="notice notice-success"><p>Location updated successfully.</p></div>';
        }
        
        if (isset($_GET['delete_location']) && isset($_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'delete_location')) {
            $this->delete_location(intval($_GET['delete_location']));
            echo '<div class="notice notice-success"><p>Location deleted successfully.</p></div>';
        }
        
        // Get all locations
        $locations = $this->get_all_locations();
        
        // Display locations table
        ?>
        <div class="bisonlife-locations-container">
            <h2>Inventory Locations</h2>
            
            <table class="widefat striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Location Name</th>
                        <th>Address</th>
                        <th>Products</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($locations)): ?>
                        <tr>
                            <td colspan="5">No locations defined yet. Add your first location below.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($locations as $id => $location): ?>
                            <tr>
                                <td><?php echo $id; ?></td>
                                <td><?php echo esc_html($location['name']); ?></td>
                                <td><?php echo esc_html($location['address']); ?></td>
                                <td>
                                    <?php 
                                    $count = $this->count_products_at_location($id);
                                    echo $count;
                                    ?>
                                </td>
                                <td>
                                    <a href="#" class="edit-location" data-id="<?php echo $id; ?>" data-name="<?php echo esc_attr($location['name']); ?>" data-address="<?php echo esc_attr($location['address']); ?>">Edit</a> | 
                                    <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=bisonlife-locations&delete_location=' . $id), 'delete_location'); ?>" class="delete-location" onclick="return confirm('Are you sure you want to delete this location? This will remove all inventory data for this location!');">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <div class="bisonlife-location-form">
                <h3>Add New Location</h3>
                <form method="post" action="">
                    <?php wp_nonce_field('bisonlife_location_actions', 'bisonlife_location_nonce'); ?>
                    <div class="form-field">
                        <label for="location_name">Location Name</label>
                        <input type="text" name="location_name" id="location_name" required>
                    </div>
                    <div class="form-field">
                        <label for="location_address">Address</label>
                        <textarea name="location_address" id="location_address" rows="3"></textarea>
                    </div>
                    <div class="form-field">
                        <button type="submit" name="bisonlife_add_location" class="button button-primary">Add Location</button>
                    </div>
                </form>
            </div>
            
            <div class="bisonlife-location-edit-form" style="display:none;">
                <h3>Edit Location</h3>
                <form method="post" action="">
                    <?php wp_nonce_field('bisonlife_location_actions', 'bisonlife_location_nonce'); ?>
                    <input type="hidden" name="location_id" id="edit_location_id">
                    <div class="form-field">
                        <label for="edit_location_name">Location Name</label>
                        <input type="text" name="location_name" id="edit_location_name" required>
                    </div>
                    <div class="form-field">
                        <label for="edit_location_address">Address</label>
                        <textarea name="location_address" id="edit_location_address" rows="3"></textarea>
                    </div>
                    <div class="form-field">
                        <button type="submit" name="bisonlife_edit_location" class="button button-primary">Update Location</button>
                        <button type="button" class="button cancel-edit">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
        
        <script type="text/javascript">
            jQuery(document).ready(function($) {
                $('.edit-location').click(function(e) {
                    e.preventDefault();
                    const id = $(this).data('id');
                    const name = $(this).data('name');
                    const address = $(this).data('address');
                    
                    $('#edit_location_id').val(id);
                    $('#edit_location_name').val(name);
                    $('#edit_location_address').val(address);
                    
                    $('.bisonlife-location-form').hide();
                    $('.bisonlife-location-edit-form').show();
                });
                
                $('.cancel-edit').click(function() {
                    $('.bisonlife-location-edit-form').hide();
                    $('.bisonlife-location-form').show();
                });
            });
        </script>
        <?php
    }
    
    /**
     * Display Import/Export Tab
     */
    public function import_export_tab() {
        ?>
        <div class="bisonlife-import-export-container">
            <h2>Import/Export Inventory Data</h2>
            
            <div class="bisonlife-export-section">
                <h3>Export Inventory Data</h3>
                <p>Generate a CSV file with current inventory data for all locations.</p>
                
                <form method="post" action="<?php echo admin_url('admin-ajax.php'); ?>">
                    <input type="hidden" name="action" value="bisonlife_export_location_inventory">
                    <?php wp_nonce_field('bisonlife_export_inventory', 'bisonlife_export_nonce'); ?>
                    
                    <div class="form-field">
                        <label for="export_location">Location:</label>
                        <select name="export_location" id="export_location">
                            <option value="all">All Locations</option>
                            <?php foreach ($this->get_all_locations() as $id => $location): ?>
                                <option value="<?php echo $id; ?>"><?php echo esc_html($location['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-field">
                        <button type="submit" class="button button-primary">Export CSV</button>
                    </div>
                </form>
            </div>
            
            <div class="bisonlife-import-section">
                <h3>Import Inventory Data</h3>
                <p>Upload a CSV file to update inventory data for multiple products and locations at once.</p>
                
                <form method="post" action="<?php echo admin_url('admin-ajax.php'); ?>" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="bisonlife_import_location_inventory">
                    <?php wp_nonce_field('bisonlife_import_inventory', 'bisonlife_import_nonce'); ?>
                    
                    <div class="form-field">
                        <label for="import_file">CSV File:</label>
                        <input type="file" name="import_file" id="import_file" accept=".csv" required>
                    </div>
                    
                    <div class="form-field">
                        <button type="submit" class="button button-primary">Import CSV</button>
                    </div>
                </form>
                
                <div class="import-template">
                    <h4>CSV Template</h4>
                    <p>Your CSV file should have the following columns:</p>
                    <ul>
                        <li><strong>product_id</strong> or <strong>sku</strong> - Product identifier</li>
                        <li><strong>location_id</strong> - Location ID (see Locations tab)</li>
                        <li><strong>stock</strong> - Quantity in stock</li>
                    </ul>
                    
                    <p><a href="#" id="download-template" class="button">Download Template</a></p>
                </div>
            </div>
        </div>
        
        <script type="text/javascript">
            jQuery(document).ready(function($) {
                $('#download-template').click(function(e) {
                    e.preventDefault();
                    
                    // Create CSV content
                    let csvContent = "product_id,sku,location_id,stock\n";
                    csvContent += "123,,1,10\n";
                    csvContent += ",ABC-123,2,5\n";
                    
                    // Create download link
                    const blob = new Blob([csvContent], { type: 'text/csv' });
                    const url = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = url;
                    a.download = 'location_inventory_template.csv';
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(url);
                });
            });
        </script>
        <?php
    }
    
    /**
     * Display Settings Tab
     */
    public function settings_tab() {
        // Save settings
        if (isset($_POST['bisonlife_save_settings']) && wp_verify_nonce($_POST['bisonlife_settings_nonce'], 'bisonlife_save_settings')) {
            $default_location = isset($_POST['default_location']) ? intval($_POST['default_location']) : 0;
            update_option('bisonlife_default_location', $default_location);
            
            $automatic_allocation = isset($_POST['automatic_allocation']) ? 'yes' : 'no';
            update_option('bisonlife_automatic_allocation', $automatic_allocation);
            
            $subtract_stock = isset($_POST['subtract_stock']) ? 'yes' : 'no';
            update_option('bisonlife_subtract_location_stock', $subtract_stock);
            
            echo '<div class="notice notice-success"><p>Settings saved successfully.</p></div>';
        }
        
        // Get current settings
        $default_location = get_option('bisonlife_default_location', 0);
        $automatic_allocation = get_option('bisonlife_automatic_allocation', 'yes');
        $subtract_stock = get_option('bisonlife_subtract_location_stock', 'yes');
        
        ?>
        <div class="bisonlife-settings-container">
            <h2>Multi-Location Inventory Settings</h2>
            
            <form method="post" action="">
                <?php wp_nonce_field('bisonlife_save_settings', 'bisonlife_settings_nonce'); ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">Default Location</th>
                        <td>
                            <select name="default_location">
                                <option value="0" <?php selected($default_location, 0); ?>>None</option>
                                <?php foreach ($this->get_all_locations() as $id => $location): ?>
                                    <option value="<?php echo $id; ?>" <?php selected($default_location, $id); ?>><?php echo esc_html($location['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <p class="description">Select the default location for new products.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Automatic Stock Allocation</th>
                        <td>
                            <label for="automatic_allocation">
                                <input type="checkbox" name="automatic_allocation" id="automatic_allocation" <?php checked($automatic_allocation, 'yes'); ?>>
                                Automatically allocate order items to locations based on stock availability
                            </label>
                            <p class="description">If enabled, the system will automatically decide which location to use for each order item.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Reduce Location Stock</th>
                        <td>
                            <label for="subtract_stock">
                                <input type="checkbox" name="subtract_stock" id="subtract_stock" <?php checked($subtract_stock, 'yes'); ?>>
                                Subtract stock from locations when an order is placed
                            </label>
                            <p class="description">If enabled, stock levels at each location will be reduced when orders are processed.</p>
                        </td>
                    </tr>
                </table>
                
                <p class="submit">
                    <button type="submit" name="bisonlife_save_settings" class="button button-primary">Save Settings</button>
                </p>
            </form>
        </div>
        <?php
    }
    
    /**
     * Add location inventory fields to product inventory tab
     */
    public function add_location_inventory_fields() {
        global $post;
        $product_id = $post->ID;
        $locations = $this->get_all_locations();
        
        if (empty($locations)) {
            echo '<div class="options_group">';
            echo '<p class="form-field">';
            echo '<label>Multi-Location Inventory</label>';
            echo '<span style="display:block;">No locations defined. <a href="' . admin_url('admin.php?page=bisonlife-locations') . '">Manage Locations</a></span>';
            echo '</p>';
            echo '</div>';
            return;
        }
        
        // Get location stock levels
        $location_stock = $this->get_product_location_stock($product_id);
        
        echo '<div class="options_group location-inventory-fields">';
        echo '<p class="form-field"><strong>Location Inventory</strong></p>';
        
        foreach ($locations as $id => $location) {
            $stock = isset($location_stock[$id]) ? $location_stock[$id] : 0;
            
            echo '<p class="form-field">';
            echo '<label for="location_stock_' . $id . '">' . esc_html($location['name']) . '</label>';
            echo '<input type="number" class="short" name="location_stock[' . $id . ']" id="location_stock_' . $id . '" value="' . $stock . '" min="0" step="1">';
            echo '</p>';
        }
        
        echo '</div>';
    }
    
    /**
     * Save location inventory fields
     */
    public function save_location_inventory_fields($product_id) {
        if (isset($_POST['location_stock']) && is_array($_POST['location_stock'])) {
            $location_stock = $this->get_product_location_stock($product_id);
            
            foreach ($_POST['location_stock'] as $location_id => $stock) {
                $location_id = intval($location_id);
                $stock = max(0, intval($stock));
                $location_stock[$location_id] = $stock;
            }
            
            update_post_meta($product_id, '_location_stock', $location_stock);
            
            // Update main stock level if "manage stock" is enabled
            $product = wc_get_product($product_id);
            if ($product && $product->get_manage_stock()) {
                $total_stock = array_sum($location_stock);
                $product->set_stock_quantity($total_stock);
                $product->save();
            }
        }
    }
    
    /**
     * Handle Ajax export of location inventory
     */
    public function handle_export_location_inventory() {
        // Verify permissions
        if (!current_user_can('manage_woocommerce')) {
            wp_die('Unauthorized');
        }
        
        // Verify nonce
        if (!isset($_POST['bisonlife_export_nonce']) || !wp_verify_nonce($_POST['bisonlife_export_nonce'], 'bisonlife_export_inventory')) {
            wp_die('Invalid request');
        }
        
        $location_id = isset($_POST['export_location']) ? sanitize_text_field($_POST['export_location']) : 'all';
        
        // Set headers for CSV download
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename=location_inventory_export_' . date('Y-m-d') . '.csv');
        header('Pragma: no-cache');
        
        // Create output stream
        $output = fopen('php://output', 'w');
        
        // Add CSV headers
        fputcsv($output, array('product_id', 'sku', 'product_name', 'location_id', 'location_name', 'stock'));
        
        // Query all products with stock management
        $args = array(
            'post_type' => 'product',
            'posts_per_page' => -1,
            'meta_query' => array(
                array(
                    'key' => '_manage_stock',
                    'value' => 'yes',
                    'compare' => '='
                )
            )
        );
        
        $products = new WP_Query($args);
        
        if ($products->have_posts()) {
            while ($products->have_posts()) {
                $products->the_post();
                $product_id = get_the_ID();
                $product = wc_get_product($product_id);
                
                $location_stock = $this->get_product_location_stock($product_id);
                
                foreach ($location_stock as $loc_id => $stock) {
                    // Skip if filtering by location and not matching
                    if ($location_id !== 'all' && $location_id != $loc_id) {
                        continue;
                    }
                    
                    $locations = $this->get_all_locations();
                    $location_name = isset($locations[$loc_id]) ? $locations[$loc_id]['name'] : 'Unknown';
                    
                    // Add row to CSV
                    fputcsv($output, array(
                        $product_id,
                        $product->get_sku(),
                        $product->get_name(),
                        $loc_id,
                        $location_name,
                        $stock
                    ));
                }
            }
        }
        
        wp_reset_postdata();
        fclose($output);
        exit;
    }
    
    /**
     * Handle Ajax import of location inventory
     */
    public function handle_import_location_inventory() {
        // Verify permissions
        if (!current_user_can('manage_woocommerce')) {
            wp_die('Unauthorized');
        }
        
        // Verify nonce
        if (!isset($_POST['bisonlife_import_nonce']) || !wp_verify_nonce($_POST['bisonlife_import_nonce'], 'bisonlife_import_inventory')) {
            wp_die('Invalid request');
        }
        
        // Check if file is uploaded
        if (!isset($_FILES['import_file']) || $_FILES['import_file']['error'] !== UPLOAD_ERR_OK) {
            wp_die('No file uploaded or upload error');
        }
        
        // Process CSV file
        $file = $_FILES['import_file']['tmp_name'];
        $handle = fopen($file, 'r');
        
        if (!$handle) {
            wp_die('Could not open file');
        }
        
        // Get headers and validate
        $headers = fgetcsv($handle);
        $required_columns = array('location_id', 'stock');
        $id_columns = array('product_id', 'sku');
        
        $has_required = true;
        foreach ($required_columns as $column) {
            if (!in_array($column, $headers)) {
                $has_required = false;
                break;
            }
        }
        
        $has_id = false;
        foreach ($id_columns as $column) {
            if (in_array($column, $headers)) {
                $has_id = true;
                break;
            }
        }
        
        if (!$has_required || !$has_id) {
            fclose($handle);
            wp_die('CSV file is missing required columns. Please use the template provided.');
        }
        
        // Map column indices
        $column_map = array();
        foreach ($headers as $index => $header) {
            $column_map[$header] = $index;
        }
        
        // Process data rows
        $processed = 0;
        $errors = array();
        
        while (($data = fgetcsv($handle)) !== false) {
            // Identify product
            $product_id = null;
            
            if (isset($column_map['product_id']) && !empty($data[$column_map['product_id']])) {
                $product_id = intval($data[$column_map['product_id']]);
            } else if (isset($column_map['sku']) && !empty($data[$column_map['sku']])) {
                $sku = sanitize_text_field($data[$column_map['sku']]);
                $product_id = wc_get_product_id_by_sku($sku);
            }
            
            if (!$product_id) {
                $errors[] = sprintf('Could not identify product in row %d', $processed + 2);
                continue;
            }
            
            // Get location and stock
            $location_id = isset($column_map['location_id']) ? intval($data[$column_map['location_id']]) : 0;
            $stock = isset($column_map['stock']) ? max(0, intval($data[$column_map['stock']])) : 0;
            
            // Validate location
            $locations = $this->get_all_locations();
            if (!isset($locations[$location_id])) {
                $errors[] = sprintf('Invalid location ID %d in row %d', $location_id, $processed + 2);
                continue;
            }
            
            // Update location stock
            $location_stock = $this->get_product_location_stock($product_id);
            $location_stock[$location_id] = $stock;
            update_post_meta($product_id, '_location_stock', $location_stock);
            
            // Update main stock if "manage stock" is enabled
            $product = wc_get_product($product_id);
            if ($product && $product->get_manage_stock()) {
                $total_stock = array_sum($location_stock);
                $product->set_stock_quantity($total_stock);
                $product->save();
            }
            
            $processed++;
        }
        
        fclose($handle);
        
        // Redirect back with status message
        $redirect_url = admin_url('admin.php?page=bisonlife-locations&tab=import-export');
        
        if (!empty($errors)) {
            $error_message = sprintf('Import completed with %d errors: %s', count($errors), implode(', ', array_slice($errors, 0, 3)));
            if (count($errors) > 3) {
                $error_message .= sprintf(' and %d more', count($errors) - 3);
            }
            wp_redirect(add_query_arg('error', urlencode($error_message), $redirect_url));
        } else {
            wp_redirect(add_query_arg('success', urlencode(sprintf('Successfully imported inventory data for %d products', $processed)), $redirect_url));
        }
        
        exit;
    }
    
    /**
     * Reduce location stock when order is placed
     */
    public function reduce_location_stock_from_order($order) {
        if (get_option('bisonlife_subtract_location_stock', 'yes') !== 'yes') {
            return;
        }
        
        // Get order items
        $items = $order->get_items();
        
        // For each item, determine location and reduce stock
        foreach ($items as $item) {
            $product_id = $item->get_product_id();
            $qty = $item->get_quantity();
            
            // Get product location data
            $location_stock = $this->get_product_location_stock($product_id);
            
            // Skip if no location stock defined
            if (empty($location_stock)) {
                continue;
            }
            
            // Determine which location(s) to use
            if (get_option('bisonlife_automatic_allocation', 'yes') === 'yes') {
                // Automatic allocation - try to find the best location(s)
                $remaining_qty = $qty;
                
                // Sort locations by stock (highest first)
                arsort($location_stock);
                
                foreach ($location_stock as $location_id => $stock) {
                    if ($stock <= 0) {
                        continue;
                    }
                    
                    $reduce_amount = min($stock, $remaining_qty);
                    
                    if ($reduce_amount > 0) {
                        // Reduce stock at this location
                        $location_stock[$location_id] -= $reduce_amount;
                        
                        // Save location with order item for later reference
                        wc_add_order_item_meta($item->get_id(), '_location_id', $location_id);
                        wc_add_order_item_meta($item->get_id(), '_location_qty', $reduce_amount);
                        
                        $remaining_qty -= $reduce_amount;
                        
                        if ($remaining_qty <= 0) {
                            break;
                        }
                    }
                }
                
                // Update the product's location stock
                update_post_meta($product_id, '_location_stock', $location_stock);
            } else {
                // Manual allocation - use product's primary location
                $product = wc_get_product($product_id);
                $primary_location = $product ? $product->get_meta('product_location') : '';
                
                if (!empty($primary_location) && isset($location_stock[$primary_location]) && $location_stock[$primary_location] >= $qty) {
                    // Reduce stock at primary location
                    $location_stock[$primary_location] -= $qty;
                    update_post_meta($product_id, '_location_stock', $location_stock);
                    
                    // Save location with order item
                    wc_add_order_item_meta($item->get_id(), '_location_id', $primary_location);
                    wc_add_order_item_meta($item->get_id(), '_location_qty', $qty);
                } else {
                    // Fall back to automatic allocation if primary location doesn't have enough stock
                    $remaining_qty = $qty;
                    arsort($location_stock);
                    
                    foreach ($location_stock as $location_id => $stock) {
                        if ($stock <= 0) {
                            continue;
                        }
                        
                        $reduce_amount = min($stock, $remaining_qty);
                        
                        if ($reduce_amount > 0) {
                            // Reduce stock at this location
                            $location_stock[$location_id] -= $reduce_amount;
                            
                            // Save location with order item
                            wc_add_order_item_meta($item->get_id(), '_location_id', $location_id);
                            wc_add_order_item_meta($item->get_id(), '_location_qty', $reduce_amount);
                            
                            $remaining_qty -= $reduce_amount;
                            
                            if ($remaining_qty <= 0) {
                                break;
                            }
                        }
                    }
                    
                    // Update the product's location stock
                    update_post_meta($product_id, '_location_stock', $location_stock);
                }
            }
        }
    }
    
    /**
     * Restore location stock when order is cancelled/refunded
     */
    public function restore_location_stock_from_order($order) {
        if (get_option('bisonlife_subtract_location_stock', 'yes') !== 'yes') {
            return;
        }
        
        // Get order items
        $items = $order->get_items();
        
        // For each item, restore stock to original locations
        foreach ($items as $item) {
            $product_id = $item->get_product_id();
            
            // Get location data from order item meta
            $location_ids = wc_get_order_item_meta($item->get_id(), '_location_id', false);
            $location_qtys = wc_get_order_item_meta($item->get_id(), '_location_qty', false);
            
            if (empty($location_ids) || empty($location_qtys) || count($location_ids) !== count($location_qtys)) {
                continue;
            }
            
            // Get current location stock
            $location_stock = $this->get_product_location_stock($product_id);
            
            // Restore stock to each location
            for ($i = 0; $i < count($location_ids); $i++) {
                $location_id = $location_ids[$i];
                $qty = $location_qtys[$i];
                
                if (!isset($location_stock[$location_id])) {
                    $location_stock[$location_id] = 0;
                }
                
                $location_stock[$location_id] += $qty;
            }
            
            // Update location stock
            update_post_meta($product_id, '_location_stock', $location_stock);
            
            // Update main stock if "manage stock" is enabled
            $product = wc_get_product($product_id);
            if ($product && $product->get_manage_stock()) {
                $total_stock = array_sum($location_stock);
                $product->set_stock_quantity($total_stock);
                $product->save();
            }
        }
    }
    
    /**
     * Get all defined locations
     */
    public function get_all_locations() {
        $locations = get_option('bisonlife_locations', array());
        return is_array($locations) ? $locations : array();
    }
    
    /**
     * Add a new location
     */
    public function add_location($name, $address = '') {
        $locations = $this->get_all_locations();
        
        // Generate unique ID
        $id = 1;
        while (isset($locations[$id])) {
            $id++;
        }
        
        // Add new location
        $locations[$id] = array(
            'name' => sanitize_text_field($name),
            'address' => sanitize_textarea_field($address),
        );
        
        update_option('bisonlife_locations', $locations);
        return $id;
    }
    
    /**
     * Update an existing location
     */
    public function update_location($id, $name, $address = '') {
        $locations = $this->get_all_locations();
        $id = intval($id);
        
        if (!isset($locations[$id])) {
            return false;
        }
        
        $locations[$id] = array(
            'name' => sanitize_text_field($name),
            'address' => sanitize_textarea_field($address),
        );
        
        update_option('bisonlife_locations', $locations);
        return true;
    }
    
    /**
     * Delete a location
     */
    public function delete_location($id) {
        $locations = $this->get_all_locations();
        $id = intval($id);
        
        if (!isset($locations[$id])) {
            return false;
        }
        
        unset($locations[$id]);
        update_option('bisonlife_locations', $locations);
        
        // Update products using this location as default
        $default_location = get_option('bisonlife_default_location', 0);
        if ($default_location == $id) {
            update_option('bisonlife_default_location', 0);
        }
        
        return true;
    }
    
    /**
     * Get product stock levels by location
     */
    public function get_product_location_stock($product_id) {
        $location_stock = get_post_meta($product_id, '_location_stock', true);
        return is_array($location_stock) ? $location_stock : array();
    }
    
    /**
     * Count products at a specific location
     */
    public function count_products_at_location($location_id) {
        global $wpdb;
        
        $count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(DISTINCT post_id) 
             FROM {$wpdb->postmeta} 
             WHERE meta_key = '_location_stock' 
             AND meta_value LIKE %s",
            '%"' . intval($location_id) . '"%'
        ));
        
        return $count ? intval($count) : 0;
    }
}

// Initialize the location management
add_action('plugins_loaded', function() {
    BisonLife_Multi_Location::get_instance();
});

/**
 * Update the proforma invoice functionality to use location data
 */

// Update the existing proforma invoice handler
add_action('wp_ajax_generate_proforma_invoice_fpdf', 'handle_proforma_invoice_fpdf');
function handle_proforma_invoice_fpdf() {
    if (!current_user_can('manage_woocommerce')) {
        wp_die('Unauthorized');
    }

    $order_id = intval($_GET['order_id']);
    $order = wc_get_order($order_id);
    if (!$order) {
        wp_die('Order not found');
    }
    
    // Check if we need to generate all invoices
    $generate_all = isset($_GET['generate_all']) && $_GET['generate_all'] == 1;
    
    // Get specific location if provided
    $specific_location = isset($_GET['location']) ? sanitize_text_field($_GET['location']) : '';
    
    // Get all locations in the order
    $locations = get_order_product_locations($order_id);
    
    // If generate all is true, create a ZIP file with all invoices
    if ($generate_all && count($locations) > 1) {
        generate_all_location_invoices($order, $locations);
        exit;
    }
    
    // If specific location is provided, generate just that one
    if (!empty($specific_location)) {
        generate_location_invoice($order, $specific_location);
        exit;
    }
    
    // Default case: just one location or no location specified
    // In this case, generate a single invoice for the first location
    $location = !empty($locations) ? $locations[0] : 'Default';
    generate_location_invoice($order, $location);
    exit;
}

// Helper function to get unique product locations in an order
function get_order_product_locations($order_id) {
    $order = wc_get_order($order_id);
    if (!$order) return array();
    
    $locations = array();
    
    // Check for location assignment in order items first
    foreach ($order->get_items() as $item) {
        $location_ids = wc_get_order_item_meta($item->get_id(), '_location_id', false);
        
        if (!empty($location_ids)) {
            foreach ($location_ids as $location_id) {
                // Get location name
                $all_locations = get_option('bisonlife_locations', array());
                if (isset($all_locations[$location_id]) && !in_array($all_locations[$location_id]['name'], $locations)) {
                    $locations[] = $all_locations[$location_id]['name'];
                }
            }
        } else {
            // Fall back to product location
            $product = $item->get_product();
            if ($product) {
                $location = $product->get_meta('product_location');
                if (!empty($location) && !in_array($location, $locations)) {
                    $locations[] = $location;
                }
            }
        }
    }
    
    // If no locations found, add a default one
    if (empty($locations)) {
        $locations[] = 'Default';
    }
    
    return $locations;
}

// Function to generate invoice for a specific location
function generate_location_invoice($order, $location) {
    require_once get_template_directory() . '/lib/fpdf/fpdf.php';

    $order_id = $order->get_id();
    $pdf = new FPDF();
    $pdf->AddPage();
    define('FPDF_FONTPATH', get_template_directory() . '/lib/fpdf/font/');
    
    // Add custom fonts (assuming you've converted and uploaded them)
    // The files should be named: assistant.php, assistant.z, assistant-bold.php, assistant-bold.z
    $pdf->AddFont('Assistant', '', 'assistant.php');
	 $pdf->AddFont('Assistant', '', 'assistant.z');
	
	
	 // Add logo using WordPress HTTP API (most reliable method)
    $logo_url = 'https://bisonlife.in/dplogin/wp-content/uploads/2025/02/HearingProtection.png';
    $upload_dir = wp_upload_dir();
    $temp_file = $upload_dir['basedir'] . '/temp-logo.png';
    
    // Make sure we only try once
    $logo_added = false;
    
    // Download using WordPress HTTP API with SSL verification disabled
    $response = wp_remote_get($logo_url, array(
        'timeout' => 10,
        'sslverify' => false
    ));
    
    if (!is_wp_error($response) && wp_remote_retrieve_response_code($response) === 200) {
        $image_data = wp_remote_retrieve_body($response);
        
        if ($image_data) {
            file_put_contents($temp_file, $image_data);
            
            // Verify file exists and has content
            if (file_exists($temp_file) && filesize($temp_file) > 0) {
                try {
                    $pdf->Image($temp_file, 10, 10, 40);
                    $logo_added = true;
                } catch (Exception $e) {
                    // Logo couldn't be added, continue without it
                    error_log('FPDF Image Error: ' . $e->getMessage());
                }
            }
            
            // Clean up
            @unlink($temp_file);
        }
    }
    
    // If logo wasn't added, try a simple approach with direct URL
    if (!$logo_added) {
        try {
            // Some versions of FPDF can handle URLs directly
            $pdf->Image($logo_url, 10, 10, 40);
        } catch (Exception $e) {
            // If this fails too, continue without logo
            error_log('FPDF Direct URL Error: ' . $e->getMessage());
        }
    }
    
    $pdf->Ln(15);
    // Company Header
    $pdf->SetFont('Helvetica', '', 12);
    $pdf->Cell(190, 7, 'BISONLIFE INDIA PRIVATE LIMITED', 0, 1, 'C');
    $pdf->SetFont('Helvetica', '', 9);
    $pdf->Cell(190, 5, '10th Floor, No. 137/34, HMG Ambassador Building, Residency Road, Bangalore - 560025', 0, 1, 'C');
    $pdf->Cell(190, 5, 'Email: abhilash@bisonlife.com | GSTIN: 29AACLTB282M1ZV', 0, 1, 'C');
    $pdf->Ln(5);

    // Invoice Title and Info
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(190, 6, 'PROFORMA INVOICE - ' . esc_html($location), 0, 1, 'R');
    $pdf->Ln(2);

    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(95, 6, 'Invoice #: PI/' . date('y') . '/' . $order_id . '/' . substr(md5($location), 0, 4), 0, 0);
    $pdf->Cell(95, 6, 'Place of Supply: ' . $order->get_shipping_state(), 0, 1);
    $pdf->Cell(95, 6, 'Invoice Date: ' . wc_format_datetime($order->get_date_created(), 'd/m/Y'), 0, 0);
    $pdf->Cell(95, 6, 'Due Date: ' . date('d/m/Y'), 0, 1);
    $pdf->Cell(95, 6, 'Terms: Advance', 0, 0);
    $pdf->Cell(95, 6, 'P.O. #: ' . $order->get_order_number(), 0, 1);
    $pdf->Ln(5);

    // Billing and Shipping Address
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(95, 6, 'Bill To:', 1, 0, 'L');
    $pdf->Cell(95, 6, 'Ship To:', 1, 1, 'L');

    $pdf->SetFont('Arial', '', 10);
    $billing_address = preg_replace("/<br\W*?\/?>/", "\n", $order->get_formatted_billing_address());
    $shipping_address = $order->get_formatted_shipping_address() ?: $billing_address;
    $shipping_address = preg_replace("/<br\W*?\/?>/", "\n", $shipping_address);

    $y_start = $pdf->GetY();
    $pdf->MultiCell(95, 6, $billing_address, 1);
    $y_end = $pdf->GetY();
    $pdf->SetXY(105, $y_start);
    $pdf->MultiCell(95, 6, $shipping_address, 1);
    $pdf->Ln(5);

    // Table Headers
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(10, 8, '#', 1, 0, 'C');
    $pdf->Cell(60, 8, 'Item', 1, 0, 'C');
    $pdf->Cell(25, 8, 'HSN/SAC', 1, 0, 'C');
    $pdf->Cell(15, 8, 'Qty', 1, 0, 'C');
    $pdf->Cell(25, 8, 'Rate', 1, 0, 'C');
    $pdf->Cell(20, 8, 'Tax %', 1, 0, 'C');
    $pdf->Cell(35, 8, 'Total', 1, 1, 'C');

    // Table Content - Filter items by location
    $pdf->SetFont('Arial', '', 9);
    $i = 1;
    $sub_total = 0;
    $tax_total = 0;

    foreach ($order->get_items() as $item_id => $item) {
        $product = $item->get_product();
        
        // Get item location information
        $item_locations = get_item_locations($item);
        
        // Only include items from this location
        if (in_array($location, $item_locations)) {
            $qty = $item->get_quantity();
            $price = $item->get_total() / $qty;
            $hsn = $product ? ($product->get_meta('HSN') ?: 'NA') : 'NA';
            $tax = $item->get_total_tax();
            $total = $item->get_total() + $tax;
            $tax_percent = $tax > 0 ? round(($tax / $item->get_total()) * 100) : 0;

            $pdf->Cell(10, 6, $i++, 1);
            $pdf->Cell(60, 6, $item->get_name(), 1);
            $pdf->Cell(25, 6, $hsn, 1);
            $pdf->Cell(15, 6, $qty, 1);
            $pdf->Cell(25, 6, number_format($price, 2), 1);
            $pdf->Cell(20, 6, $tax_percent . '%', 1);
            $pdf->Cell(35, 6, number_format($total, 2), 1);
            $pdf->Ln();

            $sub_total += $item->get_total();
            $tax_total += $tax;
        }
    }

    $pdf->Ln(2);
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(160, 6, 'Sub Total', 0, 0, 'R');
    $pdf->Cell(30, 6, number_format($sub_total, 2), 0, 1, 'R');
    $pdf->Cell(160, 6, 'Tax', 0, 0, 'R');
    $pdf->Cell(30, 6, number_format($tax_total, 2), 0, 1, 'R');

    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(160, 8, 'Total', 0, 0, 'R');
    $pdf->Cell(30, 8, number_format($sub_total + $tax_total, 2), 0, 1, 'R');

    $pdf->Ln(8);
    $pdf->SetFont('Arial', '', 10);
    $pdf->MultiCell(190, 6, "Bank Details:\nAccount Name: M/S. BISONLIFE INDIA PVT LTD\nAccount Number: 736505001999\nIFSC: ICIC0007365\nBank: ICICI BANK LTD, Whitefield, Bangalore\nSWIFT: ICICINBBCTS", 0, 'L');

    $pdf->Ln(10);
    $pdf->SetFont('Arial', 'I', 9);
    $pdf->Cell(190, 6, 'This is a system generated invoice and does not require a signature.', 0, 1, 'C');

    $file_name = 'Proforma_Invoice_' . sanitize_file_name($location) . '_Order_' . $order_id . '.pdf';
    $pdf->Output('I', $file_name);
    exit;
}

// Helper function to get item locations
function get_item_locations($item) {
    $locations = array();
    
    // First check if location was assigned during order processing
    $location_ids = wc_get_order_item_meta($item->get_id(), '_location_id', false);
    
    if (!empty($location_ids)) {
        foreach ($location_ids as $location_id) {
            $all_locations = get_option('bisonlife_locations', array());
            if (isset($all_locations[$location_id])) {
                $locations[] = $all_locations[$location_id]['name'];
            }
        }
    } else {
        // Fall back to product location
        $product = $item->get_product();
        if ($product) {
            $location = $product->get_meta('product_location');
            if (!empty($location)) {
                $locations[] = $location;
            } else {
                $locations[] = 'Default';
            }
        } else {
            $locations[] = 'Default';
        }
    }
    
    return $locations;
}

// Function to generate all invoices as a ZIP file
function generate_all_location_invoices($order, $locations) {
    // Make sure we have the ZIP extension
    if (!class_exists('ZipArchive')) {
        wp_die('ZIP extension not available. Cannot generate multiple invoices.');
    }
    
    $order_id = $order->get_id();
    $upload_dir = wp_upload_dir();
    $temp_dir = $upload_dir['basedir'] . '/temp_invoices_' . $order_id . '_' . time();
    
    // Create temp directory
    if (!file_exists($temp_dir)) {
        mkdir($temp_dir, 0755, true);
    }
    
    // Get FPDF
    require_once get_template_directory() . '/lib/fpdf/fpdf.php';
    
    // Generate individual invoices
    foreach ($locations as $location) {
        // Create PDF for this location
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial', '', 10);

        // Company Header
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(190, 7, 'BISONLIFE INDIA PRIVATE LIMITED', 0, 1, 'C');
        $pdf->SetFont('Arial', '', 9);
        $pdf->Cell(190, 5, '10th Floor, No. 137/34, HMG Ambassador Building, Residency Road, Bangalore - 560025', 0, 1, 'C');
        $pdf->Cell(190, 5, 'Email: abhilash@bisonlife.com | GSTIN: 29AACLTB282M1ZV', 0, 1, 'C');
        $pdf->Ln(5);

        // Invoice Title and Info
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(190, 6, 'PROFORMA INVOICE - ' . esc_html($location), 0, 1, 'R');
        $pdf->Ln(2);

        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(95, 6, 'Invoice #: PI/' . date('y') . '/' . $order_id . '/' . substr(md5($location), 0, 4), 0, 0);
        $pdf->Cell(95, 6, 'Place of Supply: ' . $order->get_shipping_state(), 0, 1);
        $pdf->Cell(95, 6, 'Invoice Date: ' . wc_format_datetime($order->get_date_created(), 'd/m/Y'), 0, 0);
        $pdf->Cell(95, 6, 'Due Date: ' . date('d/m/Y'), 0, 1);
        $pdf->Cell(95, 6, 'Terms: Advance', 0, 0);
        $pdf->Cell(95, 6, 'P.O. #: ' . $order->get_order_number(), 0, 1);
        $pdf->Ln(5);

        // Generate the rest of the invoice content for this location...
        // [Code omitted for brevity - same as in generate_location_invoice()]

        // Save the file to our temp directory
        $file_name = 'Proforma_Invoice_' . sanitize_file_name($location) . '_Order_' . $order_id . '.pdf';
        $pdf->Output('F', $temp_dir . '/' . $file_name);
    }
    
    // Create a ZIP file with all the invoices
    $zip_file = $temp_dir . '/Proforma_Invoices_Order_' . $order_id . '.zip';
    $zip = new ZipArchive();
    if ($zip->open($zip_file, ZipArchive::CREATE) !== TRUE) {
        wp_die("Cannot create ZIP file");
    }
    
    // Add the files to the ZIP
    $files = glob($temp_dir . '/*.pdf');
    foreach ($files as $file) {
        $zip->addFile($file, basename($file));
    }
    $zip->close();
    
    // Send the ZIP file to the browser
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="' . basename($zip_file) . '"');
    header('Content-Length: ' . filesize($zip_file));
    header('Pragma: no-cache');
    header('Expires: 0');
    
    readfile($zip_file);
    
    // Clean up - remove all files in the temp directory
    array_map('unlink', glob($temp_dir . '/*'));
    rmdir($temp_dir);
    
    exit;
}


add_filter( 'woocommerce_return_to_shop_redirect', 'custom_return_to_shop_url' );
function custom_return_to_shop_url() {
    return home_url( '/new-order/' ); // Replace with your desired URL
}


/**
 * Add regional stock fields to all WooCommerce products (both simple and variable)
 * Plus quantity limitation based on available regional stock
 */

// ---- SIMPLE PRODUCT FUNCTIONS ----

// Display regional stock fields on simple product general tab
// ----- SIMPLE PRODUCTS -----
add_action('woocommerce_product_options_inventory_product_data', 'add_regional_stock_fields_to_simple_products');
function add_regional_stock_fields_to_simple_products() {
    echo '<div class="options_group regional-stock-fields">';
    
    // Add heading
    echo '<h4 style="padding-left: 12px; margin-bottom: 5px;">' . __('Regional Stock Levels', 'woocommerce') . '</h4>';
    
    // Bangalore Stock Field
    woocommerce_wp_text_input(
        array(
            'id' => 'bangalore_stock',
            'label' => __('Bangalore Stock', 'woocommerce'),
            'desc_tip' => 'true',
            'description' => __('Stock quantity in Bangalore location.', 'woocommerce'),
            'type' => 'number',
            'custom_attributes' => array(
                'step' => '1',
                'min' => '0'
            )
        )
    );
    
    // Chennai Stock Field
    woocommerce_wp_text_input(
        array(
            'id' => 'chennai_stock',
            'label' => __('Chennai Stock', 'woocommerce'),
            'desc_tip' => 'true',
            'description' => __('Stock quantity in Chennai location.', 'woocommerce'),
            'type' => 'number',
            'custom_attributes' => array(
                'step' => '1',
                'min' => '0'
            )
        )
    );
    
    // Mumbai Stock Field - NEW
    woocommerce_wp_text_input(
        array(
            'id' => 'mumbai_stock',
            'label' => __('Mumbai Stock', 'woocommerce'),
            'desc_tip' => 'true',
            'description' => __('Stock quantity in Mumbai location.', 'woocommerce'),
            'type' => 'number',
            'custom_attributes' => array(
                'step' => '1',
                'min' => '0'
            )
        )
    );
    
    echo '</div>';
}

// Save regional stock fields for simple products
add_action('woocommerce_process_product_meta', 'save_regional_stock_fields_for_simple_products');
function save_regional_stock_fields_for_simple_products($post_id) {
    // Bangalore Stock
    $bangalore_stock = isset($_POST['bangalore_stock']) ? sanitize_text_field($_POST['bangalore_stock']) : '';
    update_post_meta($post_id, 'bangalore_stock', $bangalore_stock);
    
    // Chennai Stock
    $chennai_stock = isset($_POST['chennai_stock']) ? sanitize_text_field($_POST['chennai_stock']) : '';
    update_post_meta($post_id, 'chennai_stock', $chennai_stock);
    
    // Mumbai Stock - NEW
    $mumbai_stock = isset($_POST['mumbai_stock']) ? sanitize_text_field($_POST['mumbai_stock']) : '';
    update_post_meta($post_id, 'mumbai_stock', $mumbai_stock);
}

// ----- VARIABLE PRODUCTS -----

// Display the custom fields on product variations
add_action('woocommerce_product_after_variable_attributes', 'regional_stock_fields_variation_setup', 10, 3);

// Save the custom fields from product variations
add_action('woocommerce_save_product_variation', 'regional_stock_fields_variation_save', 10, 2);

// Function to display the fields in admin for variable products
function regional_stock_fields_variation_setup($loop, $variation_data, $variation) {
    // Add a section heading
    echo '<div class="regional-stock-fields" style="border-top: 1px solid #eee; margin-top: 10px; padding-top: 10px;"><h4>Regional Stock Levels</h4>';
    
    // Bangalore Stock Field
    woocommerce_wp_text_input(
        array(
            'id' => 'bangalore_stock[' . $loop . ']',
            'label' => __('Bangalore Stock', 'woocommerce'),
            'desc_tip' => 'true',
            'description' => __('Stock quantity in Bangalore location.', 'woocommerce'),
            'value' => get_post_meta($variation->ID, 'bangalore_stock', true),
            'type' => 'number',
            'custom_attributes' => array(
                'step' => '1',
                'min' => '0'
            )
        )
    );
    
    // Chennai Stock Field
    woocommerce_wp_text_input(
        array(
            'id' => 'chennai_stock[' . $loop . ']',
            'label' => __('Chennai Stock', 'woocommerce'),
            'desc_tip' => 'true',
            'description' => __('Stock quantity in Chennai location.', 'woocommerce'),
            'value' => get_post_meta($variation->ID, 'chennai_stock', true),
            'type' => 'number',
            'custom_attributes' => array(
                'step' => '1',
                'min' => '0'
            )
        )
    );
    
    // Mumbai Stock Field - NEW
    woocommerce_wp_text_input(
        array(
            'id' => 'mumbai_stock[' . $loop . ']',
            'label' => __('Mumbai Stock', 'woocommerce'),
            'desc_tip' => 'true',
            'description' => __('Stock quantity in Mumbai location.', 'woocommerce'),
            'value' => get_post_meta($variation->ID, 'mumbai_stock', true),
            'type' => 'number',
            'custom_attributes' => array(
                'step' => '1',
                'min' => '0'
            )
        )
    );
    
    echo '</div>'; // Close the section
}

// Function to save the fields for variable products
function regional_stock_fields_variation_save($variation_id, $i) {
    // Bangalore Stock
    if(isset($_POST['bangalore_stock'][$i])) {
        update_post_meta($variation_id, 'bangalore_stock', sanitize_text_field($_POST['bangalore_stock'][$i]));
    }
    
    // Chennai Stock
    if(isset($_POST['chennai_stock'][$i])) {
        update_post_meta($variation_id, 'chennai_stock', sanitize_text_field($_POST['chennai_stock'][$i]));
    }
    
    // Mumbai Stock - NEW
    if(isset($_POST['mumbai_stock'][$i])) {
        update_post_meta($variation_id, 'mumbai_stock', sanitize_text_field($_POST['mumbai_stock'][$i]));
    }
}
// Display regional stock information on the product page for all product types
add_action('woocommerce_before_variations_form', 'display_regional_stock_info');
function display_regional_stock_info() {
    global $product;
    
    if($product->is_type('variable')) {
        // For variable products - show dynamic info based on selected variant
      echo '<div id="regional-stock-info" style="margin-bottom: 20px;">
        <h4 style="display:none;">' . __('Stock Availability', 'woocommerce') . '</h4>
        <p class="bangalore-stock" style="display:none;">' . __('Bangalore Stock:', 'woocommerce') . ' <span>-</span></p>
        <p class="chennai-stock" style="display:none;">' . __('Chennai Stock:', 'woocommerce') . ' <span>-</span></p>
        <p class="mumbai-stock" style="display:none;">' . __('Mumbai Stock:', 'woocommerce') . ' <span>-</span></p>
        <div class="stock-row">
		<div class="combined-stock"><p>' . __('In Stock:', 'woocommerce') . ' <span>-</span> Qty</p></div>
		<div class="minimum-order-qty"><p>' . __('Minimum Order:', 'woocommerce') . ' <span>' . (get_field('minimum_order_quanity', $product->get_id()) ?: 1) . '</span> Qty</p></div></div>
    </div>';
        
        // Add JavaScript to update the display when variant is changed
        ?>
        <script type="text/javascript">
       jQuery(document).ready(function($) {
    // Get all variation data for this product
    var variationData = <?php 
        $variations = $product->get_available_variations();
        $stock_data = array();
        
        foreach($variations as $variation) {
            $variation_id = $variation['variation_id'];
            $bangalore_stock = intval(get_post_meta($variation_id, 'bangalore_stock', true));
            $chennai_stock = intval(get_post_meta($variation_id, 'chennai_stock', true));
            $mumbai_stock = intval(get_post_meta($variation_id, 'mumbai_stock', true));
            $stock_data[$variation_id] = array(
                'bangalore' => $bangalore_stock,
                'chennai' => $chennai_stock,
                'mumbai' => $mumbai_stock,
                'combined' => $bangalore_stock + $chennai_stock + $mumbai_stock
            );
        }
        
        echo json_encode($stock_data);
    ?>;
    
    // Get minimum quantity from ACF field
    var defaultMinQty = <?php 
        global $product;
        $acf_min_quantity = get_field('minimum_order_quanity', $product->get_id());
        echo $acf_min_quantity; 
    ?>;
    
    // Debounce function
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func.apply(this, args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Get cart quantity for specific variation
    function getCartQuantity(variation_id) {
        var cartQty = 0;
        // This would need to be implemented based on your cart structure
        // Example:
        // $.ajax({
        //     url: wc_add_to_cart_params.ajax_url,
        //     type: 'POST',
        //     data: {
        //         action: 'get_cart_item_quantity',
        //         variation_id: variation_id
        //     },
        //     async: false,
        //     success: function(response) {
        //         if(response.success) {
        //             cartQty = response.data.quantity;
        //         }
        //     }
        // });
        return cartQty;
    }
    
    // Set max quantity based on available stock
    function updateMaxQuantity(variation_id) {
        if(!variationData[variation_id]) return;
        
        var maxStock = variationData[variation_id].combined;
        var $qtyInput = $('.wqpmb_input_text.qty');
// 		$qtyInput.val(defaultMinQty);
        var cartQty = getCartQuantity(variation_id);
        var remainingStock = maxStock - cartQty;
	
        
        // Calculate maximum valid quantity considering MOQ
        var maxValidQty;
        if (remainingStock < defaultMinQty) {
            maxValidQty = 0;
        } else {
            maxValidQty = Math.floor(remainingStock / defaultMinQty) * defaultMinQty;
        }
        
        // Update quantity input attributes
        $qtyInput.attr({
            'max': maxValidQty,
            'min': defaultMinQty,
            'step': 0
			
        });
        
        // Validate current quantity
        var currentQty = parseInt($qtyInput.val());
        if(isNaN(currentQty) || currentQty < defaultMinQty) {
            $qtyInput.val(defaultMinQty);
            currentQty = defaultMinQty;
        }
        
        // If current quantity is greater than max valid, reset to max valid quantity
        if(currentQty > maxValidQty) {
            if(maxValidQty >= defaultMinQty) {
                $qtyInput.val(maxValidQty);
            } else {
                $qtyInput.val(0);
                alert('Cannot add more items. Remaining quantity (' + remainingStock + ') is less than the minimum order quantity (' + defaultMinQty + ').');
            }
            currentQty = $qtyInput.val();
        }
        
        // Update the plain input
        $('.wqpmb_plain_input').text(currentQty);
        
        // Enable/disable add to cart button
        if(maxValidQty <= 0) {
            $('.single-product .woocommerce-variation-add-to-cart .button').prop('disabled', true);
        } else {
            $('.single-product .woocommerce-variation-add-to-cart .button').prop('disabled', false);
        }
    }
    
    // Quantity validation function
    var validateQuantity = debounce(function($input) {
		
        var variation_id = $('input[name="variation_id"]').val();
        if(!variation_id || !variationData[variation_id]) return;
        
        var maxStock = variationData[variation_id].combined;
        var cartQty = getCartQuantity(variation_id);
        var remainingStock = maxStock - cartQty;
        var minQty = defaultMinQty;
        var currentQty = parseInt($input.val());
        
        // Ensure we have a valid number
        if (isNaN(currentQty) || currentQty < 0) {
            currentQty = minQty;
            $input.val(minQty);
            return;
        }
        
        // Check if remaining stock allows for the quantity
        if (remainingStock < minQty && remainingStock > 0) {
            alert('Cannot add to cart. Only ' + remainingStock + ' items remaining, which is less than the minimum order quantity of ' + minQty);
            $input.val(0);
            return;
        }
        
        // Ensure quantity is on a valid step
        if (currentQty % minQty !== 0) {
            var remainder = currentQty % minQty;
            var newQty;
            
            if (remainder < minQty / 2) {
                newQty = currentQty - remainder;
            } else {
                newQty = currentQty + (minQty - remainder);
            }
            
            if (newQty < minQty) {
                newQty = minQty;
            }
            
            // Check if new quantity would exceed remaining stock
            if (newQty > remainingStock) {
                newQty = Math.floor(remainingStock / minQty) * minQty;
                if (newQty < minQty) {
                    alert('Cannot add to cart. Remaining quantity (' + remainingStock + ') does not allow for minimum order quantity of ' + minQty);
                    newQty = 0;
                }
            }
            
            $input.val(newQty);
            currentQty = newQty;
        }
        
        // Additional validation for minimum
        if (currentQty < minQty && currentQty > 0) {
            $input.val(minQty);
        }
        
        // Additional validation for maximum
        if (currentQty > remainingStock) {
            var newQty = Math.floor(remainingStock / minQty) * minQty;
            if (newQty < minQty) {
                alert('Cannot add to cart. Remaining quantity (' + remainingStock + ') does not allow for minimum order quantity of ' + minQty);
                newQty = 0;
            }
            $input.val(newQty);
        }
        
        // Update the plain input
        $('.wqpmb_plain_input').text($input.val());
    }, 500);
    
    // Handle decrement button (your existing minus button)
   // Handle decrement button (your existing minus button)
$(document).on('click', '.minus.qib-button', function() {
    var $qtyInput = $(this).closest('.qib-button-wrapper').find('.wqpmb_input_text.qty');
    var currentQty = parseInt($qtyInput.val());
    var minQty = defaultMinQty; // Use defaultMinQty instead of getting from attribute
    
    var newQty = currentQty - minQty;
    
    if (newQty < minQty) {
        newQty = minQty;
    }
    
    $qtyInput.val(newQty).trigger('change');
    $('.wqpmb_plain_input').text(newQty);
});

// Handle increment button (your existing plus button)
$(document).on('click', '.plus.qib-button', function() {
    var $qtyInput = $(this).closest('.qib-button-wrapper').find('.wqpmb_input_text.qty');
    var currentQty = parseInt($qtyInput.val());
    var minQty = defaultMinQty; // Use defaultMinQty consistently
    var variation_id = $('input[name="variation_id"]').val();
    
    if(variation_id && variationData[variation_id]) {
        var cartQty = getCartQuantity(variation_id);
        var remainingStock = variationData[variation_id].combined - cartQty;
        
        var newQty = currentQty * 2;
        
        // Check if new quantity would exceed remaining stock
        if (newQty > remainingStock) {
            var validQty = Math.floor(remainingStock / minQty) * minQty;
            if (validQty < minQty) {
                alert('Cannot add more items. Remaining quantity (' + remainingStock + ') does not allow for minimum order quantity of ' + minQty);
                return;
            }
            newQty = validQty;
        }
        
        $qtyInput.val(newQty).trigger('change');
        $('.wqpmb_plain_input').text(newQty);
    } else {
        // Handle case when variation is not selected or data is not available
        var newQty = currentQty + minQty;
        $qtyInput.val(newQty).trigger('change');
        $('.wqpmb_plain_input').text(newQty);
    }
});
    
    // Handle quantity input events
    $('.wqpmb_input_text.qty').on('input', function() {
        validateQuantity($(this));
    });
    
    $('.wqpmb_input_text.qty').on('blur', function() {
        validateQuantity.cancel && validateQuantity.cancel();
        validateQuantity($(this));
    });
    
    // When a variation is selected
    $('form.variations_form').on('show_variation', function(event, variation) {
        var variation_id = variation.variation_id;
        if(variationData[variation_id]) {
            // Update display
            $('#regional-stock-info .bangalore-stock span').text(variationData[variation_id].bangalore || '0');
            $('#regional-stock-info .chennai-stock span').text(variationData[variation_id].chennai || '0');
            $('#regional-stock-info .mumbai-stock span').text(variationData[variation_id].mumbai || '0');
            $('#regional-stock-info .combined-stock span').text(variationData[variation_id].combined || '0');
            $('#regional-stock-info').show();
            
            // Update max quantity
            updateMaxQuantity(variation_id);
        } else {
            $('#regional-stock-info').hide();
        }
    });
    
    // When variations are reset/hidden
    $('form.variations_form').on('hide_variation', function() {
        $('#regional-stock-info').hide();
        $('.single_add_to_cart_button').prop('disabled', true).addClass('disabled');
    });
    
    // When quantity changes, validate against max
    $('.wqpmb_input_text.qty').on('change', function() {
        var variation_id = $('input[name="variation_id"]').val();
        if(variation_id) {
            updateMaxQuantity(variation_id);
        }
    });
    
    // Validate before adding to cart
    $('.single_add_to_cart_button').on('click', function(e) {
        var variation_id = $('input[name="variation_id"]').val();
        var currentQty = parseInt($('.wqpmb_input_text.qty').val());
        
        if(variation_id && variationData[variation_id]) {
            var cartQty = getCartQuantity(variation_id);
            var remainingStock = variationData[variation_id].combined - cartQty;
            
            // Check if remaining stock is less than minimum quantity
            if(remainingStock < defaultMinQty && remainingStock > 0) {
                e.preventDefault();
                alert('Cannot add to cart. Only ' + remainingStock + ' items remaining, which is less than the minimum order quantity of ' + defaultMinQty);
                return false;
            }
            
            // Check if remaining stock is not a multiple of minimum quantity
            if(remainingStock % defaultMinQty !== 0 && remainingStock > 0) {
                e.preventDefault();
                var nearestValidQty = Math.floor(remainingStock / defaultMinQty) * defaultMinQty;
                alert('Cannot add to cart. Remaining quantity (' + remainingStock + ') must be a multiple of ' + defaultMinQty + '. You can add ' + nearestValidQty + ' items instead.');
                return false;
            }
            
            // Check if total quantity would exceed stock
            if(currentQty > remainingStock) {
                e.preventDefault();
                alert('Cannot add to cart. Total quantity would exceed available stock.');
                return false;
            }
        }
    });
});
        </script>
        <?php
    } else {
        // For simple products - show static info and limit quantity
        $bangalore_stock = intval(get_post_meta($product->get_id(), 'bangalore_stock', true));
        $chennai_stock = intval(get_post_meta($product->get_id(), 'chennai_stock', true));
        $mumbai_stock = intval(get_post_meta($product->get_id(), 'mumbai_stock', true));
        $combined_stock = $bangalore_stock + $chennai_stock + $mumbai_stock;
        
        // Only show if at least one regional stock is set
        if(!empty($bangalore_stock) || !empty($chennai_stock) || !empty($mumbai_stock)) {
            echo '<div id="regional-stock-info" style="margin-bottom: 20px;">
                <h4>' . __('Stock Availability', 'woocommerce') . '</h4>';
               
            
            echo '<div class="combined-stock"><p>' . __('In Stock:', 'woocommerce') . ' ' . $combined_stock . ' Qty</p></div>';
            echo '</div>';
            
            // Add script to limit quantity for simple products
            ?>
            <script type="text/javascript">
            jQuery(document).ready(function($) {
                var maxStock = <?php echo $combined_stock; ?>;
                
                // Set max attribute on quantity input
                $('input.qty').attr('max', maxStock);
                
                // When quantity changes, validate against max
                $('input.qty').on('change', function() {
                    var currentQty = parseInt($(this).val());
                    if(currentQty > maxStock) {
                        $(this).val(maxStock);
                    }
                });
                
                // If max is 0, disable add to cart button
                if(maxStock <= 0) {
                    $('.single_add_to_cart_button').prop('disabled', true).addClass('disabled');
                }
            });
            </script>
            <?php
        }
    }
}
// Check cart quantities against regional stock
add_filter('woocommerce_add_to_cart_validation', 'validate_regional_stock_for_cart', 10, 5);
function validate_regional_stock_for_cart($passed, $product_id, $quantity, $variation_id = 0, $variations = array()) {
    $cart_item_key = $variation_id > 0 ? $variation_id : $product_id;
    $current_id = $variation_id > 0 ? $variation_id : $product_id;
    
    // Get regional stock info
    $bangalore_stock = intval(get_post_meta($current_id, 'bangalore_stock', true));
    $chennai_stock = intval(get_post_meta($current_id, 'chennai_stock', true));
    $mumbai_stock = intval(get_post_meta($current_id, 'mumbai_stock', true));
    $total_stock = $bangalore_stock + $chennai_stock + $mumbai_stock;
    
    // Get current cart quantity for this product
    $cart_quantity = 0;
    foreach(WC()->cart->get_cart() as $cart_item) {
        $cart_product_id = $cart_item['variation_id'] > 0 ? $cart_item['variation_id'] : $cart_item['product_id'];
        if($cart_product_id == $current_id) {
            $cart_quantity += $cart_item['quantity'];
        }
    }
	
    
    // Calculate new total quantity
    $new_quantity = $cart_quantity + $quantity;
    
    // Check against total regional stock
    if($new_quantity > $total_stock) {
        // Show error message
        wc_add_notice(
            sprintf(
                __('Sorry, we only have %d items in stock. You already have %d in your cart.', 'woocommerce'),
                $total_stock,
                $cart_quantity
            ),
            'error'
        );
        return false;
    }
    
    return $passed;
}

// Update regional stock when order is placed
add_action('woocommerce_checkout_order_processed', 'update_regional_stock_after_checkout', 10, 3);
function update_regional_stock_after_checkout($order_id, $posted_data, $order) {
    // Get order items
    $order = wc_get_order($order_id);
    
    foreach($order->get_items() as $item_id => $item) {
        $product_id = $item->get_product_id();
        $variation_id = $item->get_variation_id();
        $quantity = $item->get_quantity();
        
        $current_id = $variation_id > 0 ? $variation_id : $product_id;
        
        // Get current regional stock
        $bangalore_stock = intval(get_post_meta($current_id, 'bangalore_stock', true));
        $chennai_stock = intval(get_post_meta($current_id, 'chennai_stock', true));
        $mumbai_stock = intval(get_post_meta($current_id, 'mumbai_stock', true));
        
        // Modified approach: reduce stock from Bangalore first, then Chennai, then Mumbai
        $remaining_quantity = $quantity;
        
        // Take from Bangalore first
        if($remaining_quantity <= $bangalore_stock) {
            // Enough in Bangalore
            update_post_meta($current_id, 'bangalore_stock', $bangalore_stock - $remaining_quantity);
            $remaining_quantity = 0;
        } else {
            // Take what we can from Bangalore
            $bangalore_taken = $bangalore_stock;
            $remaining_quantity -= $bangalore_taken;
            
            // Update Bangalore (will be 0)
            update_post_meta($current_id, 'bangalore_stock', 0);
            
            // Next try Chennai
            if($remaining_quantity <= $chennai_stock) {
                // Enough in Chennai
                update_post_meta($current_id, 'chennai_stock', $chennai_stock - $remaining_quantity);
                $remaining_quantity = 0;
            } else {
                // Take what we can from Chennai
                $chennai_taken = $chennai_stock;
                $remaining_quantity -= $chennai_taken;
                
                // Update Chennai (will be 0)
                update_post_meta($current_id, 'chennai_stock', 0);
                
                // Finally take from Mumbai
                update_post_meta($current_id, 'mumbai_stock', max(0, $mumbai_stock - $remaining_quantity));
            }
        }
    }
}
// ---- BULK EDIT FUNCTIONALITY (FOR VARIABLE PRODUCTS) ----

// Add bulk edit functionality
add_action('woocommerce_variable_product_bulk_edit_actions', 'add_regional_stock_bulk_actions');
function add_regional_stock_bulk_actions() {
    ?>
    <optgroup label="Regional Stock">
        <option value="regional_stock_increase"><?php _e('Increase Regional Stock', 'woocommerce'); ?></option>
        <option value="regional_stock_decrease"><?php _e('Decrease Regional Stock', 'woocommerce'); ?></option>
        <option value="regional_stock_set"><?php _e('Set Regional Stock', 'woocommerce'); ?></option>
    </optgroup>
    <?php
}

// Handle the bulk edit functionality
add_action('woocommerce_bulk_edit_variations', 'bulk_edit_regional_stock', 10, 4);
function bulk_edit_regional_stock($bulk_action, $data, $product_id, $variations) {
    if($bulk_action === 'regional_stock_increase' || $bulk_action === 'regional_stock_decrease' || $bulk_action === 'regional_stock_set') {
        $bangalore_value = isset($data['bangalore_stock']) ? intval($data['bangalore_stock']) : 0;
        $chennai_value = isset($data['chennai_stock']) ? intval($data['chennai_stock']) : 0;
        $mumbai_value = isset($data['mumbai_stock']) ? intval($data['mumbai_stock']) : 0;
        
        foreach($variations as $variation_id) {
            if($bulk_action === 'regional_stock_set') {
                // Set to specific value
                update_post_meta($variation_id, 'bangalore_stock', $bangalore_value);
                update_post_meta($variation_id, 'chennai_stock', $chennai_value);
                update_post_meta($variation_id, 'mumbai_stock', $mumbai_value);
            } else {
                // Get existing values
                $current_bangalore = intval(get_post_meta($variation_id, 'bangalore_stock', true));
                $current_chennai = intval(get_post_meta($variation_id, 'chennai_stock', true));
                $current_mumbai = intval(get_post_meta($variation_id, 'mumbai_stock', true));
                
                if($bulk_action === 'regional_stock_increase') {
                    // Increase by value
                    update_post_meta($variation_id, 'bangalore_stock', $current_bangalore + $bangalore_value);
                    update_post_meta($variation_id, 'chennai_stock', $current_chennai + $chennai_value);
                    update_post_meta($variation_id, 'mumbai_stock', $current_mumbai + $mumbai_value);
                } else {
                    // Decrease by value, but not below zero
                    update_post_meta($variation_id, 'bangalore_stock', max(0, $current_bangalore - $bangalore_value));
                    update_post_meta($variation_id, 'chennai_stock', max(0, $current_chennai - $chennai_value));
                    update_post_meta($variation_id, 'mumbai_stock', max(0, $current_mumbai - $mumbai_value));
                }
            }
        }
    }
}

// Add fields to the bulk edit modal
add_action('woocommerce_variable_product_bulk_edit_variations', 'add_regional_stock_bulk_fields');
function add_regional_stock_bulk_fields() {
    ?>
    <div class="regional-stock-fields inline-edit" style="display: none;">
        <label>
            <span class="title"><?php _e('Bangalore Stock', 'woocommerce'); ?></span>
            <span class="input-text-wrap">
                <input type="number" name="bangalore_stock" class="bangalore_stock" value="" step="1" min="0">
            </span>
        </label>
        <label>
            <span class="title"><?php _e('Chennai Stock', 'woocommerce'); ?></span>
            <span class="input-text-wrap">
                <input type="number" name="chennai_stock" class="chennai_stock" value="" step="1" min="0">
            </span>
        </label>
        <label>
            <span class="title"><?php _e('Mumbai Stock', 'woocommerce'); ?></span>
            <span class="input-text-wrap">
                <input type="number" name="mumbai_stock" class="mumbai_stock" value="" step="1" min="0">
            </span>
        </label>
    </div>
    <script type="text/javascript">
    jQuery(document).ready(function($) {
        $('select.variation_actions').on('change', function() {
            var value = $(this).val();
            if(value === 'regional_stock_increase' || value === 'regional_stock_decrease' || value === 'regional_stock_set') {
                $('.regional-stock-fields.inline-edit').show();
            } else {
                $('.regional-stock-fields.inline-edit').hide();
            }
        });
    });
    </script>
    <?php
}

// ---- ADDITIONAL FEATURES ----

// Add regional stock columns to product list
add_filter('manage_edit-product_columns', 'add_regional_stock_admin_columns');
function add_regional_stock_admin_columns($columns) {
    $columns['bangalore_stock'] = __('Bangalore Stock', 'woocommerce');
    $columns['chennai_stock'] = __('Chennai Stock', 'woocommerce');
    $columns['mumbai_stock'] = __('Mumbai Stock', 'woocommerce');
    return $columns;
}

// Fill regional stock columns for simple products
add_action('manage_product_posts_custom_column', 'fill_regional_stock_admin_columns', 10, 2);
function fill_regional_stock_admin_columns($column, $product_id) {
    $product = wc_get_product($product_id);
    
    if($column === 'bangalore_stock') {
        if($product->is_type('simple')) {
            echo get_post_meta($product_id, 'bangalore_stock', true);
        } else {
            echo '<small>' . __('See variations', 'woocommerce') . '</small>';
        }
    }
    
    if($column === 'chennai_stock') {
        if($product->is_type('simple')) {
            echo get_post_meta($product_id, 'chennai_stock', true);
        } else {
            echo '<small>' . __('See variations', 'woocommerce') . '</small>';
        }
    }
    
    if($column === 'mumbai_stock') {
        if($product->is_type('simple')) {
            echo get_post_meta($product_id, 'mumbai_stock', true);
        } else {
            echo '<small>' . __('See variations', 'woocommerce') . '</small>';
        }
    }
}

// Add this function to wrap your existing code


// Hook this function to a WooCommerce template action where $product is available
add_action('woocommerce_single_product_summary', 'display_product_custom_fields', 15);
// Or another suitable hook like 'woocommerce_before_add_to_cart_form'
function display_product_custom_fields() {
    global $product;
    
    // Check if $product is set and valid
    if (!is_a($product, 'WC_Product')) {
        return;
    }
    
    if ($product->is_type('variable')) {
        // VARIABLE PRODUCT HANDLING
        $unit_label = get_post_meta($product->get_id(), 'unit_label', true);
    
        // Determine what to show after price
        $unit_display = $unit_label ? '/' . esc_html($unit_label) : '';
        // Get pricing rules
        $pricing_rules = get_product_pricing_rules($product->get_id());
        // Get minimum quantity for variable product
        $min_quantity = get_min_quantity($product->get_id());
    
	
        // Get the default variation for initial price display
        $variations = $product->get_available_variations();
        $default_variation = !empty($variations) ? wc_get_product($variations[0]['variation_id']) : null;
        $default_price = $default_variation ? $default_variation->get_price() : $product->get_price();
        
        // Display price information
        if ($pricing_rules && !empty($pricing_rules)) {
            echo '<div class="category-pricing-info">';
            echo '<p class="price-title">' . get_woocommerce_currency_symbol() . ' ' . $default_price . $unit_display . '</p>';    
            
            foreach ($pricing_rules as $rule) {
                $price_text = !empty($rule['price']) ? wc_price($rule['price']) : wc_price($default_price);
                echo '<p class="qty-price-row">' . esc_html($rule['min']) . ' - ' . esc_html($rule['max']) . ' ' . esc_html($unit_label) . 's — ' . $price_text . $unit_display . '</p>';
            }
            echo '</div>';
        }
        
        // Display minimum quantity notice if applicable
        if ($min_quantity > 1) {
            echo '<div class="min-qty-notice">Minimum order quantity: ' . $min_quantity . '</div>';
        }
        
        // Get total stock information for display
        $total_stock_html = '';
        if ($default_variation) {
            $bangalore_stock = intval(get_post_meta($default_variation->get_id(), 'bangalore_stock', true));
            $chennai_stock = intval(get_post_meta($default_variation->get_id(), 'chennai_stock', true));
            $mumbai_stock = intval(get_post_meta($default_variation->get_id(), 'mumbai_stock', true));
            $total_stock = $bangalore_stock + $chennai_stock + $mumbai_stock;
            
            if ($total_stock > 0) {
                $total_stock_html = '<div class="stock-info">In Stock: ' . $total_stock . ' Qty</div>';
            } else {
                $total_stock_html = '<div class="stock-info out-of-stock">Out of stock</div>';
            }
        }
        echo $total_stock_html;
        
        // Form and fields
        echo '<form class="category-variations-form" data-product_id="' . esc_attr($product->get_id()) . '" data-product_type="variable">';
        
        // Order fields table
        echo '<div class="order-fields-table">';
        
        // Qty row
        echo '<div class="order-field-row qty-row">';
        echo '<div class="field-label">Qty</div>';
        echo '<div class="field-input">';
        echo '<input type="number" name="quantity" value="' . $min_quantity . '" min="' . $min_quantity . '" class="qty-input" />';
        echo '</div>'; // Close field-input
        echo '</div>'; // Close order-field-row
        
        // Size row
        echo '<div class="order-field-row size-row">';
        echo '<div class="field-label">Size</div>';
        echo '<div class="field-input">';
        echo '<select name="variation_id" class="variation-dropdown">';
        echo '<option value="">Select Size</option>';
        
        // Create an array to store variation data for JS
        $variation_data = array();
    
        foreach ($variations as $variation) {
            $variation_id = $variation['variation_id'];
            $variation_obj = wc_get_product($variation_id);
            
            // Get stock data for this variation
            $var_bangalore_stock = intval(get_post_meta($variation_id, 'bangalore_stock', true));
            $var_chennai_stock = intval(get_post_meta($variation_id, 'chennai_stock', true));
            $var_mumbai_stock = intval(get_post_meta($variation_id, 'mumbai_stock', true));
            $var_total_stock = $var_bangalore_stock + $var_chennai_stock + $var_mumbai_stock;
            
            $attributes_text = [];
            foreach ($variation['attributes'] as $key => $value) {
                $taxonomy = str_replace('attribute_', '', $key);
                $term = get_term_by('slug', $value, $taxonomy);
                $attribute_name = $term ? $term->name : $value;
                $attributes_text[] = $attribute_name;
            }
            
            $variation_text = implode(', ', $attributes_text);
            
            // Add stock info to variation text if stock is low
            if ($var_total_stock <= 5 && $var_total_stock > 0) {
                $variation_text .= ' (Only ' . $var_total_stock . ' left)';
            } elseif ($var_total_stock <= 0) {
                $variation_text .= ' (Out of stock)';
            }
            
            echo '<option value="' . esc_attr($variation_id) . '" data-stock="' . esc_attr($var_total_stock) . '">' . esc_html($variation_text) . '</option>';
            
            // Get variation-specific pricing rules
            $variation_pricing_rules = get_product_pricing_rules($product->get_id(), $variation_id);
            
            // Store variation data for JS
            $variation_data[$variation_id] = array(
                'regular_price' => $variation_obj->get_regular_price(),
                'sale_price' => $variation_obj->get_sale_price(),
                'price' => $variation_obj->get_price(),
                'formatted_price' => wc_price($variation_obj->get_price()),
                'pricing_rules' => $variation_pricing_rules,
                'bangalore_stock' => $var_bangalore_stock,
                'chennai_stock' => $var_chennai_stock,
                'mumbai_stock' => $var_mumbai_stock,
                'total_stock' => $var_total_stock,
                'min_quantity' => $min_quantity // Add min quantity to variation data
            );
        }
        
        echo '</select>';
        echo '</div>'; // Close field-input
        echo '</div>'; // Close order-field-row
        
        echo '</div>'; // Close order-fields-table
        
        // Add to cart button
        echo '<div class="add-to-cart-container">';
        echo '<button type="button" class="category-add-to-cart-button">Add to Cart</button>';
        echo '</div>';
        
        // Add hidden fields with variation data and min quantity
        echo '<input type="hidden" class="variation-data" value="' . esc_attr(json_encode($variation_data)) . '" />';
        echo '<input type="hidden" class="min-qty-data" value="' . esc_attr($min_quantity) . '" />';
        
        echo '</form>';
        
        // Add Javascript for stock validation and min quantity
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            // Use the product-specific container to scope all selectors
            var $container = $('#<?php echo esc_js($form_id); ?>');
            var $form = $container.find('.category-variations-form');
            var minQty = parseInt($form.find('.min-qty-data').val());
            
            // Handle variation selection
            $container.find('.variation-dropdown').on('change', function() {
                var variationId = $(this).val();
                if (!variationId) return;
                
                var variationData = JSON.parse($form.find('.variation-data').val());
                var selectedVariation = variationData[variationId];
                
                // Update max quantity
                if (selectedVariation) {
                    var maxStock = selectedVariation.total_stock;
                    var $qtyInput = $form.find('.qty-input');
                    
                    // Set max attribute
                    $qtyInput.attr('max', maxStock);
                    
                    // Update display
                    if (maxStock > 0) {
                        $container.find('.stock-info').html('In Stock: ' + maxStock + ' Qty').removeClass('out-of-stock');
                    } else {
                        $container.find('.stock-info').html('Out of stock').addClass('out-of-stock');
                        // Reset quantity to 0 if out of stock
                        $qtyInput.val(0);
                    }
                    
                    // Disable add to cart if no stock
                    if (maxStock <= 0) {
                        $form.find('.category-add-to-cart-button').prop('disabled', true).addClass('disabled');
                    } else {
                        $form.find('.category-add-to-cart-button').prop('disabled', false).removeClass('disabled');
                        
                        // Ensure quantity doesn't exceed max stock
                        var currentQty = parseInt($qtyInput.val());
                        if (currentQty > maxStock) {
                            $qtyInput.val(maxStock);
                        }
                        // Ensure minimum quantity is respected if in stock
                        if (currentQty < minQty) {
                            $qtyInput.val(minQty);
                        }
                    }
                    
                    // Update price display based on selected quantity and variation
                    updateVariationPrice(variationId, parseInt($qtyInput.val()));
                }
            });
            
            // Function to update price display based on quantity and variation
            function updateVariationPrice(variationId, quantity) {
                if (!variationId) return;
                
                var variationData = JSON.parse($form.find('.variation-data').val());
                var selectedVariation = variationData[variationId];
                
                if (!selectedVariation) return;
                
                var pricingRules = selectedVariation.pricing_rules || [];
                var priceToUse = parseFloat(selectedVariation.price);
                
                // Find the right pricing rule for the quantity
                for (var i = 0; i < pricingRules.length; i++) {
                    var rule = pricingRules[i];
                    if (quantity >= rule.min && quantity <= rule.max) {
                        if (rule.price) {
                            priceToUse = parseFloat(rule.price);
                        }
                        break;
                    }
                }
                
                // Update the displayed price
                var unitLabel = '<?php echo esc_js($unit_label ?: "Item"); ?>';
                if ($container.find('.current-price').length) {
                    $container.find('.current-price').html('Selected price: <?php echo get_woocommerce_currency_symbol(); ?> ' + priceToUse.toFixed(2) + '/' + unitLabel + ' (Qty: ' + quantity + ')');
                } else {
                    $container.find('.category-pricing-info').after('<div class="current-price">Selected price: <?php echo get_woocommerce_currency_symbol(); ?> ' + priceToUse.toFixed(2) + '/' + unitLabel + ' (Qty: ' + quantity + ')</div>');
                }
                
                return priceToUse;
            }
            
           // Quantity input validation
$container.find('.qty-input').on('input change', function() {
    var $form = $(this).closest('form');
    var $variationDropdown = $form.find('.variation-dropdown');
    var variationId = $variationDropdown.val();
    
    if (!variationId) return;
    
    var variationData = JSON.parse($form.find('.variation-data').val());
    var selectedVariation = variationData[variationId];
    
    if (selectedVariation) {
        var totalStock = selectedVariation.total_stock;
        var minQty = selectedVariation.min_quantity || defaultMinQty;
        var currentQty = parseInt($(this).val());
        
        // Calculate maximum valid quantity (highest multiple of minQty that doesn't exceed stock)
        var maxValidQty = Math.floor(totalStock / minQty) * minQty;
        
        // Ensure we have a valid number
        if (isNaN(currentQty) || currentQty < 0) {
            currentQty = minQty;
            $(this).val(minQty);
            return;
        }
        
        // Check minimum
        if (currentQty < minQty) {
            $(this).val(minQty);
            currentQty = minQty;
        }
        
        // Ensure quantity is a multiple of minQty
        if (currentQty % minQty !== 0) {
            // Round to nearest valid step
            var remainder = currentQty % minQty;
            
            var newQty;
            if (remainder < minQty / 2) {
                // Round down
                newQty = currentQty - remainder;
            } else {
                // Round up
                newQty = currentQty + (minQty - remainder);
            }
            
            // Ensure we don't go below minimum
            if (newQty < minQty) {
                newQty = minQty;
            }
            
            // Ensure we don't exceed maximum valid quantity
            if (newQty > maxValidQty) {
                newQty = maxValidQty;
            }
            
            $(this).val(newQty);
            currentQty = newQty;
        }
        
        // Check maximum
        if (currentQty > maxValidQty) {
            $(this).val(maxValidQty);
            $container.find('.stock-info')
                .html('Only ' + maxValidQty + ' Qty available (adjusted to valid step)')
                .addClass('highlighted')
                .show();
            
            setTimeout(function() {
                $container.find('.stock-info').removeClass('highlighted');
            }, 2000);
        }
    }
});
            
            // Handle Add to Cart button
            $container.find('.category-add-to-cart-button').on('click', function() {
                var $form = $(this).closest('form');
                var $variationDropdown = $form.find('.variation-dropdown');
                var variationId = $variationDropdown.val();
                
                if (!variationId) {
//                     alert('Please select a variation');
                    return;
                }
                
                var variationData = JSON.parse($form.find('.variation-data').val());
                var selectedVariation = variationData[variationId];
                var quantity = parseInt($form.find('.qty-input').val());
                
                if (selectedVariation) {
                    var maxStock = selectedVariation.total_stock;
                    
                    // Check minimum quantity
                    if (quantity < minQty) {
//                         alert('The minimum order quantity for this product is ' + minQty);
                        $form.find('.qty-input').val(minQty);
                        return;
                    }
                    
                    // Final check before adding to cart
                    if (quantity > maxStock) {
//                         alert('Sorry, only ' + maxStock + ' units available');
                        $form.find('.qty-input').val(maxStock);
                        return;
                    }
                    
                    if (quantity <= 0 || maxStock <= 0) {
//                         alert('Item is out of stock');
                        return;
                    }
                    
                    // Get price for this quantity
                    var pricingRules = selectedVariation.pricing_rules || [];
                    var selectedPrice = parseFloat(selectedVariation.price);
                    
                    for (var i = 0; i < pricingRules.length; i++) {
                        var rule = pricingRules[i];
                        if (quantity >= rule.min && quantity <= rule.max && rule.price) {
                            selectedPrice = parseFloat(rule.price);
                            break;
                        }
                    }
                    
                    // Proceed with adding to cart
                    var data = {
                        action: 'category_add_to_cart',
                        product_id: $form.data('product_id'),
                        variation_id: variationId,
                        quantity: quantity,
                        price: selectedPrice
                    };
                    
                    // Show loading indicator
                    $(this).prop('disabled', true).text('Adding...');
                    
                    // AJAX call to add to cart
                    $.ajax({
                        type: 'POST',
                        url: '<?php echo admin_url('admin-ajax.php'); ?>',
                        data: data,
                        success: function(response) {
							  console.log('AJAX Response:', response);
                            if (response.success) {
							
                                // Refresh cart fragments or show success message
                                $form.find('.category-add-to-cart-button').text('Added to Cart!');
                                setTimeout(function() {
                                    $form.find('.category-add-to-cart-button').prop('disabled', false).text('Add to Cart');
                                }, 2000);
                            } else {
    // Remove the alert("1") line
    var errorMessage = 'Failed to add to cart. Please try again.';
    
    if (response.data && response.data.message) {
        errorMessage = String(response.data.message);
        
        // If there's a remaining quantity, update the input field
        if (response.data.remaining !== undefined) {
            $form.find('.qty-input').val(response.data.remaining);
            // Update price display for the new quantity
            updateVariationPrice(variationId, response.data.remaining);
        }
    }
    
    // Display error message in the DOM
    if ($form.find('.error-message').length) {
        $form.find('.error-message').text(errorMessage).show();
    } else {
        $form.find('.add-to-cart-container').append('<div class="error-message" style="color: red; margin-top: 10px;">' + errorMessage + '</div>');
    }
    
    // Reset button
    $form.find('.category-add-to-cart-button').prop('disabled', false).text('Add to Cart');
}
                        },
                        error: function() {
//                             alert('Error occurred. Please try again.');
                            $form.find('.category-add-to-cart-button').prop('disabled', false).text('Add to Cart');
                        }
                    });
                }
            });
        });
        </script>
        <?php
    }else {
        // SIMPLE PRODUCT HANDLING - UPDATED WITH QUANTITY-BASED PRICING
        
        // Get stock information for simple product
        $bangalore_stock = intval(get_post_meta($product->get_id(), 'bangalore_stock', true));
        $chennai_stock = intval(get_post_meta($product->get_id(), 'chennai_stock', true));
        $mumbai_stock = intval(get_post_meta($product->get_id(), 'mumbai_stock', true));
        $total_stock = $bangalore_stock + $chennai_stock + $mumbai_stock;
        
        // Get pricing rules and minimum quantity for simple product
        $pricing_rules = get_product_pricing_rules($product->get_id());
        $min_quantity = get_min_quantity($product->get_id());
        
        // Get unit label if any
        $unit_label = get_post_meta($product->get_id(), 'unit_label', true) ?: 'Item';
        $unit_display = '/' . esc_html($unit_label);
        
        // Display price information if available
        if ($pricing_rules && !empty($pricing_rules)) {
            echo '<div class="category-pricing-info">';
            echo '<p class="price-title">' . get_woocommerce_currency_symbol() . ' ' . $product->get_price() . $unit_display . '</p>';
            
            foreach ($pricing_rules as $rule) {
                $price_text = !empty($rule['price']) ? wc_price($rule['price']) : wc_price($product->get_price());
                echo '<p class="qty-price-row">' . esc_html($rule['min']) . ' - ' . esc_html($rule['max']) . ' ' . esc_html($unit_label) . 's — ' . $price_text . $unit_display . '</p>';
            }
            echo '</div>';
        } else {
            // Just show the regular price if no quantity pricing
            echo '<div class="category-pricing-info">';
            echo '<p class="price-title">' . $product->get_price_html() . '</p>';
            echo '</div>';
        }
        
        // Display stock information
        if ($total_stock > 0) {
            echo '<div class="stock-info">Available: ' . $total_stock . '</div>';
        } else {
            echo '<div class="stock-info out-of-stock">Out of stock</div>';
        }
        
        // Display minimum quantity notice
        if ($min_quantity > 1) {
            echo '<div class="min-qty-notice">Minimum order quantity: ' . $min_quantity . '</div>';
        }
        
        // Order fields table
        echo '<div class="order-fields-table">';
        
        // Qty row
        echo '<div class="order-field-row qty-row">';
        echo '<div class="field-label">Qty</div>';
        echo '<div class="field-input">';
        echo '<form class="category-variations-form" data-product_id="' . esc_attr($product->get_id()) . '" data-product_type="simple">';
        echo '<input type="number" name="quantity" value="' . $min_quantity . '" min="' . $min_quantity . '" max="' . esc_attr($total_stock) . '" class="qty-input" ' . ($total_stock <= 0 ? 'disabled' : '') . '/>';
        echo '</div>'; // Close field-input
        echo '</div>'; // Close order-field-row
        
        // Add to cart button
        echo '<div class="add-to-cart-container">';
        echo '<button type="button" class="category-add-to-cart-button" ' . ($total_stock <= 0 ? 'disabled' : '') . '>Add to Cart</button>';
        
        // Add hidden stock data, min quantity, and pricing rules
        echo '<input type="hidden" class="stock-data" value="' . esc_attr($total_stock) . '" />';
        echo '<input type="hidden" class="min-qty-data" value="' . esc_attr($min_quantity) . '" />';
        echo '<input type="hidden" class="pricing-rules" value="' . esc_attr(json_encode($pricing_rules)) . '" />';
        echo '<input type="hidden" class="product-price" value="' . esc_attr($product->get_price()) . '" />';
        
        // Add hidden regional stock data
        echo '<input type="hidden" class="bangalore-stock" value="' . esc_attr($bangalore_stock) . '" />';
        echo '<input type="hidden" class="chennai-stock" value="' . esc_attr($chennai_stock) . '" />';
        echo '<input type="hidden" class="mumbai-stock" value="' . esc_attr($mumbai_stock) . '" />';
        
        echo '</div>';
        
        echo '</form>';
        echo '</div>'; // Close order-fields-table
        
        // Add Javascript for simple product with quantity pricing - SCOPED TO THIS PRODUCT
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            // Use the product-specific container to scope all selectors
            var $container = $('#<?php echo esc_js($form_id); ?>');
            var $form = $container.find('.category-variations-form');
            var maxStock = parseInt($form.find('.stock-data').val());
            var minQty = parseInt($form.find('.min-qty-data').val());
            var pricingRules = JSON.parse($form.find('.pricing-rules').val() || '[]');
            var defaultPrice = parseFloat($form.find('.product-price').val());
            
            // Regional stock data
            var bangaloreStock = parseInt($form.find('.bangalore-stock').val() || '0');
            var chennaiStock = parseInt($form.find('.chennai-stock').val() || '0');
            var mumbaiStock = parseInt($form.find('.mumbai-stock').val() || '0');
            
            // Function to update displayed price based on quantity
            function updateDisplayedPrice(quantity) {
                if (!pricingRules || pricingRules.length === 0) return;
                
                var priceToUse = defaultPrice;
                
                // Find the right pricing rule for the quantity
                for (var i = 0; i < pricingRules.length; i++) {
                    var rule = pricingRules[i];
                    if (quantity >= rule.min && quantity <= rule.max) {
                        if (rule.price) {
                            priceToUse = parseFloat(rule.price);
                        }
                        break;
                    }
                }
                
                // Update the displayed price
                if ($container.find('.current-price').length) {
                    $container.find('.current-price').html('Selected price: <?php echo get_woocommerce_currency_symbol(); ?> ' + priceToUse.toFixed(2) + '<?php echo $unit_display; ?> (Qty: ' + quantity + ')');
                } else {
                    $container.find('.min-qty-notice').after('<div class="current-price">Selected price: <?php echo get_woocommerce_currency_symbol(); ?> ' + priceToUse.toFixed(2) + '<?php echo $unit_display; ?> (Qty: ' + quantity + ')</div>');
                }
                
                return priceToUse;
            }
            
            // Quantity validation and price update
            $form.find('.qty-input').on('change', function() {
                var currentQty = parseInt($(this).val());
                
                // Cap quantity at max stock
                if (currentQty > maxStock) {
                    $(this).val(maxStock);
                    currentQty = maxStock;
//                     alert('Maximum available quantity is ' + maxStock);
                }
                
                // Enforce minimum quantity
                if (currentQty < minQty && maxStock > 0) {
                    $(this).val(minQty);
                    currentQty = minQty;
//                     alert('The minimum order quantity for this product is ' + minQty);
                }
                
                // Update price based on selected quantity
                updateDisplayedPrice(currentQty);
            });
            
            // Initial price update
            if (maxStock > 0) {
                updateDisplayedPrice(minQty);
            }
            
            // Handle Add to Cart button
            $form.find('.category-add-to-cart-button').on('click', function() {
                var quantity = parseInt($form.find('.qty-input').val());
                var productId = $form.data('product_id');
                
                // Check minimum quantity
                if (quantity < minQty) {
//                     alert('The minimum order quantity for this product is ' + minQty);
                    $form.find('.qty-input').val(minQty);
                    return;
                }
                
                // Check maximum stock
                if (quantity > maxStock) {
//                     alert('Sorry, only ' + maxStock + ' units available');
                    $form.find('.qty-input').val(maxStock);
                    return;
                }
                
                if (quantity <= 0 || maxStock <= 0) {
//                     alert('Item is out of stock');
                    return;
                }
                
                // Get price for this quantity
                var selectedPrice = defaultPrice;
                for (var i = 0; i < pricingRules.length; i++) {
                    var rule = pricingRules[i];
                    if (quantity >= rule.min && quantity <= rule.max && rule.price) {
                        selectedPrice = parseFloat(rule.price);
                        break;
                    }
                }
                
                // Proceed with adding to cart
                var data = {
                    action: 'category_add_to_cart',
                    product_id: productId,
                    quantity: quantity,
                    price: selectedPrice,
                    regional_stocks: {
                        bangalore: bangaloreStock,
                        chennai: chennaiStock,
                        mumbai: mumbaiStock
                    }
                };
                
                // Show loading indicator
                $(this).prop('disabled', true).text('Adding...');
                
                // AJAX call to add to cart
                $.ajax({
                    type: 'POST',
                    url: '<?php echo admin_url('admin-ajax.php'); ?>',
                    data: data,
                    success: function(response) {
						  console.log('AJAX Response:', response);
                        if (response.success) {
							
                            // Refresh cart fragments or show success message
                            // 
                            $form.find('.category-add-to-cart-button').text('Added to Cart!');
                            setTimeout(function() {
                                $form.find('.category-add-to-cart-button').prop('disabled', false).text('Add to Cart');
                            }, 2000);
                        } else {
//                             alert('Failed to add to cart. Please try again.');
                            $form.find('.category-add-to-cart-button').prop('disabled', false).text('Add to Cart');
                        }
                    },
                    error: function() {
//                         alert('Error occurred. Please try again.');
                        $form.find('.category-add-to-cart-button').prop('disabled', false).text('Add to Cart');
                    }
                });
            });
        });
        </script>
        <?php
    }
    // Your original code ends here
}
// Optional: Add CSS for styling
add_action('admin_head', 'regional_stock_admin_css');
function regional_stock_admin_css() {
    echo '<style>
        .regional-stock-fields h4 {
            margin: 0 0 10px;
        }
        #regional-stock-info {
            background-color: #f7f7f7;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        #regional-stock-info h4 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 16px;
        }
        #regional-stock-info p {
            margin-bottom: 5px;
        }
        .combined-stock {
            margin-top: 8px;
            border-top: 1px solid #ddd;
            padding-top: 8px;
            font-weight: bold;
        }
		#regional-stock-info .combined-stock{
			display: flex;
			gap: 25px;
		}
    </style>';
}
// Add fulfillment location to order item meta when an order is placed
add_action('woocommerce_checkout_create_order_line_item', 'add_fulfillment_location_to_order_item', 10, 4);
function add_fulfillment_location_to_order_item($item, $cart_item_key, $values, $order) {
    $product_id = $item->get_product_id();
    $variation_id = $item->get_variation_id();
    $current_id = $variation_id > 0 ? $variation_id : $product_id;
    $quantity = $item->get_quantity();
    
    // Get regional stock levels
    $bangalore_stock = intval(get_post_meta($current_id, 'bangalore_stock', true));
    $chennai_stock = intval(get_post_meta($current_id, 'chennai_stock', true));
    $mumbai_stock = intval(get_post_meta($current_id, 'mumbai_stock', true));
    
    // Skip if no regional stock is set
    if ($bangalore_stock == 0 && $chennai_stock == 0 && $mumbai_stock == 0) {
        return;
    }
    
    // Determine if we need to split the order
    if ($quantity <= $bangalore_stock) {
        // Fulfill entirely from Bangalore
        $item->add_meta_data('_fulfillment_location', 'Bangalore', true);
        $item->add_meta_data('_bangalore_qty', $quantity, true);
        
        // Update Bangalore stock
        update_post_meta($current_id, 'bangalore_stock', $bangalore_stock - $quantity);
    } 
    elseif ($quantity <= $chennai_stock) {
        // Fulfill entirely from Chennai
        $item->add_meta_data('_fulfillment_location', 'Chennai', true);
        $item->add_meta_data('_chennai_qty', $quantity, true);
        
        // Update Chennai stock
        update_post_meta($current_id, 'chennai_stock', $chennai_stock - $quantity);
    }
    elseif ($quantity <= $mumbai_stock) {
        // Fulfill entirely from Mumbai
        $item->add_meta_data('_fulfillment_location', 'Mumbai', true);
        $item->add_meta_data('_mumbai_qty', $quantity, true);
        
        // Update Mumbai stock
        update_post_meta($current_id, 'mumbai_stock', $mumbai_stock - $quantity);
    }
    elseif ($bangalore_stock + $chennai_stock + $mumbai_stock >= $quantity) {
        // Need to split the order across multiple locations
        $remaining_qty = $quantity;
        $locations_used = array();
        
        // First use Bangalore stock if available
        if ($bangalore_stock > 0 && $remaining_qty > 0) {
            $qty_from_bangalore = min($bangalore_stock, $remaining_qty);
            $locations_used['Bangalore'] = $qty_from_bangalore;
            $remaining_qty -= $qty_from_bangalore;
            update_post_meta($current_id, 'bangalore_stock', $bangalore_stock - $qty_from_bangalore);
        }
        
        // Then use Chennai stock if needed
        if ($chennai_stock > 0 && $remaining_qty > 0) {
            $qty_from_chennai = min($chennai_stock, $remaining_qty);
            $locations_used['Chennai'] = $qty_from_chennai;
            $remaining_qty -= $qty_from_chennai;
            update_post_meta($current_id, 'chennai_stock', $chennai_stock - $qty_from_chennai);
        }
        
        // Finally use Mumbai stock if needed
        if ($mumbai_stock > 0 && $remaining_qty > 0) {
            $qty_from_mumbai = min($mumbai_stock, $remaining_qty);
            $locations_used['Mumbai'] = $qty_from_mumbai;
            $remaining_qty -= $qty_from_mumbai;
            update_post_meta($current_id, 'mumbai_stock', $mumbai_stock - $qty_from_mumbai);
        }
        
        // Create multiple line items for each location
        $first_location = true;
        foreach ($locations_used as $location => $qty) {
            if ($first_location) {
                // Update existing item with first location
                $item->add_meta_data('_fulfillment_location', $location, true);
                $item->add_meta_data('_' . strtolower($location) . '_qty', $qty, true);
                $item->set_quantity($qty);
                $item->set_total($item->get_total() * ($qty / $quantity));
                $item->set_subtotal($item->get_subtotal() * ($qty / $quantity));
                $first_location = false;
            } else {
                // Create new line item for additional locations
                $product = wc_get_product($current_id);
                $item_name = $product->get_name();
                
                $new_item = new WC_Order_Item_Product();
                $new_item->set_props(array(
                    'product_id'   => $product_id,
                    'variation_id' => $variation_id,
                    'quantity'     => $qty
                ));
                
                $new_item->set_name($item_name);
                $new_item->set_total($item->get_total() * ($qty / $quantity));
                $new_item->set_subtotal($item->get_subtotal() * ($qty / $quantity));
                
                // Add location meta - hidden from customers with underscore
                $new_item->add_meta_data('_fulfillment_location', $location, true);
                $new_item->add_meta_data('_' . strtolower($location) . '_qty', $qty, true);
                
                // Add this new item to the order
                $order->add_item($new_item);
            }
        }
    }
    else {
        // Not enough stock overall - this shouldn't happen due to validation
        $item->add_meta_data('_fulfillment_location', 'Insufficient Stock', true);
    }
}

// Display the fulfillment location in admin order view only
add_action('woocommerce_admin_order_item_headers', 'add_fulfillment_location_column_header');
function add_fulfillment_location_column_header() {
    echo '<th class="fulfillment-location">Fulfillment Location</th>';
}

// Display fulfillment location in admin order items
add_action('woocommerce_admin_order_item_values', 'display_fulfillment_location_in_order', 10, 3);
function display_fulfillment_location_in_order($product, $item, $item_id) {
    echo '<td class="fulfillment-location">';
    
    // Get fulfillment location from order item meta
    $fulfillment_location = $item->get_meta('_fulfillment_location', true);
    
    if (!empty($fulfillment_location)) {
        $class = strtolower(str_replace(' ', '-', $fulfillment_location));
        echo '<span class="fulfillment-' . esc_attr($class) . '">' . esc_html($fulfillment_location) . '</span>';
    } else {
        echo '-';
    }
    
    echo '</td>';
}

// Add styles for fulfillment location display in admin
add_action('admin_head', 'fulfillment_location_admin_styles');
function fulfillment_location_admin_styles() {
    echo '<style>
        td.fulfillment-location {
            background-color: #f8f8f8;
        }
        
        .fulfillment-bangalore {
            color: #2ecc71;
            font-weight: bold;
        }
        
        .fulfillment-chennai {
            color: #3498db;
            font-weight: bold;
        }
        
        .fulfillment-insufficient-stock {
            color: #e74c3c;
            font-weight: bold;
        }
    </style>';
}

// Add split item information to the order notes (admin only)
add_action('woocommerce_checkout_order_processed', 'add_split_order_note', 10, 1);
function add_split_order_note($order_id) {
    $order = wc_get_order($order_id);
    $has_splits = false;
    $items_by_product = array();
    
    // Group items by product ID and variation ID
    foreach ($order->get_items() as $item_id => $item) {
        $product_id = $item->get_product_id();
        $variation_id = $item->get_variation_id();
        $key = $variation_id > 0 ? $variation_id : $product_id;
        
        if (!isset($items_by_product[$key])) {
            $items_by_product[$key] = array();
        }
        
        $items_by_product[$key][] = array(
            'item_id' => $item_id,
            'location' => $item->get_meta('_fulfillment_location', true),
            'quantity' => $item->get_quantity()
        );
    }
    
    // Check for splits
    foreach ($items_by_product as $product_id => $items) {
        if (count($items) > 1) {
            $has_splits = true;
            $product = wc_get_product($product_id);
            $product_name = $product ? $product->get_name() : "Product #$product_id";
            
            $note = "Split fulfillment for $product_name: ";
            foreach ($items as $item) {
                $note .= "{$item['quantity']} from {$item['location']}, ";
            }
            $note = rtrim($note, ', ');
            
            // Add as private note (not visible to customer)
            $order->add_order_note($note, false, true);
        }
    }
    
    if ($has_splits) {
        $order->add_order_note('This order contains split shipments from multiple locations. Please coordinate fulfillment accordingly.', false, true);
    }
}

// Make sure private meta doesn't show to customers in emails or account pages
add_filter('woocommerce_hidden_order_itemmeta', 'hide_fulfillment_meta_from_customers');
function hide_fulfillment_meta_from_customers($hidden_meta) {
    $hidden_meta[] = '_fulfillment_location';
    $hidden_meta[] = '_bangalore_qty';
    $hidden_meta[] = '_chennai_qty';
    $hidden_meta[] = '_mumbai_qty';
    return $hidden_meta;
}

// Add location information to admin emails only
add_action('woocommerce_email_order_details', 'add_fulfillment_info_to_admin_emails', 10, 4);
function add_fulfillment_info_to_admin_emails($order, $sent_to_admin, $plain_text, $email) {
    // Only add to admin emails
    if (!$sent_to_admin) {
        return;
    }
    
    // Check if this is an admin email (shop manager, admin)
    $admin_emails = array(
        'new_order',
        'cancelled_order',
        'failed_order',
        'admin_failed_order'
    );
    
    if (!in_array($email->id, $admin_emails)) {
        return;
    }
    
    $has_split = false;
    $locations = array();
    
    foreach ($order->get_items() as $item) {
        $location = $item->get_meta('_fulfillment_location', true);
        if (!empty($location)) {
            $locations[$location] = true;
        }
    }
    
    if (count($locations) > 1) {
        $has_split = true;
    }
    
    if ($plain_text) {
        echo "\n\n";
        echo "FULFILLMENT INFORMATION (ADMIN ONLY):\n";
        echo "-----------------------------------\n";
        
        if ($has_split) {
            echo "This order requires fulfillment from multiple locations.\n";
        }
        
        foreach ($order->get_items() as $item) {
            $location = $item->get_meta('_fulfillment_location', true);
            if (!empty($location)) {
                echo $item->get_name() . " (Qty: " . $item->get_quantity() . ") - " . $location . "\n";
            }
        }
    } else {
        echo '<h2 style="color: #7f54b3; margin-top: 30px;">Fulfillment Information (Admin Only)</h2>';
        echo '<table class="td" cellspacing="0" cellpadding="6" style="width: 100%; border: 1px solid #e5e5e5;">';
        echo '<thead><tr>';
        echo '<th style="text-align:left; border-bottom: 1px solid #e5e5e5;">Product</th>';
        echo '<th style="text-align:left; border-bottom: 1px solid #e5e5e5;">Quantity</th>';
        echo '<th style="text-align:left; border-bottom: 1px solid #e5e5e5;">Location</th>';
        echo '</tr></thead><tbody>';
        
        foreach ($order->get_items() as $item) {
            $location = $item->get_meta('_fulfillment_location', true);
            if (!empty($location)) {
                echo '<tr>';
                echo '<td style="text-align:left; vertical-align:middle; border-bottom: 1px solid #e5e5e5;">' . $item->get_name() . '</td>';
                echo '<td style="text-align:left; vertical-align:middle; border-bottom: 1px solid #e5e5e5;">' . $item->get_quantity() . '</td>';
                echo '<td style="text-align:left; vertical-align:middle; border-bottom: 1px solid #e5e5e5; font-weight: bold;">' . $location . '</td>';
                echo '</tr>';
            }
        }
        
        echo '</tbody></table>';
        
        if ($has_split) {
            echo '<p style="padding: 12px; color: #856404; background-color: #fff3cd; border: 1px solid #ffeeba; margin: 15px 0;">';
            echo '<strong>Note:</strong> This order requires fulfillment from multiple locations. Please coordinate shipping accordingly.';
            echo '</p>';
        }
    }
}

// Add a custom meta box to the order edit screen for proforma invoice
add_action('add_meta_boxes', 'add_location_based_invoice_metabox');
function add_location_based_invoice_metabox() {
    add_meta_box(
        'woocommerce-location-invoice',
        __('Location-Based Proforma Invoice', 'woocommerce'),
        'display_location_based_invoice',
        'shop_order',
        'side',
        'default'
    );
}

// Display the location-based invoice metabox
function display_location_based_invoice($post) {
    $order = wc_get_order($post->ID);
    
    // Group items by location
    $bangalore_items = array();
    $chennai_items = array();
    $mumbai_items = array();
    
    foreach ($order->get_items() as $item_id => $item) {
        $location = $item->get_meta('_fulfillment_location', true);
        
        if ($location == 'Bangalore') {
            $bangalore_items[] = array(
                'name' => $item->get_name(),
                'quantity' => $item->get_quantity(),
                'total' => $item->get_total()
            );
        } 
        elseif ($location == 'Chennai') {
            $chennai_items[] = array(
                'name' => $item->get_name(),
                'quantity' => $item->get_quantity(),
                'total' => $item->get_total()
            );
        }
        elseif ($location == 'Mumbai') {
            $mumbai_items[] = array(
                'name' => $item->get_name(),
                'quantity' => $item->get_quantity(),
                'total' => $item->get_total()
            );
        }
    }
    
    echo '<div class="location-invoice-summary">';
    
    // Bangalore totals
    if (!empty($bangalore_items)) {
        $bangalore_total = array_sum(array_column($bangalore_items, 'total'));
        echo '<h4>Bangalore Items: ' . wc_price($bangalore_total) . '</h4>';
        echo '<form method="post" target="_blank">';
        echo '<input type="hidden" name="generate_location_invoice" value="1">';
        echo '<input type="hidden" name="order_id" value="' . esc_attr($order->get_id()) . '">';
        echo '<input type="hidden" name="location" value="bangalore">';
        echo '<button type="submit" class="button">Generate Bangalore Invoice</button>';
        echo '</form>';
        echo '<br>';
    }
    
    // Chennai totals
    if (!empty($chennai_items)) {
        $chennai_total = array_sum(array_column($chennai_items, 'total'));
        echo '<h4>Chennai Items: ' . wc_price($chennai_total) . '</h4>';
        echo '<form method="post" target="_blank">';
        echo '<input type="hidden" name="generate_location_invoice" value="1">';
        echo '<input type="hidden" name="order_id" value="' . esc_attr($order->get_id()) . '">';
        echo '<input type="hidden" name="location" value="chennai">';
        echo '<button type="submit" class="button">Generate Chennai Invoice</button>';
        echo '</form>';
        echo '<br>';
    }
    
    // Mumbai totals
    if (!empty($mumbai_items)) {
        $mumbai_total = array_sum(array_column($mumbai_items, 'total'));
        echo '<h4>Mumbai Items: ' . wc_price($mumbai_total) . '</h4>';
        echo '<form method="post" target="_blank">';
        echo '<input type="hidden" name="generate_location_invoice" value="1">';
        echo '<input type="hidden" name="order_id" value="' . esc_attr($order->get_id()) . '">';
        echo '<input type="hidden" name="location" value="mumbai">';
        echo '<button type="submit" class="button">Generate Mumbai Invoice</button>';
        echo '</form>';
    }
    
    echo '</div>';
}

// Handle form submission for generating location-specific invoices
// 1. First, modify display_location_invoices_in_admin to open invoices in a new window properly
add_action('woocommerce_admin_order_data_after_order_details', 'display_location_invoices_in_admin');
function display_location_invoices_in_admin($order) {
    // Get all location invoices saved as meta data
    $meta_keys = get_post_meta($order->get_id());
    
    // Add a section to generate invoices for available locations
    $locations = array();
    foreach ($order->get_items() as $item_id => $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (!empty($item_location) && !in_array($item_location, $locations)) {
            $locations[] = $item_location;
        }
    }
    
    if (!empty($locations)) {
        echo '<div style="margin: 0 0px 0;width: 100%;display: inline-block;">';
        echo '<h4>Generate/Download Proforma Invoice:</h4>';
        
        foreach ($locations as $location) {
            $download_url = wp_nonce_url(
                add_query_arg(array(
                    'action' => 'download_proforma_invoice',
                    'order_id' => $order->get_id(),
                    'location' => strtolower($location),
                    'format' => 'pdf'
                ), admin_url('admin-ajax.php')),
                'download_proforma_invoice_' . $order->get_id()
            );
            
            echo '<a href="' . esc_url($download_url) . '" class="button" target="_blank" style="margin-right: 10px;">Download ' . ucfirst($location) . ' PI</a>';
        }
        
        echo '</div>';
    }
    
    echo '</div>';
}

// 2. Replace the existing AJAX handler with these dedicated handlers
add_action('wp_ajax_view_proforma_invoice', 'ajax_view_proforma_invoice');
function ajax_view_proforma_invoice() {
    // Verify nonce
    if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'view_proforma_invoice_' . $_GET['order_id'])) {
        wp_die('Security check failed');
    }
    
    if (!current_user_can('manage_woocommerce')) {
        wp_die('Permission denied');
    }
    
    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    $location = isset($_GET['location']) ? sanitize_text_field($_GET['location']) : '';
    
    if (!$order_id || empty($location)) {
        wp_die('Missing parameters');
    }
    
    $meta_key = '_location_invoice_' . strtolower($location);
    $invoice_html = get_post_meta($order_id, $meta_key, true);
    
    if ($invoice_html) {
        // Output the stored HTML invoice
        echo $invoice_html;
        exit;
    } else {
        wp_die('Invoice not found');
    }
}

add_action('wp_ajax_download_proforma_invoice', 'ajax_download_proforma_invoice');
function ajax_download_proforma_invoice() {
    // Verify nonce
    if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'download_proforma_invoice_' . $_GET['order_id'])) {
        wp_die('Security check failed');
    }
    
    if (!current_user_can('manage_woocommerce')) {
        wp_die('Permission denied');
    }
    
    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    $location = isset($_GET['location']) ? sanitize_text_field($_GET['location']) : '';
    $format = isset($_GET['format']) ? sanitize_text_field($_GET['format']) : 'pdf';
    
    if (!$order_id || empty($location)) {
        wp_die('Missing parameters');
    }
    
    $order = wc_get_order($order_id);
    if (!$order) {
        wp_die('Order not found');
    }
    
    // Generate invoice
    if ($format === 'html') {
        generate_location_invoice_html($order, $location);
        exit;
    } else {
        generate_location_invoice_pdf($order, $location);
        exit;
    }
}

// 3. Update frontend download links to go through admin-ajax.php too
// Use this code for your customer-facing "Download PI" links in the orders list and order detail pages

function get_proforma_invoice_url($order_id, $location, $format = 'pdf') {
    return wp_nonce_url(
        add_query_arg(array(
            'action' => 'frontend_download_proforma_invoice',
            'order_id' => $order_id,
            'location' => strtolower($location),
            'format' => $format
        ), site_url('/wp-admin/admin-ajax.php')),
        'download_proforma_invoice_' . $order_id
    );
}

// 4. Add a frontend handler
add_action('wp_ajax_frontend_download_proforma_invoice', 'ajax_frontend_download_proforma_invoice');
add_action('wp_ajax_nopriv_frontend_download_proforma_invoice', 'ajax_frontend_download_proforma_invoice');
function ajax_frontend_download_proforma_invoice() {
    // Verify nonce
    if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'download_proforma_invoice_' . $_GET['order_id'])) {
        wp_die('Security check failed');
    }
    
    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    $location = isset($_GET['location']) ? sanitize_text_field($_GET['location']) : '';
    $format = isset($_GET['format']) ? sanitize_text_field($_GET['format']) : 'pdf';
    
    if (!$order_id || empty($location)) {
        wp_die('Missing parameters');
    }
    
    $order = wc_get_order($order_id);
    if (!$order) {
        wp_die('Order not found');
    }
    
    // Check permissions for frontend
    if (!current_user_can('administrator') && $order->get_user_id() != get_current_user_id()) {
        wp_die('You do not have permission to view this order');
    }
    
    // Generate invoice
    if ($format === 'html') {
        generate_location_invoice_html($order, $location);
        exit;
    } else {
        generate_location_invoice_pdf($order, $location);
        exit;
    }
}

// 5. Remove any "init" based handlers that could interfere with order updates
// IMPORTANT: Remove or comment out the original handle_proforma_invoice_download function
// that uses add_action('init', 'handle_proforma_invoice_download')

// Modify the original generate_location_invoice_html function to work with both methods
function generate_location_invoice_html($order, $location ,$for_pdf = false) {
    // Format location name for display
    $location_cap = ucfirst($location);
	if (!$for_pdf) {
        header('Content-Type: text/html; charset=utf-8');
    }
    
    // Start output buffering
    ob_start();
    
    // Get order details
    $order_number = $order->get_order_number();
    $order_date = wc_format_datetime($order->get_date_created());
    $order_status = wc_get_order_status_name($order->get_status());
    
    // Show error message if PDF generation failed (only for HTML view)
    if (!$for_pdf && isset($_GET['pdf_error']) && $_GET['pdf_error'] == '1') {
        echo '<div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border: 1px solid #f5c6cb; border-radius: 4px;">';
        echo 'PDF generation failed. You can use your browser\'s print feature to print this page or save it as PDF.';
        echo '</div>';
    }
    
    // Output starts here
    ?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Assistant:wght@200..800&display=swap" rel="stylesheet">
    <title>Proforma Invoice - <?php echo $location_cap; ?> - Order #<?php echo $order->get_order_number(); ?></title>
    <style>
		   <?php if ($for_pdf): ?>
            /* PDF-specific styles */
            .invoice-container {
                width: 100%;
                max-width: 100%;
			
            }
            .print-button {
                display: none;
            }
		.invoice-details table th, .invoice-details table td{
			padding: 0;
			margin: 0;
			line-height: normal;
		}
			@page { margin: 0px; }
			body { margin: 0px; }
			table {
					width: 100%;
					border-collapse: collapse;
					margin-bottom: 0px;
				}
				th, td {
					border: 1px solid #9E9E9E;
					padding: 0px 0px;
					text-align: left;
					vertical-align: top;
					font-size: 12px;
					line-height: normal;
				}
				th {
					font-weight: bold;
					line-height: normal;
				}
				p, div, td, th, h1, h2, h3, h4, h5, h6 {
    margin-top: 0 !important;
    margin-bottom: 0 !important;
    line-height: 1 !important; /* Tighter line height */
}
				br {
					display: block;
					content: ""; 
					margin-top: 0;
				}
            <?php endif; ?>
            
            /* Common styles for both HTML and PDF */
            body { 
                font-family: "Assistant", Sans-serif !important; 
                font-size: 12px; 
                line-height: 1.4; 
                margin: 0; 
                padding: 15px;
            }
		.company-logo{
			border: none;
		}
            .invoice-container {
                border: 1px solid #9E9E9E;
                padding: 0px;
                width: 100%;
                max-width: 750px;
                margin: 0 auto;
            }
            .header {
                text-align: left;
                margin-bottom: 0;
                margin-top: 5px;
                display: flex;
                align-items: center;
                padding: 0px 10px;
            }
            .header h1 {
                font-size: 18px;
                margin: 0;
            }
            .company-details {
                margin-bottom: 10px;
                line-height: 1.3;
                padding-left: 30px;
            }
            .company-details p {
                margin: 2px 0;
                font-weight: 500;
            }
            .invoice-title {
                font-size: 20px;
                font-weight: bold;
                text-align: right;
                margin-top: -50px;
                margin-bottom: 20px;
                margin-right: 10px;
            }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 0px;
            }
            th, td {
                border: 1px solid #9E9E9E;
                padding: 6px;
                text-align: left;
                vertical-align: top;
                font-size: 12px;
            }
            th {
                font-weight: bold;
            }
            .invoice-details {
                margin: 0;
            }
            .customer-details {
                margin: 0;
            }
            .invoice-details table th,
            .invoice-details table td {
                width: 50%;
                padding: 2px;
            }
            .invoice-details table th {
                font-weight: normal;
            }
            .invoice-details table td {
                font-weight: bold;
            }
            .customer-details table th {
                padding: 0;
                background-color: #f0f0f0;
            }
            .customer-details .half {
                padding: 0;
            }
            .customer-details table th,
            .customer-details table td {
                width: 50%;
                padding: 4px 8px;
            }
            .items-table th {
                background-color: #f0f0f0;
            }
            .items-table .item-number {
                width: 5%;
                text-align: center;
                border-left: none;
            }
            .items-table .description {
                width: 40%;
            }
            .items-table .hsn {
                width: 10%;
                text-align: center;
            }
            .items-table .qty {
                width: 8%;
                text-align: center;
            }
            .items-table .rate {
                width: 10%;
                text-align: right;
            }
            .items-table .igst {
                width: 12%;
                text-align: center;
            }
            .items-table .cgst {
                text-align: center;
            }
            .items-table .sgst {
                text-align: center;
            }
            .items-table .amount {
                width: 15%;
                text-align: right;
                border-right: none;
            }
            .totals-section {
                margin-top: 0px;
            }
            .totals-section td {
                padding: 4px 8px;
            }
            .totals-section .label {
                text-align: right;
                font-weight: bold;
            }
            .totals-section .value {
                border-right: none;
                text-align: right;
            }
            .total-words {
                margin: 10px 0;
                font-weight: bold;
            }
            .notes-section {
                margin: 10px 0;
            }
            .bank-details {
                margin-top: 15px;
            }
            .bank-details table td {
                width: 20%;
                font-size: 11px;
                padding: 4px;
            }
            .bank-details table td.label {
                font-weight: bold;
            }
            .print-button {
                position: absolute;
                top: 10px;
                right: 10px;
                padding: 8px 16px;
                background: #0073aa;
                color: white;
                border: none;
                border-radius: 4px;
                cursor: pointer;
            }
            .noborder, .noborder th, .noborder td {
                border: none;
            }
            .td-half {
                width: 50%;
            }
            .border-l-none {
                border-left: none;
            }
            .border-r-none {
                border-right: none;
            }
            .border-t-none {
                border-top: none;
            }
            .border-b-none {
                border-bottom: none;
            }
            .bottom-pinvoice {
                width: 100%;
                display: table;
                padding: 0px 0px;
            }
            .bottom-leftinvoice {
                padding-left: 10px;
                padding-bottom: 10px;
				width: 55%;
    			float: left;
            }
            .bank-details td.label {
                font-weight: bold;
            }
            .bank-details, .bank-details th, .bank-details td {
                border: none;
                padding: 2px 4px;
            }
           .bottom-rightinvoice {
				width: 42%;
				float: right;
			}
            .signature {
                text-align: center !important;
                padding-top: 50px !important;
            }
		
            
            @media print {
                .print-button { display: none; }
                body { padding: 0; }
                .invoice-container { margin-top: 20px; }
            }
    </style>
    <script>
        function printInvoice() {
            window.print();
        }
    </script>
</head>
<body>
    <button class="print-button" onclick="printInvoice()">Print Invoice</button>
     <?php if (!$for_pdf): ?>
        <div class="print-button" style="text-align: right; padding: 0px;">
            <button onclick="window.print();" style="padding: 10px 20px; background-color: #0073aa; color: white; border: none; border-radius: 0px; cursor: pointer;">Print Invoice</button>
            <?php if (!isset($_GET['pdf_error'])): ?>
        
            <?php endif; ?>
        </div>
        <?php endif; ?>
	
    <div class="invoice-container">
      <table class="header-table" style="width: 100%; border-collapse: collapse; border: 0;">
  <tbody>
    <tr>
      <!-- Logo -->
      <td class="company-logo" style="width: 25%; vertical-align: middle;">
        <img src="https://bisonlife.in/dplogin/wp-content/uploads/2025/02/Bison-Life-Logo-with-Tagline-e1713533498174.png"
             alt="Bison Life Logo"
             style="width: 100%; max-width: 200px;">
      </td>

      <!-- Company Details -->
      <td class="company-details" style="width: 45%; vertical-align: top; padding-left: 20px; border: none;">
        <h2 style="margin: 0;line-height:normal;">BISONLIFE INDIA PRIVATE LIMITED</h2>

        <?php
        $location_addresses = array(
            'bangalore' => array(
                'address' => '10th Floor, No. 137/34, HMG Ambassador Building,',
                'address2' => 'Residency Road, Sub Post Office, Lottegollahalli,',
                'city_state' => 'Bangalore Karnataka 560025',
                'country' => 'India',
                'phone' => '7042433159',
                'email' => 'abhilash@bisonlife.com',
                'gstin' => 'GSTIN 29AALCB7282M1ZV'
            ),
            'chennai' => array(
                'address' => 'Plot No. 45, Industrial Estate,',
                'address2' => 'Ambattur Industrial Area,',
                'city_state' => 'Chennai Tamil Nadu 600058',
                'country' => 'India',
                'phone' => '7042433159',
                'email' => 'abhilash@bisonlife.com',
                'gstin' => 'GSTIN 33AALCB7282M1Z2'
            ),
            'mumbai' => array(
                'address' => 'Unit No. 304, 3rd Floor, Trade Center,',
                'address2' => 'Bandra Kurla Complex,',
                'city_state' => 'Mumbai Maharashtra 400051',
                'country' => 'India',
                'phone' => '7042433159',
                'email' => 'abhilash@bisonlife.com',
                'gstin' => 'GSTIN 27AALCB7282M1Z4'
            )
        );

        $location_lc = strtolower($location);
        if (!isset($location_addresses[$location_lc])) {
            $location_lc = 'bangalore';
        }

        $address_details = $location_addresses[$location_lc];
	    $shipping_cost = 0;
	    
	    // Get shipping cost based on location from ACF fields
        if ($location_lc == 'bangalore') {
            $shipping_cost = get_field('shipping_cost_bangalore', $order->get_id());
            if (empty($shipping_cost)) {
                $shipping_cost = get_field('shipping_cost_bangalore', 'option');
            }
        } elseif ($location_lc == 'chennai') {
            $shipping_cost = get_field('shipping_cost_chennai', $order->get_id());
            if (empty($shipping_cost)) {
                $shipping_cost = get_field('shipping_cost_chennai', 'option');
            }
        } elseif ($location_lc == 'mumbai') {
            $shipping_cost = get_field('shipping_cost_mumbai', $order->get_id());
            if (empty($shipping_cost)) {
                $shipping_cost = get_field('shipping_cost_mumbai', 'option');
            }
        }

        // If ACF field is empty or not set, fall back to the order's shipping cost
        if (empty($shipping_cost)) {
            $shipping_cost = $order->get_shipping_total();
        }

        // Ensure shipping cost is treated as a number
        $shipping_cost = floatval($shipping_cost);

        // Calculate shipping tax at 18% (always IGST)
        $shipping_tax_rate = 18;
        $shipping_tax_amount = $shipping_cost * 0.18;
	
        ?>

        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['address']); ?></p>
        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['address2']); ?></p>
        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['city_state']); ?></p>
        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['country']); ?></p>
        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['phone']); ?></p>
        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['email']); ?></p>
        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['gstin']); ?></p>
      </td>

      <!-- Invoice Title -->
      <td style="width: 30%; vertical-align: bottom; padding-left: 20px; text-align: right; border:none;">
        <div class="invoice-title" style="font-size: 20px; font-weight: bold;">PROFORMA INVOICE</div>
      </td>
    </tr>
  </tbody>
</table>

        
        <table class="invoice-details">
            <tr>
                <td class="td-half border-l-none border-b-none">
                    <table class="noborder" style="width: 100%;">
                        <tr>
                            <th width="30%">Invoice#</th>
                           <?php
							$year = date('Y');
							$month = date('n');

							// If it's April (4) or later, we are in the next fiscal year
							if ($month >= 4) {
								$fy_start = substr($year, -2);
								$fy_end = substr($year + 1, -2);
							} else {
								$fy_start = substr($year - 1, -2);
								$fy_end = substr($year, -2);
							}

							$financial_year = $fy_start . '-' . $fy_end;
							?>

							<td>: PI/<?php echo $financial_year . '/' . $order->get_order_number(); ?></td>
                        </tr>
                        <tr>
							<?php ?>
                           <th>Invoice Date</th>
<td>: <?php 
    $pi_date = get_post_meta($order->get_id(), '_pi_generation_date', true);
    echo !empty($pi_date) ? date('d/m/Y', strtotime($pi_date)) : date('d/m/Y'); 
?></td>
                        </tr>
                        <tr>
                            <th>Terms</th>
                            <td>: Advance</td>
                        </tr>
                        <tr>
                            <th>Due Date</th>
                            <td>: <?php echo date('d/m/Y'); ?></td>
                        </tr>
                        <tr>
                            <th>P.O.#</th>
                          <?php
							$year = date('Y');
							$month = date('n');

							if ($month >= 4) {
								$fy_start = substr($year, -2);
								$fy_end = substr($year + 1, -2);
							} else {
								$fy_start = substr($year - 1, -2);
								$fy_end = substr($year, -2);
							}

							$financial_year = $fy_start . '-' . $fy_end;
							?>

							<td>: SO/<?php echo $financial_year; ?>/<?php echo $order->get_order_number(); ?></td>
                        </tr>
                    </table>
                </td>
                <td class="border-r-none border-b-none">
                    <table style="width: 100%;"  class="noborder">
                        <tr>
                            <th width="30%">Place Of Supply</th>
                            <td>: <?php $state_code = $order->get_shipping_state();      // e.g., 'GJ'
$country_code = $order->get_shipping_country();  // e.g., 'IN'
$states = WC()->countries->get_states($country_code);

$state_name = isset($states[$state_code]) ? $states[$state_code] : $state_code;
echo esc_html($state_name);?></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        
        <table class="customer-details">
            <tr>
                <td class="td-half half border-l-none border-b-none">
                    <table style="width: 100%;" class="noborder">
                        <tr>
                            <th colspan="2">Bill To</th>
                        </tr>
                        <tr>
                            <td colspan="2">
								<?php 
								$first_name = $order->get_billing_first_name();
								$last_name = $order->get_billing_last_name();
								$company = $order->get_billing_company();
								$address_1 = $order->get_billing_address_1();
								$address_2 = $order->get_billing_address_2();
								$city = $order->get_billing_city();
								$state_code = $order->get_billing_state();
								$postcode = $order->get_billing_postcode();
								$country_code = $order->get_billing_country();
								$phone = $order->get_billing_phone();
								$email = $order->get_billing_email();
	
	

								// Convert state code to full name
								$states = WC()->countries->states;
								$state_name = isset($states[$country_code][$state_code]) ? $states[$country_code][$state_code] : $state_code;

								// Convert country code to full name
								$countries = WC()->countries->countries;
								$country_name = isset($countries[$country_code]) ? $countries[$country_code] : $country_code;

								?>
								<?php if (!empty($company)) : ?>
									<b><?php echo esc_html($company); ?></b><br>
								<?php endif; ?>
								<?php if (!empty($address_1)) : ?>
									<?php echo esc_html($address_1); ?><br>
								<?php endif; ?>

								<?php if (!empty($address_2)) : ?>
									<?php echo esc_html($address_2); ?><br>
								<?php endif; ?>

								<?php if (!empty($city)) : ?>
									<?php echo esc_html($city); ?><br>
								<?php endif; ?>
								<?php if (!empty($postcode)) : ?>
									<?php echo esc_html($postcode); ?>
								<?php endif; ?>

								<?php if (!empty($state_name)) : ?>
									<?php echo esc_html($state_name); ?><br>
								<?php endif; ?>
								<?php if (!empty($country_name)) : ?>
									<?php echo esc_html($country_name); ?><br>
								<?php endif; ?>

								
 								<?php 
                                $billing_gstin = get_post_meta($order->get_id(), 'billing_gst_number', true);
                                if($billing_gstin) {
                                    echo 'GSTIN ' . $billing_gstin . '<br>';
                                }
                                ?>
								

                               <?php 
                                $billing_contact_person = get_post_meta($order->get_id(), 'billing_contact_person', true);
                                if($billing_contact_person) {
                                    echo  $billing_contact_person . '<br>';
                                }
                                ?>

								
								<?php if (!empty($phone)) : ?>
									<?php echo esc_html($phone); ?><br>
								<?php endif; ?>

								<?php if (!empty($email)) : ?>
									<?php echo esc_html($email); ?><br>
								<?php endif; ?>
                               
								
                            </td>
                        </tr>
                    </table>
                </td>
                <td class="half border-r-none border-b-none">
                    <table style="width: 100%;" class="noborder">
                        <tr>
                            <th colspan="2">Ship To</th>
                        </tr>
                        <tr>
                            <td colspan="2">
                             
                                <?php echo $order->get_formatted_shipping_address(); ?><br>
								 <?php echo $order->get_shipping_first_name() . ' ' . $order->get_shipping_last_name(); ?>  <br>
								<?php echo $order->get_shipping_phone(); ?><br>
								<?php 
								// Create a function to get the shipping GST from various sources
								$shipping_gst = '';

								// First check if there's a specific shipping GST meta
								$shipping_gst = get_post_meta($order->get_id(), '_shipping_gst_number', true);

								// If not found, try to get it from the order meta
								if (empty($shipping_gst)) {
									$shipping_gst = $order->get_meta('shippinggst');
								}

								// If not found, try to get it from the shipping meta
								if (empty($shipping_gst)) {
									$shipping_gst = $order->get_meta('_shipping_gst');
								}

								// If not found and it's a registered user, try to get from user meta
								if (empty($shipping_gst) && $order->get_user_id()) {
									$shipping_gst = get_user_meta($order->get_user_id(), 'shipping_gst_number', true);
								}

								// Display GST if available - only display it once
								if(!empty($shipping_gst)) {
									echo 'GSTIN: ' . $shipping_gst . '<br>';
								}
								?>
																 
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
   <table class="items-table">
    <thead>
        <tr>
            <th class="item-number">#</th>
            <th class="description">Item & Description</th>
            <th class="hsn">HSN/SAC</th>
            <th class="qty">Qty</th>
            <th class="rate">Rate</th>
            <th class="discount">Discount</th>
            <?php
            // Get the order's shipping state
            $order_state = $order->get_shipping_state();
            
            // Normalize location for comparison
            $location_lc = strtolower($location);
            
            // Map location names to state codes for proper comparison
            $location_state_mapping = array(
                'bangalore' => 'KA',
                'bengaluru' => 'KA', // Alternative spelling
                'karnataka' => 'KA',
                'chennai' => 'TN',
                'tamil nadu' => 'TN',
                'mumbai' => 'MH',
                'maharashtra' => 'MH',
                'delhi' => 'DL',
                'new delhi' => 'DL',
                // Add more mappings as needed
            );
            
            // Get state code for the location
            $location_state = isset($location_state_mapping[$location_lc]) ? $location_state_mapping[$location_lc] : $location;
            
            // Check if fulfillment location state matches shipping state
            $is_same_state = (strtoupper($location_state) == strtoupper($order_state));
            
            // For debugging - remove in production
            // echo "Location: $location, Location State: $location_state, Order State: $order_state, Is Same State: " . ($is_same_state ? 'Yes' : 'No') . "<br>";
            
            if ($is_same_state) {
                // Show CGST and SGST columns for same-state transactions
                echo '<th class="cgst" colspan="2">CGST</th>';
                echo '<th class="sgst" colspan="2">SGST</th>';
            } else {
                // Show IGST column for different-state transactions
                echo '<th class="igst" colspan="2">IGST</th>';
            }
            ?>
            <th class="amount">Amount</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $location_total = 0;
        $location_tax_total = 0;
        $location_cgst_total = 0;
        $location_sgst_total = 0;
        $location_igst_total = 0;
        $location_discount_total = 0;
        $item_count = 1;
        
        foreach ($order->get_items() as $item_id => $item) {
            $item_location = $item->get_meta('_fulfillment_location', true);
            
            if (strtolower($item_location) == strtolower($location)) {
                $product = $item->get_product();
                $price = $item->get_subtotal() / $item->get_quantity();
                $quantity = $item->get_quantity();
                $total_tax_amount = $item->get_total_tax();
                $total_amount = $item->get_total() + $total_tax_amount;
                
                // Calculate discount
                $discount = $item->get_subtotal() - $item->get_total();
                
                // Check if shipping state matches fulfillment location using improved mapping
                $item_location_lc = strtolower($item_location);
                $item_location_state = isset($location_state_mapping[$item_location_lc]) ? $location_state_mapping[$item_location_lc] : $item_location;
                $is_item_same_state = (strtoupper($item_location_state) == strtoupper($order_state));
                
                // Initialize tax variables
                $cgst_rate = 0;
                $sgst_rate = 0;
                $igst_rate = 0;
                $cgst_amount = 0;
                $sgst_amount = 0;
                $igst_amount = 0;
                $total_tax_rate = 0;
                
                // Get tax data from the order item
                $tax_data = $item->get_taxes();
                
                // First, let's determine the total tax rate by examining all applied taxes
                if (!empty($tax_data['total'])) {
                    $taxes = $order->get_taxes();
                    foreach ($taxes as $tax) {
                        $tax_rate_id = $tax->get_rate_id();
                        
                        // If this tax was applied to the item
                        if (isset($tax_data['total'][$tax_rate_id]) && $tax_data['total'][$tax_rate_id] > 0) {
                            // Get the tax rate percentage and name
                            $tax_rate_data = WC_Tax::_get_tax_rate($tax_rate_id);
                            if ($tax_rate_data) {
                                $tax_rate = isset($tax_rate_data['tax_rate']) ? $tax_rate_data['tax_rate'] : 0;
                                $tax_name = isset($tax_rate_data['tax_rate_name']) ? $tax_rate_data['tax_rate_name'] : '';
                                $tax_amount = $tax_data['total'][$tax_rate_id];
                                
                                // Add to total rate to determine overall GST percentage
                                if ($tax_name == 'CGST' || $tax_name == 'SGST' || $tax_name == 'IGST') {
                                    $total_tax_rate += $tax_rate;
                                }
                                
                                // Store specific tax amounts based on name
                                if ($tax_name == 'CGST') {
                                    $cgst_rate = $tax_rate;
                                    $cgst_amount = $tax_amount;
                                    $location_cgst_total += $tax_amount;
                                } else if ($tax_name == 'SGST') {
                                    $sgst_rate = $tax_rate;
                                    $sgst_amount = $tax_amount;
                                    $location_sgst_total += $tax_amount;
                                } else if ($tax_name == 'IGST') {
                                    $igst_rate = $tax_rate;
                                    $igst_amount = $tax_amount;
                                    $location_igst_total += $tax_amount;
                                }
                            }
                        }
                    }
                }
                
                // Now let's ensure we have the right tax values based on state comparison
                if ($is_item_same_state) {
                    // Same state: tax should be split between CGST and SGST
                    // If no CGST/SGST found but we have IGST or total tax, calculate them
                    if (($cgst_rate == 0 || $sgst_rate == 0) && $igst_rate > 0) {
                        // Split IGST into CGST and SGST
                        $cgst_rate = $igst_rate / 2;
                        $sgst_rate = $igst_rate / 2;
                        $cgst_amount = $igst_amount / 2;
                        $sgst_amount = $igst_amount / 2;
                        
                        // Update totals
                        $location_cgst_total += $cgst_amount;
                        $location_sgst_total += $sgst_amount;
                        $location_igst_total -= $igst_amount;
                        
                        // Zero out IGST for display
                        $igst_rate = 0;
                        $igst_amount = 0;
                    } else if (($cgst_rate == 0 || $sgst_rate == 0) && $total_tax_amount > 0) {
                        // If we have a total rate from above, use it, otherwise estimate from amount
                        if ($total_tax_rate == 0) {
                            $total_tax_rate = round(($total_tax_amount / $item->get_total()) * 100, 1);
                        }
                        
                        // Split the rate and amount
                        $cgst_rate = $total_tax_rate / 2;
                        $sgst_rate = $total_tax_rate / 2;
                        $cgst_amount = $total_tax_amount / 2;
                        $sgst_amount = $total_tax_amount / 2;
                        
                        // Update totals
                        $location_cgst_total += $cgst_amount;
                        $location_sgst_total += $sgst_amount;
                    }
                } else {
                    // Different state: tax should be IGST only
                    // If no IGST found but we have CGST/SGST or total tax, calculate it
                    if ($igst_rate == 0 && ($cgst_rate > 0 || $sgst_rate > 0)) {
                        // Combine CGST and SGST into IGST
                        $igst_rate = $cgst_rate + $sgst_rate;
                        $igst_amount = $cgst_amount + $sgst_amount;
                        
                        // Update totals
                        $location_igst_total += $igst_amount;
                        $location_cgst_total -= $cgst_amount;
                        $location_sgst_total -= $sgst_amount;
                        
                        // Zero out CGST and SGST for display
                        $cgst_rate = 0;
                        $sgst_rate = 0;
                        $cgst_amount = 0;
                        $sgst_amount = 0;
                    } else if ($igst_rate == 0 && $total_tax_amount > 0) {
                        // If we have rates from above, use them, otherwise estimate from amount
                        if ($total_tax_rate == 0) {
                            $total_tax_rate = round(($total_tax_amount / $item->get_total()) * 100, 1);
                        }
                        
                        // Set full rate and amount as IGST
                        $igst_rate = $total_tax_rate;
                        $igst_amount = $total_tax_amount;
                        
                        // Update totals
                        $location_igst_total += $igst_amount;
                    }
                }
                
                // Add to location totals
                $location_total += $item->get_total();
                $location_tax_total += $total_tax_amount;
                $location_discount_total += $discount;
                
                // Get HSN code
                $hsn_code = '';
                
                // Method 1: Try ACF field
                if (function_exists('get_field')) {
                    $hsn_code = get_field('hsn', $product->get_id());
                }
                
                // Method 2: Try post meta
                if (empty($hsn_code)) {
                    $hsn_code = get_post_meta($product->get_id(), 'hsn', true);
                }
                
                // Method 3: Try with underscore prefix
                if (empty($hsn_code)) {
                    $hsn_code = get_post_meta($product->get_id(), '_hsn', true);
                }
                
                // Method 4: Try the field you mentioned earlier
                if (empty($hsn_code)) {
                    $hsn_code = get_post_meta($product->get_id(), 'global_unique_id', true);
                }
                
                // Method 5: For variations, get from parent product
                if (empty($hsn_code) && $product && $product->is_type('variation')) {
                    $parent_id = $product->get_parent_id();
                    $hsn_code = get_post_meta($parent_id, 'hsn', true);
                    
                    if (empty($hsn_code)) {
                        $hsn_code = get_field('hsn', $parent_id);
                    }
                }
                
                echo '<tr>';
                echo '<td class="item-number">' . $item_count . '</td>';
                echo '<td class="description">' . $item->get_name();
                if ($product && $product->get_sku()) {
                    echo '<br>' . $product->get_sku();
                }
                echo '</td>';
                echo '<td class="hsn">' . $hsn_code . '</td>';
                
                // Get product from order item
                $product = $item->get_product();

                // Only process case information if we have a valid product
                if ($product) {
                    $product_id = $product->get_id();
                    
                    // Get unit label
                    $unit_label = get_post_meta($product_id, 'unit_label', true);
                    if (empty($unit_label) && $product->is_type('variation')) {
                        $parent_id = $product->get_parent_id();
                        $unit_label = get_post_meta($parent_id, 'unit_label', true);
                    }
                    $unit_label = !empty($unit_label) ? $unit_label : 'Pair';
                    $unit_text = ' ' . esc_html($unit_label);
                    
                    // Get MOQ for case calculation
                    $moq = 0;
                    if (function_exists('get_field')) {
                        $moq = intval(get_field('minimum_order_quanity', $product_id));
                        if ($moq <= 0 && $product->is_type('variation')) {
                            $parent_id = $product->get_parent_id();
                            $moq = intval(get_field('minimum_order_quanity', $parent_id));
                        }
                    }
                    
                    // Default to 1 if no valid MOQ
                    $moq = ($moq > 0) ? $moq : 1;
                    
                    // Calculate and show cases if applicable
                    $cases_html = '';
                    if ($moq > 1 && $quantity >= $moq) {
                        $cases = floor($quantity / $moq);
                        if ($cases > 0) {
                            $cases_html = ' <span class="case-info">(' . $cases . ' case' . ($cases != 1 ? 's' : '') . ')</span>';
                        }
                    }
                    
                    // Output the quantity cell with unit and case info
                    echo '<td class="qty">' . $quantity . $unit_text . $cases_html . '</td>';
                } else {
                    // Fallback if no product is found
                    echo '<td class="qty">' . $quantity . '</td>';
                }
                
                echo '<td class="rate">' . number_format($price, 2) . '</td>';
                echo '<td class="discount">' . ($discount > 0 ? number_format($discount, 2) : '-') . '</td>';
                
                if ($is_same_state) {
                    // Show CGST and SGST columns for same state transactions
                    echo '<td style="text-align: center;">' . number_format($cgst_rate, 1) . '%</td>';
                    echo '<td style="text-align: right;">' . number_format($cgst_amount, 2) . '</td>';
                    echo '<td style="text-align: center;">' . number_format($sgst_rate, 1) . '%</td>';
                    echo '<td style="text-align: right;">' . number_format($sgst_amount, 2) . '</td>';
                } else {
                    // Show IGST column for different state transactions
                    echo '<td style="text-align: center;">' . number_format($igst_rate, 1) . '%</td>';
                    echo '<td style="text-align: right;">' . number_format($igst_amount, 2) . '</td>';
                }
                
                echo '<td class="amount">' . number_format($total_amount, 2) . '</td>';
                echo '</tr>';
                
                $item_count++;
            }
        }
        
        ?>
    </tbody>
</table>
		<!-- Bottom section with totals, bank details and QR code -->
<table style="width:100%; border-collapse: collapse; margin: 0; padding: 0; border: none;">
    <tr>
        <!-- Left column - contains words, notes, bank details, QR code -->
        <td style="width:60%; vertical-align: top; padding: 5px; border: none;">
            
            <!-- Total in words -->
            <div style="margin-bottom: 5px;">
                <strong>Total In Words</strong><br>
                <?php 
                // Use our custom shipping cost and tax for the total amount calculation
                $total_amount = $location_total + $location_tax_total + $shipping_cost + $shipping_tax_amount;
                
                // Improved number to words function (use your existing function)
                function improved_number_to_words($number) {
                    $ones = array(
                        0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
                        6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
                        11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
                        15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
                        19 => 'Nineteen'
                    );
                    
                    $tens = array(
                        2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
                        6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety'
                    );
                    
                    $scales = array('', 'Thousand', 'Lakh', 'Crore');
                    
                    if ($number == 0) {
                        return 'Zero';
                    }
                    
                    // Handle decimals
                    $number = round($number, 2);
                    $whole = floor($number);
                    $fraction = round(($number - $whole) * 100);
                    
                    // Convert whole number to words
                    $output = '';
                    $num_length = strlen((string)$whole);
                    
                    // Indian numbering system - divide into 2-digit groups after the first 3 digits
                    $groups = array();
                    if ($num_length > 3) {
                        // Get the last 3 digits
                        $groups[] = $whole % 1000;
                        $whole = floor($whole / 1000);
                        
                        // Get the rest in 2-digit groups
                        $group_count = 1;
                        while ($whole > 0) {
                            $groups[] = $whole % 100;
                            $whole = floor($whole / 100);
                            $group_count++;
                        }
                    } else {
                        $groups[] = $whole;
                    }
                    
                    // Process each group
                    for ($i = count($groups) - 1; $i >= 0; $i--) {
                        $group = $groups[$i];
                        
                        if ($group > 0) {
                            $scale_key = $i;
                            if ($scale_key >= count($scales)) {
                                $scale_key = $scale_key % 2 + 2; // Alternate between Lakh and Crore
                            }
                            
                            // For the first group (hundreds)
                            if ($i == 0) {
                                // Extract hundreds place
                                $hundreds = floor($group / 100);
                                $tens_ones = $group % 100;
                                
                                if ($hundreds > 0) {
                                    $output .= $ones[$hundreds] . ' Hundred';
                                    if ($tens_ones > 0) {
                                        $output .= ' ';
                                    }
                                }
                                
                                // Handle tens and ones place
                                if ($tens_ones > 0) {
                                    if ($tens_ones < 20) {
                                        $output .= $ones[$tens_ones];
                                    } else {
                                        $output .= $tens[floor($tens_ones / 10)];
                                        $ones_digit = $tens_ones % 10;
                                        if ($ones_digit > 0) {
                                            $output .= ' ' . $ones[$ones_digit];
                                        }
                                    }
                                }
                            } 
                            // For other groups (thousands, lakhs, crores)
                            else {
                                if ($group < 20) {
                                    $output .= $ones[$group];
                                } else {
                                    $output .= $tens[floor($group / 10)];
                                    $ones_digit = $group % 10;
                                    if ($ones_digit > 0) {
                                        $output .= ' ' . $ones[$ones_digit];
                                    }
                                }
                                
                                $output .= ' ' . $scales[$scale_key];
                            }
                            
                            if ($i > 0) {
                                $output .= ' ';
                            }
                        }
                    }
                    
                    // Add paise if applicable
                    if ($fraction > 0) {
                        $output .= ' and ';
                        if ($fraction < 20) {
                            $output .= $ones[$fraction];
                        } else {
                            $output .= $tens[floor($fraction / 10)];
                            $ones_digit = $fraction % 10;
                            if ($ones_digit > 0) {
                                $output .= ' ' . $ones[$ones_digit];
                            }
                        }
                        $output .= ' Paise';
                    }
                    
                    if (empty($output)) {
                        return 'Zero';
                    }
                    
                    return $output;
                }
                
                echo 'Indian Rupee ' . improved_number_to_words($total_amount) . ' Only';
                ?>
            </div>
            
            <!-- Notes section -->
            <div style="margin-bottom: 10px !important;">
                <strong>Notes</strong><br>
                Thanks for your business.
            </div>
            <div style="margin-bottom: 10px !important;">
                <strong style="margin-bottom: 10px !important;">I hereby agree to the terms & conditions of BisonLife</strong>
                
					<p><b>Payment Terms:</b> As per agreement</p>
				 <p><b>Taxes:</b> GST is charged as applicable under the Goods and Services Tax Act.
Delivery: The seller is not responsible for any delays caused due to unforeseen
						circumstances or third-party logistics.</p>
				 <p><b>Returns & Refunds:</b> Goods once sold will not be taken back or exchanged
unless there is a manufacturing defect. Any claims must be made within 7 days
of receipt.</p>
				 <p><b>Ownership of Goods:</b> Ownership of goods remains with the seller until full
payment is received.</p>
				 <p><b>Cancellation Policy:</b> Orders once confirmed cannot be cancelled. Any
exceptions are at the discretion of the seller.</p>
				
            </div>
            <!-- Bank details table -->
            <!-- Bank details table -->
<?php 
// Get the selected bank account details
function get_selected_bank_details($order_id) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'bank_details';
    
    // Get selected bank account ID
    $selected_bank_id = get_post_meta($order_id, '_selected_bank_account', true);
    
    // Default bank details (fallback)
    $default_bank = array(
        'account_holder_name' => 'M/S. BISONLIFE INDIA PVT LTD',
        'account_number' => '736505000199',
        'ifsc_code' => 'ICIC0007365',
        'bank_name' => 'ICICI BANK LTD',
        'branch_address' => 'WHITEFIELD, BANGALORE',
        'swift_code' => 'ICICINBBCTS'
    );
    
    // If no selection or empty table, return default
    if (empty($selected_bank_id)) {
        return (object)$default_bank;
    }
    
    // Check if table exists
    $table_exists = $wpdb->get_var("SHOW TABLES LIKE '$table_name'") === $table_name;
    if (!$table_exists) {
        return (object)$default_bank;
    }
    
    // Get bank details
    $bank_details = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $selected_bank_id));
    
    // Return selected bank or default if not found
    return $bank_details ? $bank_details : (object)$default_bank;
}

// Get bank details for this order
$bank_details = get_selected_bank_details($order->get_id());
?>
<table style="width:100%; border-collapse: collapse; margin: 0; padding: 0; border: none;">
    <tr>
        <td style="width:40%; padding: 2px; font-weight: bold; border: none;">Account Holder Name</td>
        <td style="width:60%; padding: 2px; border: none;"><?php echo esc_html($bank_details->account_holder_name); ?></td>
    </tr>
    <tr>
        <td style="padding: 2px; font-weight: bold; border: none;">Account Number</td>
        <td style="padding: 2px; border: none;"><?php echo esc_html($bank_details->account_number); ?></td>
    </tr>
    <tr>
        <td style="padding: 2px; font-weight: bold; border: none;">IFS Code</td>
        <td style="padding: 2px; border: none;"><?php echo esc_html($bank_details->ifsc_code); ?></td>
    </tr>
    <tr>
        <td style="padding: 2px; font-weight: bold; border: none;">Bank Name</td>
        <td style="padding: 2px; border: none;"><?php echo esc_html($bank_details->bank_name); ?></td>
    </tr>
    <tr>
        <td style="padding: 2px; font-weight: bold; border: none;">Branch Address</td>
        <td style="padding: 2px; border: none;"><?php echo esc_html($bank_details->branch_address); ?></td>
    </tr>
    <tr>
        <td style="padding: 2px; font-weight: bold; border: none;">SWIFT Code</td>
        <td style="padding: 2px; border: none;"><?php echo esc_html($bank_details->swift_code); ?></td>
    </tr>
</table>
            
            <!-- QR Code Section -->
           <!-- QR Code Section -->
<table style="width:100%; border-collapse: collapse; margin-top: 10px; padding: 0; border: none;">
    <tr>
        <td style="width:100px; vertical-align: top; border: none;">
    <?php
    // Get order details dynamically
    $order_number = $order->get_order_number();
    $order_total = number_format($location_total + $location_tax_total + $shipping_cost + $shipping_tax_amount, 2);
    $company = 'BISONLIFE INDIA PRIVATE LIMITED';
    $account = '736505000199';
    $ifsc = 'ICIC0007365';

    // Calculate financial year
    $year = date('Y');
    $month = date('n');
    // If it's April (4) or later, we are in the next fiscal year
    if ($month >= 4) {
        $fy_start = substr($year, -2);
        $fy_end = substr($year + 1, -2);
    } else {
        $fy_start = substr($year - 1, -2);
        $fy_end = substr($year, -2);
    }
    $financial_year = $fy_start . '-' . $fy_end;
    
    // Get invoice number (using order number or custom invoice number if available)
    $invoice_number = "PI/" . $financial_year ."/". sprintf('%06d', $order_number);
    
    // Get invoice date (order date)
    $invoice_date = $order->get_date_created()->format('d/m/Y');
    
    // Get due date (same as invoice date for 100% advance)
    $due_date = $invoice_date;
    
    // Payment terms
    $payment_terms = "100% ADVANCE";
    
    // Format total amount with rupee symbol
    $total_amount = "Rs." . $order_total;
    
    // Create a detailed text for the QR code
    $qr_text = "$invoice_number INV DT-$invoice_date TOTAL- $total_amount DUE DATE- $due_date PAYMENT TERMS- $payment_terms COMPANY NAME- $company";
    
    // For UPI payment (if you want to keep the UPI functionality)
    $upi_payment = "upi://pay?pa=$account@icici&pn=$company&am=$order_total&cu=INR&tn=Invoice $order_number";
    
    // Choose which content to use for the QR code
    // Option 1: Just use the text details without UPI functionality
    $qr_content = $qr_text;
    
    // Option 2: Keep the UPI payment functionality (uncomment this line and comment the above line if you want UPI)
    // $qr_content = $upi_payment;
    
    // Create QR code with properly encoded data (single encoding)
    $qr_url = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($qr_content);
    ?>
    <img src="<?php echo $qr_url; ?>" alt="Payment QR Code" style="width: 100px; height: 100px;">
</td>
        <td style="vertical-align: middle; padding-left: 10px; border: none;">
            <div style="margin: 0; padding: 0; font-weight: bold; font-size: 12px;">Scan the QR code to view the configured information.</div>
        </td>
    </tr>
</table>
        </td>
        
       <!-- Right column - contains totals table -->
<td style="width:40%; vertical-align: top; padding: 0px; border: none;">
 <table style="width:100%; border-collapse: collapse; border: 1px solid #9E9E9E; border-top: none;border-right: none;">
    <?php
    // Get the order's shipping state
    $order_state = $order->get_shipping_state();
    
    // Normalize location for comparison
    $location_lc = strtolower($location);
    
    // Map location names to state codes for proper comparison
    $location_state_mapping = array(
        'bangalore' => 'KA',
        'bengaluru' => 'KA', // Alternative spelling
        'karnataka' => 'KA',
        'chennai' => 'TN',
        'tamil nadu' => 'TN',
        'mumbai' => 'MH',
        'maharashtra' => 'MH',
        'delhi' => 'DL',
        'new delhi' => 'DL',
        // Add more mappings as needed
    );
    
    // Get state code for the location
    $location_state = isset($location_state_mapping[$location_lc]) ? $location_state_mapping[$location_lc] : $location;
    
    // Check if fulfillment location state matches shipping state
    $is_split_tax_order = (strtoupper($location_state) == strtoupper($order_state));
    
    // For debugging - remove in production
    // echo "Location: $location, Location State: $location_state, Order State: $order_state, Is Split Tax: " . ($is_split_tax_order ? 'Yes' : 'No') . "<br>";
    
    // Define shipping tax rate
    $shipping_tax_rate = 18; // Default GST rate for shipping
    
    // Determine shipping tax label based on state comparison
    if ($is_split_tax_order) {
        $half_rate = $shipping_tax_rate / 2;
        $shipping_tax_label = "CGST " . number_format($half_rate, 1) . "% + SGST " . number_format($half_rate, 1) . "%";
    } else {
        $shipping_tax_label = "IGST " . number_format($shipping_tax_rate, 1) . "%";
    }
    
    // Track different tax rates and amounts
    $igst_rates = array();
    $igst_amounts = array();
    $cgst_rates = array();
    $cgst_amounts = array();
    $sgst_rates = array();
    $sgst_amounts = array();
    
    // Process all items to collect tax rates and amounts
    foreach ($order->get_items() as $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (strtolower($item_location) == strtolower($location)) {
            // Apply location mapping to item location as well for consistent comparison
            $item_location_lc = strtolower($item_location);
            $item_location_state = isset($location_state_mapping[$item_location_lc]) ? $location_state_mapping[$item_location_lc] : $item_location;
            $item_is_split_tax = (strtoupper($item_location_state) == strtoupper($order_state));
            
            $tax_data = $item->get_taxes();
            if (!empty($tax_data['total'])) {
                $taxes = $order->get_taxes();
                
                // First pass: collect all tax information
                $total_rate = 0;
                $total_amount = 0;
                $has_igst = false;
                $has_cgst_sgst = false;
                $collected_rates = array();
                
                foreach ($taxes as $tax) {
                    $tax_rate_id = $tax->get_rate_id();
                    if (isset($tax_data['total'][$tax_rate_id]) && $tax_data['total'][$tax_rate_id] > 0) {
                        $tax_rate_data = WC_Tax::_get_tax_rate($tax_rate_id);
                        if ($tax_rate_data) {
                            $tax_rate = isset($tax_rate_data['tax_rate']) ? $tax_rate_data['tax_rate'] : 0;
                            $tax_name = isset($tax_rate_data['tax_rate_name']) ? $tax_rate_data['tax_rate_name'] : '';
                            $tax_amount = $tax_data['total'][$tax_rate_id];
                            
                            $total_rate += $tax_rate;
                            $total_amount += $tax_amount;
                            $collected_rates[$tax_name] = $tax_rate;
                            
                            if ($tax_name == 'IGST') {
                                $has_igst = true;
                            }
                            if ($tax_name == 'CGST' || $tax_name == 'SGST') {
                                $has_cgst_sgst = true;
                            }
                            
                            // Round rate to nearest whole number for grouping
                            $rate_key = number_format($tax_rate, 0);
                            
                            // Store original tax values
                            if ($tax_name == 'CGST') {
                                if (!isset($cgst_rates[$rate_key])) {
                                    $cgst_rates[$rate_key] = $tax_rate;
                                    $cgst_amounts[$rate_key] = 0;
                                }
                                $cgst_amounts[$rate_key] += $tax_amount;
                            } else if ($tax_name == 'SGST') {
                                if (!isset($sgst_rates[$rate_key])) {
                                    $sgst_rates[$rate_key] = $tax_rate;
                                    $sgst_amounts[$rate_key] = 0;
                                }
                                $sgst_amounts[$rate_key] += $tax_amount;
                            } else if ($tax_name == 'IGST') {
                                if (!isset($igst_rates[$rate_key])) {
                                    $igst_rates[$rate_key] = $tax_rate;
                                    $igst_amounts[$rate_key] = 0;
                                }
                                $igst_amounts[$rate_key] += $tax_amount;
                            }
                        }
                    }
                }
                
                // Second pass: adjust tax allocation based on location vs shipping state
                if ($is_split_tax_order && $has_igst && !$has_cgst_sgst) {
                    // Need to convert IGST to CGST+SGST
                    foreach ($igst_rates as $rate_key => $rate) {
                        if (isset($igst_amounts[$rate_key]) && $igst_amounts[$rate_key] > 0) {
                            // Split IGST rate and amount into CGST and SGST
                            $half_rate = $rate / 2;
                            $half_rate_key = number_format($half_rate, 0);
                            $half_amount = $igst_amounts[$rate_key] / 2;
                            
                            // Add to CGST
                            if (!isset($cgst_rates[$half_rate_key])) {
                                $cgst_rates[$half_rate_key] = $half_rate;
                                $cgst_amounts[$half_rate_key] = 0;
                            }
                            $cgst_amounts[$half_rate_key] += $half_amount;
                            
                            // Add to SGST
                            if (!isset($sgst_rates[$half_rate_key])) {
                                $sgst_rates[$half_rate_key] = $half_rate;
                                $sgst_amounts[$half_rate_key] = 0;
                            }
                            $sgst_amounts[$half_rate_key] += $half_amount;
                            
                            // Remove from IGST
                            $igst_amounts[$rate_key] = 0;
                        }
                    }
                } else if (!$is_split_tax_order && !$has_igst && $has_cgst_sgst) {
                    // Need to convert CGST+SGST to IGST
                    foreach ($cgst_rates as $rate_key => $rate) {
                        if (isset($cgst_amounts[$rate_key]) && $cgst_amounts[$rate_key] > 0 && 
                            isset($sgst_rates[$rate_key]) && $sgst_amounts[$rate_key] > 0) {
                            
                            // Combine CGST and SGST rates into IGST
                            $combined_rate = $rate * 2; // Double the CGST rate
                            $combined_rate_key = number_format($combined_rate, 0);
                            $combined_amount = $cgst_amounts[$rate_key] + $sgst_amounts[$rate_key];
                            
                            // Add to IGST
                            if (!isset($igst_rates[$combined_rate_key])) {
                                $igst_rates[$combined_rate_key] = $combined_rate;
                                $igst_amounts[$combined_rate_key] = 0;
                            }
                            $igst_amounts[$combined_rate_key] += $combined_amount;
                            
                            // Remove from CGST and SGST
                            $cgst_amounts[$rate_key] = 0;
                            $sgst_amounts[$rate_key] = 0;
                        }
                    }
                }
            }
        }
    }
    
    // Add shipping tax to IGST or CGST+SGST depending on location comparison
    if ($is_split_tax_order) {
        // Same state: Split shipping tax between CGST and SGST
        $half_rate = $shipping_tax_rate / 2;
        $half_rate_key = number_format($half_rate, 0);
        
        // Add half to CGST
        if (!isset($cgst_rates[$half_rate_key])) {
            $cgst_rates[$half_rate_key] = $half_rate;
            $cgst_amounts[$half_rate_key] = 0;
        }
        $cgst_amounts[$half_rate_key] += $shipping_tax_amount / 2;
        
        // Add half to SGST
        if (!isset($sgst_rates[$half_rate_key])) {
            $sgst_rates[$half_rate_key] = $half_rate;
            $sgst_amounts[$half_rate_key] = 0;
        }
        $sgst_amounts[$half_rate_key] += $shipping_tax_amount / 2;
    } else {
        // Different state: Add to IGST
        $rate_key = number_format($shipping_tax_rate, 0);
        
        if (!isset($igst_rates[$rate_key])) {
            $igst_rates[$rate_key] = $shipping_tax_rate;
            $igst_amounts[$rate_key] = 0;
        }
        $igst_amounts[$rate_key] += $shipping_tax_amount;
    }
    ?>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E; border-top: none;">Sub Total</td>
        <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-top: none; border-right: none;"><?php echo number_format($location_total + $location_discount_total, 2); ?></td>
    </tr>
    <?php if ($location_discount_total > 0) : ?>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">Discount</td>
        <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;">-<?php echo number_format($location_discount_total, 2); ?></td>
    </tr>
    <?php endif; ?>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">Shipping charge <br> <small>(<?php echo $shipping_tax_label; ?>)</small></td>
        <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;"><?php echo number_format($shipping_cost, 2); ?></td>
    </tr>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">Total Taxable Amount</td>
        <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;"><?php echo number_format($location_total + $shipping_cost, 2); ?></td>
    </tr>
    
    <?php if ($is_split_tax_order) : ?>
        <?php 
        // Sort CGST rates
        ksort($cgst_rates);
        // Display each CGST rate
        foreach ($cgst_rates as $rate_key => $rate) :
            if (isset($cgst_amounts[$rate_key]) && $cgst_amounts[$rate_key] > 0) :
        ?>
        <tr>
            <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">CGST (<?php echo number_format($rate, 1); ?>%)</td>
            <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;"><?php echo number_format($cgst_amounts[$rate_key], 2); ?></td>
        </tr>
        <?php endif; endforeach; ?>
        
        <?php 
        // Sort SGST rates
        ksort($sgst_rates);
        // Display each SGST rate
        foreach ($sgst_rates as $rate_key => $rate) :
            if (isset($sgst_amounts[$rate_key]) && $sgst_amounts[$rate_key] > 0) :
        ?>
        <tr>
            <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">SGST (<?php echo number_format($rate, 1); ?>%)</td>
            <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;"><?php echo number_format($sgst_amounts[$rate_key], 2); ?></td>
        </tr>
        <?php endif; endforeach; ?>
    <?php else : ?>
        <?php 
        // Sort IGST rates
        ksort($igst_rates);
        // Display each IGST rate
        foreach ($igst_rates as $rate_key => $rate) :
            if (isset($igst_amounts[$rate_key]) && $igst_amounts[$rate_key] > 0) :
        ?>
        <tr>
            <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">IGST (<?php echo number_format($rate, 1); ?>%)</td>
            <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;"><?php echo number_format($igst_amounts[$rate_key], 2); ?></td>
        </tr>
        <?php endif; endforeach; ?>
    <?php endif; ?>
    
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">Rounding</td>
        <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;">0.00</td>
    </tr>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: bold; border: 1px solid #9E9E9E;">Total</td>
        <td style="text-align: right; padding: 4px; font-weight: bold; border: 1px solid #9E9E9E; border-right: none;">Rs.<?php echo number_format($location_total + $location_tax_total + $shipping_cost + $shipping_tax_amount, 2); ?></td>
    </tr>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: bold; border: 1px solid #9E9E9E; border-bottom: none;">Balance Due</td>
        <td style="text-align: right; padding: 4px; font-weight: bold; border: 1px solid #9E9E9E; border-right: none; border-bottom: none;">Rs.<?php echo number_format($location_total + $location_tax_total + $shipping_cost + $shipping_tax_amount, 2); ?></td>
    </tr>
    <tr>
        <td colspan="2" style="text-align: center; padding-top: 40px; font-weight: bold; border: 1px solid #9E9E9E; border-right: none;">Authorized Signature</td>
    </tr>
</table>
</td>
    </tr>
</table>
        
       
        
        
    </div>
</body>
</html>
    <?php
}

// Install mPDF library (if not already installed)
// Run this once: composer require mpdf/mpdf

// Add proforma invoice download to order received page
add_action('woocommerce_thankyou', 'add_proforma_invoice_download_button', 20);
function add_proforma_invoice_download_button($order_id) {
    $order = wc_get_order($order_id);
    if (!$order) {
        return;
    }
    
    // Get all unique locations from order items
    $locations = array();
    foreach ($order->get_items() as $item_id => $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (!empty($item_location) && !in_array($item_location, $locations)) {
            $locations[] = $item_location;
        }
    }
    
    if (!empty($locations)) {
        ?>
        <div class="proforma-invoice-section" style="margin-top: 30px; margin-bottom: 30px;">
            <h2>Proforma Invoice</h2>
            <div class="proforma-invoice-links" style="display: flex; flex-wrap: wrap; gap: 10px;">
                <?php
                foreach ($locations as $location) {
                    $download_url = wp_nonce_url(
                        add_query_arg(array(
                            'download_proforma_invoice' => '1',
                            'order_id' => $order_id,
                            'location' => strtolower($location),
                            'format' => 'pdf'
                        ), home_url()),
                        'download_proforma_invoice_' . $order_id
                    );
                    
                    $view_url = wp_nonce_url(
                        add_query_arg(array(
                            'download_proforma_invoice' => '1',
                            'order_id' => $order_id,
                            'location' => strtolower($location),
                            'format' => 'html'
                        ), home_url()),
                        'download_proforma_invoice_' . $order_id
                    );
                    
                    if (count($locations) > 1) {
                        $button_text = 'Download ' . ucfirst($location) . ' Proforma Invoice';
                    } else {
                        $button_text = 'Download Proforma Invoice';
                    }
                    ?>
                    <a href="<?php echo esc_url($download_url); ?>" class="button" target="_blank" style="display: inline-block; padding: 10px 15px; background-color: #0073aa; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;">
                        <?php echo $button_text; ?>
                    </a>
                    <?php
                }
                ?>
            </div>
        </div>
        <?php
    }
}

// Handle proforma invoice download request
// Handle proforma invoice download request
// Handle proforma invoice download request
add_action('init', 'handle_proforma_invoice_download', 20);
function handle_proforma_invoice_download() {
    // CRITICAL FIX: Skip this function entirely during POST requests
    // This prevents it from intercepting order updates
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        return;
    }
    
    // Only proceed if this is specifically a proforma invoice download request
    if (isset($_GET['download_proforma_invoice']) && isset($_GET['order_id']) && isset($_GET['location'])) {
        // Double-check that we're not in the WooCommerce admin order edit screen
        if (is_admin() && isset($_GET['post']) && isset($_GET['action']) && $_GET['action'] === 'edit') {
            return;
        }
        
        if (!wp_verify_nonce($_GET['_wpnonce'], 'download_proforma_invoice_' . $_GET['order_id'])) {
            wp_die('Security check failed');
        }
        
        $order_id = intval($_GET['order_id']);
        $location = sanitize_text_field($_GET['location']);
        $format = isset($_GET['format']) ? sanitize_text_field($_GET['format']) : 'pdf';
        $order = wc_get_order($order_id);
        
        if (!$order) {
            wp_die('Order not found');
        }
        
        // Check permissions
        if (!current_user_can('administrator') && $order->get_user_id() != get_current_user_id()) {
            wp_die('You do not have permission to view this order');
        }
        
        if ($format === 'html') {
            // View HTML version
            generate_location_invoice_html($order, $location);
            exit;
        } else {
            // Download PDF version
            try {
                generate_location_invoice_pdf($order, $location);
                exit;
            } catch (Exception $e) {
                // Log the error for debugging
                error_log('Proforma Invoice Error: ' . $e->getMessage());
                
                // Display a user-friendly error message
                wp_die('An error occurred while generating the PDF. Please try viewing the HTML version instead or contact support.');
            }
        }
    }
}
// Generate PDF using dompdf
function generate_location_invoice_pdf($order, $location) {
    // Include dompdf manually
    require_once get_template_directory() . '/dompdf/autoload.inc.php';
    
    // Start buffering content
    ob_start();
    
    // Generate HTML content
    generate_location_invoice_html($order, $location, true);
    
    // Get the HTML content
    $html = ob_get_clean();
    
    // Set up dompdf options
    $dompdf_options = new \Dompdf\Options();
    $dompdf_options->set('isHtml5ParserEnabled', true);
    $dompdf_options->set('isRemoteEnabled', true);
    $dompdf_options->set('defaultFont', 'Arial');
	$dompdf_options->set('dpi', 120); // Higher DPI for sharper text
	$dompdf_options->set('margin_left', 0);
	$dompdf_options->set('margin_right', 0);
	$dompdf_options->set('margin_top', 0);
	$dompdf_options->set('margin_bottom', 0);
	$dompdf_options->set('defaultPaperSize', 'A4');
	$dompdf_options->set('fontHeightRatio', 0.9); // Reduce the font height ratio

    // Create temporary directory for dompdf if it doesn't exist
    $upload_dir = wp_upload_dir();
    $temp_dir = $upload_dir['basedir'] . '/dompdf_temp';
    if (!file_exists($temp_dir)) {
        wp_mkdir_p($temp_dir);
    }
    $dompdf_options->set('tempDir', $temp_dir);
    
    // Create dompdf instance
    $dompdf = new \Dompdf\Dompdf($dompdf_options);
    
    // Load HTML
    $dompdf->loadHtml($html);
    
    // Set paper size and orientation
    $dompdf->setPaper('A4', 'portrait');
    
    // Render PDF (generate)
    $dompdf->render();
    
    // Output PDF
    $filename = 'Proforma_Invoice_' . $order->get_order_number() . '_' . ucfirst($location) . '.pdf';
    
    // Set headers for proper download
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: private, max-age=0, must-revalidate');
    header('Pragma: public');
    
    // Output the generated PDF
    echo $dompdf->output();
    exit;
}

/********Start Sales Invoice Logic********************/

/**
 * Sales Invoice Generation Functions for WooCommerce
 */
add_action('woocommerce_order_status_completed', function($order_id) {
    $order = wc_get_order($order_id);

    // Skip if already exists
    if ($order->get_meta('_invoice_number')) return;

    $year = date('Y');
    $month = date('n');

    $fy_start = ($month >= 4) ? substr($year, -2) : substr($year - 1, -2);
    $fy_end   = ($month >= 4) ? substr($year + 1, -2) : substr($year, -2);

    $financial_year = $fy_start . '-' . $fy_end;
    $invoice_number = 'INV/' . $financial_year . '/' . $order->get_order_number();

    $order->update_meta_data('_invoice_number', $invoice_number);
    $order->save();
});

/**
 * Generate HTML for the sales invoice
 * 
 * @param WC_Order $order The order object
 * @param string $location The fulfillment location
 * @param bool $for_pdf Whether the output is for PDF generation
 */
function generate_location_sales_invoice_html($order, $location, $for_pdf = false) {
    // Format location name for display
    $location_cap = ucfirst($location);
    if (!$for_pdf) {
        header('Content-Type: text/html; charset=utf-8');
    }
    
    // Start output buffering
    ob_start();
    
    // Get order details
    $order_number = $order->get_order_number();
    $order_date = wc_format_datetime($order->get_date_created());
    $order_status = wc_get_order_status_name($order->get_status());
    
    // Show error message if PDF generation failed (only for HTML view)
    if (!$for_pdf && isset($_GET['pdf_error']) && $_GET['pdf_error'] == '1') {
        echo '<div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border: 1px solid #f5c6cb; border-radius: 4px;">';
        echo 'PDF generation failed. You can use your browser\'s print feature to print this page or save it as PDF.';
        echo '</div>';
    }
    
    // Output starts here
    ?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Assistant:wght@200..800&display=swap" rel="stylesheet">
    <title>Sales Invoice - <?php echo $location_cap; ?> - Order #<?php echo $order->get_order_number(); ?></title>
    <style>
        <?php if ($for_pdf): ?>
            /* PDF-specific styles */
            .invoice-container {
                width: 100%;
                max-width: 100%;
            }
            .print-button {
                display: none;
            }
            .invoice-details table th, .invoice-details table td{
                padding: 0;
                margin: 0;
                line-height: normal;
            }
            @page { margin: 0px; }
            body { margin: 0px; }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 0px;
            }
            th, td {
                border: 1px solid #9E9E9E;
                padding: 0px 0px;
                text-align: left;
                vertical-align: top;
                font-size: 12px;
                line-height: normal;
            }
            th {
                font-weight: bold;
                line-height: normal;
            }
            p, div, td, th, h1, h2, h3, h4, h5, h6 {
                margin-top: 0 !important;
                margin-bottom: 0 !important;
                line-height: 1 !important; /* Tighter line height */
            }
            br {
                display: block;
                content: ""; 
                margin-top: 0;
            }
        <?php endif; ?>
            
        /* Common styles for both HTML and PDF */
        body { 
            font-family: "Assistant", Sans-serif !important; 
            font-size: 12px; 
            line-height: 1.4; 
            margin: 0; 
            padding: 15px;
        }
        .company-logo{
            border: none;
        }
        .invoice-container {
            border: 1px solid #9E9E9E;
            padding: 0px;
            width: 100%;
            max-width: 750px;
            margin: 0 auto;
        }
        .header {
            text-align: left;
            margin-bottom: 0;
            margin-top: 5px;
            display: flex;
            align-items: center;
            padding: 0px 10px;
        }
        .header h1 {
            font-size: 18px;
            margin: 0;
        }
        .company-details {
            margin-bottom: 10px;
            line-height: 1.3;
            padding-left: 30px;
        }
        .company-details p {
            margin: 2px 0;
            font-weight: 500;
        }
        .invoice-title {
            font-size: 20px;
            font-weight: bold;
            text-align: right;
            margin-top: -50px;
            margin-bottom: 20px;
            margin-right: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0px;
        }
        th, td {
            border: 1px solid #9E9E9E;
            padding: 6px;
            text-align: left;
            vertical-align: top;
            font-size: 12px;
        }
        th {
            font-weight: bold;
        }
        .invoice-details {
            margin: 0;
        }
        .customer-details {
            margin: 0;
        }
        .invoice-details table th,
        .invoice-details table td {
            width: 50%;
            padding: 2px;
        }
        .invoice-details table th {
            font-weight: normal;
        }
        .invoice-details table td {
            font-weight: bold;
        }
        .customer-details table th {
            padding: 0;
            background-color: #f0f0f0;
        }
        .customer-details .half {
            padding: 0;
        }
        .customer-details table th,
        .customer-details table td {
            width: 50%;
            padding: 4px 8px;
        }
        .items-table th {
            background-color: #f0f0f0;
        }
        .items-table .item-number {
            width: 5%;
            text-align: center;
            border-left: none;
        }
        .items-table .description {
            width: 40%;
        }
        .items-table .hsn {
            width: 10%;
            text-align: center;
        }
        .items-table .qty {
            width: 8%;
            text-align: center;
        }
        .items-table .rate {
            width: 10%;
            text-align: right;
        }
        .items-table .igst {
            width: 12%;
            text-align: center;
        }
        .items-table .cgst {
            text-align: center;
        }
        .items-table .sgst {
            text-align: center;
        }
        .items-table .amount {
            width: 15%;
            text-align: right;
            border-right: none;
        }
        .totals-section {
            margin-top: 0px;
        }
        .totals-section td {
            padding: 4px 8px;
        }
        .totals-section .label {
            text-align: right;
            font-weight: bold;
        }
        .totals-section .value {
            border-right: none;
            text-align: right;
        }
        .total-words {
            margin: 10px 0;
            font-weight: bold;
        }
        .notes-section {
            margin: 10px 0;
        }
        .bank-details {
            margin-top: 15px;
        }
        .bank-details table td {
            width: 20%;
            font-size: 11px;
            padding: 4px;
        }
        .bank-details table td.label {
            font-weight: bold;
        }
        .print-button {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 8px 16px;
            background: #0073aa;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .noborder, .noborder th, .noborder td {
            border: none;
        }
        .td-half {
            width: 50%;
        }
        .border-l-none {
            border-left: none;
        }
        .border-r-none {
            border-right: none;
        }
        .border-t-none {
            border-top: none;
        }
        .border-b-none {
            border-bottom: none;
        }
        .bottom-pinvoice {
            width: 100%;
            display: table;
            padding: 0px 0px;
        }
        .bottom-leftinvoice {
            padding-left: 10px;
            padding-bottom: 10px;
            width: 55%;
            float: left;
        }
        .bank-details td.label {
            font-weight: bold;
        }
        .bank-details, .bank-details th, .bank-details td {
            border: none;
            padding: 2px 4px;
        }
        .bottom-rightinvoice {
            width: 42%;
            float: right;
        }
        .signature {
            text-align: center !important;
            padding-top: 50px !important;
        }
            
        @media print {
            .print-button { display: none; }
            body { padding: 0; }
            .invoice-container { margin-top: 20px; }
        }
    </style>
    <script>
        function printInvoice() {
            window.print();
        }
    </script>
</head>
<body>
    <button class="print-button" onclick="printInvoice()">Print Invoice</button>
    <?php if (!$for_pdf): ?>
    <div class="print-button" style="text-align: right; padding: 0px;">
        <button onclick="window.print();" style="padding: 10px 20px; background-color: #0073aa; color: white; border: none; border-radius: 0px; cursor: pointer;">Print Invoice</button>
        <?php if (!isset($_GET['pdf_error'])): ?>
    
        <?php endif; ?>
    </div>
    <?php endif; ?>
    
    <div class="invoice-container">
        <table class="header-table" style="width: 100%; border-collapse: collapse; border: 0;">
            <tbody>
                <tr>
                    <!-- Logo -->
                    <td class="company-logo" style="width: 25%; vertical-align: middle;">
                        <img src="https://bisonlife.in/dplogin/wp-content/uploads/2025/02/Bison-Life-Logo-with-Tagline-e1713533498174.png"
                            alt="Bison Life Logo"
                            style="width: 100%; max-width: 200px;">
                    </td>

                    <!-- Company Details -->
                    <td class="company-details" style="width: 45%; vertical-align: top; padding-left: 20px; border: none;">
                        <h2 style="margin: 0;line-height:normal;">BISONLIFE INDIA PRIVATE LIMITED</h2>

                          <?php
        $location_addresses = array(
            'bangalore' => array(
                'address' => '10th Floor, No. 137/34, HMG Ambassador Building,',
                'address2' => 'Residency Road, Sub Post Office, Lottegollahalli,',
                'city_state' => 'Bangalore Karnataka 560025',
                'country' => 'India',
                'phone' => '7042433159',
                'email' => 'abhilash@bisonlife.com',
                'gstin' => 'GSTIN 29AALCB7282M1ZV'
            ),
            'chennai' => array(
                'address' => 'Plot No. 45, Industrial Estate,',
                'address2' => 'Ambattur Industrial Area,',
                'city_state' => 'Chennai Tamil Nadu 600058',
                'country' => 'India',
                'phone' => '7042433159',
                'email' => 'abhilash@bisonlife.com',
                'gstin' => 'GSTIN 33AALCB7282M1Z2'
            ),
            'mumbai' => array(
                'address' => 'Unit No. 304, 3rd Floor, Trade Center,',
                'address2' => 'Bandra Kurla Complex,',
                'city_state' => 'Mumbai Maharashtra 400051',
                'country' => 'India',
                'phone' => '7042433159',
                'email' => 'abhilash@bisonlife.com',
                'gstin' => 'GSTIN 27AALCB7282M1Z4'
            )
        );

        $location_lc = strtolower($location);
        if (!isset($location_addresses[$location_lc])) {
            $location_lc = 'bangalore';
        }

        $address_details = $location_addresses[$location_lc];
	    $shipping_cost = 0;
	    
	    // Get shipping cost based on location from ACF fields
        if ($location_lc == 'bangalore') {
            $shipping_cost = get_field('shipping_cost_bangalore', $order->get_id());
            if (empty($shipping_cost)) {
                $shipping_cost = get_field('shipping_cost_bangalore', 'option');
            }
        } elseif ($location_lc == 'chennai') {
            $shipping_cost = get_field('shipping_cost_chennai', $order->get_id());
            if (empty($shipping_cost)) {
                $shipping_cost = get_field('shipping_cost_chennai', 'option');
            }
        } elseif ($location_lc == 'mumbai') {
            $shipping_cost = get_field('shipping_cost_mumbai', $order->get_id());
            if (empty($shipping_cost)) {
                $shipping_cost = get_field('shipping_cost_mumbai', 'option');
            }
        }

        // If ACF field is empty or not set, fall back to the order's shipping cost
        if (empty($shipping_cost)) {
            $shipping_cost = $order->get_shipping_total();
        }

        // Ensure shipping cost is treated as a number
        $shipping_cost = floatval($shipping_cost);

        // Calculate shipping tax at 18% (always IGST)
        $shipping_tax_rate = 18;
        $shipping_tax_amount = $shipping_cost * 0.18;
	
        ?>

                        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['address']); ?></p>
                        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['address2']); ?></p>
                        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['city_state']); ?></p>
                        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['country']); ?></p>
                        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['phone']); ?></p>
                        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['email']); ?></p>
                        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['gstin']); ?></p>
                    </td>

                    <!-- Invoice Title -->
                    <td style="width: 30%; vertical-align: bottom; padding-left: 20px; text-align: right; border:none;">
                        <div class="invoice-title" style="font-size: 20px; font-weight: bold;">TAX INVOICE</div>
                    </td>
                </tr>
            </tbody>
        </table>
        
        <table class="invoice-details">
            <tr>
                <td class="td-half border-l-none border-b-none">
                    <table class="noborder" style="width: 100%;">
                        <tr>
                            <th width="30%">Invoice#</th>
                           <td>:
        <?php
        $invoice_number = $order->get_meta('_invoice_number');
        echo $invoice_number ? esc_html($invoice_number) : 'Not Available';
        ?>
    </td>
							
                        </tr>
                        <tr>
                            <th>Invoice Date</th>
                            <td>: <?php 
                            // Use order completion date for Sales Invoice
                            $completed_date = $order->get_date_completed();
                            if ($completed_date) {
                                echo $completed_date->date('d/m/Y');
                            } else {
                                echo date('d/m/Y');
                            }
                            ?></td>
                        </tr>
                        <tr>
                            <th>Terms</th>
                            <td>: Advance</td>
                        </tr>
                        <tr>
                            <th>Order Date</th>
                            <td>: <?php echo date_i18n('d/m/Y', strtotime($order->get_date_created())); ?></td>
                        </tr>
                        <tr>
                            <th>Order #</th>
                            <?php
                            $year = date('Y');
                            $month = date('n');

                            if ($month >= 4) {
                                $fy_start = substr($year, -2);
                                $fy_end = substr($year + 1, -2);
                            } else {
                                $fy_start = substr($year - 1, -2);
                                $fy_end = substr($year, -2);
                            }

                            $financial_year = $fy_start . '-' . $fy_end;
                            ?>
                            <td>: SO/<?php echo $financial_year; ?>/<?php echo $order->get_order_number(); ?></td>
                        </tr>
                    </table>
                </td>
                <td class="border-r-none border-b-none">
                    <table style="width: 100%;"  class="noborder">
                        <tr>
                            <th width="30%">Place Of Supply</th>
                            <td>: <?php 
                            $state_code = $order->get_shipping_state();      // e.g., 'GJ'
                            $country_code = $order->get_shipping_country();  // e.g., 'IN'
                            $states = WC()->countries->get_states($country_code);

                            $state_name = isset($states[$state_code]) ? $states[$state_code] : $state_code;
                            echo esc_html($state_name);
                            ?></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        
        <table class="customer-details">
            <tr>
                <td class="td-half half border-l-none border-b-none">
                    <table style="width: 100%;" class="noborder">
                        <tr>
                            <th colspan="2">Bill To</th>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <?php 
                                $first_name = $order->get_billing_first_name();
                                $last_name = $order->get_billing_last_name();
                                $company = $order->get_billing_company();
                                $address_1 = $order->get_billing_address_1();
                                $address_2 = $order->get_billing_address_2();
                                $city = $order->get_billing_city();
                                $state_code = $order->get_billing_state();
                                $postcode = $order->get_billing_postcode();
                                $country_code = $order->get_billing_country();
                                $phone = $order->get_billing_phone();
                                $email = $order->get_billing_email();

                                // Convert state code to full name
                                $states = WC()->countries->states;
                                $state_name = isset($states[$country_code][$state_code]) ? $states[$country_code][$state_code] : $state_code;

                                // Convert country code to full name
                                $countries = WC()->countries->countries;
                                $country_name = isset($countries[$country_code]) ? $countries[$country_code] : $country_code;
                                ?>
                                <?php if (!empty($company)) : ?>
                                    <b><?php echo esc_html($company); ?></b><br>
                                <?php endif; ?>
                                <?php if (!empty($address_1)) : ?>
                                    <?php echo esc_html($address_1); ?><br>
                                <?php endif; ?>

                                <?php if (!empty($address_2)) : ?>
                                    <?php echo esc_html($address_2); ?><br>
                                <?php endif; ?>

                                <?php if (!empty($city)) : ?>
                                    <?php echo esc_html($city); ?><br>
                                <?php endif; ?>
                                <?php if (!empty($postcode)) : ?>
                                    <?php echo esc_html($postcode); ?>
                                <?php endif; ?>

                                <?php if (!empty($state_name)) : ?>
                                    <?php echo esc_html($state_name); ?><br>
                                <?php endif; ?>
                                <?php if (!empty($country_name)) : ?>
                                    <?php echo esc_html($country_name); ?><br>
                                <?php endif; ?>

                                <?php 
                                $billing_gstin = get_post_meta($order->get_id(), 'billing_gst_number', true);
                                if($billing_gstin) {
                                    echo 'GSTIN ' . $billing_gstin . '<br>';
                                }
                                ?>

                                <?php 
                                $billing_contact_person = get_post_meta($order->get_id(), 'billing_contact_person', true);
                                if($billing_contact_person) {
                                    echo $billing_contact_person . '<br>';
                                }
                                ?>

                                <?php if (!empty($phone)) : ?>
                                    <?php echo esc_html($phone); ?><br>
                                <?php endif; ?>

                                <?php if (!empty($email)) : ?>
                                    <?php echo esc_html($email); ?><br>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </td>
                <td class="half border-r-none border-b-none">
                    <table style="width: 100%;" class="noborder">
                        <tr>
                            <th colspan="2">Ship To</th>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <?php echo $order->get_formatted_shipping_address(); ?><br>
                                <?php echo $order->get_shipping_first_name() . ' ' . $order->get_shipping_last_name(); ?><br>
                                <?php 
                                // Try multiple sources to get shipping GST
                                $shipping_gst = '';
                                
                                // Check order meta for saved shipping GST
                                $shipping_gst = $order->get_meta('_shipping_gst_number');
                                
                                // If not found, try alternative meta keys
                                if(empty($shipping_gst)) {
                                    $shipping_gst = $order->get_meta('shippinggst');
                                }
                                
                                if(empty($shipping_gst)) {
                                    $shipping_gst = $order->get_meta('shipping_gst_number');
                                }
                                
                                // Display GST if found
                                if(!empty($shipping_gst)) {
                                    echo 'GSTIN: ' . $shipping_gst . '<br>';
                                } else {
                                    // First check if there's a specific shipping GST meta
                                    $shipping_gst = get_post_meta($order->get_id(), '_shipping_gst_number', true);
                                    
                                    // If not found, try to get it from the order meta
                                    if (empty($shipping_gst)) {
                                        $shipping_gst = $order->get_meta('shippinggst');
                                    }
                                    
                                    // If not found, try to get it from the shipping meta
                                    if (empty($shipping_gst)) {
                                        $shipping_gst = $order->get_meta('_shipping_gst');
                                    }
                                    
                                    // If not found and it's a registered user, try to get from user meta
                                    if (empty($shipping_gst) && $order->get_user_id()) {
                                        $shipping_gst = get_user_meta($order->get_user_id(), 'shipping_gst_number', true);
                                    }
                                    
                                    // Display GST if available
                                    if(!empty($shipping_gst)) {
                                        echo 'GSTIN ' . $shipping_gst . '<br>';
                                    }
                                }
                                ?>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        
        <table class="items-table">
    <thead>
        <tr>
            <th class="item-number">#</th>
            <th class="description">Item & Description</th>
            <th class="hsn">HSN/SAC</th>
            <th class="qty">Qty</th>
            <th class="rate">Rate</th>
            <th class="discount">Discount</th>
            <?php
            // Get the order's shipping state
            $order_state = $order->get_shipping_state();
            
            // Normalize location for comparison
            $location_lc = strtolower($location);
            
            // Map location names to state codes for proper comparison
            $location_state_mapping = array(
                'bangalore' => 'KA',
                'bengaluru' => 'KA', // Alternative spelling
                'karnataka' => 'KA',
                'chennai' => 'TN',
                'tamil nadu' => 'TN',
                'mumbai' => 'MH',
                'maharashtra' => 'MH',
                'delhi' => 'DL',
                'new delhi' => 'DL',
                // Add more mappings as needed
            );
            
            // Get state code for the location
            $location_state = isset($location_state_mapping[$location_lc]) ? $location_state_mapping[$location_lc] : $location;
            
            // Check if fulfillment location state matches shipping state
            $is_split_tax_order = (strtoupper($location_state) == strtoupper($order_state));
            
            // For debugging - remove in production
            // echo "Location: $location, Location State: $location_state, Order State: $order_state, Is Split Tax: " . ($is_split_tax_order ? 'Yes' : 'No') . "<br>";
            
            if ($is_split_tax_order) {
                // Show CGST and SGST columns for same-state transactions
                echo '<th class="cgst" colspan="2">CGST</th>';
                echo '<th class="sgst" colspan="2">SGST</th>';
            } else {
                // Show IGST column for different-state transactions
                echo '<th class="igst" colspan="2">IGST</th>';
            }
            ?>
            <th class="amount">Amount</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $location_total = 0;
        $location_tax_total = 0;
        $location_cgst_total = 0;
        $location_sgst_total = 0;
        $location_igst_total = 0;
        $location_discount_total = 0;
        $item_count = 1;
        
        foreach ($order->get_items() as $item_id => $item) {
            $item_location = $item->get_meta('_fulfillment_location', true);
            
            if (strtolower($item_location) == strtolower($location)) {
                $product = $item->get_product();
                $price = $item->get_subtotal() / $item->get_quantity();
                $cgst_rate = 0;
                $sgst_rate = 0;
                $igst_rate = 0;
                $cgst_amount = 0;
                $sgst_amount = 0;
                $igst_amount = 0;
                $total_tax_rate = 0;
                
                // Get tax data from the order item
                $tax_data = $item->get_taxes();
                $total_tax_amount = $item->get_total_tax();
                
                // Get the tax rates applied to this order
                if (!empty($tax_data['total'])) {
                    $taxes = $order->get_taxes();
                    
                    // First pass: collect all tax rates and amounts
                    foreach ($taxes as $tax) {
                        $tax_rate_id = $tax->get_rate_id();
                        
                        // If this tax was applied to the item
                        if (isset($tax_data['total'][$tax_rate_id]) && $tax_data['total'][$tax_rate_id] > 0) {
                            // Get the tax rate percentage and name
                            $tax_rate_data = WC_Tax::_get_tax_rate($tax_rate_id);
                            if ($tax_rate_data) {
                                $tax_rate = isset($tax_rate_data['tax_rate']) ? $tax_rate_data['tax_rate'] : 0;
                                $tax_name = isset($tax_rate_data['tax_rate_name']) ? $tax_rate_data['tax_rate_name'] : '';
                                $tax_amount = $tax_data['total'][$tax_rate_id];
                                
                                // Track the total tax rate
                                $total_tax_rate += $tax_rate;
                                
                                // Store original tax data
                                if ($tax_name == 'CGST') {
                                    $cgst_rate = $tax_rate;
                                    $cgst_amount = $tax_amount;
                                    $location_cgst_total += $tax_amount;
                                } else if ($tax_name == 'SGST') {
                                    $sgst_rate = $tax_rate;
                                    $sgst_amount = $tax_amount;
                                    $location_sgst_total += $tax_amount;
                                } else if ($tax_name == 'IGST') {
                                    $igst_rate = $tax_rate;
                                    $igst_amount = $tax_amount;
                                    $location_igst_total += $tax_amount;
                                }
                            }
                        }
                    }
                    
                    // Now adjust tax display based on location vs shipping state
                    if ($is_split_tax_order) {
                        // Same state: Show as CGST + SGST
                        // If we have IGST but need to show CGST+SGST, convert it
                        if ($igst_rate > 0 && ($cgst_rate == 0 || $sgst_rate == 0)) {
                            $cgst_rate = $igst_rate / 2;
                            $sgst_rate = $igst_rate / 2;
                            $cgst_amount = $igst_amount / 2;
                            $sgst_amount = $igst_amount / 2;
                            
                            // Adjust totals - remove from IGST, add to CGST+SGST
                            $location_cgst_total += $cgst_amount;
                            $location_sgst_total += $sgst_amount;
                            $location_igst_total -= $igst_amount;
                        }
                    } else {
                        // Different state: Show as IGST
                        // If we have CGST+SGST but need to show IGST, convert them
                        if (($cgst_rate > 0 || $sgst_rate > 0) && $igst_rate == 0) {
                            $igst_rate = $cgst_rate + $sgst_rate;
                            $igst_amount = $cgst_amount + $sgst_amount;
                            
                            // Adjust totals - remove from CGST+SGST, add to IGST
                            $location_igst_total += $igst_amount;
                            $location_cgst_total -= $cgst_amount;
                            $location_sgst_total -= $sgst_amount;
                            
                            // Clear CGST and SGST for display
                            $cgst_rate = 0;
                            $sgst_rate = 0;
                            $cgst_amount = 0;
                            $sgst_amount = 0;
                        }
                    }
                }
                
                // Calculate discount
                $discount = $item->get_subtotal() - $item->get_total();
                
                // Get HSN code
                $hsn_code = '';
                
                // Method 1: Try ACF field
                if (function_exists('get_field')) {
                    $hsn_code = get_field('hsn', $product->get_id());
                }
                
                // Method 2: Try post meta
                if (empty($hsn_code)) {
                    $hsn_code = get_post_meta($product->get_id(), 'hsn', true);
                }
                
                // Method 3: Try with underscore prefix
                if (empty($hsn_code)) {
                    $hsn_code = get_post_meta($product->get_id(), '_hsn', true);
                }
                
                // Method 4: Try the field you mentioned earlier
                if (empty($hsn_code)) {
                    $hsn_code = get_post_meta($product->get_id(), 'global_unique_id', true);
                }
                
                // Method 5: For variations, get from parent product
                if (empty($hsn_code) && $product && $product->is_type('variation')) {
                    $parent_id = $product->get_parent_id();
                    $hsn_code = get_post_meta($parent_id, 'hsn', true);
                    
                    if (empty($hsn_code)) {
                        $hsn_code = get_field('hsn', $parent_id);
                    }
                }
                
                echo '<tr>';
                echo '<td class="item-number">' . $item_count . '</td>';
                echo '<td class="description">' . $item->get_name();
                if ($product && $product->get_sku()) {
                    echo '<br>' . $product->get_sku();
                }
                echo '</td>';
                echo '<td class="hsn">' . $hsn_code . '</td>';
                
                // Get product information from the order item
                $product = $item->get_product();
                $product_id = $product ? $product->get_id() : 0;
                
                // Get the quantity
                $quantity = $item->get_quantity();
                
                // Get unit label
                $unit_label = '';
                if ($product) {
                    $unit_label = get_post_meta($product_id, 'unit_label', true);
                    
                    // Try fallback from parent if empty and it's a variation
                    if (empty($unit_label) && $product->is_type('variation')) {
                        $parent_id = $product->get_parent_id();
                        $unit_label = get_post_meta($parent_id, 'unit_label', true);
                    }
                    
                    // Try ACF if available and still empty
                    if (empty($unit_label) && function_exists('get_field')) {
                        $unit_label = get_field('unit_label', $product_id);
                        if (empty($unit_label) && $product->is_type('variation')) {
                            $parent_id = $product->get_parent_id();
                            $unit_label = get_field('unit_label', $parent_id);
                        }
                    }
                }
                
                // Default unit label if still empty
                $unit_label = !empty($unit_label) ? $unit_label : 'Pair';
                $unit_text = ' ' . esc_html($unit_label);
                
                // Get MOQ for case calculation
                $moq = 0;
                if ($product && function_exists('get_field')) {
                    $moq = intval(get_field('minimum_order_quanity', $product_id));
                    // Try to get from parent if this is a variation and MOQ is not set
                    if ($moq <= 0 && $product->is_type('variation')) {
                        $parent_id = $product->get_parent_id();
                        $moq = intval(get_field('minimum_order_quanity', $parent_id));
                    }
                } elseif ($product) {
                    // Fallback if ACF function doesn't exist
                    $moq = intval(get_post_meta($product_id, 'minimum_order_quanity', true));
                    if ($moq <= 0 && $product->is_type('variation')) {
                        $parent_id = $product->get_parent_id();
                        $moq = intval(get_post_meta($parent_id, 'minimum_order_quanity', true));
                    }
                }
                
                // Default to 1 if MOQ is still not valid
                $moq = ($moq > 0) ? $moq : 1;
                
                // Calculate cases
                $cases_html = '';
                if ($moq > 1 && $quantity >= $moq) {
                    $cases = floor($quantity / $moq);
                    if ($cases > 0) {
                        $cases_html = ' <span class="case-info">(' . $cases . ' case' . ($cases != 1 ? 's' : '') . ')</span>';
                    }
                }
                
                // Display the quantity with unit text and case information
                echo '<td class="qty">' . $quantity . $unit_text . $cases_html . '</td>';
                echo '<td class="rate">' . number_format($price, 2) . '</td>';
                echo '<td class="discount">' . ($discount > 0 ? number_format($discount, 2) : '-') . '</td>';
                
                if ($is_split_tax_order) {
                    // Show CGST and SGST columns for same-state transactions
                    echo '<td style="text-align: center;">' . number_format($cgst_rate, 1) . '%</td>';
                    echo '<td style="text-align: right;">' . number_format($cgst_amount, 2) . '</td>';
                    echo '<td style="text-align: center;">' . number_format($sgst_rate, 1) . '%</td>';
                    echo '<td style="text-align: right;">' . number_format($sgst_amount, 2) . '</td>';
                } else {
                    // Show IGST column for different-state transactions
                    echo '<td style="text-align: center;">' . number_format($igst_rate, 1) . '%</td>';
                    echo '<td style="text-align: right;">' . number_format($igst_amount, 2) . '</td>';
                }
                
                echo '<td class="amount">' . number_format($item->get_total() + $total_tax_amount, 2) . '</td>';
                echo '</tr>';
                
                $location_total += $item->get_total();
                $location_tax_total += $total_tax_amount;
                $location_discount_total += $discount;
                $item_count++;
            }
        }
        
       
        ?>
    </tbody>
</table>
        
        <!-- Bottom section with totals, bank details and QR code -->
        <table style="width:100%; border-collapse: collapse; margin: 0; padding: 0; border: none;">
            <tr>
                <!-- Left column - contains words, notes, bank details, QR code -->
                <td style="width:60%; vertical-align: top; padding: 5px; border: none;">
                    
                    <!-- Total in words -->
                    <div style="margin-bottom: 5px;">
                        <strong>Total In Words</strong><br>
                        <?php 
                        $shipping_methods = $order->get_shipping_methods();

                        // Initialize shipping values
                        $shipping_total = 0;
                        $shipping_tax = 0;

                        if (!empty($shipping_methods)) {
                            // For location-specific invoices, we need to allocate shipping proportionally
                            $order_total = $order->get_total('edit') - $order->get_shipping_total('edit') - $order->get_shipping_tax('edit');
                            $location_percentage = ($location_total + $location_tax_total) / ($order_total > 0 ? $order_total : 1);
                            
                            foreach ($shipping_methods as $shipping_method) {
                                // Calculate this location's portion of shipping
                                $method_total = $shipping_method->get_total();
                                $method_tax = $shipping_method->get_total_tax();
                                
                                $location_shipping = $method_total * $location_percentage;
                                $location_shipping_tax = $method_tax * $location_percentage;
                                
                                $shipping_total += $location_shipping;
                                $shipping_tax += $location_shipping_tax;
                            }
                        }

                        // If shipping is still zero but there's shipping in the order, allocate all shipping to this location
                        if ($shipping_total == 0 && $order->get_shipping_total() > 0) {
                            $shipping_total = $order->get_shipping_total();
                            $shipping_tax = $order->get_shipping_tax();
                        }
                        $total_amount = $location_total + $location_tax_total + $shipping_total + $shipping_tax; 
                        
                        // Improved number to words function
                        function improved_number_to_words($number) {
                            $ones = array(
                                0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
                                6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
                                11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
                                15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
                                19 => 'Nineteen'
                            );
                            
                            $tens = array(
                                2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
                                6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety'
                            );
                            
                            $scales = array('', 'Thousand', 'Lakh', 'Crore');
                            
                            if ($number == 0) {
                                return 'Zero';
                            }
                            
                            // Handle decimals
                            $number = round($number, 2);
                            $whole = floor($number);
                            $fraction = round(($number - $whole) * 100);
                            
                            // Convert whole number to words
                            $output = '';
                            $num_length = strlen((string)$whole);
                            
                            // Indian numbering system - divide into 2-digit groups after the first 3 digits
                            $groups = array();
                            if ($num_length > 3) {
                                // Get the last 3 digits
                                $groups[] = $whole % 1000;
                                $whole = floor($whole / 1000);
                                
                                // Get the rest in 2-digit groups
                                $group_count = 1;
                                while ($whole > 0) {
                                    $groups[] = $whole % 100;
                                    $whole = floor($whole / 100);
                                    $group_count++;
                                }
                            } else {
                                $groups[] = $whole;
                            }
                            
                            // Process each group
                            for ($i = count($groups) - 1; $i >= 0; $i--) {
                                $group = $groups[$i];
                                
                                if ($group > 0) {
                                    $scale_key = $i;
                                    if ($scale_key >= count($scales)) {
                                        $scale_key = $scale_key % 2 + 2; // Alternate between Lakh and Crore
                                    }
                                    
                                    // For the first group (hundreds)
                                    if ($i == 0) {
                                        // Extract hundreds place
                                        $hundreds = floor($group / 100);
                                        $tens_ones = $group % 100;
                                        
                                        if ($hundreds > 0) {
                                            $output .= $ones[$hundreds] . ' Hundred';
                                            if ($tens_ones > 0) {
                                                $output .= ' ';
                                            }
                                        }
                                        
                                        // Handle tens and ones place
                                        if ($tens_ones > 0) {
                                            if ($tens_ones < 20) {
                                                $output .= $ones[$tens_ones];
                                            } else {
                                                $output .= $tens[floor($tens_ones / 10)];
                                                $ones_digit = $tens_ones % 10;
                                                if ($ones_digit > 0) {
                                                    $output .= ' ' . $ones[$ones_digit];
                                                }
                                            }
                                        }
                                    } 
                                    // For other groups (thousands, lakhs, crores)
                                    else {
                                        if ($group < 20) {
                                            $output .= $ones[$group];
                                        } else {
                                            $output .= $tens[floor($group / 10)];
                                            $ones_digit = $group % 10;
                                            if ($ones_digit > 0) {
                                                $output .= ' ' . $ones[$ones_digit];
                                            }
                                        }
                                        
                                        $output .= ' ' . $scales[$scale_key];
                                    }
                                    
                                    if ($i > 0) {
                                        $output .= ' ';
                                    }
                                }
                            }
                            
                            // Add paise if applicable
                            if ($fraction > 0) {
                                $output .= ' and ';
                                if ($fraction < 20) {
                                    $output .= $ones[$fraction];
                                } else {
                                    $output .= $tens[floor($fraction / 10)];
                                    $ones_digit = $fraction % 10;
                                    if ($ones_digit > 0) {
                                        $output .= ' ' . $ones[$ones_digit];
                                    }
                                }
                                $output .= ' Paise';
                            }
                            
                            if (empty($output)) {
                                return 'Zero';
                            }
                            
                            return $output;
                        }
                        
                        echo 'Indian Rupee ' . improved_number_to_words($total_amount) . ' Only';
                        ?>
                    </div>
                    
                    <!-- Notes section -->
                    <div style="margin-bottom: 10px;">
                        <strong>Notes</strong><br>
                        Thanks for your business.
                    </div>
					
					<div style="margin-bottom: 10px !important;">
                <strong style="margin-bottom: 10px !important;">I hereby agree to the terms & conditions of BisonLife</strong>
                
					<p><b>Payment Terms:</b> As per agreement</p>
				 <p><b>Taxes:</b> GST is charged as applicable under the Goods and Services Tax Act.
Delivery: The seller is not responsible for any delays caused due to unforeseen
						circumstances or third-party logistics.</p>
				 <p><b>Returns & Refunds:</b> Goods once sold will not be taken back or exchanged
unless there is a manufacturing defect. Any claims must be made within 7 days
of receipt.</p>
				 <p><b>Ownership of Goods:</b> Ownership of goods remains with the seller until full
payment is received.</p>
				 <p><b>Cancellation Policy:</b> Orders once confirmed cannot be cancelled. Any
exceptions are at the discretion of the seller.</p>
				
            </div>
                    
                  <!-- Bank details table -->
<?php 
// Get bank details for the order using the bisonlife_get_bank_details_for_order function
$bank_details = bisonlife_get_bank_details_for_order($order->get_id());
?>
<table style="width:100%; border-collapse: collapse; margin: 0; padding: 0; border: none;">
    <tr>
        <td style="width:40%; padding: 2px; font-weight: bold; border: none;">Account Holder Name</td>
        <td style="width:60%; padding: 2px; border: none;"><?php echo esc_html($bank_details->account_holder_name); ?></td>
    </tr>
    <tr>
        <td style="padding: 2px; font-weight: bold; border: none;">Account Number</td>
        <td style="padding: 2px; border: none;"><?php echo esc_html($bank_details->account_number); ?></td>
    </tr>
    <tr>
        <td style="padding: 2px; font-weight: bold; border: none;">IFS Code</td>
        <td style="padding: 2px; border: none;"><?php echo esc_html($bank_details->ifsc_code); ?></td>
    </tr>
    <tr>
        <td style="padding: 2px; font-weight: bold; border: none;">Bank Name</td>
        <td style="padding: 2px; border: none;"><?php echo esc_html($bank_details->bank_name); ?></td>
    </tr>
    <tr>
        <td style="padding: 2px; font-weight: bold; border: none;">Branch Address</td>
        <td style="padding: 2px; border: none;"><?php echo esc_html($bank_details->branch_address); ?></td>
    </tr>
    <tr>
        <td style="padding: 2px; font-weight: bold; border: none;">SWIFT Code</td>
        <td style="padding: 2px; border: none;"><?php echo esc_html($bank_details->swift_code); ?></td>
    </tr>
</table>
                    
                    <!-- QR Code Section -->
                    <table style="width:100%; border-collapse: collapse; margin-top: 10px; padding: 0; border: none;">
                        <tr>
                           <td style="width:100px; vertical-align: top; border: none;">
    <?php
    // Get order details dynamically
    $order_number = $order->get_order_number();
    $order_total = number_format($location_total + $location_tax_total + $shipping_total + $shipping_tax, 2);
    $company = 'BISONLIFE INDIA PRIVATE LIMITED';
    $account = '736505000199';
    $ifsc = 'ICIC0007365';

    // Calculate financial year
    $year = date('Y');
    $month = date('n');
    // If it's April (4) or later, we are in the next fiscal year
    if ($month >= 4) {
        $fy_start = substr($year, -2);
        $fy_end = substr($year + 1, -2);
    } else {
        $fy_start = substr($year - 1, -2);
        $fy_end = substr($year, -2);
    }
    $financial_year = $fy_start . '-' . $fy_end;
    
    // Get invoice number with proper format
    $invoice_number = "INV/" . $financial_year . "/" . sprintf('%06d', $order_number);
    
    // Get invoice date (order date)
    $invoice_date = $order->get_date_created()->format('d/m/Y');
    
    // Get due date (same as invoice date for 100% advance)
    $due_date = $invoice_date;
    
    // Payment terms
    $payment_terms = "100% ADVANCE";
    
    // Format total amount with rupee symbol
    $total_amount = "Rs." . $order_total;
    
    // Create a detailed text for the QR code
    $qr_text = "$invoice_number INV DT-$invoice_date TOTAL- $total_amount DUE DATE- $due_date PAYMENT TERMS- $payment_terms COMPANY NAME- $company";
    
    // Create the QR code with the detailed text
    $qr_url = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . urlencode($qr_text);
    ?>
    <img src="<?php echo $qr_url; ?>" alt="Payment QR Code" style="width: 100px; height: 100px;">
</td>
							 <td style="vertical-align: middle; padding-left: 10px; border: none;">
            <div style="margin: 0; padding: 0; font-weight: bold; font-size: 12px;">Scan the QR code to view the configured information.</div>
        </td>
                        </tr>
                    </table>
                </td>
                
                <!-- Right column - contains totals table -->
                <td style="width:40%; vertical-align: top; padding: 0px; border: none;">
                  <table style="width:100%; border-collapse: collapse; border: 1px solid #9E9E9E; border-top: none;border-right: none;">
    <?php
    // Get the order's shipping state
    $order_state = $order->get_shipping_state();
    
    // Normalize location for comparison
    $location_lc = strtolower($location);
    
    // Map location names to state codes for proper comparison
    $location_state_mapping = array(
        'bangalore' => 'KA',
        'bengaluru' => 'KA', // Alternative spelling
        'karnataka' => 'KA',
        'chennai' => 'TN',
        'tamil nadu' => 'TN',
        'mumbai' => 'MH',
        'maharashtra' => 'MH',
        'delhi' => 'DL',
        'new delhi' => 'DL',
        // Add more mappings as needed
    );
    
    // Get state code for the location
    $location_state = isset($location_state_mapping[$location_lc]) ? $location_state_mapping[$location_lc] : $location;
    
    // Check if fulfillment location state matches shipping state
    $is_split_tax_order = (strtoupper($location_state) == strtoupper($order_state));
    
    // For debugging - remove in production
    // echo "Location: $location, Location State: $location_state, Order State: $order_state, Is Split Tax: " . ($is_split_tax_order ? 'Yes' : 'No') . "<br>";
    
    // Define shipping tax rate
    $shipping_tax_rate = 18; // Default GST rate for shipping
    
    // Determine shipping tax label based on state comparison
    if ($is_split_tax_order) {
        $half_rate = $shipping_tax_rate / 2;
        $shipping_tax_label = "CGST " . number_format($half_rate, 1) . "% + SGST " . number_format($half_rate, 1) . "%";
    } else {
        $shipping_tax_label = "IGST " . number_format($shipping_tax_rate, 1) . "%";
    }
    
    // Track different tax rates and amounts
    $igst_rates = array();
    $igst_amounts = array();
    $cgst_rates = array();
    $cgst_amounts = array();
    $sgst_rates = array();
    $sgst_amounts = array();
    
    // Process all items to collect tax rates and amounts
    foreach ($order->get_items() as $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (strtolower($item_location) == strtolower($location)) {
            // Apply location mapping to item location as well for consistent comparison
            $item_location_lc = strtolower($item_location);
            $item_location_state = isset($location_state_mapping[$item_location_lc]) ? $location_state_mapping[$item_location_lc] : $item_location;
            $item_is_split_tax = (strtoupper($item_location_state) == strtoupper($order_state));
            
            $tax_data = $item->get_taxes();
            if (!empty($tax_data['total'])) {
                $taxes = $order->get_taxes();
                
                // First pass: collect all tax information
                $total_rate = 0;
                $total_amount = 0;
                $has_igst = false;
                $has_cgst_sgst = false;
                $collected_rates = array();
                
                foreach ($taxes as $tax) {
                    $tax_rate_id = $tax->get_rate_id();
                    if (isset($tax_data['total'][$tax_rate_id]) && $tax_data['total'][$tax_rate_id] > 0) {
                        $tax_rate_data = WC_Tax::_get_tax_rate($tax_rate_id);
                        if ($tax_rate_data) {
                            $tax_rate = isset($tax_rate_data['tax_rate']) ? $tax_rate_data['tax_rate'] : 0;
                            $tax_name = isset($tax_rate_data['tax_rate_name']) ? $tax_rate_data['tax_rate_name'] : '';
                            $tax_amount = $tax_data['total'][$tax_rate_id];
                            
                            $total_rate += $tax_rate;
                            $total_amount += $tax_amount;
                            $collected_rates[$tax_name] = $tax_rate;
                            
                            if ($tax_name == 'IGST') {
                                $has_igst = true;
                            }
                            if ($tax_name == 'CGST' || $tax_name == 'SGST') {
                                $has_cgst_sgst = true;
                            }
                            
                            // Round rate to nearest whole number for grouping
                            $rate_key = number_format($tax_rate, 0);
                            
                            // Store original tax values
                            if ($tax_name == 'CGST') {
                                if (!isset($cgst_rates[$rate_key])) {
                                    $cgst_rates[$rate_key] = $tax_rate;
                                    $cgst_amounts[$rate_key] = 0;
                                }
                                $cgst_amounts[$rate_key] += $tax_amount;
                            } else if ($tax_name == 'SGST') {
                                if (!isset($sgst_rates[$rate_key])) {
                                    $sgst_rates[$rate_key] = $tax_rate;
                                    $sgst_amounts[$rate_key] = 0;
                                }
                                $sgst_amounts[$rate_key] += $tax_amount;
                            } else if ($tax_name == 'IGST') {
                                if (!isset($igst_rates[$rate_key])) {
                                    $igst_rates[$rate_key] = $tax_rate;
                                    $igst_amounts[$rate_key] = 0;
                                }
                                $igst_amounts[$rate_key] += $tax_amount;
                            }
                        }
                    }
                }
                
                // Second pass: adjust tax allocation based on location vs shipping state
                if ($is_split_tax_order && $has_igst && !$has_cgst_sgst) {
                    // Need to convert IGST to CGST+SGST
                    foreach ($igst_rates as $rate_key => $rate) {
                        if (isset($igst_amounts[$rate_key]) && $igst_amounts[$rate_key] > 0) {
                            // Split IGST rate and amount into CGST and SGST
                            $half_rate = $rate / 2;
                            $half_rate_key = number_format($half_rate, 0);
                            $half_amount = $igst_amounts[$rate_key] / 2;
                            
                            // Add to CGST
                            if (!isset($cgst_rates[$half_rate_key])) {
                                $cgst_rates[$half_rate_key] = $half_rate;
                                $cgst_amounts[$half_rate_key] = 0;
                            }
                            $cgst_amounts[$half_rate_key] += $half_amount;
                            
                            // Add to SGST
                            if (!isset($sgst_rates[$half_rate_key])) {
                                $sgst_rates[$half_rate_key] = $half_rate;
                                $sgst_amounts[$half_rate_key] = 0;
                            }
                            $sgst_amounts[$half_rate_key] += $half_amount;
                            
                            // Remove from IGST
                            $igst_amounts[$rate_key] = 0;
                        }
                    }
                } else if (!$is_split_tax_order && !$has_igst && $has_cgst_sgst) {
                    // Need to convert CGST+SGST to IGST
                    foreach ($cgst_rates as $rate_key => $rate) {
                        if (isset($cgst_amounts[$rate_key]) && $cgst_amounts[$rate_key] > 0 && 
                            isset($sgst_rates[$rate_key]) && $sgst_amounts[$rate_key] > 0) {
                            
                            // Combine CGST and SGST rates into IGST
                            $combined_rate = $rate * 2; // Double the CGST rate
                            $combined_rate_key = number_format($combined_rate, 0);
                            $combined_amount = $cgst_amounts[$rate_key] + $sgst_amounts[$rate_key];
                            
                            // Add to IGST
                            if (!isset($igst_rates[$combined_rate_key])) {
                                $igst_rates[$combined_rate_key] = $combined_rate;
                                $igst_amounts[$combined_rate_key] = 0;
                            }
                            $igst_amounts[$combined_rate_key] += $combined_amount;
                            
                            // Remove from CGST and SGST
                            $cgst_amounts[$rate_key] = 0;
                            $sgst_amounts[$rate_key] = 0;
                        }
                    }
                }
            }
        }
    }
    
    // Add shipping tax to IGST or CGST+SGST depending on location comparison
    if ($is_split_tax_order) {
        // Same state: Split shipping tax between CGST and SGST
        $half_rate = $shipping_tax_rate / 2;
        $half_rate_key = number_format($half_rate, 0);
        
        // Add half to CGST
        if (!isset($cgst_rates[$half_rate_key])) {
            $cgst_rates[$half_rate_key] = $half_rate;
            $cgst_amounts[$half_rate_key] = 0;
        }
        $cgst_amounts[$half_rate_key] += $shipping_tax_amount / 2;
        
        // Add half to SGST
        if (!isset($sgst_rates[$half_rate_key])) {
            $sgst_rates[$half_rate_key] = $half_rate;
            $sgst_amounts[$half_rate_key] = 0;
        }
        $sgst_amounts[$half_rate_key] += $shipping_tax_amount / 2;
    } else {
        // Different state: Add to IGST
        $rate_key = number_format($shipping_tax_rate, 0);
        
        if (!isset($igst_rates[$rate_key])) {
            $igst_rates[$rate_key] = $shipping_tax_rate;
            $igst_amounts[$rate_key] = 0;
        }
        $igst_amounts[$rate_key] += $shipping_tax_amount;
    }
    ?>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E; border-top: none;">Sub Total</td>
        <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-top: none; border-right: none;"><?php echo number_format($location_total + $location_discount_total, 2); ?></td>
    </tr>
    <?php if ($location_discount_total > 0) : ?>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">Discount</td>
        <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;">-<?php echo number_format($location_discount_total, 2); ?></td>
    </tr>
    <?php endif; ?>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">Shipping charge <br> <small>(<?php echo $shipping_tax_label; ?>)</small></td>
        <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;"><?php echo number_format($shipping_cost, 2); ?></td>
    </tr>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">Total Taxable Amount</td>
        <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;"><?php echo number_format($location_total + $shipping_cost, 2); ?></td>
    </tr>
    
    <?php if ($is_split_tax_order) : ?>
        <?php 
        // Sort CGST rates
        ksort($cgst_rates);
        // Display each CGST rate
        foreach ($cgst_rates as $rate_key => $rate) :
            if (isset($cgst_amounts[$rate_key]) && $cgst_amounts[$rate_key] > 0) :
        ?>
        <tr>
            <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">CGST (<?php echo number_format($rate, 1); ?>%)</td>
            <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;"><?php echo number_format($cgst_amounts[$rate_key], 2); ?></td>
        </tr>
        <?php endif; endforeach; ?>
        
        <?php 
        // Sort SGST rates
        ksort($sgst_rates);
        // Display each SGST rate
        foreach ($sgst_rates as $rate_key => $rate) :
            if (isset($sgst_amounts[$rate_key]) && $sgst_amounts[$rate_key] > 0) :
        ?>
        <tr>
            <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">SGST (<?php echo number_format($rate, 1); ?>%)</td>
            <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;"><?php echo number_format($sgst_amounts[$rate_key], 2); ?></td>
        </tr>
        <?php endif; endforeach; ?>
    <?php else : ?>
        <?php 
        // Sort IGST rates
        ksort($igst_rates);
        // Display each IGST rate
        foreach ($igst_rates as $rate_key => $rate) :
            if (isset($igst_amounts[$rate_key]) && $igst_amounts[$rate_key] > 0) :
        ?>
        <tr>
            <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">IGST (<?php echo number_format($rate, 1); ?>%)</td>
            <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;"><?php echo number_format($igst_amounts[$rate_key], 2); ?></td>
        </tr>
        <?php endif; endforeach; ?>
    <?php endif; ?>
    
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">Rounding</td>
        <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;">0.00</td>
    </tr>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: bold; border: 1px solid #9E9E9E;">Total</td>
        <td style="text-align: right; padding: 4px; font-weight: bold; border: 1px solid #9E9E9E; border-right: none;">Rs.<?php echo number_format($location_total + $location_tax_total + $shipping_cost + $shipping_tax_amount, 2); ?></td>
    </tr>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: bold; border: 1px solid #9E9E9E; border-bottom: none;">Balance Due</td>
        <td style="text-align: right; padding: 4px; font-weight: bold; border: 1px solid #9E9E9E; border-right: none; border-bottom: none;">Rs.<?php echo number_format($location_total + $location_tax_total + $shipping_cost + $shipping_tax_amount, 2); ?></td>
    </tr>
    <tr>
        <td colspan="2" style="text-align: center; padding-top: 40px; font-weight: bold; border: 1px solid #9E9E9E; border-right: none;">Authorized Signature</td>
    </tr>
</table>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
    <?php
    
    // Return the HTML contents if for PDF
    if ($for_pdf) {
        return ob_get_clean();
    }
}

/**
 * Generate PDF for the sales invoice
 * 
 * @param WC_Order $order The order object
 * @param string $location The fulfillment location
 */
/**
 * Generate PDF for the sales invoice with extra debugging
 */
function generate_location_sales_invoice_pdf($order, $location) {
    // Start timing for performance tracking
    $start_time = microtime(true);
    
    // Log start of PDF generation
    error_log('Starting sales invoice PDF generation for order: ' . $order->get_id() . ', location: ' . $location);
    
    // Make sure nothing has been output before
    if (ob_get_level()) {
        ob_end_clean();
    }
    
    // Include dompdf manually - using the same path as the proforma invoice
    $dompdf_path = get_template_directory() . '/dompdf/autoload.inc.php';
    if (!file_exists($dompdf_path)) {
        error_log('DOMPDF autoload.inc.php not found at: ' . $dompdf_path);
        throw new Exception('PDF library not found');
    }
    
    require_once $dompdf_path;
    
    error_log('DOMPDF library loaded successfully');
    
    // Start buffering content
//     ob_start();
    
    // Generate HTML content 	$html = generate_location_sales_invoice_html($order, $location, true);

	$html = generate_location_sales_invoice_html($order, $location, true);
    
    // Get the HTML content
//     $html = ob_get_clean();
    
    // Check if HTML was generated
    if (empty($html)) {
        error_log('Empty HTML generated for sales invoice');
        throw new Exception('Empty HTML generated for PDF');
    }
    
    error_log('HTML generated successfully, length: ' . strlen($html));
    
    // Set up dompdf options - using identical settings to the proforma invoice
    $dompdf_options = new \Dompdf\Options();
    $dompdf_options->set('isHtml5ParserEnabled', true);
    $dompdf_options->set('isRemoteEnabled', true);
    $dompdf_options->set('defaultFont', 'Arial');
    $dompdf_options->set('dpi', 120);
    $dompdf_options->set('defaultPaperSize', 'A4');
    
    // Create temporary directory for dompdf if it doesn't exist
    $upload_dir = wp_upload_dir();
    $temp_dir = $upload_dir['basedir'] . '/dompdf_temp';
    if (!file_exists($temp_dir)) {
        wp_mkdir_p($temp_dir);
    }
    $dompdf_options->set('tempDir', $temp_dir);
    
    error_log('DOMPDF options set');
    
    // Create dompdf instance
    $dompdf = new \Dompdf\Dompdf($dompdf_options);
    
    // Load HTML
    $dompdf->loadHtml($html);
    
    // Set paper size and orientation
    $dompdf->setPaper('A4', 'portrait');
    
    error_log('Starting DOMPDF render');
    
    // Render PDF (generate)
    try {
        $dompdf->render();
        error_log('DOMPDF render completed');
    } catch (\Exception $e) {
        error_log('DOMPDF render error: ' . $e->getMessage());
        throw $e;
    }
    
    // Get PDF output
    $pdf_output = $dompdf->output();
    
    if (empty($pdf_output)) {
        error_log('Empty PDF output generated');
        throw new Exception('Empty PDF generated');
    }
    
    error_log('PDF output generated, length: ' . strlen($pdf_output));
    
    // Output PDF
    $filename = 'Sales_Invoice_' . $order->get_order_number() . '_' . ucfirst($location) . '.pdf';
    
    // Set headers for proper download
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: private, max-age=0, must-revalidate');
    header('Pragma: public');
    
    error_log('PDF headers sent');
    
    // Output the generated PDF
    echo $pdf_output;
    
    // Log completion time
    $end_time = microtime(true);
    $execution_time = ($end_time - $start_time);
    error_log('PDF generation completed in ' . $execution_time . ' seconds');
    
    exit;
}
/**
 * AJAX action for sales invoice download
 */
add_action('wp_ajax_download_sales_invoice', 'ajax_download_sales_invoice');
add_action('wp_ajax_nopriv_download_sales_invoice', 'ajax_download_sales_invoice');

function ajax_download_sales_invoice() {
    // Check for required parameters
    if (!isset($_GET['order_id']) || !isset($_GET['location'])) {
        wp_die('Missing required parameters');
    }
    
    // Get parameters
    $order_id = intval($_GET['order_id']);
    $location = sanitize_text_field($_GET['location']);
    $format = isset($_GET['format']) ? sanitize_text_field($_GET['format']) : 'pdf';
    
    // Verify nonce
    if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'download_sales_invoice_' . $order_id)) {
        wp_die('Security check failed');
    }
    
    // Get order
    $order = wc_get_order($order_id);
    if (!$order) {
        wp_die('Order not found');
    }
    
    // Check if order is completed
    if ($order->get_status() != 'completed') {
        wp_die('Sales Invoice is only available for completed orders');
    }
    
    // Generate and output invoice
    if ($format === 'html') {
        generate_location_sales_invoice_html($order, $location);
        exit;
    } else {
        try {
            generate_location_sales_invoice_pdf($order, $location);
            exit;
        } catch (Exception $e) {
            error_log('Sales Invoice Error: ' . $e->getMessage());
            wp_die('Error generating PDF: ' . $e->getMessage());
        }
    }
}
add_action('wp_ajax_download_sales_invoice', 'handle_ajax_sales_invoice_download');
add_action('wp_ajax_nopriv_download_sales_invoice', 'handle_ajax_sales_invoice_download');

function handle_ajax_sales_invoice_download() {
    // Check for required parameters
    if (!isset($_GET['order_id']) || !isset($_GET['location'])) {
        wp_die('Missing required parameters');
    }
    
    $order_id = intval($_GET['order_id']);
    $location = sanitize_text_field($_GET['location']);
    $format = isset($_GET['format']) ? sanitize_text_field($_GET['format']) : 'pdf';
    
    // Verify nonce
    if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'download_sales_invoice_' . $order_id)) {
        wp_die('Security check failed');
    }
    
    $order = wc_get_order($order_id);
    if (!$order) {
        wp_die('Order not found');
    }
    
    // Check if order is completed
    if ($order->get_status() != 'completed') {
        wp_die('Sales Invoice is only available for completed orders');
    }
    
    // Set php.ini options to avoid issues with large PDFs and memory limits
    @ini_set('max_execution_time', 300);
    @ini_set('memory_limit', '256M');
    
    // Use dedicated callbacks for better error handling
    if ($format === 'html') {
        generate_location_sales_invoice_html($order, $location);
        exit;
    } else {
        try {
            // Make sure nothing else has been output before this
            if (ob_get_level()) {
                ob_end_clean();
            }
            
            // Generate PDF
            generate_location_sales_invoice_pdf($order, $location);
            exit;
        } catch (Exception $e) {
            error_log('Sales Invoice PDF Error: ' . $e->getMessage());
            wp_redirect(add_query_arg([
                'action' => 'download_sales_invoice',
                'order_id' => $order_id,
                'location' => $location,
                'format' => 'html',
                'pdf_error' => '1',
                '_wpnonce' => wp_create_nonce('download_sales_invoice_' . $order_id)
            ], admin_url('admin-ajax.php')));
            exit;
        }
    }
}

/**
 * Helper function to generate sales invoice URLs
 */
function get_sales_invoice_url($order_id, $location, $format = 'pdf') {
    return wp_nonce_url(
        add_query_arg(array(
            'action' => 'download_sales_invoice',
            'order_id' => $order_id,
            'location' => strtolower($location),
            'format' => $format
        ), admin_url('admin-ajax.php')),
        'download_sales_invoice_' . $order_id
    );
}

/**
 * Add metabox to display sales invoice download button on the admin order edit page
 */
add_action('add_meta_boxes', 'add_sales_invoice_metabox');
function add_sales_invoice_metabox() {
    add_meta_box(
        'wc_sales_invoice',
        'Sales Invoice',
        'display_sales_invoice_metabox',
        'shop_order',
        'side',
        'default'
    );
}

/**
 * Display sales invoice metabox content
 */
function display_sales_invoice_metabox($post) {
    $order = wc_get_order($post->ID);
    
    // Only show for completed orders
    if ($order->get_status() != 'completed') {
        echo '<p>Sales Invoice will be available once the order is completed.</p>';
        return;
    }
    
    // Get all unique locations from order items
    $locations = array();
    foreach ($order->get_items() as $item_id => $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (!empty($item_location) && !in_array($item_location, $locations)) {
            $locations[] = $item_location;
        }
    }
    
    if (!empty($locations)) {
        echo '<p>Download Sales Invoice:</p>';
        echo '<div class="sales-invoice-links">';
        
        foreach ($locations as $location) {
            $download_url = get_sales_invoice_url($order->get_id(), $location, 'pdf');
            $view_url = get_sales_invoice_url($order->get_id(), $location, 'html');
            
            if (count($locations) > 1) {
                $button_text = ucfirst($location) . ' Sales Invoice';
            } else {
                $button_text = 'Sales Invoice';
            }
            
            echo '<p><a href="' . esc_url($download_url) . '" class="button button-primary" target="_blank">';
            echo 'Download ' . $button_text;
            echo '</a>';
            
            echo ' <a href="' . esc_url($view_url) . '" class="button" target="_blank">View</a></p>';
        }
        
        echo '</div>';
    } else {
        echo '<p>No locations found for this order.</p>';
    }
}

/**
 * Add sales invoice download option to customer order view
 */
add_action('woocommerce_order_details_after_order_table', 'add_sales_invoice_download_to_order_view', 20);
function add_sales_invoice_download_to_order_view($order) {
    // Only show for completed orders
    if ($order->get_status() != 'completed') {
        return;
    }
    
    // Get all unique locations from order items
    $locations = array();
    foreach ($order->get_items() as $item_id => $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (!empty($item_location) && !in_array($item_location, $locations)) {
            $locations[] = $item_location;
        }
    }
    
    if (!empty($locations)) {
        ?>
        <div class="sales-invoice-section" style="margin-top: 30px; margin-bottom: 30px;">
            <h2>Sales Invoice</h2>
            <div class="sales-invoice-links" style="display: flex; flex-wrap: wrap; gap: 10px;">
                <?php
                foreach ($locations as $location) {
                    $download_url = get_sales_invoice_url($order->get_id(), $location, 'pdf');
                    
                    if (count($locations) > 1) {
                        $button_text = 'Download ' . ucfirst($location) . ' Sales Invoice';
                    } else {
                        $button_text = 'Download Sales Invoice';
                    }
                    ?>
                    <a href="<?php echo esc_url($download_url); ?>" class="button" target="_blank" style="display: inline-block; padding: 10px 15px; background-color: #0073aa; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;">
                        <?php echo $button_text; ?>
                    </a>
                    <?php
                }
                ?>
            </div>
        </div>
        <?php
    }
}

/**
 * Add sales invoice download button to admin order detail page
 */
add_action('woocommerce_admin_order_data_after_order_details', 'add_admin_sales_invoice_download_button');
function add_admin_sales_invoice_download_button($order) {
    // Only show for completed orders
    if ($order->get_status() != 'completed') {
        return;
    }
    
    // Get all unique locations from order items
    $locations = array();
    foreach ($order->get_items() as $item_id => $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (!empty($item_location) && !in_array($item_location, $locations)) {
            $locations[] = $item_location;
        }
    }
    
    if (!empty($locations)) {
        ?>
        <div class="sales-invoice-buttons" style="margin-top: 10px; clear: both;">
            <h4>Sales Invoice</h4>
            <div style="">
                <?php
                foreach ($locations as $location) {
                    $download_url = get_sales_invoice_url($order->get_id(), $location, 'pdf');
                    $view_url = get_sales_invoice_url($order->get_id(), $location, 'html');
                    
                    if (count($locations) > 1) {
                        $button_text = ucfirst($location) . ' Sales Invoice';
                    } else {
                        $button_text = 'Sales Invoice';
                    }
                    ?>
                    <a href="<?php echo esc_url($download_url); ?>" class="button button-primary" target="_blank" style="margin-right: 10px;">
                        Download <?php echo $button_text; ?>
                    </a>
                   
                    <?php
                }
                ?>
            </div>
        </div>
        <?php
    }
}

/**
 * Add action to send sales invoice when order status changes to completed
 */
add_action('woocommerce_order_status_changed', 'maybe_send_sales_invoice', 10, 4);
function maybe_send_sales_invoice($order_id, $old_status, $new_status, $order) {
    // Only proceed if the new status is 'completed'
    if ($new_status !== 'completed') {
        return;
    }
    
    // Check if we already sent the sales invoice
    $invoice_sent = get_post_meta($order_id, '_sales_invoice_sent', true);
    if ($invoice_sent) {
        return;
    }
    
    // Get all unique locations from order items
    $locations = array();
    foreach ($order->get_items() as $item_id => $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (!empty($item_location) && !in_array($item_location, $locations)) {
            $locations[] = $item_location;
        }
    }
    
    if (empty($locations)) {
        return;
    }
    
    // Mark invoice as sent
    update_post_meta($order_id, '_sales_invoice_sent', 'yes');
	  $current_date = current_time('Y-m-d H:i:s'); // Stored in WordPress timezone
    update_post_meta($order_id, '_invoice_date', $current_date);
    
    // Optional: You can implement email sending functionality here to send the invoice to the customer
    // This would involve generating the PDF and attaching it to an email
}

/**
 * Add sales invoice link to order actions on admin orders list
 */
add_filter('woocommerce_admin_order_actions', 'add_sales_invoice_order_action', 10, 2);
function add_sales_invoice_order_action($actions, $order) {
    // Only add for completed orders
    if ($order->get_status() != 'completed') {
        return $actions;
    }
    
    // Get all unique locations from order items
    $locations = array();
    foreach ($order->get_items() as $item_id => $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (!empty($item_location) && !in_array($item_location, $locations)) {
            $locations[] = $item_location;
        }
    }
    
    if (!empty($locations)) {
        // If there's only one location, add a simple action
        if (count($locations) === 1) {
            $location = reset($locations);
            $download_url = get_sales_invoice_url($order->get_id(), $location, 'pdf');
            
            $actions['sales_invoice'] = array(
                'url'    => $download_url,
                'name'   => 'Sales Invoice',
                'action' => 'sales-invoice',
            );
        } 
        // If there are multiple locations, add a separate action for each
        else {
            foreach ($locations as $location) {
                $download_url = get_sales_invoice_url($order->get_id(), $location, 'pdf');
                
                $actions['sales_invoice_' . sanitize_title($location)] = array(
                    'url'    => $download_url,
                    'name'   => ucfirst($location) . ' Invoice',
                    'action' => 'sales-invoice-' . sanitize_title($location),
                );
            }
        }
    }
    
    return $actions;
}

/**
 * Add custom CSS for the sales invoice action icon
 */
add_action('admin_head', 'add_sales_invoice_icon_style');
function add_sales_invoice_icon_style() {
    ?>
    <style>
        .wc-action-button.sales-invoice::after,
        .wc-action-button[class*="sales-invoice-"]::after {
            font-family: 'Dashicons';
            content: '\f123'; /* document icon */
        }
    </style>
    <?php
}

/**
 * Test HTML generation for sales invoice
 */
add_action('wp_ajax_test_sales_html', 'test_sales_html_generation');
function test_sales_html_generation() {
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized access');
    }
    
    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    if (!$order_id) {
        wp_die('Please provide a valid order ID');
    }
    
    $location = isset($_GET['location']) ? sanitize_text_field($_GET['location']) : 'bangalore';
    
    $order = wc_get_order($order_id);
    if (!$order) {
        wp_die('Order not found');
    }
    
    // Generate HTML content
    ob_start();
    generate_location_sales_invoice_html($order, $location, true);
    $html = ob_get_clean();
    
    // Output HTML directly for debugging
    echo '<h1>HTML Content Size: ' . strlen($html) . ' bytes</h1>';
    echo '<hr>';
    echo htmlspecialchars($html);
    exit;
}
/*********End Sales Invoice Logic*******************/


add_filter('woocommerce_matched_tax_rates', 'modify_tax_rates_based_on_location', 10, 2);
function modify_tax_rates_based_on_location($matched_tax_rates, $tax_class) {
    // Make sure WC is fully loaded and customer exists
    if (!function_exists('WC') || !WC()->customer) {
        return $matched_tax_rates;
    }
    
    $shipping_state = WC()->customer->get_shipping_state();
    
    // For Karnataka (verify this is the correct state code in your system)
    if ($shipping_state === 'KA') {
        foreach ($matched_tax_rates as $key => $rate) {
            if (isset($rate['label']) && $rate['label'] === 'IGST') {
                unset($matched_tax_rates[$key]);
            }
        }
    } 
    else {
        foreach ($matched_tax_rates as $key => $rate) {
            if (isset($rate['label']) && ($rate['label'] === 'CGST' || $rate['label'] === 'SGST')) {
                unset($matched_tax_rates[$key]);
            }
        }
    }
    
    return $matched_tax_rates;
}

/*************Test *********************/
// Update order shipping cost when ACF field is changed

add_action('acf/save_post', 'update_order_shipping_cost', 20);

function update_order_shipping_cost($post_id) {
    // Check if this is a WooCommerce order
    if (get_post_type($post_id) !== 'shop_order') {
        return;
    }
    
    // Get the updated shipping cost from ACF
    $actual_shipping_cost = get_field('actual_shipping_cost', $post_id);
    
    // If no value is set, exit
    if ($actual_shipping_cost === null || $actual_shipping_cost === '') {
        return;
    }
    
    // Get the order object
    $order = wc_get_order($post_id);
    if (!$order) {
        return;
    }
    
    // Get shipping items
    $shipping_items = $order->get_items('shipping');
    
    // If there are no shipping items, create one
    if (empty($shipping_items)) {
        $item = new WC_Order_Item_Shipping();
        $item->set_method_title('Actual Shipping Cost');
        $item->set_total($actual_shipping_cost); // Base cost without tax
        $item->set_taxes(
            WC_Tax::calc_shipping_tax($actual_shipping_cost, WC_Tax::get_shipping_tax_rates())
        ); // This calculates the tax automatically
        $order->add_item($item);
    } else {
        // Update the existing shipping item
        foreach ($shipping_items as $item_id => $item) {
            // Update shipping method name if it's the placeholder
            if ($item->get_method_title() === 'Shipping and Handling - As Per Actual') {
                $item->set_method_title('Actual Shipping Cost');
            }
            
            // Update the cost and recalculate taxes
            $item->set_total($actual_shipping_cost); // Base cost without tax
            $item->set_taxes(
                WC_Tax::calc_shipping_tax($actual_shipping_cost, WC_Tax::get_shipping_tax_rates())
            );
            $item->save();
            
            // Only update the first shipping item if there are multiple
            break;
        }
    }
    
    // Add order note
    $order->add_order_note("Shipping cost updated to " . wc_price($actual_shipping_cost) . " + 18% IGST by administrator.");
    
    // Recalculate totals and save the order
    $order->calculate_totals();
    $order->save();
}

// Add this to your theme's functions.php or a custom plugin file

// Hook to ACF's save_post action when fields are updated
add_action('acf/save_post', 'update_shipping_costs_in_orders', 20);

function update_shipping_costs_in_orders($post_id) {
    // Only run on options page
    if ($post_id !== 'options') {
        return;
    }
    
    // Check if our shipping cost fields were updated
    $bangalore_cost = get_field('shipping_cost_bangalore', 'option');
    $mumbai_cost = get_field('shipping_cost_mumbai', 'option');
    $chennai_cost = get_field('shipping_cost_chennai', 'option');
    
    // Get all processing and pending orders
    $orders = wc_get_orders(array(
        'status' => array('pending', 'processing'),
        'limit' => -1
    ));
    
    foreach ($orders as $order) {
        // Check each order item's fulfillment location
        $order_modified = false;
        
        foreach ($order->get_items() as $item) {
            $item_location = strtolower($item->get_meta('_fulfillment_location', true));
            
            // Apply shipping cost based on location
            if ($item_location === 'bangalore' && !empty($bangalore_cost)) {
                // Update shipping line
                update_order_shipping($order, 'bangalore', $bangalore_cost);
                $order_modified = true;
                break; // Only update shipping once per order
            } else if ($item_location === 'mumbai' && !empty($mumbai_cost)) {
                update_order_shipping($order, 'mumbai', $mumbai_cost);
                $order_modified = true;
                break;
            } else if ($item_location === 'chennai' && !empty($chennai_cost)) {
                update_order_shipping($order, 'chennai', $chennai_cost);
                $order_modified = true;
                break;
            }
        }
        
        // Save the order if modified
        if ($order_modified) {
            $order->calculate_totals();
            $order->save();
            
            // Add a note to the order
            $order->add_order_note('Shipping cost updated from location settings.');
        }
    }
}

// Helper function to update shipping in an order
function update_order_shipping($order, $location, $cost) {
    // First remove existing shipping
    $shipping_items = $order->get_items('shipping');
    foreach ($shipping_items as $shipping_item_id => $shipping_item) {
        $order->remove_item($shipping_item_id);
    }
    
    // Add new shipping
    $shipping_item = new WC_Order_Item_Shipping();
    $shipping_item->set_method_title('Shipping (' . ucfirst($location) . ')');
    $shipping_item->set_method_id('flat_rate');
    $shipping_item->set_total($cost);
    
    // Calculate tax at 18%
    $tax_amount = $cost * 0.18;
    
    // Get the customer's state
    $customer_state = $order->get_billing_state();
    
    // Check if shipping is to same state or different state
    $location_state_mapping = array(
        'bangalore' => 'KA', // Karnataka state code
        'chennai' => 'TN',   // Tamil Nadu state code
        'mumbai' => 'MH'     // Maharashtra state code
    );
    
    $location_state = isset($location_state_mapping[$location]) ? $location_state_mapping[$location] : 'KA';
    $is_split_tax = ($customer_state == $location_state);
    
    // Set up the shipping taxes
    $taxes = array();
    
    // Get or create tax rates
    if ($is_split_tax) {
        // CGST and SGST (split)
        $cgst_rate_id = get_tax_rate_id('CGST', 9);
        $sgst_rate_id = get_tax_rate_id('SGST', 9);
        
        if ($cgst_rate_id && $sgst_rate_id) {
            $taxes[$cgst_rate_id] = $tax_amount / 2;
            $taxes[$sgst_rate_id] = $tax_amount / 2;
        }
    } else {
        // IGST (single)
        $igst_rate_id = get_tax_rate_id('IGST', 18);
        
        if ($igst_rate_id) {
            $taxes[$igst_rate_id] = $tax_amount;
        }
    }
    
    $shipping_item->set_taxes(array(
        'total' => $taxes
    ));
    
    // Add shipping item to the order
    $order->add_item($shipping_item);
}

// Helper function to get tax rate ID
function get_tax_rate_id($tax_name, $rate) {
    global $wpdb;
    
    // Try to get existing tax rate
    $tax_rate = $wpdb->get_row(
        $wpdb->prepare(
            "SELECT tax_rate_id FROM {$wpdb->prefix}woocommerce_tax_rates 
             WHERE tax_rate_name = %s AND tax_rate = %f",
            $tax_name, $rate
        )
    );
    
    if ($tax_rate) {
        return $tax_rate->tax_rate_id;
    }
    
    // Create a new tax rate if it doesn't exist
    $wpdb->insert(
        $wpdb->prefix . 'woocommerce_tax_rates',
        array(
            'tax_rate_country' => '',
            'tax_rate_state' => '',
            'tax_rate' => $rate,
            'tax_rate_name' => $tax_name,
            'tax_rate_priority' => 1,
            'tax_rate_compound' => 0,
            'tax_rate_shipping' => 1,
            'tax_rate_order' => 0,
            'tax_rate_class' => ''
        ),
        array('%s', '%s', '%f', '%s', '%d', '%d', '%d', '%d', '%s')
    );
    
    return $wpdb->insert_id;
}

/**
 * Initialize all shipping functions
 */
function bisonlife_update_order_shipping() {
    // Hook into saving ACF fields to update any existing orders when shipping costs change
    add_action('acf/save_post', 'bisonlife_update_existing_orders_shipping', 20);
    
    // Hook into WooCommerce order display
    add_action('woocommerce_admin_order_totals_after_shipping', 'bisonlife_display_multi_location_shipping', 10, 1);
    
    // Permanently update shipping when saving an order
    add_action('woocommerce_process_shop_order_meta', 'bisonlife_save_order_shipping', 45, 2);
}
add_action('init', 'bisonlife_update_order_shipping');

/**
 * Update existing orders when shipping cost ACF fields change
 */
function bisonlife_update_existing_orders_shipping($post_id) {
    if ($post_id !== 'options') return;

    $fields = ['shipping_cost_bangalore', 'shipping_cost_chennai', 'shipping_cost_mumbai'];
    foreach ($fields as $field) {
        if (isset($_POST['acf'][$field])) {
            $args = [
                'limit' => 50,
                'status' => ['processing', 'on-hold', 'pending'],
                'orderby' => 'date',
                'order' => 'DESC',
            ];
            $orders = wc_get_orders($args);
            foreach ($orders as $order) {
                bisonlife_calculate_multi_location_shipping($order->get_id());
            }
            break;
        }
    }
}

/**
 * Calculate total shipping for all locations in an order
 */
function bisonlife_calculate_multi_location_shipping($order_id) {
    $order = wc_get_order($order_id);
    if (!$order) return false;
    
    // Track locations, shipping costs and taxes
    $locations = [];
    $total_shipping_cost = 0;
    $total_shipping_tax = 0;
    $cgst_total = 0;
    $sgst_total = 0;
    $igst_total = 0;
    
    // Get all locations in the order
    foreach ($order->get_items() as $item) {
        $meta_keys = ['_fulfillment_location', 'fulfillment_location', 'Fulfillment Location'];
        foreach ($meta_keys as $key) {
            $location = $item->get_meta($key, true);
            if (!empty($location)) {
                $location = strtolower($location);
                if (!in_array($location, $locations)) {
                    $locations[] = $location;
                }
                break;
            }
        }
    }
    
    // If no locations found, exit
    if (empty($locations)) return false;
    
    // Get customer state for tax calculation
    $customer_state = $order->get_billing_state();
    $location_state_mapping = [
        'bangalore' => 'KA',
        'chennai' => 'TN',
        'mumbai' => 'MH'
    ];
    
    // Calculate shipping for each location
    foreach ($locations as $location) {
        // Get shipping cost for this location
        $shipping_cost = bisonlife_get_location_shipping_cost($location, $order);
        if ($shipping_cost <= 0) continue; // Skip if no cost
        
        // Add to total shipping cost
        $total_shipping_cost += $shipping_cost;
        
        // Calculate tax for this location
        $shipping_tax = $shipping_cost * 0.18;
        $total_shipping_tax += $shipping_tax;
        
        // Determine if we need CGST+SGST or IGST
        $location_state = isset($location_state_mapping[$location]) ? $location_state_mapping[$location] : 'KA';
        $is_split_tax = ($customer_state == $location_state);
        
        // Add to appropriate tax totals
        if ($is_split_tax) {
            $cgst_total += $shipping_tax / 2;
            $sgst_total += $shipping_tax / 2;
        } else {
            $igst_total += $shipping_tax;
        }
        
        // Store individual location shipping costs
        update_post_meta($order_id, "_bisonlife_shipping_cost_$location", $shipping_cost);
        update_post_meta($order_id, "_bisonlife_shipping_tax_$location", $shipping_tax);
    }
    
    // Store totals
    update_post_meta($order_id, '_bisonlife_shipping_locations', $locations);
    update_post_meta($order_id, '_bisonlife_shipping_cost_total', $total_shipping_cost);
    update_post_meta($order_id, '_bisonlife_shipping_tax_total', $total_shipping_tax);
    update_post_meta($order_id, '_bisonlife_shipping_cgst_total', $cgst_total);
    update_post_meta($order_id, '_bisonlife_shipping_sgst_total', $sgst_total);
    update_post_meta($order_id, '_bisonlife_shipping_igst_total', $igst_total);
    
    // Update the order
    $order->set_shipping_total($total_shipping_cost);
    $order->set_shipping_tax($total_shipping_tax);
    
    // Calculate the correct total
    $items_total = $order->get_subtotal();
    $item_tax = $order->get_cart_tax();
    $new_total = $items_total + $item_tax + $total_shipping_cost + $total_shipping_tax;
    
    // Set the total and save
    $order->set_total($new_total);
    $order->save();
    
    return [
        'locations' => $locations,
        'shipping_cost' => $total_shipping_cost,
        'shipping_tax' => $total_shipping_tax,
        'cgst' => $cgst_total,
        'sgst' => $sgst_total,
        'igst' => $igst_total,
        'total' => $new_total
    ];
}

/**
 * Display shipping breakdown for multiple locations
 */
function bisonlife_display_multi_location_shipping($order_id) {
    $order = wc_get_order($order_id);
    if (!$order) return;
    
    // Get stored location data
    $locations = get_post_meta($order_id, '_bisonlife_shipping_locations', true);
    
    // If no stored data, calculate it
    if (empty($locations)) {
        $result = bisonlife_calculate_multi_location_shipping($order_id);
        if (!$result) return;
        $locations = $result['locations'];
    }
    
    // Get totals
    $total_shipping_cost = get_post_meta($order_id, '_bisonlife_shipping_cost_total', true);
    $total_shipping_tax = get_post_meta($order_id, '_bisonlife_shipping_tax_total', true);
    $cgst_total = get_post_meta($order_id, '_bisonlife_shipping_cgst_total', true);
    $sgst_total = get_post_meta($order_id, '_bisonlife_shipping_sgst_total', true);
    $igst_total = get_post_meta($order_id, '_bisonlife_shipping_igst_total', true);
    
    // Display shipping for each location
    foreach ($locations as $location) {
        $location_cost = get_post_meta($order_id, "_bisonlife_shipping_cost_$location", true);
        $location_tax = get_post_meta($order_id, "_bisonlife_shipping_tax_$location", true);
        
        if (empty($location_cost)) continue;
        
        // Display the location shipping
        ?>
        <tr>
            <td class="label">Shipping (<?php echo ucfirst($location); ?>):</td>
            <td width="1%"></td>
            <td class="total">
                INR <?php echo number_format($location_cost, 2); ?>
            </td>
        </tr>
        <?php
    }
    
    // Display combined shipping total
    ?>
    <tr>
        <td class="label"><strong>Total Shipping Cost:</strong></td>
        <td width="1%"></td>
        <td class="total"><strong>INR <?php echo number_format($total_shipping_cost, 2); ?></strong></td>
    </tr>
    <?php
    
    // Display tax breakdown
    if ($cgst_total > 0) {
        ?>
        <tr>
            <td class="label" style="padding-left: 20px;">Shipping CGST (9%):</td>
            <td width="1%"></td>
            <td class="total">INR <?php echo number_format($cgst_total, 2); ?></td>
        </tr>
        <?php
    }
    
    if ($sgst_total > 0) {
        ?>
        <tr>
            <td class="label" style="padding-left: 20px;">Shipping SGST (9%):</td>
            <td width="1%"></td>
            <td class="total">INR <?php echo number_format($sgst_total, 2); ?></td>
        </tr>
        <?php
    }
    
    if ($igst_total > 0) {
        ?>
        <tr>
            <td class="label" style="padding-left: 20px;">Shipping IGST (18%):</td>
            <td width="1%"></td>
            <td class="total">INR <?php echo number_format($igst_total, 2); ?></td>
        </tr>
        <?php
    }
    
    // Display shipping total with tax
    ?>
    <tr>
        <td class="label"><strong>Shipping Total (with tax):</strong></td>
        <td width="1%"></td>
        <td class="total"><strong>INR <?php echo number_format($total_shipping_cost + $total_shipping_tax, 2); ?></strong></td>
    </tr>
    
    <!-- Update button -->
    <tr>
        <td colspan="3" style="text-align: right;">
            <a href="<?php echo wp_nonce_url(admin_url('admin-ajax.php?action=update_shipping_cost&order_id=' . $order_id), 'update_shipping_' . $order_id); ?>"
               class="button">Update Shipping</a>
        </td>
    </tr>
    <?php
}

/**
 * Save order shipping - updated for multiple locations
 */
function bisonlife_save_order_shipping($order_id, $post) {
    bisonlife_calculate_multi_location_shipping($order_id);
}

/**
 * AJAX handler to update shipping
 */
function bisonlife_ajax_update_shipping_cost() {
    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    if (!$order_id || !wp_verify_nonce($_GET['_wpnonce'], 'update_shipping_' . $order_id) || !current_user_can('edit_shop_order', $order_id)) {
        wp_die('Invalid request');
    }
    
    $result = bisonlife_calculate_multi_location_shipping($order_id);
    
    wp_redirect(admin_url('post.php?post=' . $order_id . '&action=edit&message=' . ($result ? '1' : '4')));
    exit;
}
add_action('wp_ajax_update_shipping_cost', 'bisonlife_ajax_update_shipping_cost');

/**
 * Get shipping cost based on location and order
 */
function bisonlife_get_location_shipping_cost($location, $order = null) {
    $location = strtolower($location);
    
    if ($order instanceof WC_Order) {
        $order_id = $order->get_id();
        
        // Try to get shipping cost from ACF fields on the order
        if ($location === 'bangalore') {
            $cost = get_field('shipping_cost_bangalore', $order_id);
            if (!empty($cost)) return $cost;
        } elseif ($location === 'chennai') {
            $cost = get_field('shipping_cost_chennai', $order_id);
            if (!empty($cost)) return $cost;
        } elseif ($location === 'mumbai') {
            $cost = get_field('shipping_cost_mumbai', $order_id);
            if (!empty($cost)) return $cost;
        }
    }
    
    // If no order-specific cost found, try to get from options
    if ($location === 'bangalore') {
        $cost = get_field('shipping_cost_bangalore', 'option');
        if (!empty($cost)) return $cost;
    } elseif ($location === 'chennai') {
        $cost = get_field('shipping_cost_chennai', 'option');
        if (!empty($cost)) return $cost;
    } elseif ($location === 'mumbai') {
        $cost = get_field('shipping_cost_mumbai', 'option');
        if (!empty($cost)) return $cost;
    }

    // Default fallback
    return 100;
}

/**
 * Add custom CSS for shipping tax breakdown
 */
function bisonlife_admin_order_styles() {
    if (!is_admin() || !function_exists('get_current_screen')) {
        return;
    }
    
    $screen = get_current_screen();
    if (!$screen || $screen->id !== 'shop_order') {
        return;
    }
    
    ?>
    <style type="text/css">
        /* Tax breakdown styling */
        .woocommerce_order_items td.label[style*="padding-left"] {
            color: #666;
        }
        .woocommerce_order_items td.label[style*="padding-left"] strong {
            color: #23282d;
        }
        .woocommerce_order_items td.total strong {
            background-color: #f8f9fa;
        }
    </style>
    <?php
}
add_action('admin_head', 'bisonlife_admin_order_styles');

/**
 * Add fix total button to order page
 */
function bisonlife_add_fix_total_button($order) {
    $order_id = $order->get_id();
    
    // Only show if we have shipping data
    $total_shipping_cost = get_post_meta($order_id, '_bisonlife_shipping_cost_total', true);
    if (empty($total_shipping_cost)) return;
    
    // Calculate expected total
    $items_total = $order->get_subtotal();
    $item_tax = $order->get_cart_tax();
    $shipping_tax = get_post_meta($order_id, '_bisonlife_shipping_tax_total', true);
    $expected_total = $items_total + $item_tax + floatval($total_shipping_cost) + floatval($shipping_tax);
    
    // Current total
    $current_total = $order->get_total();
    
    // Only show if there's a discrepancy
    if (abs($current_total - $expected_total) < 0.01) return;
    
    ?>
    <div class="order_data_column">
        <h4>Fix Order Total</h4>
        <p>
            Current Total: INR <?php echo number_format($current_total, 2); ?><br>
            Expected Total: INR <?php echo number_format($expected_total, 2); ?>
        </p>
        <a href="<?php echo wp_nonce_url(admin_url('admin-ajax.php?action=fix_order_total&order_id=' . $order_id), 'fix_total_' . $order_id); ?>" 
           class="button">Fix Order Total</a>
    </div>
    <?php
}

/**
 * Fix order total
 */
function bisonlife_fix_order_total($order_id) {
    $order = wc_get_order($order_id);
    if (!$order) return false;
    
    // Get shipping cost and tax
    $shipping_cost = get_post_meta($order_id, '_bisonlife_shipping_cost_total', true);
    $shipping_tax = get_post_meta($order_id, '_bisonlife_shipping_tax_total', true);
    
    if (empty($shipping_cost)) return false;
    
    // Calculate correct total
    $items_total = $order->get_subtotal();
    $item_tax = $order->get_cart_tax();
    $new_total = $items_total + $item_tax + floatval($shipping_cost) + floatval($shipping_tax);
    
    // Set the total directly
    $order->set_total($new_total);
    $order->save();
    
    return true;
}

/**
 * AJAX handler to fix order total
 */
function bisonlife_ajax_fix_order_total() {
    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    if (!$order_id || !wp_verify_nonce($_GET['_wpnonce'], 'fix_total_' . $order_id) || !current_user_can('edit_shop_order', $order_id)) {
        wp_die('Invalid request');
    }
    
    $fixed = bisonlife_fix_order_total($order_id);
    
    wp_redirect(admin_url('post.php?post=' . $order_id . '&action=edit&message=' . ($fixed ? '1' : '4')));
    exit;
}
add_action('wp_ajax_fix_order_total', 'bisonlife_ajax_fix_order_total');

/***************PO Module***************/

function generate_location_purchase_order_html($order, $location, $for_pdf = false) {
    // Format location name for display
    $location_cap = ucfirst($location);
    if (!$for_pdf) {
        header('Content-Type: text/html; charset=utf-8');
    }
    
    // Start output buffering
    ob_start();
    
    // Get order details
    $order_number = $order->get_order_number();
    $order_date = wc_format_datetime($order->get_date_created());
    $order_status = wc_get_order_status_name($order->get_status());
    
    // Show error message if PDF generation failed (only for HTML view)
    if (!$for_pdf && isset($_GET['pdf_error']) && $_GET['pdf_error'] == '1') {
        echo '<div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border: 1px solid #f5c6cb; border-radius: 4px;">';
        echo 'PDF generation failed. You can use your browser\'s print feature to print this page or save it as PDF.';
        echo '</div>';
    }
    
    // Output starts here
    ?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Assistant:wght@200..800&display=swap" rel="stylesheet">
    <title>Purchase Order - <?php echo $location_cap; ?> - Order #<?php echo $order->get_order_number(); ?></title>
    <style>
        <?php if ($for_pdf): ?>
            /* PDF-specific styles */
            .invoice-container {
                width: 100%;
                max-width: 100%;
            }
            .print-button {
                display: none;
            }
            .invoice-details table th, .invoice-details table td{
                padding: 0;
                margin: 0;
                line-height: normal;
            }
            @page { margin: 0px; }
            body { margin: 0px; }
            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 0px;
            }
            th, td {
                border: 1px solid #9E9E9E;
                padding: 0px 0px;
                text-align: left;
                vertical-align: top;
                font-size: 12px;
                line-height: normal;
            }
            th {
                font-weight: bold;
                line-height: normal;
            }
            p, div, td, th, h1, h2, h3, h4, h5, h6 {
                margin-top: 0 !important;
                margin-bottom: 0 !important;
                line-height: 1 !important; /* Tighter line height */
            }
            br {
                display: block;
                content: ""; 
                margin-top: 0;
            }
        <?php endif; ?>
            
        /* Common styles for both HTML and PDF */
        body { 
            font-family: "Assistant", Sans-serif !important; 
            font-size: 12px; 
            line-height: 1.4; 
            margin: 0; 
            padding: 15px;
        }
        .company-logo{
            border: none;
        }
        .invoice-container {
            border: 1px solid #9E9E9E;
            padding: 0px;
            width: 100%;
            max-width: 750px;
            margin: 0 auto;
        }
        .header {
            text-align: left;
            margin-bottom: 0;
            margin-top: 5px;
            display: flex;
            align-items: center;
            padding: 0px 10px;
        }
        .header h1 {
            font-size: 18px;
            margin: 0;
        }
        .company-details {
            margin-bottom: 10px;
            line-height: 1.3;
            padding-left: 30px;
        }
        .company-details p {
            margin: 2px 0;
            font-weight: 500;
        }
        .invoice-title {
            font-size: 20px;
            font-weight: bold;
            text-align: right;
            margin-top: -50px;
            margin-bottom: 20px;
            margin-right: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 0px;
        }
        th, td {
            border: 1px solid #9E9E9E;
            padding: 6px;
            text-align: left;
            vertical-align: top;
            font-size: 12px;
        }
        th {
            font-weight: bold;
        }
        .invoice-details {
            margin: 0;
        }
        .customer-details {
            margin: 0;
        }
        .invoice-details table th,
        .invoice-details table td {
            width: 50%;
            padding: 2px;
        }
        .invoice-details table th {
            font-weight: normal;
        }
        .invoice-details table td {
            font-weight: bold;
        }
        .customer-details table th {
            padding: 0;
            background-color: #f0f0f0;
        }
        .customer-details .half {
            padding: 0;
        }
        .customer-details table th,
        .customer-details table td {
            width: 50%;
            padding: 4px 8px;
        }
        .items-table th {
            background-color: #f0f0f0;
        }
        .items-table .item-number {
            width: 5%;
            text-align: center;
            border-left: none;
        }
        .items-table .description {
            width: 40%;
        }
        .items-table .hsn {
            width: 10%;
            text-align: center;
        }
        .items-table .qty {
            width: 8%;
            text-align: center;
        }
        .items-table .rate {
            width: 10%;
            text-align: right;
        }
        .items-table .igst {
            width: 12%;
            text-align: center;
        }
        .items-table .cgst {
            text-align: center;
        }
        .items-table .sgst {
            text-align: center;
        }
        .items-table .amount {
            width: 15%;
            text-align: right;
            border-right: none;
        }
        .totals-section {
            margin-top: 0px;
        }
        .totals-section td {
            padding: 4px 8px;
        }
        .totals-section .label {
            text-align: right;
            font-weight: bold;
        }
        .totals-section .value {
            border-right: none;
            text-align: right;
        }
        .total-words {
            margin: 10px 0;
            font-weight: bold;
        }
        .notes-section {
            margin: 10px 0;
        }
        .bank-details {
            margin-top: 15px;
        }
        .bank-details table td {
            width: 20%;
            font-size: 11px;
            padding: 4px;
        }
        .bank-details table td.label {
            font-weight: bold;
        }
        .print-button {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 8px 16px;
            background: #0073aa;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .noborder, .noborder th, .noborder td {
            border: none;
        }
        .td-half {
            width: 50%;
        }
        .border-l-none {
            border-left: none;
        }
        .border-r-none {
            border-right: none;
        }
        .border-t-none {
            border-top: none;
        }
        .border-b-none {
            border-bottom: none;
        }
        .bottom-pinvoice {
            width: 100%;
            display: table;
            padding: 0px 0px;
        }
        .bottom-leftinvoice {
            padding-left: 10px;
            padding-bottom: 10px;
            width: 55%;
            float: left;
        }
        .bank-details td.label {
            font-weight: bold;
        }
        .bank-details, .bank-details th, .bank-details td {
            border: none;
            padding: 2px 4px;
        }
        .bottom-rightinvoice {
            width: 42%;
            float: right;
        }
        .signature {
            text-align: center !important;
            padding-top: 50px !important;
        }
        
        @media print {
            .print-button { display: none; }
            body { padding: 0; }
            .invoice-container { margin-top: 20px; }
        }
    </style>
    <script>
        function printInvoice() {
            window.print();
        }
    </script>
</head>
<body>
    <button class="print-button" onclick="printInvoice()">Print Purchase Order</button>
    <?php if (!$for_pdf): ?>
        <div class="print-button" style="text-align: right; padding: 0px;">
            <button onclick="window.print();" style="padding: 10px 20px; background-color: #0073aa; color: white; border: none; border-radius: 0px; cursor: pointer;">Print Purchase Order</button>
            <?php if (!isset($_GET['pdf_error'])): ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
    <div class="invoice-container">
        <table class="header-table" style="width: 100%; border-collapse: collapse; border: 0;">
            <tbody>
                <tr>
                    <!-- Logo -->
                    

                   <td colspan="2" style="border:none;">
                                <?php 
                                $first_name = $order->get_billing_first_name();
                                $last_name = $order->get_billing_last_name();
                                $company = $order->get_billing_company();
                                $address_1 = $order->get_billing_address_1();
                                $address_2 = $order->get_billing_address_2();
                                $city = $order->get_billing_city();
                                $state_code = $order->get_billing_state();
                                $postcode = $order->get_billing_postcode();
                                $country_code = $order->get_billing_country();
                                $phone = $order->get_billing_phone();
                                $email = $order->get_billing_email();

                                // Convert state code to full name
                                $states = WC()->countries->states;
                                $state_name = isset($states[$country_code][$state_code]) ? $states[$country_code][$state_code] : $state_code;

                                // Convert country code to full name
                                $countries = WC()->countries->countries;
                                $country_name = isset($countries[$country_code]) ? $countries[$country_code] : $country_code;
                                ?>
                                <?php if (!empty($company)) : ?>
                                    <h2 style="padding:0;"><?php echo esc_html($company); ?></h2><br>
                                <?php endif; ?>
                                <?php if (!empty($address_1)) : ?>
                                    <?php echo esc_html($address_1); ?><br>
                                <?php endif; ?>

                                <?php if (!empty($address_2)) : ?>
                                    <?php echo esc_html($address_2); ?><br>
                                <?php endif; ?>

                                <?php if (!empty($city)) : ?>
                                    <?php echo esc_html($city); ?><br>
                                <?php endif; ?>
                                <?php if (!empty($postcode)) : ?>
                                    <?php echo esc_html($postcode); ?>
                                <?php endif; ?>

                                <?php if (!empty($state_name)) : ?>
                                    <?php echo esc_html($state_name); ?><br>
                                <?php endif; ?>
                                <?php if (!empty($country_name)) : ?>
                                    <?php echo esc_html($country_name); ?><br>
                                <?php endif; ?>

                                <?php 
                                $billing_gstin = get_post_meta($order->get_id(), 'billing_gst_number', true);
                                if($billing_gstin) {
                                    echo 'GSTIN ' . $billing_gstin . '<br>';
                                }
                                ?>

                                <?php 
                                $billing_contact_person = get_post_meta($order->get_id(), 'billing_contact_person', true);
                                if($billing_contact_person) {
                                    echo $billing_contact_person . '<br>';
                                }
                                ?>

                                <?php if (!empty($phone)) : ?>
                                    <?php echo esc_html($phone); ?><br>
                                <?php endif; ?>

                                <?php if (!empty($email)) : ?>
                                    <?php echo esc_html($email); ?><br>
                                <?php endif; ?>
                            </td>

                    <!-- Invoice Title -->
                    <td style="width: 30%; vertical-align: bottom; padding-left: 20px; text-align: right; border:none;">
                        <div class="invoice-title" style="font-size: 20px; font-weight: bold;">PURCHASE ORDER</div>
                    </td>
                </tr>
            </tbody>
        </table>
        
        <table class="invoice-details">
            <tr>
                <td class="td-half border-l-none border-b-none">
                    <table class="noborder" style="width: 100%;">
                        <tr>
                            <th width="30%">Purchase Order#</th>
                           <?php
                            $year = date('Y');
                            $month = date('n');

                            // If it's April (4) or later, we are in the next fiscal year
                            if ($month >= 4) {
                                $fy_start = substr($year, -2);
                                $fy_end = substr($year + 1, -2);
                            } else {
                                $fy_start = substr($year - 1, -2);
                                $fy_end = substr($year, -2);
                            }

                            $financial_year = $fy_start . '-' . $fy_end;
                            ?>

                            <td>: PO/<?php echo $financial_year . '/' . $order->get_order_number(); ?></td>
                        </tr>
                        <tr>
                            <th>Order Date</th>
                            <td>: <?php echo $order->get_date_created()->date('d/m/Y'); ?></td>
                        </tr>
                        <tr>
                            <th>Terms</th>
                            <td>: Advance</td>
                        </tr>
                        <tr>
                            <th>Delivery Date</th>
                            <?php 
                            // Calculate estimated delivery date (7 days from order date)
                            $delivery_date = clone $order->get_date_created();
                            $delivery_date->modify('+7 days');
                            ?>
                            <td>: <?php echo $delivery_date->date('d/m/Y'); ?></td>
                        </tr>
                        <tr>
                            <th>P.O.#</th>
                          <?php
                            $year = date('Y');
                            $month = date('n');

                            if ($month >= 4) {
                                $fy_start = substr($year, -2);
                                $fy_end = substr($year + 1, -2);
                            } else {
                                $fy_start = substr($year - 1, -2);
                                $fy_end = substr($year, -2);
                            }

                            $financial_year = $fy_start . '-' . $fy_end;
                            ?>

                            <td>: PO/<?php echo $financial_year; ?>/<?php echo $order->get_order_number(); ?></td>
                        </tr>
                    </table>
                </td>
                <td class="border-r-none border-b-none">
                    <table style="width: 100%;"  class="noborder">
                        <tr>
                            <th width="30%">Place Of Supply</th>
                            <td>: <?php 
                            $state_code = $order->get_shipping_state();      // e.g., 'GJ'
                            $country_code = $order->get_shipping_country();  // e.g., 'IN'
                            $states = WC()->countries->get_states($country_code);

                            $state_name = isset($states[$state_code]) ? $states[$state_code] : $state_code;
                            echo esc_html($state_name);?></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
        
         <table class="customer-details">
            <tr>
                <td class="td-half half border-l-none border-b-none">
                    <table style="width: 100%;" class="noborder">
                        <tr>
                            <th colspan="2">Supplier</th>
                        </tr>
                        <tr>
							 <!-- Company Details -->
                    <td colspan="2" class="company-details" style="vertical-align: top;border: none;">
                        <b style="margin: 0;line-height:normal;">BISONLIFE INDIA PRIVATE LIMITED</b>

                        <?php
                        $location_addresses = array(
                            'bangalore' => array(
                                'address' => '10th Floor, No. 137/34, HMG Ambassador Building,',
                                'address2' => 'Residency Road, Sub Post Office, Lottegollahalli,',
                                'city_state' => 'Bangalore Karnataka 560025',
                                'country' => 'India',
                                'phone' => '7042433159',
                                'email' => 'abhilash@bisonlife.com',
                                'gstin' => 'GSTIN 29AALCB7282M1ZV'
                            ),
                            'chennai' => array(
                                'address' => 'Plot No. 45, Industrial Estate,',
                                'address2' => 'Ambattur Industrial Area,',
                                'city_state' => 'Chennai Tamil Nadu 600058',
                                'country' => 'India',
                                'phone' => '7042433159',
                                'email' => 'abhilash@bisonlife.com',
                                'gstin' => 'GSTIN 33AALCB7282M1Z2'
                            ),
                            'mumbai' => array(
                                'address' => 'Unit No. 304, 3rd Floor, Trade Center,',
                                'address2' => 'Bandra Kurla Complex,',
                                'city_state' => 'Mumbai Maharashtra 400051',
                                'country' => 'India',
                                'phone' => '7042433159',
                                'email' => 'abhilash@bisonlife.com',
                                'gstin' => 'GSTIN 27AALCB7282M1Z4'
                            )
                        );

                        $location_lc = strtolower($location);
                        if (!isset($location_addresses[$location_lc])) {
                            $location_lc = 'bangalore';
                        }

                        $address_details = $location_addresses[$location_lc];
                        $shipping_cost = 0;
                        
                        // Get shipping cost based on location from ACF fields
                        if ($location_lc == 'bangalore') {
                            $shipping_cost = get_field('shipping_cost_bangalore', $order->get_id());
                            if (empty($shipping_cost)) {
                                $shipping_cost = get_field('shipping_cost_bangalore', 'option');
                            }
                        } elseif ($location_lc == 'chennai') {
                            $shipping_cost = get_field('shipping_cost_chennai', $order->get_id());
                            if (empty($shipping_cost)) {
                                $shipping_cost = get_field('shipping_cost_chennai', 'option');
                            }
                        } elseif ($location_lc == 'mumbai') {
                            $shipping_cost = get_field('shipping_cost_mumbai', $order->get_id());
                            if (empty($shipping_cost)) {
                                $shipping_cost = get_field('shipping_cost_mumbai', 'option');
                            }
                        }

                        // If ACF field is empty or not set, fall back to the order's shipping cost
                        if (empty($shipping_cost)) {
                            $shipping_cost = $order->get_shipping_total();
                        }

                        // Ensure shipping cost is treated as a number
                        $shipping_cost = floatval($shipping_cost);

                        // Calculate shipping tax at 18% (always IGST)
                        $shipping_tax_rate = 18;
                        $shipping_tax_amount = $shipping_cost * 0.18;
                        ?>

                        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['address']); ?></p>
                        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['address2']); ?></p>
                        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['city_state']); ?></p>
                        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['country']); ?></p>
                        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['phone']); ?></p>
                        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['email']); ?></p>
                        <p style="margin: 0;padding:0;line-height:normal"><?php echo esc_html($address_details['gstin']); ?></p>
                    </td>
                            
                        </tr>
                    </table>
                </td>
                <td class="half border-r-none border-b-none">
                    <table style="width: 100%;" class="noborder">
                        <tr>
                            <th colspan="2">Ship To</th>
                        </tr>
                        <tr>
                            <td colspan="2">
                                <?php echo $order->get_formatted_shipping_address(); ?><br>
                                <?php echo $order->get_shipping_first_name() . ' ' . $order->get_shipping_last_name(); ?><br>
                                <?php 
                                // Try multiple sources to get shipping GST
                                $shipping_gst = '';
                                
                                // Check order meta for saved shipping GST
                                $shipping_gst = $order->get_meta('_shipping_gst_number');
                                
                                // If not found, try alternative meta keys
                                if(empty($shipping_gst)) {
                                    $shipping_gst = $order->get_meta('shippinggst');
                                }
                                
                                if(empty($shipping_gst)) {
                                    $shipping_gst = $order->get_meta('shipping_gst_number');
                                }
                                
                                // Display GST if found
                                if(!empty($shipping_gst)) {
                                    echo 'GSTIN: ' . $shipping_gst . '<br>';
                                } else {
                                    // First check if there's a specific shipping GST meta
                                    $shipping_gst = get_post_meta($order->get_id(), '_shipping_gst_number', true);
                                    
                                    // If not found, try to get it from the order meta
                                    if (empty($shipping_gst)) {
                                        $shipping_gst = $order->get_meta('shippinggst');
                                    }
                                    
                                    // If not found, try to get it from the shipping meta
                                    if (empty($shipping_gst)) {
                                        $shipping_gst = $order->get_meta('_shipping_gst');
                                    }
                                    
                                    // If not found and it's a registered user, try to get from user meta
                                    if (empty($shipping_gst) && $order->get_user_id()) {
                                        $shipping_gst = get_user_meta($order->get_user_id(), 'shipping_gst_number', true);
                                    }
                                    
                                    // Display GST if available
                                    if(!empty($shipping_gst)) {
                                        echo 'GSTIN ' . $shipping_gst . '<br>';
                                    }
                                }
                                ?>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
      <table class="items-table">
    <thead>
        <tr>
            <th class="item-number">#</th>
            <th class="description">Item & Description</th>
            <th class="hsn">HSN/SAC</th>
            <th class="qty">Qty</th>
            <th class="rate">Rate</th>
            <th class="discount">Discount</th>
            <?php
            // Determine if we need to show IGST or CGST+SGST columns
            // Get the order's shipping state
            $order_state = $order->get_shipping_state();
            
            // Normalize location for comparison
            $location_lc = strtolower($location);
            
            // Map location names to state codes for proper comparison
            $location_state_mapping = array(
                'bangalore' => 'KA',
                'bengaluru' => 'KA', // Alternative spelling
                'karnataka' => 'KA',
                'chennai' => 'TN',
                'tamil nadu' => 'TN',
                'mumbai' => 'MH',
                'maharashtra' => 'MH',
                'delhi' => 'DL',
                'new delhi' => 'DL',
                // Add more mappings as needed
            );
            
            // Get state code for the location
            $location_state = isset($location_state_mapping[$location_lc]) ? $location_state_mapping[$location_lc] : $location;
            
            // Check if fulfillment location state matches shipping state
            $is_split_tax_order = (strtoupper($location_state) == strtoupper($order_state));
            
            // For debugging - remove in production
            // echo "Location: $location, Location State: $location_state, Order State: $order_state, Is Split Tax: " . ($is_split_tax_order ? 'Yes' : 'No') . "<br>";
            
            if ($is_split_tax_order) {
                // Show CGST and SGST columns for same-state transactions
                echo '<th class="cgst" colspan="2">CGST</th>';
                echo '<th class="sgst" colspan="2">SGST</th>';
            } else {
                // Show IGST column for different-state transactions
                echo '<th class="igst" colspan="2">IGST</th>';
            }
            ?>
            <th class="amount">Amount</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $location_total = 0;
        $location_tax_total = 0;
        $location_cgst_total = 0;
        $location_sgst_total = 0;
        $location_igst_total = 0;
        $location_discount_total = 0;
        $item_count = 1;
        
        foreach ($order->get_items() as $item_id => $item) {
            $item_location = $item->get_meta('_fulfillment_location', true);
            
            if (strtolower($item_location) == strtolower($location)) {
                $product = $item->get_product();
                $price = $item->get_subtotal() / $item->get_quantity();
                $cgst_rate = 0;
                $sgst_rate = 0;
                $igst_rate = 0;
                $cgst_amount = 0;
                $sgst_amount = 0;
                $igst_amount = 0;
                $total_tax_rate = 0;
                
                // Get tax data from the order item
                $tax_data = $item->get_taxes();
                $total_tax_amount = $item->get_total_tax();
                
                // Get the tax rates applied to this order
                if (!empty($tax_data['total'])) {
                    $taxes = $order->get_taxes();
                    
                    // First pass: collect all tax rates and amounts
                    foreach ($taxes as $tax) {
                        $tax_rate_id = $tax->get_rate_id();
                        
                        // If this tax was applied to the item
                        if (isset($tax_data['total'][$tax_rate_id]) && $tax_data['total'][$tax_rate_id] > 0) {
                            // Get the tax rate percentage and name
                            $tax_rate_data = WC_Tax::_get_tax_rate($tax_rate_id);
                            if ($tax_rate_data) {
                                $tax_rate = isset($tax_rate_data['tax_rate']) ? $tax_rate_data['tax_rate'] : 0;
                                $tax_name = isset($tax_rate_data['tax_rate_name']) ? $tax_rate_data['tax_rate_name'] : '';
                                $tax_amount = $tax_data['total'][$tax_rate_id];
                                
                                // Track the total tax rate
                                $total_tax_rate += $tax_rate;
                                
                                // Store original tax data
                                if ($tax_name == 'CGST') {
                                    $cgst_rate = $tax_rate;
                                    $cgst_amount = $tax_amount;
                                    $location_cgst_total += $tax_amount;
                                } else if ($tax_name == 'SGST') {
                                    $sgst_rate = $tax_rate;
                                    $sgst_amount = $tax_amount;
                                    $location_sgst_total += $tax_amount;
                                } else if ($tax_name == 'IGST') {
                                    $igst_rate = $tax_rate;
                                    $igst_amount = $tax_amount;
                                    $location_igst_total += $tax_amount;
                                }
                            }
                        }
                    }
                    
                    // Now adjust tax display based on location vs shipping state
                    if ($is_split_tax_order) {
                        // Same state: Show as CGST + SGST
                        // If we have IGST but need to show CGST+SGST, convert it
                        if ($igst_rate > 0 && ($cgst_rate == 0 || $sgst_rate == 0)) {
                            $cgst_rate = $igst_rate / 2;
                            $sgst_rate = $igst_rate / 2;
                            $cgst_amount = $igst_amount / 2;
                            $sgst_amount = $igst_amount / 2;
                            
                            // Adjust totals - remove from IGST, add to CGST+SGST
                            $location_cgst_total += $cgst_amount;
                            $location_sgst_total += $sgst_amount;
                            $location_igst_total -= $igst_amount;
                        }
                    } else {
                        // Different state: Show as IGST
                        // If we have CGST+SGST but need to show IGST, convert them
                        if (($cgst_rate > 0 || $sgst_rate > 0) && $igst_rate == 0) {
                            $igst_rate = $cgst_rate + $sgst_rate;
                            $igst_amount = $cgst_amount + $sgst_amount;
                            
                            // Adjust totals - remove from CGST+SGST, add to IGST
                            $location_igst_total += $igst_amount;
                            $location_cgst_total -= $cgst_amount;
                            $location_sgst_total -= $sgst_amount;
                            
                            // Clear CGST and SGST for display
                            $cgst_rate = 0;
                            $sgst_rate = 0;
                            $cgst_amount = 0;
                            $sgst_amount = 0;
                        }
                    }
                }
                
                // Calculate discount
                $discount = $item->get_subtotal() - $item->get_total();
                
                // Get HSN code
                $hsn_code = '';
                
                // Method 1: Try ACF field
                if (function_exists('get_field')) {
                    $hsn_code = get_field('hsn', $product->get_id());
                }
                
                // Method 2: Try post meta
                if (empty($hsn_code)) {
                    $hsn_code = get_post_meta($product->get_id(), 'hsn', true);
                }
                
                // Method 3: Try with underscore prefix
                if (empty($hsn_code)) {
                    $hsn_code = get_post_meta($product->get_id(), '_hsn', true);
                }
                
                // Method 4: Try the field you mentioned earlier
                if (empty($hsn_code)) {
                    $hsn_code = get_post_meta($product->get_id(), 'global_unique_id', true);
                }
                
                // Method 5: For variations, get from parent product
               if (empty($hsn_code) && $product && $product->is_type('variation')) {
                    $parent_id = $product->get_parent_id();
                    $hsn_code = get_post_meta($parent_id, 'hsn', true);
                    
                    if (empty($hsn_code)) {
                        $hsn_code = get_field('hsn', $parent_id);
                    }
                }
                
                echo '<tr>';
                echo '<td class="item-number">' . $item_count . '</td>';
               echo '<td class="description">' . $item->get_name();
                if ($product && $product->get_sku()) {
                    echo '<br>' . $product->get_sku();
                }
                echo '</td>';
                echo '<td class="hsn">' . $hsn_code . '</td>';
                
                // Get the item quantity
                $quantity = $item->get_quantity();

                // Get product from order item
                $product = $item->get_product();

                // Only process case information if we have a valid product
                if ($product) {
                    $product_id = $product->get_id();
                    
                    // Get unit label
                    $unit_label = get_post_meta($product_id, 'unit_label', true);
                    if (empty($unit_label) && $product->is_type('variation')) {
                        $parent_id = $product->get_parent_id();
                        $unit_label = get_post_meta($parent_id, 'unit_label', true);
                    }
                    $unit_label = !empty($unit_label) ? $unit_label : 'Pair';
                    $unit_text = ' ' . esc_html($unit_label);
                    
                    // Get MOQ for case calculation
                    $moq = 0;
                    if (function_exists('get_field')) {
                        $moq = intval(get_field('minimum_order_quanity', $product_id));
                        if ($moq <= 0 && $product->is_type('variation')) {
                            $parent_id = $product->get_parent_id();
                            $moq = intval(get_field('minimum_order_quanity', $parent_id));
                        }
                    }
                    
                    // Default to 1 if no valid MOQ
                    $moq = ($moq > 0) ? $moq : 1;
                    
                    // Calculate and show cases if applicable
                    $cases_html = '';
                    if ($moq > 1 && $quantity >= $moq) {
                        $cases = floor($quantity / $moq);
                        if ($cases > 0) {
                            $cases_html = ' <span class="case-info">(' . $cases . ' case' . ($cases != 1 ? 's' : '') . ')</span>';
                        }
                    }
                    
                    // Output the quantity cell with unit and case info
                    echo '<td class="qty">' . $quantity . $unit_text . $cases_html . '</td>';
                } else {
                    // Fallback if no product is found
                    echo '<td class="qty">' . $quantity . '</td>';
                }
                
                echo '<td class="rate">' . number_format($price, 2) . '</td>';
                echo '<td class="discount">' . ($discount > 0 ? number_format($discount, 2) : '-') . '</td>';
                
                if ($is_split_tax_order) {
                    // Show CGST and SGST columns for same-state transactions
                    echo '<td style="text-align: center;">' . number_format($cgst_rate, 1) . '%</td>';
                    echo '<td style="text-align: right;">' . number_format($cgst_amount, 2) . '</td>';
                    echo '<td style="text-align: center;">' . number_format($sgst_rate, 1) . '%</td>';
                    echo '<td style="text-align: right;">' . number_format($sgst_amount, 2) . '</td>';
                } else {
                    // Show IGST column for different-state transactions
                    echo '<td style="text-align: center;">' . number_format($igst_rate, 1) . '%</td>';
                    echo '<td style="text-align: right;">' . number_format($igst_amount, 2) . '</td>';
                }
                
                echo '<td class="amount">' . number_format($item->get_total() + $total_tax_amount, 2) . '</td>';
                echo '</tr>';
                
                $location_total += $item->get_total();
                $location_tax_total += $total_tax_amount;
                $location_discount_total += $discount;
                $item_count++;
            }
        }
        
      
        ?>
    </tbody>
</table>
        
        <!-- Bottom section with totals, terms, and signature -->
        <table style="width:100%; border-collapse: collapse; margin: 0; padding: 0; border: none;">
    <tr>
        <!-- Left column - contains words, notes, bank details, QR code -->
        <td style="width:60%; vertical-align: top; padding: 5px; border: none;">
            
            <!-- Total in words -->
            <div style="margin-bottom: 5px;">
                <strong>Total In Words</strong><br>
                <?php 
                // Use our custom shipping cost and tax for the total amount calculation
                $total_amount = $location_total + $location_tax_total + $shipping_cost + $shipping_tax_amount;
                
                // Improved number to words function (use your existing function)
                function improved_number_to_words($number) {
                    $ones = array(
                        0 => '', 1 => 'One', 2 => 'Two', 3 => 'Three', 4 => 'Four', 5 => 'Five',
                        6 => 'Six', 7 => 'Seven', 8 => 'Eight', 9 => 'Nine', 10 => 'Ten',
                        11 => 'Eleven', 12 => 'Twelve', 13 => 'Thirteen', 14 => 'Fourteen',
                        15 => 'Fifteen', 16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
                        19 => 'Nineteen'
                    );
                    
                    $tens = array(
                        2 => 'Twenty', 3 => 'Thirty', 4 => 'Forty', 5 => 'Fifty',
                        6 => 'Sixty', 7 => 'Seventy', 8 => 'Eighty', 9 => 'Ninety'
                    );
                    
                    $scales = array('', 'Thousand', 'Lakh', 'Crore');
                    
                    if ($number == 0) {
                        return 'Zero';
                    }
                    
                    // Handle decimals
                    $number = round($number, 2);
                    $whole = floor($number);
                    $fraction = round(($number - $whole) * 100);
                    
                    // Convert whole number to words
                    $output = '';
                    $num_length = strlen((string)$whole);
                    
                    // Indian numbering system - divide into 2-digit groups after the first 3 digits
                    $groups = array();
                    if ($num_length > 3) {
                        // Get the last 3 digits
                        $groups[] = $whole % 1000;
                        $whole = floor($whole / 1000);
                        
                        // Get the rest in 2-digit groups
                        $group_count = 1;
                        while ($whole > 0) {
                            $groups[] = $whole % 100;
                            $whole = floor($whole / 100);
                            $group_count++;
                        }
                    } else {
                        $groups[] = $whole;
                    }
                    
                    // Process each group
                    for ($i = count($groups) - 1; $i >= 0; $i--) {
                        $group = $groups[$i];
                        
                        if ($group > 0) {
                            $scale_key = $i;
                            if ($scale_key >= count($scales)) {
                                $scale_key = $scale_key % 2 + 2; // Alternate between Lakh and Crore
                            }
                            
                            // For the first group (hundreds)
                            if ($i == 0) {
                                // Extract hundreds place
                                $hundreds = floor($group / 100);
                                $tens_ones = $group % 100;
                                
                                if ($hundreds > 0) {
                                    $output .= $ones[$hundreds] . ' Hundred';
                                    if ($tens_ones > 0) {
                                        $output .= ' ';
                                    }
                                }
                                
                                // Handle tens and ones place
                                if ($tens_ones > 0) {
                                    if ($tens_ones < 20) {
                                        $output .= $ones[$tens_ones];
                                    } else {
                                        $output .= $tens[floor($tens_ones / 10)];
                                        $ones_digit = $tens_ones % 10;
                                        if ($ones_digit > 0) {
                                            $output .= ' ' . $ones[$ones_digit];
                                        }
                                    }
                                }
                            } 
                            // For other groups (thousands, lakhs, crores)
                            else {
                                if ($group < 20) {
                                    $output .= $ones[$group];
                                } else {
                                    $output .= $tens[floor($group / 10)];
                                    $ones_digit = $group % 10;
                                    if ($ones_digit > 0) {
                                        $output .= ' ' . $ones[$ones_digit];
                                    }
                                }
                                
                                $output .= ' ' . $scales[$scale_key];
                            }
                            
                            if ($i > 0) {
                                $output .= ' ';
                            }
                        }
                    }
                    
                    // Add paise if applicable
                    if ($fraction > 0) {
                        $output .= ' and ';
                        if ($fraction < 20) {
                            $output .= $ones[$fraction];
                        } else {
                            $output .= $tens[floor($fraction / 10)];
                            $ones_digit = $fraction % 10;
                            if ($ones_digit > 0) {
                                $output .= ' ' . $ones[$ones_digit];
                            }
                        }
                        $output .= ' Paise';
                    }
                    
                    if (empty($output)) {
                        return 'Zero';
                    }
                    
                    return $output;
                }
                
                echo 'Indian Rupee ' . improved_number_to_words($total_amount) . ' Only';
                ?>
            </div>
            
          
			 <div style="margin-bottom: 10px !important;">
                <strong style="margin-bottom: 10px !important;">I hereby agree to the terms & conditions of BisonLife</strong>
                
					<p><b>Payment Terms:</b> As per agreement</p>
				 <p><b>Taxes:</b> GST is charged as applicable under the Goods and Services Tax Act.
Delivery: The seller is not responsible for any delays caused due to unforeseen
						circumstances or third-party logistics.</p>
				 <p><b>Returns & Refunds:</b> Goods once sold will not be taken back or exchanged
unless there is a manufacturing defect. Any claims must be made within 7 days
of receipt.</p>
				 <p><b>Ownership of Goods:</b> Ownership of goods remains with the seller until full
payment is received.</p>
				 <p><b>Cancellation Policy:</b> Orders once confirmed cannot be cancelled. Any
exceptions are at the discretion of the seller.</p>
				
            </div>
			
            
            <!-- Bank details table -->
           
        </td>
        
       <!-- Right column - contains totals table -->
<td style="width:40%; vertical-align: top; padding: 0px; border: none;">
 <table style="width:100%; border-collapse: collapse; border: 1px solid #9E9E9E; border-top: none;border-right: none;">
    <?php
    // Get the order's shipping state for comparison
    $order_state = $order->get_shipping_state();
    
    // Normalize location for comparison
    $location_lc = strtolower($location);
    
    // Map location names to state codes for proper comparison
    $location_state_mapping = array(
        'bangalore' => 'KA',
        'bengaluru' => 'KA', // Alternative spelling
        'karnataka' => 'KA',
        'chennai' => 'TN',
        'tamil nadu' => 'TN',
        'mumbai' => 'MH',
        'maharashtra' => 'MH',
        'delhi' => 'DL',
        'new delhi' => 'DL',
        // Add more mappings as needed
    );
    
    // Get state code for the location
    $location_state = isset($location_state_mapping[$location_lc]) ? $location_state_mapping[$location_lc] : $location;
    
    // Check if fulfillment location state matches shipping state
    $is_split_tax_order = (strtoupper($location_state) == strtoupper($order_state));
    
    // For debugging - remove in production
    // echo "Location: $location, Location State: $location_state, Order State: $order_state, Is Split Tax: " . ($is_split_tax_order ? 'Yes' : 'No') . "<br>";
    
    // Track different tax rates and amounts
    $igst_rates = array();
    $igst_amounts = array();
    $cgst_rates = array();
    $cgst_amounts = array();
    $sgst_rates = array();
    $sgst_amounts = array();
    
    // Process all items to collect tax rates and amounts
    foreach ($order->get_items() as $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (strtolower($item_location) == strtolower($location)) {
            $tax_data = $item->get_taxes();
            if (!empty($tax_data['total'])) {
                $taxes = $order->get_taxes();
                
                // First pass: collect all tax information
                $total_rate = 0;
                $total_amount = 0;
                $has_igst = false;
                $has_cgst_sgst = false;
                
                foreach ($taxes as $tax) {
                    $tax_rate_id = $tax->get_rate_id();
                    if (isset($tax_data['total'][$tax_rate_id]) && $tax_data['total'][$tax_rate_id] > 0) {
                        $tax_rate_data = WC_Tax::_get_tax_rate($tax_rate_id);
                        if ($tax_rate_data) {
                            $tax_rate = isset($tax_rate_data['tax_rate']) ? $tax_rate_data['tax_rate'] : 0;
                            $tax_name = isset($tax_rate_data['tax_rate_name']) ? $tax_rate_data['tax_rate_name'] : '';
                            $tax_amount = $tax_data['total'][$tax_rate_id];
                            
                            $total_rate += $tax_rate;
                            $total_amount += $tax_amount;
                            
                            if ($tax_name == 'IGST') {
                                $has_igst = true;
                            }
                            if ($tax_name == 'CGST' || $tax_name == 'SGST') {
                                $has_cgst_sgst = true;
                            }
                            
                            // Round rate to nearest whole number for grouping
                            $rate_key = number_format($tax_rate, 0);
                            
                            // Store original tax values
                            if ($tax_name == 'CGST') {
                                if (!isset($cgst_rates[$rate_key])) {
                                    $cgst_rates[$rate_key] = $tax_rate;
                                    $cgst_amounts[$rate_key] = 0;
                                }
                                $cgst_amounts[$rate_key] += $tax_amount;
                            } else if ($tax_name == 'SGST') {
                                if (!isset($sgst_rates[$rate_key])) {
                                    $sgst_rates[$rate_key] = $tax_rate;
                                    $sgst_amounts[$rate_key] = 0;
                                }
                                $sgst_amounts[$rate_key] += $tax_amount;
                            } else if ($tax_name == 'IGST') {
                                if (!isset($igst_rates[$rate_key])) {
                                    $igst_rates[$rate_key] = $tax_rate;
                                    $igst_amounts[$rate_key] = 0;
                                }
                                $igst_amounts[$rate_key] += $tax_amount;
                            }
                        }
                    }
                }
                
                // Second pass: adjust tax allocation based on location vs shipping state
                if ($is_split_tax_order && $has_igst && !$has_cgst_sgst) {
                    // Need to convert IGST to CGST+SGST
                    foreach ($igst_rates as $rate_key => $rate) {
                        if (isset($igst_amounts[$rate_key]) && $igst_amounts[$rate_key] > 0) {
                            // Split IGST rate and amount into CGST and SGST
                            $half_rate = $rate / 2;
                            $half_rate_key = number_format($half_rate, 0);
                            $half_amount = $igst_amounts[$rate_key] / 2;
                            
                            // Add to CGST
                            if (!isset($cgst_rates[$half_rate_key])) {
                                $cgst_rates[$half_rate_key] = $half_rate;
                                $cgst_amounts[$half_rate_key] = 0;
                            }
                            $cgst_amounts[$half_rate_key] += $half_amount;
                            
                            // Add to SGST
                            if (!isset($sgst_rates[$half_rate_key])) {
                                $sgst_rates[$half_rate_key] = $half_rate;
                                $sgst_amounts[$half_rate_key] = 0;
                            }
                            $sgst_amounts[$half_rate_key] += $half_amount;
                            
                            // Remove from IGST
                            $igst_amounts[$rate_key] = 0;
                        }
                    }
                } else if (!$is_split_tax_order && !$has_igst && $has_cgst_sgst) {
                    // Need to convert CGST+SGST to IGST
                    foreach ($cgst_rates as $rate_key => $rate) {
                        if (isset($cgst_amounts[$rate_key]) && $cgst_amounts[$rate_key] > 0 && 
                            isset($sgst_rates[$rate_key]) && $sgst_amounts[$rate_key] > 0) {
                            
                            // Combine CGST and SGST rates into IGST
                            $combined_rate = $rate * 2; // Double the CGST rate
                            $combined_rate_key = number_format($combined_rate, 0);
                            $combined_amount = $cgst_amounts[$rate_key] + $sgst_amounts[$rate_key];
                            
                            // Add to IGST
                            if (!isset($igst_rates[$combined_rate_key])) {
                                $igst_rates[$combined_rate_key] = $combined_rate;
                                $igst_amounts[$combined_rate_key] = 0;
                            }
                            $igst_amounts[$combined_rate_key] += $combined_amount;
                            
                            // Remove from CGST and SGST
                            $cgst_amounts[$rate_key] = 0;
                            $sgst_amounts[$rate_key] = 0;
                        }
                    }
                }
            }
        }
    }
    
    // Add shipping tax to IGST or CGST+SGST depending on location comparison
    if ($is_split_tax_order) {
        // Same state: Split shipping tax between CGST and SGST
        $shipping_tax_rate = 18; // Default GST rate for shipping
        $half_rate = $shipping_tax_rate / 2;
        $half_rate_key = number_format($half_rate, 0);
        
        // Add half to CGST
        if (!isset($cgst_rates[$half_rate_key])) {
            $cgst_rates[$half_rate_key] = $half_rate;
            $cgst_amounts[$half_rate_key] = 0;
        }
        $cgst_amounts[$half_rate_key] += $shipping_tax_amount / 2;
        
        // Add half to SGST
        if (!isset($sgst_rates[$half_rate_key])) {
            $sgst_rates[$half_rate_key] = $half_rate;
            $sgst_amounts[$half_rate_key] = 0;
        }
        $sgst_amounts[$half_rate_key] += $shipping_tax_amount / 2;
    } else {
        // Different state: Add to IGST
        $shipping_tax_rate = 18; // Default GST rate for shipping
        $rate_key = number_format($shipping_tax_rate, 0);
        
        if (!isset($igst_rates[$rate_key])) {
            $igst_rates[$rate_key] = $shipping_tax_rate;
            $igst_amounts[$rate_key] = 0;
        }
        $igst_amounts[$rate_key] += $shipping_tax_amount;
    }
    ?>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E; border-top: none;">Sub Total</td>
        <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-top: none; border-right: none;"><?php echo number_format($location_total + $location_discount_total, 2); ?></td>
    </tr>
    <?php if ($location_discount_total > 0) : ?>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">Discount</td>
        <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;">-<?php echo number_format($location_discount_total, 2); ?></td>
    </tr>
    <?php endif; ?>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">Shipping charge</td>
        <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;"><?php echo number_format($shipping_cost, 2); ?></td>
    </tr>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">Total Taxable Amount</td>
        <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;"><?php echo number_format($location_total + $shipping_cost, 2); ?></td>
    </tr>
    
    <?php if ($is_split_tax_order) : ?>
        <?php 
        // Sort CGST rates
        ksort($cgst_rates);
        // Display each CGST rate
        foreach ($cgst_rates as $rate_key => $rate) :
            if (isset($cgst_amounts[$rate_key]) && $cgst_amounts[$rate_key] > 0) :
        ?>
        <tr>
            <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">CGST (<?php echo number_format($rate, 1); ?>%)</td>
            <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;"><?php echo number_format($cgst_amounts[$rate_key], 2); ?></td>
        </tr>
        <?php endif; endforeach; ?>
        
        <?php 
        // Sort SGST rates
        ksort($sgst_rates);
        // Display each SGST rate
        foreach ($sgst_rates as $rate_key => $rate) :
            if (isset($sgst_amounts[$rate_key]) && $sgst_amounts[$rate_key] > 0) :
        ?>
        <tr>
            <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">SGST (<?php echo number_format($rate, 1); ?>%)</td>
            <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;"><?php echo number_format($sgst_amounts[$rate_key], 2); ?></td>
        </tr>
        <?php endif; endforeach; ?>
    <?php else : ?>
        <?php 
        // Sort IGST rates
        ksort($igst_rates);
        // Display each IGST rate
        foreach ($igst_rates as $rate_key => $rate) :
            if (isset($igst_amounts[$rate_key]) && $igst_amounts[$rate_key] > 0) :
        ?>
        <tr>
            <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">IGST (<?php echo number_format($rate, 1); ?>%)</td>
            <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;"><?php echo number_format($igst_amounts[$rate_key], 2); ?></td>
        </tr>
        <?php endif; endforeach; ?>
    <?php endif; ?>
    
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: normal; border: 1px solid #9E9E9E;">Rounding</td>
        <td style="text-align: right; padding: 4px; border: 1px solid #9E9E9E; border-right: none;">0.00</td>
    </tr>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: bold; border: 1px solid #9E9E9E;">Total</td>
        <td style="text-align: right; padding: 4px; font-weight: bold; border: 1px solid #9E9E9E; border-right: none;">Rs.<?php echo number_format($location_total + $location_tax_total + $shipping_cost + $shipping_tax_amount, 2); ?></td>
    </tr>
    <tr>
        <td style="text-align: right; padding: 4px; font-weight: bold; border: 1px solid #9E9E9E; border-bottom: none;">Balance Due</td>
        <td style="text-align: right; padding: 4px; font-weight: bold; border: 1px solid #9E9E9E; border-right: none; border-bottom: none;">Rs.<?php echo number_format($location_total + $location_tax_total + $shipping_cost + $shipping_tax_amount, 2); ?></td>
    </tr>
    <tr>
        <td colspan="2" style="text-align: center; padding-top: 40px; font-weight: bold; border: 1px solid #9E9E9E; border-right: none;">Authorized Signature</td>
    </tr>
</table>
</td>
</tr>
</table>

        <p style="text-align:center;margin-top: 20px !important;margin-bottom: 20px !important;">
		THIS IS A COMPUTER GENERATED PO. HENCE SIGNATURE NOT REQUIRED
	</p>
    </div>
</body>
</html>
    <?php
    
    // Return the HTML content
    return ob_get_clean();
}

/**
 * Check if a Purchase Order exists for an order and location
 */
function purchase_order_exists($order_id, $location) {
    $upload_dir = wp_upload_dir();
    $purchase_order_dir = $upload_dir['basedir'] . '/purchase_orders';
    
    // First check via post meta
    $po_path = get_post_meta($order_id, '_purchase_order_' . $location . '_path', true);
    if (!empty($po_path) && file_exists($po_path)) {
        return true;
    }
    
    // Generate expected filenames
    $year = date('Y');
    $month = date('n');
    if ($month >= 4) {
        $fy_start = substr($year, -2);
        $fy_end = substr($year + 1, -2);
    } else {
        $fy_start = substr($year - 1, -2);
        $fy_end = substr($year, -2);
    }
    $financial_year = $fy_start . '-' . $fy_end;
    
    $order = wc_get_order($order_id);
    $filename = 'PO_' . $financial_year . '_' . $order->get_order_number() . '_' . strtoupper($location) . '.pdf';
    $file_path = $purchase_order_dir . '/' . $filename;
    
    // Check if file exists
    if (file_exists($file_path)) {
        // Save the path in post meta for future reference
        update_post_meta($order_id, '_purchase_order_' . $location . '_path', $file_path);
        update_post_meta($order_id, '_purchase_order_' . $location . '_url', $upload_dir['baseurl'] . '/purchase_orders/' . $filename);
        return true;
    }
    
    return false;
}

/**
 * Generate a Purchase Order for an order and location
 */
function generate_purchase_order($order_id, $location, $output_to_browser = false) {
    $order = wc_get_order($order_id);
    if (!$order) {
        return false;
    }
    
    // Include dompdf manually, similar to your invoice function
    require_once get_template_directory() . '/dompdf/autoload.inc.php';
    
    // Start buffering content
//     ob_start();
    
    // Generate HTML content
     $html = generate_location_purchase_order_html($order, $location, true);
    
    // Get the HTML content
//     $html = ob_get_clean();
    
    // Set up dompdf options
    $dompdf_options = new \Dompdf\Options();
    $dompdf_options->set('isHtml5ParserEnabled', true);
    $dompdf_options->set('isRemoteEnabled', true);
    $dompdf_options->set('defaultFont', 'Arial');
    $dompdf_options->set('dpi', 120); // Higher DPI for sharper text
    $dompdf_options->set('margin_left', 0);
    $dompdf_options->set('margin_right', 0);
    $dompdf_options->set('margin_top', 0);
    $dompdf_options->set('margin_bottom', 0);
    $dompdf_options->set('defaultPaperSize', 'A4');
    $dompdf_options->set('fontHeightRatio', 0.9); // Reduce the font height ratio
    
    // Create temporary directory for dompdf if it doesn't exist
    $upload_dir = wp_upload_dir();
    $temp_dir = $upload_dir['basedir'] . '/dompdf_temp';
    if (!file_exists($temp_dir)) {
        wp_mkdir_p($temp_dir);
    }
    $dompdf_options->set('tempDir', $temp_dir);
    
    // Create dompdf instance
    $dompdf = new \Dompdf\Dompdf($dompdf_options);
    
    // Load HTML
    $dompdf->loadHtml($html);
    
    // Set paper size and orientation
    $dompdf->setPaper('A4', 'portrait');
    
    // Render PDF (generate)
    $dompdf->render();
    
    // Generate filename
    $year = date('Y');
    $month = date('n');
    if ($month >= 4) {
        $fy_start = substr($year, -2);
        $fy_end = substr($year + 1, -2);
    } else {
        $fy_start = substr($year - 1, -2);
        $fy_end = substr($year, -2);
    }
    $financial_year = $fy_start . '-' . $fy_end;
    
    $filename = 'PO_' . $financial_year . '_' . $order->get_order_number() . '_' . strtoupper($location) . '.pdf';
    
    // If outputting to browser (for download links)
    if ($output_to_browser) {
        // Set headers for proper download
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: private, max-age=0, must-revalidate');
        header('Pragma: public');
        
        // Output the generated PDF
        echo $dompdf->output();
        exit;
    } else {
        // Save the PDF to a file
        $purchase_order_dir = $upload_dir['basedir'] . '/purchase_orders';
        if (!file_exists($purchase_order_dir)) {
            wp_mkdir_p($purchase_order_dir);
        }
        
        // Save the PDF
        $file_path = $purchase_order_dir . '/' . $filename;
        file_put_contents($file_path, $dompdf->output());
        
        // Save the file path to order meta
        update_post_meta($order_id, '_purchase_order_' . $location . '_path', $file_path);
        update_post_meta($order_id, '_purchase_order_' . $location . '_url', $upload_dir['baseurl'] . '/purchase_orders/' . $filename);
        
        return true;
    }
}

/**
 * Handle Purchase Order download requests
 */
function handle_purchase_order_download() {
    // Check if this is a Purchase Order download request
    if (!isset($_GET['download_purchase_order']) || $_GET['download_purchase_order'] != '1') {
        return;
    }
    
    // Check nonce for security
    if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'download_purchase_order_' . $_GET['order_id'])) {
        wp_die('Security check failed.', 'Security Error', array('response' => 403));
    }
    
    // Get parameters
    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    $location = isset($_GET['location']) ? sanitize_text_field($_GET['location']) : '';
    
    if ($order_id <= 0 || empty($location)) {
        wp_die('Invalid parameters.');
    }
    
    // Get the order
    $order = wc_get_order($order_id);
    if (!$order) {
        wp_die('Order not found.');
    }
    
    // Check permissions
    if (!current_user_can('edit_shop_orders') && $order->get_customer_id() != get_current_user_id()) {
        wp_die('You do not have permission to access this order.');
    }
    
    // Generate and output the Purchase Order directly
    generate_purchase_order($order_id, $location, true);
    exit;
}
add_action('init', 'handle_purchase_order_download');

/**
 * Generate Purchase Orders automatically when order is placed
 */
function generate_purchase_orders_on_order_placed($order_id) {
    // Get the order
    $order = wc_get_order($order_id);
    if (!$order) {
        return;
    }
    
    // Get all locations from order items
    $locations = array();
    foreach ($order->get_items() as $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (!empty($item_location) && !in_array($item_location, $locations)) {
            $locations[] = $item_location;
        }
    }
    
    // Generate Purchase Orders for each location
    foreach ($locations as $location) {
        generate_purchase_order($order_id, strtolower($location));
    }
}
add_action('woocommerce_checkout_order_processed', 'generate_purchase_orders_on_order_placed', 20);
remove_action('woocommerce_checkout_order_processed', 'generate_purchase_orders_on_order_placed', 20);


/**
 * Add Purchase Order meta box to order edit screen
 */
function add_purchase_order_meta_box() {
    add_meta_box(
        'purchase_order_meta_box',
        __('Purchase Orders', 'woocommerce'),
        'display_purchase_order_meta_box',
        'shop_order',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'add_purchase_order_meta_box');

/**
 * Display Purchase Order meta box content
 */
/**
 * Display Purchase Order meta box content - Updated to show all locations
 */
function display_purchase_order_meta_box($post) {
    $order = wc_get_order($post->ID);
    if (!$order) {
        return;
    }
    
    // Get all locations from order items - improved detection
    $locations = array();
    foreach ($order->get_items() as $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (!empty($item_location) && !in_array($item_location, $locations)) {
            $locations[] = $item_location;
        }
    }
    
    // DEBUG: Print location info to check what's detected
    echo '<!-- Detected locations: ' . implode(', ', $locations) . ' -->';
    
    echo '<div class="purchase-order-links">';
    
    if (!empty($locations)) {
        echo '<p><strong>' . __('Download Purchase Orders:', 'woocommerce') . '</strong></p>';
        echo '<ul style="margin-left: 15px; list-style-type: disc;">';
        
        foreach ($locations as $location) {
            $location_lower = strtolower($location);
            
            // Check if Purchase Order exists, if not, generate it
            if (!purchase_order_exists($order->get_id(), $location_lower)) {
                generate_purchase_order($order->get_id(), $location_lower);
            }
            
            echo '<li>';
            
            // Create the download URL
            $download_url = wp_nonce_url(
                add_query_arg(array(
                    'action' => 'download_purchase_order',  // Use AJAX endpoint for consistency
                    'order_id' => $order->get_id(),
                    'location' => $location_lower,
                    'format' => 'pdf'
                ), admin_url('admin-ajax.php')),
                'download_purchase_order_' . $order->get_id()
            );
            
            if (purchase_order_exists($order->get_id(), $location_lower)) {
                echo '<a href="' . esc_url($download_url) . '" target="_blank">' . 
                     ucfirst($location_lower) . ' Purchase Order</a>';
            } else {
                echo '<span style="color: #999;">' . ucfirst($location_lower) . 
                     ' (not available)</span>';
            }
            
            echo '</li>';
        }
        
        echo '</ul>';
        
        // Add regenerate button
        echo '<p><a href="' . wp_nonce_url(
            add_query_arg(array(
                'regenerate_purchase_orders' => '1',
                'order_id' => $order->get_id()
            ), admin_url('admin-ajax.php')),
            'regenerate_purchase_orders_' . $order->get_id()
        ) . '" class="button button-secondary">' . 
        __('Regenerate Purchase Orders', 'woocommerce') . '</a></p>';
    } else {
        echo '<p>' . __('No locations found for Purchase Orders.', 'woocommerce') . '</p>';
    }
    
    echo '</div>';
}

/**
 * Add AJAX handler for downloading Purchase Order
 */
add_action('wp_ajax_download_purchase_order', 'ajax_download_purchase_order');
function ajax_download_purchase_order() {
    // Verify nonce
    if (!isset($_REQUEST['_wpnonce']) || !wp_verify_nonce($_REQUEST['_wpnonce'], 'download_purchase_order_' . $_REQUEST['order_id'])) {
        wp_die('Security check failed');
    }
    
    if (!current_user_can('manage_woocommerce')) {
        wp_die('Permission denied');
    }
    
    $order_id = isset($_REQUEST['order_id']) ? intval($_REQUEST['order_id']) : 0;
    $location = isset($_REQUEST['location']) ? sanitize_text_field($_REQUEST['location']) : '';
    $format = isset($_REQUEST['format']) ? sanitize_text_field($_REQUEST['format']) : 'pdf';
    
    if (!$order_id || empty($location)) {
        wp_die('Missing parameters');
    }
    
    $order = wc_get_order($order_id);
    if (!$order) {
        wp_die('Order not found');
    }
    
    // Debug location information
    error_log('Downloading PO for order ' . $order_id . ', location: ' . $location);
    
    // Generate Purchase Order
    if ($format === 'html') {
        // For HTML format
        generate_location_purchase_order_html($order, $location);
        exit;
    } else {
        // Use our function to generate and output PDF
        generate_purchase_order($order_id, $location, true);
        exit;
    }
}

/**
 * Display Purchase Order links in order details after order details
 */
add_action('woocommerce_admin_order_data_after_order_details', 'display_location_purchase_orders_in_admin', 11); // Priority 11 to appear after invoices
function display_location_purchase_orders_in_admin($order) {
    // Get all locations from order items
    $locations = array();
    foreach ($order->get_items() as $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (!empty($item_location) && !in_array($item_location, $locations)) {
            $locations[] = $item_location;
        }
    }
    
    // Debug location information
    echo '<!-- Admin Order Detail Locations: ' . implode(', ', $locations) . ' -->';
    
    if (!empty($locations)) {
        echo '<div style="margin: 0 0px 0;width: 100%;display: inline-block;">';
        echo '<h4>Generate/Download Purchase Order:</h4>';
        
        foreach ($locations as $location) {
            $location_lower = strtolower($location);
            
            // Force generation of purchase order if it doesn't exist
            if (!purchase_order_exists($order->get_id(), $location_lower)) {
                generate_purchase_order($order->get_id(), $location_lower);
            }
            
            $download_url = wp_nonce_url(
                add_query_arg(array(
                    'action' => 'download_purchase_order',
                    'order_id' => $order->get_id(),
                    'location' => $location_lower,
                    'format' => 'pdf'
                ), admin_url('admin-ajax.php')),
                'download_purchase_order_' . $order->get_id()
            );
            
            echo '<a href="' . esc_url($download_url) . '" class="button" target="_blank" style="margin-right: 10px;">Download ' . ucfirst($location) . ' PO</a>';
        }
        
        echo '</div>';
    }
}

/**
 * Fix for thank you page/Order Details page to show all locations
 */
function replace_purchase_order_not_available($order) {
    // Get all unique locations from order items
    $locations = array();
    foreach ($order->get_items() as $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (!empty($item_location) && !in_array($item_location, $locations)) {
            $locations[] = $item_location;
        }
    }
    
    $output = '';
    
    if (!empty($locations)) {
        foreach ($locations as $location) {
            $location_lower = strtolower($location);
            
            // Create the download URL
            $download_url = wp_nonce_url(
                add_query_arg(array(
                    'download_purchase_order' => '1',
                    'order_id' => $order->get_id(),
                    'location' => $location_lower
                ), site_url('/')),
                'download_purchase_order_' . $order->get_id()
            );
            
            // Check if Purchase Order exists, if not, generate it
            if (!purchase_order_exists($order->get_id(), $location_lower)) {
                generate_purchase_order($order->get_id(), $location_lower);
            }
            
            if (purchase_order_exists($order->get_id(), $location_lower)) {
                $output .= '<a href="' . esc_url($download_url) . '" target="_blank">' . 
                           ucfirst($location_lower) . ' Purchase Order Available</a>';
            } else {
                $output .= ucfirst($location_lower) . ' Purchase Order Not Available';
            }
            
            if (count($locations) > 1 && $location !== end($locations)) {
                $output .= '<br>';
            }
        }
    } else {
        $output = 'No Purchase Order Available';
    }
    
    return $output;
}
/**
 * Handle regenerating Purchase Orders via AJAX
 */
function handle_regenerate_purchase_orders() {
    // Check if this is a regenerate request
    if (!isset($_GET['regenerate_purchase_orders']) || $_GET['regenerate_purchase_orders'] != '1') {
        return;
    }
    
    // Check nonce for security
    if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'regenerate_purchase_orders_' . $_GET['order_id'])) {
        wp_die('Security check failed.', 'Security Error', array('response' => 403));
    }
    
    // Get parameters
    $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
    
    if ($order_id <= 0) {
        wp_die('Invalid order ID.');
    }
    
    // Check permissions
    if (!current_user_can('edit_shop_orders')) {
        wp_die('You do not have permission to perform this action.');
    }
    
    $order = wc_get_order($order_id);
    if (!$order) {
        wp_die('Order not found.');
    }
    
    // Get all locations from order items
    $locations = array();
    foreach ($order->get_items() as $item) {
        $item_location = $item->get_meta('_fulfillment_location', true);
        if (!empty($item_location) && !in_array($item_location, $locations)) {
            $locations[] = $item_location;
        }
    }
    
    // Generate Purchase Orders for all locations
    foreach ($locations as $location) {
        // Delete old meta to force regeneration
        delete_post_meta($order_id, '_purchase_order_' . strtolower($location) . '_path');
        delete_post_meta($order_id, '_purchase_order_' . strtolower($location) . '_url');
        
        // Generate new Purchase Order
        generate_purchase_order($order_id, strtolower($location));
    }
    
    // Redirect back to order edit page
    wp_redirect(admin_url('post.php?post=' . $order_id . '&action=edit'));
    exit;
}
add_action('admin_init', 'handle_regenerate_purchase_orders');
// Add this to your theme's functions.php or custom plugin file
/**
 * Add PI download meta box with date picker
 */
function add_order_pi_download_meta_box() {
    add_meta_box(
        'pi_download_meta_box',
        'Proforma Invoice Download',
        'render_pi_download_meta_box',
        'shop_order',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'add_order_pi_download_meta_box');

/**
 * Render the PI download meta box content with date picker
 */
function render_pi_download_meta_box($post) {
    // Add nonce for security
    wp_nonce_field('save_pi_download_option', 'pi_download_nonce');
    
    // Get current values
    $current_status = get_post_meta($post->ID, 'enable_pi_download', true);
    $pi_date = get_post_meta($post->ID, '_pi_generation_date', true);
    
    // If no date is set, use current date as default
    if (empty($pi_date)) {
        $pi_date = date('Y-m-d');
    }
    
    // Get PI number if available
    $pi_number = get_post_meta($post->ID, '_pi_number', true);
    
    // Output the meta box content
    ?>
    <div class="pi-download-options">
        <?php if (!empty($pi_number)): ?>
        <p><strong>PI Number:</strong> <?php echo esc_html($pi_number); ?></p>
        <?php endif; ?>
        
        <p>
            <label for="pi_generation_date"><strong>PI Date:</strong></label><br>
            <input type="date" id="pi_generation_date" name="pi_generation_date" 
                   value="<?php echo esc_attr($pi_date); ?>" style="width: 100%;">
        </p>
        
        <p>
            <label for="enable_pi_download">
                <input type="checkbox" id="enable_pi_download" name="enable_pi_download" 
                       <?php checked($current_status, 'yes'); ?> value="yes">
                Enable Proforma Invoice Download
            </label>
        </p>
        
        <p class="description">
            Check this box to allow customers to download the Proforma Invoice for this order.
            The PI date selected above will be used as the official PI generation date.
        </p>
    </div>
    <?php
}

/**
 * Save PI download option and the selected date
 */
function save_order_pi_download_meta_box($post_id) {
    // Check if our nonce is set and verify it
    if (!isset($_POST['pi_download_nonce']) || !wp_verify_nonce($_POST['pi_download_nonce'], 'save_pi_download_option')) {
        return;
    }
    
    // Check user permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // Get the current PI download status before saving
    $previous_status = get_post_meta($post_id, 'enable_pi_download', true);
    
    // Get the new status
    $new_status = isset($_POST['enable_pi_download']) ? 'yes' : 'no';
    
    // Get the selected PI date
    $pi_date = isset($_POST['pi_generation_date']) ? sanitize_text_field($_POST['pi_generation_date']) : date('Y-m-d');
    
    // Update the meta fields
    update_post_meta($post_id, 'enable_pi_download', $new_status);
    update_post_meta($post_id, '_pi_generation_date', $pi_date);
    
    // If PI download is being enabled for the first time or being re-enabled, generate a PI number
   if ($new_status === 'yes' && $previous_status !== 'yes') {
    // Generate and store PI number if it doesn't exist yet
    $existing_pi_number = get_post_meta($post_id, '_pi_number', true);
    if (empty($existing_pi_number)) {
        // Get the current date to determine fiscal year
        $current_date = new DateTime();
        $current_month = (int)$current_date->format('m');
        $current_year = (int)$current_date->format('y'); // 2-digit year
        
        // Determine fiscal year (assuming April-March fiscal year)
        // If current month is January-March (1-3), fiscal year is previous year to current year
        // If current month is April-December (4-12), fiscal year is current year to next year
        if ($current_month >= 4) { // April to December
            $fiscal_year = $current_year . '-' . ($current_year + 1);
        } else { // January to March
            $fiscal_year = ($current_year - 1) . '-' . $current_year;
        }
        
        // Get the order object and its number
        $order = wc_get_order($post_id);
        $order_number = $order ? $order->get_order_number() : $post_id;
        
        // Format the PI number according to PI/YY-YY/ORDER_NUMBER
        $pi_number = 'PI/' . $fiscal_year . '/' . $order_number;
        
        // Store PI number
        update_post_meta($post_id, '_pi_number', $pi_number);
    }
    
    // Add a note to the order about PI being enabled
    $order = wc_get_order($post_id);
    if ($order) {
        $pi_number = get_post_meta($post_id, '_pi_number', true);
        $formatted_date = date_i18n(get_option('date_format'), strtotime($pi_date));
        $note = sprintf('Proforma Invoice enabled. PI Number: %s, Date: %s', $pi_number, $formatted_date);
        $order->add_order_note($note);
    }
	// Send custom PI email notification to the customer
	if ($order) {
		$to = $order->get_billing_email();
		$subject = 'Your Proforma Invoice is Ready - BisonLife';

		// Build the email HTML
		ob_start();
		?>
		<!DOCTYPE html>
		<html>
		<head>
			<meta charset="UTF-8">
			<style>
				body {
					font-family: Arial, sans-serif;
					color: #333;
					background-color: #fff;
					padding: 20px;
				}
				h1 {
					color: #c1272d;
				}
				.invoice-summary {
					border: 1px solid #ccc;
					padding: 15px;
					margin-top: 20px;
				}
				.invoice-summary p {
					margin: 5px 0;
				}
			</style>
		</head>
		<body>
			<h1>Your Proforma Invoice is Ready</h1>
			<p>Hello <?php echo esc_html($order->get_billing_first_name()); ?>,</p>
			<p>Thank you for your order. Your Proforma Invoice(s) have been generated and are attached to this email.</p>

			<div class="invoice-summary">
				<p><strong>PI Number:</strong> <?php echo esc_html($pi_number); ?></p>
				<p><strong>PI Date:</strong> <?php echo esc_html($formatted_date); ?></p>
				<p><strong>Order Number:</strong> <?php echo esc_html($order->get_order_number()); ?></p>
				<p><strong>Total Amount:</strong> <?php echo wc_price($order->get_total()); ?></p>
			</div>

			<h3>Billing Address</h3>
			<p><?php echo nl2br($order->get_formatted_billing_address()); ?></p>

			<h3>Shipping Address</h3>
			<p><?php echo nl2br($order->get_formatted_shipping_address()); ?></p>

			<p style="margin-top: 30px;">Warm regards,<br>BisonLife Team</p>
			<p style="font-size: 12px; color: #888;">This is an automated message. Please do not reply.</p>
		</body>
		</html>
		<?php
		$message = ob_get_clean();

		$headers = ['Content-Type: text/html; charset=UTF-8'];
		$attachments = [];

		// Auto-attach all PI PDFs for this order
		$upload_dir = wp_upload_dir();
		$pi_dir = $upload_dir['basedir'] . '/proforma-invoices/';
		$order_id = $order->get_id();

		foreach ($order->get_items() as $item_id => $item) {
			$location = $item->get_meta('_fulfillment_location', true);
			if ($location) {
				$sanitized_location = sanitize_title($location); // ensures safe file path
				$pdf_path = $pi_dir . "PI_{$order_id}_{$sanitized_location}.pdf";

				if (file_exists($pdf_path)) {
					$attachments[] = $pdf_path;
				} else {
					error_log("❌ PDF not found: $pdf_path");
				}
			}
		}

		$sent = wp_mail($to, $subject, $message, $headers, $attachments);

		if ($sent) {
			error_log("✅ PI email sent to {$to} for Order ID {$order_id}");
		} else {
			error_log("❌ Failed to send PI email to {$to} for Order ID {$order_id}");
		}
	}


}
}
add_action('save_post_shop_order', 'save_order_pi_download_meta_box');

/**
 * Add custom CSS for the meta box
 */
function pi_meta_box_css() {
    global $post_type;
    if ($post_type === 'shop_order') {
        ?>
        <style type="text/css">
            #pi_download_meta_box .inside {
                padding: 12px;
            }
            #pi_download_meta_box label {
                margin-bottom: 5px;
                display: inline-block;
            }
            #pi_download_meta_box input[type="date"] {
                margin-bottom: 10px;
            }
            #pi_download_meta_box .description {
                font-size: 12px;
                font-style: italic;
                color: #777;
            }
        </style>
        <?php
    }
}
add_action('admin_head', 'pi_meta_box_css');

/**
 * Helper function to get PI data for an order (useful for export)
 */
function get_pi_data_for_export($order_id) {
    $data = array(
        'pi_enabled' => get_post_meta($order_id, 'enable_pi_download', true) === 'yes',
        'pi_number' => get_post_meta($order_id, '_pi_number', true),
        'pi_date' => get_post_meta($order_id, '_pi_generation_date', true),
    );
    
    return $data;
}

/**
 * Helper function to get the proper PI date for display in invoices
 */
function get_pi_display_date($order_id) {
    // Try to get the stored PI generation date
    $pi_date = get_post_meta($order_id, '_pi_generation_date', true);
    
    // If we have a stored date, use it
    if (!empty($pi_date)) {
        return date('d/m/Y', strtotime($pi_date));
    }
    
    // Fallback to current date if no stored date
    return date('d/m/Y');
}


/************ Email Modification Code ***************/
add_filter( 'wp_new_user_notification_email', '__return_empty_array' );
add_filter( 'wp_new_user_notification_email_admin', '__return_empty_array' );

// Add this to your theme's functions.php file or in a custom plugin
add_action( 'user_register', 'send_custom_distributor_html_email', 10, 1 );
function send_custom_distributor_html_email( $user_id ) {
    $user = get_userdata( $user_id );
    $user_email = $user->user_email;
    $user_login = $user->user_login;
    $login_url = site_url( '' );

    $subject = 'Welcome to Bisonlife Distributor Portal';

    $message = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Welcome Email</title>
    </head>
    <body style="padding:0; font-family: Arial, sans-serif;">
        <table width="100%" cellspacing="0" cellpadding="0" style="margin:20px 50px;box-shadow:0 1px 4px rgba(0,0,0,.1);">
            <tr>
                <td style="background-color: #B93535; padding: 40px 20px; text-align: center;">
                    <h1 style="color: white; margin: 0; font-size: 28px;">Welcome to Bisonlife</h1>
                    <p style="color: white; margin-top: 10px; font-size: 16px;">Distributor Portal Access Details</p>
                </td>
            </tr>
            <tr>
                <td style="padding: 30px; background-color: #ffffff;">
                    <p style="font-size: 16px; color: #333;">Hello <strong>' . esc_html($user_login) . '</strong>,</p>

                    <p style="font-size: 16px; color: #333;">
                        Your distributor account has been created successfully. Below are your login details:
                    </p>

                    <p style="font-size: 16px;">
                        <strong>Username:</strong> ' . esc_html($user_login) . '<br>
                        <strong>Password:</strong> For security purposes, your distributor portal password will be shared with you through a separate communication channel<br>
                        <strong>Login here:</strong> <a href="' . esc_url($login_url) . '" style="color: #B93535;">' . esc_html($login_url) . '</a>
                    </p>

                    <p style="font-size: 16px; color: #333;">
                        If you forget your password, use the "Lost your password?" link on the login page to reset it.
                    </p>

                    <h3 style="color: #B93535;">Need Help?</h3>
                    <p style="font-size: 16px; color: #333;">If you have any issues, feel free to contact our support team.</p>
                </td>
            </tr>
            <tr>
                <td style="padding: 20px; background-color: #f1f1f1; text-align: center; font-size: 14px; color: #666;">
                    © ' . date("Y") . ' Bison Life. All rights reserved.
                </td>
            </tr>
        </table>
    </body>
    </html>';

    wp_mail(
        $user_email,
        $subject,
        $message,
        array('Content-Type: text/html; charset=UTF-8')
    );
}

/****** Choose Bank Account Details ********/

/**
 * Bank Account Management for Proforma Invoice
 */

// 1. Create the bank details table
function bisonlife_create_bank_details_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'bank_details';
    
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        account_holder_name varchar(255) NOT NULL,
        account_number varchar(50) NOT NULL,
        ifsc_code varchar(20) NOT NULL,
        bank_name varchar(100) NOT NULL,
        branch_address varchar(255) NOT NULL,
        swift_code varchar(20),
        PRIMARY KEY  (id)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
    
    // Insert default bank account if none exists
    $count = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
    if ($count == 0) {
        $wpdb->insert(
            $table_name,
            array(
                'account_holder_name' => 'M/S. BISONLIFE INDIA PVT LTD',
                'account_number' => '736505000199',
                'ifsc_code' => 'ICIC0007365',
                'bank_name' => 'ICICI BANK LTD',
                'branch_address' => 'WHITEFIELD, BANGALORE',
                'swift_code' => 'ICICINBBCTS'
            )
        );
    }
}

// Run this once to ensure the table exists
bisonlife_create_bank_details_table();

// 2. Add bank accounts management page
function bisonlife_add_bank_accounts_menu() {
    add_menu_page(
        'Bank Accounts',
        'Bank Accounts',
        'manage_options',
        'bisonlife-bank-accounts',
        'bisonlife_bank_accounts_page',
        'dashicons-money-alt',
        70
    );
}
add_action('admin_menu', 'bisonlife_add_bank_accounts_menu');

// 3. Bank accounts management page content
function bisonlife_bank_accounts_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'bank_details';
    
    // Handle form submission for adding bank account
    if (isset($_POST['submit_bank_account']) && isset($_POST['bank_nonce']) && wp_verify_nonce($_POST['bank_nonce'], 'save_bank_account')) {
        $account_holder_name = sanitize_text_field($_POST['account_holder_name']);
        $account_number = sanitize_text_field($_POST['account_number']);
        $ifsc_code = sanitize_text_field($_POST['ifsc_code']);
        $bank_name = sanitize_text_field($_POST['bank_name']);
        $branch_address = sanitize_text_field($_POST['branch_address']);
        $swift_code = isset($_POST['swift_code']) ? sanitize_text_field($_POST['swift_code']) : '';
        
        $wpdb->insert(
            $table_name,
            array(
                'account_holder_name' => $account_holder_name,
                'account_number' => $account_number,
                'ifsc_code' => $ifsc_code,
                'bank_name' => $bank_name,
                'branch_address' => $branch_address,
                'swift_code' => $swift_code
            )
        );
        
        echo '<div class="notice notice-success is-dismissible"><p>Bank account added successfully!</p></div>';
    }
    
    // Handle delete requests
    if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id']) && isset($_GET['_wpnonce']) && wp_verify_nonce($_GET['_wpnonce'], 'delete_bank_' . $_GET['id'])) {
        $id = intval($_GET['id']);
        $wpdb->delete($table_name, array('id' => $id));
        echo '<div class="notice notice-success is-dismissible"><p>Bank account deleted successfully!</p></div>';
    }
    
    // Get all bank accounts
    $bank_accounts = $wpdb->get_results("SELECT * FROM $table_name");
    ?>
    <div class="wrap">
        <h1>Bank Accounts Management</h1>
        
        <div class="card">
            <h2>Add New Bank Account</h2>
            <form method="post" action="">
                <?php wp_nonce_field('save_bank_account', 'bank_nonce'); ?>
                <table class="form-table">
                    <tr>
                        <th><label for="account_holder_name">Account Holder Name*</label></th>
                        <td><input type="text" name="account_holder_name" id="account_holder_name" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th><label for="account_number">Account Number*</label></th>
                        <td><input type="text" name="account_number" id="account_number" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th><label for="ifsc_code">IFSC Code*</label></th>
                        <td><input type="text" name="ifsc_code" id="ifsc_code" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th><label for="bank_name">Bank Name*</label></th>
                        <td><input type="text" name="bank_name" id="bank_name" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th><label for="branch_address">Branch Address*</label></th>
                        <td><input type="text" name="branch_address" id="branch_address" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th><label for="swift_code">SWIFT Code</label></th>
                        <td><input type="text" name="swift_code" id="swift_code" class="regular-text"></td>
                    </tr>
                </table>
                
                <p class="submit">
                    <input type="submit" name="submit_bank_account" class="button button-primary" value="Add Bank Account">
                </p>
            </form>
        </div>
        
        <h2>Existing Bank Accounts</h2>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Account Holder</th>
                    <th>Account Number</th>
                    <th>Bank Name</th>
                    <th>IFSC Code</th>
                    <th>Branch Address</th>
                    <th>SWIFT Code</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bank_accounts)): ?>
                    <tr>
                        <td colspan="8">No bank accounts found. Please add one using the form above.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($bank_accounts as $account): ?>
                        <tr>
                            <td><?php echo esc_html($account->id); ?></td>
                            <td><?php echo esc_html($account->account_holder_name); ?></td>
                            <td><?php echo esc_html($account->account_number); ?></td>
                            <td><?php echo esc_html($account->bank_name); ?></td>
                            <td><?php echo esc_html($account->ifsc_code); ?></td>
                            <td><?php echo esc_html($account->branch_address); ?></td>
                            <td><?php echo esc_html($account->swift_code); ?></td>
                            <td>
                                <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=bisonlife-bank-accounts&action=delete&id=' . $account->id), 'delete_bank_' . $account->id); ?>" class="button" onclick="return confirm('Are you sure you want to delete this bank account?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
}

// 4. AJAX function to save bank account selection
function bisonlife_save_bank_account_ajax() {
    // Check nonce
    check_ajax_referer('bisonlife_bank_nonce', 'nonce');
    
    // Get order ID and bank ID
    $order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
    $bank_id = isset($_POST['bank_id']) ? intval($_POST['bank_id']) : 0;
    
    if (!$order_id) {
        wp_send_json_error('Invalid order ID');
    }
    
    // Save bank ID to order meta
    update_post_meta($order_id, '_selected_bank_account', $bank_id);
    
    wp_send_json_success('Bank account updated successfully');
}
add_action('wp_ajax_bisonlife_save_bank_account', 'bisonlife_save_bank_account_ajax');

// 5. Add bank selector to the admin order page (UPDATED to persist selection)
function bisonlife_add_bank_selector_script() {
    global $post, $wpdb;
    
    // Only run on order edit pages
    if (!$post || get_post_type($post) !== 'shop_order') {
        return;
    }
    
    $order_id = $post->ID;
    $table_name = $wpdb->prefix . 'bank_details';
    
    // Get all bank accounts
    $bank_accounts = $wpdb->get_results("SELECT id, bank_name, account_number FROM $table_name");
    
    if (empty($bank_accounts)) {
        return;
    }
    
    // Get selected bank account ID
    $selected_bank_id = get_post_meta($order_id, '_selected_bank_account', true);
    
    // Add the bank selector CSS
    ?>
    <style>
    .bisonlife-bank-selector {
        margin: 15px 0;
        padding: 10px;
        background: #f9f9f9;
        border: 1px solid #e5e5e5;
        border-radius: 3px;
    }
    .bisonlife-bank-selector h4 {
        margin: 0 0 10px 0;
    }
    .bisonlife-bank-message {
        margin-top: 10px;
        padding: 10px;
        display: none;
    }
    .bisonlife-bank-message.success {
        background: #f0f9e8;
        border-left: 4px solid #7ad03a;
    }
    .bisonlife-bank-message.error {
        background: #f9e8e8;
        border-left: 4px solid #d03a3a;
    }
    </style>
    
    <script type="text/javascript">
    jQuery(document).ready(function($) {
        // Find the location-based proforma invoice metabox
        var insertBankSelector = function() {
            // Target metaboxes by class/ID to avoid translation issues
            var $metaboxes = $('.postbox');
            var $targetMetabox = null;
            
            // Check each metabox to find the one containing PI Date and Proforma Invoice Download
            $metaboxes.each(function() {
                var $this = $(this);
                if ($this.find('input[type="date"]').length > 0 && 
                    $this.find('input[type="checkbox"]').length > 0) {
                    $targetMetabox = $this;
                    return false; // break the loop
                }
            });
            
            // If no metabox found, try to find one with "Proforma Invoice Download" text
            if (!$targetMetabox) {
                $metaboxes.each(function() {
                    var $this = $(this);
                    if ($this.text().indexOf('Proforma Invoice Download') >= 0) {
                        $targetMetabox = $this;
                        return false;
                    }
                });
            }
            
            // If still no metabox found, try to find one with "Location-Based" text
            if (!$targetMetabox) {
                $metaboxes.each(function() {
                    var $this = $(this);
                    if ($this.text().indexOf('Location-Based') >= 0) {
                        $targetMetabox = $this;
                        return false;
                    }
                });
            }
            
            // If we found a target metabox and it doesn't already have our selector
            if ($targetMetabox && $targetMetabox.find('#bisonlife_bank_account').length === 0) {
                // Create bank selector HTML using hidden form to ensure data persistence
                var bankSelectorHtml = '<div class="bisonlife-bank-selector">' +
                    '<h4>Select Bank Account for PI/SI</h4>' +
                    '<form method="post" id="bisonlife_bank_form">' +
                    '<input type="hidden" name="save_bank_account" value="1">' +
                    '<input type="hidden" name="bank_nonce" value="<?php echo wp_create_nonce('save_bank_account_nonce'); ?>">' +
                    '<input type="hidden" name="order_id" value="<?php echo $order_id; ?>">' +
                    '<select name="bank_account_id" id="bisonlife_bank_account" style="width: 70%;">' +
                    '<option value="">-- Select Bank Account --</option>';
                    
                <?php foreach ($bank_accounts as $account) : ?>
                bankSelectorHtml += '<option value="<?php echo esc_attr($account->id); ?>" <?php selected($selected_bank_id, $account->id); ?>>' +
                    '<?php echo esc_js($account->bank_name . ' - ' . $account->account_number); ?>' +
                    '</option>';
                <?php endforeach; ?>
                    
                bankSelectorHtml += '</select>' +
                    '<button type="button" id="bisonlife_save_bank" class="button" style="margin-left: 10px;">Save Bank</button>' +
                    '</form>' +
                    '<div id="bisonlife_bank_message" class="bisonlife-bank-message"></div>' +
                    '</div>';
                
                // Add selector to beginning of metabox content
                $targetMetabox.find('.inside').prepend(bankSelectorHtml);
                
                // Handle save button click with improved AJAX handling
                $('#bisonlife_save_bank').on('click', function() {
                    var bankId = $('#bisonlife_bank_account').val();
                    var $message = $('#bisonlife_bank_message');
                    
                    $message.removeClass('success error').hide();
                    
                    if (!bankId) {
                        $message.addClass('error').text('Please select a bank account').show();
                        return;
                    }
                    
                    // Save via AJAX with better error handling
                    $.ajax({
                        url: ajaxurl,
                        type: 'POST',
                        data: {
                            action: 'bisonlife_save_bank_account',
                            order_id: '<?php echo $order_id; ?>',
                            bank_id: bankId,
                            nonce: '<?php echo wp_create_nonce('bisonlife_bank_nonce'); ?>'
                        },
                        success: function(response) {
                            if (response.success) {
                                $message.addClass('success').text('Bank account saved successfully!').show();
                                
                                // Also set a data attribute to ensure persistence on page refresh
                                $('#bisonlife_bank_account').attr('data-selected', bankId);
                                
                                // Ensure the correct option is selected
                                $('#bisonlife_bank_account option[value="'+bankId+'"]').prop('selected', true);
                                
                                // Hide message after 3 seconds
                                setTimeout(function() {
                                    $message.fadeOut();
                                }, 3000);
                            } else {
                                $message.addClass('error').text(response.data || 'Error saving bank account').show();
                            }
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            $message.addClass('error').text('Server error: ' + textStatus + ' - ' + errorThrown).show();
                        }
                    });
                });
                
                // Also save on dropdown change (alternative approach)
                $('#bisonlife_bank_account').on('change', function() {
                    var bankId = $(this).val();
                    if (bankId) {
                        $('#bisonlife_save_bank').trigger('click');
                    }
                });
            }
        };
        
        // Call immediately 
        insertBankSelector();
        
        // Also try again after a short delay to ensure metaboxes have loaded
        setTimeout(insertBankSelector, 500);
    });
    </script>
    <?php
}
add_action('admin_footer', 'bisonlife_add_bank_selector_script');

// Add a server-side handler to save bank selection on form submission
function bisonlife_handle_bank_form_submission() {
    if (isset($_POST['save_bank_account']) && isset($_POST['bank_nonce']) && 
        wp_verify_nonce($_POST['bank_nonce'], 'save_bank_account_nonce')) {
        
        $order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
        $bank_id = isset($_POST['bank_account_id']) ? intval($_POST['bank_account_id']) : 0;
        
        if ($order_id && $bank_id) {
            update_post_meta($order_id, '_selected_bank_account', $bank_id);
        }
    }
}
add_action('admin_init', 'bisonlife_handle_bank_form_submission');

// 6. Function to get bank details for an order (to use in the invoice)
function bisonlife_get_bank_details_for_order($order_id) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'bank_details';
    
    // Get selected bank account ID
    $selected_bank_id = get_post_meta($order_id, '_selected_bank_account', true);
    
    // Default bank details
    $default_bank = array(
        'account_holder_name' => 'M/S. BISONLIFE INDIA PVT LTD',
        'account_number' => '736505000199',
        'ifsc_code' => 'ICIC0007365',
        'bank_name' => 'ICICI BANK LTD',
        'branch_address' => 'WHITEFIELD, BANGALORE',
        'swift_code' => 'ICICINBBCTS'
    );
    
    // If no selection, return default
    if (empty($selected_bank_id)) {
        return (object)$default_bank;
    }
    
    // Get selected bank details
    $bank_details = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $selected_bank_id));
    
    // If not found, return default
    if (!$bank_details) {
        return (object)$default_bank;
    }
    
    return $bank_details;
}

// Test mail from domain

add_action('init', function () {
    if (isset($_GET['test_mail'])) {
        wp_mail('akashchandra@webshark.in', 'Test Mail', 'This is a test mail.', array('Content-Type: text/html; charset=UTF-8'));
        echo 'Test email sent.';
        exit;
    }
});

// 7. Functions to send customized email on order successful

// Disable default WooCommerce order email
add_filter( 'woocommerce_email_enabled_customer_processing_order', '__return_false' );

// Hook into WooCommerce order processing and completion
add_action( 'woocommerce_order_status_processing', 'send_custom_bisonlife_order_email', 10, 1 );
add_action( 'woocommerce_order_status_completed', 'send_custom_bisonlife_order_email', 10, 1 );

function send_custom_bisonlife_order_email( $order_id ) {
    if ( ! $order_id ) {
        error_log("❌ No order ID found.");
        return;
    }

    $order = wc_get_order( $order_id );
    if ( ! $order ) {
        error_log("❌ No order object found for ID: $order_id");
        return;
    }

    $to = $order->get_billing_email();
    $subject = 'Your BisonLife Order Has Been Received';

    $order_date = $order->get_date_created() ? $order->get_date_created()->format('F j, Y') : '';
    $states = WC()->countries->states;
    $countries = WC()->countries->countries;

    ob_start();
    ?>
	<!DOCTYPE html>
	<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Bison Life - Order Confirmation</title>
		<style>
			/* Reset */
			body, table, td, p, a, li, blockquote {
				-webkit-text-size-adjust: 100%;
				-ms-text-size-adjust: 100%;
			}

			body {
				margin: 0;
				padding: 0;
				font-family: Arial, sans-serif;
				line-height: 1.6;
				color: #333333;
				background-color: #fff;
			}

			table {
				border-spacing: 0;
				border-collapse: collapse;
				mso-table-lspace: 0pt;
				mso-table-rspace: 0pt;
				width: 100%;
			}

			/* Main Container */
			.email-container {
				max-width: 98%;
				margin: 0 auto;
				background-color: #ffffff;
				box-shadow: 0 3px 10px rgba(0,0,0,0.1) #f7f7f7;
				border-radius: 8px;
				overflow: hidden;
			}

			/* Header */
			.header {
				background-color: #f2f2f2;
				color: #c1272d;
				padding: 20px;
				text-align: center;
				text-transform: uppercase;
			}

			.header img {
				max-width: 180px;
				height: auto;
				margin-bottom: 10px;
			}

			/* Content */
			.content {
				padding: 30px;
			}

			h1 {
				color: #0C4D6C;
				font-size: 24px;
				margin: 0 0 20px;
				text-align: center;
			}

			h2 {
				color: #c1272d;
				font-size: 20px;
				margin: 30px 0 15px;
				padding-bottom: 8px;
				border-bottom: 1px solid #e0e0e0;
			}

			/* Order Items Table */
			.order-items {
				width: 100%;
				margin-bottom: 30px;
				border: 1px solid #e0e0e0;
				border-radius: 4px;
				overflow: hidden;
			}

			.order-items th {
				background-color: #f2f2f2;
				padding: 12px 10px;
				text-align: left;
				font-weight: 600;
				color: #555;
			}

			.order-items td {
				padding: 12px 10px;
				border-top: 1px solid #e0e0e0;
				color: #444;
			}

			.order-items tr:nth-child(even) {
				background-color: #f9f9f9;
			}

			/* Info Sections */
			.info-section {
				margin-bottom: 25px;
				padding: 0px;
				background-color: #f9f9f9;
				border-radius: 5px;
				border: 1px solid #c1272d;

			}

			.info-section h3 {
				margin-top: 0;
				margin-bottom: 10px;
				color: #fff;
				font-size: 18px;
				padding: 8px 15px;
				background: #c1272d;
			}
			.info-section p{
				padding: 8px 15px;
				font-size: 15px;
				margin-top: 0px;
				margin-bottom: 0px;
			}

			.info-columns {
				display: flex;
				flex-wrap: wrap;
				 column-gap: 20px;

			}
			.info-d-flex-1 {
				display: flex;
				flex-wrap: wrap;
				column-gap: 15px;
			}
			.info-d-flex {
				display: flex;
				flex-wrap: wrap;
				column-gap: 10px;
			}

			.info-column {
				flex: 1;
				margin: 0px 5px 0px 5px;
			}

			/* Order Summary Table */
			.order-summary {
				width: 100%;
				border-collapse: separate;
				border-spacing: 0;
				margin-top: 15px;
			}

			.order-summary td {
				padding: 8px 12px;
				border-top: 1px solid #e0e0e0;
			}

			.order-summary tr:first-child td {
				border-top: none;
			}

			.order-summary tr:last-child td {
				border-top: 2px solid #e0e0e0;
				font-weight: bold;
				color: #c1272d;
				font-size: 18px;
			}

			.order-summary tr td:last-child {
				text-align: right;
			}

			/* Footer */
			.footer {
				background-color: #f2f2f2;
				padding: 20px;
				text-align: center;
				color: #666;
				font-size: 12px;
			}

			.footer p {
				margin: 0;
			}

			/* Utilities */
			.text-right {
				text-align: right;
			}

			.discount {
				color: #d14836;
			}

			.info-section-bottom-left{
				width: 50%;
				padding: 10px;
			}
			.info-section-bottom-left h5{
				font-size: 15px;
				font-weight: 600;
				padding: 3px 15px;
				text-transform: uppercase;
				margin: 10px 0px 10px 0px;
			}
			.info-section-bottom-left p{
				font-size: 14px;
				padding: 3px 15px;
			}
			.info-section-bottom-right{
				width: 50%;
				padding: 10px;
			}
			/* Mobile responsive */
			@media screen and (max-width: 600px) {
				.email-container {
					width: 100% !important;
					border-radius: 0;
				}

				.content {
					padding: 20px 15px;
				}

				.order-items {
					display: block;
					overflow-x: auto;
					white-space: nowrap;
				}

				.info-column {
					flex: 100%;
				}
			}
		</style>
	</head>
	<body>
		<div class="email-container">
			<div class="header">
				<!-- Logo can be added here -->
				<img src="https://bisonlife.in/dplogin/wp-content/uploads/2025/02/Bison-Life-Logo-with-Tagline-e1713533498174.png" alt="Bison Life Logo">
				<h1 style="margin-top: 10px;">Thank you. Your order has been received.</h1>
			</div>

			<div class="content">

				<!-- Order Summary -->
				<div class="info-section">
					<h3>Order Summary</h3>
					<p>Order Date: <strong><?php echo esc_html($order_date); ?></strong></p>
					<p>Order Number: <strong>#<?php echo $order->get_order_number(); ?></strong></p>
					<?php
					$year = date('Y');
					$month = date('n');

					// If it's April (4) or later, we are in the next fiscal year
					if ($month >= 4) {
						$fy_start = substr($year, -2);
						$fy_end = substr($year + 1, -2);
					} else {
						$fy_start = substr($year - 1, -2);
						$fy_end = substr($year, -2);
					}

					$financial_year = $fy_start . '-' . $fy_end;
					?>
					<p>
						Purchase Order: <strong>PO/<?php echo $financial_year . '/' . $order->get_order_number(); ?></strong>
					</p>
					<p>
						Terms: <strong>Advance</strong>
					</p>
					
				</div>

				<!-- Order Items Table -->
				<h2>Order Details</h2>
				<table class="order-items">
					<thead>
						<tr>
							<th>Image</th>
							<th>Item</th>
							<th>Qty</th>
							<th>Price</th>
							<th>Discount</th>
							<th>Basic</th>
							<th>GST</th>
							<th>Total</th>
						</tr>
					</thead>
					<tbody>
					<?php
					foreach ( $order->get_items() as $item_id => $item ) {
						$product = $item->get_product();
						if ( ! $product ) continue;

						$image = wp_get_attachment_image( $product->get_image_id(), 'thumbnail' );
						$line_tax = $item->get_total_tax();
						$unit_price = $item->get_quantity() ? $item->get_subtotal() / $item->get_quantity() : 0;
						$line_subtotal = $item->get_subtotal();
						$discount = $item->get_subtotal() - $item->get_total();
						$discount_price = $unit_price - ($discount / max(1, $item->get_quantity()));
						$total_price = $item->get_total() + $line_tax;
						$quantity = $item->get_quantity();
						$product_id = $product->get_id();
						$unit_label = get_post_meta($product_id, 'unit_label', true) ?: 'Pair';

						// MOQ and case calculation
						$moq = intval(get_post_meta($product_id, 'minimum_order_quanity', true));
						if ($moq <= 0 && $product->is_type('variation')) {
							$moq = intval(get_post_meta($product->get_parent_id(), 'minimum_order_quanity', true));
						}
						$moq = $moq ?: 1;
						$cases_html = ($moq > 1 && $quantity >= $moq) ? ' (' . floor($quantity / $moq) . ' case' . (floor($quantity / $moq) > 1 ? 's' : '') . ')' : '';

						echo "<tr>
							<td>$image</td>
							<td>{$item->get_name()}</td>
							<td>{$quantity} {$unit_label}{$cases_html}</td>
							<td>" . wc_price($unit_price) . "</td>
							<td class='discount'>- " . wc_price($discount) . "</td>
							<td>" . wc_price($line_subtotal) . "</td>
							<td>" . wc_price($line_tax) . " (" . round(($line_tax / max(1, $item->get_total())) * 100, 2) . "%)</td>
							<td>" . wc_price($total_price) . "</td>
						</tr>";
					}
					?>
					</tbody>
				</table>

				<div class="info-columns info-d-flex-1">
					<!-- Left column: Info sections -->
					<div class="info-column">


						<!-- Billing Info -->
						<div class="info-section">
							<h3>Billing Information</h3>
							<p><?php echo nl2br($order->get_formatted_billing_address()); ?></p>
							<p>Phone: <strong><?php echo esc_html($order->get_billing_phone()); ?></strong></p>
							<p>Email: <strong><?php echo esc_html($order->get_billing_email()); ?></strong></p>
							<p>GST: <strong><?php echo esc_html($order->get_meta('billing_gst_number') ?: 'No GST Number'); ?></strong></p>
						</div>
					</div>

					<!-- Right column: Shipping and transport -->
					<div class="info-column">
						<!-- Shipping Info -->
						<div class="info-section">
							<h3>Shipping Information</h3>
							<p><?php echo nl2br($order->get_formatted_shipping_address()); ?></p>
							<p>GST: <strong><?php echo esc_html($order->get_meta('_shipping_gst') ?: 'No GST Number'); ?></strong></p>
						</div>
					</div>
				</div>

				<!-- Payment Summary -->
				<h2>Payment Summary</h2>
				<div class="info-section info-d-flex">
					<div class="info-section-bottom-left">
						<div class="termsandconditioncss">
							<h5>
								I hereby agree to the terms & conditions of BisonLife
							</h5>
							<p>
								<b>Payment Terms:</b> As per agreement
							</p>
							<p>
								<b>Taxes:</b> GST is charged as applicable under the Goods and Services Tax Act. 
							</p>
							<p>
								<b>Delivery:</b> The seller is not responsible for any delays caused due to unforeseen circumstances or third-party logistics.
							</p>
							<p>
								<b>Returns & Refunds:</b>Goods once sold will not be taken back or exchanged unless there is a manufacturing defect. Any claims must be made within 7 days of receipt.
							</p>
							<p>
								<b>Ownership of Goods: </b>Ownership of goods remains with the seller until full payment is received.
							</p>
							<p>
								<b>Cancellation Policy:</b> Orders once confirmed cannot be cancelled. Any exceptions are at the discretion of the seller.
							</p>
						</div>
					</div>
					<div class="info-section-bottom-right">
						<table class="order-summary">
							<tr>
								<td>Subtotal</td>
								<td><?php echo wc_price($order->get_subtotal()); ?></td>
							</tr>
							<tr>
								<td>Shipping & Handling</td>
								<td>As Per Actual</td>
							</tr>
							<?php if ($order->get_total_discount() > 0): ?>
							<tr>
								<td>Discount</td>
								<td class="discount">-<?php echo wc_price($order->get_total_discount()); ?></td>
							</tr>
							<?php endif; ?>
							<tr>
								<td>Estimated Tax</td>
								<td><?php echo wc_price($order->get_total_tax()); ?></td>
							</tr>
							<tr>
								<td><strong>Total</strong></td>
								<td><strong><?php echo wc_price($order->get_total()); ?></strong></td>
							</tr>
						</table>

					</div>
				</div>
			</div>

			<div class="footer">
				<p>If you have any questions regarding your order, please contact our customer service.</p>
				<p>&copy; <?php echo date("Y"); ?> Bison Life. All rights reserved.</p>
			</div>
		</div>
	</body>
	</html>
    <?php

    $message = ob_get_clean();
    $headers = ['Content-Type: text/html; charset=UTF-8'];

    $sent = wp_mail($to, $subject, $message, $headers);

    if ($sent) {
        error_log("✅ BisonLife email sent to $to for order $order_id");
    } else {
        error_log("❌ BisonLife email failed to $to for order $order_id");
    }
}



// 8. Send customized email on Order Completed

add_filter( 'woocommerce_email_enabled_customer_completed_order', '__return_false' );

add_action( 'woocommerce_order_status_completed', 'send_custom_bisonlife_order_completed_email', 20, 1 );

function send_custom_bisonlife_order_completed_email( $order_id ) {
    if ( ! $order_id ) {
        error_log("❌ No order ID found for completed email.");
        return;
    }

    $order = wc_get_order( $order_id );
    if ( ! $order ) {
        error_log("❌ No order object found for completed email (ID: $order_id)");
        return;
    }

    $to = $order->get_billing_email();
    $subject = 'Your BisonLife Order Has Been Completed';

    $order_date = $order->get_date_created() ? $order->get_date_created()->format('F j, Y') : '';
    $states = WC()->countries->states;
    $countries = WC()->countries->countries;

    ob_start();
    ?>
    <!DOCTYPE html>
	<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Bison Life - Order Confirmation</title>
		<style>
			/* Reset */
			body, table, td, p, a, li, blockquote {
				-webkit-text-size-adjust: 100%;
				-ms-text-size-adjust: 100%;
			}

			body {
				margin: 0;
				padding: 0;
				font-family: Arial, sans-serif;
				line-height: 1.6;
				color: #333333;
				background-color: #fff;
			}

			table {
				border-spacing: 0;
				border-collapse: collapse;
				mso-table-lspace: 0pt;
				mso-table-rspace: 0pt;
				width: 100%;
			}

			/* Main Container */
			.email-container {
				max-width: 98%;
				margin: 0 auto;
				background-color: #ffffff;
				box-shadow: 0 3px 10px rgba(0,0,0,0.1) #f7f7f7;
				border-radius: 8px;
				overflow: hidden;
			}

			/* Header */
			.header {
				background-color: #f2f2f2;
				color: #c1272d;
				padding: 20px;
				text-align: center;
				text-transform: uppercase;
			}

			.header img {
				max-width: 180px;
				height: auto;
				margin-bottom: 10px;
			}

			/* Content */
			.content {
				padding: 30px;
			}

			h1 {
				color: #0C4D6C;
				font-size: 24px;
				margin: 0 0 20px;
				text-align: center;
			}

			h2 {
				color: #c1272d;
				font-size: 20px;
				margin: 30px 0 15px;
				padding-bottom: 8px;
				border-bottom: 1px solid #e0e0e0;
			}

			/* Order Items Table */
			.order-items {
				width: 100%;
				margin-bottom: 30px;
				border: 1px solid #e0e0e0;
				border-radius: 4px;
				overflow: hidden;
			}

			.order-items th {
				background-color: #f2f2f2;
				padding: 12px 10px;
				text-align: left;
				font-weight: 600;
				color: #555;
			}

			.order-items td {
				padding: 12px 10px;
				border-top: 1px solid #e0e0e0;
				color: #444;
			}

			.order-items tr:nth-child(even) {
				background-color: #f9f9f9;
			}

			/* Info Sections */
			.info-section {
				margin-bottom: 25px;
				padding: 0px;
				background-color: #f9f9f9;
				border-radius: 5px;
				border: 1px solid #c1272d;

			}

			.info-section h3 {
				margin-top: 0;
				margin-bottom: 10px;
				color: #fff;
				font-size: 18px;
				padding: 8px 15px;
				background: #c1272d;
			}
			.info-section p{
				padding: 8px 15px;
				font-size: 15px;
				margin-top: 0px;
				margin-bottom: 0px;
			}

			.info-columns {
				display: flex;
				flex-wrap: wrap;
				 column-gap: 20px;

			}
			.info-d-flex-1 {
				display: flex;
				flex-wrap: wrap;
				column-gap: 15px;
			}
			.info-d-flex {
				display: flex;
				flex-wrap: wrap;
				column-gap: 10px;
			}

			.info-column {
				flex: 1;
				margin: 0px 5px 0px 5px;
			}

			/* Order Summary Table */
			.order-summary {
				width: 100%;
				border-collapse: separate;
				border-spacing: 0;
				margin-top: 15px;
			}

			.order-summary td {
				padding: 8px 12px;
				border-top: 1px solid #e0e0e0;
			}

			.order-summary tr:first-child td {
				border-top: none;
			}

			.order-summary tr:last-child td {
				border-top: 2px solid #e0e0e0;
				font-weight: bold;
				color: #c1272d;
				font-size: 18px;
			}

			.order-summary tr td:last-child {
				text-align: right;
			}

			/* Footer */
			.footer {
				background-color: #f2f2f2;
				padding: 20px;
				text-align: center;
				color: #666;
				font-size: 12px;
			}

			.footer p {
				margin: 0;
			}

			/* Utilities */
			.text-right {
				text-align: right;
			}

			.discount {
				color: #d14836;
			}

			.info-section-bottom-left{
				width: 50%;
				padding: 10px;
			}
			.info-section-bottom-left h5{
				font-size: 15px;
				font-weight: 600;
				padding: 3px 15px;
				text-transform: uppercase;
				margin: 10px 0px 10px 0px;
			}
			.info-section-bottom-left p{
				font-size: 14px;
				padding: 3px 15px;
			}
			.info-section-bottom-right{
				width: 50%;
				padding: 10px;
			}
			/* Mobile responsive */
			@media screen and (max-width: 600px) {
				.email-container {
					width: 100% !important;
					border-radius: 0;
				}

				.content {
					padding: 20px 15px;
				}

				.order-items {
					display: block;
					overflow-x: auto;
					white-space: nowrap;
				}

				.info-column {
					flex: 100%;
				}
			}
		</style>
	</head>
	<body>
		<div class="email-container">
			<div class="header">
				<!-- Logo can be added here -->
				<img src="https://bisonlife.in/dplogin/wp-content/uploads/2025/02/Bison-Life-Logo-with-Tagline-e1713533498174.png" alt="Bison Life Logo">
				<h1 style="margin-top: 10px;">Your order is completed.</h1>
			</div>

			<div class="content">

				<!-- Order Summary -->
				<div class="info-section">
					<h3>Order Summary</h3>
					<p>Order Date: <strong><?php echo esc_html($order_date); ?></strong></p>
					<p>Order Number: <strong>#<?php echo $order->get_order_number(); ?></strong></p>
					<?php
					$year = date('Y');
					$month = date('n');

					// If it's April (4) or later, we are in the next fiscal year
					if ($month >= 4) {
						$fy_start = substr($year, -2);
						$fy_end = substr($year + 1, -2);
					} else {
						$fy_start = substr($year - 1, -2);
						$fy_end = substr($year, -2);
					}

					$financial_year = $fy_start . '-' . $fy_end;
					?>
					<p>
						Purchase Order: <strong>PO/<?php echo $financial_year . '/' . $order->get_order_number(); ?></strong>
					</p>
					<p>
						Terms: <strong>Advance</strong>
					</p>
					
				</div>

				<!-- Order Items Table -->
				<h2>Order Details</h2>
				<table class="order-items">
					<thead>
						<tr>
							<th>Image</th>
							<th>Item</th>
							<th>Qty</th>
							<th>Price</th>
							<th>Discount</th>
							<th>Basic</th>
							<th>GST</th>
							<th>Total</th>
						</tr>
					</thead>
					<tbody>
					<?php
					foreach ( $order->get_items() as $item_id => $item ) {
						$product = $item->get_product();
						if ( ! $product ) continue;

						$image = wp_get_attachment_image( $product->get_image_id(), 'thumbnail' );
						$line_tax = $item->get_total_tax();
						$unit_price = $item->get_quantity() ? $item->get_subtotal() / $item->get_quantity() : 0;
						$line_subtotal = $item->get_subtotal();
						$discount = $item->get_subtotal() - $item->get_total();
						$discount_price = $unit_price - ($discount / max(1, $item->get_quantity()));
						$total_price = $item->get_total() + $line_tax;
						$quantity = $item->get_quantity();
						$product_id = $product->get_id();
						$unit_label = get_post_meta($product_id, 'unit_label', true) ?: 'Pair';

						// MOQ and case calculation
						$moq = intval(get_post_meta($product_id, 'minimum_order_quanity', true));
						if ($moq <= 0 && $product->is_type('variation')) {
							$moq = intval(get_post_meta($product->get_parent_id(), 'minimum_order_quanity', true));
						}
						$moq = $moq ?: 1;
						$cases_html = ($moq > 1 && $quantity >= $moq) ? ' (' . floor($quantity / $moq) . ' case' . (floor($quantity / $moq) > 1 ? 's' : '') . ')' : '';

						echo "<tr>
							<td>$image</td>
							<td>{$item->get_name()}</td>
							<td>{$quantity} {$unit_label}{$cases_html}</td>
							<td>" . wc_price($unit_price) . "</td>
							<td class='discount'>- " . wc_price($discount) . "</td>
							<td>" . wc_price($line_subtotal) . "</td>
							<td>" . wc_price($line_tax) . " (" . round(($line_tax / max(1, $item->get_total())) * 100, 2) . "%)</td>
							<td>" . wc_price($total_price) . "</td>
						</tr>";
					}
					?>
					</tbody>
				</table>

				<div class="info-columns info-d-flex-1">
					<!-- Left column: Info sections -->
					<div class="info-column">


						<!-- Billing Info -->
						<div class="info-section">
							<h3>Billing Information</h3>
							<p><?php echo nl2br($order->get_formatted_billing_address()); ?></p>
							<p>Phone: <strong><?php echo esc_html($order->get_billing_phone()); ?></strong></p>
							<p>Email: <strong><?php echo esc_html($order->get_billing_email()); ?></strong></p>
							<p>GST: <strong><?php echo esc_html($order->get_meta('billing_gst_number') ?: 'No GST Number'); ?></strong></p>
						</div>
					</div>

					<!-- Right column: Shipping and transport -->
					<div class="info-column">
						<!-- Shipping Info -->
						<div class="info-section">
							<h3>Shipping Information</h3>
							<p><?php echo nl2br($order->get_formatted_shipping_address()); ?></p>
							<p>GST: <strong><?php echo esc_html($order->get_meta('_shipping_gst') ?: 'No GST Number'); ?></strong></p>
						</div>
					</div>
				</div>

				<!-- Payment Summary -->
				<h2>Payment Summary</h2>
				<div class="info-section info-d-flex">
					<div class="info-section-bottom-left">
						<div class="termsandconditioncss">
							<h5>
								I hereby agree to the terms & conditions of BisonLife
							</h5>
							<p>
								<b>Payment Terms:</b> As per agreement
							</p>
							<p>
								<b>Taxes:</b> GST is charged as applicable under the Goods and Services Tax Act. 
							</p>
							<p>
								<b>Delivery:</b> The seller is not responsible for any delays caused due to unforeseen circumstances or third-party logistics.
							</p>
							<p>
								<b>Returns & Refunds:</b>Goods once sold will not be taken back or exchanged unless there is a manufacturing defect. Any claims must be made within 7 days of receipt.
							</p>
							<p>
								<b>Ownership of Goods: </b>Ownership of goods remains with the seller until full payment is received.
							</p>
							<p>
								<b>Cancellation Policy:</b> Orders once confirmed cannot be cancelled. Any exceptions are at the discretion of the seller.
							</p>
						</div>
					</div>
					<div class="info-section-bottom-right">
						<table class="order-summary">
							<tr>
								<td>Subtotal</td>
								<td><?php echo wc_price($order->get_subtotal()); ?></td>
							</tr>
							<tr>
								<td>Shipping & Handling</td>
								<td>As Per Actual</td>
							</tr>
							<?php if ($order->get_total_discount() > 0): ?>
							<tr>
								<td>Discount</td>
								<td class="discount">-<?php echo wc_price($order->get_total_discount()); ?></td>
							</tr>
							<?php endif; ?>
							<tr>
								<td>Estimated Tax</td>
								<td><?php echo wc_price($order->get_total_tax()); ?></td>
							</tr>
							<tr>
								<td><strong>Total</strong></td>
								<td><strong><?php echo wc_price($order->get_total()); ?></strong></td>
							</tr>
						</table>

					</div>
				</div>
			</div>

			<div class="footer">
				<p>If you have any questions regarding your order, please contact our customer service.</p>
				<p>&copy; <?php echo date("Y"); ?> Bison Life. All rights reserved.</p>
			</div>
		</div>
	</body>
	</html>
    <?php
    // ⬆️ Paste ends here

    $message = ob_get_clean();
    $headers = ['Content-Type: text/html; charset=UTF-8'];

    $sent = wp_mail($to, $subject, $message, $headers);

    if ($sent) {
        error_log("✅ Completed order email sent to $to (Order ID: $order_id)");
    } else {
        error_log("❌ Failed to send completed email to $to (Order ID: $order_id)");
    }
}


// Add shipping label in the order detail status dropdown
add_filter('wc_order_statuses', 'add_in_shipping_to_order_statuses');
function add_in_shipping_to_order_statuses($order_statuses) {
    $order_statuses['wc-in-shipping'] = 'In Shipping';
    return $order_statuses;
}

add_action('init', 'register_custom_order_status_in_shipping');
function register_custom_order_status_in_shipping() {
    register_post_status('wc-in-shipping', array(
        'label'                     => 'In Shipping',
        'public'                    => true,
        'exclude_from_search'       => false,
        'show_in_admin_all_list'    => true,
        'show_in_admin_status_list' => true,
        'label_count'               => _n_noop('In Shipping <span class="count">(%s)</span>', 'In Shipping <span class="count">(%s)</span>')
    ));
}

add_action('woocommerce_order_status_in-shipping', 'send_in_shipping_email_notification');

function send_in_shipping_email_notification($order_id) {
    if (!function_exists('wc_get_order')) return;

    $order = wc_get_order($order_id);
    if (!$order || $order->get_status() !== 'in-shipping') return;

    $to = $order->get_billing_email();
    $subject = 'Your Order is Now In Shipping – BisonLife';
    $headers = ['Content-Type: text/html; charset=UTF-8'];

    // Prepare meta fields
    $meta_fields = [
        'LR Copy' => ['key' => 'lr_copy', 'type' => 'file'],
        'POD Copy' => ['key' => 'pod_copy', 'type' => 'file'],
        'Shipping Cost Bangalore' => ['key' => 'shipping_cost_bangalore', 'type' => 'text'],
        'Shipping Tracking Link Bangalore' => ['key' => 'shipping_tracking_bangalore', 'type' => 'text'],
        'Shipping Cost Mumbai' => ['key' => 'shipping_cost_mumbai', 'type' => 'text'],
        'Shipping Tracking Link Mumbai' => ['key' => 'shipping_tracking_mumbai', 'type' => 'text'],
        'Shipping Cost Chennai' => ['key' => 'shipping_cost_chennai', 'type' => 'text'],
        'Shipping Tracking Link Chennai' => ['key' => 'shipping_tracking_chennai', 'type' => 'text'],
    ];

    $shipping_info_html = '';
    $attachments = [];

    $shipping_info_html .= '<h2>Shipping Details</h2><table border="1" cellspacing="0" cellpadding="8" style="border-collapse: collapse;">';
    $shipping_info_html .= '<thead><tr><th>Label</th><th>Value</th></tr></thead><tbody>';

    foreach ($meta_fields as $label => $field) {
        $value = $order->get_meta($field['key']);

        if ($field['type'] === 'file') {
            if (!empty($value) && file_exists(get_attached_file($value))) {
                $url = wp_get_attachment_url($value);
                $shipping_info_html .= "<tr><td>{$label}</td><td><a href='{$url}' target='_blank'>Download</a></td></tr>";
                $attachments[] = get_attached_file($value);
            } else {
                $shipping_info_html .= "<tr><td>{$label}</td><td>NA</td></tr>";
            }
        } else {
            $shipping_info_html .= "<tr><td>{$label}</td><td>" . (!empty($value) ? esc_html($value) : 'NA') . "</td></tr>";
        }
    }

    $shipping_info_html .= '</tbody></table>';

    // Email body
    ob_start();
    ?>
    
	<!DOCTYPE html>
	<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Bison Life - Order Shipped</title>
		<style>
			/* Reset */
			body, table, td, p, a, li, blockquote {
				-webkit-text-size-adjust: 100%;
				-ms-text-size-adjust: 100%;
			}

			body {
				margin: 0;
				padding: 0;
				font-family: Arial, sans-serif;
				line-height: 1.6;
				color: #333333;
				background-color: #fff;
			}

			table {
				border-spacing: 0;
				border-collapse: collapse;
				mso-table-lspace: 0pt;
				mso-table-rspace: 0pt;
				width: 100%;
			}

			/* Main Container */
			.email-container {
				max-width: 98%;
				margin: 0 auto;
				background-color: #ffffff;
				box-shadow: 0 3px 10px rgba(0,0,0,0.1) #f7f7f7;
				border-radius: 8px;
				overflow: hidden;
			}

			/* Header */
			.header {
				background-color: #f2f2f2;
				color: #c1272d;
				padding: 20px;
				text-align: center;
				text-transform: uppercase;
			}

			.header img {
				max-width: 180px;
				height: auto;
				margin-bottom: 10px;
			}

			/* Content */
			.content {
				padding: 30px;
			}

			h1 {
				color: #0C4D6C;
				font-size: 24px;
				margin: 0 0 20px;
				text-align: center;
			}

			h2 {
				color: #c1272d;
				font-size: 20px;
				margin: 30px 0 15px;
				padding-bottom: 8px;
				border-bottom: 1px solid #e0e0e0;
			}

			/* Order Items Table */
			.order-items {
				width: 100%;
				margin-bottom: 30px;
				border: 1px solid #e0e0e0;
				border-radius: 4px;
				overflow: hidden;
			}

			.order-items th {
				background-color: #f2f2f2;
				padding: 12px 10px;
				text-align: left;
				font-weight: 600;
				color: #555;
			}

			.order-items td {
				padding: 12px 10px;
				border-top: 1px solid #e0e0e0;
				color: #444;
			}

			.order-items tr:nth-child(even) {
				background-color: #f9f9f9;
			}

			/* Info Sections */
			.info-section {
				margin-bottom: 25px;
				padding: 0px;
				background-color: #f9f9f9;
				border-radius: 5px;
				border: 1px solid #c1272d;

			}

			.info-section h3 {
				margin-top: 0;
				margin-bottom: 10px;
				color: #fff;
				font-size: 18px;
				padding: 8px 15px;
				background: #c1272d;
			}
			.info-section p{
				padding: 8px 15px;
				font-size: 15px;
				margin-top: 0px;
				margin-bottom: 0px;
			}

			.info-columns {
				display: flex;
				flex-wrap: wrap;
				 column-gap: 20px;

			}
			.info-d-flex-1 {
				display: flex;
				flex-wrap: wrap;
				column-gap: 15px;
			}
			.info-d-flex {
				display: flex;
				flex-wrap: wrap;
				column-gap: 10px;
			}

			.info-column {
				flex: 1;
				margin: 0px 5px 0px 5px;
			}

			/* Order Summary Table */
			.order-summary {
				width: 100%;
				border-collapse: separate;
				border-spacing: 0;
				margin-top: 15px;
			}

			.order-summary td {
				padding: 8px 12px;
				border-top: 1px solid #e0e0e0;
			}

			.order-summary tr:first-child td {
				border-top: none;
			}

			.order-summary tr:last-child td {
				border-top: 2px solid #e0e0e0;
				font-weight: bold;
				color: #c1272d;
				font-size: 18px;
			}

			.order-summary tr td:last-child {
				text-align: right;
			}

			/* Footer */
			.footer {
				background-color: #f2f2f2;
				padding: 20px;
				text-align: center;
				color: #666;
				font-size: 12px;
			}

			.footer p {
				margin: 0;
			}

			/* Utilities */
			.text-right {
				text-align: right;
			}

			.discount {
				color: #d14836;
			}

			.info-section-bottom-left{
				width: 50%;
				padding: 10px;
			}
			.info-section-bottom-left h5{
				font-size: 15px;
				font-weight: 600;
				padding: 3px 15px;
				text-transform: uppercase;
				margin: 10px 0px 10px 0px;
			}
			.info-section-bottom-left p{
				font-size: 14px;
				padding: 3px 15px;
			}
			.info-section-bottom-right{
				width: 50%;
				padding: 10px;
			}
			/* Mobile responsive */
			@media screen and (max-width: 600px) {
				.email-container {
					width: 100% !important;
					border-radius: 0;
				}

				.content {
					padding: 20px 15px;
				}

				.order-items {
					display: block;
					overflow-x: auto;
					white-space: nowrap;
				}

				.info-column {
					flex: 100%;
				}
			}
		</style>
	</head>
	<body>
		<div class="email-container">
			<div class="header">
				<!-- Logo can be added here -->
				<img src="https://bisonlife.in/dplogin/wp-content/uploads/2025/02/Bison-Life-Logo-with-Tagline-e1713533498174.png" alt="Bison Life Logo">
				<h1 style="margin-top: 10px;">Your Order is Now In Shipping</h1>
			</div>

			<div class="content">

				<!-- Order Summary -->
				<div class="info-section">
					<h3>Order Summary</h3>
					<p>Order Date: <strong><?php echo esc_html($order_date); ?></strong></p>
					<p>Order Number: <strong>#<?php echo $order->get_order_number(); ?></strong></p>
					<?php
					$year = date('Y');
					$month = date('n');

					// If it's April (4) or later, we are in the next fiscal year
					if ($month >= 4) {
						$fy_start = substr($year, -2);
						$fy_end = substr($year + 1, -2);
					} else {
						$fy_start = substr($year - 1, -2);
						$fy_end = substr($year, -2);
					}

					$financial_year = $fy_start . '-' . $fy_end;
					?>
					<p>
						Purchase Order: <strong>PO/<?php echo $financial_year . '/' . $order->get_order_number(); ?></strong>
					</p>
					<p>
						Terms: <strong>Advance</strong>
					</p>
					
				</div>
				
				<div class="info-section">
					<h3>
						Shipping Information
					</h3>
					<?php echo $shipping_info_html; ?>
				</div>

				<!-- Order Items Table -->
				<h2>Order Details</h2>
				<table class="order-items">
					<thead>
						<tr>
							<th>Image</th>
							<th>Item</th>
							<th>Qty</th>
							<th>Price</th>
							<th>Discount</th>
							<th>Basic</th>
							<th>GST</th>
							<th>Total</th>
						</tr>
					</thead>
					<tbody>
					<?php
					foreach ( $order->get_items() as $item_id => $item ) {
						$product = $item->get_product();
						if ( ! $product ) continue;

						$image = wp_get_attachment_image( $product->get_image_id(), 'thumbnail' );
						$line_tax = $item->get_total_tax();
						$unit_price = $item->get_quantity() ? $item->get_subtotal() / $item->get_quantity() : 0;
						$line_subtotal = $item->get_subtotal();
						$discount = $item->get_subtotal() - $item->get_total();
						$discount_price = $unit_price - ($discount / max(1, $item->get_quantity()));
						$total_price = $item->get_total() + $line_tax;
						$quantity = $item->get_quantity();
						$product_id = $product->get_id();
						$unit_label = get_post_meta($product_id, 'unit_label', true) ?: 'Pair';

						// MOQ and case calculation
						$moq = intval(get_post_meta($product_id, 'minimum_order_quanity', true));
						if ($moq <= 0 && $product->is_type('variation')) {
							$moq = intval(get_post_meta($product->get_parent_id(), 'minimum_order_quanity', true));
						}
						$moq = $moq ?: 1;
						$cases_html = ($moq > 1 && $quantity >= $moq) ? ' (' . floor($quantity / $moq) . ' case' . (floor($quantity / $moq) > 1 ? 's' : '') . ')' : '';

						echo "<tr>
							<td>$image</td>
							<td>{$item->get_name()}</td>
							<td>{$quantity} {$unit_label}{$cases_html}</td>
							<td>" . wc_price($unit_price) . "</td>
							<td class='discount'>- " . wc_price($discount) . "</td>
							<td>" . wc_price($line_subtotal) . "</td>
							<td>" . wc_price($line_tax) . " (" . round(($line_tax / max(1, $item->get_total())) * 100, 2) . "%)</td>
							<td>" . wc_price($total_price) . "</td>
						</tr>";
					}
					?>
					</tbody>
				</table>

				<div class="info-columns info-d-flex-1">
					<!-- Left column: Info sections -->
					<div class="info-column">


						<!-- Billing Info -->
						<div class="info-section">
							<h3>Billing Information</h3>
							<p><?php echo nl2br($order->get_formatted_billing_address()); ?></p>
							<p>Phone: <strong><?php echo esc_html($order->get_billing_phone()); ?></strong></p>
							<p>Email: <strong><?php echo esc_html($order->get_billing_email()); ?></strong></p>
							<p>GST: <strong><?php echo esc_html($order->get_meta('billing_gst_number') ?: 'No GST Number'); ?></strong></p>
						</div>
					</div>

					<!-- Right column: Shipping and transport -->
					<div class="info-column">
						<!-- Shipping Info -->
						<div class="info-section">
							<h3>Shipping Information</h3>
							<p><?php echo nl2br($order->get_formatted_shipping_address()); ?></p>
							<p>GST: <strong><?php echo esc_html($order->get_meta('_shipping_gst') ?: 'No GST Number'); ?></strong></p>
						</div>
					</div>
				</div>

				<!-- Payment Summary -->
				<h2>Payment Summary</h2>
				<div class="info-section info-d-flex">
					<div class="info-section-bottom-left">
						<div class="termsandconditioncss">
							<h5>
								I hereby agree to the terms & conditions of BisonLife
							</h5>
							<p>
								<b>Payment Terms:</b> As per agreement
							</p>
							<p>
								<b>Taxes:</b> GST is charged as applicable under the Goods and Services Tax Act. 
							</p>
							<p>
								<b>Delivery:</b> The seller is not responsible for any delays caused due to unforeseen circumstances or third-party logistics.
							</p>
							<p>
								<b>Returns & Refunds:</b>Goods once sold will not be taken back or exchanged unless there is a manufacturing defect. Any claims must be made within 7 days of receipt.
							</p>
							<p>
								<b>Ownership of Goods: </b>Ownership of goods remains with the seller until full payment is received.
							</p>
							<p>
								<b>Cancellation Policy:</b> Orders once confirmed cannot be cancelled. Any exceptions are at the discretion of the seller.
							</p>
						</div>
					</div>
					<div class="info-section-bottom-right">
						<table class="order-summary">
							<tr>
								<td>Subtotal</td>
								<td><?php echo wc_price($order->get_subtotal()); ?></td>
							</tr>
							<tr>
								<td>Shipping & Handling</td>
								<td>As Per Actual</td>
							</tr>
							<?php if ($order->get_total_discount() > 0): ?>
							<tr>
								<td>Discount</td>
								<td class="discount">-<?php echo wc_price($order->get_total_discount()); ?></td>
							</tr>
							<?php endif; ?>
							<tr>
								<td>Estimated Tax</td>
								<td><?php echo wc_price($order->get_total_tax()); ?></td>
							</tr>
							<tr>
								<td><strong>Total</strong></td>
								<td><strong><?php echo wc_price($order->get_total()); ?></strong></td>
							</tr>
						</table>

					</div>
				</div>
			</div>

			<div class="footer">
				<p>If you have any questions regarding your order, please contact our customer service.</p>
				<p>&copy; <?php echo date("Y"); ?> Bison Life. All rights reserved.</p>
			</div>
		</div>
	</body>
	</html>
    <?php
    $message = ob_get_clean();

    $sent = wp_mail($to, $subject, $message, $headers, $attachments);

    if ($sent) {
        error_log("✅ Shipping email sent to {$to} for Order ID: {$order_id}");
    } else {
        error_log("❌ Failed to send shipping email to {$to} for Order ID: {$order_id}");
    }
}


