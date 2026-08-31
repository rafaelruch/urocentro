<?php
/** Definição de todos os campos editáveis por tela. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/* ============================ MÓDULO DE BANNER ============================ */
uro_register_box( array(
    'id'      => 'uro_banner',
    'title'   => 'Banner (topo da página)',
    'screens' => array( 'page', 'servico' ),
    'fields'  => array(
        array( 'key' => 'banner_eyebrow', 'label' => 'Chapéu (eyebrow)', 'type' => 'text' ),
        array( 'key' => 'banner_titulo',  'label' => 'Título',    'type' => 'textarea', 'desc' => 'Aceita HTML simples (<br>, <span>).' ),
        array( 'key' => 'banner_sub',     'label' => 'Subtítulo',  'type' => 'textarea' ),
        array( 'key' => 'banner_cta_label', 'label' => 'Texto do botão', 'type' => 'text' ),
        array( 'key' => 'banner_cta_url',   'label' => 'Link do botão',  'type' => 'url' ),
        array(
            'key' => 'banner_slides', 'label' => 'Slides de fundo', 'type' => 'repeater', 'row_label' => 'Slide',
            'desc' => 'Um slide = imagem de fundo. Com 2+ slides vira carrossel automático.',
            'fields' => array(
                array( 'key' => 'img', 'label' => 'Imagem', 'type' => 'image' ),
                array( 'key' => 'alt', 'label' => 'Texto alternativo', 'type' => 'text' ),
            ),
        ),
    ),
) );

/* ========================= CONTEÚDO DE PÁGINA (geral) ===================== */
uro_register_box( array(
    'id'        => 'uro_page_blocks',
    'title'     => 'Blocos de conteúdo',
    'screens'   => array( 'page' ),
    'not_front' => true,
    'fields'    => array(
        array( 'key' => 'intro_titulo', 'label' => 'Título da introdução', 'type' => 'textarea' ),
        array( 'key' => 'intro_texto',  'label' => 'Texto da introdução',  'type' => 'wysiwyg' ),
        array(
            'key' => 'blocos', 'label' => 'Blocos (texto + imagem)', 'type' => 'repeater', 'row_label' => 'Bloco',
            'fields' => array(
                array( 'key' => 'titulo', 'label' => 'Título',  'type' => 'text' ),
                array( 'key' => 'texto',  'label' => 'Texto',   'type' => 'textarea' ),
                array( 'key' => 'img',    'label' => 'Imagem',  'type' => 'image' ),
            ),
        ),
        array(
            'key' => 'destaques', 'label' => 'Destaques (cards)', 'type' => 'repeater', 'row_label' => 'Destaque',
            'fields' => array(
                array( 'key' => 'titulo', 'label' => 'Título', 'type' => 'text' ),
                array( 'key' => 'texto',  'label' => 'Texto',  'type' => 'textarea' ),
            ),
        ),
        array( 'key' => 'cta_titulo', 'label' => 'CTA final — título', 'type' => 'text' ),
        array( 'key' => 'cta_texto',  'label' => 'CTA final — texto',  'type' => 'textarea' ),
        array( 'key' => 'cta_label',  'label' => 'CTA final — botão',  'type' => 'text' ),
        array( 'key' => 'cta_url',    'label' => 'CTA final — link',   'type' => 'url' ),
    ),
) );

/* ============================ PÁGINA DE MÉDICO =========================== */
uro_register_box( array(
    'id'        => 'uro_medico',
    'title'     => 'Médico — perfil',
    'screens'   => array( 'page' ),
    'not_front' => true,
    'fields'    => array(
        array( 'key' => 'medico_reg',   'label' => 'Registro (CRM · RQE)', 'type' => 'text' ),
        array( 'key' => 'medico_foto',  'label' => 'Foto do médico', 'type' => 'image' ),
        array( 'key' => 'medico_frase', 'label' => 'Frase de assinatura', 'type' => 'textarea' ),
        array( 'key' => 'medico_areas_titulo', 'label' => 'Áreas — título', 'type' => 'text' ),
        array(
            'key' => 'medico_areas', 'label' => 'Áreas de atuação', 'type' => 'repeater', 'row_label' => 'Área',
            'fields' => array(
                array( 'key' => 'titulo', 'label' => 'Área',  'type' => 'text' ),
                array( 'key' => 'slug',   'label' => 'Slug do tratamento (opcional)', 'type' => 'text', 'desc' => 'Cria link para /tratamentos/<slug>/.' ),
            ),
        ),
        array( 'key' => 'medico_pessoal_titulo', 'label' => 'Fora do consultório — título', 'type' => 'text' ),
        array( 'key' => 'medico_pessoal_texto',  'label' => 'Fora do consultório — texto',  'type' => 'wysiwyg' ),
    ),
) );

/* ==================== SEÇÕES EXTRAS (páginas internas) ==================== */
uro_register_box( array(
    'id'        => 'uro_page_extra',
    'title'     => 'Seções extras da página',
    'screens'   => array( 'page' ),
    'not_front' => true,
    'fields'    => array(
        array( 'key' => 'sec_manifesto', 'label' => 'Frase de manifesto (destaque grande)', 'type' => 'textarea' ),

        array( 'key' => 'pilares_eyebrow', 'label' => 'Pilares — chapéu', 'type' => 'text' ),
        array( 'key' => 'pilares_titulo',  'label' => 'Pilares — título', 'type' => 'text' ),
        array(
            'key' => 'sec_pilares', 'label' => 'Pilares / diferenciais', 'type' => 'repeater', 'row_label' => 'Pilar',
            'fields' => array(
                array( 'key' => 'icone',  'label' => 'Ícone (nome Lucide)', 'type' => 'text', 'desc' => 'Ex.: shield-check, eye-off, gem, stethoscope.' ),
                array( 'key' => 'titulo', 'label' => 'Título', 'type' => 'text' ),
                array( 'key' => 'texto',  'label' => 'Texto',  'type' => 'textarea' ),
            ),
        ),

        array( 'key' => 'contraste_titulo', 'label' => 'Contraste — título', 'type' => 'text' ),
        array(
            'key' => 'sec_contraste', 'label' => 'Contraste (o comum × o nosso)', 'type' => 'repeater', 'row_label' => 'Par',
            'fields' => array(
                array( 'key' => 'ruim', 'label' => 'O que é comum por aí', 'type' => 'text' ),
                array( 'key' => 'bom',  'label' => 'Como fazemos aqui',    'type' => 'text' ),
            ),
        ),

        array( 'key' => 'steps_eyebrow', 'label' => 'Etapas — chapéu', 'type' => 'text' ),
        array( 'key' => 'steps_titulo',  'label' => 'Etapas — título', 'type' => 'text' ),
        array(
            'key' => 'sec_steps', 'label' => 'Etapas (linha do tempo)', 'type' => 'repeater', 'row_label' => 'Etapa',
            'fields' => array(
                array( 'key' => 'titulo', 'label' => 'Título', 'type' => 'text' ),
                array( 'key' => 'texto',  'label' => 'Texto',  'type' => 'textarea' ),
            ),
        ),

        array( 'key' => 'checks_titulo', 'label' => 'Lista de confirmações — título', 'type' => 'text' ),
        array(
            'key' => 'sec_checks', 'label' => 'Lista de confirmações', 'type' => 'repeater', 'row_label' => 'Item',
            'fields' => array( array( 'key' => 'texto', 'label' => 'Item', 'type' => 'text' ) ),
        ),

        array(
            'key' => 'sec_stats', 'label' => 'Números / credenciais', 'type' => 'repeater', 'row_label' => 'Número',
            'fields' => array(
                array( 'key' => 'numero',  'label' => 'Número', 'type' => 'text' ),
                array( 'key' => 'legenda', 'label' => 'Legenda', 'type' => 'text' ),
            ),
        ),

        array( 'key' => 'faq_titulo', 'label' => 'Dúvidas — título', 'type' => 'text' ),
        array(
            'key' => 'sec_faq', 'label' => 'Dúvidas frequentes', 'type' => 'repeater', 'row_label' => 'Pergunta',
            'fields' => array(
                array( 'key' => 'pergunta', 'label' => 'Pergunta', 'type' => 'text' ),
                array( 'key' => 'resposta', 'label' => 'Resposta', 'type' => 'textarea' ),
            ),
        ),
    ),
) );

/* ============================== SERVIÇO ================================== */
uro_register_box( array(
    'id'      => 'uro_servico',
    'title'   => 'Detalhes do serviço',
    'screens' => array( 'servico' ),
    'fields'  => array(
        array( 'key' => 'svc_resumo', 'label' => 'Resumo (aparece nos cards)', 'type' => 'textarea' ),
        array( 'key' => 'svc_tag',    'label' => 'Tag curta', 'type' => 'text', 'desc' => 'Ex.: "Sem corte", "Saúde da mulher".' ),
        array( 'key' => 'svc_oque',   'label' => 'O que é (parágrafo de abertura)', 'type' => 'textarea' ),
        array(
            'key' => 'svc_sinais', 'label' => 'Sinais e sintomas', 'type' => 'repeater', 'row_label' => 'Sinal',
            'fields' => array( array( 'key' => 'texto', 'label' => 'Sinal', 'type' => 'text' ) ),
        ),
        array(
            'key' => 'svc_etapas', 'label' => 'Como tratamos (etapas)', 'type' => 'repeater', 'row_label' => 'Etapa',
            'desc' => 'Se vazio, usa as 4 etapas padrão da clínica.',
            'fields' => array(
                array( 'key' => 'titulo', 'label' => 'Título', 'type' => 'text' ),
                array( 'key' => 'texto',  'label' => 'Texto',  'type' => 'textarea' ),
            ),
        ),
        array( 'key' => 'svc_recuperacao', 'label' => 'Como é a recuperação', 'type' => 'textarea' ),
        array(
            'key' => 'svc_indicacoes', 'label' => 'Indicado para', 'type' => 'repeater', 'row_label' => 'Indicação',
            'fields' => array( array( 'key' => 'texto', 'label' => 'Indicação', 'type' => 'text' ) ),
        ),
        array(
            'key' => 'svc_beneficios', 'label' => 'Benefícios', 'type' => 'repeater', 'row_label' => 'Benefício',
            'fields' => array(
                array( 'key' => 'titulo', 'label' => 'Título', 'type' => 'text' ),
                array( 'key' => 'texto',  'label' => 'Texto',  'type' => 'textarea' ),
            ),
        ),
        array(
            'key' => 'svc_faq', 'label' => 'Perguntas frequentes', 'type' => 'repeater', 'row_label' => 'Pergunta',
            'fields' => array(
                array( 'key' => 'pergunta', 'label' => 'Pergunta', 'type' => 'text' ),
                array( 'key' => 'resposta', 'label' => 'Resposta', 'type' => 'textarea' ),
            ),
        ),
    ),
) );

/* ================================ HOME =================================== */
uro_register_box( array(
    'id'         => 'uro_home_hero',
    'title'      => 'Home — Hero',
    'screens'    => array( 'page' ),
    'only_front' => true,
    'fields'     => array(
        array( 'key' => 'hero_eyebrow', 'label' => 'Chapéu', 'type' => 'text' ),
        array( 'key' => 'hero_titulo',  'label' => 'Título', 'type' => 'textarea' ),
        array( 'key' => 'hero_sub',     'label' => 'Subtítulo', 'type' => 'textarea' ),
        array( 'key' => 'hero_cta',     'label' => 'Botão principal', 'type' => 'text' ),
        array(
            'key' => 'hero_slides', 'label' => 'Slides do hero', 'type' => 'repeater', 'row_label' => 'Slide',
            'fields' => array(
                array( 'key' => 'img', 'label' => 'Imagem', 'type' => 'image' ),
                array( 'key' => 'alt', 'label' => 'Texto alternativo', 'type' => 'text' ),
            ),
        ),
        array( 'key' => 'hero_video',        'label' => 'Vídeo de fundo (MP4)', 'type' => 'file', 'desc' => 'Se preenchido, o vídeo substitui os slides de imagem. Use MP4 H.264, sem áudio.' ),
        array( 'key' => 'hero_video_webm',   'label' => 'Vídeo de fundo (WebM — opcional)', 'type' => 'file', 'desc' => 'Versão mais leve, usada pelos navegadores modernos.' ),
        array( 'key' => 'hero_video_poster', 'label' => 'Pôster do vídeo', 'type' => 'image', 'desc' => 'Aparece na hora, enquanto o vídeo carrega.' ),
        array( 'key' => 'hero_t1_n', 'label' => 'Selo 1 — número', 'type' => 'text' ),
        array( 'key' => 'hero_t1_l', 'label' => 'Selo 1 — legenda', 'type' => 'text' ),
        array( 'key' => 'hero_t2_n', 'label' => 'Selo 2 — número', 'type' => 'text' ),
        array( 'key' => 'hero_t2_l', 'label' => 'Selo 2 — legenda', 'type' => 'text' ),
        array( 'key' => 'hero_t3_n', 'label' => 'Selo 3 — número', 'type' => 'text' ),
        array( 'key' => 'hero_t3_l', 'label' => 'Selo 3 — legenda', 'type' => 'text' ),
    ),
) );

uro_register_box( array(
    'id'         => 'uro_home_cards',
    'title'      => 'Home — Cartões de áreas',
    'screens'    => array( 'page' ),
    'only_front' => true,
    'fields'     => array(
        array(
            'key' => 'home_cards', 'label' => 'Cartões (3 áreas de cuidado)', 'type' => 'repeater', 'row_label' => 'Cartão',
            'fields' => array(
                array( 'key' => 'icone',  'label' => 'Ícone (nome Lucide)', 'type' => 'text', 'desc' => 'Ex.: heart-pulse, activity, settings.' ),
                array( 'key' => 'titulo', 'label' => 'Título', 'type' => 'text' ),
                array( 'key' => 'texto',  'label' => 'Texto',  'type' => 'textarea' ),
            ),
        ),
    ),
) );

uro_register_box( array(
    'id'         => 'uro_home_tratamentos',
    'title'      => 'Home — Tratamentos em destaque',
    'screens'    => array( 'page' ),
    'only_front' => true,
    'fields'     => array(
        array( 'key' => 'tr_titulo', 'label' => 'Título da seção', 'type' => 'text' ),
        array(
            'key' => 'home_tratamentos', 'label' => 'Itens', 'type' => 'repeater', 'row_label' => 'Tratamento',
            'fields' => array(
                array( 'key' => 'titulo', 'label' => 'Nome', 'type' => 'text' ),
                array( 'key' => 'texto',  'label' => 'Descrição curta', 'type' => 'text' ),
                array( 'key' => 'slug',   'label' => 'Tratamento de destino (slug)', 'type' => 'text', 'desc' => 'Ex.: holep, calculo-renal. Se vazio, tenta casar pelo nome; se não achar, leva para a listagem.' ),
            ),
        ),
    ),
) );

uro_register_box( array(
    'id'         => 'uro_home_pilares',
    'title'      => 'Home — Pilares',
    'screens'    => array( 'page' ),
    'only_front' => true,
    'fields'     => array(
        array(
            'key' => 'home_pilares', 'label' => 'Pilares (diferenciais)', 'type' => 'repeater', 'row_label' => 'Pilar',
            'fields' => array(
                array( 'key' => 'icone',  'label' => 'Ícone (nome Lucide)', 'type' => 'text', 'desc' => 'Ex.: award, lock, gem, shield-check.' ),
                array( 'key' => 'titulo', 'label' => 'Título', 'type' => 'text' ),
                array( 'key' => 'texto',  'label' => 'Texto',  'type' => 'textarea' ),
            ),
        ),
    ),
) );

uro_register_box( array(
    'id'         => 'uro_home_stats',
    'title'      => 'Home — Números',
    'screens'    => array( 'page' ),
    'only_front' => true,
    'fields'     => array(
        array(
            'key' => 'home_stats', 'label' => 'Números / credenciais', 'type' => 'repeater', 'row_label' => 'Número',
            'fields' => array(
                array( 'key' => 'numero',  'label' => 'Número / palavra', 'type' => 'text' ),
                array( 'key' => 'legenda', 'label' => 'Legenda', 'type' => 'text' ),
            ),
        ),
    ),
) );

uro_register_box( array(
    'id'         => 'uro_home_secoes',
    'title'      => 'Home — Seções',
    'screens'    => array( 'page' ),
    'only_front' => true,
    'fields'     => array(
        array( 'key' => 'exp_eyebrow', 'label' => 'Por que a Uro Centro — chapéu', 'type' => 'text' ),
        array( 'key' => 'exp_big',     'label' => 'Por que a Uro Centro — título', 'type' => 'textarea' ),
        array( 'key' => 'exp_p1',      'label' => 'Por que — parágrafo 1', 'type' => 'textarea' ),
        array( 'key' => 'exp_p2',      'label' => 'Por que — parágrafo 2', 'type' => 'textarea' ),
        array( 'key' => 'exp_cta',     'label' => 'Por que — botão', 'type' => 'text' ),
        array( 'key' => 'exp_imagem',  'label' => 'Por que — imagem', 'type' => 'image' ),
        array( 'key' => 'band_titulo', 'label' => 'Faixa — título', 'type' => 'text' ),
        array( 'key' => 'band_txt',    'label' => 'Faixa — texto', 'type' => 'textarea' ),
        array( 'key' => 'band_cta',    'label' => 'Faixa — botão', 'type' => 'text' ),
        array( 'key' => 'med_eyebrow', 'label' => 'Especialistas — chapéu', 'type' => 'text' ),
        array( 'key' => 'med_titulo',  'label' => 'Especialistas — título', 'type' => 'text' ),
        array( 'key' => 'med_intro',   'label' => 'Especialistas — intro', 'type' => 'textarea' ),
        array( 'key' => 'med_lucas_nome', 'label' => 'Dr. Lucas — nome', 'type' => 'text' ),
        array( 'key' => 'med_lucas_reg',  'label' => 'Dr. Lucas — registro (CRM · RQE)', 'type' => 'text' ),
        array( 'key' => 'med_lucas_desc', 'label' => 'Dr. Lucas — descrição curta', 'type' => 'text' ),
        array( 'key' => 'med_lucas_img',   'label' => 'Foto Dr. Lucas', 'type' => 'image', 'desc' => 'Opcional. Se vazio, usa a foto do perfil do médico.' ),
        array( 'key' => 'med_raphael_nome', 'label' => 'Dr. Raphael — nome', 'type' => 'text' ),
        array( 'key' => 'med_raphael_reg',  'label' => 'Dr. Raphael — registro (CRM · RQE)', 'type' => 'text' ),
        array( 'key' => 'med_raphael_desc', 'label' => 'Dr. Raphael — descrição curta', 'type' => 'text' ),
        array( 'key' => 'med_raphael_img', 'label' => 'Foto Dr. Raphael', 'type' => 'image', 'desc' => 'Opcional. Se vazio, usa a foto do perfil do médico.' ),
    ),
) );

uro_register_box( array(
    'id'         => 'uro_home_depoimentos',
    'title'      => 'Home — Depoimentos (Google)',
    'screens'    => array( 'page' ),
    'only_front' => true,
    'fields'     => array(
        array( 'key' => 'dep_titulo',     'label' => 'Título', 'type' => 'text' ),
        array( 'key' => 'dep_rating',     'label' => 'Nota (ex.: 4,9)', 'type' => 'text' ),
        array( 'key' => 'dep_count',      'label' => 'Legenda da nota', 'type' => 'text', 'desc' => 'Ex.: "37 avaliações no Google".' ),
        array( 'key' => 'dep_google_url', 'label' => 'Link do perfil no Google', 'type' => 'url' ),
        array(
            'key' => 'dep_reviews', 'label' => 'Avaliações', 'type' => 'repeater', 'row_label' => 'Avaliação',
            'fields' => array(
                array( 'key' => 'texto', 'label' => 'Texto da avaliação', 'type' => 'textarea' ),
                array( 'key' => 'autor', 'label' => 'Autor / cidade', 'type' => 'text' ),
            ),
        ),
    ),
) );

/* ========================= CONTATO (global/tema) ========================= */
uro_register_box( array(
    'id'      => 'uro_contato_box',
    'title'   => 'Contato / Agendamento',
    'screens' => array( 'page' ),
    'fields'  => array(
        array( 'key' => 'ct_eyebrow', 'label' => 'Chapéu (eyebrow)', 'type' => 'text' ),
        array( 'key' => 'ct_titulo', 'label' => 'Título', 'type' => 'text' ),
        array( 'key' => 'ct_txt',    'label' => 'Texto',  'type' => 'textarea' ),
        array( 'key' => 'ct_end',    'label' => 'Endereço / abrangência', 'type' => 'text' ),
        array( 'key' => 'ct_fone',   'label' => 'Telefone / WhatsApp', 'type' => 'text' ),
        array( 'key' => 'ct_email',  'label' => 'E-mail', 'type' => 'text' ),
        array( 'key' => 'ct_mapa',   'label' => 'Mapa do Google (link de incorporação)', 'type' => 'url', 'desc' => 'Cole a URL do mapa terminada em &output=embed. Se preenchido, o mapa aparece abaixo do e-mail.' ),
        array( 'key' => 'ct_btn',    'label' => 'Texto do botão do formulário', 'type' => 'text' ),
        array( 'key' => 'ct_legal',  'label' => 'Aviso legal (rodapé do formulário)', 'type' => 'textarea' ),
    ),
) );
