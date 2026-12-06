<?php
namespace App\Models;

class Servico
{
    protected ?int $IdServico = null;
    protected ?string $Nome = null;
    protected ?string $Descricao = null;
    protected ?string $FotoServico = null;
    protected ?string $FotoServico2 = null;
    protected ?int $IdTrabalhador = null;
    protected ?int $IdProfissao = null;

    public function getIdServico(): ?int
    {
        return $this->IdServico;
    }

    public function setIdServico(?int $IdServico): self
    {
        $this->IdServico = $IdServico;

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

    public function getDescricao(): ?string
    {
        return $this->Descricao;
    }

    public function setDescricao(?string $Descricao): self
    {
        $this->Descricao = $Descricao;

        return $this;
    }

    public function getFotoServico(): ?string
    {
        return $this->FotoServico;
    }

    public function setFotoServico(?string $FotoServico): self
    {
        $this->FotoServico = $FotoServico;

        return $this;
    }

    public function getFotoServico2(): ?string
    {
        return $this->FotoServico2;
    }

    public function setFotoServico2(?string $FotoServico2): self
    {
        $this->FotoServico2 = $FotoServico2;

        return $this;
    }

    public function getIdTrabalhador(): ?int
    {
        return $this->IdTrabalhador;
    }

    public function setIdTrabalhador(?int $IdTrabalhador): self
    {
        $this->IdTrabalhador = $IdTrabalhador;

        return $this;
    }

    public function getIdProfissao(): ?int
    {
        return $this->IdProfissao;
    }

    public function setIdProfissao(?int $IdProfissao): self
    {
        $this->IdProfissao = $IdProfissao;

        return $this;
    }

    public static function fromArray(array $dados): self
    {
        $servico = new self();

        $idServico = $dados['IdServico'] ?? $dados['idServico'] ?? null;
        if ($idServico !== null && $idServico !== '') {
            $servico->setIdServico((int) $idServico);
        }

        if (array_key_exists('Nome', $dados) || array_key_exists('nome', $dados)) {
            $servico->setNome(trim((string) ($dados['Nome'] ?? $dados['nome'] ?? '')));
        }
        if (array_key_exists('Descricao', $dados) || array_key_exists('descricao', $dados)) {
            $servico->setDescricao(trim((string) ($dados['Descricao'] ?? $dados['descricao'] ?? '')));
        }
        if (array_key_exists('FotoServico', $dados) || array_key_exists('fotoServico', $dados)) {
            $foto1 = $dados['FotoServico'] ?? $dados['fotoServico'] ?? null;
            $servico->setFotoServico($foto1 !== null && $foto1 !== '' ? trim((string) $foto1) : null);
        }
        if (array_key_exists('FotoServico2', $dados) || array_key_exists('fotoServico2', $dados)) {
            $foto2 = $dados['FotoServico2'] ?? $dados['fotoServico2'] ?? null;
            $servico->setFotoServico2($foto2 !== null && $foto2 !== '' ? trim((string) $foto2) : null);
        }
        if (array_key_exists('IdTrabalhador', $dados) || array_key_exists('idTrabalhador', $dados)) {
            $idTrab = $dados['IdTrabalhador'] ?? $dados['idTrabalhador'] ?? null;
            $servico->setIdTrabalhador($idTrab !== null && $idTrab !== '' ? (int) $idTrab : null);
        }
        if (array_key_exists('IdProfissao', $dados) || array_key_exists('idProfissao', $dados)) {
            $idProf = $dados['IdProfissao'] ?? $dados['idProfissao'] ?? null;
            $servico->setIdProfissao($idProf !== null && $idProf !== '' ? (int) $idProf : null);
        }

        return $servico;
    }

    public function toArray(): array
    {
        return [
            'IdServico'     => $this->IdServico,
            'Nome'          => $this->Nome,
            'Descricao'     => $this->Descricao,
            'FotoServico'   => $this->FotoServico,
            'FotoServico2'  => $this->FotoServico2,
            'IdTrabalhador' => $this->IdTrabalhador,
            'IdProfissao'   => $this->IdProfissao,
        ];
    }
}
