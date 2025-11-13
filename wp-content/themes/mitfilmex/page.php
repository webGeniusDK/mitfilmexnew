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
