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
    $payout_amount = $json['payout_amount'];
    $payout_date = $json['payout_date'];
    $payout_cpr = $json['cpr_number'];

    // $user = get_user_by('login', $payout_cpr);

    //if ($user) {
        //create payout post and assign payout to this
        $post_id = wp_insert_post(array(
            'post_type' => 'payout',
            'post_title' => 'Udbetaling' . ": " . $payout_cpr,//$user->user_login,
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
    //} else {
    //    return new WP_Error(
    //        'user_not_found',
    //        __('No user with the requested CPR number found.', 'mitfilmex'),
    //        array('status' => 404)
    //    );
    //}
}

function request_pa_button($request_arr, $button_text, $is_button): void
{ ?>
    <?php $unique_id = 'request-pa-form-' . wp_generate_uuid4(); ?>
    <form id="<?php echo $unique_id; ?>" class="request-pa-form" enctype="multipart/form-data" method="POST" action="<?php echo admin_url('admin-ajax.php'); ?>">
        <input type="hidden" name="cpr_nr" value="<?php echo $request_arr['user_cpr']; ?>">
        <input type="hidden" name="document_id" value="<?php echo $request_arr['document_id']; ?>">
        <input type="hidden" name="specification_type" value="<?php echo $request_arr['specification_type']; ?>">
        <input type="hidden" name="action" value="request_pa_for_email">
        <button id="request-pa-trigger-<?php echo $unique_id; ?>" class="<?php echo $is_button ? 'button' : 'link'; ?>"><?php echo sprintf(__($button_text, 'mitfilmex'), $request_arr['specification_type']); ?></button>
    </form>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            const formId = '#<?php echo $unique_id; ?>';
            const buttonId = '#request-pa-trigger-<?php echo $unique_id; ?>';
            const confirmButtonId = 'confirm-submit-<?php echo $unique_id; ?>';
            const specificationType = '<?php echo $request_arr['specification_type']; ?>' === 'payout' ? 'bilag' : 'kontrakt';

            let globalRequestRunning = false;

            $(document).on('submit', formId, function(e) {
                e.preventDefault();
                e.stopPropagation();
                showConfirmationModal();
                return false;
            });
            let currentModal = null;

            function showConfirmationModal() {
                const confirmationMessage = '<p>Vil du have tilsendt ' + specificationType + ' på e-mail?</p>';
                const confirmationContent = '<div class="confirmation-modal-content">' + confirmationMessage +
                    '<button id="' + confirmButtonId + '" class="confirmation-modal-button">Ja tak</button>' +
                    '</div>';

                // Open the modal and store its instance
                currentModal = lity(confirmationContent);

                // Remove any existing event listeners to prevent duplication
                $(document).one('click', '#' + confirmButtonId, function() {
                    if (currentModal && typeof currentModal.close === 'function') {
                        currentModal.close();
                    }
                    sendAjaxRequest();
                });
            }


            function sendAjaxRequest() {
                console.log("Sending AJAX request");
                // Ensure only one AJAX request is in progress
                if (globalRequestRunning) {
                    console.log("Global request is already in progress");
                    return;
                }

                globalRequestRunning = true;

                $.ajax({
                    url: $(formId).attr('action'),
                    type: 'POST',
                    dataType: 'json', // Expect JSON response
                    data: $(formId).serialize(),
                    success: function(response) {
                        console.log("AJAX request successful", response);
                        lity('<div class="success-modal-content"><div>' + response.data.message + '</div></div>');
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX request failed", status, error);
                        lity('<div class="error-modal-content"><div>Error occurred: ' + error + '</div></div>');
                    },
                    complete: function() {
                        // Reset the flag so the request can be sent again in the future
                        globalRequestRunning = false;
                        $(buttonId).prop('disabled', false);
                    }
                });
            }

        });

    </script>



<?php }



/*********************************************************************
 * REQUEST POWER AUTOMATE FOR EMAIL
 **********************************************************************/
add_action('wp_ajax_request_pa_for_email', 'request_pa_for_email');
function request_pa_for_email() {
    $url = PA_URL_SEND_DOCUMENT;

    $body = array(
        'document_id' => $_POST['document_id'],
        'cpr_nr' => $_POST['cpr_nr'],
        'specification_type' => $_POST['specification_type'],
    );

    $response = wp_remote_post($url, array(
        'method'    => 'POST',
        'headers'   => array(
            'Bearer' => PA_BEARER_TOKEN,
            'Content-Type'  => 'application/json',
        ),
        'body' => wp_json_encode($body),
        'data_format' => 'body',
    ));

    if (is_wp_error($response)) {
        $error_message = $response->get_error_message();
        wp_send_json_error(['message' => "Noget gik galt: $error_message"]);
    } else {
        $response_body = wp_remote_retrieve_body($response);
        $decoded_response = json_decode($response_body, true); // Decode JSON response if needed

        wp_send_json_success(['message' => 'Anmodning modtaget. Dit bilag er sendt til din e-mailadresse fra regnskab@mitfilmex.dk', 'data' => $decoded_response]);
    }
}


/*********************************************************************
 * SEND USER UPDATE TO POWER AUTOMATE
 **********************************************************************/

add_action('wp_ajax_update_user_data', 'update_user_data');
add_action('wp_ajax_update_user_data', 'update_user_data');
function update_user_data() {
    // 1) Perform your user checks & updates
    $current_url = $_POST['current_url'];
    $user = get_user_by('login', $_POST['cpr_nr']);
    $new_email = $_POST['user_email'];

    // Example: early error with JSON
    if (email_exists($new_email) && $user->user_email !== $new_email) {
        wp_send_json_error([
            'message' => __('This email address is already in use.', 'mitfilmex')
        ]);
    }

    // 2) Update user
    wp_update_user([
        'ID'           => $user->ID,
        'user_email'   => $new_email,
        'display_name' => $_POST['user_firstname'] . ' ' . $_POST['user_lastname'],
    ]);
    update_user_meta($user->ID, 'first_name',  $_POST['user_firstname']);
    update_user_meta($user->ID, 'last_name',   $_POST['user_lastname']);
    update_user_meta($user->ID, 'association', $_POST['user_association']);
    update_user_meta($user->ID, 'dsf_consent', $_POST['dsf_consent']);

    $url  = PA_URL_RIGHTSHOLDER_CHANGES;
    $body = [
        'cpr_nr'      => $_POST['cpr_nr'],
        'name'        => $_POST['user_firstname'] . ' ' . $_POST['user_lastname'],
        'email'       => $new_email,
        'association' => $_POST['user_association'],
        'dsf_consent' => ($_POST['dsf_consent'] == 1 ? "True" : "False"),
    ];

    $response = wp_remote_post($url, [
        'headers' => [
            'Bearer'       => PA_BEARER_TOKEN,
            'Content-Type' => 'application/json'
        ],
        'body' => wp_json_encode($body),
    ]);
error_log('Response: ' . print_r($response, true));
    if (is_wp_error($response)) {
        error_log('Error: ' . $response->get_error_message());
        wp_send_json_error([
            'message' => 'Noget gik galt: ' . $response->get_error_message()
        ]);
    } else {
        // Return success JSON
        wp_send_json_success([
            'message' => __('Brugerinformation opdateret.', 'mitfilmex'),
            'data'    => wp_remote_retrieve_body($response),
        ]);
    }
}



/*********************************************************************
 * RECEIVE USER UPDATE FROM POWER AUTOMATE
 **********************************************************************/

function mitfilmex_user_update(WP_REST_Request $request) {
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



    if ($user) {  // Is there a user with the same CPR number, then update that user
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
    } else {  // If not, create a new user with the received CPR number and other information
        $new_user_data = array( //Since this is a new post we don't need to specify an ID
            'user_login' => $cpr_nr,
            'user_firstname' => $first_name,
            'user_lastname' => $last_name,
            'user_email' => $email
        );
        $new_user_id = wp_insert_user($new_user_data);

        if (is_wp_error($new_user_id)) {
            echo 'Error: ' . $new_user_id->get_error_message();
        } else {
            update_user_meta($new_user_id, 'association', $association);
            update_user_meta($new_user_id, 'dsf_consent', $dsf_consent);
            echo 'User created successfully with user ID ' . $new_user_id . ', and assigned meta information.';
        }



        return new WP_Error(
            'user_not_found',
            __('No user with the requested CPR number found.', 'mitfilmex'),
            array('status' => 404)
        );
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

        if (isset($_FILES['files'])) {
            $files = $_FILES['files'];
            $uploaded_files = [];

            $upload_dir = wp_upload_dir();
            $target_dir = $upload_dir['basedir'] . '/contracts/';

            $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];

            foreach ($_FILES['files']['type'] as $key => $type) {
                if (!in_array($type, $allowed_types)) {
                    wp_send_json_error('One or more files are not of the allowed types.');
                    wp_die();
                }
            }
            $current_user  = wp_get_current_user();
            $user_name = $current_user->user_login;

            foreach ($files['tmp_name'] as $key => $tmp_name) {
                $originalFileName = $files['name'][$key];
                $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION); // Get the file extension
                $fileNameWithoutExtension = pathinfo($originalFileName, PATHINFO_FILENAME); // Get the filename without its extension

                $sanitizedFileNameWithoutExtension = strtolower($fileNameWithoutExtension);
                $sanitizedFileNameWithoutExtension = str_replace(" ", "_", $sanitizedFileNameWithoutExtension);
                $sanitizedFileNameWithoutExtension = str_replace(['"', "'"], '', $sanitizedFileNameWithoutExtension);
                $sanitizedFileNameWithoutExtension = preg_replace('/[^a-zA-Z0-9-_\.]/', '', $sanitizedFileNameWithoutExtension);

                $uniqueFileName = $sanitizedFileNameWithoutExtension . '_' . uniqid() . '.' . strtolower($fileExtension);

                $file_path = $target_dir . $uniqueFileName; // Use the unique filename for the file path
                error_log("Generated unique file name: " . $uniqueFileName);
                if (move_uploaded_file($tmp_name, $file_path)) {
                    $uploaded_files[] = $uniqueFileName; // Add the uniquely named file to the array
                }
            }
            if (!empty($uploaded_files)) {
                wp_send_json_success(['message' => 'File upload successful.', 'uploaded_files' => $uploaded_files]);
            } else {
                wp_send_json_error('File upload failed.');
            }
        } else {
            wp_send_json_error('No files were uploaded.');
        }
    } else {
        // Nonce verification failed
        wp_send_json_error('Invalid nonce.' . $_POST['nonce']);
    }


    wp_die();
}

add_action('wp_ajax_delete_uploaded_file', 'delete_uploaded_file_callback');
add_action('wp_ajax_nopriv_delete_uploaded_file', 'delete_uploaded_file_callback');

function delete_uploaded_file_callback() {
    if (isset($_POST['nonce']) && wp_verify_nonce($_POST['nonce'], 'delete_uploaded_file_nonce')) {
        if (isset($_POST['fileName'])) {
            $fileName = sanitize_file_name($_POST['fileName']);
            $upload_dir = wp_upload_dir();
            $file_path = $upload_dir['basedir'] . '/contracts/' . $fileName;

            // Check if file exists and delete it
            if (file_exists($file_path) && unlink($file_path)) {
                wp_send_json_success('File deleted successfully.');
            } else {
                wp_send_json_error('File deletion failed.');
            }
        } else {
            wp_send_json_error('No file name provided.');
        }
    } else {
        wp_send_json_error('Nonce verification failed.');
    }

    wp_die();
}


add_action('wp_ajax_test_form_submit', 'test_form_submit_callback');
add_action('wp_ajax_nopriv_test_form_submit', 'test_form_submit_callback');
function test_form_submit_callback() {
    // Check for nonce security
    if (isset($_POST['contract_form_submit_nonce']) && wp_verify_nonce($_POST['contract_form_submit_nonce'], 'contract_form_submit_nonce')) {
        // Do something simple here, like returning a success message
        wp_send_json_success('Nonce verified. Test form submit handler reached successfully.');
    } else {
        // Send an error if the nonce check fails
        wp_send_json_error('Nonce verification failed.');
    }

    wp_die(); // Ensure to terminate the AJAX request properly
}


add_action('wp_ajax_contract_form_submit', 'contract_form_submit_callback');
add_action('wp_ajax_nopriv_contract_form_submit', 'contract_form_submit_callback');

function contract_form_submit_callback() {
    if (isset($_POST['action']) && $_POST['action'] === 'contract_form_submit' && wp_verify_nonce($_POST['contract_form_submit_nonce'], 'contract_form_submit_nonce')) {

        $url = PA_URL_SEND_CONTRACT_AND_DATA;

        $uploaded_files = $_POST['uploaded_files'] ?? array();

        $upload_dir = wp_upload_dir();
        $target_dir = $upload_dir['basedir'] . '/contracts/';
        $filenames = [];
        foreach ($uploaded_files as $uploaded_file) {
            error_log("Preparing to send file: " . $uploaded_file);
            $filenames[] = $uploaded_file;
        }
        $contract_id = $_POST['contract_id']; // No need to sanitize as it's autogenerated

        $production_title = custom_sanitize_text_field($_POST['production_title']);
        $royalty_owner_comment = custom_sanitize_text_field($_POST['royalty_owner_comment']);

        $post_id = wp_insert_post(array(
            'post_type' => 'royalty',
            'post_title' => $production_title,
            'post_content' => '',
            'post_status' => 'publish',
            'comment_status' => 'closed',
            'ping_status' => 'closed',
        ));

        if (is_wp_error($post_id)) {
            error_log("Failed to create post: " . $post_id->get_error_message());
            wp_send_json_error('Failed to create post.');
            wp_die();
        }

        // Add metadata and taxonomy terms
        add_post_meta($post_id, 'contract_id', $contract_id);
        add_post_meta($post_id, 'status', 'new');
        add_post_meta($post_id, 'royalty_owner', sanitize_text_field($_POST['royalty_owner']));
        add_post_meta($post_id, 'cpr_nr', sanitize_text_field($_POST['cpr_nr']));
        add_post_meta($post_id, 'user_email', sanitize_email($_POST['user_email']));
        wp_set_object_terms($post_id, sanitize_text_field($_POST['royalty_type']), 'royalty_type_tax');
        add_post_meta($post_id, 'royalty_signing_date', sanitize_text_field($_POST['royalty_signing_date']));
        add_post_meta($post_id, 'royalty_owner_comment', $royalty_owner_comment);
        add_post_meta($post_id, 'filenames', $filenames);

        error_log("Filename Array: " . print_r($filenames, true));

        // Generate a random boundary string
        $boundary = '-------' . uniqid();

        // Set the proper Content-Type and Authorization headers
        $headers = array(
            'Content-Type' => 'multipart/form-data; boundary=' . $boundary,
            'Bearer' => PA_BEARER_TOKEN,
        );

        // Build the request body with the multipart data
        $data = '--' . $boundary . "\r\n"
            . 'Content-Disposition: form-data; name="data"' . "\r\n\r\n"
            . json_encode(array(
                "contract-id" => $contract_id,
                "production-title" => $production_title,
                "status" => "new",
                "royalty-owner" => sanitize_text_field($_POST['royalty_owner']),
                "cpr-nr" => sanitize_text_field($_POST['cpr_nr']),
                "email" => sanitize_email($_POST['user_email']),
                "royalty-type" => sanitize_text_field($_POST['royalty_type']),
                "royalty-signing-date" => sanitize_text_field($_POST['royalty_signing_date']),
                "royalty-owner-comment" => $royalty_owner_comment,
                "association" => sanitize_text_field($_POST['association']),
                "consent" => (int)$_POST['consent'],
                "number-of-spots" => 0,
                "filenames" => $filenames
            ), JSON_UNESCAPED_SLASHES) . "\r\n";

        foreach ($filenames as $key => $filename) {
            error_log("Appending file: {$filename}");
            $file_path = $target_dir . $filename;
            if (file_exists($file_path)) {
                error_log("File exists and will be included in the request: " . $filename);
                $file_content = file_get_contents($file_path);
                $data .= "--{$boundary}\r\n";
                $data .= "Content-Disposition: form-data; name=\"file_{$key}\"; filename=\"{$filename}\"\r\n";
                $data .= "Content-Type: application/octet-stream\r\n\r\n";
                $data .= $file_content . "\r\n";
            } else {
                error_log("File does not exist and will not be included: " . $filename);
            }
        }
        $data .= "--{$boundary}--";

        // WP Remote Post Arguments
        $args = array(
            'method'      => 'POST',
            'timeout'     => 45,
            'redirection' => 5,
            'httpversion' => '1.0',
            'blocking'    => true,
            'headers'     => $headers,
            'body'        => $data,
            'cookies'     => array(),
        );

        error_log("Complete request data: " . $data);

        // Send the request
        $response = wp_remote_post($url, $args);

        if (is_wp_error($response)) {
            $error_message = $response->get_error_message();
            error_log("Failed to send data to external service: $error_message");
            wp_send_json_error('Failed to send data to external service: ' . $error_message);
            wp_die();
        }

        $response_code = wp_remote_retrieve_response_code($response);
        $response_body = wp_remote_retrieve_body($response);

        error_log('Response code: ' . $response_code);
        error_log('Response body: ' . $response_body);

        if ($response_code == 200) {
            wp_send_json_success([
                'message' => __('Contract Upload Completed Successfully!', 'mitfilmex'),
                'data'    => $response_body,
            ]);
        } else {
            error_log('Unexpected response code or content: ' . $response_code . ' - ' . $response_body);
            wp_send_json_error('Unexpected response from external service');
        }

    } else {
        wp_send_json_error('Invalid form submission.');
    }

    wp_die(); // Terminate the script after processing the AJAX request
}

/*********************************************************************
 * CONTRACT FILES CLEANUP CRON JOB
 *********************************************************************/

/**
 * Schedule the contract files cleanup cron job
 */
function schedule_contract_files_cleanup() {
    if (!wp_next_scheduled('cleanup_old_contract_files')) {
        wp_schedule_event(time(), 'daily', 'cleanup_old_contract_files');
    }
}
add_action('wp', 'schedule_contract_files_cleanup');

/**
 * Hook the cleanup function to the scheduled event
 */
add_action('cleanup_old_contract_files', 'cleanup_old_contract_files_function');

/**
 * Function to delete contract files older than 3 months
 */
function cleanup_old_contract_files_function() {
    $upload_dir = wp_upload_dir();
    $contracts_dir = $upload_dir['basedir'] . '/contracts/';
    
    // Check if contracts directory exists
    if (!file_exists($contracts_dir) || !is_dir($contracts_dir)) {
        error_log('Contract files cleanup: Contracts directory does not exist - ' . $contracts_dir);
        return;
    }
    
    // Calculate the cutoff date (3 months ago)
    $cutoff_date = strtotime('-3 months');
    
    // Get all files in the contracts directory
    $files = glob($contracts_dir . '*');
    
    if (!$files) {
        error_log('Contract files cleanup: No files found in contracts directory');
        return;
    }
    
    $deleted_count = 0;
    $error_count = 0;
    
    foreach ($files as $file) {
        // Skip if it's not a file (could be a subdirectory)
        if (!is_file($file)) {
            continue;
        }
        
        // Get file modification time
        $file_time = filemtime($file);
        
        if ($file_time === false) {
            error_log('Contract files cleanup: Could not get modification time for file - ' . $file);
            $error_count++;
            continue;
        }
        
        // Delete file if it's older than 3 months
        if ($file_time < $cutoff_date) {
            if (unlink($file)) {
                $deleted_count++;
                error_log('Contract files cleanup: Deleted old file - ' . basename($file) . ' (created: ' . date('Y-m-d H:i:s', $file_time) . ')');
            } else {
                error_log('Contract files cleanup: Failed to delete file - ' . $file);
                $error_count++;
            }
        }
    }
    
    // Log summary
    error_log('Contract files cleanup completed: ' . $deleted_count . ' files deleted, ' . $error_count . ' errors');
}

/**
 * Manual cleanup function for testing/admin use
 * Can be called via admin or for testing purposes
 */
function manual_cleanup_old_contract_files() {
    if (current_user_can('manage_options')) {
        cleanup_old_contract_files_function();
        return 'Contract files cleanup completed. Check error logs for details.';
    } else {
        return 'Insufficient permissions to run cleanup.';
    }
}

/**
 * Unschedule the cron job when deactivating (if needed)
 */
function unschedule_contract_files_cleanup() {
    $timestamp = wp_next_scheduled('cleanup_old_contract_files');
    if ($timestamp) {
        wp_unschedule_event($timestamp, 'cleanup_old_contract_files');
    }
}
// Uncomment the line below if you want to automatically unschedule when theme is deactivated
// register_deactivation_hook(__FILE__, 'unschedule_contract_files_cleanup');

/**
 * Add admin menu for contract files management
 */
function add_contract_files_admin_menu() {
    add_submenu_page(
        'tools.php',
        'Contract Files Cleanup',
        'Contract Files Cleanup',
        'manage_options',
        'contract-files-cleanup',
        'contract_files_cleanup_admin_page'
    );
}
add_action('admin_menu', 'add_contract_files_admin_menu');

/**
 * Admin page for contract files cleanup
 */
function contract_files_cleanup_admin_page() {
    $message = '';
    
    // Handle manual cleanup
    if (isset($_POST['manual_cleanup']) && wp_verify_nonce($_POST['cleanup_nonce'], 'manual_cleanup_nonce')) {
        $message = manual_cleanup_old_contract_files();
    }
    
    // Handle cron job management
    if (isset($_POST['reschedule_cron']) && wp_verify_nonce($_POST['cron_nonce'], 'cron_management_nonce')) {
        // Unschedule existing
        unschedule_contract_files_cleanup();
        // Reschedule
        schedule_contract_files_cleanup();
        $message = 'Cron job rescheduled successfully.';
    }
    
    if (isset($_POST['unschedule_cron']) && wp_verify_nonce($_POST['cron_nonce'], 'cron_management_nonce')) {
        unschedule_contract_files_cleanup();
        $message = 'Cron job unscheduled successfully.';
    }
    
    // Get cron info
    $next_scheduled = wp_next_scheduled('cleanup_old_contract_files');
    $contracts_dir = wp_upload_dir()['basedir'] . '/contracts/';
    $dir_exists = file_exists($contracts_dir) && is_dir($contracts_dir);
    $file_count = 0;
    $old_file_count = 0;
    
    if ($dir_exists) {
        $files = glob($contracts_dir . '*');
        if ($files) {
            $file_count = count(array_filter($files, 'is_file'));
            $cutoff_date = strtotime('-3 months');
            foreach ($files as $file) {
                if (is_file($file) && filemtime($file) < $cutoff_date) {
                    $old_file_count++;
                }
            }
        }
    }
    
    ?>
    <div class="wrap">
        <h1>Contract Files Cleanup Management</h1>
        
        <?php if ($message): ?>
            <div class="notice notice-success is-dismissible">
                <p><?php echo esc_html($message); ?></p>
            </div>
        <?php endif; ?>
        
        <div class="card">
            <h2>Directory Information</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Contracts Directory</th>
                    <td>
                        <code><?php echo esc_html($contracts_dir); ?></code>
                        <?php if ($dir_exists): ?>
                            <span class="dashicons dashicons-yes-alt" style="color: green;"></span> Exists
                        <?php else: ?>
                            <span class="dashicons dashicons-dismiss" style="color: red;"></span> Does not exist
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th scope="row">Total Files</th>
                    <td><?php echo $file_count; ?> files</td>
                </tr>
                <tr>
                    <th scope="row">Files Older than 3 Months</th>
                    <td>
                        <?php echo $old_file_count; ?> files
                        <?php if ($old_file_count > 0): ?>
                            <span style="color: orange;">(ready for cleanup)</span>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
        </div>
        
        <div class="card">
            <h2>Cron Job Status</h2>
            <table class="form-table">
                <tr>
                    <th scope="row">Next Scheduled Run</th>
                    <td>
                        <?php if ($next_scheduled): ?>
                            <?php echo date('Y-m-d H:i:s', $next_scheduled); ?>
                            <span class="dashicons dashicons-yes-alt" style="color: green;"></span> Active
                        <?php else: ?>
                            <span style="color: red;">Not scheduled</span>
                            <span class="dashicons dashicons-dismiss" style="color: red;"></span>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
            
            <form method="post" style="margin-top: 20px;">
                <?php wp_nonce_field('cron_management_nonce', 'cron_nonce'); ?>
                <p>
                    <input type="submit" name="reschedule_cron" class="button button-primary" value="Reschedule Cron Job">
                    <input type="submit" name="unschedule_cron" class="button button-secondary" value="Unschedule Cron Job">
                </p>
            </form>
        </div>
        
        <div class="card">
            <h2>Manual Cleanup</h2>
            <p>Run the cleanup process manually to test or remove old files immediately.</p>
            <form method="post">
                <?php wp_nonce_field('manual_cleanup_nonce', 'cleanup_nonce'); ?>
                <p>
                    <input type="submit" name="manual_cleanup" class="button button-primary" value="Run Manual Cleanup" onclick="return confirm('This will permanently delete files older than 3 months. Are you sure?');">
                </p>
            </form>
        </div>
        
        <div class="card">
            <h2>How It Works</h2>
            <ul>
                <li>The cron job runs daily and checks all files in the <code>/wp-content/uploads/contracts/</code> directory.</li>
                <li>Files older than 3 months (based on file modification time) are automatically deleted.</li>
                <li>All cleanup activities are logged to the WordPress error log.</li>
                <li>The cron job is automatically scheduled when the theme loads.</li>
            </ul>
        </div>
    </div>
    <?php
}






















