<?php
/**
 * Plugin Name: Elementor AJAX Categories
 * Description: Elementor widget to display taxonomy terms with AJAX load more
 * Version: 1.1
 * Author: Santanu Patra
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Register widget
add_action( 'elementor/widgets/register', function( $widgets_manager ) {
    require_once __DIR__ . '/widget-ajax-categories.php';
    $widgets_manager->register( new \Elementor_Ajax_Categories_Widget() );
});

// Enqueue scripts
add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_script(
        'ajax-categories-js',
        plugin_dir_url( __FILE__ ) . 'ajax-categories.js',
        [ 'jquery' ],
        '1.0',
        true
    );

    wp_localize_script( 'ajax-categories-js', 'AjaxCat', [
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
    ] );
});

// AJAX handlers
add_action( 'wp_ajax_load_more_categories', 'ajax_load_more_categories' );
add_action( 'wp_ajax_nopriv_load_more_categories', 'ajax_load_more_categories' );

function ajax_load_more_categories() {

    $page       = absint( $_POST['page'] ?? 1 );
    $taxonomy   = sanitize_text_field( $_POST['taxonomy'] ?? '' );
    $include    = ! empty( $_POST['include'] ) ? array_map( 'intval', $_POST['include'] ) : [];
    $exclude    = ! empty( $_POST['exclude'] ) ? array_map( 'intval', $_POST['exclude'] ) : [];
    $hide_empty = ! empty( $_POST['hide_empty'] );
    $per_page   = absint( $_POST['per_page'] ?? 0 );

    // 🔥 controller options (from JS)
    $meta_field  = sanitize_text_field( $_POST['meta_field'] ?? '' );
    $image_size = ! empty( $_POST['image_size'] ) ? sanitize_text_field( $_POST['image_size'] ) : 'thumbnail';
    $hide_image  = ( $_POST['hide_image'] ?? '' ) === 'yes';
    $hide_desc   = ( $_POST['hide_desc'] ?? '' ) === 'yes';
    $hide_count  = ( $_POST['hide_count'] ?? '' ) === 'yes';
    $see_all_label  = sanitize_text_field( $_POST['see_all_label'] ?? '' );
    $hide_seeall = ( $_POST['hide_see_all'] ?? '' ) === 'yes';
    $desc_limit  = absint( $_POST['description_limit'] ?? 0 );

    if ( ! $taxonomy || ! $per_page ) {
        wp_die();
    }

    $args = [
        'taxonomy'   => $taxonomy,
        'hide_empty' => $hide_empty,
        'number'     => $per_page,
        'offset'     => ( $page - 1 ) * $per_page,
    ];

    if ( $include ) {
        $args['include'] = $include;
    }

    if ( $exclude ) {
        $args['exclude'] = $exclude;
    }

    $terms = get_terms( $args );

    if ( empty( $terms ) || is_wp_error( $terms ) ) {
        wp_die();
    }

    foreach ( $terms as $term ) {

        /* =========================
        * TERM IMAGE
        * ========================= */
        $thumbnail_id = '';

        // ACF image (URL / ID)
        if ( function_exists( 'get_field' ) && $meta_field ) {
            $acf_image = get_field( $meta_field, $taxonomy . '_' . $term->term_id );
            if ( is_numeric( $acf_image ) ) {
                $thumbnail_id = absint( $acf_image );
            } elseif ( is_string( $acf_image ) ) {
                $thumbnail_id = attachment_url_to_postid( $acf_image );
            }
        }

        // Woo fallback
        if ( empty( $thumbnail_id ) ) {
            $thumbnail_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
        }

        echo '<li class="'. esc_attr( $taxonomy ) .'_term term xxxxxxxxxxx">';
        echo '<a href="'. esc_url( get_term_link( $term ) ) .'">';

        if ( ! $hide_image && $thumbnail_id ) {
            echo wp_get_attachment_image(
                $thumbnail_id,
                $image_size,
                false,
                [ 'alt' => esc_attr( $term->name ) ]
            );
        }

        //error_log( print_r( $_POST, true ) );

        echo '<h2 class="term__title">'. esc_html( $term->name ) .'</h2>';

        /* =========================
         * DESCRIPTION
         * ========================= */
        if ( ! $hide_desc && ! empty( $term->description ) ) {

            $desc = strip_shortcodes( $term->description );

            if ( $desc_limit > 0 ) {
                $desc = wp_trim_words(
                    wp_strip_all_tags( $desc ),
                    $desc_limit,
                    '…'
                );
            }

            echo '<p class="term__desc">'. esc_html( $desc ) .'</p>';
        }

        /* =========================
         * COUNT
         * ========================= */
        if ( ! $hide_count ) {
            echo '<div class="post_count">
                    <span class="count_label">Total: </span>
                    <span class="count">'. intval( $term->count ) .'</span>
                  </div>';
        }

        /* =========================
         * SEE ALL
         * ========================= */
        if ( ! $hide_seeall ) {
            echo '<span class="seeAllBtn">'.$see_all_label.'</span>';
        }

        echo '</a></li>';
    }

    wp_die();
}
