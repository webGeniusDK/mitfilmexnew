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
           <h2 style="text-align:center">Vi laver i øjeblikket opdateringer på sitet. Vi er strakts tilbage</h2>
        </div>
    </main><!-- #main -->

    </div><!-- #page -->

<?php

get_footer();
