<?php
/**
 * Header template — Aura Estates
 * Semantic <header> with sticky navigation, logo and menu links.
 *
 * @package Aura_Estates
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php bloginfo( 'description' ); ?>">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<a class="u-visually-hidden" href="#main-content"><?php esc_html_e( 'Skip to content', 'aura-estates' ); ?></a>

<header class="site-header" id="site-header">
    <div class="u-container site-header__inner">

        <a class="site-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
            <?php esc_html_e( 'Aura Estates', 'aura-estates' ); ?>
        </a>

        <nav class="site-header__nav" aria-label="<?php esc_attr_e( 'Primary', 'aura-estates' ); ?>">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'site-header__menu',
                    'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                )
            );
            ?>
        </nav>

        <a class="btn btn--primary site-header__cta" href="<?php echo esc_url( home_url( '/list-property/' ) ); ?>">
            <?php esc_html_e( 'List Property', 'aura-estates' ); ?>
        </a>

        <button class="site-header__toggle" type="button" aria-expanded="false" aria-controls="site-nav-drawer" id="nav-toggle">
            <span class="u-visually-hidden"><?php esc_html_e( 'Open menu', 'aura-estates' ); ?></span>
            <svg class="site-header__toggle-icon" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <line x1="3" y1="7" x2="21" y2="7"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="17" x2="21" y2="17"></line>
            </svg>
        </button>

    </div>

    <div class="site-nav-drawer" id="site-nav-drawer">
        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'primary',
                'container'      => false,
                'menu_class'     => 'site-nav-drawer__list',
                'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
            )
        );
        ?>
        <a class="btn btn--primary btn--block" href="<?php echo esc_url( home_url( '/list-property/' ) ); ?>">
            <?php esc_html_e( 'List Property', 'aura-estates' ); ?>
        </a>
    </div>
</header>
