<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package mitfilmex
 */

get_header();
get_template_part('template-parts/content', 'page-hero');

$user = wp_get_current_user();


/*
$count = 0;
$count3 = 0;
echo "<h2>Royalties med identiske ID'er</h2>";
$args = array(
    'post_type' => 'royalty',
    'posts_per_page' => -1,
    'meta_query' => array(
        array(
            'key' => 'contract_id',
            'compare' => 'EXISTS',
        ),
    ),
);

$query = new WP_Query($args);
$posts = $query->posts;


if ($posts) {
    $contract_ids = array();
    $duplicate_posts = array();

    // Collect contract_ids and check for duplicates
    foreach ($posts as $post) {
        $contract_id = get_post_meta($post->ID, 'contract_id', true);

        if ($contract_id) {
            if (isset($contract_ids[$contract_id])) {
                $contract_ids[$contract_id][] = $post;
            } else {
                $contract_ids[$contract_id] = array($post);
            }
        }
    }

    // Filter to get only the duplicates
    foreach ($contract_ids as $posts_with_same_contract_id) {
        if (count($posts_with_same_contract_id) > 1) {
            $duplicate_posts = array_merge($duplicate_posts, $posts_with_same_contract_id);
        }
    }

    // Print the post ID, date, and title of the duplicate posts
    foreach ($duplicate_posts as $post) {
        $filenames = get_post_meta($post->ID, 'filenames', true);
        if (is_array($filenames) && count($filenames) >= 1) {
            echo '{<br>';
            echo '"contract-id" : "' . get_post_meta($post->ID, 'contract_id')[0] . '",<br>';
            echo '"production-title" : "' . get_the_title($post->ID) . '",<br>';
            echo '"status" : "' . get_post_meta($post->ID, 'status', true) . '",<br>';
            echo '"royalty-owner" : "' . get_post_meta($post->ID, 'royalty_owner', true) . '",<br>';
            echo '"cpr-nr" : "' . get_post_meta($post->ID, 'cpr_nr', true) . '",<br>';
            echo '"email" : "' . get_post_meta($post->ID, 'user_email', true) . '",<br>';
            $royalty_terms = wp_get_post_terms($post->ID, 'royalty_type_tax');
            $royalty_type = !empty($royalty_terms) ? $royalty_terms[0]->name : '';
            echo '"royalty-type" : "' . $royalty_type . '",<br>';
            echo '"royalty-signing-date" : "' . get_post_meta($post->ID, 'royalty_signing_date', true) . '",<br>';
            echo '"royalty-owner-comment" : "' . get_post_meta($post->ID, 'royalty_owner_comment', true) . '",<br>';
            echo '"number-of-spots" : 0,<br>';
            $user = get_user_by('login', get_post_meta($post->ID, 'cpr_nr', true));
            $user_meta = get_user_meta($user->ID);
            echo '"association" : "' . get_user_meta($user->ID, 'association', true) . '",<br>';
            if(get_user_meta($user->ID, 'dsf_consent', true) == '') {
                echo '"consent" : 0,<br>';
            } else {
                echo '"consent" : ' . get_user_meta($user->ID, 'dsf_consent', true) . ',<br>';
            }

            echo '"filenames" : [<br>';
            foreach ($filenames as $filename) {
                echo '"' . $filename . '",<br>';
            }
            echo ']<br>';

            echo '}<br>';

            echo '<div style="display:flex;justify-content:flex-start; gap:10px;">';
            foreach ($filenames as $filename) { */?><!--
                <img src="https://mit.filmex.dk/wp-content/uploads/contracts/<?php /*= $filename */?>" style="max-width:300px" /><br>
            <?php /*}
            echo '</div>';

            echo '<br><br><br>';

            $count++;
            $count3++;
        }
    }
} else {
    echo 'No posts found.';
}
echo '<hr>';
echo '<hr>';

echo "<h2>Royalties mere end én filupload</h2>";
$count2 = 0;
$args = array(
    'post_type' => 'royalty',
    'posts_per_page' => -1,
);

$query = new WP_Query($args);
$posts = $query->posts;


if ($posts) {
    foreach ($posts as $post) {
        $filenames = get_post_meta($post->ID, 'filenames', true);
            echo '{<br>';
            echo '"contract-id" : "' . get_post_meta($post->ID, 'contract_id', true) . '",<br>';
            echo '"production-title" : "' . get_the_title($post->ID) . '",<br>';
            echo '"status" : "' . get_post_meta($post->ID, 'status', true) . '",<br>';
            echo '"royalty-owner" : "' . get_post_meta($post->ID, 'royalty_owner', true) . '",<br>';
            echo '"cpr-nr" : "' . get_post_meta($post->ID, 'cpr_nr', true) . '",<br>';
            echo '"email" : "' . get_post_meta($post->ID, 'user_email', true) . '",<br>';
            $royalty_terms = wp_get_post_terms($post->ID, 'royalty_type_tax');
            $royalty_type = !empty($royalty_terms) ? $royalty_terms[0]->name : '';
            echo '"royalty-type" : "' . $royalty_type . '",<br>';
            echo '"royalty-signing-date" : "' . get_post_meta($post->ID, 'royalty_signing_date', true) . '",<br>';
            echo '"royalty-owner-comment" : "' . get_post_meta($post->ID, 'royalty_owner_comment', true) . '",<br>';
            echo '"number-of-spots" : 0,<br>';
            $user = get_user_by('login', get_post_meta($post->ID, 'cpr_nr', true));
            $user_meta = get_user_meta($user->ID);
            echo '"association" : "' . get_user_meta($user->ID, 'association', true) . '",<br>';
            if(get_user_meta($user->ID, 'dsf_consent', true) == '') {
                echo '"consent" : 0,<br>';
            } else {
                echo '"consent" : ' . get_user_meta($user->ID, 'dsf_consent', true) . ',<br>';
            }

            echo '"filenames" : [<br>';
            foreach ($filenames as $filename) {
                echo '"' . $filename . '",<br>';
            }
            echo ']<br>';

            echo '}<br>';

            echo '<div style="display:flex;justify-content:flex-start; gap:10px;">';
                foreach ($filenames as $filename) { */?>
                    <img src="https://mit.filmex.dk/wp-content/uploads/contracts/<?php /*= $filename */?>" style="max-width:300px" /><br>
                --><?php /*}
            echo '</div>';

            echo '<br><br><br>';

            $count++;
            $count2++;
    }

} else {
    echo 'No posts found.';
}
echo "Royalties med identiske ID'er: " . $count3 . "<br>";
echo "Royalties mere end én filupload: " . $count2 . "<br>";
echo "Total count: " . $count;
*/


?>


<main id="primary" class="site-main">
    <div class="container">
        <?php
        if (isset($_GET['success_message'])) {
            $success_message = urldecode($_GET['success_message']);
            echo '<div class="feedback-message success">' . $success_message . '</div>';
            echo '<script>window.history.replaceState({}, document.title, window.location.pathname);</script>';
        }


        if (is_user_logged_in()) {
            if (!$user->user_email) {  // If data profile data is missing, show form ?>
                <h3><?= __('We are missing information and consent to retrieve your membership details', 'mitfilmex') ?></h3><!--Vi mangler informationer og samtykke til at indhente dine medlemskabsoplysninger-->
                <p><?= __('Due to the personal data protection regulations (GDPR), Filmex cannot register your membership with the Danish Artist Association or the Danish Musicians Association without your consent. Therefore, you must decide whether Filmex is allowed to register information about your membership.', 'mitfilmex') ?></p>
                <!--Som følge af reglerne om behandling af persondata (GDPR) kan Filmex ikke registrere dit medlemskab af
                    Dansk Artist Forbund eller Dansk Musiker Forbund uden dit samtykke. Du skal derfor tage stilling
                    til, om Filmex må registrere oplysinger om dit medlemskab-->
                <?php get_template_part('template-parts/content', 'update-user-form');
            } else {
                if (is_page('206')) { //Payouts
                    get_template_part('template-parts/content', 'payouts');
                } elseif (is_page('154')) { //Contracts
                    get_template_part('template-parts/content', 'kontrakter');
                } elseif (is_page('36')) { //User Profile ?>
                    <?php get_template_part('template-parts/content', 'update-user-form');
                } else {
                    get_template_part('template-parts/content');
                }
            }
        } else {
            get_template_part('template-parts/content-oauth-login');
        }
        ?>

    </div>
</main><!-- #main -->

</div><!-- #page -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let successMessage = sessionStorage.getItem('formSubmissionSuccess');
        if (successMessage) {
            alert(successMessage); // Or display in your page's content
            sessionStorage.removeItem('formSubmissionSuccess'); // Clear the message
        }
    });
</script>
<?php

get_footer();
