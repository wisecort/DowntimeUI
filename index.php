<?php

$mensagens = [
    [
        "linha1" => "Estamos em manutenção.",
        "linha2" => "O que, acredite, é preferível à alternativa.",
    ],
    [
        "linha1" => "Voltamos em breve.",
        "linha2" => "Uma promessa otimista, mas sincera.",
    ],
    [
        "linha1" => "Sistema em manutenção.",
        "linha2" => "Alguém, em algum lugar, está resolvendo isso agora.",
    ],
    [
        "linha1" => "Fora do ar temporariamente.",
        "linha2" => "Temporariamente é uma palavra que carrega muito peso.",
    ],
    [
        "linha1" => "Em construção.",
        "linha2" => "Como tudo que vale a pena.",
    ],
    [
        "linha1" => "Manutenção programada.",
        "linha2" => "Ou seja: isso foi planejado. Impressionante, não?",
    ],
    [
        "linha1" => "Indisponível no momento.",
        "linha2" => "O servidor entende. Você também entende. Tudo bem.",
    ],
    [
        "linha1" => "Voltamos logo.",
        "linha2" => "'Logo' é relativo, mas a intenção é genuína.",
    ],
    [
        "linha1" => "Nada a ver aqui.",
        "linha2" => "Ao menos por enquanto. Volte com expectativas calibradas.",
    ],
    [
        "linha1" => "Aguarde, por favor.",
        "linha2" => "Uma frase que todo mundo lê e ninguém obedece.",
    ],
    [
        "linha1" => "Melhorias em curso.",
        "linha2" => "O que implica que havia algo a melhorar. Transparência total.",
    ],
    [
        "linha1" => "Offline. Propositalmente.",
        "linha2" => "Não é um erro. É uma decisão. Há uma diferença sutil, mas importante.",
    ],
    [
        "linha1" => "Estamos trabalhando nisso.",
        "linha2" => "Coletivamente, em silêncio, com café.",
    ],
    [
        "linha1" => "A página está bem, obrigado.",
        "linha2" => "Só precisa de um momento. Como todos nós.",
    ],
    [
        "linha1" => "Em breve, tudo normal.",
        "linha2" => "Normal é uma meta modesta, mas às vezes é exatamente o que se precisa.",
    ],
    [
        "linha1" => "Acesso pausado.",
        "linha2" => "Suspenso soava grave. Pausado tem mais elegância.",
    ],
    [
        "linha1" => "Sistema em repouso.",
        "linha2" => "Todo sistema merece um intervalo. Este está usufruindo do seu.",
    ],
    [
        "linha1" => "Quase lá.",
        "linha2" => "Uma afirmação otimista, sem prazo definido.",
    ],
    [
        "linha1" => "Isso não vai demorar.",
        "linha2" => "Tecnicamente verdade. O universo tem um tempo finito.",
    ],
];

$m = $mensagens[array_rand($mensagens)];
$tz = new DateTimeZone('America/Sao_Paulo');
$dt = new DateTime('now', $tz);
$hora = $dt->format('H:i');
$data = $dt->format('d/m/Y');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manutenção</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300;1,400&family=Courier+Prime:ital@0;1&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            margin: 0; padding: 0; box-sizing: border-box;
        }
        :root {
            --bg:      #0c0c0d;
            --border:  rgba(255,255,255,0.07);
            --text:    #e8e4dc;
            --muted:   #6b6660;
            --accent:  #c8a96e;
        }
        html, body { height: 100%; }
        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Cormorant Garamond', Georgia, serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            overflow: hidden;
            position: relative;
        }
        body::before {
            content: '';
            position: fixed; inset: 0;
            background: radial-gradient(ellipse at center, transparent 40%, rgba(0,0,0,0.55) 100%);
            pointer-events: none; z-index: 1;
        }
        .top-rule {
            position: fixed; top: 0; left: 0; right: 0; height: 1px;
            background: linear-gradient(90deg, transparent, var(--accent), transparent);
            opacity: 0; animation: fadeIn 2s ease 0.5s forwards;
        }
        .corner {
            position: fixed; width: 40px; height: 40px;
            opacity: 0; animation: fadeIn 1.5s ease 1.8s forwards;
        }
        .corner--tl { top: 2rem; left: 2rem; border-top: 1px solid var(--border); border-left: 1px solid var(--border); }
        .corner--tr { top: 2rem; right: 2rem; border-top: 1px solid var(--border); border-right: 1px solid var(--border); }
        .corner--bl { bottom: 2rem; left: 2rem; border-bottom: 1px solid var(--border); border-left: 1px solid var(--border); }
        .corner--br { bottom: 2rem; right: 2rem; border-bottom: 1px solid var(--border); border-right: 1px solid var(--border); }
        .wrapper {
            position: relative; z-index: 5;
            display: flex; flex-direction: column; align-items: center;
            padding: 3rem 2rem; max-width: 680px; width: 100%; text-align: center;
        }
        .mark {
            font-family: 'Courier Prime', monospace;
            font-size: 0.7rem; letter-spacing: 0.35em;
            text-transform: uppercase; color: var(--accent);
            opacity: 0; animation: fadeIn 1s ease 0.3s forwards;
            margin-bottom: 3.5rem;
        }
        .divider {
            width: 1px; height: 60px;
            background: linear-gradient(to bottom, transparent, var(--border), transparent);
            margin: 0 auto 3.5rem;
            opacity: 0; animation: fadeIn 1s ease 0.6s forwards;
        }
        .headline {
            font-size: clamp(2.6rem, 6vw, 4.2rem);
            font-weight: 300; line-height: 1.1;
            color: var(--text);
            opacity: 0; animation: slideUp 1s cubic-bezier(0.16, 1, 0.3, 1) 0.8s forwards;
            margin-bottom: 1.2rem;
        }
        .subtext {
            font-family: 'Courier Prime', monospace;
            font-size: 0.85rem; font-style: italic;
            color: var(--muted); letter-spacing: 0.02em; line-height: 1.7;
            opacity: 0; animation: slideUp 1s cubic-bezier(0.16, 1, 0.3, 1) 1.1s forwards;
            margin-bottom: 4rem;
        }
        .info-bar {
            display: flex; align-items: center; gap: 2rem;
            opacity: 0; animation: fadeIn 1s ease 1.6s forwards;
        }
        .info-item {
            display: flex; flex-direction: column; align-items: center; gap: 0.4rem;
        }
        .info-label {
            font-family: 'Courier Prime', monospace;
            font-size: 0.63rem; letter-spacing: 0.2em;
            text-transform: uppercase; color: var(--muted);
        }
        .info-value {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1rem; font-weight: 300; color: var(--text); opacity: 0.7;
        }
        .info-sep { width: 1px; height: 30px; background: var(--border); }
        .status-dot {
            display: inline-block; width: 6px; height: 6px; border-radius: 50%;
            background: var(--accent); margin-right: 0.45rem;
            animation: pulse 2.5s ease-in-out infinite;
            vertical-align: middle; position: relative; top: -1px;
        }
        .bottom-bar {
            position: fixed; bottom: 2rem; left: 0; right: 0;
            display: flex; justify-content: center; z-index: 5;
            opacity: 0; animation: fadeIn 1s ease 2s forwards;
        }
        .bottom-text {
            font-family: 'Courier Prime', monospace;
            font-size: 0.63rem; letter-spacing: 0.18em;
            text-transform: uppercase; color: var(--muted); opacity: 0.5;
        }
        @keyframes fadeIn {
            from { opacity: 0; } to { opacity: 1; }
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: 0.4; transform: scale(0.85); }
        }
    </style>
</head>
<body>

    <div class="top-rule"></div>
    <div class="corner corner--tl"></div>
    <div class="corner corner--tr"></div>
    <div class="corner corner--bl"></div>
    <div class="corner corner--br"></div>

    <main class="wrapper">

        <p class="mark">Sistema &nbsp;·&nbsp; Manutenção</p>
        <div class="divider"></div>

        <h1 class="headline"><?= htmlspecialchars($m['linha1']) ?></h1>
        <p class="subtext"><?= htmlspecialchars($m['linha2']) ?></p>

        <div class="info-bar">
            <div class="info-item">
                <span class="info-label">Status</span>
                <span class="info-value"><span class="status-dot"></span>Em andamento</span>
            </div>
            <div class="info-sep"></div>
            <div class="info-item">
                <span class="info-label">Horário</span>
                <span class="info-value"><?= $hora ?></span>
            </div>
            <div class="info-sep"></div>
            <div class="info-item">
                <span class="info-label">Data</span>
                <span class="info-value"><?= $data ?></span>
            </div>
        </div>

    </main>

    <footer class="bottom-bar">
        <span class="bottom-text">Retornaremos em breve &nbsp;—&nbsp; Agradecemos a compreensão</span>
    </footer>

</body>
</html>
