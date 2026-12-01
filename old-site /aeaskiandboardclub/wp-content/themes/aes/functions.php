<?php
function aes_enqueue_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
}
add_action( 'wp_enqueue_scripts', 'aes_enqueue_styles' );

/* CUSTOM CODE */

foreach ( array( 'pre_term_description' ) as $filter ) {
remove_filter( $filter, 'wp_filter_kses' );
}
foreach ( array( 'term_description' ) as $filter ) {
remove_filter( $filter, 'wp_kses_data' );
}

function wpz_catlist_desc() {
    $catID = get_queried_object_id();
    return term_description( $catID );
}
add_shortcode('taxonomy_desc', 'wpz_catlist_desc');

/* END CUSTOM CODE */
