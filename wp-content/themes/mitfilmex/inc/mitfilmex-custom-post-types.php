<?php


function mitfilmex_post_types(){

    //ROYALTY CUSTOM POST TYPE
    $labels = array(
        'name'                  => _x( 'Royalties', 'Post Type General Name', 'mitfilmex' ),
        'singular_name'         => _x( 'Royalty', 'Post Type Singular Name', 'mitfilmex' ),
        'menu_name'             => __( 'Royalties', 'mitfilmex' ),
        'name_admin_bar'        => __( 'Royalties', 'mitfilmex' ),
        'archives'              => __( 'Royalty Archives', 'mitfilmex' ),
        'attributes'            => __( 'Royalty Attributes', 'mitfilmex' ),
        'parent_item_colon'     => __( 'Parent Item:', 'mitfilmex' ),
        'all_items'             => __( 'All Royalties', 'mitfilmex' ),
        'add_new_item'          => __( 'Add New Royalty', 'mitfilmex' ),
        'add_new'               => __( 'Add New', 'mitfilmex' ),
        'new_item'              => __( 'New Royalty', 'mitfilmex' ),
        'edit_item'             => __( 'Edit Royalty', 'mitfilmex' ),
        'update_item'           => __( 'Update Royalty', 'mitfilmex' ),
        'view_item'             => __( 'View Royalty', 'mitfilmex' ),
        'view_items'            => __( 'View Royalties', 'mitfilmex' ),
        'search_items'          => __( 'Search Royalty', 'mitfilmex' ),
        'not_found'             => __( 'Not found', 'mitfilmex' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'mitfilmex' ),
        'featured_image'        => __( 'Featured Image', 'mitfilmex' ),
        'set_featured_image'    => __( 'Set featured image', 'mitfilmex' ),
        'remove_featured_image' => __( 'Remove featured image', 'mitfilmex' ),
        'use_featured_image'    => __( 'Use as featured image', 'mitfilmex' ),
        'insert_into_item'      => __( 'Insert into royalty', 'mitfilmex' ),
        'uploaded_to_this_item' => __( 'Uploaded to this royalty', 'mitfilmex' ),
        'items_list'            => __( 'Royalties list', 'mitfilmex' ),
        'items_list_navigation' => __( 'Royalties list navigation', 'mitfilmex' ),
        'filter_items_list'     => __( 'Filter royalties list', 'mitfilmex' ),
    );
    $args = array(
        'label'                 => __( 'Royalty', 'mitfilmex' ),
        'description'           => __( 'Used to manage royalty contracts', 'mitfilmex' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'editor', 'revisions' ),
        'taxonomies'            => array( 'royalty-category', 'royalty_tag' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 20,
        'menu_icon'             => 'dashicons-text-page',
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'royalties' ),
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'page',
        'show_in_rest'          => true,
        'rest_base'          => 'royalties'
    );
    register_post_type( 'royalty', $args );

    //PAYOUT CUSTOM POST TYPE
    $labels = array(
        'name'                  => _x( 'Payouts', 'Post Type General Name', 'mitfilmex' ),
        'singular_name'         => _x( 'Payout', 'Post Type Singular Name', 'mitfilmex' ),
        'menu_name'             => __( 'Payouts', 'mitfilmex' ),
        'name_admin_bar'        => __( 'Payouts', 'mitfilmex' ),
        'archives'              => __( 'Payout Archives', 'mitfilmex' ),
        'attributes'            => __( 'Payout Attributes', 'mitfilmex' ),
        'parent_item_colon'     => __( 'Parent Item:', 'mitfilmex' ),
        'all_items'             => __( 'All Payouts', 'mitfilmex' ),
        'add_new_item'          => __( 'Add New Payout', 'mitfilmex' ),
        'add_new'               => __( 'Add New', 'mitfilmex' ),
        'new_item'              => __( 'New Payout', 'mitfilmex' ),
        'edit_item'             => __( 'Edit Payout', 'mitfilmex' ),
        'update_item'           => __( 'Update Payout', 'mitfilmex' ),
        'view_item'             => __( 'View Payout', 'mitfilmex' ),
        'view_items'            => __( 'View Payouts', 'mitfilmex' ),
        'search_items'          => __( 'Search Payout', 'mitfilmex' ),
        'not_found'             => __( 'Not found', 'mitfilmex' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'mitfilmex' ),
        'featured_image'        => __( 'Featured Image', 'mitfilmex' ),
        'set_featured_image'    => __( 'Set featured image', 'mitfilmex' ),
        'remove_featured_image' => __( 'Remove featured image', 'mitfilmex' ),
        'use_featured_image'    => __( 'Use as featured image', 'mitfilmex' ),
        'insert_into_item'      => __( 'Insert into royalty', 'mitfilmex' ),
        'uploaded_to_this_item' => __( 'Uploaded to this royalty', 'mitfilmex' ),
        'items_list'            => __( 'Payouts list', 'mitfilmex' ),
        'items_list_navigation' => __( 'Payouts list navigation', 'mitfilmex' ),
        'filter_items_list'     => __( 'Filter royalties list', 'mitfilmex' ),
    );
    $args = array(
        'label'                 => __( 'Payout', 'mitfilmex' ),
        'description'           => __( 'Used to manage royalty payouts', 'mitfilmex' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'revisions' ),
        'hierarchical'          => false,
        'public'                => true,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 22,
        'menu_icon'             => 'dashicons-money',
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'payouts' ),
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => true,
        'can_export'            => true,
        'has_archive'           => true,
        'exclude_from_search'   => false,
        'publicly_queryable'    => true,
        'capability_type'       => 'page',
        'show_in_rest'          => true,
        'rest_base'          => 'payouts'
    );
    register_post_type( 'payout', $args );

}
add_action('init','mitfilmex_post_types', 0);


function mitfilmex_taxonomies () {

    // ROYALTY TYPE TAXONOMY
    $labels = array(
        'name'                       => _x( 'Royalty Types', 'Taxonomy General Name', 'mitfilmex' ),
        'singular_name'              => _x( 'Royalty Type', 'Taxonomy Singular Name', 'mitfilmex' ),
        'menu_name'                  => __( 'Royalty Types', 'mitfilmex' ),
        'all_items'                  => __( 'All Royalty Types', 'mitfilmex' ),
        'parent_item'                => __( 'Parent Royalty Type', 'mitfilmex' ),
        'parent_item_colon'          => __( 'Parent Royalty Type:', 'mitfilmex' ),
        'new_item_name'              => __( 'New Royalty Type Name', 'mitfilmex' ),
        'add_new_item'               => __( 'Add New Royalty Type', 'mitfilmex' ),
        'edit_item'                  => __( 'Edit Royalty Type', 'mitfilmex' ),
        'update_item'                => __( 'Update Royalty Type', 'mitfilmex' ),
        'view_item'                  => __( 'View Royalty Type', 'mitfilmex' ),
        'separate_items_with_commas' => __( 'Separate royalty types with commas', 'mitfilmex' ),
        'add_or_remove_items'        => __( 'Add or remove royalty types', 'mitfilmex' ),
        'choose_from_most_used'      => __( 'Choose from the most used', 'mitfilmex' ),
        'popular_items'              => __( 'Popular Royalty Types', 'mitfilmex' ),
        'search_items'               => __( 'Search Royalty Types', 'mitfilmex' ),
        'not_found'                  => __( 'Not Found', 'mitfilmex' ),
        'no_terms'                   => __( 'No royalt types', 'mitfilmex' ),
        'items_list'                 => __( 'Royalty Type list', 'mitfilmex' ),
        'items_list_navigation'      => __( 'Royalty Type list navigation', 'mitfilmex' ),
    );
    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => false,
        'show_tagcloud'              => false,
        'show_in_rest'               => true,
        'query_var'                  => true,
        'rewrite'                    => array( 'slug' => 'royalty-type' )
    );
    register_taxonomy( 'royalty_type_tax', array( 'royalty' ), $args );

/*    //ROYALTY MEDIA TAXONOMY
    $labels = array(
        'name'                       => _x( 'Medias', 'Taxonomy General Name', 'mitfilmex' ),
        'singular_name'              => _x( 'Media', 'Taxonomy Singular Name', 'mitfilmex' ),
        'menu_name'                  => __( 'Medias', 'mitfilmex' ),
        'all_items'                  => __( 'All Medias', 'mitfilmex' ),
        'parent_item'                => __( 'Parent Media', 'mitfilmex' ),
        'parent_item_colon'          => __( 'Parent Media:', 'mitfilmex' ),
        'new_item_name'              => __( 'New Media Name', 'mitfilmex' ),
        'add_new_item'               => __( 'Add New Media', 'mitfilmex' ),
        'edit_item'                  => __( 'Edit Media', 'mitfilmex' ),
        'update_item'                => __( 'Update Media', 'mitfilmex' ),
        'view_item'                  => __( 'View Media', 'mitfilmex' ),
        'separate_items_with_commas' => __( 'Separate medias with commas', 'mitfilmex' ),
        'add_or_remove_items'        => __( 'Add or remove medias', 'mitfilmex' ),
        'choose_from_most_used'      => __( 'Choose from the most used', 'mitfilmex' ),
        'popular_items'              => __( 'Popular Medias', 'mitfilmex' ),
        'search_items'               => __( 'Search Medias', 'mitfilmex' ),
        'not_found'                  => __( 'Not Found', 'mitfilmex' ),
        'no_terms'                   => __( 'No medias', 'mitfilmex' ),
        'items_list'                 => __( 'Media list', 'mitfilmex' ),
        'items_list_navigation'      => __( 'Medias list navigation', 'mitfilmex' ),
    );
    $args = array(
        'labels'                     => $labels,
        'hierarchical'               => true,
        'public'                     => true,
        'show_ui'                    => true,
        'show_admin_column'          => true,
        'show_in_nav_menus'          => false,
        'show_tagcloud'              => false,
        'show_in_rest'               => true,
    );
    register_taxonomy( 'royalty_media_tax', array( 'royalty' ), $args );*/
}
add_action( 'init', 'mitfilmex_taxonomies', 0 );

