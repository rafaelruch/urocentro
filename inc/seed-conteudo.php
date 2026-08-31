<?php
/** Conteúdo detalhado dos tratamentos (o que é, sinais, recuperação, indicações, FAQ). */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function uro_conteudo_servicos() {
    return array(

'cirurgia-robotica' => array(
 'oque' => 'A cirurgia robótica é a evolução da cirurgia minimamente invasiva: o especialista opera por meio de braços robóticos de altíssima precisão, com visão tridimensional ampliada e movimentos mais finos do que a mão humana alcança.',
 'sinais' => array( 'Diagnóstico de câncer de próstata, rim ou bexiga', 'PSA alterado em exames de rotina', 'Sangue na urina (hematúria)', 'Nódulo ou tumor renal identificado em exame de imagem', 'Necessidade de cirurgia urológica de alta complexidade' ),
 'recup' => 'Por ser minimamente invasiva, costuma envolver menos dor, menor sangramento e internação mais curta do que a cirurgia aberta. O retorno às atividades é orientado caso a caso, sempre com acompanhamento programado.',
 'indic' => array( 'Pacientes com indicação de cirurgia oncológica urológica', 'Quem busca preservação funcional sempre que possível', 'Casos que exigem precisão em áreas delicadas', 'Quem deseja recuperação mais rápida que a cirurgia aberta' ),
 'faq' => array(
   array( 'O robô opera sozinho?', 'Não. O robô é um instrumento: quem opera, decide e responde por cada movimento é o cirurgião especialista.' ),
   array( 'A recuperação é mesmo mais rápida?', 'Na maioria dos casos sim, por conta das incisões menores e menor trauma nos tecidos. O tempo varia conforme o procedimento e o paciente.' ),
   array( 'Quem conduz o meu caso?', 'Um dos dois urologistas titulados da Uro Centro, com RQE e especialização em cirurgia robótica.' ),
 ),
),

'holep' => array(
 'oque' => 'O HoLEP (enucleação prostática com laser de hólmio) trata a próstata aumentada por dentro, sem cortes na barriga. O laser remove o tecido que obstrui a passagem da urina, aliviando os sintomas de forma duradoura.',
 'sinais' => array( 'Jato urinário fraco ou interrompido', 'Levantar várias vezes à noite para urinar', 'Sensação de não esvaziar a bexiga', 'Urgência e aumento da frequência urinária', 'Episódios de retenção urinária' ),
 'recup' => 'A internação costuma ser curta e o alívio dos sintomas urinários é percebido logo nos primeiros dias. Orientamos repouso relativo e retorno gradual às atividades, com retornos programados.',
 'indic' => array( 'Homens com hiperplasia prostática benigna sintomática', 'Próstatas de grande volume', 'Quem não teve resultado com medicação', 'Quem busca solução duradoura sem corte externo' ),
 'faq' => array(
   array( 'HoLEP tem corte?', 'Não há corte externo: todo o procedimento é feito por via endoscópica, pela uretra.' ),
   array( 'Interfere na função sexual?', 'A ereção costuma ser preservada. Pode ocorrer ejaculação retrógrada, o que é explicado em detalhe na avaliação.' ),
   array( 'Serve para qualquer tamanho de próstata?', 'É especialmente vantajoso em próstatas volumosas, mas a indicação é definida na avaliação.' ),
 ),
),

'calculo-renal' => array(
 'oque' => 'O cálculo renal — a popular pedra nos rins — se forma pela cristalização de substâncias na urina. O tratamento moderno é minimamente invasivo, com laser e endoscopia, sem cortes na maioria dos casos.',
 'sinais' => array( 'Dor intensa em cólica na lombar ou flanco', 'Dor que irradia para a virilha', 'Sangue na urina', 'Náuseas e vômitos junto da dor', 'Ardência ou dificuldade para urinar' ),
 'recup' => 'Após procedimentos endoscópicos, o retorno às atividades costuma ser rápido. Em alguns casos usa-se um cateter temporário, retirado em consulta, com orientação completa sobre hidratação e prevenção.',
 'indic' => array( 'Cálculos que não saem espontaneamente', 'Cólicas renais de repetição', 'Obstrução do rim identificada em exame', 'Quem já teve pedras e quer prevenir novas' ),
 'faq' => array(
   array( 'Toda pedra precisa de cirurgia?', 'Não. Cálculos pequenos podem sair sozinhos com hidratação e medicação. A avaliação define a conduta.' ),
   array( 'Vou ter corte?', 'Na maioria dos casos não: usamos técnicas endoscópicas pela via urinária natural.' ),
   array( 'Como evitar que volte?', 'Investigamos a causa metabólica e orientamos hidratação, dieta e acompanhamento — prevenção é parte do tratamento.' ),
 ),
),

'vasectomia' => array(
 'oque' => 'A vasectomia é um método contraceptivo definitivo masculino, feito com anestesia local em procedimento rápido e ambulatorial. Interrompe a passagem dos espermatozoides sem afetar hormônios, ereção ou prazer.',
 'sinais' => array( 'Planejamento familiar concluído', 'Desejo de método contraceptivo definitivo', 'Contraindicação de métodos hormonais para a parceira', 'Busca por procedimento rápido e reservado' ),
 'recup' => 'Costuma permitir retorno às atividades leves em poucos dias. Orientamos repouso, compressas e cuidados locais. O efeito contraceptivo só é confirmado por espermograma de controle.',
 'indic' => array( 'Homens com decisão consciente e definitiva', 'Casais que concluíram o planejamento familiar', 'Quem busca alternativa à laqueadura', 'Quem deseja procedimento com anestesia local' ),
 'faq' => array(
   array( 'Afeta o desempenho sexual?', 'Não. Ereção, orgasmo, ejaculação e hormônios permanecem os mesmos — muda apenas a presença de espermatozoides.' ),
   array( 'É reversível?', 'Deve ser considerada definitiva. Existe a reversão microcirúrgica, mas sem garantia de resultado.' ),
   array( 'Quando posso ter relações?', 'Após a liberação médica. A contracepção só é confirmada com o espermograma de controle.' ),
 ),
),

'reversao-de-vasectomia' => array(
 'oque' => 'A reversão de vasectomia é uma microcirurgia delicada que reconecta os canais deferentes, devolvendo a possibilidade de ter filhos. Exige técnica refinada, magnificação óptica e experiência do cirurgião.',
 'sinais' => array( 'Mudança de planos após a vasectomia', 'Novo relacionamento com desejo de filhos', 'Desejo de restabelecer a fertilidade natural', 'Alternativa a técnicas de reprodução assistida' ),
 'recup' => 'Procedimento com recuperação geralmente tranquila e retorno gradual às atividades. O resultado é acompanhado por espermogramas seriados ao longo dos meses seguintes.',
 'indic' => array( 'Homens que desejam recuperar a fertilidade', 'Casos com tempo de vasectomia favorável', 'Quem prefere a via natural à reprodução assistida' ),
 'faq' => array(
   array( 'A reversão sempre funciona?', 'Não há garantia. As chances dependem do tempo desde a vasectomia e de fatores individuais, discutidos com transparência na avaliação.' ),
   array( 'Quanto tempo até engravidar?', 'A recuperação dos espermatozoides é gradual e acompanhada por exames ao longo dos meses.' ),
   array( 'Por que microcirurgia?', 'Os canais têm calibre milimétrico: a magnificação e a técnica microcirúrgica são determinantes para o resultado.' ),
 ),
),

'postectomia' => array(
 'oque' => 'A postectomia (circuncisão) remove o excesso de pele do prepúcio. É indicada em casos de fimose, inflamações de repetição e também por motivos funcionais e estéticos, com técnica moderna e resultado cuidadoso.',
 'sinais' => array( 'Dificuldade ou dor para expor a glande', 'Inflamações e infecções de repetição', 'Dor ou desconforto na relação sexual', 'Higiene local prejudicada', 'Excesso de pele incomodando' ),
 'recup' => 'Envolve cuidados locais simples e retorno gradual às atividades. As relações sexuais são liberadas apenas após avaliação médica, normalmente após algumas semanas.',
 'indic' => array( 'Homens com fimose ou parafimose', 'Balanopostites de repetição', 'Indicação funcional ou estética', 'Adultos e adolescentes com indicação médica' ),
 'faq' => array(
   array( 'Dói muito?', 'O procedimento é feito com anestesia e o desconforto no pós-operatório é controlado com medicação orientada.' ),
   array( 'Muda a sensibilidade?', 'A maioria dos pacientes não relata perda de prazer. Explicamos as expectativas na avaliação.' ),
   array( 'Quando volto ao normal?', 'Atividades leves em poucos dias; relações e esforço físico apenas com liberação médica.' ),
 ),
),

'harmonizacao-peniana' => array(
 'oque' => 'A harmonização peniana aumenta volume e firmeza por meio de preenchimento, sempre com avaliação individualizada e conduzida por urologista. Aqui a verdade vem primeiro: o procedimento não aumenta o comprimento do pênis.',
 'sinais' => array( 'Insatisfação com o volume/espessura', 'Impacto na autoestima e na confiança', 'Busca por resultado natural e discreto', 'Desejo de avaliação séria, sem promessas milagrosas' ),
 'recup' => 'Costuma permitir retorno rápido às atividades cotidianas, com orientações específicas sobre repouso sexual e cuidados locais nos primeiros dias.',
 'indic' => array( 'Homens saudáveis com expectativa realista', 'Quem quer o procedimento conduzido por médico especialista', 'Quem busca discrição total no atendimento' ),
 'faq' => array(
   array( 'Aumenta o comprimento?', 'Não. O procedimento atua em volume e espessura. Quem promete aumento de comprimento com preenchimento não está sendo honesto.' ),
   array( 'Por que fazer com urologista?', 'Porque o urologista é o único profissional que aplica e também corrige intercorrências — inclusive de procedimentos feitos por terceiros.' ),
   array( 'É definitivo?', 'Depende da técnica e do material utilizado. Explicamos durabilidade, manutenção e riscos na avaliação.' ),
 ),
),

'protese-peniana' => array(
 'oque' => 'A prótese peniana é a solução definitiva para a disfunção erétil que não responde a medicamentos. O implante é interno, invisível por fora, e devolve a capacidade de ereção sob controle do próprio paciente.',
 'sinais' => array( 'Disfunção erétil sem resposta a medicamentos', 'Sequela de cirurgia pélvica ou prostática', 'Disfunção associada a diabetes de longa data', 'Doença de Peyronie grave com disfunção', 'Impacto importante na vida afetiva' ),
 'recup' => 'Exige um período de cicatrização antes da liberação para atividade sexual, com retornos programados e orientação detalhada sobre o uso do dispositivo.',
 'indic' => array( 'Homens com disfunção erétil refratária', 'Pacientes pós-prostatectomia', 'Quem busca solução definitiva e discreta', 'Casos avaliados individualmente pelo especialista' ),
 'faq' => array(
   array( 'Dá para perceber por fora?', 'Não. A prótese é totalmente interna e o resultado é discreto e natural.' ),
   array( 'A sensibilidade e o orgasmo mudam?', 'A sensibilidade e o prazer costumam ser preservados. O que a prótese devolve é a rigidez.' ),
   array( 'É reversível?', 'A colocação envolve alteração de estruturas internas; por isso é indicada quando outras opções não funcionam.' ),
 ),
),

'doenca-de-peyronie' => array(
 'oque' => 'A doença de Peyronie é a formação de uma placa fibrosa que provoca curvatura peniana, dor e, em alguns casos, encurtamento e dificuldade na relação. Tem tratamento — clínico ou cirúrgico, conforme o estágio.',
 'sinais' => array( 'Curvatura que apareceu ou piorou', 'Dor durante a ereção', 'Nódulo endurecido palpável', 'Encurtamento peniano', 'Dificuldade ou dor na penetração' ),
 'recup' => 'Varia conforme a conduta escolhida. Nos casos cirúrgicos, há período de repouso sexual e acompanhamento até a liberação completa.',
 'indic' => array( 'Homens com curvatura que atrapalha a relação', 'Casos com dor persistente', 'Quem já tentou tratamento sem resultado', 'Pacientes com Peyronie associada à disfunção erétil' ),
 'faq' => array(
   array( 'Curvatura sempre precisa de cirurgia?', 'Não. Casos iniciais podem ser tratados clinicamente. A cirurgia é indicada em estágios estáveis com prejuízo funcional.' ),
   array( 'A doença pode piorar?', 'Pode evoluir na fase inflamatória e depois estabilizar. Por isso a avaliação precoce é importante.' ),
   array( 'Volta depois de tratar?', 'A recidiva é possível, e o acompanhamento faz parte do cuidado.' ),
 ),
),

'cirurgia-corretiva' => array(
 'oque' => 'A cirurgia corretiva trata complicações e resultados insatisfatórios de procedimentos íntimos feitos por outros profissionais — inclusive aplicações de PMMA e substâncias não indicadas, realizadas por não médicos.',
 'sinais' => array( 'Nódulos, endurecimentos ou deformidades após preenchimento', 'Dor, inflamação ou infecção local persistente', 'Assimetria ou resultado estético insatisfatório', 'Arrependimento após procedimento com não médico', 'Migração do material aplicado' ),
 'recup' => 'Depende da extensão do que precisa ser corrigido. Cada caso recebe planejamento próprio, com acompanhamento próximo até a resolução.',
 'indic' => array( 'Quem fez procedimento com profissional não médico', 'Casos de PMMA com complicação', 'Pacientes com dor ou deformidade pós-procedimento', 'Quem procura quem realmente resolve' ),
 'faq' => array(
   array( 'Dá para remover o PMMA?', 'Em muitos casos sim, com planejamento cirúrgico específico. A avaliação define a extensão possível.' ),
   array( 'Por que isso acontece?', 'Porque procedimentos íntimos vêm sendo feitos por profissionais sem formação médica e sem condição de tratar complicações.' ),
   array( 'Vou ficar como era antes?', 'Falamos a verdade: o objetivo é resolver a complicação e melhorar o resultado — sem prometer o impossível.' ),
 ),
),

'disfuncao-eretil' => array(
 'oque' => 'A disfunção erétil é a dificuldade recorrente de obter ou manter a ereção suficiente para a relação. Não é frescura nem "coisa da idade": é sinal clínico que merece investigação, inclusive cardiovascular.',
 'sinais' => array( 'Dificuldade de obter ereção', 'Dificuldade de manter a ereção até o fim', 'Ereções matinais ausentes', 'Perda de rigidez ao longo do tempo', 'Ansiedade e insegurança na relação' ),
 'recup' => 'O tratamento é clínico na maioria dos casos, com resposta acompanhada em consultas de retorno e ajuste conforme a evolução.',
 'indic' => array( 'Homens com queixa recorrente de ereção', 'Pacientes com diabetes, hipertensão ou colesterol alto', 'Quem percebeu queda de desempenho recente', 'Quem quer investigar a causa, não só mascarar o sintoma' ),
 'faq' => array(
   array( 'É problema psicológico?', 'Pode ser, mas frequentemente há causa física — vascular ou hormonal. Investigamos antes de concluir.' ),
   array( 'Tem relação com o coração?', 'Sim. A disfunção erétil pode ser um sinal precoce de doença cardiovascular, e por isso merece atenção.' ),
   array( 'O tratamento é para sempre?', 'Depende da causa. Tratando o que está por trás, muitos pacientes melhoram de forma consistente.' ),
 ),
),

'ejaculacao-precoce' => array(
 'oque' => 'A ejaculação precoce é a ejaculação que ocorre antes do desejado, de forma recorrente, gerando sofrimento. É uma das queixas sexuais masculinas mais comuns — e uma das mais tratáveis.',
 'sinais' => array( 'Ejaculação muito rápida de forma recorrente', 'Sensação de falta de controle', 'Frustração ou ansiedade antes da relação', 'Impacto no relacionamento', 'Evitar situações de intimidade' ),
 'recup' => 'O tratamento combina estratégias clínicas e comportamentais, com evolução acompanhada em retornos e ajustes conforme a resposta.',
 'indic' => array( 'Homens com queixa persistente', 'Casos com impacto no relacionamento', 'Quem já tentou "resolver sozinho" sem sucesso', 'Pacientes com queixa associada à disfunção erétil' ),
 'faq' => array(
   array( 'Tem cura?', 'Muitos casos apresentam melhora importante com tratamento adequado e acompanhamento.' ),
   array( 'Preciso levar minha parceira?', 'Não é obrigatório, mas a participação pode ajudar bastante em parte dos casos.' ),
   array( 'É normal na minha idade?', 'Pode ocorrer em qualquer idade — e em nenhuma delas precisa ser aceito como definitivo.' ),
 ),
),

'reposicao-hormonal' => array(
 'oque' => 'A reposição hormonal masculina trata a deficiência de testosterona confirmada por exames e sintomas. Feita com critério, devolve energia e disposição; feita sem critério, traz riscos — por isso exige médico.',
 'sinais' => array( 'Queda de energia e disposição', 'Redução da libido', 'Perda de massa muscular e ganho de gordura', 'Alterações de humor e sono', 'Dificuldade de concentração' ),
 'recup' => 'Não é procedimento: é acompanhamento. Reavaliamos exames periodicamente para ajustar doses e garantir segurança ao longo do tempo.',
 'indic' => array( 'Homens com sintomas e exames alterados', 'Pacientes com hipogonadismo confirmado', 'Quem busca acompanhamento sério, sem "protocolos" de academia', 'Quem quer longevidade com segurança' ),
 'faq' => array(
   array( 'Faz mal ao coração ou à próstata?', 'Quando indicada corretamente e monitorada, é considerada segura. O risco está na automedicação e no uso sem controle.' ),
   array( 'Posso fazer só por estética?', 'Não. A indicação é clínica, baseada em sintomas e exames — não em desempenho estético.' ),
   array( 'Afeta a fertilidade?', 'Pode reduzir a produção de espermatozoides. Se há desejo de ter filhos, isso muda a conduta.' ),
 ),
),

'check-up-masculino' => array(
 'oque' => 'O check-up urológico masculino é a rotina que previne o que ninguém quer descobrir tarde. Reúne consulta, avaliação prostática e exames essenciais, adaptados à idade e ao histórico de cada homem.',
 'sinais' => array( 'Homem a partir dos 40-45 anos sem acompanhamento', 'Histórico familiar de câncer de próstata', 'Sintomas urinários iniciais', 'Queda de disposição ou libido', 'Nunca ter feito avaliação urológica' ),
 'recup' => 'Não há recuperação: é uma consulta. O resultado é um plano de acompanhamento com periodicidade definida para o seu perfil.',
 'indic' => array( 'Homens a partir dos 40 anos', 'Quem tem histórico familiar de câncer urológico', 'Quem quer prevenção com padrão', 'Quem valoriza longevidade e performance' ),
 'faq' => array(
   array( 'O exame de toque é obrigatório?', 'Faz parte da avaliação prostática e é conduzido com respeito e discrição. Explicamos tudo antes.' ),
   array( 'A partir de que idade?', 'Em geral a partir dos 45 anos, ou dos 40 com histórico familiar — mas a orientação é individual.' ),
   array( 'Com que frequência repetir?', 'Normalmente anual, ajustada conforme os achados e o seu perfil de risco.' ),
 ),
),

'ist' => array(
 'oque' => 'As infecções sexualmente transmissíveis são comuns, tratáveis e não definem ninguém. Aqui o atendimento é sigiloso e sem julgamento: diagnóstico correto, tratamento adequado e orientação clara.',
 'sinais' => array( 'Ferida, bolinha ou caroço no pênis', 'Verrugas na região genital', 'Corrimento uretral', 'Ardência ou dor ao urinar', 'Coceira ou vermelhidão persistente' ),
 'recup' => 'A maioria das IST tem tratamento eficaz. Orientamos sobre o período de abstinência, o tratamento da parceria e os exames de controle.',
 'indic' => array( 'Quem apresenta qualquer sintoma genital', 'Quem teve relação de risco', 'Quem quer rastreamento preventivo', 'Quem busca atendimento sem exposição' ),
 'faq' => array(
   array( 'O atendimento é sigiloso?', 'Absolutamente. Sigilo é obrigação médica e é um dos nossos pilares.' ),
   array( 'Preciso avisar minha parceria?', 'Sim, o tratamento conjunto costuma ser necessário para evitar reinfecção. Orientamos como conduzir isso.' ),
   array( 'Toda ferida é IST?', 'Não. Existem outras causas — por isso o diagnóstico correto é essencial antes de qualquer conclusão.' ),
 ),
),

'incontinencia-urinaria' => array(
 'oque' => 'A incontinência urinária é a perda involuntária de urina — e não, não é "coisa da idade". É uma condição clínica frequente, com tratamentos modernos que devolvem liberdade e qualidade de vida.',
 'sinais' => array( 'Perder urina ao tossir, rir ou espirrar', 'Perder urina durante exercícios', 'Vontade súbita sem conseguir segurar', 'Usar absorvente por segurança', 'Deixar de viajar ou sair por medo' ),
 'recup' => 'Muitos casos melhoram com tratamento conservador, sem cirurgia. Quando há indicação cirúrgica, priorizamos técnicas menos invasivas, com internação curta.',
 'indic' => array( 'Mulheres com perda urinária em qualquer grau', 'Quem já limitou a rotina por medo de perder urina', 'Quem ouviu que "não tem o que fazer"', 'Casos após parto ou menopausa' ),
 'faq' => array(
   array( 'Preciso de cirurgia?', 'Nem sempre. Boa parte dos casos responde a tratamento conservador. A avaliação define o caminho menos invasivo.' ),
   array( 'É normal depois dos partos?', 'É frequente, mas frequente não significa normal nem definitivo: tem tratamento.' ),
   array( 'Tem idade limite?', 'Não. Recuperar liberdade e dignidade é possível em qualquer idade.' ),
 ),
),

'bexiga-hiperativa' => array(
 'oque' => 'A bexiga hiperativa provoca vontade súbita e incontrolável de urinar, com aumento da frequência e, às vezes, perda de urina. É a bexiga contraindo quando não deveria — e isso tem tratamento.',
 'sinais' => array( 'Vontade súbita e urgente de urinar', 'Urinar muitas vezes ao dia', 'Acordar à noite para urinar', 'Perder urina antes de chegar ao banheiro', 'Mapear banheiros por onde passa' ),
 'recup' => 'O tratamento é progressivo: começa por medidas comportamentais e medicação, avançando para outras opções apenas se necessário, sempre com acompanhamento.',
 'indic' => array( 'Mulheres e homens com urgência urinária', 'Quem organiza a rotina em função do banheiro', 'Quem não respondeu a tratamentos iniciais', 'Casos associados à incontinência' ),
 'faq' => array(
   array( 'É a mesma coisa que infecção urinária?', 'Não. Os sintomas podem parecer, por isso o diagnóstico correto é fundamental.' ),
   array( 'Beber menos água resolve?', 'Não — e pode piorar. Orientamos ajustes adequados, sem restrição prejudicial.' ),
   array( 'Preciso tomar remédio para sempre?', 'Nem sempre. Muitos pacientes melhoram e reduzem a medicação com acompanhamento.' ),
 ),
),

'infeccao-urinaria-recorrente' => array(
 'oque' => 'Infecção urinária de repetição é quando os episódios voltam com frequência. Tratar cada crise isoladamente não basta: é preciso investigar a causa por trás do ciclo.',
 'sinais' => array( 'Ardência ou dor ao urinar recorrente', 'Vontade frequente com pouco volume', 'Urina turva ou com odor forte', 'Dor no baixo ventre', 'Vários episódios no mesmo ano' ),
 'recup' => 'Além de tratar a crise, montamos um plano de prevenção individualizado, com acompanhamento para confirmar a interrupção do ciclo.',
 'indic' => array( 'Mulheres com episódios repetidos no ano', 'Quem já usou vários antibióticos', 'Casos após relação sexual', 'Quem quer investigar a causa, não só tratar o sintoma' ),
 'faq' => array(
   array( 'Por que volta sempre?', 'Existem fatores anatômicos, hormonais e comportamentais. Identificar o seu é o que interrompe o ciclo.' ),
   array( 'Preciso de exames?', 'Geralmente sim — urocultura e, em casos selecionados, exames de imagem para descartar causas estruturais.' ),
   array( 'Antibiótico toda vez é seguro?', 'O uso repetido sem investigação traz resistência. Por isso buscamos a causa.' ),
 ),
),

    );
}
