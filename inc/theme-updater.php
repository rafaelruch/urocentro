<?php
/**
 * Auto-update do tema pelo botão "Atualizar" do WordPress, via GitHub Releases.
 *
 * Padrão reutilizável da RUCH (ver docs/atualizacao-tema-via-github.md).
 * Publicar nova versão: ./bin/release.sh 1.0.1 "o que mudou"
 *
 * Requisitos: repositório PÚBLICO (sem token) + gh CLI na máquina que publica.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'URO_UPDATE_SLUG', 'uro-centro' );            // pasta do tema
define( 'URO_UPDATE_REPO', 'rafaelruch/urocentro' );  // usuario/repo público
define( 'URO_UPDATE_PREFIX', 'urocentro-' );          // zip do GitHub extrai como <repo>-<tag>/

/** Lê o último Release do GitHub (cache de 6h para não bater na API toda hora). */
function uro_update_latest_release() {
	$cache = get_transient( 'uro_update_release' );
	if ( false !== $cache ) return $cache;

	$resp = wp_remote_get(
		'https://api.github.com/repos/' . URO_UPDATE_REPO . '/releases/latest',
		array( 'timeout' => 15, 'headers' => array(
			'Accept'     => 'application/vnd.github+json',
			'User-Agent' => 'uro-centro-updater',
		) )
	);
	if ( is_wp_error( $resp ) || 200 !== (int) wp_remote_retrieve_response_code( $resp ) ) {
		set_transient( 'uro_update_release', array(), 2 * HOUR_IN_SECONDS );
		return array();
	}
	$d   = json_decode( wp_remote_retrieve_body( $resp ), true );
	$tag = isset( $d['tag_name'] ) ? $d['tag_name'] : '';
	if ( '' === $tag ) {
		set_transient( 'uro_update_release', array(), 2 * HOUR_IN_SECONDS );
		return array();
	}
	$info = array(
		'version' => ltrim( $tag, 'vV' ),
		'package' => 'https://github.com/' . URO_UPDATE_REPO . '/archive/refs/tags/' . rawurlencode( $tag ) . '.zip',
		'url'     => isset( $d['html_url'] ) ? $d['html_url'] : '',
		'notes'   => isset( $d['body'] ) ? $d['body'] : '',
	);
	set_transient( 'uro_update_release', $info, 6 * HOUR_IN_SECONDS );
	return $info;
}

/** Injeta a atualização no transient de temas do WordPress. */
add_filter( 'pre_set_site_transient_update_themes', function ( $transient ) {
	if ( ! is_object( $transient ) ) return $transient;
	$theme     = wp_get_theme( URO_UPDATE_SLUG );
	$installed = $theme->exists() ? $theme->get( 'Version' ) : '0';
	$rel       = uro_update_latest_release();
	if ( empty( $rel['version'] ) || empty( $rel['package'] ) ) return $transient;

	if ( version_compare( $rel['version'], $installed, '>' ) ) {
		$transient->response[ URO_UPDATE_SLUG ] = array(
			'theme' => URO_UPDATE_SLUG, 'new_version' => $rel['version'],
			'url' => $rel['url'], 'package' => $rel['package'],
		);
	} else {
		unset( $transient->response[ URO_UPDATE_SLUG ] );
		$transient->no_update[ URO_UPDATE_SLUG ] = array(
			'theme' => URO_UPDATE_SLUG, 'new_version' => $installed,
			'url' => 'https://github.com/' . URO_UPDATE_REPO, 'package' => '',
		);
	}
	return $transient;
} );

/**
 * O zip do GitHub extrai para "<repo>-<tag>/" (ex.: urocentro-1.0.0/).
 * Renomeia a pasta de origem para o SLUG do tema antes de instalar —
 * senão o WP criaria um tema novo com o nome errado.
 */
add_filter( 'upgrader_source_selection', function ( $source, $remote_source, $upgrader, $args = array() ) {
	global $wp_filesystem;
	$is_our_theme = ( isset( $args['theme'] ) && URO_UPDATE_SLUG === $args['theme'] )
		|| ( false !== strpos( (string) $source, URO_UPDATE_PREFIX ) );
	if ( ! $is_our_theme ) return $source;
	$desired = trailingslashit( $remote_source ) . URO_UPDATE_SLUG;
	if ( untrailingslashit( $source ) === untrailingslashit( $desired ) ) return $source;
	if ( $wp_filesystem && $wp_filesystem->move( $source, $desired, true ) ) {
		return trailingslashit( $desired );
	}
	return $source;
}, 10, 4 );

/**
 * "Verificar novamente" (force-check) busca o release na hora.
 * Vale em QUALQUER tela do painel (antes só valia em update-core.php, então
 * um force-check feito de outro lugar continuava lendo o cache de 6h).
 */
add_action( 'admin_init', function () {
	if ( ! empty( $_GET['force-check'] ) ) { delete_transient( 'uro_update_release' ); }
}, 1 );

/** Limpa o cache após concluir uma atualização. */
add_action( 'upgrader_process_complete', function () {
	delete_transient( 'uro_update_release' );
} );
