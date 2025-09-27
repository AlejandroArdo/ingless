<?php
/**
 * The template for displaying archive pages.
 * This is the unified template for all telegram CPT archives.
 *
 * @package GeneratePress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header(); 

// Get the current term object to filter queries and display titles
$queried_object = get_queried_object();
$tax_query = array();
$page_title = get_the_archive_title();
$section_title_suffix = ' en ' . esc_html($queried_object->name);

if ( $queried_object && isset( $queried_object->taxonomy ) ) {
    $tax_query[] = array(
        'taxonomy' => $queried_object->taxonomy,
        'field'    => 'slug',
        'terms'    => $queried_object->slug,
    );
}
?>

	<div id="primary" <?php generate_do_element_classes( 'content' ); ?>>
		<main id="main" <?php generate_do_element_classes( 'main' ); ?>>
			<?php do_action( 'generate_before_main_content' ); ?>

			<header class="page-header">
				<h1 class="page-title"><?php echo $page_title; ?></h1>
			</header>

			<!-- 1. GRUPOS DESTACADOS (dentro de esta taxonomía) -->
			<?php
			$args_featured = array(
				'post_type'      => 'telegram',
				'posts_per_page' => 6,
				'meta_key'       => 'grupo_destacado',
				'meta_value'     => '1',
                'tax_query'      => $tax_query, // Filter by current taxonomy
			);
			$featured_query = new WP_Query( $args_featured );

			if ( $featured_query->have_posts() ) :
			?>
				<section class="home-section featured-groups-section">
					<div class="container">
						<h2 class="section-title">Grupos Destacados<?php echo $section_title_suffix; ?></h2>
						<div class="telegram-grid">
							<?php
							while ( $featured_query->have_posts() ) :
								$featured_query->the_post();
								get_template_part('template-parts/content', 'telegram-grid');
							endwhile;
							?>
						</div>
					</div>
				</section>
			<?php
			wp_reset_postdata();
			endif;
			?>

			<!-- 2. BUSCADOR DE GRUPOS -->
			<section class="home-section home-hero-search-section">
				<div class="container">
					<?php
					$args = [
						'context'      => 'taxonomy',
						'title'        => 'Buscar en ' . esc_html($queried_object->name),
						'current_term' => $queried_object,
					];
					include( get_stylesheet_directory() . '/inc/search-box.php' );
					?>
				</div>
			</section>

			<!-- 3. LISTA DE GRUPOS (en esta taxonomía) -->
			<section class="home-section latest-groups-section">
				<div class="container">
					<h2 class="section-title">Todos los Grupos<?php echo $section_title_suffix; ?></h2>
					<div class="group-list-container">
						<ul>
							<?php
							if ( have_posts() ) :
								while ( have_posts() ) :
									the_post();
									get_template_part('template-parts/content', 'telegram-row');
								endwhile;
							else :
								echo '<li>No se encontraron grupos con estos filtros.</li>';
							endif;
							?>
						</ul>
					</div>
					<div class="pagination-container">
						<?php the_posts_pagination(array(
							'prev_text' => '&laquo; Anterior',
							'next_text' => 'Siguiente &raquo;',
						)); ?>
					</div>
				</div>
			</section>

			<!-- 4. CAJA DE TEXTO SEO -->
			<?php
			$archive_description = get_the_archive_description();
			if ( $archive_description ) :
			?>
			<section class="home-section seo-text-section">
				<div class="container">
					<div class="entry-content">
						<?php echo $archive_description; ?>
					</div>
				</div>
			</section>
			<?php endif; ?>

			<?php do_action( 'generate_after_main_content' ); ?>
		</main>
	</div>

<?php
get_footer();