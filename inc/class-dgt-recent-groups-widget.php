<?php
/**
 * Widget: DGT Recent Groups
 *
 * @package   GeneratePress-Child
 * @author    Jules
 * @copyright Copyright (c) 2025
 * @license   GPL-2.0+
 */

class DGT_Recent_Groups_Widget extends WP_Widget {

    /**
     * Constructor
     */
    public function __construct() {
        parent::__construct(
            'dgt_recent_groups_widget', // Base ID
            __( 'Grupos Recientes (Directorio)', 'generatepress-child' ), // Name
            array( 'description' => __( 'Muestra una lista de los grupos de Telegram más recientes.', 'generatepress-child' ) ) // Args
        );
    }

    /**
     * Frontend display of widget.
     *
     * @see WP_Widget::widget()
     *
     * @param array $args     Widget arguments.
     * @param array $instance Saved values from database.
     */
	
public function widget( $args, $instance ) {
    echo $args['before_widget'];

    $title = apply_filters( 'widget_title', empty( $instance['title'] ) ? __( 'Grupos Recientes', 'generatepress-child' ) : $instance['title'] );
    $number_of_posts = ! empty( $instance['number_of_posts'] ) ? absint( $instance['number_of_posts'] ) : 5;

    if ( ! empty( $title ) ) {
        echo $args['before_title'] . $title . $args['after_title'];
    }

    $recent_posts_query = new WP_Query( array(
        'post_type'      => 'telegram',
        'posts_per_page' => $number_of_posts,
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    ) );

    if ( $recent_posts_query->have_posts() ) {
        echo '<ul class="dgt-recent-groups-widget-list">';
        while ( $recent_posts_query->have_posts() ) {
            $recent_posts_query->the_post();
            $post_id = get_the_ID();
            
            // Obtener todas las taxonomías
            $tipos_terms = get_the_terms( $post_id, 'tipos' );
            $ciudad_terms = get_the_terms( $post_id, 'ciudad' );
            $adultos_terms = get_the_terms( $post_id, 'adultos' );

            echo '<li>';
            echo '<a href="' . esc_url( get_the_permalink() ) . '" class="dgt-widget-item-link">';
            
            // Llamamos a nuestra nueva función para mostrar la imagen (o el fallback)
            dgt_the_post_thumbnail_with_fallback( array(50, 50), array( 'class' => 'dgt-widget-thumb' ) );

            echo '<div class="dgt-widget-item-content">';
            echo '<span class="dgt-widget-item-title">' . get_the_title() . '</span>';
            
            $tax_output_parts = [];
            if ( ! empty( $tipos_terms ) && ! is_wp_error( $tipos_terms ) ) {
                $tax_output_parts[] = esc_html( $tipos_terms[0]->name );
            }
            if ( ! empty( $ciudad_terms ) && ! is_wp_error( $ciudad_terms ) ) {
                $tax_output_parts[] = esc_html( $ciudad_terms[0]->name );
            }
            if ( ! empty( $adultos_terms ) && ! is_wp_error( $adultos_terms ) ) {
                $tax_output_parts[] = '<span class="adults-term-widget">' . esc_html( $adultos_terms[0]->name ) . '</span>';
            }

            if ( ! empty( $tax_output_parts ) ) {
                echo '<span class="dgt-widget-item-tax">' . implode( ' / ', $tax_output_parts ) . '</span>';
            }

            echo '</div>'; // .dgt-widget-item-content
            echo '</a>';
            echo '</li>';
        }
        echo '</ul>';
    } else {
        echo '<p>' . __( 'No hay grupos recientes.', 'generatepress-child' ) . '</p>';
    }
    wp_reset_postdata();

    echo $args['after_widget'];
}







    /**
     * Back-end widget form.
     *
     * @see WP_Widget::form()
     *
     * @param array $instance Previously saved values from database.
     */
    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Grupos Recientes', 'generatepress-child' );
        $number_of_posts = ! empty( $instance['number_of_posts'] ) ? $instance['number_of_posts'] : 5;
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php _e( 'Título:', 'generatepress-child' ); ?></label> 
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'number_of_posts' ) ); ?>"><?php _e( 'Número de grupos a mostrar:', 'generatepress-child' ); ?></label> 
            <input class="tiny-text" id="<?php echo esc_attr( $this->get_field_id( 'number_of_posts' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'number_of_posts' ) ); ?>" type="number" step="1" min="1" value="<?php echo esc_attr( $number_of_posts ); ?>" size="3">
        </p>
        <?php 
    }

    /**
     * Sanitize widget form values as they are saved.
     *
     * @see WP_Widget::update()
     *
     * @param array $new_instance Values just sent to be saved.
     * @param array $old_instance Previously saved values from database.
     *
     * @return array Updated safe values to be saved.
     */
    public function update( $new_instance, $old_instance ) {
        $instance = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? strip_tags( $new_instance['title'] ) : '';
        $instance['number_of_posts'] = ( ! empty( $new_instance['number_of_posts'] ) ) ? absint( $new_instance['number_of_posts'] ) : 5;

        return $instance;
    }
}
