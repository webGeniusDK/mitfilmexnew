<?php
/**
 * The header for the theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @package mitfilmex
 */
global $current_user;
wp_get_current_user();

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= get_stylesheet_directory_uri() ?>/img/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= get_stylesheet_directory_uri() ?>/img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= get_stylesheet_directory_uri() ?>/img/favicon-16x16.png">
    <link rel="manifest" href="<?= get_stylesheet_directory_uri() ?>/site.webmanifest">
    <link rel="mask-icon" href="<?= get_stylesheet_directory_uri() ?>/img/safari-pinned-tab.svg" color="#5bbad5">
    <link rel="shortcut icon" href="<?= get_stylesheet_directory_uri() ?>/img/favicon.ico">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="msapplication-config" content="<?= get_stylesheet_directory_uri() ?>/browserconfig.xml">
    <meta name="theme-color" content="#ffffff">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>


<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'mitfilmex'); ?></a>

    <header id="masthead" class="site-header">
        <section class="header-content-wrappper">
            <div class="container">
                <div class="site-header-top-bar">
                    <div class="site-branding">
                        <div itemscope itemtype="http://schema.org/Brand">
                            <meta itemprop="name" content="Filmex"/>
                            <meta itemprop="logo" content="Filmex Logo Image"/>
                            <a class="site-branding-link" href="<?php echo esc_url(home_url('/')); ?>" rel="home"> <?= insertSVG('mitfilmex-logo', '0 0 138 40') ?> </a>
                        </div><!-- .site-branding -->
                    </div>
                    <div class="site-header-content-right">
                        <?php if (is_user_logged_in()) : ?>
                            <?php
                            $template_path = locate_template('global-navigation.php', false, false);

                            if (!empty($template_path)) {
                                include($template_path);
                            }
                            ?>
                        <?php endif; //if user is logged in  ?>
                    </div>
                </div>
            </div>
        </section>

    </header><!-- #masthead -->
