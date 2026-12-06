<?php
namespace App\Services;

use App\Models\GrandesAreas;
use App\Repositories\GrandesAreasRepository;

class GrandesAreasService
{
    private GrandesAreasRepository $repository;

    public function __construct()
    {
        $this->repository = new GrandesAreasRepository();
    }

    public function listarTodos(): array
    {
        return $this->repository->findAll();
    }

    public function buscarPorId(int $idGrandeArea): ?array
    {
        return $this->repository->findById($idGrandeArea);
    }

    public function salvar(GrandesAreas $grandeArea): bool
    {
        $nome = trim((string) ($grandeArea->getNome() ?? ''));

        if ($nome === '') {
            throw new \Exception('O nome da grande área é obrigatório.');
        }

        $existente = $this->repository->findByNome($nome);

        if ($existente) {
            throw new \Exception('Já existe uma grande área com esse nome.');
        }

        $grandeArea->setNome($nome);

        return $this->repository->salvar($grandeArea);
    }

    public function atualizar(GrandesAreas $grandeArea): bool
    {
        $idGrandeArea = (int) ($grandeArea->getIdGrandeArea() ?? 0);
        $nome         = trim((string) ($grandeArea->getNome() ?? ''));

        if ($nome === '') {
            throw new \Exception('O nome da grande área é obrigatório.');
        }

        $existente = $this->repository->findByNome($nome);

        if (
            $existente &&
            (int) $existente['IdGrandeArea'] !== $idGrandeArea
        ) {
            throw new \Exception('Já existe uma grande área com esse nome.');
        }

        $areaExistente = $this->repository->findById($idGrandeArea);

        if (! $areaExistente) {
            throw new \Exception('Grande área não encontrada.');
        }

        $grandeArea->setNome($nome);

        return $this->repository->atualizar($grandeArea);
    }

    public function excluir(GrandesAreas $grandeArea): bool
    {
        $idGrandeArea = (int) ($grandeArea->getIdGrandeArea() ?? 0);
        $areaExistente = $this->repository->findById($idGrandeArea);

        if (! $areaExistente) {
            throw new \Exception('Grande área não encontrada.');
        }

        if ($this->repository->possuiProfissoes($idGrandeArea)) {
            throw new \Exception(
                'Não é possível excluir esta grande área porque existem profissões vinculadas a ela.'
            );
        }

        return $this->repository->excluir($idGrandeArea);
    }
}
