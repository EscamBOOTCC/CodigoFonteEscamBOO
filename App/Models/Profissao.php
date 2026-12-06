<?php
namespace App\Models;

class Profissao
{
    protected ?int $IdProfissao = null;
    protected ?string $Nome = null;
    protected ?int $IdGrandeArea = null;

    public function getIdProfissao(): ?int
    {
        return $this->IdProfissao;
    }

    public function setIdProfissao(?int $IdProfissao): self
    {
        $this->IdProfissao = $IdProfissao;

        return $this;
    }

    public function getNome(): ?string
    {
        return $this->Nome;
    }

    public function setNome(?string $Nome): self
    {
        $this->Nome = $Nome;

        return $this;
    }

    public function getIdGrandeArea(): ?int
    {
        return $this->IdGrandeArea;
    }

    public function setIdGrandeArea(?int $IdGrandeArea): self
    {
        $this->IdGrandeArea = $IdGrandeArea;

        return $this;
    }

    public static function fromArray(array $dados): self
    {
        $profissao = new self();

        $id = $dados['IdProfissao'] ?? $dados['idProfissao'] ?? null;
        if ($id !== null && $id !== '') {
            $profissao->setIdProfissao((int) $id);
        }
        if (array_key_exists('Nome', $dados) || array_key_exists('nome', $dados)) {
            $profissao->setNome(trim((string) ($dados['Nome'] ?? $dados['nome'] ?? '')));
        }
        if (array_key_exists('IdGrandeArea', $dados) || array_key_exists('idGrandeArea', $dados)) {
            $idArea = $dados['IdGrandeArea'] ?? $dados['idGrandeArea'] ?? null;
            $profissao->setIdGrandeArea($idArea !== null && $idArea !== '' ? (int) $idArea : null);
        }

        return $profissao;
    }
}
