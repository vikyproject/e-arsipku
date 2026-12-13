<?php
/**
 * Menu Items
 * All Project Menu
 * @category  Menu List
 */

class Menu{
	
	
			public static $navbarsideleft = array(
		array(
			'path' => 'home', 
			'label' => 'Home', 
			'icon' => ''
		),
		
		array(
			'path' => '/', 
			'label' => 'Menu utama', 
			'icon' => '','submenu' => array(
		array(
			'path' => 'docs', 
			'label' => 'Docs', 
			'icon' => '<i class="fa fa-file-o "></i>'
		),
		
		array(
			'path' => 'jenis_docs', 
			'label' => 'Jenis Docs', 
			'icon' => '<i class="fa fa-file-text "></i>'
		),
		
		array(
			'path' => 'user', 
			'label' => 'user', 
			'icon' => '<i class="fa fa-user "></i>'
		)
	)
		)
	);
		
	
	
			public static $username = array(
		array(
			"value" => "Administrator", 
			"label" => "Administrator", 
		),
		array(
			"value" => "user", 
			"label" => "user", 
		),);
		
}