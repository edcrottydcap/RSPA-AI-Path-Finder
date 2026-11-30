<?php
/**
 * Share image on hub pages (Settings → AI Path Finder → "Share image on hub pages").
 *
 * Off by default. When on, the listed pages get the social card image in their
 * link previews, but only if the page has no share image of its own:
 *
 * - With Yoast SEO, the image is handed to Yoast, which prints the tags. Yoast
 *   asks for extra images before it looks at the page's own, so the plugin
 *   checks the page itself and adds nothing when the page has a Yoast social
 *   image, a featured image, or an image in its content.
 * - Without Yoast, the plugin prints og:image and twitter:image itself.
 *
 * @package RSPA_AI_Path_Finder
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wpseo_add_opengraph_images', 'rspa_apf_share_yoast' );
add_action( 'wp_head', 'rspa_apf_share_head', 5 );

/**
 * Should this request get the share image?
 *
 * @return bool
 */
function rspa_apf_share_here() {
	if ( is_admin() || ! rspa_apf_setting( 'share_hub' ) || get_query_var( 'rspa_apf' ) ) {
		return false;
	}
	return rspa_apf_request_matches( rspa_apf_setting( 'share_pages' ) );
}

/**
 * Does the page being viewed have a share image of its own? Errs towards yes.
 *
 * @return bool
 */
function rspa_apf_page_has_own_image() {
	$id = get_queried_object_id();
	if ( ! $id ) {
		return false;
	}
	if ( has_post_thumbnail( $id ) ) {
		return true;
	}
	foreach ( array( '_yoast_wpseo_opengraph-image', '_yoast_wpseo_opengraph-image-id', '_yoast_wpseo_twitter-image', '_yoast_wpseo_twitter-image-id' ) as $key ) {
		if ( get_post_meta( $id, $key, true ) ) {
			return true;
		}
	}
	return false !== stripos( (string) get_post_field( 'post_content', $id ), '<img' );
}

/**
 * Yoast SEO: add the card when the page has no image of its own.
 *
 * @param object $images Yoast's image container.
 */
function rspa_apf_share_yoast( $images ) {
	if ( ! is_object( $images ) || ! method_exists( $images, 'has_images' ) || ! method_exists( $images, 'add_image_by_url' ) ) {
		return;
	}
	if ( $images->has_images() || ! rspa_apf_share_here() || rspa_apf_page_has_own_image() ) {
		return;
	}
	$images->add_image_by_url( rspa_apf_share_image_url() );
}

/**
 * No Yoast SEO: print the image tags ourselves.
 */
function rspa_apf_share_head() {
	if ( defined( 'WPSEO_VERSION' ) || ! rspa_apf_share_here() || rspa_apf_page_has_own_image() ) {
		return;
	}
	$url = esc_url( rspa_apf_share_image_url() );
	echo '<meta property="og:image" content="' . $url . '">' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	echo '<meta name="twitter:image" content="' . $url . '">' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
}
