<?php

if ( ! function_exists( 'rev' ) ) {
	function rev() {
		$labels = array(
			'name'               => 'Отзывы',
			'singular_name'      => 'Отзывы',
			'add_new'            => 'Добавить',
			'add_new_item'       => 'Добавить',
			'edit_item'          => 'Редактирование',
			'new_item'           => 'Новая запись',
			'view_item'          => 'Просмотреть',
			'search_items'       => 'Найти',
			'not_found'          => 'Ничего не найдено',
		);
		$args = array(
			'labels'              => $labels,
			'supports'            => array( 'title','editor','thumbnail'),
			'taxonomies'          => array(''),
			'public'              => true,
			'menu_position'       => 22,
			'menu_icon'           => 'dashicons-pressthis',
			'has_archive'         => true,
			'rewrite'             => array( 'slug' => 'otzyvy' )
		);
		register_post_type( 'rev', $args );
	}
	add_action( 'init', 'rev', 0 );
}