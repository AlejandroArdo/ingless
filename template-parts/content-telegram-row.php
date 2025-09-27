<?php
/**
 * Template part for displaying a single telegram group in a row format.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Get all taxonomies at the top
$cities = get_the_term_list( get_the_ID(), 'ciudad', '', ', ', '' );
$types = get_the_term_list( get_the_ID(), 'tipos', '', ', ', '' );
$adultos = get_the_term_list( get_the_ID(), 'adultos', '', ', ', '' );
?>
<li id="post-<?php the_ID(); ?>" <?php post_class('group-list-item-row'); ?>>
    <div class="group-item-content">
        <a href="<?php the_permalink(); ?>" rel="bookmark" class="group-title-link">
            <strong class="group-title"><?php the_title(); ?></strong>
        </a>
    </div>

    <div class="group-item-right">
        <span class="group-meta-data">
            <?php
            $meta_parts = [];
            if ( ! empty( $types ) ) { $meta_parts[] = $types; }
            if ( ! empty( $cities ) ) { $meta_parts[] = $cities; }
            // Añadimos la taxonomía 'adultos' con una clase especial para poder darle estilo
            if ( ! empty( $adultos ) ) { $meta_parts[] = '<span class="adults-term">' . $adultos . '</span>'; }
            echo implode( ' | ', $meta_parts );
            ?>
        </span>
        <a href="<?php the_permalink(); ?>" class="button button-view-group">
            VER GRUPO
        </a>
    </div>
</li>