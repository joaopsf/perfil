<?php

// Todo o texto da página mora aqui. Pra mudar a página, edite só este arquivo.
// Campo vazio some da página.

return [
    'nome' => 'João Paulo',
    'funcao' => 'dev front-end sênior',
    'titulo' => 'Interfaces rápidas, código limpo e entrega de ponta a ponta',
    'resumo' => 'Trabalho com front-end há mais de 15 anos, com Vue, React e TypeScript. Também escrevo a API, cuido do banco e coloco no ar, então o time não fica esperando por mim.',
    'sobre' => 'Amante de tecnologia e nerd nos momentos livres.',
    'foto' => 'eu2.jpg',

    'numeros' => [
        ['valor' => '15+', 'rotulo' => 'anos de front-end'],
        ['valor' => '5', 'rotulo' => 'sistemas em produção'],
        ['valor' => '12', 'rotulo' => 'projetos abertos'],
    ],

    // Preencher antes de publicar.
    'contato' => [
        'email' => 'joaopaulo.sferreira@gmail.com',
        'whatsapp' => '5531983825145', // só números, com DDI e DDD
        'linkedin' => 'https://www.linkedin.com/in/jo%C3%A3o-paulo-da-silva-ferreira-682aa423/', // endereço completo do perfil
        'github' => 'https://github.com/joaopsf',   // endereço completo do perfil
    ],

    // Seção "Por que me contratar", logo depois da abertura.
    'por_que' => [
        [
            'titulo' => '15 anos de front-end',
            'texto' => 'Componentes bem pensados, estado organizado e tela que funciona do celular ao monitor grande. Já passei por jQuery, Angular, React e Vue, e sei por que cada escolha existe.',
        ],
        [
            'titulo' => 'Não travo esperando o back',
            'texto' => 'Escrevo a API, modelo o banco e configuro o deploy quando precisa. Converso com o back-end na língua dele e entrego a funcionalidade inteira.',
        ],
        [
            'titulo' => 'Produtividade com IA, com revisão',
            'texto' => 'Uso Claude Code todo dia para entregar mais em menos tempo. A arquitetura e a revisão são minhas, e nada sobe sem teste.',
        ],
        [
            'titulo' => 'Já coloquei sistema no ar',
            'texto' => 'Mantenho 5 sistemas em produção, com usuários reais, pagamento e integrações. Sei o que acontece depois do merge.',
        ],
    ],

    // Seção "Experiência". Mesmos cargos e datas do LinkedIn. 'fim' => null é o trabalho atual.
    // 'link' leva pra outra seção da página.
    'experiencia' => [
        [
            'cargo' => 'Fundador e dev',
            'empresa' => 'OMNIAHUB',
            'inicio' => null,
            'fim' => null,
            'local' => 'Remoto',
            'texto' => 'Crio e mantenho os 5 sistemas da OMNIAHUB, da interface ao servidor, com clientes usando todo dia.',
            'stack' => ['Laravel', 'Vue', 'React', 'Next.js', 'NestJS'],
            'link' => ['#produtos', 'ver os sistemas'],
        ],
        [
            'cargo' => 'Frontend Architect',
            'empresa' => 'Compass UOL',
            'inicio' => '2024-04',
            'fim' => '2026-04',
            'local' => 'Remoto',
            'texto' => 'Arquiteto do front-end num projeto de uma grande instituição financeira. Participava das decisões de tecnologia e de processo e acompanhava o crescimento dos devs júnior e pleno.',
            'stack' => ['Angular', 'Vue', 'TypeScript', 'Sass'],
        ],
        [
            'cargo' => 'Senior Frontend Engineer',
            'empresa' => 'ScanSource Brasil',
            'inicio' => '2022-07',
            'fim' => '2024-01',
            'local' => 'Belo Horizonte',
            'texto' => 'Evolução das aplicações junto aos squads ágeis, propondo as soluções técnicas e apoiando os devs júnior e pleno.',
            'stack' => ['Vue', 'React', 'Angular', 'TypeScript'],
        ],
        [
            'cargo' => 'Desenvolvedor front-end',
            'empresa' => 'Zup Innovation',
            'inicio' => '2021-05',
            'fim' => '2022-06',
            'local' => 'Belo Horizonte',
            'texto' => 'Desenvolvimento das aplicações em squads ágeis, com participação nas decisões de tecnologia e de processo.',
            'stack' => ['Vue', 'React', 'Angular', 'TypeScript'],
        ],
        [
            'cargo' => 'Desenvolvedor front-end',
            'empresa' => 'Compasso UOL',
            'inicio' => '2020-12',
            'fim' => '2021-05',
            'local' => 'Belo Horizonte',
            'texto' => 'Desenvolvimento de aplicações em squads ágeis, propondo soluções e melhorias para o produto.',
            'stack' => ['Vue', 'React', 'Angular', 'TypeScript'],
        ],
        [
            'cargo' => 'Front-end Developer',
            'empresa' => 'Ecobonuz',
            'inicio' => '2020-06',
            'fim' => '2020-12',
            'local' => 'Belo Horizonte',
            'texto' => 'Aplicações híbridas, para web e celular, e análise de sistemas.',
            'stack' => [],
        ],
        [
            'cargo' => 'Software Engineer',
            'empresa' => 'CI&T',
            'inicio' => '2018-09',
            'fim' => '2020-03',
            'local' => 'Belo Horizonte',
            'texto' => 'Aplicações web em projetos de transformação digital, cuidando da qualidade da entrega e do suporte ao cliente.',
            'stack' => ['HTML', 'CSS', 'JavaScript'],
        ],
        [
            'cargo' => 'Analista desenvolvedor front-end',
            'empresa' => 'Linear Sistemas',
            'inicio' => '2018-07',
            'fim' => '2018-09',
            'local' => 'Belo Horizonte',
            'texto' => 'Interfaces complexas para sistemas de vendas, varejo e ERP.',
            'stack' => ['Vue', 'React', 'Node.js'],
        ],
        [
            'cargo' => 'Analista desenvolvedor pleno',
            'empresa' => 'Prime Systems',
            'inicio' => '2017-09',
            'fim' => '2018-07',
            'local' => 'Belo Horizonte',
            'texto' => 'Interfaces complexas para sistemas bancários.',
            'stack' => ['Angular', 'React', 'Node.js'],
        ],
    ],

    // Antes disso: só cargo e empresa, numa linha.
    'experiencia_antes_desde' => '2009',
    'experiencia_antes' => [
        ['cargo' => 'Webdesigner', 'empresa' => 'BH Airport'],
        ['cargo' => 'Front-end developer', 'empresa' => 'Haja Ideias'],
        ['cargo' => 'Front-end developer', 'empresa' => 'Plan B Comunicação Online'],
        ['cargo' => 'Produtor web', 'empresa' => 'Diários Associados'],
        ['cargo' => 'Web designer', 'empresa' => 'webAula'],
        ['cargo' => 'Produtor HTML/CSS', 'empresa' => '5clicks'],
    ],

    // Miniprojetos com código aberto. 'em_construcao' => true mostra o cartão sem links.
    'projetos' => [
        [
            'nome' => 'Quadro Kanban',
            'o_que_e' => 'Quadro estilo Trello com arrastar e soltar no mouse, no toque e no teclado, atualização otimista que desfaz sozinha se o servidor falhar e sincronia entre abas.',
            'stack' => ['Vue 3', 'Pinia', 'TypeScript'],
            'codigo' => 'https://github.com/joaopsf/quadro-kanban',
            'demo' => 'https://joaopsf.github.io/quadro-kanban/',
            'em_construcao' => false,
        ],
        [
            'nome' => 'Busca com autocomplete',
            'o_que_e' => 'A busca clássica de entrevista feita direito: espera a pessoa parar de digitar, cancela a requisição velha, guarda em cache e funciona inteira pelo teclado.',
            'stack' => ['React', 'TypeScript', 'WAI-ARIA'],
            'codigo' => 'https://github.com/joaopsf/busca-autocomplete',
            'demo' => 'https://joaopsf.github.io/busca-autocomplete/',
            'em_construcao' => false,
        ],
        [
            'nome' => '100 mil linhas',
            'o_que_e' => 'Tabela com 100 mil registros que não trava a tela: rolagem virtual feita do zero, filtro e ordenação num Web Worker e edição na célula.',
            'stack' => ['Vue 3', 'TypeScript', 'Web Worker'],
            'codigo' => 'https://github.com/joaopsf/100-mil-linhas',
            'demo' => 'https://joaopsf.github.io/100-mil-linhas/',
            'em_construcao' => false,
        ],
        [
            'nome' => 'Campo',
            'o_que_e' => 'Checklist de vistoria com fotos que funciona sem internet: guarda tudo no aparelho e envia sozinho quando a conexão volta, sem perder nem duplicar nada.',
            'stack' => ['React', 'TypeScript', 'PWA', 'IndexedDB'],
            'codigo' => 'https://github.com/joaopsf/campo',
            'demo' => 'https://joaopsf.github.io/campo/',
            'em_construcao' => false,
        ],
        [
            'nome' => 'Painel em micro-frontends',
            'o_que_e' => 'Um painel em Vue que carrega um módulo feito em React, publicados separados, com login e tema compartilhados.',
            'stack' => ['Vue 3', 'React', 'Module Federation'],
            'codigo' => 'https://github.com/joaopsf/painel-micro-frontends',
            'demo' => 'https://joaopsf.github.io/painel-micro-frontends/',
            'em_construcao' => false,
        ],
        [
            'nome' => 'Cotações em tempo real',
            'o_que_e' => 'Painel com centenas de atualizações por segundo que não trava: agrupa por quadro, reconecta sozinho quando a conexão cai e desenha o gráfico ao vivo.',
            'stack' => ['Angular', 'RxJS', 'WebSocket'],
            'codigo' => 'https://github.com/joaopsf/cotacoes-tempo-real',
            'demo' => 'https://joaopsf.github.io/cotacoes-tempo-real/',
            'em_construcao' => false,
        ],
        [
            'nome' => 'Assina',
            'o_que_e' => 'Fluxo de assinatura de documentos: sobe o PDF, arrasta os campos, define quem assina e baixa o PDF assinado com a trilha de auditoria.',
            'stack' => ['Vue 3', 'TypeScript', 'Pinia', 'GraphQL', 'Vitest'],
            'codigo' => 'https://github.com/joaopsf/assina',
            'demo' => 'https://joaopsf.github.io/assina/',
            'em_construcao' => false,
        ],
        [
            'nome' => 'Formulário por esquema',
            'o_que_e' => 'Formulário inteiro gerado a partir de um esquema em JSON, com validação, campos dependentes, acessibilidade e um editor visual ao lado.',
            'stack' => ['Angular', 'Reactive Forms', 'TypeScript'],
            'codigo' => 'https://github.com/joaopsf/formulario-esquema',
            'demo' => 'https://joaopsf.github.io/formulario-esquema/',
            'em_construcao' => false,
        ],
        [
            'nome' => 'Checkout em etapas',
            'o_que_e' => 'Carrinho e checkout em etapas com máquina de estados, cupons calculados em centavos, CEP pela ViaCEP e pagamento simulado que não cria pedido em dobro.',
            'stack' => ['React', 'TypeScript', 'Zod'],
            'codigo' => 'https://github.com/joaopsf/checkout-etapas',
            'demo' => 'https://joaopsf.github.io/checkout-etapas/',
            'em_construcao' => false,
        ],
        [
            'nome' => 'Explorador de API',
            'o_que_e' => 'Explorador de livros sobre a API pública da Open Library, com busca, filtros e paginação salvos na URL, cache, pré-carregamento e todos os estados de tela.',
            'stack' => ['Vue 3', 'TanStack Query', 'Vue Router'],
            'codigo' => 'https://github.com/joaopsf/explorador-api',
            'demo' => 'https://joaopsf.github.io/explorador-api/',
            'em_construcao' => false,
        ],
        [
            'nome' => 'Componentes acessíveis',
            'o_que_e' => 'Biblioteca de componentes feita do zero (modal, abas, menu, toast, calendário) com teclado, foco e leitor de tela certos e testes de acessibilidade.',
            'stack' => ['React', 'TypeScript', 'axe'],
            'codigo' => 'https://github.com/joaopsf/componentes-acessiveis',
            'demo' => 'https://joaopsf.github.io/componentes-acessiveis/',
            'em_construcao' => false,
        ],
        [
            'nome' => 'Webhook confiável',
            'o_que_e' => 'Recebe webhooks, guarda tudo, reenvia com espera crescente quando o destino falha e mostra cada entrega num painel.',
            'stack' => ['Laravel 12', 'Filas', 'Pest'],
            'codigo' => 'https://github.com/joaopsf/webhook-confiavel',
            'demo' => 'https://webhook.joaopaulo.omniahub.com.br',
            'em_construcao' => false,
        ],
    ],


    'omniahub' => [
        'site' => 'https://omniahub.com.br',
        'titulo' => 'Sistemas reais, em produção',
        'texto' => 'Além dos projetos acima, criei e mantenho os sistemas da OMNIAHUB, onde cuido de tudo: interface, código, servidor e suporte. São produtos com clientes de verdade, pagamento e integrações rodando todo dia.',
    ],

    'produtos' => [
        [
            'id' => 'konversa',
            'nome' => 'Konversa',
            'o_que_e' => 'Atendimento no WhatsApp com agente de IA e CRM. O agente responde com o que a empresa ensinou, a equipe acompanha tudo numa caixa de entrada só e cada contato vira cartão no funil.',
            'destaques' => [
                'Caixa de entrada em tempo real para a equipe inteira',
                'Integração oficial com a API do WhatsApp da Meta',
                'Aviso no celular quando chega mensagem',
                'Em uso no atendimento de um colégio particular',
            ],
            'stack' => ['Laravel 12', 'Livewire', 'Reverb', 'Postgres', 'Laravel Cloud'],
            'site' => 'https://konversa.app.br',
            'telas' => 6,
        ],
        [
            'id' => 'forja',
            'nome' => 'Forja VTT',
            'o_que_e' => 'Mesa virtual para jogar RPG de mesa com os amigos: fichas de vários sistemas com as regras de verdade, mapa com névoa e luz, dados, combate e um estúdio para transmitir a sessão ao vivo.',
            'destaques' => [
                'Mesa sincronizada em tempo real entre todos os jogadores',
                'Estúdio que transmite a sessão direto para o YouTube',
                'Ficha de cada sistema com cálculo automático',
                'Planos pagos à venda',
            ],
            'stack' => ['Next.js', 'React', 'NestJS', 'Socket.IO', 'Prisma', 'Postgres'],
            'site' => 'https://forjarpg.com.br',
            'telas' => 6,
        ],
        [
            'id' => 'lumicast',
            'nome' => 'Lumicast',
            'o_que_e' => 'Anúncios nas TVs das lojas. A TV passa anúncios de comércios do bairro, o dono da loja ganha por cada um e o painel mostra quantas vezes cada anúncio passou.',
            'destaques' => [
                'App próprio para TV Box, que baixa os vídeos e toca mesmo sem internet',
                'Cada exibição é registrada e vira relatório para o anunciante',
                'O app da TV se atualiza sozinho',
                'Rodando numa loja de verdade desde outubro de 2026',
            ],
            'stack' => ['Laravel 12', 'Livewire', 'Kotlin', 'Android TV', 'MySQL'],
            'site' => 'https://lumicast.com.br',
            'telas' => 6,
        ],
        [
            'id' => 'agencia_hub',
            'nome' => 'Agência Hub',
            'o_que_e' => 'Gestão de agência de marketing. Reúne clientes, tarefas, publicações e propostas num lugar só. O cliente aprova os posts por link e o post sai direto no Instagram.',
            'destaques' => [
                'Várias agências no mesmo sistema, com os dados separados',
                'Publicação automática no Instagram',
                'Cobrança recorrente com Pix e cartão',
                'Usado todo dia por uma agência de marketing',
            ],
            'stack' => ['Laravel 12', 'Módulos', 'JavaScript', 'MySQL', 'API do Instagram'],
            'site' => 'https://agenciahub.app.br',
            'telas' => 6,
        ],
        [
            'id' => 'lumimoney',
            'nome' => 'LumiMoney',
            'o_que_e' => 'Gestão financeira da casa: contas, extrato e para onde o dinheiro foi. Funciona no computador e no celular.',
            'destaques' => [
                'Entrar com a digital (passkey), sem senha',
                'Importação de anos de histórico de uma planilha antiga',
                'Feito para usar no celular no dia a dia',
            ],
            'stack' => ['Laravel 12', 'Livewire', 'WebAuthn', 'MySQL'],
            'site' => 'https://lumimoney.com.br',
            'telas' => 5,
        ],
    ],

    'como_trabalho' => [
        [
            'titulo' => 'Eu decido, a IA acelera',
            'texto' => 'Uso o Claude Code todos os dias. Eu defino a arquitetura, quebro o trabalho em partes e reviso cada mudança. A IA escreve rápido o que eu já sei que precisa ser escrito.',
        ],
        [
            'titulo' => 'Teste antes de subir',
            'texto' => 'Os produtos têm testes automáticos e eu confiro a tela no navegador antes de cada entrega. O que vai pro ar já foi usado por mim.',
        ],
        [
            'titulo' => 'Visão de produto',
            'texto' => 'Como cuido de produtos inteiros, penso em quem vai usar a tela, no custo de manter e no que dá para entregar primeiro. Isso ajuda em qualquer time.',
        ],
    ],

    // O terminal da seção "Como trabalho". Cada linha: [tipo, texto]. Tipos: cmd, ok, info.
    'terminal' => [
        ['cmd', '$ claude "botão de bloquear número na fila do multichat"'],
        ['info', '  plano: migration, regra no model, botão e filtro na fila'],
        ['ok', '  ✓ 6 arquivos alterados, revisados um por um'],
        ['cmd', '$ php artisan test --filter=Bloqueio'],
        ['ok', '  ✓ todos os testes passaram'],
        ['cmd', '$ git push origin main'],
        ['ok', '  ✓ no ar em konversa.app.br'],
    ],

    'tecnologias' => [
        ['grupo' => 'Front-end', 'itens' => ['Vue 3', 'Composition API', 'Pinia', 'React', 'Next.js', 'TypeScript', 'GraphQL', 'Tailwind', 'Livewire', 'Alpine']],
        ['grupo' => 'Back-end', 'itens' => ['Laravel', 'Node.js', 'NestJS', 'Prisma', 'Postgres', 'MySQL', 'Socket.IO', 'Reverb', 'APIs REST']],
        ['grupo' => 'Entrega', 'itens' => ['Git', 'Laravel Cloud', 'Cloudflare', 'Testes automáticos', 'Claude Code']],
    ],
];
