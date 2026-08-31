<?php
/** Cria automaticamente páginas, serviços e o menu, com o conteúdo do DNA já preenchido. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'URO_SETUP_VERSION', '8' );

add_action( 'admin_init', 'uro_run_setup' );
add_action( 'after_switch_theme', 'uro_run_setup' );

function uro_run_setup() {
    if ( get_option( 'uro_setup_done' ) === URO_SETUP_VERSION ) { return; }

    $pages = uro_setup_pages();
    uro_setup_servicos();
    uro_setup_menu( $pages );
    if ( function_exists( 'uro_seed_options' ) ) { uro_seed_options(); }

    flush_rewrite_rules();

    // Com ACF ativo, converte de imediato os repeaters recém-semeados (formato
    // nativo) para o formato do ACF, sem esperar a varredura estrangulada.
    if ( function_exists( 'uro_acf_migrate_repeaters' ) ) {
        delete_transient( 'uro_acf_migr_scan' );
        uro_acf_migrate_repeaters();
    }

    update_option( 'uro_setup_done', URO_SETUP_VERSION );
}

/** Cria (ou recupera) uma página pelo slug. */
function uro_upsert_page( $slug, $title, $meta = array(), $parent = 0, $template = '' ) {
    // Busca pelo par slug+pai. get_page_by_path() espera o caminho completo
    // ("especialistas/dr-lucas-galdino"), então falhava em páginas filhas e
    // recriava duplicatas a cada nova execução do setup.
    $found = get_posts( array(
        'post_type'   => 'page',
        'name'        => $slug,
        'post_parent' => $parent,
        'post_status' => array( 'publish', 'draft', 'pending', 'private' ),
        'numberposts' => 1,
    ) );
    $existing = $found ? $found[0] : null;
    if ( $existing ) {
        $id = $existing->ID;
        // Publica se estiver como rascunho (ex.: página de privacidade padrão do WP).
        if ( 'publish' !== $existing->post_status ) {
            wp_update_post( array( 'ID' => $id, 'post_status' => 'publish', 'post_title' => $title ) );
        }
        if ( $parent && (int) $existing->post_parent !== (int) $parent ) {
            wp_update_post( array( 'ID' => $id, 'post_parent' => $parent ) );
        }
    } else {
        $id = wp_insert_post( array(
            'post_type'   => 'page',
            'post_title'  => $title,
            'post_name'   => $slug,
            'post_status' => 'publish',
            'post_parent' => $parent,
        ) );
    }
    if ( is_wp_error( $id ) || ! $id ) { return 0; }
    if ( $template ) { update_post_meta( $id, '_wp_page_template', $template ); }
    foreach ( $meta as $k => $v ) {
        if ( '' === get_post_meta( $id, 'uro_' . $k, true ) ) {
            update_post_meta( $id, 'uro_' . $k, $v );
        }
    }
    return $id;
}

function uro_setup_pages() {
    $ids = array();

    // HOME
    $ids['home'] = uro_upsert_page( 'home', 'Home', array(
        // Hero
        'hero_eyebrow' => 'Urologia · Saúde Íntima · Longevidade',
        'hero_titulo'  => 'Qualquer um aplica.<br><span>Só o especialista resolve.</span>',
        'hero_sub'     => 'Medicina exclusiva para quem exige o melhor. Cirurgia robótica, saúde íntima e qualidade de vida — conduzidas por especialistas que respondem por cada resultado.',
        'hero_cta'     => 'Agendar avaliação',
        'hero_t1_n'    => 'Robótica', 'hero_t1_l' => 'cirurgia de referência',
        'hero_t2_n'    => '2',        'hero_t2_l' => 'especialistas titulados',
        'hero_t3_n'    => '100%',     'hero_t3_l' => 'atendimento particular',
        // Cartões de áreas
        'home_cards' => array(
            array( 'icone' => 'heart-pulse', 'titulo' => 'Saúde do Homem', 'texto' => 'Performance, vitalidade e longevidade — disfunção erétil, reposição hormonal e check-up com discrição.' ),
            array( 'icone' => 'activity',    'titulo' => 'Saúde da Mulher', 'texto' => 'Incontinência urinária e bexiga hiperativa — de volta à liberdade de viver sem preocupação, sem cirurgia agressiva.' ),
            array( 'icone' => 'settings',    'titulo' => 'Cirurgia & Robótica', 'texto' => 'Precisão de referência em próstata, rim, bexiga e cálculos — e a cirurgia corretiva que só o especialista resolve.' ),
        ),
        // Tratamentos em destaque
        'tr_titulo'        => 'O que conduzimos com excelência',
        'home_tratamentos' => array(
            array( 'titulo' => 'Cirurgia Robótica',        'texto' => 'Próstata, rim e bexiga com precisão.', 'slug' => 'cirurgia-robotica' ),
            array( 'titulo' => 'Vasectomia & Postectomia', 'texto' => 'Seguras, rápidas e reservadas.', 'slug' => 'vasectomia' ),
            array( 'titulo' => 'Estética Íntima',          'texto' => 'Conduzida por urologista.', 'slug' => 'harmonizacao-peniana' ),
            array( 'titulo' => 'HoLEP',                    'texto' => 'Próstata aumentada, sem corte.', 'slug' => 'holep' ),
            array( 'titulo' => 'Cálculo Renal',            'texto' => 'Tratamento minimamente invasivo.', 'slug' => 'calculo-renal' ),
            array( 'titulo' => 'Incontinência Urinária',   'texto' => 'Liberdade e qualidade de vida.', 'slug' => 'incontinencia-urinaria' ),
        ),
        // Pilares
        'home_pilares' => array(
            array( 'icone' => 'award', 'titulo' => 'Autoridade médica',  'texto' => 'Especialização real, cirurgia robótica, RQE e atualização constante. A medicina vem antes de tudo.' ),
            array( 'icone' => 'lock',  'titulo' => 'Discrição absoluta', 'texto' => 'Questões íntimas exigem atendimento à altura: sigilo total e ambiente reservado, do início ao fim.' ),
            array( 'icone' => 'gem',   'titulo' => 'Alto padrão',        'texto' => 'Atendimento 100% particular, protocolos individualizados e uma experiência à altura de quem exige o melhor.' ),
        ),
        // Números
        'home_stats' => array(
            array( 'numero' => '2',        'legenda' => 'especialistas titulados (RQE)' ),
            array( 'numero' => 'Robótica', 'legenda' => 'cirurgia de referência' ),
            array( 'numero' => '100%',     'legenda' => 'atendimento particular' ),
            array( 'numero' => 'Sigilo',   'legenda' => 'discrição em cada etapa' ),
        ),
        // Por que a Uro Centro
        'exp_eyebrow' => 'Por que a Uro Centro',
        'exp_big'     => 'Quem domina a técnica <em>responde por ela.</em>',
        'exp_p1'      => 'Aqui o procedimento é conduzido por urologista — o único profissional que aplica e também corrige intercorrências. A prova máxima é a cirurgia corretiva: resolvemos inclusive o que outras mãos fizeram errado.',
        'exp_p2'      => 'Verdade na mesa, discrição absoluta e protocolos individualizados. Sem promessas impossíveis, sem resultados artificiais — só medicina de verdade.',
        'exp_cta'     => 'Falar com um especialista',
        // Faixa (band)
        'band_titulo' => 'Dê o primeiro passo com discrição.',
        'band_txt'    => 'Agende uma avaliação reservada com um dos nossos especialistas. Sem julgamento, sem exposição.',
        'band_cta'    => 'Agendar avaliação',
        // Especialistas
        'med_eyebrow' => 'Os especialistas',
        'med_titulo'  => 'Dois urologistas. A mesma elite.',
        'med_intro'   => 'Mesma especialização, mesma capacidade. Com qualquer um deles, você está nas mesmas mãos.',
        'med_lucas_nome'   => 'Dr. Lucas Galdino',
        'med_lucas_reg'    => 'CRM-SC 24257 · RQE 14678',
        'med_lucas_desc'   => 'Cirurgia Robótica e Endourologia. Realiza todos os procedimentos.',
        'med_raphael_nome' => 'Dr. Raphael Lahr',
        'med_raphael_reg'  => 'CRM-SC 15336 · RQE 12374',
        'med_raphael_desc' => 'Urologia e Cirurgia Robótica. Realiza todos os procedimentos.',
        // Depoimentos (placeholder — substituir por avaliações reais com consentimento)
        'dep_titulo'     => 'A confiança de quem já passou por aqui',
        'dep_rating'     => '5,0',
        'dep_count'      => 'avaliações no Google',
        'dep_google_url' => 'https://share.google/2VZoFZEqpsiG5yxqU',
        'dep_reviews'    => array(
            array( 'texto' => 'Atendimento impecável e discreto do início ao fim. Pela primeira vez me senti realmente seguro com a decisão.', 'autor' => 'Paciente · Jaraguá do Sul' ),
            array( 'texto' => 'Voltei a viajar e dormir tranquila. Achei que não tinha solução — e tinha, sem cirurgia agressiva.', 'autor' => 'Paciente · Blumenau' ),
            array( 'texto' => 'Profissionalismo de outro nível. Explicaram tudo com a verdade na mesa, sem promessas vazias.', 'autor' => 'Paciente · Curitiba' ),
            array( 'texto' => 'Ambiente acolhedor e muito reservado. Fui tratado com respeito e atenção do começo ao fim.', 'autor' => 'Paciente · Joinville' ),
            array( 'texto' => 'Explicação clara, sem enrolação. Saí da consulta entendendo exatamente o meu caso e os próximos passos.', 'autor' => 'Paciente · Pomerode' ),
            array( 'texto' => 'Equipe atenciosa e pontual. Recomendo a todos que buscam um cuidado sério e de confiança.', 'autor' => 'Paciente · Guaramirim' ),
        ),
        // Contato / Agendamento
        'ct_eyebrow' => 'Agendamento',
        'ct_titulo'  => 'Agende sua avaliação',
        'ct_txt'     => 'Atendimento reservado, sem julgamento, conduzido por especialista. Preencha e nossa equipe entra em contato com discrição.',
        'ct_end'     => 'Jaraguá do Sul / SC · atendimento em Norte SC, Vale Europeu e Curitiba',
        'ct_fone'    => 'WhatsApp e telefone na avaliação',
        'ct_email'   => 'contato@urocentrojaragua.com.br',
        'ct_btn'     => 'Solicitar avaliação',
        'ct_legal'   => 'Seus dados são tratados com sigilo, conforme a LGPD. Conteúdo informativo; não substitui consulta médica.',
    ) );
    if ( $ids['home'] ) {
        update_option( 'show_on_front', 'page' );
        update_option( 'page_on_front', $ids['home'] );
    }

    // ESPECIALISTAS
    $ids['especialistas'] = uro_upsert_page( 'especialistas', 'Especialistas', array(
        'banner_eyebrow' => 'Os especialistas',
        'banner_titulo'  => 'Dois urologistas.<br><span>A mesma elite.</span>',
        'banner_sub'     => 'Mesma especialização, mesma capacidade. Com qualquer um deles, você está nas mesmas mãos.',
        'banner_cta_label' => 'Agendar avaliação',
        'banner_cta_url'   => '/contato/',
        'checks_titulo'  => 'O que os dois compartilham',
        'sec_checks'     => array(
            array( 'texto' => 'Título de especialista em Urologia com RQE registrado' ),
            array( 'texto' => 'Formação em Cirurgia Robótica — medicina de precisão' ),
            array( 'texto' => 'Residência médica completa em hospital escola' ),
            array( 'texto' => 'Atuação em toda a linha de cuidado: da robótica à saúde íntima' ),
            array( 'texto' => 'Atendimento 100% particular, com tempo real de consulta' ),
            array( 'texto' => 'Conduta baseada em evidência e atualização constante' ),
        ),
        'sec_stats'      => array(
            array( 'numero' => '2',    'legenda' => 'Especialistas titulados' ),
            array( 'numero' => '2015', 'legenda' => 'Início da Uro Centro em Jaraguá do Sul' ),
            array( 'numero' => '100%', 'legenda' => 'Atendimento particular' ),
        ),
        'pilares_eyebrow' => 'Paridade na prática',
        'pilares_titulo'  => 'Por que não existe “escolher o melhor”',
        'sec_pilares'     => array(
            array( 'icone' => 'graduation-cap', 'titulo' => 'Mesma formação', 'texto' => 'Ambos concluíram residência em Urologia e especialização em Cirurgia Robótica. Não há “o júnior” e “o sênior”.' ),
            array( 'icone' => 'stethoscope',    'titulo' => 'Mesmos procedimentos', 'texto' => 'Da cirurgia oncológica robótica à harmonização peniana: os dois conduzem toda a linha de cuidado.' ),
            array( 'icone' => 'message-square', 'titulo' => 'Mesma conduta', 'texto' => 'Protocolos alinhados e discussão conjunta dos casos. O padrão de atendimento não muda conforme a agenda.' ),
        ),
        'faq_titulo'     => 'Sobre escolher o seu especialista',
        'sec_faq'        => array(
            array( 'pergunta' => 'Preciso escolher entre os dois médicos?',
                   'resposta' => 'Não. Ambos têm a mesma especialização e conduzem os mesmos procedimentos. Você pode indicar preferência no agendamento, ou simplesmente marcar com quem tiver a agenda mais próxima.' ),
            array( 'pergunta' => 'Posso ser atendido por um e operado pelo outro?',
                   'resposta' => 'Sim, e isso é comum. Os casos são discutidos em conjunto e os protocolos são alinhados, de modo que a conduta permanece a mesma. Qualquer definição desse tipo é combinada com você antes.' ),
            array( 'pergunta' => 'O que significam CRM e RQE?',
                   'resposta' => 'O CRM é o registro que autoriza o exercício da medicina. O RQE é o Registro de Qualificação de Especialista: comprova formação reconhecida na especialidade. Ambos os nossos médicos têm RQE em Urologia — e você pode conferir os números no Conselho.' ),
            array( 'pergunta' => 'Vocês atendem por convênio?',
                   'resposta' => 'O atendimento é 100% particular. Isso nos permite manter tempo real de consulta, protocolos individualizados e a discrição que o assunto exige.' ),
        ),
        'cta_titulo' => 'Fale com um especialista.',
        'cta_texto'  => 'Atendimento reservado, sem julgamento, 100% particular.',
    ), 0, 'page-especialistas.php' );

    $ids['lucas'] = uro_upsert_page( 'dr-lucas-galdino', 'Dr. Lucas Galdino', array(
        'banner_eyebrow' => 'Quem sou',
        'banner_titulo'  => 'Dr. Lucas Sfier Galdino',
        'banner_sub'     => 'CRM-SC 24257 · RQE 14678 — Urologia e Cirurgia Robótica.',
        'medico_reg'     => 'CRM-SC 24257 · RQE 14678',
        'intro_titulo'   => 'Precisão não é sorte: é engenharia.',
        'medico_frase'   => 'Performance é engenharia, não sorte. Com o corpo é igual: padrão não é luxo, é cuidado com os detalhes.',
        'steps_eyebrow'  => 'Trajetória',
        'steps_titulo'   => 'Formação e especialização',
        'sec_steps'      => array(
            array( 'titulo' => 'Graduação em Medicina', 'texto' => 'Universidade Evangélica do Paraná.' ),
            array( 'titulo' => 'Residências médicas', 'texto' => 'Cirurgia Geral e Urologia no Hospital Evangélico de Curitiba.' ),
            array( 'titulo' => 'Especialização em Laparoscopia', 'texto' => 'IRCAD — referência mundial em cirurgia minimamente invasiva.' ),
            array( 'titulo' => 'Cirurgia Robótica', 'texto' => 'Especialização pelo Instituto Falke.' ),
        ),
        'medico_areas_titulo' => 'O que conduzo',
        'medico_areas'   => array(
            array( 'titulo' => 'Cirurgias robóticas e laparoscópicas (rins, próstata, bexiga e ureteres)', 'slug' => 'cirurgia-robotica' ),
            array( 'titulo' => 'Cirurgias endourológicas (cálculos, rins, próstata e bexiga, sem cortes)', 'slug' => '' ),
            array( 'titulo' => 'Disfunção sexual, ejaculação precoce e incontinência urinária', 'slug' => '' ),
            array( 'titulo' => 'Procedimentos gerais: postectomia, hidrocele, varicocele e tumores testiculares', 'slug' => '' ),
        ),
        'medico_pessoal_titulo' => 'Pai, marido — e apaixonado por precisão.',
        'medico_pessoal_texto'  => '<p>Sou pai do Apolo e da Irene e marido da Suzanne. Sou apaixonado pela minha família e por aproveitar cada momento com ela — e também por carros, rock, viagens e golfe.</p><p>Quem entende de carro sabe: performance é engenharia, não sorte. No seu atendimento, busco a mesma qualidade e precisão que um carro em alta velocidade exige e que uma tacada de golfe precisa para cair no green. Nada ao acaso, tudo calculado para o melhor resultado possível.</p>',
        'cta_titulo'     => 'Agende sua avaliação.',
        'cta_texto'      => 'Atendimento reservado e conduzido por especialista.',
        // Bio profissional (aprovada pelo médico) aqui; a vida pessoal em "Fora do consultório".
        'intro_texto'    => '<p>Sou especialista em Urologia e Cirurgia Robótica, com formação pela Universidade Evangélica do Paraná e residências médicas em Cirurgia Geral e Urologia no Hospital Evangélico de Curitiba. Tenho especialização em Laparoscopia pelo IRCAD e em Cirurgia Robótica pelo Instituto Falke.</p><p>Atuo com foco em soluções modernas e minimamente invasivas para a saúde urológica, unindo alta tecnologia, precisão e recuperação mais rápida para o paciente. Sou comprometido em oferecer tratamentos seguros, eficientes e com foco total na qualidade de vida e no bem-estar dos pacientes de Jaraguá do Sul e região.</p>',
    ), $ids['especialistas'], 'page-medico.php' );

    $ids['raphael'] = uro_upsert_page( 'dr-raphael-lahr', 'Dr. Raphael Lahr', array(
        'banner_eyebrow' => 'Quem sou',
        'banner_titulo'  => 'Dr. Raphael Lahr',
        'banner_sub'     => 'CRM-SC 15336 · RQE 12374 — Urologia e Cirurgia Robótica.',
        'medico_reg'     => 'CRM-SC 15336 · RQE 12374',
        'intro_titulo'   => 'Vence quem tem técnica, disciplina e respeito.',
        'medico_frase'   => 'No tatame não vence o mais forte: vence o mais técnico, o que tem disciplina e respeito.',
        'steps_eyebrow'  => 'Trajetória',
        'steps_titulo'   => 'Formação e especialização',
        'sec_steps'      => array(
            array( 'titulo' => 'Graduação em Medicina', 'texto' => 'Universidade Federal do Paraná.' ),
            array( 'titulo' => 'Residência em Urologia', 'texto' => 'Formação em hospitais de referência no Sul do Brasil.' ),
            array( 'titulo' => 'Cirurgia Robótica', 'texto' => 'Especialização na medicina de precisão, minimamente invasiva.' ),
            array( 'titulo' => 'Uro Centro', 'texto' => 'Fundador da clínica em Jaraguá do Sul em 2015, hoje referência regional em urologia.' ),
        ),
        'medico_areas_titulo' => 'O que conduzo',
        'medico_areas'   => array(
            array( 'titulo' => 'Cirurgias robóticas e laparoscópicas (rins, próstata, bexiga e ureteres)', 'slug' => 'cirurgia-robotica' ),
            array( 'titulo' => 'Cirurgias endourológicas (cálculos e patologias urológicas, sem cortes)', 'slug' => '' ),
            array( 'titulo' => 'Disfunção sexual, ejaculação precoce e incontinência urinária', 'slug' => '' ),
            array( 'titulo' => 'Procedimentos gerais: postectomia, hidrocele, varicocele e tumores testiculares', 'slug' => '' ),
        ),
        'medico_pessoal_titulo' => 'O que o judô me ensinou sobre medicina.',
        'medico_pessoal_texto'  => '<p>Sou pai do Bento e do Romeo, marido da Helena e tutor da Terra. Sou apaixonado por estar com a minha família e por viajar com eles, pela MPB e pelo beach tênis.</p><p>Mas é no judô que aprendi o que levo para a medicina: no tatame, não vence o mais forte — vence o mais técnico, o que tem disciplina e respeito. No seu atendimento, busco o movimento certo na hora certa: nada forçado, nada apressado, com a discrição que o assunto exige.</p>',
        'cta_titulo'     => 'Agende sua avaliação.',
        'cta_texto'      => 'Atendimento reservado e conduzido por especialista.',
        // Bio profissional (aprovada pelo médico) aqui; a vida pessoal em "Fora do consultório".
        'intro_texto'    => '<p>Sou especialista em Urologia e Cirurgia Robótica, formado pela Universidade Federal do Paraná, com sólida trajetória em hospitais de referência no Sul do Brasil.</p><p>Atuo com o que há de mais avançado na medicina, unindo tecnologia de ponta, precisão cirúrgica e foco em procedimentos minimamente invasivos. Minha missão é oferecer soluções seguras e modernas que respeitem o conforto, o sigilo e a qualidade de vida de cada paciente.</p>',
    ), $ids['especialistas'], 'page-medico.php' );

    // POR QUE A URO CENTRO
    $ids['porque'] = uro_upsert_page( 'por-que-a-uro-centro', 'Por que a Uro Centro', array(
        'banner_eyebrow' => 'Por que a Uro Centro',
        'banner_titulo'  => 'Quem domina a técnica <span>responde por ela.</span>',
        'banner_sub'     => 'A prova máxima do especialista é a cirurgia corretiva: resolvemos inclusive o que outras mãos fizeram errado.',
        'intro_titulo'   => 'Qualquer um aplica. Só o especialista resolve.',
        'intro_texto'    => '<p>Aqui o procedimento é conduzido por urologista — o único profissional que aplica e também corrige intercorrências. Verdade na mesa, discrição absoluta e protocolos individualizados. Sem promessas impossíveis, sem resultados artificiais.</p>',
        'sec_manifesto'  => 'O procedimento é o carro.<br><span>A confiança é a marca.</span>',
        'pilares_eyebrow' => 'Os quatro pilares',
        'pilares_titulo'  => 'O que sustenta cada decisão aqui',
        'sec_pilares'    => array(
            array( 'icone' => 'award',      'titulo' => 'Autoridade médica', 'texto' => 'Especialização real, cirurgia robótica, RQE e atualização constante. A medicina vem antes de tudo — inclusive do marketing.' ),
            array( 'icone' => 'message-square', 'titulo' => 'Verdade radical', 'texto' => 'Falamos o que funciona e o que não funciona, com riscos e alternativas na mesa. A verdade que o mercado esconde é o que gera confiança.' ),
            array( 'icone' => 'eye-off',    'titulo' => 'Discrição absoluta', 'texto' => 'Questões íntimas exigem atendimento à altura: sigilo total e ambiente reservado, do primeiro contato ao acompanhamento.' ),
            array( 'icone' => 'gem',        'titulo' => 'Alto padrão', 'texto' => 'Atendimento 100% particular, protocolos individualizados e uma experiência à altura de quem exige o melhor.' ),
        ),
        'contraste_titulo' => 'A diferença aparece quando algo sai do previsto',
        'sec_contraste'  => array(
            array( 'ruim' => 'Procedimento aplicado por quem não é médico', 'bom' => 'Conduzido por urologista com RQE na especialidade' ),
            array( 'ruim' => 'Promessa de resultado fechada antes de examinar', 'bom' => 'Avaliação primeiro; conduta definida caso a caso' ),
            array( 'ruim' => 'Se houver intercorrência, encaminham para outro', 'bom' => 'Quem conduz é quem responde e corrige' ),
            array( 'ruim' => 'Consulta cronometrada, em clínica de volume', 'bom' => 'Tempo real de consulta, com escuta e exame' ),
            array( 'ruim' => 'Assunto íntimo tratado com constrangimento', 'bom' => 'Ambiente reservado e conversa de igual para igual' ),
        ),
        'steps_eyebrow'  => 'Como funciona',
        'steps_titulo'   => 'Como é ser atendido aqui',
        'sec_steps'      => array(
            array( 'titulo' => 'Contato reservado', 'texto' => 'Você preenche o formulário e nossa equipe retorna com discrição, sem exposição e sem insistência.' ),
            array( 'titulo' => 'Avaliação sem pressa', 'texto' => 'História clínica, exame e exames complementares quando necessários. É aqui que o diagnóstico se define — não antes.' ),
            array( 'titulo' => 'A verdade na mesa', 'texto' => 'Explicamos o que é possível, o que não é, os riscos e as alternativas. Se o melhor caminho não for um procedimento, dizemos isso.' ),
            array( 'titulo' => 'Condução por especialista', 'texto' => 'O mesmo médico que avaliou conduz o tratamento, com técnica moderna e estrutura adequada.' ),
            array( 'titulo' => 'Acompanhamento até a alta', 'texto' => 'Retornos programados e canal aberto para dúvidas durante toda a recuperação.' ),
        ),
        'sec_stats'      => array(
            array( 'numero' => '2015', 'legenda' => 'Atendendo em Jaraguá do Sul' ),
            array( 'numero' => '2',    'legenda' => 'Urologistas titulados com RQE' ),
            array( 'numero' => '18',   'legenda' => 'Procedimentos e tratamentos' ),
            array( 'numero' => '100%', 'legenda' => 'Atendimento particular' ),
        ),
        'faq_titulo'     => 'O que costumam nos perguntar antes de marcar',
        'sec_faq'        => array(
            array( 'pergunta' => 'Por que procurar um urologista e não uma clínica de estética?',
                   'resposta' => 'Porque o urologista é o profissional formado para avaliar a causa, indicar a conduta e responder por eventuais intercorrências. Aplicar é uma etapa; diagnosticar e resolver é outra — e exige especialidade registrada.' ),
            array( 'pergunta' => 'Vocês corrigem procedimentos feitos por outros profissionais?',
                   'resposta' => 'Sim. A cirurgia corretiva é parte relevante do nosso trabalho, inclusive em casos de aplicação de PMMA feita por terceiros. A avaliação define o que é possível corrigir em cada situação.' ),
            array( 'pergunta' => 'Meu caso será tratado com sigilo?',
                   'resposta' => 'Sim. Dados de saúde e imagens ficam restritos à equipe médica, conforme a LGPD, e o ambiente de atendimento é reservado. Nenhuma informação sua é usada em divulgação.' ),
            array( 'pergunta' => 'Vocês garantem o resultado?',
                   'resposta' => 'Não — e desconfie de quem garante. A medicina trabalha com indicação correta, técnica adequada e acompanhamento. O que garantimos é honestidade sobre o que esperar no seu caso.' ),
            array( 'pergunta' => 'Atendem pacientes de fora de Jaraguá do Sul?',
                   'resposta' => 'Sim. Recebemos pacientes de todo o Norte de Santa Catarina, do Vale Europeu e da região de Curitiba. Podemos organizar a agenda para concentrar avaliação e exames.' ),
        ),
        'cta_titulo' => 'Dê o primeiro passo com discrição.',
        'cta_texto'  => 'Agende uma avaliação reservada com um dos nossos especialistas.',
        'cta_label'  => 'Agendar avaliação',
        'cta_url'    => '/contato/',
    ), 0, 'page-porque.php' );

    // DEPOIMENTOS
    $ids['depoimentos'] = uro_upsert_page( 'depoimentos', 'Depoimentos', array(
        'banner_eyebrow' => 'Depoimentos',
        'banner_titulo'  => 'A confiança de quem <span>já passou por aqui.</span>',
        'banner_sub'     => 'Avaliações reais de pacientes atendidos na Uro Centro.',
        'intro_titulo'   => 'Confiança não se anuncia. Se comprova.',
        'intro_texto'    => '<p>Quem procura um urologista raramente quer falar sobre isso em público — e nós respeitamos isso acima de tudo. Por isso não exibimos antes e depois, não usamos histórias sensacionalistas e não publicamos nada sem autorização expressa do paciente.</p><p>O que você lê aqui são avaliações espontâneas, deixadas publicamente por quem passou pelo nosso atendimento. Nomes e detalhes clínicos permanecem sob sigilo.</p>',
        'sec_manifesto'  => 'Ninguém deveria aceitar perder isso<br><span>como “coisa da idade”. E não precisa.</span>',
        'pilares_eyebrow' => 'Discrição em primeiro lugar',
        'pilares_titulo'  => 'Por que você não verá antes e depois aqui',
        'sec_pilares'    => array(
            array( 'icone' => 'shield-check', 'titulo' => 'Ética médica', 'texto' => 'O Conselho Federal de Medicina veda a promessa de resultados e o uso sensacionalista de imagens. Seguimos essa regra por convicção, não por obrigação.' ),
            array( 'icone' => 'eye-off',      'titulo' => 'Privacidade do paciente', 'texto' => 'Imagens e dados de saúde ficam restritos à equipe médica. Nada é publicado sem autorização expressa e específica.' ),
            array( 'icone' => 'message-square', 'titulo' => 'Avaliação espontânea', 'texto' => 'Preferimos a palavra livre de quem foi atendido à produção de depoimento encomendado. É menos vistoso e vale muito mais.' ),
        ),
        'faq_titulo'     => 'Sobre depoimentos e privacidade',
        'sec_faq'        => array(
            array( 'pergunta' => 'Posso conversar com algum paciente que já fez o procedimento?',
                   'resposta' => 'Não intermediamos esse tipo de contato: expor um paciente a outro quebraria o sigilo que prometemos a ambos. Na avaliação, o médico explica com detalhes o que se espera no seu caso e responde a todas as suas dúvidas.' ),
            array( 'pergunta' => 'Meu nome pode aparecer em algum lugar?',
                   'resposta' => 'Não. Nenhum dado seu é usado em divulgação. Caso algum dia queira deixar uma avaliação pública, isso parte exclusivamente de você e do seu próprio perfil.' ),
            array( 'pergunta' => 'Como sei que as avaliações são verdadeiras?',
                   'resposta' => 'Elas ficam no perfil público da clínica no Google, fora do nosso controle editorial — qualquer pessoa pode conferir a origem e a data de cada uma.' ),
        ),
        'cta_titulo' => 'Quer fazer parte dessas histórias?',
        'cta_texto'  => 'Agende uma avaliação reservada com um dos nossos especialistas.',
    ), 0, 'page-depoimentos.php' );

    // CONTATO
    $ids['contato'] = uro_upsert_page( 'contato', 'Contato', array(
        'banner_eyebrow' => 'Agendamento',
        'banner_titulo'  => 'Agende sua <span>avaliação.</span>',
        'banner_sub'     => 'Atendimento reservado, sem julgamento, conduzido por especialista.',
        'ct_eyebrow' => 'Agendamento',
        'ct_titulo' => 'Agende sua avaliação',
        'ct_txt'    => 'Atendimento reservado, sem julgamento, conduzido por especialista. Preencha e nossa equipe entra em contato com discrição.',
        'ct_end'    => 'R. Amazonas, 75 — Centro · Jaraguá do Sul/SC · 89253-030',
        'ct_fone'   => '(47) 3084-0003 · WhatsApp e telefone',
        'ct_email'  => 'contato@urocentrojaragua.com.br',
        'ct_mapa'   => 'https://www.google.com/maps?q=' . rawurlencode( 'R. Amazonas, 75 - Centro, Jaraguá do Sul - SC, 89253-030' ) . '&output=embed',
        'ct_btn'    => 'Solicitar avaliação',
        'ct_legal'  => 'Seus dados são tratados com sigilo, conforme a LGPD. Conteúdo informativo; não substitui consulta médica.',
        'steps_eyebrow' => 'O que acontece depois',
        'steps_titulo'  => 'Como funciona sua primeira avaliação',
        'sec_steps'     => array(
            array( 'titulo' => 'Você envia o formulário', 'texto' => 'Apenas os dados necessários para o contato. Nada sobre o seu caso precisa ser detalhado por escrito.' ),
            array( 'titulo' => 'Nossa equipe retorna', 'texto' => 'Em horário comercial, com discrição: identificamos a clínica sem expor o motivo do contato.' ),
            array( 'titulo' => 'Agendamos a avaliação', 'texto' => 'Escolhemos juntos o melhor horário e informamos a localização e o que levar, se houver exames anteriores.' ),
            array( 'titulo' => 'Consulta com o especialista', 'texto' => 'Tempo real de consulta, com escuta, exame e a verdade na mesa sobre o que é possível no seu caso.' ),
        ),
        'pilares_eyebrow' => 'Atendimento',
        'pilares_titulo'  => 'Onde estamos e como falamos com você',
        'sec_pilares'   => array(
            array( 'icone' => 'map-pin', 'titulo' => 'Jaraguá do Sul / SC', 'texto' => 'Recebemos pacientes de todo o Norte de Santa Catarina, do Vale Europeu e da região de Curitiba. O endereço completo é enviado na confirmação.' ),
            array( 'icone' => 'clock',   'titulo' => 'Horário de atendimento', 'texto' => 'Segunda a sexta, em horário comercial. Retornamos as solicitações do fim de semana no primeiro dia útil.' ),
            array( 'icone' => 'lock',    'titulo' => 'Contato discreto', 'texto' => 'Ligações e mensagens identificam apenas a clínica. Seus dados de saúde ficam restritos à equipe médica, conforme a LGPD.' ),
        ),
        'faq_titulo'    => 'Antes de agendar',
        'sec_faq'       => array(
            array( 'pergunta' => 'O atendimento é por convênio?',
                   'resposta' => 'Não. O atendimento é 100% particular, o que nos permite manter tempo real de consulta, protocolos individualizados e a discrição que o assunto exige. As condições são apresentadas com clareza na avaliação.' ),
            array( 'pergunta' => 'Em quanto tempo recebo retorno?',
                   'resposta' => 'Normalmente no mesmo dia útil. Solicitações enviadas à noite ou no fim de semana são respondidas no primeiro dia útil seguinte.' ),
            array( 'pergunta' => 'Preciso contar meu caso no formulário?',
                   'resposta' => 'Não. Basta o essencial para o contato. Tudo o que for clínico é conversado diretamente com o médico, em ambiente reservado.' ),
            array( 'pergunta' => 'Posso enviar fotos pelo WhatsApp?',
                   'resposta' => 'Evite. Imagens de caráter íntimo não devem circular por mensagem. Esse tipo de avaliação é feito presencialmente, com o médico, e nunca é tratado por atendimento automatizado.' ),
            array( 'pergunta' => 'Atendem em outra cidade?',
                   'resposta' => 'O atendimento presencial é em Jaraguá do Sul. Para quem vem de fora, conseguimos organizar a agenda para concentrar avaliação e exames na mesma viagem.' ),
        ),
    ), 0, 'page-contato.php' );

    // PRIVACIDADE
    $ids['privacidade'] = uro_upsert_page( 'politica-de-privacidade', 'Política de Privacidade', array(
        'banner_eyebrow' => 'LGPD',
        'banner_titulo'  => 'Política de Privacidade',
        'banner_sub'     => 'Como tratamos os seus dados, conforme a Lei Geral de Proteção de Dados.',
        'intro_titulo'   => 'Seus dados são tratados com sigilo',
        'intro_texto'    => '<p>A Uro Centro trata dados pessoais com a mesma discrição do atendimento clínico. Coletamos apenas o necessário para o agendamento e o cuidado, com consentimento claro e finalidade específica.</p><p>Dados sensíveis de saúde e imagens são restritos à equipe médica. Você pode solicitar acesso, correção ou exclusão dos seus dados a qualquer momento pelos nossos canais de contato.</p>',
    ) );

    return $ids;
}

/** Cria os serviços (CPT) com o conteúdo do DNA. */
function uro_setup_servicos() {
    $areas = array(
        'homem'   => 'Saúde do Homem',
        'mulher'  => 'Saúde da Mulher',
        'cirurgia'=> 'Cirurgia & Robótica',
    );
    foreach ( $areas as $slug => $name ) {
        if ( ! term_exists( $slug, 'area_servico' ) ) {
            wp_insert_term( $name, 'area_servico', array( 'slug' => $slug ) );
        }
    }

    $servicos = array(
        array( 'cirurgia-robotica', 'Cirurgia Robótica', 'cirurgia', 'Precisão de referência em próstata, rim e bexiga.', 'Alta precisão',
            'A cirurgia robótica permite operar com precisão milimétrica, menor sangramento e recuperação mais rápida. Conduzimos os principais procedimentos oncológicos urológicos — próstata, rim e bexiga — com a técnica que preserva o que importa.' ),
        array( 'holep', 'HoLEP', 'homem', 'Tratamento da próstata aumentada sem corte, com recuperação rápida.', 'Sem corte',
            'O HoLEP trata a próstata aumentada (hiperplasia benigna) por via endoscópica, sem cortes, com alívio duradouro do jato fraco e das idas ao banheiro à noite.' ),
        array( 'calculo-renal', 'Cálculo Renal', 'homem', 'Tratamento minimamente invasivo para pedra nos rins.', 'Minimamente invasivo',
            'Da cólica renal ao tratamento definitivo: usamos laser e técnicas endoscópicas para eliminar cálculos sem cortes, com retorno rápido à rotina.' ),
        array( 'vasectomia', 'Vasectomia', 'homem', 'Decisão consciente, procedimento rápido e reservado.', 'Planejamento familiar',
            'Procedimento rápido, seguro e definitivo para quem já decidiu não ter mais filhos. Feito com anestesia local, discrição total e orientação completa antes e depois.' ),
        array( 'reversao-de-vasectomia', 'Reversão de Vasectomia', 'homem', 'A possibilidade de voltar atrás, com técnica microcirúrgica.', 'Microcirurgia',
            'Quando os planos mudam, a reversão de vasectomia devolve a possibilidade de ter filhos. Técnica microcirúrgica delicada, conduzida por especialista.' ),
        array( 'postectomia', 'Postectomia', 'homem', 'Procedimento seguro e reservado, com recuperação tranquila.', 'Cirurgia',
            'Indicada para fimose, inflamações de repetição e questões estéticas. Realizada com técnica moderna, cuidado com o resultado e recuperação tranquila.' ),
        array( 'harmonizacao-peniana', 'Harmonização Peniana', 'homem', 'Mais volume e firmeza, conduzida por urologista.', 'Estética íntima',
            'Ganho de volume e firmeza com avaliação individualizada. Falamos a verdade: o procedimento não aumenta o comprimento. Conduzido por urologista — o único que aplica e corrige.' ),
        array( 'protese-peniana', 'Prótese Peniana', 'homem', 'Solução definitiva e discreta para a disfunção erétil.', 'Definitivo',
            'Para a disfunção erétil que não responde a medicamentos, a prótese devolve espontaneidade e confiança, com resultado discreto e natural.' ),
        array( 'doenca-de-peyronie', 'Doença de Peyronie', 'homem', 'Correção da curvatura peniana com técnica especializada.', 'Corretiva',
            'A curvatura peniana tem tratamento. Avaliamos o grau, a dor e o impacto na vida sexual para indicar a correção mais adequada a cada caso.' ),
        array( 'cirurgia-corretiva', 'Cirurgia Corretiva', 'cirurgia', 'Corrigimos o que outras mãos fizeram errado.', 'Diferencial',
            'Removemos e corrigimos procedimentos malfeitos, inclusive aplicações de PMMA realizadas por não médicos. É a prova máxima de que só o especialista resolve.' ),
        array( 'disfuncao-eretil', 'Disfunção Erétil', 'homem', 'A performance que acompanha as suas conquistas.', 'Saúde sexual',
            'Investigação da causa real — vascular, hormonal ou emocional — e tratamento individualizado, com avaliação reservada e sem julgamento.' ),
        array( 'ejaculacao-precoce', 'Ejaculação Precoce', 'homem', 'Controle e confiança de volta.', 'Saúde sexual',
            'Condição comum e tratável. Avaliamos causas e combinamos estratégias clínicas e comportamentais para devolver o controle.' ),
        array( 'reposicao-hormonal', 'Reposição Hormonal Masculina', 'homem', 'Energia, disposição e confiança ao longo dos anos.', 'Longevidade',
            'Avaliação hormonal criteriosa e reposição responsável quando indicada — sempre com exames, acompanhamento e segurança.' ),
        array( 'check-up-masculino', 'Check-up Masculino', 'homem', 'Prevenção com padrão: rotina, exames e próstata.', 'Prevenção',
            'Consulta de rotina, avaliação prostática e exames essenciais. Prevenir é o cuidado mais inteligente que existe.' ),
        array( 'ist', 'IST — Infecções Sexualmente Transmissíveis', 'homem', 'Diagnóstico e tratamento com discrição total.', 'Discrição',
            'Feridas, verrugas, ardência ou corrimento têm causa e tratamento. Atendimento sigiloso, sem julgamento, com diagnóstico preciso.' ),
        array( 'incontinencia-urinaria', 'Incontinência Urinária', 'mulher', 'De volta à liberdade de viver sem preocupação.', 'Saúde da mulher',
            'Perder urina não é “coisa da idade”. Existem tratamentos modernos, sem cirurgia agressiva e sem internação, que devolvem a liberdade de viajar, caminhar e dormir tranquila.' ),
        array( 'bexiga-hiperativa', 'Bexiga Hiperativa', 'mulher', 'Aquela vontade súbita que comanda a rotina tem solução.', 'Saúde da mulher',
            'Urgência urinária e idas frequentes ao banheiro podem ser tratadas. Avaliamos a causa e indicamos o caminho menos invasivo.' ),
        array( 'infeccao-urinaria-recorrente', 'Infecção Urinária de Repetição', 'mulher', 'Investigar a causa em vez de só apagar o sintoma.', 'Saúde da mulher',
            'Quando a infecção volta sempre, é preciso investigar a fundo. Buscamos a causa para interromper o ciclo, com olhar especializado.' ),
    );

    $ordem = 0;
    foreach ( $servicos as $s ) {
        list( $slug, $titulo, $area, $resumo, $tag, $conteudo ) = $s;
        $ordem += 10;
        $exists = get_page_by_path( $slug, OBJECT, 'servico' );
        if ( $exists ) { continue; }

        $id = wp_insert_post( array(
            'post_type'    => 'servico',
            'post_title'   => $titulo,
            'post_name'    => $slug,
            'post_status'  => 'publish',
            'post_content' => '<p>' . $conteudo . '</p>',
            'post_excerpt' => $resumo,
            'menu_order'   => $ordem,
        ) );
        if ( is_wp_error( $id ) || ! $id ) { continue; }

        wp_set_object_terms( $id, $area, 'area_servico' );
        update_post_meta( $id, 'uro_svc_resumo', $resumo );
        update_post_meta( $id, 'uro_svc_tag', $tag );
        update_post_meta( $id, 'uro_banner_eyebrow', 'Tratamento' );
        update_post_meta( $id, 'uro_banner_titulo', $titulo );
        update_post_meta( $id, 'uro_banner_sub', $resumo );
        update_post_meta( $id, 'uro_banner_cta_label', 'Agendar avaliação' );
        update_post_meta( $id, 'uro_banner_cta_url', '/contato/' );
        update_post_meta( $id, 'uro_svc_beneficios', array(
            array( 'titulo' => 'Conduzido por especialista', 'texto' => 'Urologista titulado, com RQE, do diagnóstico ao acompanhamento.' ),
            array( 'titulo' => 'Discrição absoluta', 'texto' => 'Ambiente reservado e sigilo total em cada etapa.' ),
            array( 'titulo' => 'Protocolo individualizado', 'texto' => 'Nada de fórmula pronta: o cuidado é desenhado para o seu caso.' ),
        ) );
        update_post_meta( $id, 'uro_svc_faq', array(
            array( 'pergunta' => 'Como é a avaliação?', 'resposta' => 'Uma consulta reservada, sem julgamento, em que explicamos as opções com a verdade na mesa.' ),
            array( 'pergunta' => 'O atendimento é particular?', 'resposta' => 'Sim. O atendimento é 100% particular, com protocolos individualizados.' ),
        ) );
    }
}

/** Cria o menu principal com links reais para as páginas. */
function uro_setup_menu( $ids ) {
    $menu_name = 'Menu Principal';
    $menu = wp_get_nav_menu_object( $menu_name );
    if ( ! $menu ) {
        $menu_id = wp_create_nav_menu( $menu_name );
    } else {
        $menu_id = $menu->term_id;
    }
    if ( is_wp_error( $menu_id ) ) { return; }

    // Evita duplicar itens.
    $items = wp_get_nav_menu_items( $menu_id );
    if ( $items && count( $items ) ) {
        set_theme_mod( 'nav_menu_locations', array( 'primary' => $menu_id ) );
        return;
    }

    wp_update_nav_menu_item( $menu_id, 0, array(
        'menu-item-title'  => 'Tratamentos',
        'menu-item-url'    => home_url( '/tratamentos/' ),
        'menu-item-status' => 'publish',
    ) );
    foreach ( array( 'especialistas', 'porque', 'depoimentos', 'contato' ) as $k ) {
        if ( empty( $ids[ $k ] ) ) { continue; }
        wp_update_nav_menu_item( $menu_id, 0, array(
            'menu-item-object-id' => $ids[ $k ],
            'menu-item-object'    => 'page',
            'menu-item-type'      => 'post_type',
            'menu-item-status'    => 'publish',
        ) );
    }
    set_theme_mod( 'nav_menu_locations', array( 'primary' => $menu_id ) );
}
