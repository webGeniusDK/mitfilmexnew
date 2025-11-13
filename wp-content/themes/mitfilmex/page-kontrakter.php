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
            <div id="messageContainer"></div>
            <?php if (is_user_logged_in()) {
                if (!$user->user_email) {  // If data profile data is missing, show form ?>
                    <?php get_template_part('template-parts/content', 'update-user-form'); ?>
                <?php } else { ?>
                    <?php get_template_part('template-parts/content', 'kontrakter');
                }
            } else {
                get_template_part('template-parts/content-oauth-login');
            }
            ?>
        </div>
    </main><!-- #main -->

    </div><!-- #page -->
<?php

get_footer();
