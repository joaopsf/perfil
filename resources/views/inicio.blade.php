@php
    $p = config('perfil');
    $c = $p['contato'];
    $whats = $c['whatsapp'] ? 'https://wa.me/'.$c['whatsapp'] : null;
    $principal = $whats ?: ($c['email'] ? 'mailto:'.$c['email'] : '#contato');
    $temFoto = file_exists(public_path($p['foto']));
    $picto = fn ($tam = '2.5rem') => '<svg width="'.$tam.'" height="'.$tam.'" viewBox="0 0 64 64" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21 V8 H21"/><path d="M43 8 H56 V21"/><path d="M56 43 V56 H43"/><path d="M21 56 H8 V43"/><path d="M20 23 L29 32 L20 41"/></g><rect class="picto-cursor" x="33" y="37" width="13" height="5" rx="1.5" fill="var(--limao)"/></svg>';
    // Ícones de traço (currentColor), um por função de botão.
    $icone = function ($n) {
        $d = [
            'conversa' => '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/><path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01"/>',
            'baixo' => '<path d="M12 5v14"/><path d="M6 13l6 6 6-6"/>',
            'email' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
            'linkedin' => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10v7M8 7v.01M12 17v-4a2 2 0 0 1 4 0v4M12 10v7"/>',
            'codigo' => '<path d="M8 8l-4 4 4 4M16 8l4 4-4 4M13.5 6l-3 12"/>',
            'play' => '<circle cx="12" cy="12" r="9"/><path d="M10 8.5l5.5 3.5-5.5 3.5z"/>',
            'site' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
            'mais' => '<path d="M12 5v14M5 12h14"/>',
            'telas' => '<rect x="3" y="4" width="18" height="14" rx="2"/><path d="M3 15l5-5 4 4 3-3 6 6"/><circle cx="15.5" cy="8.5" r="1.3"/>',
        ][$n];
        return '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$d.'</svg>';
    };
@endphp
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $p['nome'] }} | Dev front-end sênior</title>
    <meta name="description" content="{{ $p['resumo'] }} {{ $p['sobre'] }}">
    <meta property="og:title" content="{{ $p['nome'] }} | Dev front-end sênior">
    <meta property="og:description" content="{{ $p['resumo'] }}">
    <meta property="og:type" content="website">
    @if ($temFoto)<meta property="og:image" content="{{ asset($p['foto']) }}">@endif
    <meta name="theme-color" content="#121417">
    <link rel="icon" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=18">
    <script>
        // Liga o movimento só quando dá pra animar. Sem JS ou com "reduzir movimento", nada fica escondido.
        if (!matchMedia('(prefers-reduced-motion: reduce)').matches && 'IntersectionObserver' in window) {
            document.documentElement.classList.add('movimento');
        }
    </script>
</head>
<body>

<header class="topo">
    <div class="caixa topo-linha">
        <a href="#inicio" class="assinatura">
            {!! $picto('2.4rem') !!}
            <span><b>{{ $p['nome'] }}</b><small>{{ $p['funcao'] }}</small></span>
        </a>
        <nav>
            <a href="#experiencia">Experiência</a>
            <a href="#projetos">Projetos</a>
            <a href="#como-trabalho">Como trabalho</a>
            <a href="#produtos">Em produção</a>
            @if ($c['github'])
                <a href="{{ $c['github'] }}" class="link-github" target="_blank" rel="noopener" aria-label="Meu GitHub">
                    <svg width="18" height="18" viewBox="0 0 16 16" aria-hidden="true"><path fill="currentColor" d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.013 8.013 0 0016 8c0-4.42-3.58-8-8-8z"/></svg>
                    <span>GitHub</span>
                </a>
            @endif
            <a href="#contato" class="botao pequeno">{!! $icone('conversa') !!}Falar comigo</a>
        </nav>
    </div>
    <div class="progresso-pagina" aria-hidden="true"></div>
</header>

<main>
    <section id="inicio" class="abertura">
        <div class="fundo-grade" data-parallax="0.15" aria-hidden="true"></div>
        <div class="luz-mouse" aria-hidden="true"></div>
        <div class="caixa abertura-grade">
            <div>
                <p class="bigode" data-revelar>&gt;_ {{ $p['funcao'] }} · <span class="sem-quebra">amante de tecnologia</span><span class="cursor" aria-hidden="true"></span></p>
                <h1 class="palavras">@foreach (explode(' ', $p['titulo']) as $palavra)<span>{{ $palavra }}</span> @endforeach</h1>
                <p class="lead" data-revelar>{{ $p['resumo'] }}</p>
                <div class="botoes" data-revelar>
                    <a href="#por-que" class="botao">Por que me contratar{!! $icone('baixo') !!}</a>
                    <a href="{{ $principal }}" class="botao vazado" @if($whats) target="_blank" rel="noopener" @endif>{!! $icone('conversa') !!}Falar comigo</a>
                </div>
                <ul class="numeros" data-revelar>
                    @foreach ($p['numeros'] as $n)
                        <li><b @if(is_numeric(rtrim($n['valor'], '+'))) data-contar="{{ rtrim($n['valor'], '+') }}" data-sufixo="{{ str_ends_with($n['valor'], '+') ? '+' : '' }}" @endif>{{ $n['valor'] }}</b><span>{{ $n['rotulo'] }}</span></li>
                    @endforeach
                </ul>
            </div>
            <figure class="foto" data-revelar>
                <div class="foto-quadro">
                    @if ($temFoto)
                        <img src="{{ asset($p['foto']) }}" alt="Foto de {{ $p['nome'] }}" width="852" height="1280">
                    @else
                        <div class="foto-vazia">{!! $picto('5rem') !!}</div>
                    @endif
                    <span class="foto-scan" aria-hidden="true"></span>
<pre class="foto-codigo" aria-hidden="true"><b>const</b> dev = {
  nome: 'João Paulo',
  stack: ['vue', 'react', 'laravel'],
  nerd: 'nas horas livres',
}</pre>
                </div>
                <span class="canto c1"></span><span class="canto c2"></span><span class="canto c3"></span><span class="canto c4"></span>
            </figure>
        </div>
    </section>

    @php $techs = collect($p['tecnologias'])->pluck('itens')->flatten()->unique()->values(); @endphp
    <div class="faixa" aria-hidden="true">
        <div class="faixa-trilho">@for ($k = 0; $k < 2; $k++)<span class="faixa-grupo">@foreach ($techs as $t)<span>{{ $t }}</span>@endforeach</span>@endfor</div>
    </div>

    <section id="por-que" class="secao">
        <div class="caixa">
            <p class="bigode" data-revelar>&gt;_ por que me contratar</p>
            <h2 data-revelar>O que eu levo para o seu time</h2>
            <div class="motivos">
                @foreach ($p['por_que'] as $i => $m)
                    <div class="motivo com-luz" data-revelar><span class="motivo-n">0{{ $i + 1 }}</span><h3>{{ $m['titulo'] }}</h3><p>{{ $m['texto'] }}</p></div>
                @endforeach
            </div>
        </div>
    </section>

    @if (count($p['experiencia']))
    @php
        $meses = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
        $mes = fn ($ym) => $meses[(int) substr($ym, 5, 2) - 1].' '.substr($ym, 0, 4);
        // Igual ao LinkedIn: conta o mês de entrada e o de saída.
        $duracao = function ($ini, $fim) {
            $n = ((int) substr($fim, 0, 4) - (int) substr($ini, 0, 4)) * 12 + (int) substr($fim, 5, 2) - (int) substr($ini, 5, 2) + 1;
            $a = intdiv($n, 12); $m = $n % 12;
            return trim(($a ? $a.($a > 1 ? ' anos' : ' ano') : '').($a && $m ? ' e ' : '').($m ? $m.($m > 1 ? ' meses' : ' mês') : ''));
        };
    @endphp
    <section id="experiencia" class="secao escura">
        <div class="caixa">
            <p class="bigode" data-revelar>&gt;_ experiência</p>
            <h2 data-revelar>Por onde passei</h2>
            <p class="texto-secao" data-revelar>Times de produto em banco, varejo, distribuição e consultoria de tecnologia, sempre no front-end.</p>
            <ol class="linha-tempo">
                @foreach ($p['experiencia'] as $e)
                    <li @class(['exp', 'atual' => ! $e['fim']]) data-revelar>
                        <div class="exp-quando">
                            @if (! $e['fim'] && ! $e['inicio'])
                                <b>Hoje</b>
                            @else
                                <b>{{ $e['inicio'] ? $mes($e['inicio']) : '' }} – {{ $e['fim'] ? $mes($e['fim']) : 'hoje' }}</b>
                                @if ($e['inicio'] && $e['fim'])<span>{{ $duracao($e['inicio'], $e['fim']) }}</span>@endif
                            @endif
                        </div>
                        <div class="exp-corpo">
                            <h3>{{ $e['cargo'] }}</h3>
                            <p class="exp-onde">{{ $e['empresa'] }} · {{ $e['local'] }}</p>
                            <p>{{ $e['texto'] }}</p>
                            @if (count($e['stack']))<ul class="stack">@foreach ($e['stack'] as $s)<li>{{ $s }}</li>@endforeach</ul>@endif
                            @if (! empty($e['link']))<a class="link-site" href="{{ $e['link'][0] }}">{{ $e['link'][1] }}{!! $icone('baixo') !!}</a>@endif
                        </div>
                    </li>
                @endforeach
            </ol>
            @if (count($p['experiencia_antes']))
                <p class="exp-antes" data-revelar><span>Antes, desde {{ $p['experiencia_antes_desde'] }}:</span> @foreach ($p['experiencia_antes'] as $a){{ $a['cargo'] }}, {{ $a['empresa'] }}@if (! $loop->last) · @endif @endforeach</p>
            @endif
        </div>
    </section>
    @endif

    @if (count($p['projetos']))
    <section id="projetos" class="secao">
        <div class="caixa">
            <p class="bigode" data-revelar>&gt;_ projetos abertos</p>
            <h2 data-revelar>Código para você ler</h2>
            <p class="texto-secao" data-revelar>Projetos pequenos e completos, com o código aberto no GitHub. Cada um mostra uma tecnologia diferente do jeito que eu usaria num time.</p>
            <div class="projetos" id="lista-projetos">
                @foreach ($p['projetos'] as $i => $proj)
                    <article @class(['projeto', 'com-luz', 'construindo' => $proj['em_construcao'], 'projeto-extra' => $i >= 6]) data-revelar @if($i >= 6) hidden @endif>
                        <div class="projeto-topo">
                            <h3>{{ $proj['nome'] }}</h3>
                            @if ($proj['em_construcao'])<span class="selo">em construção</span>@endif
                        </div>
                        <p>{{ $proj['o_que_e'] }}</p>
                        <ul class="stack">@foreach ($proj['stack'] as $s)<li>{{ $s }}</li>@endforeach</ul>
                        @if (! $proj['em_construcao'])
                            <div class="projeto-links">
                                @if ($proj['codigo'])<a href="{{ $proj['codigo'] }}" target="_blank" rel="noopener">{!! $icone('codigo') !!}código</a>@endif
                                @if ($proj['demo'])<a href="{{ $proj['demo'] }}" target="_blank" rel="noopener">{!! $icone('play') !!}ver funcionando</a>@endif
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
            @if (count($p['projetos']) > 6)
                <noscript><style>.projeto-extra[hidden]{display:flex}.mais-projetos{display:none}</style></noscript>
                <div class="mais-projetos">
                    <button type="button" class="botao vazado" data-mais-projetos aria-controls="lista-projetos">{!! $icone('mais') !!}Carregar mais {{ count($p['projetos']) - 6 }} projetos</button>
                </div>
            @endif
        </div>
    </section>
    @endif

    <section id="como-trabalho" class="secao escura">
        <div class="caixa">
            <p class="bigode" data-revelar>&gt;_ como trabalho</p>
            <h2 data-revelar>Rápido, com IA, e com o controle na minha mão</h2>
            <div class="trabalho-grade">
                <div class="cartoes">
                    @foreach ($p['como_trabalho'] as $ct)
                        <div class="cartao com-luz" data-revelar><h3>{{ $ct['titulo'] }}</h3><p>{{ $ct['texto'] }}</p></div>
                    @endforeach
                </div>
                <div class="terminal" data-revelar aria-label="Exemplo de um dia de trabalho no terminal">
                    <div class="terminal-barra"><i></i><i></i><i></i><span>~/omniahub/konversa</span></div>
                    <pre class="terminal-corpo" data-terminal>@foreach ($p['terminal'] as $linha)<span class="{{ $linha[0] }}">{{ $linha[1] }}</span>
@endforeach</pre>
                </div>
            </div>
            <div class="tecnologias">
                @foreach ($p['tecnologias'] as $t)
                    <div data-revelar><h3>{{ $t['grupo'] }}</h3><ul class="stack">@foreach ($t['itens'] as $it)<li>{{ $it }}</li>@endforeach</ul></div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="produtos" class="secao">
        <div class="caixa">
            <p class="bigode" data-revelar>&gt;_ o diferencial</p>
            <h2 data-revelar>{{ $p['omniahub']['titulo'] }}</h2>
            <p class="texto-secao" data-revelar>{{ $p['omniahub']['texto'] }}</p>

            <div class="produtos">
                @foreach ($p['produtos'] as $prod)
                    <article class="produto com-luz" data-revelar>
                        <button class="produto-tela" data-visor="{{ $prod['id'] }}" data-total="{{ $prod['telas'] }}" data-nome="{{ $prod['nome'] }}" aria-label="Ver as telas do {{ $prod['nome'] }}">
                            @for ($t = 1; $t <= $prod['telas']; $t++)
                                <img @if($t === 1) src="{{ asset('produtos/'.$prod['id'].'/01.webp') }}" class="ativa" loading="lazy" @else data-src="{{ asset('produtos/'.$prod['id'].'/'.sprintf('%02d', $t).'.webp') }}" @endif alt="{{ $t === 1 ? 'Tela do '.$prod['nome'] : '' }}">
                            @endfor
                            <span class="pontos" aria-hidden="true">@for ($t = 1; $t <= $prod['telas']; $t++)<i @class(['ativo' => $t === 1])></i>@endfor</span>
                            <span class="ver-telas">{!! $icone('telas') !!}Ver {{ $prod['telas'] }} telas</span>
                        </button>
                        <div class="produto-texto">
                            <h3>{{ $prod['nome'] }}</h3>
                            <p>{{ $prod['o_que_e'] }}</p>
                            <ul class="destaques">
                                @foreach ($prod['destaques'] as $d)<li>{{ $d }}</li>@endforeach
                            </ul>
                            <ul class="stack">
                                @foreach ($prod['stack'] as $s)<li>{{ $s }}</li>@endforeach
                            </ul>
                            <a href="{{ $prod['site'] }}" target="_blank" rel="noopener" class="link-site">{!! $icone('site') !!}{{ str_replace('https://', '', $prod['site']) }}</a>
                        </div>
                    </article>
                @endforeach
            </div>
            <p class="nota">As telas usam dados fictícios.</p>
        </div>
    </section>

    <section id="contato" class="secao escura contato">
        <div class="caixa contato-caixa">
            <span class="picto-grande" data-revelar>{!! $picto('4rem') !!}</span>
            <h2 data-revelar>Vamos conversar?</h2>
            <p class="texto-secao" data-revelar>Disponível para vaga ou projeto de front-end e produto.</p>
            <div class="botoes centro" data-revelar>
                @if ($whats)<a href="{{ $whats }}" class="botao" target="_blank" rel="noopener">{!! $icone('conversa') !!}WhatsApp</a>@endif
                @if ($c['email'])<a href="mailto:{{ $c['email'] }}" class="botao vazado">{!! $icone('email') !!}{{ $c['email'] }}</a>@endif
                @if ($c['linkedin'])<a href="{{ $c['linkedin'] }}" class="botao vazado" target="_blank" rel="noopener">{!! $icone('linkedin') !!}LinkedIn</a>@endif
                @if ($c['github'])<a href="{{ $c['github'] }}" class="botao vazado" target="_blank" rel="noopener"><svg class="ico" viewBox="0 0 16 16" aria-hidden="true"><path fill="currentColor" d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.013 8.013 0 0016 8c0-4.42-3.58-8-8-8z"/></svg>GitHub</a>@endif
            </div>
        </div>
    </section>
</main>

<footer class="rodape">
    <div class="caixa rodape-linha">
        <span>{{ $p['nome'] }} · {{ date('Y') }}</span>
        <a href="{{ $p['omniahub']['site'] }}" target="_blank" rel="noopener">omniahub.com.br</a>
    </div>
</footer>

<div class="visor" id="visor" hidden role="dialog" aria-modal="true">
    <button class="visor-botao fechar" data-fechar aria-label="Fechar">×</button>
    <button class="visor-botao seta esq" data-passo="-1" aria-label="Tela anterior">‹</button>
    <figure><img alt=""><figcaption></figcaption></figure>
    <button class="visor-botao seta dir" data-passo="1" aria-label="Próxima tela">›</button>
</div>

<script>window.BASE_PRODUTOS = @json(asset('produtos'));</script>
<script src="{{ asset('js/site.js') }}?v=11" defer></script>
</body>
</html>
