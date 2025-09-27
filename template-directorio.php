<?php
/**
 * Template Name: Directorio de Grupos
 *
 * @package GeneratePress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header(); ?>

	<div id="primary" <?php generate_do_element_classes( 'content' ); ?>>
		<main id="main" <?php generate_do_element_classes( 'main' ); ?>>
			<?php
			do_action( 'generate_before_main_content' );
			?>

			<!-- 1. GRUPOS DESTACADOS -->
			<?php
			$featured_ids = array();
			$featured_count = get_theme_mod( 'featured_post_count', 6 );
			$args_featured = array(
				'post_type'      => 'telegram',
				'posts_per_page' => $featured_count,
				'meta_key'       => 'grupo_destacado',
				'meta_value'     => '1',
			);
			$featured_query = new WP_Query( $args_featured );

			if ( $featured_query->have_posts() ) :
				$featured_ids = wp_list_pluck( $featured_query->posts, 'ID' );
			?>
			<h1 class="principal">Grupos de Telegram: ¡ÚNETE YA!</h1>
				<section class="home-section featured-groups-section">
					<div class="container">
						<h2 class="section-title">Grupos de Telegram Destacados Gratis Por Apertura</h2>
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
					// Define arguments for the search form.
					$args = [
						'context' => 'home',
						'title'   => __( 'Encuentra Grupos de Telegram', 'generatepress-child' ),
					];
					// Include the search form template. The $args variable will be available in the included file.
					include( get_stylesheet_directory() . '/template-parts/search-box.php' );
					?>
				</div>
			</section>

			<!-- 3. ULTIMOS GRUPOS AÑADIDOS -->
			<section class="home-section latest-groups-section">
				<div class="container">
					<h2 class="section-title">Últimos Grupos de Telegram Añadidos</h2>
					<div class="group-list-container">
						<ul>
							<?php
							$paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
							$args_main = array(
								'post_type'      => 'telegram',
								'posts_per_page' => 20,
								'paged'          => $paged,
								'post__not_in'   => $featured_ids,
							);
							$main_query = new WP_Query( $args_main );

							if ( $main_query->have_posts() ) :
								while ( $main_query->have_posts() ) :
									$main_query->the_post();
									get_template_part('template-parts/content', 'telegram-row');
								endwhile;
							else :
								echo '<li>No se encontraron grupos.</li>';
							endif;
							?>
						</ul>
					</div>
					<div class="pagination-container">
						<?php
						echo paginate_links( array(
							'base'    => str_replace( 999999999, '%#%', esc_url( get_pagenum_link( 999999999 ) ) ),
							'format'  => '?paged=%#%',
							'current' => max( 1, $paged ),
							'total'   => $main_query->max_num_pages,
							'prev_text' => '&laquo; Anterior',
							'next_text' => 'Siguiente &raquo;',
						) );
						wp_reset_postdata();
						?>
					</div>
				</div>
			</section>

			<!-- 4. Explorar por Categoría -->
			<section class="home-section category-section">
				<div class="container">
					<h2 class="section-title">Explorar Grupos de Telegram por Categoría</h2>
					<div class="taxonomy-list">
					
						
						
						
						<div class="taxonomy-list">
	<ul>
	<?php
	$categories = get_terms( array( 'taxonomy' => 'tipos', 'hide_empty' => true ) );
	if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
		foreach ( $categories as $term ) {
			// El enlace ahora está dentro de un <h3> con el atributo title
			echo '<li><h3><a href="' . esc_url( get_term_link( $term ) ) . '" title="Grupos de Telegram de ' . esc_html( $term->name ) . '">' . 'Grupos de Telegram ' . esc_html( $term->name ) . ' (' . esc_html( $term->count ) . ')</a></h3></li>';
		}
	}
	?>
	</ul>
</div>
						
						
						
					</div>
				</div>
			</section>

			<!-- 5. Explorar por Ubicación -->
			<section class="home-section location-section">
				<div class="container">
					<h3 class="section-title">Explorar Grupos de Telegram por Ubicación</h3>
					<div class="taxonomy-list">
			<ul>
	<?php
	$locations = get_terms( array( 'taxonomy' => 'ciudad', 'hide_empty' => false ) );
	if ( ! empty( $locations ) && ! is_wp_error( $locations ) ) {
		foreach ( $locations as $term ) {
			// Añadido el atributo 'title' al enlace
			echo '<li><h4><a href="' . esc_url( get_term_link( $term ) ) . '" title="Grupos de Telegram en ' . esc_html( $term->name ) . '">' . 'Grupos de Telegram ' . esc_html( $term->name ) . ' (' . esc_html( $term->count ) . ')</a></h4></li>';
		}
	}
	?>
</ul>
					</div>
				</div>
			</section>
			
			<!-- 6. Explorar Grupos Adultos -->
			<section class="home-section adult-section">
				<div class="container">
					<h3 class="section-title">Explorar Grupos de Telegram Adultos</h3>
					<div class="taxonomy-list">
					<ul>
	<?php
	$adult_terms = get_terms( array( 'taxonomy' => 'adultos', 'hide_empty' => true ) );
	if ( ! empty( $adult_terms ) && ! is_wp_error( $adult_terms ) ) {
		foreach ( $adult_terms as $term ) {
			// Añadido el atributo 'title' al enlace
			echo '<li><h4><a href="' . esc_url( get_term_link( $term ) ) . '" title="Grupos de Telegram de ' . esc_html( $term->name ) . '">' . 'Grupos de Telegram ' . esc_html( $term->name ) . ' (' . esc_html( $term->count ) . ')</a></h4></li>';
		}
	}
	?>
</ul>
					</div>
				</div>
			</section>

			<!-- 7. Explorar por Etiqueta -->
			<section class="home-section tag-section">
				<div class="container">
					<h3 class="section-title">Explorar Grupos de Telegram por Etiqueta</h3>
			
					<div class="tagcloud">

						<div class="tagcloud">
	<ul>
	<?php
	// 1. Obtenemos los 20 tags más usados
	$tags = get_terms( array(
		'taxonomy'   => 'post_tag',
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 30,
		'hide_empty' => true,
	) );

	if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {
		// 2. Recorremos cada tag y construimos el enlace personalizado
		foreach ( $tags as $tag ) {
			$tag_link = get_term_link( $tag );
			// 3. Añadimos el prefijo al texto del enlace
			$link_text = 'Grupos de Telegram ' . esc_html( $tag->name );
			// Encapsulamos el enlace en un H4 y un <li> para SEO y estructura
			echo '<h4><li><a href="' . esc_url( $tag_link ) . '" title="Explorar el grupo de Telegram de ' . esc_html( $tag->name ) . '">' . $link_text . '</a></li></h4>';
		}
	}
	?>
	</ul>
</div>
						
						
						
					
				</div>
			</section>

			
			<h2>Únete a nuestro grupo de Telegram</h2>
Si estás buscando un <strong>grupo de Telegram</strong> para compartir ideas, novedades y recursos, has llegado al lugar indicado. En nuestro <strong>grupo de Telegram de comunidad</strong> encontrarás personas con tus mismos intereses. Además, te mantenemos informado sobre los <strong>mejores grupos de Telegram</strong> en diversas temáticas, desde tecnología hasta entretenimiento. Únete a nuestro grupo, conecta con otros usuarios y aprovecha todas las oportunidades que esta plataforma ofrece. No te pierdas la chance de formar parte de los <strong>grupos de Telegram más activos</strong> y enriquecedores.<br/><br/>
<h3>Grupos de Telegram: Conéctate y comparte intereses</h3>
Los <strong>grupos de Telegram</strong> son espacios ideales para conectarse con personas que comparten tus mismos intereses, ya sea por entretenimiento, educación o hobbies. Al unirte a un grupo, puedes participar en conversaciones, recibir recomendaciones, compartir noticias y disfrutar de contenido exclusivo. La ventaja principal de los <a href="https://gruposdetelegram.org/"><strong>grupos Telegram</strong></a> es su fácil acceso y la posibilidad de interactuar de forma directa con una comunidad global. Además, ofrecen la opción de chats públicos o privados, dependiendo del nivel de privacidad que prefieras.<br/><br/>

Otro aspecto destacado de los <strong>grupos de Telegram</strong> es la posibilidad de recibir información en tiempo real. Ya sea que te interesen temas de tecnología, cine, libros o cualquier otra categoría, encontrarás grupos dedicados a cada tema. Las notificaciones instantáneas y la capacidad de compartir archivos, imágenes y enlaces hacen que la experiencia sea mucho más dinámica. Con la popularidad de Telegram en constante crecimiento, unirse a estos grupos es una manera efectiva de mantenerte al tanto de las últimas tendencias y formar parte de una comunidad que comparte tus mismas pasiones.
			
			
			
			
			
			
			<!-- 8. CAJA DE TEXTO SEO -->
			<section class="home-section seo-text-section">
				<div class="container">
					<div class="entry-content">
						<?php
						while ( have_posts() ) :
							the_post();
							the_content();
						endwhile;
						?>
					</div>
				</div>
			</section>

			<?php
			do_action( 'generate_after_main_content' );
			?>
		</main>
	</div>

<?php get_footer(); ?>