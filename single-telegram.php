<?php
/**
 * The template for displaying single telegram posts.
 * Versión FINAL con layout como la imagen, por Gemini.
 *
 * @package GeneratePress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header(); ?>

<div class="container single-post-container">
	<div class="single-grupo-layout-wrapper">
		<main id="primary" class="site-main main-content-area-grupo">

			<?php
			while ( have_posts() ) :
				the_post();

                // Set post views for all users.
                dgt_set_post_views( get_the_ID() );
			?>
				<article id="post-<?php the_ID(); ?>" <?php post_class('single-grupo-article-flat'); ?>>

                    <div class="group-detail-layout">

                        <div class="group-sidebar-left">
							
                        <div class="group-image-block">
    <?php dgt_the_post_thumbnail_with_fallback('medium'); ?>
</div>
							
							
							
                            <div class="group-views-counter">
                                <span class="views-label">VISTO</span>
                                <span class="views-number">
                                    <?php echo dgt_get_post_views( get_the_ID() ); ?>
                                </span>
                            </div>
                        </div>

                        <div class="group-main-content">
                            <div class="group-header-info">
                                <?php the_title( '<h1 class="group-title">', '</h1>' ); ?>
                                
								<div class="group-taxonomies">
    <span class="taxonomy-item"><?php echo get_the_term_list( get_the_ID(), 'ciudad', '', ' / ', '' ); ?></span>
    <span class="taxonomy-item"><?php echo get_the_term_list( get_the_ID(), 'tipos', '', ' / ', '' ); ?></span>
    <?php
    // Añadir la visualización de la taxonomía 'adultos'
    $adultos_terms = get_the_term_list( get_the_ID(), 'adultos', '<span class="taxonomy-item adults-item">', ', ', '</span>' );
    if ( ! empty( $adultos_terms ) ) {
        echo $adultos_terms;
    }
    ?>
</div>
								
								
                                <div class="group-rating-placeholder">
                                    <span> 
									<?php echo do_shortcode('[stellar]'); ?>
									
									</span>
                                </div>
                            </div>

                            <div class="group-content">
                                <?php the_content(); ?>
                            </div>

                            <div class="group-actions">
                                <?php $enlace = get_field('enlace_del_grupo'); if ($enlace): ?>
                                    <a href="<?php echo esc_url($enlace); ?>" class="button button-telegram" target="_blank" rel="noopener noreferrer">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M9.78 18.65l.28-4.23 7.68-6.92c.34-.31-.07-.46-.52-.19L7.74 13.3 3.64 11.9c-.88-.25-.89-.86.2-1.3l15.97-6.16c.73-.33 1.36.17 1.15.99l-2.28 10.57c-.23.87-.92 1.06-1.54.66L12.87 16.3l-1.78 1.73c-.49.48-1.15.14-1.32-.52z"/></svg>
                                        Ir al Grupo en Telegram
                                    </a>
                                <?php endif; ?>
                                <button class="button button-share" data-group-url="<?php the_permalink(); ?>" data-group-title="<?php the_title_attribute(); ?>">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M18 16.08c-.76 0-1.44.3-1.96.77L8.91 12.7c.05-.23.09-.46.09-.7s-.04-.47-.09-.7l7.05-4.11c.54.5 1.25.81 2.04.81 1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3c0 .24.04.47.09.7L8.04 9.81C7.5 9.31 6.79 9 6 9c-1.66 0-3 1.34-3 3s1.34 3 3 3c.79 0 1.5-.31 2.04-.81l7.12 4.16c-.05.21-.08.43-.08.65 0 1.61 1.31 2.92 2.92 2.92s2.92-1.31 2.92-2.92-1.31-2.92-2.92-2.92z"/></svg>
                                    Compartir
                                </button>
                                <?php
                                $report_subject = rawurlencode( 'Denuncia sobre el grupo: ' . get_the_title() . ' (ID: ' . get_the_ID() . ')' );
                                $report_body = rawurlencode( "Quiero denunciar el siguiente grupo:\n\nNombre: " . get_the_title() . "\nURL: " . get_permalink() . "\n\nPor favor, describe el motivo de la denuncia aquí." );
                                $report_href = 'mailto:' . get_option('admin_email') . '?subject=' . $report_subject . '&body=' . $report_body;
                                ?>
                                <a href="<?php echo esc_attr( $report_href ); ?>" class="button button-report">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                                    Denunciar
                                </a>
                            </div>

                            <div class="group-tags">
                                <h3 class="tags-title">Etiquetas del Grupo</h3>
                                <div class="taglist">
                                    <?php
$post_tags = get_the_tags();
if ( $post_tags ) {
    foreach ( $post_tags as $tag ) {
        $tag_link = get_tag_link( $tag->term_id );
        // Comprobar si la etiqueta ya empieza con #
        if ( strpos( trim( $tag->name ), '#' ) === 0 ) {
            // Si ya tiene #, la mostramos tal cual
            $display_name = esc_html( $tag->name );
        } else {
            // Si no tiene #, se lo añadimos
            $display_name = '#' . esc_html( $tag->name );
        }
        echo '<a href="' . esc_url( $tag_link ) . '">' . $display_name . '</a> ';
    }
}
?>
                                </div>
                            </div>

                        </div>

                    </div>
				</article>

			
			
			
			
			
				<?php
                // Add post navigation (Previous/Next)
                the_post_navigation( array(
                    'prev_text' => '<span class="meta-nav">Anterior Grupo:</span> <span class="post-title">%title</span>',
                    'next_text' => '<span class="meta-nav">Siguiente Grupo:</span> <span class="post-title">%title</span>',
                ) );

				$related_terms = wp_get_post_terms( get_the_ID(), 'tipos', array( 'fields' => 'ids' ) );
				if ( $related_terms && ! is_wp_error( $related_terms ) ) {
					$args_related = array(
						'post_type'      => 'telegram',
						'tax_query'      => array(
							array(
								'taxonomy' => 'tipos',
								'field'    => 'term_id',
								'terms'    => $related_terms,
							),
						),
						'post__not_in'   => array( get_the_ID() ),
						'posts_per_page' => 3,
						'orderby'        => 'rand',
					);
					$related_query = new WP_Query( $args_related );

					if ( $related_query->have_posts() ) :
					?>
			
			
			<?php
// Si los comentarios están abiertos o si tenemos al menos un comentario, cargamos la plantilla de comentarios.
if ( comments_open() || get_comments_number() ) :
    comments_template();
endif;
?>
		
			
			
					<section class="related-groups">
						<h2 class="related-groups-title">También te puede interesar</h2>
						<div class="group-list-container related-groups-list">
							<ul>
								<?php
								while ( $related_query->have_posts() ) :
									$related_query->the_post();
									get_template_part('template-parts/content', 'telegram-row');
								endwhile;
								?>
							</ul>
						</div>
					</section>
			
			
			
			
			
			
			
					<?php
					wp_reset_postdata();
					endif;
				}
				?>

			<?php endwhile; // End of the loop. ?>

		</main>

		
		
		
		
		<aside id="secondary-grupo" class="widget-area widget-area-single-grupo" role="complementary">
			<?php dynamic_sidebar( 'sidebar-single-group' ); ?>
		</aside>
	</div>
</div>

<!-- Fallback Share Modal HTML -->
<div id="wptt-share-fallback-modal" class="share-modal" style="display: none;">
    <div class="share-modal-content">
        <span id="wptt-close-fallback-modal" class="close-modal">&times;</span>
        <h3>Compartir Grupo</h3>
        <p>Elige una opción para compartir este grupo:</p>
        <div class="share-modal-links">
            <a href="#" id="wptt-share-whatsapp" class="social-link whatsapp" target="_blank" rel="noopener noreferrer">WhatsApp</a>
            <a href="#" id="wptt-share-telegram" class="social-link telegram" target="_blank" rel="noopener noreferrer">Telegram</a>
            <a href="#" id="wptt-share-twitter" class="social-link twitter" target="_blank" rel="noopener noreferrer">Twitter</a>
            <a href="#" id="wptt-share-facebook" class="social-link facebook" target="_blank" rel="noopener noreferrer">Facebook</a>
        </div>
        <div class="copy-link-section">
            <button id="wptt-copy-link-button" data-url="">Copiar Enlace</button>
        </div>
    </div>
</div>

	
			


<?php get_footer(); ?>