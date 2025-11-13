<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package mitfilmex
 */

?>

<footer id="colophon" class="site-footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-content-col left">
                <div class="footer-logo">
                    <?= insertSVG('mitfilmex-footer-logo', '0 0 80 98') ?>
                </div>
                <div class="footer-address">
                    <p><strong><?= __('Contact', 'mitfilmex') ?></strong></p>
                    <p>
                                    <span class="footer-light-font">Tagensvej 85, <?= __('Fourth Floor', 'mitfilmex') ?><br>
                                    2200 <?= __('Copenhagen N', 'mitfilmex') ?><br>
                                        <?= __('Phone', 'mitfilmex') ?>:</span> <a href="tel:4533242200">+45 33 24 22 00</a>
                    </p>
                    <p class="footer-light-font">
                        <?= __('Monday to Friday', 'mitfilmex') ?> 9-12 og 13-15<br>
                        <?= __('Thursday', 'mitfilmex') ?> 10-12 og 13-15
                    </p>
                    <p>
                        <a href="mailto:filmex@filmex.dk">filmex@filmex.dk</a>
                    </p>
                </div>
            </div>
            <div class="footer-content-col right">
                <div>
                    <p><strong><?= __('About Filmex', 'mitfilmex') ?></strong></p>
                    <p class="footer-light-font"><?= __('Filmex is a collective management organization that manages rights based on rules in copyright law, agreements, and conventions. Filmex\'s task is to ensure that the remunerations are distributed and paid out to the artists who are entitled to compensation in accordance with the underlying rules, agreements, and conventions. The remunerations are distributed according to the rights the individual artist has and the use of those rights that has occurred.', 'mitfilmex') ?></p> <!-- Filmex er en kollektiv forvaltningsorganisation, der forvalter rettigheder på baggrund af regler i ophavsretsloven, overenskomster og aftaler. Filmex’ opgave er at sikre, at vederlagene fordeles og udbetales til de kunstnere, der er berettigede til vederlag i henhold til de bagvedliggende regler, overenskomster og aftaler. Vederlagene fordeles i forhold til de rettigheder, den enkelte kunstner har, og den brug af rettighederne, der er sket. -->
                    <p><a href="https://filmex.dk/persondatapolitik/"><?= __('Privacy Policy', 'mitfilmex') ?></a></p>
                </div>
            </div>
        </div>
    </div>
    <div class="site-info">
        Filmex <?= date('Y') ?>. <?= __('All Rights Reserved', 'mitfilmex') ?> <!-- Alle rettigheder forbeholdes -->
    </div><!-- .site-info -->
</footer><!-- #colophon -->


<?php wp_footer(); ?>

</body>
</html>
