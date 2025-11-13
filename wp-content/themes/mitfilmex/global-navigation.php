<?php
/***************************************************************************
 * Navigation menu with Profile Menu and arrrow dropdown toggles
 * Create the following Menus in WP Admin:
 * "Main Menu - Logged Out"
 * "Main Menu - Logged in"
 * "Profile - Logged In"
 *  register_nav_menus(
 ***************************************************************************/
//array(
//'logged-in'              => esc_html__( 'Primary - Logged In', 'pituffik' ),
//'logged-out'             => esc_html__( 'Primary - Logged Out', 'pituffik' ),
//'account-menu-logged-in' => esc_html__( 'My Account Menu - Logged In', 'pituffik' ),
//)
//);
/*wp_nav_menu(
	array(
		'theme_location' => 'logged-in',
		'menu_id'        => 'primary-menu-in',
	)
);
wp_nav_menu( array(
    'theme_location' => 'account-menu-logged-in',
    'menu_id'        => 'account-menu-logged-in',
    'menu_class'     => 'account-menu-logged-in'
) );

Remember two icons:
*/
global $current_user;
?>
<nav id="site-navigation" class="main-navigation">
	<button class="menu-toggle-button top-right-bar" role="button" aria-label="Menu Toggle" aria-controls="primary-menu" aria-expanded="false">
		<div class="hamburger-button">
			<span></span> <span></span> <span></span>
		</div>
	</button>

	<?php
	if ( is_user_logged_in() ) {
		wp_nav_menu(
			array(
				'theme_location' => 'logged-in',
				'menu_id'        => 'primary-menu-in',
			)
		); ?>
		<div class="site-header-content-right">
			<?php if ( is_user_logged_in() ) : ?>
				<ul class="main-navigation-profile-menu">
					<li class="site-header-top-bar-nav-link user">
						<span class="profile-menu-user-name"><?= ucfirst( $current_user->first_name ) . " " . ucfirst( $current_user->last_name ) ?></span> <span><?= insertSVG( 'icon-user', '0 0 24 28' ) ?></span>
					</li>
					<li>
						<?php
						wp_nav_menu( array(
							'theme_location' => 'account-menu-logged-in',
							'menu_id'        => 'account-menu-logged-in',
							'menu_class'     => 'account-menu-logged-in'
						) );
						?>
					</li>
				</ul>
			<?php endif; //if user is logged in  ?>
		</div>
		<?php
	} else { ?>
		<?php $current_url = ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
		wp_nav_menu(
			array(
				'theme_location' => 'logged-out',
				'menu_id'        => 'primary-menu-out',
			)
		);
		?>
	<?php } ?>
</nav><!-- #site-navigation -->