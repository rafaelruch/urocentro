<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'URO_VITE_ENTRY', 'assets/src/main.js' );
define( 'URO_VITE_DEV_URL', 'http://localhost:5173' );

/** Dev mode ativo quando existe o arquivo assets/.vite-dev (crie ao rodar `npm run dev`). */
function uro_vite_is_dev() {
    return file_exists( URO_DIR . '/assets/.vite-dev' );
}

/** Lê o manifest do build. */
function uro_vite_manifest() {
    static $manifest = null;
    if ( null !== $manifest ) { return $manifest; }
    $path = URO_DIR . '/assets/dist/.vite/manifest.json';
    $manifest = file_exists( $path ) ? json_decode( file_get_contents( $path ), true ) : array();
    return $manifest;
}

add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'uro-fonts',
        'https://fonts.googleapis.com/css2?family=Archivo:wght@400;500;600;700;800;900&display=swap',
        array(),
        null
    );

    if ( uro_vite_is_dev() ) { return; }

    $manifest = uro_vite_manifest();
    $entry    = $manifest[ URO_VITE_ENTRY ] ?? null;
    if ( ! $entry ) { return; }

    foreach ( (array) ( $entry['css'] ?? array() ) as $i => $css ) {
        wp_enqueue_style( 'uro-main' . ( $i ? "-$i" : '' ), URO_URI . '/assets/dist/' . $css, array(), URO_VER );
    }
    if ( ! empty( $entry['file'] ) ) {
        wp_enqueue_script( 'uro-main-js', URO_URI . '/assets/dist/' . $entry['file'], array(), URO_VER, true );
    }
}, 20 );

/** O bundle do Vite é ESM. */
add_filter( 'script_loader_tag', function ( $tag, $handle ) {
    if ( 'uro-main-js' === $handle ) {
        return str_replace( '<script ', '<script type="module" ', $tag );
    }
    return $tag;
}, 10, 2 );

/** Em dev, carrega o client do Vite + a entry direto do dev server. */
add_action( 'wp_head', function () {
    if ( ! uro_vite_is_dev() ) { return; }
    printf( '<script type="module" src="%s"></script>' . "\n", esc_url( URO_VITE_DEV_URL . '/@vite/client' ) );
    printf( '<script type="module" src="%s"></script>' . "\n", esc_url( URO_VITE_DEV_URL . '/' . URO_VITE_ENTRY ) );
}, 5 );

/** Favicon / ícones do site a partir dos assets do tema (só se não houver Site Icon no Customizer). */
add_action( 'wp_head', function () {
    if ( function_exists( 'has_site_icon' ) && has_site_icon() ) { return; }
    $base = URO_URI . '/assets/img/favicon';
    $v    = URO_VER;
    printf( '<link rel="icon" href="%s/favicon.ico?v=%s" sizes="any">' . "\n", esc_url( $base ), esc_attr( $v ) );
    printf( '<link rel="icon" type="image/png" sizes="32x32" href="%s/favicon-32.png?v=%s">' . "\n", esc_url( $base ), esc_attr( $v ) );
    printf( '<link rel="icon" type="image/png" sizes="192x192" href="%s/favicon-192.png?v=%s">' . "\n", esc_url( $base ), esc_attr( $v ) );
    printf( '<link rel="apple-touch-icon" sizes="180x180" href="%s/favicon-180.png?v=%s">' . "\n", esc_url( $base ), esc_attr( $v ) );
    printf( '<meta name="theme-color" content="%s">' . "\n", '#0E3553' );
}, 2 );

add_filter( 'wp_resource_hints', function ( $hints, $relation ) {
    if ( 'preconnect' === $relation ) {
        $hints[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
    }
    return $hints;
}, 10, 2 );
