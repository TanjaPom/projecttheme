<!DOCTYPE HTML>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="http://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<!-- Google Analytics 4 -->
<script type="text/plain"
 data-cookieconsent="statistics"
 src="https://www.googletagmanager.com/gtag/js?id=G-P6QR4GWQK9">
</script>


<script type="text/plain"
 data-cookieconsent="statistics">
 window.dataLayer = window.dataLayer || [];
 function gtag() {
 dataLayer.push(arguments);
 }
 gtag('js', new Date());
 gtag('config', 'G-P6QR4GWQK9');
</script>

<script id="Cookiebot" src="https://consent.cookiebot.com/uc.js" data-cbid="da2e503a-ceb3-44ff-941c-c70ee14167dc" data-blockingmode="auto" type="text/javascript"></script>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">

  <header id="masthead" class="site-header">
    <div class="site-branding">
      <?php get_template_part( 'template-parts/components/logo' ); ?>

    </div><!-- .site-branding -->

    <nav id="site-navigation" class="main-navigation">
        <button
          class="menu-toggle"
          type="button"
          aria-controls="menu-1"
          aria-expanded="false"
        >
          <span class="menu-toggle-label"><?php esc_html_e( 'Menu', 'textdomaintomodify' ); ?></span>
          <span class="menu-toggle-icon" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
          </span>
        </button>
        <?php
        wp_nav_menu(
          array(
            'menu_id'        => 'menu-main',
            'theme_location' => 'menu-main',
            'container'      => false,
            'container_class' => 'main-menu-container',
            'menu_class'     => 'main-menu navbar-nav',
            'fallback_cb'     => false,
          )
        );
        ?>
    </nav><!-- #site-navigation -->
  </header><!-- #masthead -->

  <div id="content" class="site-content">
