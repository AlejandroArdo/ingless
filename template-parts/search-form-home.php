<div class="filters-container">
    <form class="search-filters" method="get" action="<?php echo esc_url(home_url('/')); ?>">
        <div class="search-group">
            <input type="text" name="s" placeholder="Buscar grupos..." value="<?php echo get_search_query(); ?>" class="search-input">
            <input type="hidden" name="post_type" value="telegram"> <!-- Asegura que la búsqueda sea solo en CPT 'telegram' -->
            <button type="submit" class="search-btn">🔍</button>
        </div>
        <div class="filter-group">
            <select name="tipos" class="filter-select" onchange="this.form.submit()">
                <option value="">Todos los tipos</option>
                <?php
                $cat_terms = get_terms(array( 'taxonomy' => 'tipos', 'hide_empty' => true ));
                if ( ! is_wp_error( $cat_terms ) && ! empty( $cat_terms ) ) {
                    foreach ($cat_terms as $cat_term) :
                        $selected = (isset($_GET['tipos']) && $_GET['tipos'] == $cat_term->slug) ? 'selected' : '';
                        echo '<option value="' . esc_attr($cat_term->slug) . '" ' . $selected . '>' . esc_html($cat_term->name) . '</option>';
                    endforeach;
                }
                ?>
            </select>
            <select name="ciudad" class="filter-select" onchange="this.form.submit()">
                <option value="">Todas las ciudades</option>
                <?php
                $city_terms = get_terms(array( 'taxonomy' => 'ciudad', 'hide_empty' => true ));
                if ( ! is_wp_error( $city_terms ) && ! empty( $city_terms ) ) {
                    foreach ($city_terms as $city_term) :
                        $selected = (isset($_GET['ciudad']) && $_GET['ciudad'] == $city_term->slug) ? 'selected' : '';
                        echo '<option value="' . esc_attr($city_term->slug) . '" ' . $selected . '>' . esc_html($city_term->name) . '</option>';
                    endforeach;
                }
                ?>
            </select>
        </div>
    </form>
</div>
