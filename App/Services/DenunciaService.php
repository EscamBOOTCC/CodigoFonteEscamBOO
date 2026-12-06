<?php

namespace App\Services;

use App\Models\Denuncia;
use App\Repositories\DenunciaRepository;

class DenunciaService
{
    private DenunciaRepository $repository;

    public function __construct()
    {
        $this->repository = new DenunciaRepository();
    }

    public function criarDenuncia(Denuncia $denuncia): array
    {
        $idDenunciante = (int) ($denuncia->getIdDenunciante() ?? 0);
        $idDenunciado  = (int) ($denuncia->getIdTrabalhador() ?? 0);

        if ($idDenunciante === $idDenunciado) {
            return ['sucesso' => false, 'mensagem' => 'Você não pode denunciar a si mesmo.'];
        }

        $motivo = trim((string) ($denuncia->getMotivo() ?? ''));
        if (empty($motivo)) {
            return ['sucesso' => false, 'mensagem' => 'O motivo da denúncia é obrigatório.'];
        }

        $descricao = $denuncia->getDescricao();
        $denuncia
            ->setMotivo($motivo)
            ->setDescricao($descricao !== null && trim($descricao) !== '' ? trim($descricao) : null);

        $id = $this->repository->criar($denuncia);

        if ($id) {
            return ['sucesso' => true, 'mensagem' => 'Denúncia registrada com sucesso! Ela será analisada pela equipe de administração.', 'idDenuncia' => $id];
        }

        return ['sucesso' => false, 'mensagem' => 'Erro ao registrar denúncia. Tente novamente.'];
    }

    public function listarDenuncias(?int $status = null): array
    {
        return $this->repository->listarTodas($status);
    }

    public function listarDenunciasDoUsuario(int $idDenunciante): array
    {
        return $this->repository->listarPorDenunciante($idDenunciante);
    }

    public function buscarPorId(int $idDenuncia): ?array
    {
        return $this->repository->buscarPorId($idDenuncia);
    }

    public function arquivarDenuncia(int $idDenuncia): bool
    {
        return $this->repository->atualizarStatus($idDenuncia, 2); 
    }

    public function marcarComoProcedente(int $idDenuncia): bool
    {
        return $this->repository->atualizarStatus($idDenuncia, 1); 
    }

    public function contarPendentes(): int
    {
        return $this->repository->contarPendentes();
    }
}
