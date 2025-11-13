<section class="mit-id-login">
    <div class="container">
        <div class="home-login-screen">
            <div class="mit-id-login-content-left">
                <div class="home-login">
                    <h2><?= __('MitID / NemID login', 'mitfilmex') ?></h2><!--MitID / NemID log ind-->
                    <?php echo do_shortcode('[mo_oauth_login]'); ?>
                </div>
            </div>
            <div class="mit-id-login-content-right">
                <h3><?= __('Safety on the Internet', 'mitfilmex') ?></h3><!-- Sikkerhed på internettet -->
                <p><?= __('You create your profile using your MitID/NemID, ensuring your contracts and information are well protected. Learn more about MitID/NemID at Digitaliseringsstyrelsen', 'mitfilmex') ?></p>
                <!-- Du opretter din profil med dit MitID/NemID, så dine kontrakter og oplysninger er godt beskyttet. Se mere om MitID/NemID hos Digitaliseringsstyrelsen. -->
                <h3><?= __('Do you have problems login in?', 'mitfilmex') ?></h3><!-- Har du problemer med at logge ind? -->
                <ul>
                    <li><a href="https://filmex.dk" target="_blank"><?= __('Get help with login in. Contact Filmex', 'mitfilmex') ?></a></li><!-- Få hjælp til at logge ind. Kontakt Filmex. -->
                    <li><a href="https://digitaliser.dk/mitid/driftstatus-for-mitid" target="_blank"><?= __('See your status on MitID/NemID', 'mitfilmex') ?></a></li><!-- Se status på MitID/NemID -->
                    <li>
                        <a href="https://www.mitid.dk/hjaelp/hjaelpeunivers/mitid-identifikationsmidler/mitid-identifikationsmiddel-er-defekt/?language=da-dk%23:~:text=Har%2520du%2520ikke%2520et%2520andet,p%25C3%25A5%2520kontrolsp%25C3%25B8rgsm%25C3%25A5l%2520ELLER%2520medbringe%2520vitterlighedsvidne."
                           target="_blank"><?= __('Don\'t you have MitID/NemID?', 'mitfilmex') ?></a></li><!-- Har du ikke MitID/NemID -->
                </ul>
            </div>
        </div>
    </div>
</section>

