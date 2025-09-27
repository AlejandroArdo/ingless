<?php
/**
 * Custom logic for Search, Rewrite Rules, and Query Modifications.
 *
 * @package GeneratePress Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * 1. Force the main search to only look in the 'telegram' CPT.
 * Also handles taxonomy filters from search forms.
 */
function dgt_focus_search_on_telegram_cpt( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
        $query->set( 'post_type', 'telegram' );
        
        if ( isset( $_GET['tax_filtro'] ) && ! empty( $_GET['tax_filtro'] ) ) {
            $filtro = sanitize_text_field( $_GET['tax_filtro'] );
            if ( $filtro !== '0' ) {
                list( $taxonomy, $term_slug ) = explode('|', $filtro);
                if ( taxonomy_exists($taxonomy) && $term_slug ) {
                    $tax_query = $query->get('tax_query') ? $query->get('tax_query') : [];
                    $tax_query[] = array(
                        'taxonomy' => $taxonomy,
                        'field'    => 'slug',
                        'terms'    => $term_slug,
                    );
                    $query->set( 'tax_query', $tax_query );
                }
            }
        }
    }
}
add_action( 'pre_get_posts', 'dgt_focus_search_on_telegram_cpt' );

/**
 * 2. Include the 'telegram' CPT in tag archives, so groups appear
 * alongside regular posts when a user clicks a tag.
 */
function dgt_include_cpt_in_tag_archives( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_tag() ) {
        $query->set( 'post_type', array( 'post', 'telegram' ) );
    }
}
add_action( 'pre_get_posts', 'dgt_include_cpt_in_tag_archives' );

/**
 * 3. Modify taxonomy archive queries to allow searching within them
 * using a clean URL structure.
 */
function dgt_modify_taxonomy_archives_query( $query ) {
    if ( ! is_admin() && $query->is_main_query() ) {
        if ( $query->is_tax('tipos') || $query->is_tax('ciudad') || $query->is_tax('adultos') ) {
            $query->set( 'post_type', array( 'telegram' ) );
            
            $search_term = get_query_var('search_term');
            if ( ! empty( $search_term ) ) {
                $query->set( 's', urldecode( $search_term ) );
            }
        }
    }
}
add_action( 'pre_get_posts', 'dgt_modify_taxonomy_archives_query' );

/**
 * 4. Register the custom 'search_term' query variable.
 */
function dgt_add_custom_query_vars( $vars ) {
    $vars[] = 'search_term';
    return $vars;
}
add_filter( 'query_vars', 'dgt_add_custom_query_vars' );

/**
 * 5. Add rewrite rules for the clean search URLs.
 * e.g., /ciudad/madrid/buscar/futbol/
 */
function dgt_add_taxonomy_search_rewrite_rules() {
    // Rules for search (handles 'tipos', 'ciudad', 'adultos', and 'tag')
    add_rewrite_rule( '^(tipos|ciudad|adultos|tag)/([^/]+)/buscar/([^/]+)/?$', 'index.php?$matches[1]=$matches[2]&search_term=$matches[3]', 'top' );
    
    // Rules for search pagination
    add_rewrite_rule( '^(tipos|ciudad|adultos|tag)/([^/]+)/buscar/([^/]+)/page/([0-9]+)?/?$', 'index.php?$matches[1]=$matches[2]&search_term=$matches[3]&paged=$matches[4]', 'top' );
}
add_action( 'init', 'dgt_add_taxonomy_search_rewrite_rules' );