<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Penalidade;
use App\Services\PenalidadeService;

class PenalidadeController extends Controller
{
    private PenalidadeService $penalidadeService;

    public function __construct()
    {
        $this->penalidadeService = new PenalidadeService();
    }

    public function aplicarPenalidade()
    {
        $this->autenticacaoRequired();
        $this->adminRequired();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect(URL_BASE . '/adm/denuncias');
        }

        $idAdm         = (int) ($_SESSION['usuario_logado']['IdAdm'] ?? 0);
        $penalidade    = Penalidade::fromArray($_POST)->setIdAdm($idAdm);
        $diasSuspensao = !empty($_POST['diasSuspensao']) ? (int) $_POST['diasSuspensao'] : 7;

        if (
            (int) ($penalidade->getIdTrabalhador() ?? 0) <= 0
            || empty($penalidade->getMotivo())
            || (int) ($penalidade->getTipo() ?? 0) <= 0
        ) {
            $_SESSION['erro'] = 'Preencha todos os campos obrigatórios para aplicar a penalidade.';
            return $this->redirect(URL_BASE . '/adm/denuncias');
        }

        $res = $this->penalidadeService->aplicarPenalidade($penalidade, $diasSuspensao);

        if ($res['sucesso']) {
            $_SESSION['sucesso'] = $res['mensagem'];
        } else {
            $_SESSION['erro'] = $res['mensagem'];
        }

        return $this->redirect(URL_BASE . '/adm/denuncias');
    }
}
