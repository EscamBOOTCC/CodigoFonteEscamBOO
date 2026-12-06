<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EscamBOO - Login</title>
    <link rel="icon" type="image/png" href="<?php echo URL_BASE ?>/assets/fantasminha.png">
    <link rel="apple-touch-icon" href="<?php echo URL_BASE ?>/assets/fantasminha.png">

    <!-- Preload do Fantasminha com olhos cobertos para troca instantânea -->
    <link rel="preload" as="image" href="<?php echo URL_BASE ?>/assets/fantasminha_esconder_olhos.png">

    <!-- Bootstrap 5.3.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo URL_BASE ?>/assets/css/login.css">
</head>

<body>

    <!-- Ambient background light/dark glow -->
    <div class="ambient-glow" aria-hidden="true"></div>

    <!-- 2. Fantasminha decorativo viajando POR TRÁS da div de login com aura -->
    <div id="ambientGhost" class="ambient-ghost" aria-hidden="true">
        <img src="<?php echo URL_BASE ?>/assets/fantasminha.png" alt="" class="ambient-ghost-sprite">
    </div>

    <!-- Container Centralizado -->
    <main class="login-wrapper">

        <!-- 1. Frase EscamBOO centralizada FORA do quadrado de login, com fantasminha à esquerda -->
        <header class="brand-external-header">
            <div class="brand-header-flex">
                <div class="brand-mascot-container" id="brandMascotBox" title="Fantasminha do EscamBOO 👻">
                    <img
                        src="<?php echo URL_BASE ?>/assets/fantasminha.png"
                        alt="Mascote EscamBOO"
                        id="mainMascotImg"
                        class="main-mascot-img"
                        data-normal="<?php echo URL_BASE ?>/assets/fantasminha.png"
                        data-shy="<?php echo URL_BASE ?>/assets/fantasminha_esconder_olhos.png">
                    <div class="mascot-speech-bubble" id="mascotBubble">Não estou olhando! 🙈</div>
                </div>

                <div class="brand-text-block">
                    <h1 class="brand-title">
                        Escam<span class="brand-accent">BOO</span>
                    </h1>
                    <p class="brand-tagline">
                        Conectando Serviços através de Troca de Habilidades
                    </p>
                </div>
            </div>
        </header>

        <!-- 2. Quadrado de Login (Card) -->
        <section class="login-card">
            <div class="login-card-body">

                <!-- Título Login acima dos campos -->
                <div class="login-card-header">
                    <h2 class="login-title">Login</h2>
                    <p class="login-subtitle">Entre com suas credenciais de acesso</p>
                </div>

                <!-- Alertas de Erro / Sucesso -->
                <?php if (! empty($erros)): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2 rounded-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
                        <div>
                            <?php foreach ($erros as $erro): ?>
                                <div><?php echo htmlspecialchars($erro) ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['erro'])): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2 rounded-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
                        <div><?php echo htmlspecialchars($_SESSION['erro']) ?></div>
                    </div>
                    <?php unset($_SESSION['erro']); ?>
                <?php endif; ?>

                <?php if (isset($_SESSION['sucesso'])): ?>
                    <div class="alert alert-success d-flex align-items-center gap-2 rounded-3" role="alert">
                        <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
                        <div><?php echo htmlspecialchars($_SESSION['sucesso']) ?></div>
                    </div>
                    <?php unset($_SESSION['sucesso']); ?>
                <?php endif; ?>

                <!-- Formulário de Login -->
                <form action="<?php echo URL_BASE ?>/login" method="post" id="loginForm" autocomplete="on">

                    <!-- Campo E-mail -->
                    <div class="form-group-custom">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope"></i> E-mail
                        </label>
                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            placeholder="seu.email@exemplo.com"
                            value="<?php echo htmlspecialchars($email ?? '') ?>"
                            autocomplete="email"
                            autofocus>
                    </div>

                    <!-- Campo Senha com o Olhinho -->
                    <div class="form-group-custom">
                        <label for="senha" class="form-label">
                            <i class="bi bi-shield-lock"></i> Senha
                        </label>
                        <div class="password-input-group">
                            <input
                                type="password"
                                class="form-control"
                                id="senha"
                                name="senha"
                                placeholder="Digite sua senha de acesso"
                                autocomplete="current-password">
                            <button
                                type="button"
                                class="btn-toggle-password"
                                id="btnToggleSenha"
                                aria-label="Mostrar senha"
                                title="Mostrar senha">
                                <i class="bi bi-eye" id="iconeOlhoSenha" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Botão de Ação -->
                    <button type="submit" class="btn btn-login w-100 mt-2">
                        <i class="bi bi-box-arrow-in-right"></i> Entrar
                    </button>

                </form>

                <!-- Rodapé de Cadastro -->
                <div class="login-footer">
                    <span class="login-footer-text">
                        Ainda não tem uma conta?
                    </span>
                    <a href="<?php echo URL_BASE ?>/trabalhador/cadastrar" class="login-footer-link">
                        <i class="bi bi-person-plus"></i> Cadastre-se
                    </a>
                </div>

            </div>
        </section>

    </main>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script de Comportamento: Olhinho de Senha + Fantasma Escondendo Olhos + Fantasminha Viajante de Fundo -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            /* -------------------------------------------------------------------------
             * 1 & 3. Olhinho da Senha & Fantasminha Principal Escondendo os Olhos
             * ------------------------------------------------------------------------- */
            const senhaInput = document.getElementById('senha');
            const btnToggleSenha = document.getElementById('btnToggleSenha');
            const iconeOlhoSenha = document.getElementById('iconeOlhoSenha');
            const mainMascotImg = document.getElementById('mainMascotImg');
            const ambientGhostImg = document.querySelector('.ambient-ghost-sprite');
            const mascotBubble = document.getElementById('mascotBubble');
            let bubbleTimeout = null;

            if (btnToggleSenha && senhaInput && iconeOlhoSenha && mainMascotImg) {
                btnToggleSenha.addEventListener('click', () => {
                    const isPassword = senhaInput.getAttribute('type') === 'password';

                    if (isPassword) {
                        // 1. Mostrar senha em texto puro
                        senhaInput.setAttribute('type', 'text');
                        iconeOlhoSenha.className = 'bi bi-eye-slash-fill';
                        btnToggleSenha.setAttribute('aria-label', 'Ocultar senha');
                        btnToggleSenha.setAttribute('title', 'Ocultar senha');

                        // 3. O fantasminha principal esconde os olhos! 🙈
                        mainMascotImg.src = mainMascotImg.dataset.shy;
                        if (ambientGhostImg) ambientGhostImg.src = mainMascotImg.dataset.shy;
                        mainMascotImg.classList.remove('shy-bounce');
                        void mainMascotImg.offsetWidth; // trigger reflow
                        mainMascotImg.classList.add('shy-bounce');

                        if (mascotBubble) {
                            mascotBubble.textContent = 'Não estou olhando! 🙈';
                            mascotBubble.classList.add('show');
                            if (bubbleTimeout) clearTimeout(bubbleTimeout);
                            bubbleTimeout = setTimeout(() => {
                                mascotBubble.classList.remove('show');
                            }, 2500);
                        }
                    } else {
                        // 1. Ocultar senha
                        senhaInput.setAttribute('type', 'password');
                        iconeOlhoSenha.className = 'bi bi-eye';
                        btnToggleSenha.setAttribute('aria-label', 'Mostrar senha');
                        btnToggleSenha.setAttribute('title', 'Mostrar senha');

                        // 3. O fantasminha abre os olhos novamente! 👻
                        mainMascotImg.src = mainMascotImg.dataset.normal;
                        if (ambientGhostImg) ambientGhostImg.src = mainMascotImg.dataset.normal;
                        mainMascotImg.classList.remove('shy-bounce');

                        if (mascotBubble) {
                            mascotBubble.classList.remove('show');
                            if (bubbleTimeout) clearTimeout(bubbleTimeout);
                        }
                    }
                    senhaInput.focus();
                });
            }

            // Clique interativo opcional no mascote principal
            if (mainMascotImg && mascotBubble) {
                mainMascotImg.addEventListener('click', () => {
                    mainMascotImg.classList.remove('shy-bounce');
                    void mainMascotImg.offsetWidth;
                    mainMascotImg.classList.add('shy-bounce');

                    const isShy = senhaInput && senhaInput.getAttribute('type') === 'text';
                    mascotBubble.textContent = isShy ? 'Continuo sem olhar! 🙈' : 'BOO! 👻 Bora trocar?';
                    mascotBubble.classList.add('show');

                    if (bubbleTimeout) clearTimeout(bubbleTimeout);
                    bubbleTimeout = setTimeout(() => {
                        mascotBubble.classList.remove('show');
                    }, 2200);
                });
            }

            /* -------------------------------------------------------------------------
             * 2. Fantasminha Viajando Suavemente por Trás da Div de Login (Enfeite)
             * ------------------------------------------------------------------------- */
            const ambientGhost = document.getElementById('ambientGhost');

            if (ambientGhost) {
                let ghostWidth = 105;
                let ghostHeight = 125;

                const updateGhostSize = () => {
                    const isMobile = window.innerWidth <= 576;
                    ghostWidth = isMobile ? 80 : 105;
                    ghostHeight = isMobile ? 96 : 125;
                    ambientGhost.style.width = ghostWidth + 'px';
                };
                updateGhostSize();
                window.addEventListener('resize', updateGhostSize);

                let startTime = performance.now();

                const travelLoop = (now) => {
                    requestAnimationFrame(travelLoop);

                    const elapsed = (now - startTime) * 0.0005; // Velocidade suave e relaxada

                    const W = window.innerWidth;
                    const H = window.innerHeight;
                    const centerX = W * 0.5;
                    const centerY = H * 0.5;

                    // Curva em Lemniscata (Figura em 8 / infinito):
                    // Passa diretamente pelo centro (por trás do card de login) e viaja para as laterais
                    const radiusX = Math.max(140, W * 0.38);
                    const radiusY = Math.max(100, H * 0.28);

                    const posX = centerX + Math.sin(elapsed) * radiusX - (ghostWidth * 0.5);
                    const posY = centerY + Math.sin(elapsed * 2) * radiusY + Math.cos(elapsed * 0.7) * 40 - (ghostHeight * 0.5);

                    // Inclinação natural sutil de acordo com a direção do movimento horizontal
                    const velX = Math.cos(elapsed) * radiusX;
                    const tilt = Math.max(-14, Math.min(14, velX * 0.035));

                    // Bobbing vertical orgânico
                    const bob = Math.sin(now * 0.0035) * 6;

                    ambientGhost.style.transform = `translate3d(${posX}px, ${posY + bob}px, 0) rotate(${tilt}deg)`;
                };

                requestAnimationFrame(travelLoop);
            }

        });
    </script>
</body>

</html>