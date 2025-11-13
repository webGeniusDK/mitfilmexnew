<?php
// require_once ABSPATH . 'wp-content/plugins/your-plugin-folder/Requests/library/Requests.php';
// Requests::register_autoloader();

function check_access(WP_REST_Request $request)
{
    $api_key = WP_API_KEY;
    $key = $request->get_header('key');
    if ($key == $api_key) {
        return true;
    }
    return false;
}

function mitfilmex_get_users()
{
    $args = [
        'role' => 'administrator',
        'orderby' => 'user_nicename',
        'order' => 'ASC'
    ];
    $users = get_users($args);
    return $users;
    // return 'Our awesome endpoint is working';
}

function mitfilmex_get_payouts()
{
    $args = [
        'numberposts' => -1,
        'post_type' => 'payout',
    ];

    $payouts = get_posts($args);

    $data = [];
    $i = 0;

    foreach ($payouts as $payout) {
        $data[$i]['payout_id'] = $payout->ID;
        $data[$i]['payout_amount'] = get_field('payout_amount', $data[$i]['payout_id']);
        $data[$i]['payout_date'] = get_field('payout_date', $data[$i]['payout_id']);
        $data[$i]['user_cpr'] = get_field('user_cpr', $data[$i]['payout_id']);
        $i++;
    }
    return $data;
}

function mitfilmex_get_payout($slug)
{
    return $slug['slug'];
}

function mitfilmex_create_payout(WP_REST_Request $request)
{
    $json = $request->get_json_params();
    $payout_id = $json['payout_id'];
    $payout_amount = $json['payout_amount'] / 100;
    $payout_date = $json['payout_date'];
    $payout_cpr = $json['cpr_number'];

//    $user = get_user_by('login', $payout_cpr);

//    if ($user) {
        //create payout post and assign payout to this
        $post_id = wp_insert_post(array(
            'post_type' => 'payout',
            'post_title' => 'Udbetaling' . ": " . $user->user_login,
            'post_content' => '',
            'post_status' => 'publish',
            'comment_status' => 'closed',
            'ping_status' => 'closed',
        ));
        add_post_meta($post_id, 'payout_id', $payout_id);
        add_post_meta($post_id, 'payout_amount', $payout_amount);
        add_post_meta($post_id, 'payout_date', $payout_date);
        add_post_meta($post_id, 'user_cpr', $payout_cpr);

        return new WP_REST_Response(
            array(
                'status' => 200,
                'response' => 'payout_created',
                'body_response' => __('Receiver identified and payout successfully created.', 'mitfilmex')
            )
        );
//    } else {
//        return new WP_Error(
//            'user_not_found',
//            __('No user with the requested CPR number found.', 'mitfilmex'),
//            array('status' => 404)
//        );
//    }
}

function request_pa_button($request_arr, $button_text, $is_button) { ?>
    <form id="request-pa-form" enctype="multipart/form-data" method="POST" action="<?php echo admin_url('admin-ajax.php') ?>">
        <input type="hidden" name="cpr_nr" value="<?= $request_arr['user_cpr'] ?>">
        <input type="hidden" name="document_id" value="<?= $request_arr['document_id'] ?>">
        <input type="hidden" name="specification_type" value="<?= $request_arr['specification_type'] ?>">
        <input type="hidden" name="action" value="request_pa_for_email">
        <input type="submit" class="<?= $is_button ? 'button' : 'link' ?>" value="<?= sprintf(__($button_text, 'mitfilmex'), $request_arr['specification_type']) ?>">
    </form>
<?php }


/*********************************************************************
 * REQUEST POWER AUTOMATE FOR EMAIL
 **********************************************************************/
add_action('wp_ajax_request_pa_for_email', 'request_pa_for_email');
function request_pa_for_email()
{
    $url = PA_URL_SEND_DOCUMENT;

    $body = array(
        'document_id' => $_POST['document_id'],
        'cpr_nr' => $_POST['cpr_nr'],
        'specification_type' => $_POST['specification_type']
    );
    $body = wp_json_encode($body);

    global $wp;
    $current_url = home_url($wp->request);

    send_request($url, $body, 'Anmodning modtage. Tjek din indbakke.', $current_url);
}


/*********************************************************************
 * SEND USER UPDATE TO POWER AUTOMATE
 **********************************************************************/

add_action('wp_ajax_update_user_data', 'update_user_data');
function update_user_data()
{
    $current_url = $_POST['current_url'];
    $user = get_user_by('login', $_POST['cpr_nr']);
    $url = PA_URL_RIGHTSHOLDER_CHANGES;

    $user_name = $_POST['user_firstname'] . ' ' . $_POST['user_lastname'];
    $body = array(
        'cpr_nr' => $_POST['cpr_nr'],
        'name' => $user_name,
        'email' => $_POST['user_email'],
        'association' => $_POST['user_association'],
        'dsf_content' => $_POST['dsf_consent']
    );
    $user_email = array(
        'ID' => $user->ID,
        'user_email' => $_POST['user_email'],
        'display_name' => $user_name,
    );
    wp_update_user($user_email);
    update_user_meta($user->ID, 'first_name', $_POST['user_firstname']);
    update_user_meta($user->ID, 'last_name', $_POST['user_lastname']);
    update_user_meta($user->ID, 'association', $_POST['user_association']);
    update_user_meta($user->ID, 'dsf_consent', $_POST['dsf_consent']);

    send_request($url, $body, 'Brugerinformation opdateret.', $current_url);
}

/*********************************************************************
 * RECEIVE USER UPDATE FROM POWER AUTOMATE
 **********************************************************************/

function mitfilmex_user_update(WP_REST_Request $request)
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
    $user = get_user_by('login', $cpr_nr);

    if ($user) {
        //Update the user
        $user_data = array(
            'ID' => $user->ID,
            'user_login' => $cpr_nr,
            'user_firstname' => $first_name,
            'user_lastname' => $last_name,
            'user_email' => $email
        );
        wp_update_user($user_data);
        update_user_meta($user->ID, 'association', $association);
        update_user_meta($user->ID, 'dsf_consent', $dsf_consent);

        return new WP_REST_Response(
            array(
                'status' => 200,
                'response' => 'filmex_user_updated',
                'body_response' => __('User identified and updated.', 'mitfilmex')
            )
        );
    } else {
        $status = mitfilmex_create_user($cpr_nr, $email, $name, $association, $dsf_consent);
        if ($status = 1) {
            return new WP_REST_Response(
                array(
                    'status' => 200,
                    'response' => 'filmex_user_created',
                    'body_response' => __('User created.', 'mitfilmex')
                )
            );
        } else {       
            return new WP_Error(
                'user_not_found',
                __('No user with the requested CPR number found.', 'mitfilmex'),
                array('status' => 404)
            );
        }
    }

}

/**********************************************************************
 * CREATE USER WHEN UPDATE FAILS
 **********************************************************************/
function mitfilmex_create_user($cpr_nr, $email, $name, $association, $dsf_consent)
{

    $name_parts = preg_split("/[\s,]+/", $name);
    $first_name = $name_parts[0];
    $last_name = array_slice($name_parts, -1)[0];
        
    $role = 'rights-holder';
 
    // Define the user data.
    $user_data = array(
        'user_login' => $cpr_nr,
        'user_pass'  => base64_encode('password that will never get used!'),
        'user_email' => $email,
        'role'       => $role,
        'first_name' => $first_name, 
        'last_name'  => $last_name,
        'display_name' => $name,
    );

    // Create the user.
    $user_id = wp_insert_user( $user_data );

    if ( is_wp_error( $user_id ) ) {
        // If an error occurs during user creation, handle it here.
        return -1;
    } else {
        // User created successfully.
        // You can perform additional actions here if needed.
        update_user_meta($user_id, 'association', $association);
        update_user_meta($user_id, 'dsf_consent', $dsf_consent);
        return 1;
    }
}

/*********************************************************************
 * SEND REQUEST
 **********************************************************************/
function send_request($url, $body, $success_message, $redirect_url)
{
    $body = wp_json_encode($body);

    $response = wp_remote_post($url,
        array(
            'headers' => array(
                'Bearer' => PA_BEARER_TOKEN,
                'Content-Type' => 'application/json'
            ),
            'body' => $body
        )
    );
    request_response_handling_redirect($response, $success_message, $redirect_url);
}

/*********************************************************************
 * REQUEST RESPONSE HANDLING REDIRECT
 **********************************************************************/

function request_response_handling_redirect($response, $success_message, $redirect_url)
{
    if (is_wp_error($response)) {
        $error_message = $response->get_error_message();
        echo "Noget gik galt: $error_message";
    } else {
        $current_url = add_query_arg(array('success_message' => urlencode($success_message)), $redirect_url);
        wp_safe_redirect($current_url);
        exit;
    }
}

/*********************************************************************
 * REQUEST RESPONSE HANDLING
 **********************************************************************/

function request_response_handling($response)
{
    if (is_wp_error($response)) {
        $error_message = $response->get_error_message();
        echo "Something went wrong: $error_message";
    } else {
        echo 'Response:<pre>';
        print_r($response);
        echo '</pre>';

        wp_redirect('/');
        exit;
    }
}


add_action('rest_api_init', function () {

    register_rest_route('mitfilmex/v1', 'payouts', array(
        'methods' => 'GET',
        'callback' => 'mitfilmex_get_payouts',
        'permission_callback' => 'check_access'
    ));

    register_rest_route('mitfilmex/v1', 'payouts/(?P<slug>[a-zA-Z0-9-]+)', array(
        'methods' => 'GET',
        'callback' => 'mitfilmex_get_payout',
        'permission_callback' => 'check_access'
    ));

    // Endpoint to add or update a DSF user on the site
    register_rest_route('mitfilmex/v1', 'create-payout', array(
        'methods' => 'POST',
        'callback' => 'mitfilmex_create_payout',
        'permission_callback' => 'check_access'
    ));

    register_rest_route('mitfilmex/v1', 'mitfilmex-user-update', array(
        'methods' => 'POST',
        'callback' => 'mitfilmex_user_update',
        'permission_callback' => 'check_access'
    ));
});


/*********************************************************************
 * MULTI-FILE UPLOAD
 **********************************************************************/


add_action('wp_ajax_upload_contract_files', 'upload_contract_files_callback');
add_action('wp_ajax_nopriv_upload_contract_files', 'upload_contract_files_callback');

function upload_contract_files_callback()
{
    if (isset($_POST['nonce']) && check_ajax_referer('upload_contract_files', 'nonce', false)) {
        // Nonce is valid, process the file upload here

        // Example code to handle the file upload
        if (isset($_FILES['files'])) {
            $files = $_FILES['files'];

            $upload_dir = wp_upload_dir();
            $target_dir = $upload_dir['basedir'] . '/contracts/';

            foreach ($files['tmp_name'] as $key => $tmp_name) {
                $file_name = $files['name'][$key];
                $file_path = $target_dir . $file_name;

                move_uploaded_file($tmp_name, $file_path);
            }

            // Return a success response
            wp_send_json_success('File upload successful.');
        } else {
            // No files were uploaded
            wp_send_json_error('No files were uploaded.');
        }
    } else {
        // Nonce verification failed
        wp_send_json_error('Invalid nonce.' . $_POST['nonce']);
    }


    wp_die();
}


add_action('wp_ajax_contract_form_submit', 'contract_form_submit_callback');
add_action('wp_ajax_nopriv_contract_form_submit', 'contract_form_submit_callback');

function contract_form_submit_callback()
{

    if (isset($_POST['action']) && $_POST['action'] === 'contract_form_submit' && wp_verify_nonce($_POST['contract_form_submit_nonce'], 'contract_form_submit_nonce')) {

        $url = PA_URL_SEND_CONTRACT_AND_DATA;

        $upload_dir = wp_upload_dir();
        $target_dir = $upload_dir['basedir'] . '/contracts/';
        $filenames = [];
        $contract_id = $_POST['contract_id'];

        $post_id = wp_insert_post(array(
            'post_type' => 'royalty',
            'post_title' => sanitize_text_field($_POST['production_title']),
            'post_content' => '',
            'post_status' => 'publish',
            'comment_status' => 'closed',
            'ping_status' => 'closed',
        ));
        add_post_meta($post_id, 'contract_id', $contract_id);
        add_post_meta($post_id, 'status', 'new');
        add_post_meta($post_id, 'royalty_owner', $_POST['royalty_owner']);
        add_post_meta($post_id, 'cpr_nr', $_POST['cpr_nr']);
        add_post_meta($post_id, 'user_email', $_POST['user_email']);
        wp_set_object_terms( $post_id, get_term( $_POST['royalty_type'] )->name, 'royalty_type_tax' );
        //wp_set_object_terms( $post_id, get_term( $_POST['royalty_media'] )->name, 'royalty_media_tax' );
        //add_post_meta($post_id, 'royalty_fee', $_POST['royalty_fee']);
        add_post_meta($post_id, 'royalty_signing_date', $_POST['royalty_signing_date']);
        add_post_meta($post_id, 'royalty_owner_comment', $_POST['royalty_owner_comment']);
        add_post_meta($post_id, 'filenames', $filenames);


        // Generate a random boundary string
        $boundary = '-------' . uniqid();

        // Set the proper Content-Type header
        $headers = array(
            // 'Content-Type' => 'multipart/form-data',
            'Content-Type' => 'multipart/form-data; boundary=' . $boundary,
            // 'Content-Type' => 'multipart/*',
        );
        
        // Build the request body with the multipart data
        $data = '--' . $boundary . "\r\n"
            . 'Content-Disposition: form-data; name="bearer"' . "\r\n\r\n"
            . PA_BEARER_TOKEN . "\r\n";

        
        foreach ($_FILES['files']['name'] as $key => $file) {
            $filenames[] = basename( $target_dir . $file);
        }

        $json_data = array(
            "contract-id" => $contract_id,
            "production-title" => sanitize_text_field($_POST['production_title']),
            "status" => "new",
            "royalty-owner" => $_POST['royalty_owner'],
            "cpr-nr" => $_POST['cpr_nr'],
            "email" => $_POST['user_email'],
            "royalty-type" => $_POST['royalty_type'],
            "royalty-signing-date" => $_POST['royalty_signing_date'],
            "royalty-owner-comment" => sanitize_text_field($_POST['royalty_owner_comment']),
            "association" => $_POST['association'],
            "consent" => (int)$_POST['consent'],
            "number-of-spots" => (int)$_POST['number_of_spots'],
            "filenames" => $filenames
        );
        $data .= '--' . $boundary . "\r\n"
            . 'Content-Disposition: form-data; name="data"' . "\r\n\r\n"
            . json_encode($json_data, JSON_UNESCAPED_SLASHES) . "\r\n";

        // Add files to the request body
        foreach ($_FILES['files']['name'] as $key => $file) {
            $file_entry = 'file' . ($key + 1);
            $file_path = $target_dir . $file;
            $file_content = file_get_contents($file_path);
        // foreach ($files as $name => $file_path) {
        //     $file_content = file_get_contents($file_path);
            $data .= '--' . $boundary . "\r\n"
                    . 'Content-Disposition: form-data; name="' . $key . '"; filename="' . basename($file_path) . '"' . "\r\n"
                    . 'Content-Type: application/octet-stream' . "\r\n\r\n"
                    . $file_content . "\r\n";
        }

        $data .= '--' . $boundary . '--';

        $args = array(
            'method' => 'POST',
            'timeout' => 30,
            'redirection' => 5,
            'httpversion' => '1.0',
            'blocking' => true,
            'headers' => $headers,
            'body' => $data,
            'cookies' => array(),
        );

        $response = wp_remote_post($url, $args);
        request_response_handling_redirect($response, 'Afsendelse af kontrakt gennemført!', site_url());

        wp_send_json_success('Form afsendelse gennemført!');

    } else {
        // Send an error response
        wp_send_json_error('Ugyldig afsendelse af form.');
    }

    wp_die(); // Terminate the script after processing the AJAX request
}

























