<?php
$queried_object = get_queried_object();
$taxonomy_slug = '';
$taxonomy_name_plural = '';
$taxonomy_name_singular = '';
$term_slug = '';
$term_name = '';
$current_taxonomy = '';

if ( $queried_object instanceof WP_Term ) {
    $current_taxonomy = $queried_object->taxonomy;
    $taxonomy = get_taxonomy( $current_taxonomy );
    $taxonomy_slug = $taxonomy->rewrite['slug'] ?? $current_taxonomy;
    $taxonomy_name_plural = $taxonomy->labels->name; // e.g., "Ciudades"
    $taxonomy_name_singular = $taxonomy->labels->singular_name; // e.g., "Ciudad"
    $term_slug = $queried_object->slug;
    $term_name = $queried_object->name;
} elseif ( is_tag() ) {
    $current_taxonomy = 'post_tag';
    $taxonomy_slug = 'tag';
    $taxonomy_name_plural = 'Etiquetas';
    $taxonomy_name_singular = 'Etiqueta';
    $term_slug = $queried_object->slug;
    $term_name = $queried_object->name;
}

$search_term = get_query_var('search_term');
?>

<div class="taxonomy-search-form-container advanced-search">
    <h2 class="search-form-title"><?php printf( esc_html__( 'Filtrar Grupos en %s', 'generatepress-child' ), $term_name ); ?></h2>
    <form role="search" method="get" id="taxonomy-combined-filter-form" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
        
        <div class="filter-item search-item">
            <label for="taxonomy-search-term" class="screen-reader-text"><?php printf( esc_html__( 'Buscar en %s...', 'generatepress-child' ), $term_name ); ?></label>
            <input type="text" id="taxonomy-search-term" value="<?php echo esc_attr( $search_term ); ?>" placeholder="<?php printf( esc_html__( 'Buscar en %s...', 'generatepress-child' ), $term_name ); ?>">
        </div>

        <div class="filter-item dropdown-item">
            <label for="taxonomy-filter-dropdown" class="screen-reader-text"><?php printf( esc_html__( 'O filtrar por otra %s', 'generatepress-child' ), strtolower($taxonomy_name_singular) ); ?></label>
            <?php
            if ( ! empty( $current_taxonomy ) ) {
                wp_dropdown_categories( array(
                    'show_option_none' => sprintf( esc_html__( 'Cambiar a otra %s...', 'generatepress-child' ), strtolower($taxonomy_name_singular) ),
                    'show_option_all'  => sprintf( esc_html__( 'Ver todos los Grupos (todas las %s)', 'generatepress-child' ), strtolower($taxonomy_name_plural) ),
                    'taxonomy'         => $current_taxonomy,
                    'name'             => 'taxonomy-filter-dropdown-js',
                    'id'               => 'taxonomy-filter-dropdown',
                    'class'            => 'search-filter-select',
                    'hierarchical'     => true,
                    'value_field'      => 'slug',
                    'show_count'       => true,
                    'hide_empty'       => true,
                    'selected'         => $term_slug,
                    'orderby'          => 'name',
                ) );
            }
            ?>
        </div>
        
        <input type="hidden" id="current-taxonomy-slug-js" value="<?php echo esc_attr($taxonomy_slug); ?>">
        <input type="hidden" id="current-term-slug-js" value="<?php echo esc_attr($term_slug); ?>">
        <input type="hidden" id="post-type-archive-link-js" value="<?php echo esc_url(get_post_type_archive_link('telegram')); ?>">
        <div class="filter-item submit-item">
            <button type="submit" class="search-submit"><?php esc_html_e( 'Buscar', 'generatepress-child' ); ?></button>
        </div>
    </form>
    
    <!-- El JavaScript se añadirá en el siguiente paso del plan. -->
</div>

<script type="text/javascript">
jQuery(document).ready(function($) {
    // Handle form submission
    $('#taxonomy-combined-filter-form').on('submit', function(e) {
        e.preventDefault(); // Prevent normal form submission

        var searchTerm = $('#taxonomy-search-term').val().trim();
        var dropdown = $('#taxonomy-filter-dropdown');
        var selectedTermSlug = dropdown.val();
        var currentTermSlug = $('#current-term-slug-js').val();
        var taxonomySlug = $('#current-taxonomy-slug-js').val();
        var archiveLink = $('#post-type-archive-link-js').val();
        var baseUrl = "<?php echo esc_url(home_url('/')); ?>";
        var newUrl = '';

        // Case 1: "View All" was selected from dropdown
        if (selectedTermSlug === '0') {
            newUrl = archiveLink;
            if (searchTerm) {
                newUrl += '?s=' + encodeURIComponent(searchTerm) + '&post_type=telegram';
            }
            window.location.href = newUrl;
            return;
        }

        // Determine which term slug to use for the URL
        var targetTermSlug = '';
        if (selectedTermSlug && selectedTermSlug !== '-1') {
            targetTermSlug = selectedTermSlug;
        } else {
            targetTermSlug = currentTermSlug;
        }

        // Build the new URL
        if (targetTermSlug) {
            newUrl = baseUrl + taxonomySlug + '/' + targetTermSlug + '/';
            if (searchTerm) {
                newUrl += 'buscar/' + encodeURIComponent(searchTerm) + '/';
            }
        } else {
            // Fallback if something goes wrong
            newUrl = archiveLink;
            if (searchTerm) {
                newUrl += '?s=' + encodeURIComponent(searchTerm) + '&post_type=telegram';
            }
        }
        
        if (newUrl) {
            window.location.href = newUrl;
        }
    });

    // Handle dropdown change for instant redirect
    $('#taxonomy-filter-dropdown').on('change', function() {
        var selectedTermSlug = $(this).val();

        // Do not trigger a search if the placeholder ('-1') is selected
        if (selectedTermSlug === '-1') {
            return;
        }

        // Otherwise, always trigger the form submission.
        // The submit handler will build the correct URL, including any text in the search box.
        $('#taxonomy-combined-filter-form').submit();
    });
});
</script>
