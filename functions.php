<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'URO_VER', '0.7.4' );
define( 'URO_DIR', get_template_directory() );
define( 'URO_URI', get_template_directory_uri() );

add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'responsive-embeds' );
    register_nav_menus( array( 'primary' => 'Menu Principal' ) );
} );

require URO_DIR . '/inc/icons.php';         // Ícones Lucide inline
require URO_DIR . '/inc/fields.php';        // Campos personalizados (nativo)
require URO_DIR . '/inc/cpt.php';           // CPT Serviços + taxonomia
require URO_DIR . '/inc/field-config.php';  // Definição dos campos por tela
require URO_DIR . '/inc/acf-bridge.php';    // Converte as definições em grupos ACF
require URO_DIR . '/inc/options.php';       // Configurações do site (ACF Options)
require URO_DIR . '/inc/whatsapp.php';      // Botão de WhatsApp flutuante
require URO_DIR . '/inc/tracking.php';      // Meta Pixel + Google tag
require URO_DIR . '/inc/uazapi.php';        // Notificação de leads no grupo do WhatsApp
require URO_DIR . '/inc/security.php';      // Endurecimento + captcha + login próprio
require URO_DIR . '/inc/contact.php';       // Formulário de contato via AJAX (obrigado inline)
require_once get_theme_file_path( '/inc/theme-updater.php' ); // Auto-update via GitHub Releases
require URO_DIR . '/inc/enqueue.php';       // Vite / assets
require URO_DIR . '/inc/perf.php';          // Limpezas de performance
require URO_DIR . '/inc/seed-conteudo.php';
require URO_DIR . '/inc/migracoes.php';  // Correções de conteúdo (uma vez por ambiente)
require URO_DIR . '/inc/setup.php';         // Criação automática das páginas
