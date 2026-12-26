<?php
/**
 * Plugin Name: VPN Legacy URL Recovery
 * Description: Redirects verified legacy URLs and updates their links in affected published content.
 */

defined( 'ABSPATH' ) || exit;

function vpn_legacy_url_redirects(): array {
	return array(
		'/product-category/custom-packaging-boxes/custom-mailer-packaging-boxes/'         => '/products/corrugated-mailer-boxes/',
		'/product-category/custom-packaging-boxes/premium-chocolate-packaging-boxes/'    => '/products/chocolate-gift-boxes/',
		'/product-category/custom-packaging-boxes/premium-rigid-drawer-packaging-boxes/' => '/products/drawer-boxes/',
		'/product-category/custom-packaging-boxes/custom-retail-paper-bags/'             => '/products/paper-bags-with-logo/',
		'/contact-us/'                                                                   => '/contact/',
		'/product/custom-pharmaceutical-medicine-packaging-boxes/'                       => '/products/pharmaceutical-packaging-boxes/',
		'/products/custom-luxury-wine-bottle-packaging-box/'                              => '/product/custom-luxury-wine-bottle-packaging-box/',
		'/custom-paper-bags-with-logo-wholesale-guide/'                                   => '/custom-paper-bags-with-logo-wholesale/',
		'/danh-muc-san-pham/hop-giay-hop-cung/hop-giay-dung-trang-suc/'                    => '/products/jewelry-paper-boxes/',
		'/product/custom-corporate-gift-set-packaging-boxes/'                             => '/products/corporate-gift-packaging/',
		'/danh-muc-san-pham/tui-giay/'                                                    => '/products/paper-bags-with-logo/',
		'/product/custom-paper-tube-packaging/'                                          => '/products/paper-tube-packaging/',
		'/product/custom-red-paper-bags/'                                                 => '/product/custom-red-paper-shopping-bag/',
		'/danh-muc-san-pham/hop-giay-hop-cung/hop-giay-dung-ca-phe/'                       => '/products/tea-and-coffee-packaging-boxes/',
		'/en/paper-coffee-box/'                                                           => '/products/tea-and-coffee-packaging-boxes/',
		'/foil-stamping-and-embossing-for-paper-packaging/'                               => '/foil-stamping-and-embossing-on-paper-boxes/',
		'/en/paper-tea-box/'                                                              => '/products/tea-and-coffee-packaging-boxes/',
		'/en/paper-boxes-for-phones-and-accessories/'                                      => '/products/electronics-accessories-packaging/',
		'/en/paper-wine-box/'                                                             => '/products/wine-premium-drink-packaging/',
		'/en/paper-bags/'                                                                 => '/products/paper-bags-with-logo/',
		'/en/cosmetic-paper-box/'                                                         => '/products/cosmetic-paper-boxes/',
		'/en/gift-box/'                                                                   => '/products/gift-paper-boxes/',
		'/en/factory/'                                                                    => '/about/',
		'/en/category/blog/'                                                              => '/blog/',
	);
}

function vpn_legacy_url_path( string $path ): string {
	$home_path = rtrim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
	if ( $home_path !== '' && strpos( $path, $home_path . '/' ) === 0 ) {
		$path = substr( $path, strlen( $home_path ) );
	}

	return trailingslashit( $path );
}

function vpn_legacy_url_send_redirect(): void {
	$method = $_SERVER['REQUEST_METHOD'] ?? '';
	if ( ! in_array( $method, array( 'GET', 'HEAD' ), true ) ) {
		return;
	}

	$request = wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ) );
	if ( ! isset( $request['path'] ) || isset( $request['host'] ) ) {
		return;
	}
	$source = vpn_legacy_url_path( $request['path'] );
	$target = vpn_legacy_url_redirects()[ $source ] ?? '';
	if ( $target === '' ) {
		return;
	}

	$location = home_url( $target );
	if ( isset( $request['query'] ) && $request['query'] !== '' ) {
		$location .= '?' . $request['query'];
	}

	if ( wp_safe_redirect( $location, 301, 'VPN Legacy URL Recovery' ) ) {
		exit;
	}
}

// Run before the theme's general legacy product-category redirect at priority 2.
add_action( 'template_redirect', 'vpn_legacy_url_send_redirect', -1 );

function vpn_legacy_url_link_sources(): array {
	return array(
		'custom-burgundy-magnetic-perfume-gift-box-velvet-insert' => '/contact-us/',
		'custom-emerald-lid-base-rigid-gift-box'                  => '/contact-us/',
		'custom-navy-shoulder-neck-jewelry-box-velvet-insert'     => '/contact-us/',
		'custom-rigid-paperboard-magazine-file-holder-set'       => '/contact-us/',
		'types-of-cosmetic-packaging'                            => '/custom-paper-bags-with-logo-wholesale-guide/',
		'custom-blister-pack-medicine-box'                       => '/product/custom-pharmaceutical-medicine-packaging-boxes/',
		'custom-pharmaceutical-tube-box'                         => '/product/custom-pharmaceutical-medicine-packaging-boxes/',
		'cardboard-wine-cartons-materials-uses'                   => '/products/custom-luxury-wine-bottle-packaging-box/',
	);
}

function vpn_legacy_url_replace_content_links( string $html ): string {
	if ( ! is_singular( array( 'post', 'product' ) ) ) {
		return $html;
	}

	$post = get_post();
	if ( ! $post || (int) $post->ID !== get_queried_object_id() ) {
		return $html;
	}

	$source = vpn_legacy_url_link_sources()[ $post->post_name ] ?? '';
	if ( $source === '' ) {
		return $html;
	}

	$target = home_url( vpn_legacy_url_redirects()[ $source ] );
	$hosts = array( 'hopgiayvpn.com', 'www.hopgiayvpn.com', wp_parse_url( home_url(), PHP_URL_HOST ) );
	$processor = new WP_HTML_Tag_Processor( $html );
	while ( $processor->next_tag( 'A' ) ) {
		$href = $processor->get_attribute( 'href' );
		if ( ! is_string( $href ) || $href === '' ) {
			continue;
		}

		$url = wp_parse_url( $href );
		if ( ! isset( $url['path'] ) || strpos( $url['path'], '/' ) !== 0
			|| ( isset( $url['scheme'] ) && ! in_array( strtolower( $url['scheme'] ), array( 'http', 'https' ), true ) )
			|| ( isset( $url['host'] ) && ! in_array( strtolower( $url['host'] ), $hosts, true ) )
			|| vpn_legacy_url_path( $url['path'] ) !== $source ) {
			continue;
		}

		$replacement = $target;
		if ( isset( $url['query'] ) ) {
			$replacement .= '?' . $url['query'];
		}
		if ( isset( $url['fragment'] ) ) {
			$replacement .= '#' . $url['fragment'];
		}
		$processor->set_attribute( 'href', $replacement );
	}

	return $processor->get_updated_html();
}

add_filter( 'the_content', 'vpn_legacy_url_replace_content_links', 99 );
add_filter( 'woocommerce_short_description', 'vpn_legacy_url_replace_content_links', 99 );
