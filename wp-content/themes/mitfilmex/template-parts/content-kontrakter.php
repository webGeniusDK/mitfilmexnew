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
    $royalty_query_args = array(
        'post_type' => 'royalty',
        'posts_per_page' => -1,
        'meta_key' => 'royalty_signing_date', // Default sort by signing date
        'orderby' => 'meta_value',
        'order' => 'DESC',
        'meta_query' => array(
            array(
                'value' => $user->user_login,
                'compare' => '=',
                'key' => 'cpr_nr'
            ),
        )
    );
    $royalties = new WP_Query($royalty_query_args);

    $user_id = $user->ID;
    $contract_id = uniqid();
    $display_name = $user->display_name;
    $user_email = $user->user_email;
    $user_cpr = $user->user_login;


    get_template_part('template-parts/content', 'upload-contract-form') ?>


    <section class="contract-content">
        <h2><?= __('My contracts from Filmex', 'mitfilmex') ?></h2>

        <div class="upload-new-contract-card">
            <h5 class="upload-new-contract-title"><?= __('Send a contract to Filmex here', 'mitfilmex') ?></h5>
            <p class="upload-new-contract-descr"><?= __('Upload only one contract at a time', 'mitfilmex') ?></p>
            <a href="#upload-contract-form-pop-up" class="button" data-lity><?= __('Upload contract', 'mitfilmex') ?></a>
        </div>

        <h4><?= __('My Signed Contracts', 'mitfilmex') ?></h4>
        <p class="search-info small">NB! Husk, at du kan søge på kontraktens titel ved at trykke Crtl+F (på PC) og Cmd+F (på Mac). <br>Er du på mobil kan du i alle browser apps anvende søgning i
            app'ens bundmenu.</p>
        <!-- Sorting buttons -->
        <div class="sorting-buttons">
            Sorter:
            <button id="sort-by-date" class="button link"><?= __('Signing Date', 'mitfilmex') ?></button>
            <button id="sort-by-title" class="button link"><?= __('Title', 'mitfilmex') ?></button>
        </div>
        <div class="card-wrapper">


            <!-- Display upload contract button -->

            <!-- Display royalty posts -->

            <div id="contract-list">
                <?php if ($royalties->have_posts()) : ?>
                    <?php while ($royalties->have_posts()) : $royalties->the_post(); ?>
                        <?php
                        global $post;
                        $post_meta = get_post_meta($post->ID);
                        $signing_date = $post_meta["royalty_signing_date"][0];
                        $formatted_date = date_i18n(get_option('date_format'), strtotime($signing_date));
                        $request_values = [
                            'user_cpr' => $user_cpr,
                            'document_id' => $post_meta["contract_id"][0],
                            'specification_type' => 'contract'
                        ];
                        ?>
                        <div class="card" data-signing-date="<?= esc_attr(date('Y-m-d', strtotime($signing_date))) ?>" data-title="<?= esc_attr(get_the_title()) ?>">
                            <h4><?= esc_html($post->post_title) ?></h4>
                            <div class="contract-date"><?= __('Signed on', 'mitfilmex') ?> <?= esc_html($formatted_date) ?></div>
                            <div><?php request_pa_button($request_values, __('Request contract on e-mail', 'mitfilmex'), true) ?></div>
                        </div>
                    <?php endwhile; ?>
                    <?php wp_reset_postdata(); ?>
                <?php else : ?>
                    <h3 class="no-contracts-found">
                        <?php _e('No Contracts Found', 'mitfilmex'); ?>
                    </h3>
                <?php endif; ?>
            </div>
        </div>
    </section>
</article><!-- #post-<?php the_ID(); ?> -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sortByDateBtn = document.getElementById('sort-by-date');
        const sortByTitleBtn = document.getElementById('sort-by-title');
        const royaltiesList = document.getElementById('contract-list');
        let cards = Array.from(royaltiesList.querySelectorAll('.card'));

        // Function to filter out cards without the 'data-title' attribute
        const filterSortableCards = (cards) => cards.filter(card => card.hasAttribute('data-title'));

        // Function to re-arrange cards in the DOM
        const updateCardDisplay = (sortedCards) => {
            royaltiesList.innerHTML = ''; // Clear existing cards
            sortedCards.forEach(card => royaltiesList.appendChild(card));
        };

        // Sort by signing date (descending)
        const sortByDate = () => {
            const sortableCards = filterSortableCards(cards);
            const sortedByDate = sortableCards.sort((a, b) => {
                const dateA = new Date(a.getAttribute('data-signing-date'));
                const dateB = new Date(b.getAttribute('data-signing-date'));
                return dateB - dateA; // Descending order
            });
            updateCardDisplay(sortedByDate);
            sortByDateBtn.classList.add('clicked');
            sortByTitleBtn.classList.remove('clicked');
        };

        // Sort by title (alphabetical order)
        const sortByTitle = () => {
            const sortableCards = filterSortableCards(cards);
            const sortedByTitle = sortableCards.sort((a, b) => {
                const titleA = a.getAttribute('data-title').toLowerCase();
                const titleB = b.getAttribute('data-title').toLowerCase();
                return titleA.localeCompare(titleB);
            });
            updateCardDisplay(sortedByTitle);
            sortByTitleBtn.classList.add('clicked');
            sortByDateBtn.classList.remove('clicked');
        };

        // Attach event listeners
        sortByDateBtn.addEventListener('click', sortByDate);
        sortByTitleBtn.addEventListener('click', sortByTitle);

        // Trigger default sorting by date on page load
        sortByDate();
    });


</script>