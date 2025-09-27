<?php
/**
 * Template part for displaying a single telegram group in a grid.
 *
 * @package GeneratePress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$is_featured = get_field('grupo_destacado');
$post_classes = 'telegram-group';
if ( $is_featured ) {
	$post_classes .= ' featured';
}
?>
<div id="post-<?php the_ID(); ?>" class="<?php echo $post_classes; ?>">
    <div class="group-image">
        <a href="<?php the_permalink(); ?>">
            <?php dgt_the_post_thumbnail_with_fallback( 'medium' ); ?>
        </a>
        <?php if ( $is_featured ) : ?>
            <span class="featured-badge">Destacado</span>
        <?php endif; ?>
    </div>
    <div class="group-content">
        <h4 class="group-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
		
        <div class="group-meta">
            <?php
            $miembros = get_field('numero_de_miembros');
            if ($miembros) {
                echo '<span class="group-members">' . esc_html($miembros) . ' miembros</span>';
            }
            ?>
        </div>
    </div>
</div>



