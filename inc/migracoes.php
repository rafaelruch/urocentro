<?php
/**
 * Correções pontuais de CONTEÚDO (banco), que o update de código não carrega.
 *
 * O tema sobe por release, mas textos e campos ficam no banco de cada ambiente.
 * Quando uma correção precisa valer também no conteúdo já salvo em produção,
 * ela entra aqui: roda UMA vez por ambiente, marcada por uma opção.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'admin_init', 'uro_migra_atendimento_particular', 20 );

/**
 * Remove a afirmação "100% / atendimento particular" do conteúdo salvo.
 * A clínica também atende por convênio — a frase estava incorreta.
 * Cirúrgica: só mexe em valores que contenham "particular".
 */
function uro_migra_atendimento_particular() {
    if ( '1' === get_option( 'uro_fix_particular' ) ) { return; }
    if ( ! function_exists( 'update_field' ) || ! function_exists( 'get_field' ) ) { return; }

    $PILAR  = 'Protocolos individualizados e uma experiência à altura de quem exige o melhor.';
    $CHECK  = 'Tempo real de consulta, sem correria';
    $FAQ    = 'Atendemos por convênio e também de forma particular. Confirme a cobertura do seu plano no agendamento — apresentamos as condições com clareza antes da consulta.';
    $CTA    = 'Atendimento reservado, sem julgamento.';
    $tem    = function ( $t ) { return is_string( $t ) && false !== stripos( $t, 'particular' ); };

    // meta do repeater => [ chave do campo ACF, subcampo checado, novo texto (null = remove a linha) ]
    $repeaters = array(
        'uro_home_stats'   => array( 'field_home_stats_home_stats',    'legenda',  null ),
        'uro_sec_stats'    => array( 'field_page_extra_sec_stats',     'legenda',  null ),
        'uro_home_pilares' => array( 'field_home_pilares_home_pilares', 'texto',   $PILAR ),
        'uro_sec_pilares'  => array( 'field_page_extra_sec_pilares',   'texto',    $PILAR ),
        'uro_destaques'    => array( 'field_page_blocks_destaques',    'texto',    $PILAR ),
        'uro_sec_checks'   => array( 'field_page_extra_sec_checks',    'texto',    $CHECK ),
        'uro_sec_faq'      => array( 'field_page_extra_sec_faq',       'resposta', $FAQ ),
    );

    $paginas = get_posts( array( 'post_type' => 'page', 'numberposts' => -1, 'post_status' => 'any', 'fields' => 'ids' ) );
    foreach ( $paginas as $pid ) {
        // Selo do hero (número + legenda) e CTA final.
        foreach ( array( 'uro_hero_t3_n', 'uro_hero_t3_l' ) as $k ) {
            $v = get_post_meta( $pid, $k, true );
            if ( is_string( $v ) && ( $tem( $v ) || '100%' === trim( $v ) ) ) {
                update_post_meta( $pid, $k, '' );
            }
        }
        $cta = get_post_meta( $pid, 'uro_cta_texto', true );
        if ( $tem( $cta ) ) { update_post_meta( $pid, 'uro_cta_texto', $CTA ); }

        // Repeaters.
        foreach ( $repeaters as $meta => $cfg ) {
            list( $field_key, $sub, $novo ) = $cfg;
            $rows = get_field( $meta, $pid );
            if ( ! is_array( $rows ) || ! count( $rows ) ) { continue; }
            $saida  = array();
            $mudou  = false;
            foreach ( $rows as $r ) {
                if ( isset( $r[ $sub ] ) && $tem( $r[ $sub ] ) ) {
                    $mudou = true;
                    if ( null === $novo ) { continue; }   // linha inteira sai
                    $r[ $sub ] = $novo;                   // texto corrigido
                }
                $saida[] = $r;
            }
            if ( $mudou ) { update_field( $field_key, array_values( $saida ), $pid ); }
        }
    }

    // Nota da barra de topo (global).
    if ( function_exists( 'uro_opt' ) && $tem( uro_opt( 'topbar_nota', '' ) ) ) {
        update_field( 'field_uro_opt_topbar_nota', 'Agende sua avaliação', 'option' );
    }

    update_option( 'uro_fix_particular', '1' );
}
