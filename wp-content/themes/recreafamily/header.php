<?php
/**
 * Theme header template.
 *
 * Created: 2025-11-26 20:55
 *
 * Responsible for printing the HTML doctype, head metadata, opening body tag
 * and the main site navigpeation shared across every public page.
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php
if ( function_exists( 'wp_body_open' ) ) {
    wp_body_open();
}
?>
<header class="rf-navbar">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div class="rf-brand navbar-brand me-0">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <?php
                        if ( has_custom_logo() ) {
                            the_custom_logo();
                        } else {
                            printf(
                                '<span class="text-white fw-bold">%s</span>',
                                esc_html__( 'Récréa Family', 'recreafamily' )
                            );
                        }
                        ?>
                    </a>
                </div>
            </div>
            <div class="header-desktop d-lg-block d-none col-lg-4 d-flex justify-content-lg-end align-items-start">
                <div class="rf-actions d-flex flex-column flex-lg-row gap-2 mt-3 mt-lg-0 ms-lg-4">
                    <a href="<?php echo esc_url( wp_login_url() ); ?>" class="btn btn- btn-outline-success btn-sm">
                        S’inscrire
                    </a>
                    <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>" class="btn btn-warning btn-sm">
                        Se connecter
                    </a>
                </div>
            </div>
        </div>
        <div class="row">
            <nav class="navbar navbar-expand-lg navbar-light p-0">
                <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#rf-main-nav" aria-controls="rf-main-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle navigation', 'recreafamily' ); ?>">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="rf-main-nav">
                    <div class="flex-grow-1">
                        <div class="d-lg-none d-flex justify-content-end">
                            <div class="">
                                <a href="<?php echo esc_url( wp_login_url() ); ?>" class="btn btn-outline-success btn-sm">
                                    S’inscrire
                                </a>
                                <a href="<?php echo esc_url( home_url( '/planning/' ) ); ?>" class="btn btn-warning btn-sm">
                                    Se connecter
                                </a>
                            </div>
                        </div>
                        <?php
                        wp_nav_menu([
                            'theme_location' => 'main_menu',
                            'container'      => false,
                            'menu_class'     => 'rf-menu navbar-nav mb-0 mt-4 mt-lg-0',
                            'fallback_cb'    => false,
                        ]);
                        ?>

                    </div>
                </div>
            </nav>
        </div>
    </div>
</header>


<main class="container px-3 py-4 bg-light">
