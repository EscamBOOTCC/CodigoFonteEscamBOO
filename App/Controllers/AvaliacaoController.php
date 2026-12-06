<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Avaliacao;
use App\Services\AvaliacaoService;

class AvaliacaoController extends Controller
{
    private AvaliacaoService $avaliacaoService;

    public function __construct()
    {
        $this->avaliacaoService = new AvaliacaoService();
    }

    public function registrarAvaliacao(): void
    {
        $this->autenticacaoRequired();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect(URL_BASE . '/acordos');
            return;
        }

        $idTrabalhadorLogado = (int) ($_SESSION['usuario_logado']['IdTrabalhador'] ?? 0);
        $avaliacao = Avaliacao::fromArray($_POST)
            ->setIdAvaliador($idTrabalhadorLogado)
            ->setTipo(Avaliacao::TIPO_PARCEIRO);

        $idAcordo = (int) ($avaliacao->getIdAcordo() ?? 0);

        if ($idAcordo <= 0) {
            $_SESSION['erro'] = 'Acordo inválido.';
            $this->redirect(URL_BASE . '/acordos');
            return;
        }

        $res = $this->avaliacaoService->registrarAvaliacao($avaliacao);

        if ($res['sucesso']) {
            $_SESSION['sucesso'] = $res['mensagem'];
        } else {
            $_SESSION['erro'] = $res['mensagem'];
        }

        $this->redirect(URL_BASE . '/acordo/detalhes?id=' . $idAcordo);
    }
}