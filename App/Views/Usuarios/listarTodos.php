<?php $titulo = 'Usuários - EscamBOO'; ?>

<!DOCTYPE html>

<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo URL_BASE ?>/assets/css/paginas/listar-todos.css">

</head>

<body>
    <div class="container py-5">

        <div class="card card-usuarios">

            <div class="cabecalho d-flex justify-content-between align-items-center">
                <h1>Usuários cadastrados</h1>
                <a href="<?= URL_BASE ?>/adm" class="btn btn-outline-light btn-voltar">
                    ← Voltar
                </a>
            </div>

            <div class="conteudo">

                <?php if (empty($usuarios)): ?>

                <div class="vazio">
                    <h5>Nenhum usuário cadastrado</h5>
                    <p class="mb-0">
                        Ainda não existem usuários cadastrados no sistema.
                    </p>
                </div>

                <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover">

                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>E-mail</th>
                                <th>Tipo</th>
                                <th>Status</th>
                                <th class="text-center">Operações</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($usuarios as $usuario): ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars($usuario['IdUsuario']) ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($usuario['Nome']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= htmlspecialchars($usuario['Email']) ?>
                                </td>

                                <td>
                                    <?php if ($usuario['Tipo'] === 'Trabalhador'): ?>
                                    <span class="tipo tipo-trabalhador">
                                        Trabalhador
                                    </span>
                                    <?php elseif ($usuario['Tipo'] === 'ADM'): ?>
                                    <span class="tipo tipo-adm">
                                        Administrador
                                    </span>
                                    <?php else: ?>
                                    <span class="tipo">
                                        <?= htmlspecialchars($usuario['Tipo']) ?>
                                    </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ($usuario['Ativo'] == "ATIVO"): ?>
                                    <span class="badge bg-success">
                                        Ativo
                                    </span>
                                    <?php elseif ($usuario['Ativo'] == "INATIVO"): ?>
                                    <span class="badge bg-danger">
                                        Inativo
                                    </span>
                                    <?php elseif ($usuario['Ativo'] == "SUSPENSO"): ?>
                                    <span class="badge bg-danger">
                                        Suspenso
                                    </span>
                                    <?php elseif ($usuario['Ativo'] == "BANIDO"): ?>
                                    <span class="badge bg-danger">
                                        Banido
                                    </span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">

                                    <a href="<?= URL_BASE ?>/usuarios/editar?idUsuario=<?= $usuario['IdUsuario'] ?>&tipo=<?= $usuario['Tipo'] ?>"
                                        class="btn btn-primary btn-sm btn-editar">
                                        Editar
                                    </a>

                                    <?php if ($usuario['Ativo'] == "ATIVO"): ?>

                                    <form method="POST" action="<?= URL_BASE ?>/usuarios/alterar-status"
                                        style="display: inline;" onsubmit="return abrirModalConfirmacao(event, this);"
                                        data-confirm-title="Inativar Usuário"
                                        data-confirm-message="Tem certeza que deseja inativar o user <?= htmlspecialchars($usuario['Nome'], ENT_QUOTES, 'UTF-8') ?>? Ele não poderá mais acessar o sistema."
                                        data-confirm-btn="Sim, inativar">

                                        <input type="hidden" name="idUsuario" value="<?= $usuario['IdUsuario'] ?>">
                                        <input type="hidden" name="tipo" value="<?= $usuario['Tipo'] ?>">
                                        <input type="hidden" name="ativo" value="INATIVO">

                                        <button type="submit" class="btn btn-danger btn-sm btn-excluir">
                                            Inativar
                                        </button>

                                    </form>

                                    <?php else: ?>

                                    <form method="POST" action="<?= URL_BASE ?>/usuarios/alterar-status"
                                        style="display: inline;" onsubmit="return abrirModalConfirmacao(event, this);"
                                        data-confirm-title="Reativar Usuário"
                                        data-confirm-message="Deseja reativar <?= htmlspecialchars($usuario['Nome'], ENT_QUOTES, 'UTF-8') ?>? Ele voltará a ter acesso ao sistema."
                                        data-confirm-btn="Sim, reativar">

                                        <input type="hidden" name="idUsuario" value="<?= $usuario['IdUsuario'] ?>">
                                        <input type="hidden" name="tipo" value="<?= $usuario['Tipo'] ?>">
                                        <input type="hidden" name="ativo" value="ATIVO">

                                        <button type="submit" class="btn btn-success btn-sm btn-ativar">
                                            Ativar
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