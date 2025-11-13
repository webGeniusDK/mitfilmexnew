<?php

/**
 * Register temp API endpoint for importing users and contracts
 */
add_action('rest_api_init', function () {

    register_rest_route('mitfilmex/v1', 'import-user', array(
        'methods' => 'POST',
        'callback' => 'mitfilmex_import_user',
        'permission_callback' => 'check_access'
    ));

    // Endpoint to add or update a DSF user on the site
    register_rest_route('mitfilmex/v1', 'import-user-royalty', array(
        'methods' => 'POST',
        'callback' => 'mitfilmex_import_royalty',
        'permission_callback' => 'check_access'
    ));
});


function mitfilmex_import_royalty(WP_REST_Request $request)
{
    $json = $request->get_json_params();

    $cpr_nr = $json['cpr_number'];
    $title = $json['title'];
    $contract_id = $json['contract_id'];
    $royalty_type = $json['royalty_type'];
    $royalty_signing_date = $json['royalty_signing_date'];
    $royalty_owner_comment = $json['royalty_owner_comment'];

    $user = get_user_by('login', $cpr_nr);

    if ($user) {

        $post_id = wp_insert_post(array(
            'post_type' => 'royalty',
            'post_title' => $title,
            'post_content' => '',
            'post_status' => 'publish',
            'comment_status' => 'closed',
            'ping_status' => 'closed',
        ));

        add_post_meta($post_id, 'contract_id', $contract_id);
        add_post_meta($post_id, 'status', 'new');
        add_post_meta($post_id, 'royalty_owner', $user->display_name);
        add_post_meta($post_id, 'cpr_nr', $cpr_nr);
        add_post_meta($post_id, 'user_email', $user->user_email);
        wp_set_object_terms( $post_id, $royalty_type, 'royalty_type_tax' );
        // wp_set_object_terms( $post_id, get_term( $royalty_type )->name, 'royalty_type_tax' );
        //wp_set_object_terms( $post_id, get_term( $_POST['royalty_media'] )->name, 'royalty_media_tax' );
        //add_post_meta($post_id, 'royalty_fee', $_POST['royalty_fee']);
        add_post_meta($post_id, 'royalty_signing_date', $royalty_signing_date);
        add_post_meta($post_id, 'royalty_owner_comment', $royalty_owner_comment);
        add_post_meta($post_id, 'filenames', 'imported from ML site');

        return new WP_REST_Response(
            array(
                'status' => 200,
                'response' => 'royalty_created',
                'body_response' => __('Receiver identified and royalty successfully created.', 'mitfilmex')
            )
        );
    } else {
        return new WP_Error(
            'user_not_found',
            __('No user with the requested CPR number found.', 'mitfilmex'),
            array('status' => 500)
        );
    }
}

function mitfilmex_import_user(WP_REST_Request $request)
{
    $json = $request->get_json_params();
    $cpr_nr = $json['cpr_nr'];
    $email = $json['user_email'];
    $name = $json['name'];
    $association = $json['user_association'];
    $dsf_consent = $json['dsf_consent'];

    $name_parts = preg_split("/[\s,]+/", $name);
    $first_name = $name_parts[0];
    $last_name = array_slice($name_parts, -1)[0];
        
    // Check if the role "rettighedshaver" exists, otherwise create it.
    $role = 'rights-holder';
    // if ( ! get_role( $role ) ) {
    //     add_role( $role, 'Rettighedshaver', get_role( 'subscriber' )->capabilities );
    // }

    // Define the user data.
    $user_data = array(
        'user_login' => $cpr_nr,
        'user_pass'  => base64_encode('password that will never get used!'),
        'user_email' => $email,
        'role'       => $role,
        'first_name' => $first_name,         // Replace 'First' with the user's first name.
        'last_name'  => $last_name,          // Replace 'Last' with the user's last name.
        'display_name' => $name,     // Replace 'Display' with the user's full name.
    );

    // Create the user.
    $user_id = wp_insert_user( $user_data );

    if ( is_wp_error( $user_id ) ) {
        // If an error occurs during user creation, handle it here.
        return new WP_Error(
            'user_could_not_be_created',
            __('Not possible for us to create the user.', 'mitfilmex'),
            array('status' => 500)
        );
    } else {
        // User created successfully.
        // You can perform additional actions here if needed.
        update_user_meta($user_id, 'association', $association);
        update_user_meta($user_id, 'dsf_consent', $dsf_consent);
        return new WP_REST_Response(
            array(
                'status' => 200,
                'response' => 'filmex_user_created',
                'body_response' => __('User created.', 'mitfilmex')
            )
        );
    }
}