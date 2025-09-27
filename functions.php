<?php
add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
});

// Cargar el archivo que registra nuestros Tipos de Post y Taxonomías
require_once get_stylesheet_directory() . '/inc/custom-post-types.php';

// Cargar archivos de widgets personalizados
require_once get_stylesheet_directory() . '/inc/class-dgt-recent-groups-widget.php';





// Función para modificar la consulta principal en el archivo de 'telegram' para los filtros
function dgt_pre_get_posts_telegram_filter( $query ) {
    // La nueva condición se asegura de que esto solo se ejecute en las páginas de archivo del CPT o de sus taxonomías personalizadas.
    if ( ! is_admin() && $query->is_main_query() && ( is_post_type_archive( 'telegram' ) || is_tax( array( 'ciudad', 'tipos', 'adultos' ) ) ) ) {
        // Asegurarnos de que la consulta principal solo busque en nuestro CPT 'telegram'
        $query->set('post_type', 'telegram');

        $tax_query = array();
        if ( isset( $_GET['ciudad'] ) && ! empty( $_GET['ciudad'] ) ) {
            $tax_query[] = array( 'taxonomy' => 'ciudad', 'field' => 'slug', 'terms' => sanitize_text_field( $_GET['ciudad'] ) );
        }
        if ( isset( $_GET['tipos'] ) && ! empty( $_GET['tipos'] ) ) {
            $tax_query[] = array( 'taxonomy' => 'tipos', 'field' => 'slug', 'terms' => sanitize_text_field( $_GET['tipos'] ) );
        }
        if ( count( $tax_query ) > 0 ) {
            $query->set( 'tax_query', $tax_query );
        }
    }
}
add_action( 'pre_get_posts', 'dgt_pre_get_posts_telegram_filter' );

// Función para excluir los grupos destacados de la consulta principal del archivo
function dgt_exclude_featured_from_archive( $query ) {
    // La nueva condición se asegura de que esto solo se ejecute en las páginas de archivo correctas.
    if ( ! is_admin() && $query->is_main_query() && ( is_post_type_archive( 'telegram' ) || is_tax( array( 'ciudad', 'tipos', 'adultos' ) ) || is_tag() ) ) {
        // Asegurarnos de que la consulta principal solo busque en nuestro CPT 'telegram'
        $query->set('post_type', 'telegram');
        
        $featured_ids = get_posts( array(
            'post_type' => 'telegram', 'posts_per_page' => -1, 'meta_key' => 'grupo_destacado', 'meta_value' => '1', 'fields' => 'ids',
        ) );
        if ( ! empty( $featured_ids ) ) {
            $query->set( 'post__not_in', $featured_ids );
        }
    }
}
add_action( 'pre_get_posts', 'dgt_exclude_featured_from_archive' );










/**
 * Añade opciones al Personalizador de WordPress.
 */
function dgt_customize_register( $wp_customize ) {
    $wp_customize->add_section( 'dgt_homepage_settings', array(
        'title' => __( 'Configuración de la Portada', 'generatepress-child' ), 'priority' => 30,
    ) );
    $wp_customize->add_setting( 'featured_post_count', array(
        'default' => 6, 'sanitize_callback' => 'absint',
    ) );
    $wp_customize->add_control( 'featured_post_count', array(
        'label' => __( 'Número de Grupos Destacados', 'generatepress-child' ),
        'description' => __( 'Elige cuántos grupos destacados mostrar en la portada.', 'generatepress-child' ),
        'section' => 'dgt_homepage_settings', 'type' => 'number',
        'input_attrs' => array( 'min' => 1, 'max' => 24, 'step' => 1 ),
    ) );
}
add_action( 'customize_register', 'dgt_customize_register' );

/**
 * Registrar zonas de widgets.
 */
function dgt_widgets_init() {
    register_sidebar( array(
        'name'          => __( 'Barra Lateral de Grupo Individual', 'generatepress-child' ),
        'id'            => 'sidebar-single-group',
        'description'   => __( 'Añade widgets aquí para que aparezcan en la página de un solo grupo.', 'generatepress-child' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );

    // Registrar nuestro nuevo widget de grupos recientes
    register_widget( 'DGT_Recent_Groups_Widget' );
}
add_action( 'widgets_init', 'dgt_widgets_init' );

/**
 * Lógica para URLs de búsqueda personalizadas.
 */
// 1. Registrar las variables personalizadas que usaremos en las URLs.
function dgt_add_custom_query_vars( $vars ) {
    $vars[] = 'search_term'; // Para búsquedas dentro de una taxonomía: /tax/term/buscar/palabra
    $vars[] = 'search_keyword'; // Para búsquedas generales: /buscar/palabra
    return $vars;
}
add_filter( 'query_vars', 'dgt_add_custom_query_vars' );

// 2. Añadir las reglas de reescritura para que WordPress entienda las URLs bonitas.
function dgt_add_search_rewrite_rules() {
    // Regla para búsquedas generales desde el home
    add_rewrite_rule( '^buscar/([^/]+)/page/([0-9]+)?/?$', 'index.php?search_keyword=$matches[1]&paged=$matches[2]', 'top' );
    add_rewrite_rule( '^buscar/([^/]+)/?$', 'index.php?search_keyword=$matches[1]', 'top' );

    // Reglas para búsquedas dentro de una taxonomía
    add_rewrite_rule( '^tipos/([^/]+)/buscar/([^/]+)/?$', 'index.php?tipos=$matches[1]&search_term=$matches[2]', 'top' );
    add_rewrite_rule( '^ciudad/([^/]+)/buscar/([^/]+)/?$', 'index.php?ciudad=$matches[1]&search_term=$matches[2]', 'top' );
    add_rewrite_rule( '^adultos/([^/]+)/buscar/([^/]+)/?$', 'index.php?adultos=$matches[1]&search_term=$matches[2]', 'top' );
    add_rewrite_rule( '^tag/([^/]+)/buscar/([^/]+)/?$', 'index.php?tag=$matches[1]&search_term=$matches[2]', 'top' );

    // Reglas para la paginación de las URLs de búsqueda de taxonomía
    add_rewrite_rule( '^tipos/([^/]+)/buscar/([^/]+)/page/([0-9]+)?/?$', 'index.php?tipos=$matches[1]&search_term=$matches[2]&paged=$matches[3]', 'top' );
    add_rewrite_rule( '^ciudad/([^/]+)/buscar/([^/]+)/page/([0-9]+)?/?$', 'index.php?ciudad=$matches[1]&search_term=$matches[2]&paged=$matches[3]', 'top' );
    add_rewrite_rule( '^adultos/([^/]+)/buscar/([^/]+)/page/([0-9]+)?/?$', 'index.php?adultos=$matches[1]&search_term=$matches[2]&paged=$matches[3]', 'top' );
    add_rewrite_rule( '^tag/([^/]+)/buscar/([^/]+)/page/([0-9]+)?/?$', 'index.php?tag=$matches[1]&search_term=$matches[2]&paged=$matches[3]', 'top' );
}
add_action( 'init', 'dgt_add_search_rewrite_rules' );

// 3. Lógica Unificada para Búsquedas
// Procesa las variables de consulta de nuestras URLs amigables y las convierte en búsquedas estándar de WP.
function dgt_unified_search_query( $query ) {
    if ( is_admin() || ! $query->is_main_query() ) {
        return;
    }

    // Parte 1: Maneja la búsqueda general con URL amigable (/buscar/...)
    $search_keyword = get_query_var( 'search_keyword' );
    if ( ! empty( $search_keyword ) ) {
        $query->set( 's', urldecode( $search_keyword ) );
        $query->set( 'post_type', 'telegram' ); // Asegurarse de buscar solo en nuestro CPT
    }

    // Parte 2: Maneja la búsqueda dentro de una taxonomía (/tax/term/buscar/...)
    $search_term = get_query_var( 'search_term' );
    if ( ! empty( $search_term ) ) {
        $query->set( 's', urldecode( $search_term ) );
    }

    // Parte 3: Maneja los filtros de taxonomía de la búsqueda de la página de inicio (cuando se usa la URL con ?s=...)
    if ( $query->is_search() && isset( $_GET['post_type'] ) && $_GET['post_type'] == 'telegram' ) {
        $tax_query = $query->get( 'tax_query', array() );
        if ( empty( $tax_query ) ) {
            $tax_query = array( 'relation' => 'AND' );
        }

        // Añadir filtro por taxonomía 'tipos'
        if ( ! empty( $_GET['tipos'] ) ) {
            $tax_query[] = array(
                'taxonomy' => 'tipos',
                'field'    => 'slug',
                'terms'    => sanitize_text_field( $_GET['tipos'] ),
            );
        }

        // Añadir filtro por taxonomía 'ciudad'
        if ( ! empty( $_GET['ciudad'] ) ) {
            $tax_query[] = array(
                'taxonomy' => 'ciudad',
                'field'    => 'slug',
                'terms'    => sanitize_text_field( $_GET['ciudad'] ),
            );
        }

        if ( count( $tax_query ) > 1 ) {
            $query->set( 'tax_query', $tax_query );
        }
    }
}
add_action( 'pre_get_posts', 'dgt_unified_search_query' );


// 4. Limpiar las reglas de reescritura cuando el tema se activa.
function dgt_theme_activation_rewrite_flush() {
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'dgt_theme_activation_rewrite_flush' );

/**
 * Enqueue scripts and styles.
 */
function dgt_enqueue_search_script() {
    // Only load this script on the pages where the search forms are actually used.
    if ( is_page_template( 'template-directorio.php' ) || is_tax( 'tipos' ) || is_tax( 'ciudad' ) || is_tax( 'adultos' ) || is_tag() || is_post_type_archive( 'telegram' ) ) {
        
        // Enqueue the search script
        wp_enqueue_script( 
            'dgt-search-js', // Handle
            get_stylesheet_directory_uri() . '/assets/js/dgt-search.js', // Path
            array( 'jquery', 'jquery-ui-autocomplete' ), // Dependencies
            '1.0.0', // Version
            true // Load in footer
        );

        // Pass PHP variables to the script
        wp_localize_script(
            'dgt-search-js', // The handle of the script to attach to
            'dgtSearchParams', // The name of the JavaScript object
            array(
                'home_url'     => home_url( '/' ),
                'archive_link' => get_post_type_archive_link( 'telegram' ),
                'ajax_url'     => admin_url( 'admin-ajax.php' ),
                'nonce'        => wp_create_nonce( 'dgt_autocomplete_nonce' ),
            )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'dgt_enqueue_search_script' );

/**
 * Enqueue scripts for single post page.
 */
function dgt_enqueue_single_script() {
    if ( is_singular( 'telegram' ) ) {
        wp_enqueue_script(
            'dgt-single-js',
            get_stylesheet_directory_uri() . '/assets/js/dgt-single.js',
            array(), // no dependencies
            '1.0.0',
            true // load in footer
        );
    }
}
add_action( 'wp_enqueue_scripts', 'dgt_enqueue_single_script' );

/**
 * AJAX handler for autocomplete search suggestions.
 */
function dgt_autocomplete_search_handler() {
    // Verify the nonce we created in dgt_enqueue_search_script
    check_ajax_referer( 'dgt_autocomplete_nonce', 'nonce' );

    if ( ! isset( $_REQUEST['term'] ) ) {
        wp_die();
    }

    $search_term = sanitize_text_field( $_REQUEST['term'] );

    $query_args = array(
        'post_type'      => 'telegram',
        'post_status'    => 'publish',
        'posts_per_page' => 10,
        's'              => $search_term,
    );

    $query = new WP_Query( $query_args );

    $suggestions = array();
    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $suggestions[] = array(
                'label' => get_the_title(),
                'value' => get_the_permalink(),
            );
        }
    }
    wp_reset_postdata();

    wp_send_json( $suggestions );
}
add_action( 'wp_ajax_nopriv_dgt_autocomplete_search', 'dgt_autocomplete_search_handler' );
add_action( 'wp_ajax_dgt_autocomplete_search', 'dgt_autocomplete_search_handler' );

/**
 * Functions for Post View Counter.
 */
// Function to set/update post views
function dgt_set_post_views( $postID ) {
    $count_key = 'post_views_count';
    $count = get_post_meta( $postID, $count_key, true );

    if ( $count === '' ) {
        // Meta key doesn't exist, so this is the first view.
        // Set count to 1 and add the meta key.
        $count = 1;
        add_post_meta( $postID, $count_key, $count );
    } else {
        // Meta key exists, increment it.
        $count = (int)$count + 1;
        update_post_meta( $postID, $count_key, $count );
    }
}

// Function to retrieve post views
function dgt_get_post_views( $postID ){
    $count_key = 'post_views_count';
    $count = get_post_meta( $postID, $count_key, true );

    if ( $count === '' ) {
        // If for some reason the meta doesn't exist, return 0.
        return '0 Vistas';
    }
    // Append "Vistas" or "Vista" based on the count.
    $label = ( $count == 1 ) ? ' Vista' : ' Vistas';
    return number_format_i18n( (int)$count ) . $label;
}






function fg_sanitize_and_set_tags_on_submit( $post_id, $post, $update ) {
    // Solo queremos ejecutar esto para el tipo de post 'grupo' y cuando se envía desde nuestro formulario.
    if ( 'grupo' !== $post->post_type || ! isset( $_POST['fg_tags'] ) ) {
        return;
    }

    // No ejecutar en autoguardados o revisiones para evitar problemas.
    if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) ) {
        return;
    }

    // Obtener las etiquetas tal como las envió el usuario.
    $raw_tags = sanitize_text_field( $_POST['fg_tags'] );

    if ( ! empty( $raw_tags ) ) {
        // 1. Quitar todos los símbolos de #.
        $cleaned_tags = str_replace( '#', '', $raw_tags );

        // 2. Reemplazar uno o más espacios, saltos de línea o tabulaciones por una sola coma.
        $cleaned_tags = preg_replace( '/\s+/', ',', $cleaned_tags );

        // 3. Quitar comas sobrantes al principio, al final o si hay varias juntas.
        $cleaned_tags = trim( $cleaned_tags, ',' );
        $cleaned_tags = preg_replace( '/,,+/', ',', $cleaned_tags );

        // En este punto, 'amor, dolor, piedad' y '#amor #dolor #piedad'
        // se habrán convertido en 'amor,dolor,piedad'.

        // 4. Asignar las etiquetas al post. El 'false' reemplaza las etiquetas anteriores.
        wp_set_post_tags( $post_id, $cleaned_tags, false );
    }
}
// Enganchamos nuestra función al momento en que se guarda un post del tipo 'grupo'.
add_action( 'save_post_grupo', 'fg_sanitize_and_set_tags_on_submit', 10, 3 );



/*
============================================================
== FUNCIÓN: Añadir País Automáticamente al Elegir Ciudad ==
============================================================
*/
function fg_add_parent_location_terms( $post_id, $post, $update ) {
    // Solo para nuestro tipo de post 'grupo'
    if ( 'grupo' !== $post->post_type ) {
        return;
    }

    // Obtenemos las ubicaciones que se han asignado
    $terms = wp_get_post_terms( $post_id, 'ubicacion' );

    if ( !empty( $terms ) && !is_wp_error( $terms ) ) {
        $parent_ids_to_add = array();

        // Buscamos los padres de cada ubicación
        foreach ( $terms as $term ) {
            if ( $term->parent != 0 ) {
                $parent_ids_to_add[] = $term->parent;
            }
        }

        // Si encontramos países para añadir, los añadimos
        if ( !empty( $parent_ids_to_add ) ) {
            $parent_ids_to_add = array_unique( $parent_ids_to_add );
            // El 'true' al final es importante: añade estos términos sin borrar los existentes.
            wp_set_post_terms( $post_id, $parent_ids_to_add, 'ubicacion', true );
        }
    }
}
// Añadimos nuestra función al proceso de guardado de posts
add_action( 'save_post_grupo', 'fg_add_parent_location_terms', 20, 3 );



/*
============================================================
== SHORTCODE FINAL: Listar Términos de Taxonomía ==
============================================================
*/
function dgt_listar_taxonomia_shortcode( $atts ) {
    $a = shortcode_atts( array(
        'tax' => 'tipos',
    ), $atts );

    $taxonomy = sanitize_key( $a['tax'] );

    // 1. Obtenemos solo los términos padre (los que no tienen padre)
    $parent_terms = get_terms( array(
        'taxonomy'   => $taxonomy,
        'hide_empty' => false,
        'parent'     => 0,
    ) );

    if ( empty( $parent_terms ) || is_wp_error( $parent_terms ) ) {
        // Si no hay padres, puede que sea una taxonomía no jerárquica. Mostrarlos todos.
        $all_terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false ) );
        if ( empty( $all_terms ) || is_wp_error( $all_terms ) ) {
            return '<p>No se encontraron términos.</p>';
        }
        $parent_terms = $all_terms;
    }

    $output = '<div class="taxonomy-list-full-page hierarchical"><ul>';

    // 2. Recorremos cada término padre
    foreach ( $parent_terms as $parent_term ) {
        // Si la taxonomía no es jerárquica, get_terms con parent=0 puede devolver todos los términos.
        // Nos aseguramos de procesar solo los que realmente no tienen padre.
        if( $parent_term->parent != 0 ) continue;

        $output .= '<li><a href="' . esc_url( get_term_link( $parent_term ) ) . '">Grupos de Telegram de ' . esc_html( $parent_term->name ) . ' (' . esc_html( $parent_term->count ) . ')</a>';

        // 3. Buscamos los hijos de este término padre
        $child_terms = get_terms( array(
            'taxonomy'   => $taxonomy,
            'hide_empty' => false,
            'parent'     => $parent_term->term_id,
        ) );

        // Si tiene hijos, creamos una lista anidada para ellos
        if ( ! empty( $child_terms ) ) {
            $output .= '<ul class="children">';
            foreach ( $child_terms as $child_term ) {
                $output .= '<li><a href="' . esc_url( get_term_link( $child_term ) ) . '">Grupos de Telegram de ' . esc_html( $child_term->name ) . ' (' . esc_html( $child_term->count ) . ')</a></li>';
            }
            $output .= '</ul>';
        }
        $output .= '</li>';
    }
    $output .= '</ul></div>';

    return $output;
}
add_shortcode( 'listar_taxonomia', 'dgt_listar_taxonomia_shortcode' );






function dgt_custom_archive_titles( $title ) {
    if ( is_tax('ciudad') ) {
        // Para la taxonomía 'ciudad'
        $title = 'Grupos de Telegram de ' . single_term_title( '', false );
    } elseif ( is_tax('tipos') ) {
        // Para la taxonomía 'tipos'
        $title = 'Grupos de Telegram sobre ' . single_term_title( '', false );
    } elseif ( is_tax('adultos') ) {
        // Para la taxonomía 'adultos'
        $title = 'Grupos de Telegram para Adultos: ' . single_term_title( '', false );
    } elseif ( is_tag() ) {
        // Para las etiquetas (tags)
        $title = 'Grupos de Telegram con la etiqueta #' . single_tag_title( '', false );
    }

    return $title;
}
add_filter( 'get_the_archive_title', 'dgt_custom_archive_titles' );





/*
============================================================
== FUNCIÓN: Mostrar imagen destacada con fallbacks ==
============================================================
*/
function dgt_the_post_thumbnail_with_fallback( $size = 'post-thumbnail', $attr = '' ) {
    if ( has_post_thumbnail() ) {
        the_post_thumbnail( $size, $attr );
    } else {
        $post_id = get_the_ID();
        $placeholder_url_tipos = 'http://centrocoste.es/wp-content/uploads/2025/09/t.png';
        $placeholder_url_adultos = 'http://centrocoste.es/wp-content/uploads/2025/09/a.png';
        $placeholder_url_generic = $placeholder_url_tipos; // Usamos la de tipos como genérica

        $final_url = $placeholder_url_generic;

        if ( has_term( '', 'adultos', $post_id ) ) {
            $final_url = $placeholder_url_adultos;
        } elseif ( has_term( '', 'tipos', $post_id ) ) {
            $final_url = $placeholder_url_tipos;
        }

        // Construir los atributos del tag <img>
        $attributes = 'src="' . esc_url( $final_url ) . '" alt="' . esc_attr( get_the_title() ) . '"';
        if ( is_array($attr) ) {
            foreach ( $attr as $name => $value ) {
                $attributes .= " $name=" . '"' . esc_attr( $value ) . '"';
            }
        } elseif ( !empty($attr) ) {
            $attributes .= ' class="' . esc_attr($attr) . '"';
        }

        echo '<img ' . $attributes . ' />';
    }
}






add_filter('wp_insert_post_data', function($data, $postarr) {
    if ($data['post_type'] === 'post') {
        $exists = get_page_by_title($data['post_title'], OBJECT, 'post');
        if ($exists && $exists->ID != $postarr['ID']) {
            // Evita duplicado: no guarda el nuevo
            $data['post_status'] = 'draft'; 
            $data['post_title'] .= ' (duplicado bloqueado)';
        }
    }
    return $data;
}, 10, 2);








?>