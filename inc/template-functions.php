<?php
/**
 * Reusable template functions for the theme.
 *
 * @package GeneratePress Child
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

/**
 * Displays a combined search form with a keyword input and a taxonomy dropdown.
 *
 * This function is designed to be used on taxonomy archive pages. It creates a form
 * that allows users to either search within the current taxonomy term or select a
 * different term from the same taxonomy to navigate to.
 *
 * @param array $args {
 *     Optional. Array of arguments to customize the form.
 *
 *     @type string $taxonomy         The slug of the taxonomy for the dropdown (e.g., 'ciudad').
 *     @type string $current_term_slug The slug of the currently viewed term.
 *     @type string $taxonomy_label   The singular label for the taxonomy (e.g., 'Ubicación').
 * }
 */
function dgt_display_combined_search_form( $args = [] ) {
    // Set default arguments
    $defaults = [
        'taxonomy'          => 'category',
        'current_term_slug' => '',
        'taxonomy_label'    => 'Categoría',
    ];
    $args = wp_parse_args( $args, $defaults );

    $taxonomy_obj = get_taxonomy( $args['taxonomy'] );
    if ( ! $taxonomy_obj ) {
        return;
    }

    $current_term = get_term_by( 'slug', $args['current_term_slug'], $args['taxonomy'] );
    if ( ! $current_term ) {
        return;
    }

    $form_id = esc_attr( $args['taxonomy'] ) . '-combined-filter-form';
    ?>
    <div class="taxonomy-search-form <?php echo esc_attr( $args['taxonomy'] ); ?>-search-form">
        <h2 class="search-form-title">Filtrar Grupos en <?php echo esc_html( $current_term->name ); ?></h2>
        
        <form role="search" method="get" id="<?php echo $form_id; ?>" class="search-form combined-form">
            
            <div class="filter-item">
                <label for="<?php echo esc_attr( $args['taxonomy'] ); ?>-search-term" class="screen-reader-text">
                    <?php printf( 'Buscar en %s por palabra clave:', esc_html( $current_term->name ) ); ?>
                </label>
                <input type="text" id="<?php echo esc_attr( $args['taxonomy'] ); ?>-search-term" class="search-field" name="s" value="" placeholder="<?php printf( 'Buscar en %s...', esc_attr( $current_term->name ) ); ?>">
            </div>

            <div class="filter-item">
                <label for="<?php echo esc_attr( $args['taxonomy'] ); ?>-filter-dropdown" class="screen-reader-text">
                    <?php printf( 'O filtrar por otra %s:', esc_html( strtolower( $args['taxonomy_label'] ) ) ); ?>
                </label>
                <?php
                wp_dropdown_categories( [
                    'taxonomy'          => $args['taxonomy'],
                    'name'              => esc_attr( $args['taxonomy'] ) . '-filter-dropdown-js',
                    'id'                => esc_attr( $args['taxonomy'] ) . '-filter-dropdown',
                    'class'             => 'search-filter-select',
                    'show_option_all'   => 'Ver todos los Grupos (todas las ubicaciones)',
                    'option_none_value' => '-1', // For "change location" placeholder
                    'hierarchical'      => true,
                    'show_count'        => true,
                    'value_field'       => 'slug',
                    'selected'          => $args['current_term_slug'],
                ] );
                ?>
            </div>
            
            <input type="hidden" id="current-term-slug-js" value="<?php echo esc_attr( $args['current_term_slug'] ); ?>">
            <input type="hidden" id="current-taxonomy-js" value="<?php echo esc_attr( $args['taxonomy'] ); ?>">
            <button type="submit" class="search-submit">Buscar / Filtrar</button>
        </form>
    </div>
    <?php
}