<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package mitfilmex
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function mitfilmex_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter( 'body_class', 'mitfilmex_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function mitfilmex_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'mitfilmex_pingback_header' );

function base64Encoder( $url ) {
    $type = pathinfo( $url, PATHINFO_EXTENSION );

    $username = 'Jeppe';
    $password = '111';
    $context  = stream_context_create( array(
        'http' => array(
            'header' => "Authorization: Basic " . base64_encode( "$username:$password" )
        )
    ) );
    //$image = file_get_contents($url, false, $context);

    $image = file_get_contents( $url );

    return base64_encode( $image );
}

function replace_extension( $filename, $new_extension ) {
    $info = pathinfo( $filename );

    return $info['dirname'] . '/' . $info['filename'] . '.' . $new_extension;
}

function webp_image( $filename ) {
    $info = pathinfo( $filename );
    $imgExt = '';
    if ( str_contains($_SERVER['HTTP_ACCEPT'], 'image/webp') && $info['extension'] !== 'svg' ) {
        $imgExt  = 'webp';
        $imgType = 'webp';
    } else {
        if ( $info['extension'] === 'jpg' ) {
            $imgExt  = 'jpg';
            $imgType = 'jpeg';
        } else if ( $info['extension'] === 'gif' ) {
            $imgExt  = 'gif';
            $imgType = 'gif';
        } else if ( $info['extension'] === 'png' ) {
            $imgExt  = 'png';
            $imgType = 'png';
        } else if ( $info['extension'] === 'svg' ) {
            $imgExt  = 'svg';
            $imgType = 'svg';
        }
    }
    $returnValue = $info['dirname'] . '/' . $info['filename'] . '.' . $imgExt;

    return $returnValue;
}


function getImageExtension( $arrayImage ) {
    $imgExt = "";

    if ( strpos( $_SERVER['HTTP_ACCEPT'], 'image/webp' ) !== false ) {
        $imgExt = 'webp';
    } else {
        if ( pathinfo( $arrayImage )['extension'] = 'jpg' ) {
            $imgExt = 'jpg';
        } else if ( pathinfo( $arrayImage )['extension'] = 'gif' ) {
            $imgExt = 'gif';
        } else if ( pathinfo( $arrayImage )['extension'] = 'png' ) {
            $imgExt = 'png';
        } else if ( pathinfo( $arrayImage )['extension'] = 'svg' ) {
            $imgExt = 'svg';
        }
    }

    return $imgExt;
}

function insertSVG( $svg_name, $viewbox = NULL ) {
    return sprintf('<svg %s><use xlink:href="' . get_stylesheet_directory_uri() . '/icons/mitfilmex-icon-sprite.svg#' . $svg_name . '" href="' . get_stylesheet_directory_uri() . '/icons/mitfilmex-icon-sprite.svg#' . $svg_name . '"></use></svg>', $viewbox ? 'viewbox="' . $viewbox . '"' : '');
}
function sectionInlineCssBg( $cssContainer, $imgArrayMobile, $imgArray, $bgColor = "transparent" ) {
    if ( $imgArray ) {


        $img_sm  = $imgArrayMobile ? $imgArrayMobile['sizes']['small'] : $imgArray['sizes']['small'];
        $img_md  = $imgArrayMobile ? $imgArrayMobile['sizes']['medium'] : $imgArray['sizes']['medium'];
        $img_lg  = $imgArray['sizes']['large'];
        $img_xl  = $imgArray['sizes']['largest'];
        $img_url = $imgArray['url'];
        ?>

        <style type="text/css">
            .<?= $cssContainer ?> {
                background-image: url('<?= webp_image( $img_md ); ?>');
            <?= $bgColor ? 'background-color: ' . $bgColor : '' ?>
            }


            /* Medium screen, non-retina */
            @media only screen and (min-width: 992px) {
                .<?= $cssContainer ?> {
                    background-image: url('<?= webp_image( $img_lg ); ?>');
                <?= $bgColor ? 'background-color: ' . $bgColor : '' ?>
                }
            }

            /* Medium screen, retina, stuff to override above media query */
            @media only screen and (-webkit-min-device-pixel-ratio: 2) and (min-width: 992px), only screen and (   min--moz-device-pixel-ratio: 2)      and (min-width: 992px), only screen and (     -o-min-device-pixel-ratio: 2/1)    and (min-width: 992px), only screen and (        min-device-pixel-ratio: 2)      and (min-width: 992px), only screen and (                min-resolution: 192dpi) and (min-width: 992px), only screen and (                min-resolution: 2dppx)  and (min-width: 992px) {
                .<?= $cssContainer ?> {
                    background-image: url('<?= webp_image( $img_xl); ?>');
                <?= $bgColor ? 'background-color: ' . $bgColor : '' ?>
                }
            }

            /* Large screen, non-retina */
            @media only screen and (min-width: 1300px) {
                .<?= $cssContainer ?> {
                    background-image: url('<?= webp_image( $img_xl); ?>');
                <?= $bgColor ? 'background-color: ' . $bgColor : '' ?>
                }
            }

        </style>
        <?php
    } else {
        echo "No image is attached to the post";
    }
}

function custom_sanitize_text_field($title) {

    $stripped_title = wp_strip_all_tags($title);



    // Optionally trim and limit the length
    $stripped_title = substr(trim($stripped_title), 0, 255);

    return sanitize_text_field($stripped_title);
}


// Email and Password Change Confirmation Email Salutation
add_filter('email_change_confirmation_email', 'custom_email_and_pw_change_salutation', 10, 3);
add_filter('email_change_email', 'custom_email_and_pw_change_salutation', 10, 3);
add_filter('password_change_email', 'custom_email_and_pw_change_salutation', 10, 3);
function custom_email_and_pw_change_salutation($email, $user, $userdata) {
    $first_name = $user['first_name'];
    $salutation = !empty($first_name) ? "Hej {$first_name}," : 'Hej Rettighedshaver,';

    // Adjust the email message
    $email['message'] = preg_replace('/Hej\s.*?,/', $salutation, $email['message'], 1);

    return $email;
}
