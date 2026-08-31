<?php
/**
 * Framework de campos personalizados nativo (sem plugin).
 * Suporta: text, textarea, wysiwyg, url, select, checkbox, image e repeater.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

global $uro_boxes;
$uro_boxes = array();

/** Registra um grupo de campos (meta box). */
function uro_register_box( array $box ) {
    global $uro_boxes;
    $uro_boxes[] = wp_parse_args( $box, array(
        'id'      => '',
        'title'   => '',
        'screens' => array( 'page' ),
        'context' => 'normal',
        'fields'  => array(),
    ) );
}

/* ---------------------------------------------------------------- Leitura */

/** Valor de um campo (meta nativa) com fallback para o padrão do tema. */
function uro_field( $key, $default = '', $post_id = null ) {
    $post_id = $post_id ?: get_the_ID();
    if ( $post_id ) {
        $val = get_post_meta( $post_id, 'uro_' . $key, true );
        if ( '' !== $val && null !== $val && array() !== $val ) {
            return $val;
        }
    }
    // Compatibilidade opcional com ACF, se um dia for instalado.
    if ( function_exists( 'get_field' ) ) {
        $val = get_field( $key, $post_id );
        if ( '' !== $val && null !== $val && array() !== $val ) { return $val; }
    }
    return $default;
}

/** Linhas de um repeater. Retorna array de arrays (ou $default se vazio). */
function uro_rows( $key, $default = array(), $post_id = null ) {
    $post_id = $post_id ?: get_the_ID();
    if ( ! $post_id ) { return $default; }
    // Com ACF ativo, os repeaters ficam no formato de linhas do ACF (contador + subcampos),
    // então lemos via get_field(); sem ACF, caímos no array serializado nativo.
    if ( class_exists( 'ACF' ) && function_exists( 'get_field' ) ) {
        $rows = get_field( 'uro_' . $key, $post_id );
        return ( is_array( $rows ) && count( $rows ) ) ? array_values( $rows ) : $default;
    }
    $rows = get_post_meta( $post_id, 'uro_' . $key, true );
    return ( is_array( $rows ) && count( $rows ) ) ? array_values( $rows ) : $default;
}

/** Imagem: aceita ID de anexo salvo no campo; senão usa os defaults. */
function uro_img( $key, array $defaults, $post_id = null ) {
    $id = uro_field( $key, 0, $post_id );
    if ( is_array( $id ) ) { $id = $id['id'] ?? 0; }
    $id = (int) $id;
    if ( $id ) {
        $src = wp_get_attachment_image_src( $id, 'full' );
        if ( $src ) {
            return array(
                'url'    => $src[0],
                'width'  => $src[1],
                'height' => $src[2],
                'alt'    => get_post_meta( $id, '_wp_attachment_image_alt', true ) ?: ( $defaults['alt'] ?? '' ),
            );
        }
    }
    return $defaults;
}

/** URL de um arquivo (campo 'file' guarda o ID do anexo). */
function uro_file_url( $key, $default = '', $post_id = null ) {
    $id = uro_field( $key, 0, $post_id );
    if ( is_array( $id ) ) { $id = $id['ID'] ?? ( $id['id'] ?? 0 ); }
    $id  = (int) $id;
    $url = $id ? wp_get_attachment_url( $id ) : '';
    return $url ?: $default;
}

/** Imagem a partir de um ID já conhecido (usado dentro de repeaters). */
function uro_img_from_id( $id, array $defaults = array() ) {
    $id = (int) $id;
    if ( $id ) {
        $src = wp_get_attachment_image_src( $id, 'full' );
        if ( $src ) {
            return array(
                'url'    => $src[0],
                'width'  => $src[1],
                'height' => $src[2],
                'alt'    => get_post_meta( $id, '_wp_attachment_image_alt', true ) ?: ( $defaults['alt'] ?? '' ),
            );
        }
    }
    return $defaults;
}

/** <img> escapado com dimensões (evita CLS). */
function uro_img_tag( array $img, $class = '', $loading = 'lazy' ) {
    if ( empty( $img['url'] ) ) { return ''; }
    return sprintf(
        '<img src="%s" alt="%s"%s%s loading="%s" decoding="async" class="%s">',
        esc_url( $img['url'] ),
        esc_attr( $img['alt'] ?? '' ),
        ! empty( $img['width'] ) ? ' width="' . esc_attr( $img['width'] ) . '"' : '',
        ! empty( $img['height'] ) ? ' height="' . esc_attr( $img['height'] ) . '"' : '',
        esc_attr( $loading ),
        esc_attr( $class )
    );
}

/** Logo da marca (arquivo em assets/img/ ou fallback tipográfico). */
function uro_logo( $variant = 'branca', $class = '' ) {
    $base = '/assets/img/logo-' . ( 'padrao' === $variant ? 'padrao' : 'branca' );
    foreach ( array( 'svg', 'png' ) as $ext ) {
        if ( file_exists( URO_DIR . $base . '.' . $ext ) ) {
            return sprintf(
                '<img src="%s" alt="Uro Centro — Centro de Urologia Avançada" class="uro-logo-img %s" width="172" height="92" decoding="async">',
                esc_url( URO_URI . $base . '.' . $ext ),
                esc_attr( $class )
            );
        }
    }
    $dark = 'padrao' === $variant ? ' uro-logo-text--dark' : '';
    return '<span class="uro-logo-text' . $dark . ' ' . esc_attr( $class ) . '">URO<strong>CENTRO</strong></span>';
}

/* ----------------------------------------------------------------- Admin */

add_action( 'add_meta_boxes', function ( $post_type, $post ) {
    if ( class_exists( 'ACF' ) ) { return; } // ACF assume a interface de edição.
    global $uro_boxes;
    $front = (int) get_option( 'page_on_front' );
    foreach ( $uro_boxes as $box ) {
        if ( ! in_array( $post_type, (array) $box['screens'], true ) ) { continue; }
        // Caixas exclusivas da Home.
        if ( ! empty( $box['only_front'] ) && ( ! $post || (int) $post->ID !== $front ) ) { continue; }
        // Caixas que NÃO devem aparecer na Home.
        if ( ! empty( $box['not_front'] ) && $post && (int) $post->ID === $front ) { continue; }
        add_meta_box(
            $box['id'],
            $box['title'],
            'uro_render_box',
            $post_type,
            $box['context'],
            'default',
            array( 'box' => $box )
        );
    }
}, 10, 2 );

function uro_render_box( $post, $meta ) {
    $box = $meta['args']['box'];
    wp_nonce_field( 'uro_save_fields', 'uro_fields_nonce' );
    echo '<div class="uro-admin">';
    foreach ( $box['fields'] as $field ) {
        uro_render_field( $field, $post->ID );
    }
    echo '</div>';
}

function uro_render_field( array $f, $post_id ) {
    $key   = $f['key'];
    $type  = $f['type'] ?? 'text';
    $label = $f['label'] ?? $key;
    $desc  = $f['desc'] ?? '';
    $name  = "uro[$key]";
    $value = get_post_meta( $post_id, 'uro_' . $key, true );

    echo '<div class="uro-f uro-f--' . esc_attr( $type ) . '">';
    if ( 'repeater' !== $type ) {
        echo '<label class="uro-f__label" for="uro-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label>';
    } else {
        echo '<p class="uro-f__label">' . esc_html( $label ) . '</p>';
    }

    switch ( $type ) {
        case 'textarea':
            printf( '<textarea id="uro-%s" name="%s" rows="3" class="widefat">%s</textarea>',
                esc_attr( $key ), esc_attr( $name ), esc_textarea( $value ) );
            break;

        case 'wysiwyg':
            wp_editor( $value, 'uro_' . $key, array(
                'textarea_name' => $name,
                'textarea_rows' => 8,
                'media_buttons' => true,
            ) );
            break;

        case 'select':
            printf( '<select id="uro-%s" name="%s" class="widefat">', esc_attr( $key ), esc_attr( $name ) );
            foreach ( (array) ( $f['options'] ?? array() ) as $ov => $ol ) {
                printf( '<option value="%s"%s>%s</option>', esc_attr( $ov ), selected( $value, $ov, false ), esc_html( $ol ) );
            }
            echo '</select>';
            break;

        case 'checkbox':
            printf( '<label><input type="checkbox" name="%s" value="1"%s> %s</label>',
                esc_attr( $name ), checked( $value, '1', false ), esc_html( $f['cb_label'] ?? 'Ativar' ) );
            break;

        case 'image':
            uro_render_image_field( $name, $value, $key );
            break;

        case 'repeater':
            uro_render_repeater( $f, $value );
            break;

        case 'url':
        case 'text':
        default:
            printf( '<input type="%s" id="uro-%s" name="%s" value="%s" class="widefat">',
                'url' === $type ? 'url' : 'text', esc_attr( $key ), esc_attr( $name ), esc_attr( $value ) );
            break;
    }

    if ( $desc ) { echo '<p class="uro-f__desc description">' . esc_html( $desc ) . '</p>'; }
    echo '</div>';
}

function uro_render_image_field( $name, $value, $key ) {
    $id  = (int) $value;
    $url = $id ? wp_get_attachment_image_url( $id, 'medium' ) : '';
    echo '<div class="uro-img" data-uro-img>';
    printf( '<input type="hidden" name="%s" value="%s" data-uro-img-input>', esc_attr( $name ), esc_attr( $id ) );
    printf( '<div class="uro-img__prev" data-uro-img-prev>%s</div>',
        $url ? '<img src="' . esc_url( $url ) . '" alt="">' : '' );
    echo '<button type="button" class="button" data-uro-img-pick>Selecionar imagem</button> ';
    echo '<button type="button" class="button-link-delete" data-uro-img-clear>Remover</button>';
    echo '</div>';
}

function uro_render_repeater( array $f, $value ) {
    $key   = $f['key'];
    $subs  = $f['fields'] ?? array();
    $rows  = is_array( $value ) ? array_values( $value ) : array();
    $label = $f['row_label'] ?? 'Item';

    echo '<div class="uro-rep" data-uro-rep data-key="' . esc_attr( $key ) . '">';
    echo '<div class="uro-rep__rows" data-uro-rep-rows>';
    foreach ( $rows as $i => $row ) {
        uro_render_repeater_row( $key, $subs, $row, $i, $label );
    }
    echo '</div>';

    // Template (usado pelo JS ao adicionar).
    echo '<script type="text/html" data-uro-rep-tpl>';
    uro_render_repeater_row( $key, $subs, array(), '__i__', $label );
    echo '</script>';

    echo '<button type="button" class="button button-secondary" data-uro-rep-add>+ Adicionar ' . esc_html( $label ) . '</button>';
    echo '</div>';
}

function uro_render_repeater_row( $key, array $subs, $row, $i, $label ) {
    echo '<div class="uro-rep__row" data-uro-rep-row>';
    echo '<div class="uro-rep__head"><span class="uro-rep__title">' . esc_html( $label ) . '</span>';
    echo '<button type="button" class="button-link-delete" data-uro-rep-del">Remover</button></div>';
    foreach ( $subs as $sf ) {
        $sk    = $sf['key'];
        $stype = $sf['type'] ?? 'text';
        $sname = "uro[$key][$i][$sk]";
        $sval  = is_array( $row ) ? ( $row[ $sk ] ?? '' ) : '';
        echo '<div class="uro-f uro-f--' . esc_attr( $stype ) . '">';
        echo '<label class="uro-f__label">' . esc_html( $sf['label'] ?? $sk ) . '</label>';
        if ( 'image' === $stype ) {
            uro_render_image_field( $sname, $sval, $key . '_' . $sk . '_' . $i );
        } elseif ( 'textarea' === $stype ) {
            printf( '<textarea name="%s" rows="2" class="widefat">%s</textarea>', esc_attr( $sname ), esc_textarea( $sval ) );
        } else {
            printf( '<input type="text" name="%s" value="%s" class="widefat">', esc_attr( $sname ), esc_attr( $sval ) );
        }
        echo '</div>';
    }
    echo '</div>';
}

/* ------------------------------------------------------------------ Save */

add_action( 'save_post', function ( $post_id ) {
    if ( class_exists( 'ACF' ) ) { return; } // ACF cuida do save quando ativo.
    if ( ! isset( $_POST['uro_fields_nonce'] ) || ! wp_verify_nonce( $_POST['uro_fields_nonce'], 'uro_save_fields' ) ) { return; }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
    if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }
    if ( ! isset( $_POST['uro'] ) || ! is_array( $_POST['uro'] ) ) { return; }

    global $uro_boxes;
    $types = array();
    foreach ( $uro_boxes as $box ) {
        foreach ( $box['fields'] as $f ) {
            $types[ $f['key'] ] = $f;
        }
    }

    foreach ( $_POST['uro'] as $key => $raw ) {
        $f    = $types[ $key ] ?? array( 'type' => 'text' );
        $type = $f['type'] ?? 'text';

        if ( 'repeater' === $type && is_array( $raw ) ) {
            $clean = array();
            foreach ( $raw as $row ) {
                if ( ! is_array( $row ) ) { continue; }
                $r = array();
                foreach ( $row as $sk => $sv ) {
                    $r[ sanitize_key( $sk ) ] = is_string( $sv ) ? wp_kses_post( $sv ) : '';
                }
                // Ignora linhas totalmente vazias.
                if ( strlen( trim( implode( '', $r ) ) ) ) { $clean[] = $r; }
            }
            update_post_meta( $post_id, 'uro_' . $key, $clean );
            continue;
        }

        switch ( $type ) {
            case 'wysiwyg':
                $val = wp_kses_post( $raw );
                break;
            case 'textarea':
                $val = wp_kses_post( $raw );
                break;
            case 'url':
                $val = esc_url_raw( $raw );
                break;
            case 'image':
                $val = (int) $raw;
                break;
            case 'checkbox':
                $val = $raw ? '1' : '';
                break;
            default:
                $val = sanitize_text_field( $raw );
        }
        update_post_meta( $post_id, 'uro_' . sanitize_key( $key ), $val );
    }
} );

/* --------------------------------------------------------- Assets do admin */

add_action( 'admin_enqueue_scripts', function ( $hook ) {
    if ( class_exists( 'ACF' ) ) { return; } // Assets do editor nativo só sem ACF.
    if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) { return; }
    wp_enqueue_media();
    wp_enqueue_style( 'uro-admin', URO_URI . '/assets/admin/admin.css', array(), URO_VER );
    wp_enqueue_script( 'uro-admin', URO_URI . '/assets/admin/admin.js', array( 'jquery' ), URO_VER, true );
} );
