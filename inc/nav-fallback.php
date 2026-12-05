<?php
/**
 * Fallback for the primary navigation when no menu is assigned.
 * Outputs hardcoded Bengali section links.
 *
 * @package Kornika
 */

function kornika_fallback_nav() {
	$items = array(
		array( 'url' => home_url( '/category/kobita' ),      'label' => 'কবিতা' ),
		array( 'url' => home_url( '/category/golpo' ),        'label' => 'গল্প' ),
		array( 'url' => home_url( '/category/prabandha' ),    'label' => 'প্রবন্ধ' ),
		array( 'url' => home_url( '/category/bhraman' ),      'label' => 'ভ্রমণ' ),
		array( 'url' => home_url( '/category/sankhya' ),      'label' => 'সংখ্যা' ),
		array( 'url' => home_url( '/category/dharabahik' ),   'label' => 'ধারাবাহিক' ),
		array( 'url' => home_url( '/category/khela' ),        'label' => 'খেলা' ),
		array( 'url' => home_url( '/category/pathaker-kalam'),'label' => 'পাঠকের কলম' ),
		array( 'url' => home_url( '/blog' ),                  'label' => 'সব বিভাগ' ),
	);

	echo '<ul>';
	foreach ( $items as $item ) {
		printf(
			'<li><a href="%s">%s</a></li>',
			esc_url( $item['url'] ),
			esc_html( $item['label'] )
		);
	}
	echo '</ul>';
}
