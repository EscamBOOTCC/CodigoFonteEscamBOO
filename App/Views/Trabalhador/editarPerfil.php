<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil - EscamBOO</title>

    <link rel="icon" type="image/png" href="<?php echo URL_BASE ?>/assets/logoEscamboo.png">
    <link rel="apple-touch-icon" href="<?php echo URL_BASE ?>/assets/logoEscamboo.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="<?php echo URL_BASE ?>/assets/css/paginas/editar-perfil.css">
</head>

<body>


    <nav class="escamboo-navbar">
        <div class="escamboo-container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <a href="<?= URL_BASE ?>/trabalhador/servicos" class="escamboo-brand">
                    <img src="<?= URL_BASE ?>/assets/logoEscamboo.png" alt="EscamBOO" class="escamboo-brand-mark">
                    <span class="escamboo-logo">EscamBOO</span>
                </a>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="<?= URL_BASE ?>/trabalhador/servicos"
                    class="text-white text-decoration-none fw-medium fs-5">Início</a>
                <a href="<?= URL_BASE ?>/trabalhador/perfil">
                    <img src="<?= htmlspecialchars(!empty($trabalhador['FotoPerfil']) ? $trabalhador['FotoPerfil'] : 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=200&auto=format&fit=crop') ?>"
                        alt="Perfil" class="nav-avatar-mini">
                </a>
            </div>
        </div>
    </nav>


    <main class="escamboo-container main-content">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10 col-xl-9">


                <a href="<?= URL_BASE ?>/trabalhador/perfil" class="btn-voltar">
                    <i class="bi bi-arrow-left"></i> Voltar ao Perfil
                </a>

                <div class="card-editar">
                    <?php if (!empty($sucesso)): ?>
                    <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
                        <?= htmlspecialchars($sucesso) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                    </div>
                    <?php endif; ?>
                    <?php if (!empty($erro)): ?>
                    <div class="alert alert-danger alert-dismissible fade show rounded-4" role="alert">
                        <?= htmlspecialchars($erro) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                    </div>
                    <?php endif; ?>

                    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                        <div>
                            <h1 class="titulo-pagina">Editar Perfil</h1>
                            <p class="subtitulo-pagina">Personalize sua apresentação, contatos e mantenha seu currículo
                                atualizado para encontrar trocas de serviços.</p>

                        </div>

                    </div>

                    <form action="<?= URL_BASE ?>/trabalhador/editar" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="idTrabalhador"
                            value="<?= htmlspecialchars($trabalhador['IdTrabalhador'] ?? '') ?>">


                        <div class="avatar-preview-box">
                            <img src="<?= htmlspecialchars(!empty($trabalhador['FotoPerfil']) ? $trabalhador['FotoPerfil'] : 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=350&auto=format&fit=crop') ?>"
                                alt="Pré-visualização" id="previewFoto" class="avatar-preview-img">
                            <div class="flex-grow-1">
                                <label for="arquivoFotoPerfil" class="form-label">Enviar foto de perfil</label>
                                <input type="file" class="form-control mb-2" id="arquivoFotoPerfil"
                                    name="arquivoFotoPerfil" accept="image/jpeg,image/png,image/webp,image/gif">
                                <small class="text-muted d-block mb-3">JPG, PNG, WEBP ou GIF; até 2 MB.</small>
                                <label for="fotoPerfil" class="form-label">Ou use uma URL</label>
                                <input type="url" class="form-control" id="fotoPerfil" name="fotoPerfil"
                                    placeholder="https://exemplo.com/sua-foto.jpg"
                                    value="<?= htmlspecialchars($trabalhador['FotoPerfil'] ?? '') ?>"
                                    oninput="atualizarPreviewFoto(this.value)">
                                <small class="text-muted">Se enviar um arquivo, ele será usado no lugar da URL.</small>
                            </div>
                        </div>


                        <div class="secao-titulo">
                            <i class="bi bi-person-fill"></i> Informações Básicas
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-8">
                                <label for="nome" class="form-label">Nome Completo *</label>
                                <input type="text" class="form-control" id="nome" name="nome"
                                    value="<?= htmlspecialchars($trabalhador['Nome'] ?? '') ?>">
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="genero" class="form-label">Gênero</label>
                                <select class="form-select" id="genero" name="genero">
                                    <option value="" <?= empty($trabalhador['Genero']) ? 'selected' : '' ?>>Não informar
                                    </option>
                                    <option value="M" <?= ($trabalhador['Genero'] ?? '') === 'M' ? 'selected' : '' ?>>
                                        Masculino</option>
                                    <option value="F" <?= ($trabalhador['Genero'] ?? '') === 'F' ? 'selected' : '' ?>>
                                        Feminino</option>
                                    <option value="O" <?= ($trabalhador['Genero'] ?? '') === 'O' ? 'selected' : '' ?>>
                                        Outro</option>
                                </select>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="selectUf" class="form-label">Cidade e Estado (Localização)</label>
                                <div class="row g-2">
                                    <div class="col-sm-4">
                                        <select id="selectUf" class="form-select" aria-label="Estado">
                                            <option value="">Carregando estados...</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-8">
                                        <select id="selectCidade" class="form-select" aria-label="Cidade">
                                            <option value="">Selecione o Estado primeiro...</option>
                                        </select>
                                    </div>
                                </div>
                                <input type="hidden" id="endereco" name="endereco"
                                    value="<?= htmlspecialchars($trabalhador['Endereco'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                <small id="ajudaEndereco" class="form-text text-muted" aria-live="polite">
                                    Selecione o estado e a cidade; os municípios são carregados pela API oficial do
                                    IBGE.
                                </small>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="telefone" class="form-label">Telefone / WhatsApp</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"
                                        style="border-radius: 14px 0 0 14px; border-color: var(--escamboo-borda);">
                                        <i class="bi bi-whatsapp text-success"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0" id="telefone" name="telefone"
                                        placeholder="+55 (45) 91234-5678"
                                        value="<?= htmlspecialchars($trabalhador['Telefone'] ?? '') ?>"
                                        style="border-radius: 0 14px 14px 0;">
                                </div>
                            </div>
                        </div>


                        <div class="secao-titulo">
                            <i class="bi bi-share-fill"></i> Redes Sociais
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-md-6">
                                <label for="instagram" class="form-label">Instagram</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"
                                        style="border-radius: 14px 0 0 14px; border-color: var(--escamboo-borda);">
                                        <i class="bi bi-instagram" style="color: #E1306C;"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0" id="instagram"
                                        name="instagram" placeholder="@seu.perfil ou link completo"
                                        value="<?= htmlspecialchars($trabalhador['Instagram'] ?? '') ?>"
                                        style="border-radius: 0 14px 14px 0;">
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="twitter" class="form-label">X (antigo Twitter)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"
                                        style="border-radius: 14px 0 0 14px; border-color: var(--escamboo-borda);">
                                        <i class="bi bi-twitter-x"></i>
                                    </span>
                                    <input type="text" class="form-control border-start-0" id="twitter" name="twitter"
                                        placeholder="@seu.usuario ou link completo"
                                        value="<?= htmlspecialchars($trabalhador['Twitter'] ?? '') ?>"
                                        style="border-radius: 0 14px 14px 0;">
                                </div>
                            </div>
                        </div>


                        <div class="secao-titulo">
                            <i class="bi bi-card-text"></i> Biografia
                        </div>

                        <div class="mb-4">
                            <label for="biografia" class="form-label">Apresentação Pessoal e Profissional</label>
                            <textarea class="form-control" id="biografia" name="biografia" rows="4"
                                placeholder="Descreva suas experiências, especialidades, os tipos de serviço que você mais realiza e o que você gostaria de receber em troca..."><?= htmlspecialchars($trabalhador['Biografia'] ?? '') ?></textarea>
                            <small class="text-muted">Uma biografia clara e detalhada aumenta suas chances de dar match
                                em propostas de troca.</small>
                        </div>

                        <button type="submit" name="acao" value="preferencias" formnovalidate
                            class="btn-curriculo-manage">
                            <i class="bi bi-sliders"></i> Preferências profissionais
                        </button>

                        <div class="card-curriculo-box">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-mortarboard-fill text-warning fs-4"></i>
                                    <h5 class="fw-bold mb-0" style="color: var(--escamboo-texto-escuro);">Currículo
                                        Profissional</h5>
                                </div>
                                <span class="curriculo-badge">Preferências de Troca</span>
                            </div>

                            <p class="text-muted mb-3" style="font-size: 0.88rem;">
                                Sua Grande Área e Profissão definem seu catálogo de serviços oferecidos e direcionam os
                                matches no EscamBOO.
                            </p>

                            <div class="row g-2 mb-3 bg-white p-3 rounded-4 border">
                                <div class="col-12 col-md-6">
                                    <span class="text-muted d-block" style="font-size: 0.8rem;">Grande Área de
                                        Atuação:</span>
                                    <strong style="color: var(--escamboo-vinho); font-size: 0.95rem;">
                                        <?= htmlspecialchars(!empty($trabalhador['NomeGrandeArea']) ? $trabalhador['NomeGrandeArea'] : 'Não definida') ?>
                                    </strong>
                                </div>
                                <div class="col-12 col-md-6">
                                    <span class="text-muted d-block" style="font-size: 0.8rem;">Profissão
                                        Principal:</span>
                                    <strong style="color: var(--escamboo-vinho); font-size: 0.95rem;">
                                        <?= htmlspecialchars(!empty($trabalhador['NomeProfissao']) ? $trabalhador['NomeProfissao'] : 'Não definida') ?>
                                    </strong>
                                </div>
                            </div>

                        </div>


                        <div class="d-flex align-items-center justify-content-end gap-3 pt-2">
                            <a href="<?= URL_BASE ?>/trabalhador/perfil?descartarRascunho=1" class="btn-cancelar">
                                Cancelar
                            </a>
                            <button type="submit" class="btn-salvar">
                                <i class="bi bi-check2-circle"></i> Salvar Alterações
                            </button>
                        </div>

                    </form>

                    <section class="card-desativar-conta" aria-labelledby="tituloDesativarConta">
                        <h2 id="tituloDesativarConta" class="h5 fw-bold text-danger">Desativar conta</h2>
                        <p class="mb-3 text-muted">
                            Sua conta ficará inativa e você sairá da plataforma. Seus dados não serão excluídos;
                            para reativar o acesso, entre em contato com o suporte.
                        </p>
                        <form action="<?= URL_BASE ?>/trabalhador/desativar-conta" method="POST"
                            onsubmit="return abrirModalConfirmacao(event, this);" data-confirm-title="Desativar Conta"
                            data-confirm-message="Tem certeza de que deseja desativar sua conta? Você será desconectado imediatamente."
                            data-confirm-btn="Sim, desativar">
                            <button type="submit" class="btn-desativar-conta">Desativar minha conta</button>
                        </form>
                    </section>

                </div>
            </div>
        </div>
    </main>


    <script>
    const enderecoAtual =
        <?= json_encode((string) ($trabalhador['Endereco'] ?? ''), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const partesEndereco = enderecoAtual.split(",", 2);
    const cidadeSalva = (partesEndereco[0] || "").trim();
    const ufSalva = (partesEndereco[1] || "").trim().toUpperCase();
    const selectUf = document.getElementById("selectUf");
    const selectCidade = document.getElementById("selectCidade");
    const campoEndereco = document.getElementById("endereco");
    const ajudaEndereco = document.getElementById("ajudaEndereco");

    async function carregarCidades(uf, cidadePreSelecionada = "") {
        if (!uf) {
            selectCidade.innerHTML = '<option value="">Selecione o Estado primeiro...</option>';
            campoEndereco.value = "";
            ajudaEndereco.textContent =
                "Selecione o estado e a cidade; os municípios são carregados pela API oficial do IBGE.";
            return;
        }

        selectCidade.innerHTML = '<option value="">Carregando cidades do IBGE...</option>';
        ajudaEndereco.textContent = "Carregando municípios pela API oficial do IBGE.";

        try {
            const resposta = await fetch(
                `https://servicodados.ibge.gov.br/api/v1/localidades/estados/${encodeURIComponent(uf)}/municipios?orderBy=nome`
                );
            if (!resposta.ok) {
                throw new Error(`A API do IBGE respondeu com status ${resposta.status}.`);
            }

            const municipios = await resposta.json();
            selectCidade.innerHTML = '<option value="">Selecione a cidade...</option>';
            municipios.forEach((municipio) => {
                const opcao = document.createElement("option");
                opcao.value = municipio.nome;
                opcao.textContent = municipio.nome;
                selectCidade.appendChild(opcao);
            });

            if (cidadePreSelecionada) {
                const opcaoSalva = Array.from(selectCidade.options).find(
                    (opcao) => opcao.value.toLocaleLowerCase("pt-BR") === cidadePreSelecionada
                    .toLocaleLowerCase("pt-BR")
                );
                if (opcaoSalva) {
                    opcaoSalva.selected = true;
                    atualizarEnderecoFinal();
                } else {
                    ajudaEndereco.textContent =
                        "A cidade salva não foi localizada na lista do IBGE. Selecione outra para atualizar o endereço.";
                    return;
                }
            }

            ajudaEndereco.textContent =
            "Selecione a cidade; os municípios são carregados pela API oficial do IBGE.";
        } catch (erro) {
            console.error("Não foi possível carregar as cidades do IBGE.", erro);
            selectCidade.innerHTML =
                '<option value="">Não foi possível carregar as cidades. Tente novamente.</option>';
            ajudaEndereco.textContent =
                "Falha ao consultar o IBGE. O endereço salvo será mantido até uma nova cidade ser selecionada.";
        }
    }

    async function carregarEstados() {
        try {
            const resposta = await fetch(
            "https://servicodados.ibge.gov.br/api/v1/localidades/estados?orderBy=nome");
            if (!resposta.ok) {
                throw new Error(`A API do IBGE respondeu com status ${resposta.status}.`);
            }

            const estados = await resposta.json();
            selectUf.innerHTML = '<option value="">Selecione o estado...</option>';
            estados.forEach((estado) => {
                const opcao = document.createElement("option");
                opcao.value = estado.sigla;
                opcao.textContent = `${estado.nome} (${estado.sigla})`;
                selectUf.appendChild(opcao);
            });

            if (ufSalva && Array.from(selectUf.options).some((opcao) => opcao.value === ufSalva)) {
                selectUf.value = ufSalva;
                await carregarCidades(ufSalva, cidadeSalva);
            } else {
                ajudaEndereco.textContent =
                    "Selecione o estado e a cidade; os municípios são carregados pela API oficial do IBGE.";
            }
        } catch (erro) {
            console.error("Não foi possível carregar os estados do IBGE.", erro);
            selectUf.innerHTML = '<option value="">Não foi possível carregar os estados. Tente novamente.</option>';
            ajudaEndereco.textContent = "Falha ao consultar o IBGE. O endereço salvo foi mantido.";
        }
    }

    function atualizarEnderecoFinal() {
        const uf = selectUf.value;
        const cidade = selectCidade.value;
        campoEndereco.value = cidade && uf ? `${cidade}, ${uf}` : "";
    }

    selectUf.addEventListener("change", () => carregarCidades(selectUf.value));
    selectCidade.addEventListener("change", atualizarEnderecoFinal);
    carregarEstados();

    function atualizarPreviewFoto(url) {
        document.getElementById('arquivoFotoPerfil').value = '';
        const preview = document.getElementById('previewFoto');
        if (url && url.trim().length > 5) {
            preview.src = url.trim();
        } else {
            preview.src =
            'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=350&auto=format&fit=crop';
        }
    }

    document.getElementById('arquivoFotoPerfil').addEventListener('change', function() {
        const arquivo = this.files && this.files[0];
        if (arquivo) {
            document.getElementById('fotoPerfil').value = '';
            document.getElementById('previewFoto').src = URL.createObjectURL(arquivo);
        }
    });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>