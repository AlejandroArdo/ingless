<?php
/**
 * Reusable and dynamic search form for the Telegram Directory.
 * This is the definitive search form handler.
 *
 * @package GeneratePress-Child
 *
 * It accepts an $args array with:
 * 'context'      => 'home' or 'taxonomy'.
 * 'title'        => The title to display above the form.
 * 'current_term' => The term object when in 'taxonomy' context.
 */

// Set default arguments
$defaults = [
    'context'      => 'home',
    'title'        => __( 'Buscar en el Directorio', 'generatepress-child' ),
    'current_term' => null,
];
$args = wp_parse_args( ( isset( $args ) && is_array( $args ) ) ? $args : [], $defaults );

?>

<div class="telegram-directory-search-form">
    
    <?php if ( ! empty( $args['title'] ) ) : ?>
        <h2 class="search-form-title"><?php echo esc_html( $args['title'] ); ?></h2>
    <?php endif; ?>

    <?php // =================================================================
          //  HOMEPAGE SEARCH FORM
          // ================================================================= ?>
    <?php if ( 'home' === $args['context'] ) : ?>
        <form role="search" method="get" id="dgt-home-search-form" class="search-form home-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
            <div class="search-group">
                <label for="dgt-home-search-term" class="screen-reader-text"><?php _e( 'Buscar grupos...', 'generatepress-child' ); ?></label>
                <input type="text" id="dgt-home-search-term" class="search-input" name="s" value="<?php echo get_search_query(); ?>" placeholder="<?php _e( 'Buscar grupos...', 'generatepress-child' ); ?>">
                <input type="hidden" name="post_type" value="telegram">
            </div>
            <div class="submit-group">
                <button type="submit" class="search-submit"><?php _e( 'Buscar', 'generatepress-child' ); ?></button>
            </div>
        </form>
    <?php endif; ?>


    <?php // =================================================================
          //  TAXONOMY ARCHIVE SEARCH FORM
          // ================================================================= ?>
    <?php if ( 'taxonomy' === $args['context'] && ! empty( $args['current_term'] ) ) :
        $current_term_obj = $args['current_term'];
        $taxonomy_obj = get_taxonomy( $current_term_obj->taxonomy );
        
        $taxonomy_slug = $taxonomy_obj->rewrite['slug'] ?? $current_term_obj->taxonomy;
        $taxonomy_name_singular = $taxonomy_obj->labels->singular_name;
        $taxonomy_name_plural = $taxonomy_obj->labels->name;
        $term_slug = $current_term_obj->slug;
        $term_name = $current_term_obj->name;
        $search_term = get_query_var('search_term');
    ?>
        <form role="search" method="get" id="taxonomy-combined-filter-form" class="search-form advanced-search" action="<?php echo esc_url( home_url( '/' ) ); ?>" onsubmit="return false;">
            <div class="filter-item search-item">
                <label for="taxonomy-search-term" class="screen-reader-text"><?php printf( esc_html__( 'Buscar en %s...', 'generatepress-child' ), $term_name ); ?></label>
                <input type="text" id="taxonomy-search-term" value="<?php echo esc_attr( $search_term ); ?>" placeholder="<?php printf( esc_html__( 'Buscar en %s...', 'generatepress-child' ), $term_name ); ?>">
            </div>

            <div class="filter-item dropdown-item">
                <label for="taxonomy-filter-dropdown" class="screen-reader-text"><?php printf( esc_html__( 'O filtrar por otra %s', 'generatepress-child' ), strtolower($taxonomy_name_singular) ); ?></label>
                <?php
                wp_dropdown_categories( array(
                    'show_option_none' => sprintf( esc_html__( 'Cambiar a otra %s...', 'generatepress-child' ), strtolower($taxonomy_name_singular) ),
                    'show_option_all'  => sprintf( esc_html__( 'Ver todos los Grupos (todas las %s)', 'generatepress-child' ), strtolower($taxonomy_name_plural) ),
                    'taxonomy'         => $current_term_obj->taxonomy,
                    'id'               => 'taxonomy-filter-dropdown',
                    'class'            => 'search-filter-select',
                    'hierarchical'     => true,
                    'value_field'      => 'slug',
                    'show_count'       => true,
                    'hide_empty'       => true,
                    'selected'         => $term_slug,
                    'orderby'          => 'name',
                    'name'             => '', // Set name to empty to prevent it from being submitted in fallback
                ) );
                ?>
            </div>
            
            <input type="hidden" id="current-taxonomy-slug-js" value="<?php echo esc_attr($taxonomy_slug); ?>">
            <input type="hidden" id="current-term-slug-js" value="<?php echo esc_attr($term_slug); ?>">
            <input type="hidden" id="post-type-archive-link-js" value="<?php echo esc_url(get_post_type_archive_link('telegram')); ?>">
            
            <div class="filter-item submit-item">
                <button type="submit" class="search-submit"><?php esc_html_e( 'Buscar', 'generatepress-child' ); ?></button>
            </div>
        </form>
    <?php endif; ?>
</div>
