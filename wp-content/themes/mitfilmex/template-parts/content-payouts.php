<?php
/**
 * Template part for displaying page content in page.php
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package mitfilmex
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <?php
    global $user;
    $payout_args = array(
        'post_type' => 'payout',
        'posts_per_page' => -1,
        'meta_query' => array(
            array(
                'value' => $user->user_login,
                'compare' => 'LIKE',
                'key' => 'user_cpr'
            ),
        )
    );
    $payouts = new WP_Query($payout_args);

    if ($payouts->have_posts()) : ?>
        <section class="cards-wrapper">
            <h2><?= __('My payouts From Filmex', 'mitfilmex') ?></h2>
            <br>
            <br>
            <div id="royalties-list">
                <?php while ($payouts->have_posts()) : $payouts->the_post(); ?>
                    <?php
                    global $post;
                    $post_meta = get_post_meta($post->ID);
                    $request_values = [
                        'user_cpr' => $post_meta["user_cpr"][0],
                        'document_id' => $post_meta["payout_id"][0],
                        'specification_type' => 'payout'
                    ]
                    ?>
                    <div class="card">
                        <?php $price = isset($post_meta['payout_amount'][0]) ? number_format($post_meta['payout_amount'][0] / 100, 2, ',', '.') : ''; ?>
                        <h4><?= $price ?> kr.</h4>
                        <?php
                            $date_format = get_option('date_format');
                            $localized_date = date_i18n($date_format, current_time('timestamp'));
                        ?>
                        <div class="contract-date">
                            <?php
                            if (!empty( $post_meta['payout_date'][0] )) {
                                $payout_timestamp = strtotime( $post_meta['payout_date'][0] );
                                $date_format = get_option( 'date_format' );
                                echo date_i18n( $date_format, $payout_timestamp );
                            } else {
                                echo '';
                            }
                            ?>
                        </div>
                        <div><?php request_pa_button($request_values, __('Request payout on e-mail', 'mitfilmex'), true) ?></div>

                    </div>
                <?php endwhile; // end of the loop. ?>
            </div>
            <?php wp_reset_query(); ?>
        </section>
    <?php else: ?>
        <h3><?= __('No Payouts Found', 'mitfilmex') ?></h3> <!-- Ingen udbetalinger at vise -->
    <?php endif; ?>
</article><!-- #post-<?php the_ID(); ?> -->
