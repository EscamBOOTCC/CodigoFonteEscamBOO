<?php $titulo = 'Grandes Áreas - EscamBOO'; ?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($titulo) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo URL_BASE ?>/assets/css/paginas/gerenciar-estrutura.css">
</head>

<body>

    <div class="container py-5">

        <div class="card card-areas">



            <div class="cabecalho d-flex justify-content-between align-items-center">

                <h1>Grandes Áreas</h1>

                <a href="<?php echo URL_BASE ?>/adm" class="btn btn-outline-light btn-voltar">
                    ← Voltar
                </a>

            </div>

            <div class="conteudo">



                <?php if (! empty($erros)): ?>

                <div class="alert alert-danger">

                    <?php foreach ($erros as $erro): ?>

                    <div>
                        <?php echo htmlspecialchars($erro) ?>
                    </div>

                    <?php endforeach; ?>

                </div>

                <?php endif; ?>



                <div class="formulario-cadastro">

                    <h4>Nova Grande Área</h4>

                    <form method="POST" action="<?php echo URL_BASE ?>/grandes-areas/salvar">

                        <div class="row align-items-end">

                            <div class="col-md-9">

                                <label for="nome" class="form-label fw-semibold">
                                    Nome
                                </label>

                                <input type="text" id="nome" name="nome" class="form-control" maxlength="255"
                                    placeholder="Digite o nome da grande área"
                                    value="<?php echo htmlspecialchars($nome ?? '') ?>">

                            </div>

                            <div class="col-md-3 mt-3 mt-md-0">

                                <button type="submit" class="btn btn-principal w-100">
                                    Cadastrar
                                </button>

                            </div>

                        </div>

                    </form>

                </div>



                <?php if (empty($grandesAreas)): ?>

                <div class="vazio">

                    <h5>Nenhuma grande área cadastrada</h5>

                    <p class="mb-0">
                        Ainda não existem grandes áreas cadastradas no sistema.
                    </p>

                </div>

                <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th class="text-center">
                                    Operações
                                </th>
                            </tr>

                        </thead>

                        <tbody>

                            <?php foreach ($grandesAreas as $grandeArea): ?>

                            <tr>

                                <td>
                                    <?php echo htmlspecialchars($grandeArea['IdGrandeArea']) ?>
                                </td>

                                <td>

                                    <?php if (
                                            isset($idEdicao) &&
                                            (int) $idEdicao === (int) $grandeArea['IdGrandeArea']
                                    ): ?>



                                    <form method="POST" action="<?php echo URL_BASE ?>/grandes-areas/atualizar"
                                        class="d-flex gap-2">

                                        <input type="hidden" name="idGrandeArea"
                                            value="<?php echo $grandeArea['IdGrandeArea'] ?>">

                                        <input type="text" name="nome" class="form-control" maxlength="255"
                                            value="<?php echo htmlspecialchars($nomeEdicao ?? $grandeArea['Nome']) ?>">

                                        <button type="submit" class="btn btn-editar">
                                            Salvar
                                        </button>

                                        <a href="<?php echo URL_BASE ?>/grandes-areas" class="btn btn-cancelar">
                                            Cancelar
                                        </a>

                                    </form>

                                    <?php else: ?>

                                    <strong>
                                        <?php echo htmlspecialchars($grandeArea['Nome']) ?>
                                    </strong>

                                    <?php endif; ?>

                                </td>

                                <td class="text-center">

                                    <?php if (
                                            ! isset($idEdicao) ||
                                            (int) $idEdicao !== (int) $grandeArea['IdGrandeArea']
                                    ): ?>



                                    <a href="<?php echo URL_BASE ?>/grandes-areas?id=<?php echo $grandeArea['IdGrandeArea'] ?>"
                                        class="btn btn-editar">
                                        Editar
                                    </a>



                                    <form method="POST" action="<?php echo URL_BASE ?>/grandes-areas/excluir"
                                        class="d-inline" onsubmit="return abrirModalConfirmacao(event, this);"
                                        data-confirm-title="Excluir Grande Área"
                                        data-confirm-message="Tem certeza que deseja excluir esta grande área? Essa ação não poderá ser desfeita."
                                        data-confirm-btn="Sim, excluir">

                                        <input type="hidden" name="idGrandeArea"
                                            value="<?php echo (int) $grandeArea['IdGrandeArea'] ?>">

                                        <button type="submit" class="btn btn-excluir">
                                            Excluir
                                        </button>

                                    </form>

                                    <?php endif; ?>

                                </td>

                            </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</body>

</html>