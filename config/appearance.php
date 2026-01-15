<?php
/**
 * Sat News V2 appearance settings.
 *
 * @package Sat News V2
 * @author  StudioPress
 * @license GPL-2.0-or-later
 * @link    https://www.studiopress.com/
 */

$sat_news_v2_default_colors = [
	'link'   => '#0073e5',
	'accent' => '#0073e5',
];

$sat_news_v2_link_color = get_theme_mod(
	'sat_news_v2_link_color',
	$sat_news_v2_default_colors['link']
);

$sat_news_v2_accent_color = get_theme_mod(
	'sat_news_v2_accent_color',
	$sat_news_v2_default_colors['accent']
);

$sat_news_v2_link_color_contrast   = sat_news_v2_color_contrast( $sat_news_v2_link_color );
$sat_news_v2_link_color_brightness = sat_news_v2_color_brightness( $sat_news_v2_link_color, 35 );

return [
	'fonts-url'            => 'https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,400i,600,700&display=swap',
	'content-width'        => 1062,
	'button-bg'            => $sat_news_v2_link_color,
	'button-color'         => $sat_news_v2_link_color_contrast,
	'button-outline-hover' => $sat_news_v2_link_color_brightness,
	'link-color'           => $sat_news_v2_link_color,
	'default-colors'       => $sat_news_v2_default_colors,
	'editor-color-palette' => [
		[
			'name'  => __( 'Custom color', 'sat-news-v2' ), // Called “Link Color” in the Customizer options. Renamed because “Link Color” implies it can only be used for links.
			'slug'  => 'theme-primary',
			'color' => $sat_news_v2_link_color,
		],
		[
			'name'  => __( 'Accent color', 'sat-news-v2' ),
			'slug'  => 'theme-secondary',
			'color' => $sat_news_v2_accent_color,
		],
	],
	'editor-font-sizes'    => [
		[
			'name' => __( 'Small', 'sat-news-v2' ),
			'size' => 12,
			'slug' => 'small',
		],
		[
			'name' => __( 'Normal', 'sat-news-v2' ),
			'size' => 18,
			'slug' => 'normal',
		],
		[
			'name' => __( 'Large', 'sat-news-v2' ),
			'size' => 20,
			'slug' => 'large',
		],
		[
			'name' => __( 'Larger', 'sat-news-v2' ),
			'size' => 24,
			'slug' => 'larger',
		],
	],
];
