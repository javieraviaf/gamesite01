<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>

<meta http-equiv="Content-Type" content="<?php echo esc_attr(get_bloginfo('html_type')); ?>; charset=<?php echo esc_attr(get_bloginfo('charset')); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.2, user-scalable=yes" />

<?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<?php
	if ( function_exists( 'wp_body_open' ) )
	{
		wp_body_open();
	}else{
		do_action('wp_body_open');
	}
?>

<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'gaming-lite' ); ?></a>

<?php if(get_theme_mod('gaming_lite_site_loader',false)!= ''){ ?>
    <?php if(get_theme_mod( 'gaming_lite_preloader_type','four-way-loader') == 'four-way-loader'){ ?>
	    <div class="cssloader">
	    	<div class="sh1"></div>
	    	<div class="sh2"></div>
	    	<h1 class="lt"><?php esc_html_e( 'loading',  'gaming-lite' ); ?></h1>
	    </div>
    <?php }else if(get_theme_mod( 'gaming_lite_preloader_type') == 'cube-loader') {?>
		<div class="cssloader">
    		<div class="loader-main ">
				<div class="triangle35b"></div>
				<div class="triangle35b"></div>
				<div class="triangle35b"></div>
			</div>
    	</div>
    <?php }?>
<?php }?>

<div class="<?php if( get_theme_mod( 'gaming_lite_sticky_header', false) != '') { ?>sticky-header<?php } else { ?>close-sticky main-menus<?php } ?>">
<div class="main-header-box wow fadeInDown">
	<div class="container">
		<div class="inner-header-box">
			<div class="top-header text-center text-md-start py-2">
				<div class="row">
					<div class="col-lg-5 col-md-4 col-sm-4 align-self-center">
						<?php if ( get_theme_mod('gaming_lite_header_announcement_text') ) : ?>
							<p class="mb-0 py-2 py-md-0"><i class="fas fa-bullhorn me-2"></i><?php echo esc_html( get_theme_mod('gaming_lite_header_announcement_text' ) ); ?></p>
						<?php endif; ?>
					</div>
					<div class="col-lg-2 col-md-4 col-sm-4 align-self-center logo-position">
			    		<div class="logo text-center">
				    		<div class="logo-image me-3">
				    			<?php the_custom_logo(); ?>
					    	</div>
					    	<div class="logo-content">
						    	<?php
						    		if ( get_theme_mod('gaming_lite_display_header_title', true) == true ) :
							      		echo '<a href="' . esc_url(home_url('/')) . '" title="' . esc_attr(get_bloginfo('name')) . '">';
							      			echo esc_attr(get_bloginfo('name'));
							      		echo '</a>';
							      	endif;

							      	if ( get_theme_mod('gaming_lite_display_header_text', false) == true ) :
						      			echo '<span>'. esc_attr(get_bloginfo('description')) . '</span>';
						      		endif;
					    		?>
							</div>
						</div>
				   	</div>
					<div class="col-lg-5 col-md-4 col-sm-4 align-self-center">
						<?php $gaming_lite_settings = get_theme_mod( 'gaming_lite_social_links_settings' ); ?>
						<div class="social-links text-center text-md-start text-lg-end py-2 py-md-0">
							<?php if ( is_array($gaming_lite_settings) || is_object($gaming_lite_settings) ){ ?>
								
						    	<?php foreach( $gaming_lite_settings as $gaming_lite_setting ) { ?>
							        <a href="<?php echo esc_url( $gaming_lite_setting['link_url'] ); ?>">
							            <i class="<?php echo esc_attr( $gaming_lite_setting['link_text'] ); ?> me-3"></i>
							        </a>
						    	<?php } ?>
							<?php } ?>
						</div>
					</div>
				</div>
			</div>
			<header id="site-navigation" class="header text-center text-md-start">
				<div class="row">
					<div class="col-lg-5 col-md-8 col-sm-8 col-2 align-self-center">
							<div class="top-menu-wrapper">
							    <div class="navigation_header">
							        <div class="toggle-nav mobile-menu">
							            <button onclick="gaming_lite_openNav()">
							                <span class="dashicons dashicons-menu"></span>
							            </button>
							        </div>
							        <div id="mySidenav" class="nav sidenav">
							            <nav id="site-navigation" class="main-navigation navbar navbar-expand-xl" aria-label="<?php esc_attr_e( 'Top Menu', 'gaming-lite' ); ?>">
							                <?php {
							                    wp_nav_menu(
							                        array(
							                            'theme_location' => 'main-menu',
							                            'container_class' => 'navi clearfix navbar-nav',
							                            'menu_class'     => 'menu clearfix',
							                            'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
							                            'fallback_cb'    => 'wp_page_menu',
							                        )
							                    );
							                } ?>
							            </nav>
							            <a href="javascript:void(0)" class="closebtn mobile-menu" onclick="gaming_lite_closeNav()">
							                <span class="dashicons dashicons-no"></span>
							            </a>
							        </div>
							    </div>
							</div>
					</div>
					<div class="col-lg-7 col-md-4 col-sm-4 col-10 align-self-center">
						<div class="text-md-end sign-button my-3">
							<?php if ( get_theme_mod('gaming_lite_sign_up_url') || get_theme_mod('gaming_lite_sign_up_text') ) : ?>
								<a href="<?php echo esc_url( get_theme_mod('gaming_lite_sign_up_url' ) ); ?>" class="signup-box"><?php echo esc_html( get_theme_mod('gaming_lite_sign_up_text' ) ); ?></a>
							<?php endif; ?>
							<?php if ( get_theme_mod('gaming_lite_sign_in_url') || get_theme_mod('gaming_lite_sign_in_text') ) : ?>
								<a href="<?php echo esc_url( get_theme_mod('gaming_lite_sign_in_url' ) ); ?>" class="ml-md-3 signin-box"><i class="far fa-user me-2"></i><?php echo esc_html( get_theme_mod('gaming_lite_sign_in_text' ) ); ?></a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</header>
		</div>
	</div>
</div>
</div>