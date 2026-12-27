<?php
/**
 * Plugin Name: SHAHEEN GROUP Branding
 * Plugin URI: https://github.com/Y-R-00/SHAHEEN-GROUP-
 * Description: Official branding, logo and administration identity for SHAHEEN GROUP.
 * Version: 1.0.0
 * Author: SHAHEEN GROUP
 * License: GPL-2.0-or-later
 * Text Domain: shaheen-group-branding
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SHAHEEN_GROUP_BRANDING_URL', plugin_dir_url( __FILE__ ) );
define( 'SHAHEEN_GROUP_BRANDING_NAME', '𝐒𝐇𝐀𝐇𝐄𝐄𝐍 𝐆𝐑𝐎𝐔𝐏' );

/**
 * Set the site name when the plugin is activated.
 */
function shaheen_group_branding_activate() {
	update_option( 'blogname', SHAHEEN_GROUP_BRANDING_NAME );
}
register_activation_hook( __FILE__, 'shaheen_group_branding_activate' );

/**
 * Brand the WordPress login screen.
 */
function shaheen_group_branding_login_style() {
	$logo = SHAHEEN_GROUP_BRANDING_URL . 'assets/logo.jpg';
	?>
	<style>
		body.login {
			background: #f4f5f7;
		}
		.login h1 a {
			background-image: url('<?php echo esc_url( $logo ); ?>');
			background-position: center;
			background-size: contain;
			background-repeat: no-repeat;
			width: 220px;
			height: 220px;
			margin-bottom: 20px;
		}
		.login #backtoblog a,
		.login #nav a {
			color: #202938;
		}
		.login .button-primary {
			background: #17243b;
			border-color: #17243b;
		}
		.login .button-primary:hover {
			background: #263b5d;
			border-color: #263b5d;
		}
	</style>
	<?php
}
add_action( 'login_enqueue_scripts', 'shaheen_group_branding_login_style' );

function shaheen_group_branding_login_url() {
	return home_url( '/' );
}
add_filter( 'login_headerurl', 'shaheen_group_branding_login_url' );

function shaheen_group_branding_login_title() {
	return SHAHEEN_GROUP_BRANDING_NAME;
}
add_filter( 'login_headertext', 'shaheen_group_branding_login_title' );

/**
 * Customize the WordPress administration footer.
 */
function shaheen_group_branding_admin_footer() {
	echo esc_html( SHAHEEN_GROUP_BRANDING_NAME ) . ' | Powered by WordPress';
}
add_filter( 'admin_footer_text', 'shaheen_group_branding_admin_footer' );

/**
 * Add a branded dashboard widget.
 */
function shaheen_group_branding_dashboard_widget() {
	wp_add_dashboard_widget(
		'shaheen_group_branding_widget',
		SHAHEEN_GROUP_BRANDING_NAME,
		'shaheen_group_branding_dashboard_content'
	);
}
add_action( 'wp_dashboard_setup', 'shaheen_group_branding_dashboard_widget' );

function shaheen_group_branding_dashboard_content() {
	$logo = SHAHEEN_GROUP_BRANDING_URL . 'assets/logo.jpg';
	?>
	<div style="text-align:center;padding:15px">
		<img
			src="<?php echo esc_url( $logo ); ?>"
			alt="<?php echo esc_attr( SHAHEEN_GROUP_BRANDING_NAME ); ?>"
			style="max-width:150px;height:auto"
		>
		<h2><?php echo esc_html( SHAHEEN_GROUP_BRANDING_NAME ); ?></h2>
		<p>Welcome to your branded WordPress dashboard.</p>
	</div>
	<?php
}
