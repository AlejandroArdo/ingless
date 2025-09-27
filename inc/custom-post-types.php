<?php
// Función para registrar el Custom Post Type 'telegram'
function dgt_register_telegram_cpt() {
    $labels = array(
        'name'                  => _x( 'Grupos de Telegram', 'Post Type General Name', 'text_domain' ),
        'singular_name'         => _x( 'Grupo de Telegram', 'Post Type Singular Name', 'text_domain' ),
        'menu_name'             => __( 'Directorio Telegram', 'text_domain' ),
        'name_admin_bar'        => __( 'Grupo de Telegram', 'text_domain' ),
        'archives'              => __( 'Archivo de Grupos', 'text_domain' ),
        'attributes'            => __( 'Atributos del Grupo', 'text_domain' ),
        'parent_item_colon'     => __( 'Grupo Padre:', 'text_domain' ),
        'all_items'             => __( 'Todos los Grupos', 'text_domain' ),
        'add_new_item'          => __( 'Añadir Nuevo Grupo', 'text_domain' ),
        'add_new'               => __( 'Añadir Nuevo', 'text_domain' ),
        'new_item'              => __( 'Nuevo Grupo', 'text_domain' ),
        'edit_item'             => __( 'Editar Grupo', 'text_domain' ),
        'update_item'           => __( 'Actualizar Grupo', 'text_domain' ),
        'view_item'             => __( 'Ver Grupo', 'text_domain' ),
        'view_items'            => __( 'Ver Grupos', 'text_domain' ),
        'search_items'          => __( 'Buscar Grupo', 'text_domain' ),
        'not_found'             => __( 'No encontrado', 'text_domain' ),
        'not_found_in_trash'    => __( 'No encontrado en la papelera', 'text_domain' ),
        'featured_image'        => __( 'Imagen Destacada', 'text_domain' ),
        'set_featured_image'    => __( 'Establecer imagen destacada', 'text_domain' ),
        'remove_featured_image' => __( 'Eliminar imagen destacada', 'text_domain' ),
        'use_featured_image'    => __( 'Usar como imagen destacada', 'text_domain' ),
        'insert_into_item'      => __( 'Insertar en el grupo', 'text_domain' ),
        'uploaded_to_this_item' => __( 'Subido a este grupo', 'text_domain' ),
        'items_list'            => __( 'Lista de grupos', 'text_domain' ),
        'items_list_navigation' => __( 'Navegación de la lista de grupos', 'text_domain' ),
        'filter_items_list'     => __( 'Filtrar lista de grupos', 'text_domain' ),
    );
    $args = array(
        'label'                 => __( 'Grupo de Telegram', 'text_domain' ),
        'description'           => __( 'Directorio de Grupos de Telegram', 'text_domain' ),
        'labels'                => $labels,
        'supports' => array( 'title', 'editor', 'thumbnail', 'custom-fields', 'comments' ),
        'taxonomies'            => array( 'post_tag' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 5,
        'menu_icon'             => 'dashicons-telegram',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => 'telegram',
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'post',
        'rewrite'               => array('slug' => 'telegram'),
    );
    register_post_type( 'telegram', $args );
}
add_action( 'init', 'dgt_register_telegram_cpt', 0 );

// Función para registrar las taxonomías personalizadas
function dgt_register_taxonomies() {
    // Taxonomía 'tipos' (jerárquica)
    $labels_tipos = array(
        'name'              => _x( 'Tipos', 'taxonomy general name' ),
        'singular_name'     => _x( 'Tipo', 'taxonomy singular name' ),
        'search_items'      => __( 'Buscar Tipos' ),
        'all_items'         => __( 'Todos los Tipos' ),
        'parent_item'       => __( 'Tipo Padre' ),
        'parent_item_colon' => __( 'Tipo Padre:' ),
        'edit_item'         => __( 'Editar Tipo' ),
        'update_item'       => __( 'Actualizar Tipo' ),
        'add_new_item'      => __( 'Añadir Nuevo Tipo' ),
        'new_item_name'     => __( 'Nuevo Nombre de Tipo' ),
        'menu_name'         => __( 'Tipos' ),
    );
    
	$args_tipos = array(
    'hierarchical'      => true,
    'labels'            => $labels_tipos,
    'show_ui'           => true,
    'show_admin_column' => true,
    'query_var'         => true,
    'rewrite'           => array( 'slug' => 'tipos', 'hierarchical' => true ), // <-- ¡AQUÍ ESTÁ LA CORRECCIÓN!
);
	
	
    register_taxonomy( 'tipos', array( 'telegram' ), $args_tipos );

	
	
	
	
	
    // Taxonomía 'ciudad' (jerárquica)
    $labels_ciudad = array(
        'name'              => _x( 'Ciudades', 'taxonomy general name' ),
        'singular_name'     => _x( 'Ciudad', 'taxonomy singular name' ),
        'search_items'      => __( 'Buscar Ciudades' ),
        'all_items'         => __( 'Todas las Ciudades' ),
        'parent_item'       => __( 'Ciudad Padre' ),
        'parent_item_colon' => __( 'Ciudad Padre:' ),
        'edit_item'         => __( 'Editar Ciudad' ),
        'update_item'       => __( 'Actualizar Ciudad' ),
        'add_new_item'      => __( 'Añadir Nueva Ciudad' ),
        'new_item_name'     => __( 'Nuevo Nombre de Ciudad' ),
        'menu_name'         => __( 'Ciudades' ),
    );
    $args_ciudad = array(
        'hierarchical'      => true,
        'labels'            => $labels_ciudad,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'ciudad', 'hierarchical' => true ),
		
		
    );
    register_taxonomy( 'ciudad', array( 'telegram' ), $args_ciudad );

    // Taxonomía 'adultos' (no jerárquica)
    $labels_adultos = array(
        'name'                       => _x( 'Contenido para Adultos', 'taxonomy general name' ),
        'singular_name'              => _x( 'Contenido para Adultos', 'taxonomy singular name' ),
        'search_items'               => __( 'Buscar' ),
        'popular_items'              => __( 'Populares' ),
        'all_items'                  => __( 'Todos' ),
        'parent_item'                => null,
        'parent_item_colon'          => null,
        'edit_item'                  => __( 'Editar' ),
        'update_item'                => __( 'Actualizar' ),
        'add_new_item'               => __( 'Añadir Nuevo' ),
        'new_item_name'              => __( 'Nuevo' ),
        'separate_items_with_commas' => __( 'Separar con comas' ),
        'add_or_remove_items'        => __( 'Añadir o eliminar' ),
        'choose_from_most_used'      => __( 'Elegir de los más usados' ),
        'not_found'                  => __( 'No encontrado' ),
        'menu_name'                  => __( 'Contenido Adultos' ),
    );
	$args_adultos = array(
    'hierarchical'        => true, // <-- CAMBIO 1: Habilitar jerarquía en el panel
    'labels'              => $labels_adultos,
    'show_ui'             => true,
    'show_admin_column' => true,
    'query_var'         => true,
    'rewrite'             => array( 'slug' => 'adultos', 'hierarchical' => true ), // <-- CAMBIO 2: Habilitar jerarquía en las URLs
);
	
    
    register_taxonomy( 'adultos', array( 'telegram' ), $args_adultos );
}
add_action( 'init', 'dgt_register_taxonomies', 0 );
?>