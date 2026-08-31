<?php
/**
 * Ponte ACF: converte as definições nativas ($uro_boxes de field-config.php) em
 * grupos de campos locais do ACF, reaproveitando as mesmas chaves de meta (uro_*),
 * de modo que todo o conteúdo já preenchido aparece automaticamente na edição.
 *
 * Fonte única: para adicionar/alterar campos, edite field-config.php.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( ! function_exists( 'acf_add_local_field_group' ) ) { return; } // Sem ACF, o tema usa os meta boxes nativos.

/* ------------------------------------------------------ acf-json (sync UI) */
// Permite que ajustes feitos na interface do ACF sejam salvos junto do tema.
add_filter( 'acf/settings/save_json', function () { return URO_DIR . '/acf-json'; } );
add_filter( 'acf/settings/load_json', function ( $paths ) { $paths[] = URO_DIR . '/acf-json'; return $paths; } );

/* ------------------------------------------- Editor clássico (edição intuitiva) */
// Páginas e serviços são guiados por campos: sem o editor de blocos, os campos ACF
// ficam no centro da tela (não escondidos na gaveta "Caixas de metadados").
add_filter( 'use_block_editor_for_post_type', function ( $use, $post_type ) {
    return in_array( $post_type, array( 'page', 'servico' ), true ) ? false : $use;
}, 10, 2 );

/* ----------------------------------------------------- Localização por tela */
/** Regras de exibição de cada grupo — mais específicas = admin mais limpo. */
function uro_acf_location( array $box ) {
    $screens = (array) $box['screens'];
    $id      = $box['id'];

    // Contato: bloco global — editável tanto na Home quanto na página de contato.
    if ( 'uro_contato_box' === $id ) {
        return array(
            array(
                array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ),
                array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ),
            ),
            array(
                array( 'param' => 'post_type',     'operator' => '==', 'value' => 'page' ),
                array( 'param' => 'page_template', 'operator' => '==', 'value' => 'page-contato.php' ),
            ),
        );
    }

    // Grupos amarrados a um template específico (aparecem só onde fazem sentido).
    $por_template = array(
        'uro_medico' => 'page-medico.php',
    );
    if ( isset( $por_template[ $id ] ) ) {
        return array( array(
            array( 'param' => 'post_type',     'operator' => '==', 'value' => 'page' ),
            array( 'param' => 'page_template', 'operator' => '==', 'value' => $por_template[ $id ] ),
        ) );
    }

    // Banner: páginas internas (não a Home, que usa o Hero) OU serviços.
    if ( in_array( 'page', $screens, true ) && in_array( 'servico', $screens, true ) ) {
        return array(
            array(
                array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ),
                array( 'param' => 'page_type', 'operator' => '!=', 'value' => 'front_page' ),
            ),
            array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'servico' ) ),
        );
    }

    // Só serviços.
    if ( array( 'servico' ) === $screens ) {
        return array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'servico' ) ) );
    }

    // Exclusivo da Home.
    if ( ! empty( $box['only_front'] ) ) {
        return array( array(
            array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ),
            array( 'param' => 'page_type', 'operator' => '==', 'value' => 'front_page' ),
        ) );
    }

    // Qualquer página interna (menos a Home).
    if ( ! empty( $box['not_front'] ) ) {
        return array( array(
            array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ),
            array( 'param' => 'page_type', 'operator' => '!=', 'value' => 'front_page' ),
        ) );
    }

    return array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ) ) );
}

/* --------------------------------------------------- Conversão de um campo */
/**
 * @param array  $f       Definição nativa do campo.
 * @param string $prefix  Prefixo para gerar chaves ACF únicas.
 * @param bool   $is_sub  Subcampo de repeater? (nome sem prefixo uro_).
 */
function uro_acf_field( array $f, $prefix, $is_sub = false ) {
    $type = $f['type'] ?? 'text';
    $af = array(
        'key'          => 'field_' . $prefix . $f['key'],
        'label'        => $f['label'] ?? $f['key'],
        // Topo: nome com prefixo uro_ (casa com a meta existente). Subcampo: nome puro.
        'name'         => $is_sub ? $f['key'] : 'uro_' . $f['key'],
        // esc_html: o ACF interpreta a instrução como HTML; sem isso, exemplos como
        // "<br>" some da tela.
        'instructions' => isset( $f['desc'] ) ? esc_html( $f['desc'] ) : '',
    );

    switch ( $type ) {
        case 'textarea':
            $af['type']      = 'textarea';
            $af['rows']      = 3;
            $af['new_lines'] = ''; // Não converter quebras em <br> (o tema controla).
            break;

        case 'wysiwyg':
            $af['type']         = 'wysiwyg';
            $af['tabs']         = 'all';
            $af['toolbar']      = 'full';
            $af['media_upload'] = 1;
            break;

        case 'url':
            $af['type'] = 'url';
            break;

        case 'image':
            $af['type']          = 'image';
            $af['return_format'] = 'id'; // O tema espera o ID do anexo.
            $af['preview_size']  = 'medium';
            $af['library']       = 'all';
            break;

        case 'file':
            $af['type']          = 'file';
            $af['return_format'] = 'id'; // o tema resolve a URL pelo ID
            $af['library']       = 'all';
            break;

        case 'select':
            $af['type']    = 'select';
            $af['choices'] = $f['options'] ?? array();
            break;

        case 'checkbox':
            $af['type']    = 'true_false';
            $af['ui']      = 1;
            $af['message'] = $f['cb_label'] ?? '';
            break;

        case 'repeater':
            $af['type']         = 'repeater';
            $af['layout']       = 'block';
            $af['button_label'] = '+ ' . ( $f['row_label'] ?? 'Item' );
            $af['sub_fields']   = array();
            // "_row_" separa a chave do subcampo da de um campo de topo homônimo
            // (ex.: repeater "medico_areas" + subcampo "titulo" NÃO colide com o
            // campo de topo "medico_areas_titulo").
            foreach ( (array) ( $f['fields'] ?? array() ) as $sf ) {
                $af['sub_fields'][] = uro_acf_field( $sf, $prefix . $f['key'] . '_row_', true );
            }
            break;

        case 'text':
        default:
            $af['type'] = 'text';
            break;
    }

    return $af;
}

/* ------------------------------------------ Registro dos grupos no ACF */
add_action( 'acf/init', function () {
    global $uro_boxes;
    if ( empty( $uro_boxes ) ) { return; }

    $order = 0;
    foreach ( $uro_boxes as $box ) {
        $prefix = str_replace( 'uro_', '', $box['id'] ) . '_';
        $fields = array();
        foreach ( $box['fields'] as $f ) {
            $fields[] = uro_acf_field( $f, $prefix );
        }
        acf_add_local_field_group( array(
            'key'                   => 'group_' . $box['id'],
            'title'                 => $box['title'],
            'fields'                => $fields,
            'location'              => uro_acf_location( $box ),
            'menu_order'            => $order++,
            'position'              => 'normal',
            'style'                 => 'default',
            'label_placement'       => 'top',
            'instruction_placement' => 'label',
            'active'                => true,
            'description'           => 'Definido no tema (field-config.php).',
        ) );
    }
} );

/* --------------------------------- Migração: repeaters nativos → formato ACF */
/**
 * Os repeaters nativos guardam um array serializado numa única meta; o ACF guarda
 * um contador + submetas. Esta rotina é AUTO-REGENERATIVA: sempre que encontra uma
 * meta de repeater ainda em formato nativo (array), converte para o formato ACF.
 * É idempotente (metas já convertidas são um contador inteiro, e são ignoradas),
 * o que a torna segura em instalações novas (após o seed) e em produção.
 */
add_action( 'admin_init', 'uro_acf_migrate_repeaters', 99 );
function uro_acf_migrate_repeaters() {
    if ( ! function_exists( 'update_field' ) ) { return; }
    // Estrangula a varredura no admin (a conversão em si é idempotente).
    if ( get_transient( 'uro_acf_migr_scan' ) ) { return; }
    set_transient( 'uro_acf_migr_scan', 1, 5 * MINUTE_IN_SECONDS );

    global $uro_boxes;
    if ( empty( $uro_boxes ) ) { return; }

    // Mapa metakey => field_key para todos os repeaters de topo.
    $repeaters = array();
    foreach ( $uro_boxes as $box ) {
        $prefix = str_replace( 'uro_', '', $box['id'] ) . '_';
        foreach ( $box['fields'] as $f ) {
            if ( ( $f['type'] ?? '' ) === 'repeater' ) {
                $repeaters[ 'uro_' . $f['key'] ] = 'field_' . $prefix . $f['key'];
            }
        }
    }
    if ( ! $repeaters ) { return; }

    $posts = get_posts( array(
        'post_type'   => array( 'page', 'servico' ),
        'numberposts' => -1,
        'post_status' => 'any',
        'fields'      => 'ids',
    ) );

    foreach ( $posts as $pid ) {
        foreach ( $repeaters as $metakey => $field_key ) {
            $raw = get_post_meta( $pid, $metakey, true );
            if ( ! is_array( $raw ) || ! count( $raw ) ) { continue; } // Já convertido ou vazio.
            // Parte do zero para evitar ambiguidade entre "contador ACF" e array serializado.
            delete_post_meta( $pid, $metakey );
            update_field( $field_key, array_values( $raw ), $pid );
        }
    }
}
