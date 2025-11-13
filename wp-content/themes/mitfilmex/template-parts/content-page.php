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
        <table class="payout-table">
            <tr>
                <th>Dato</th>
                <th>Beløb</th>
                <th>&nbsp;</th>
            </tr>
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
                <tr>
                    <td><?= $post_meta['payout_date'][0] ?? get_the_date() ?></td>
                    <td><?= $post_meta['payout_amount'][0] ?? '' ?></td>
                    <td>
                        <?php request_pa_button($request_values) ?>
                    </td>
                </tr>
            <?php endwhile; // end of the loop. ?>
            <?php wp_reset_query(); ?>
        </table>
    <?php else: ?>
        <h3>Ingen udbetalinger at vise</h3>
    <?php endif; ?>
</article><!-- #post-<?php the_ID(); ?> -->
