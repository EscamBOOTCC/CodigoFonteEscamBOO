<?php
namespace App\Models;

class Denuncia
{
    protected ?int $IdDenuncia = null;
    protected ?string $Motivo = null;
    protected ?string $Descricao = null;
    protected int $Status = 0;
    protected ?string $Data = null;
    protected ?int $IdTrabalhador = null;
    protected ?int $IdDenunciante = null;

    public function getIdDenuncia(): ?int
    {
        return $this->IdDenuncia;
    }

    public function setIdDenuncia(?int $IdDenuncia): self
    {
        $this->IdDenuncia = $IdDenuncia;

        return $this;
    }

    public function getMotivo(): ?string
    {
        return $this->Motivo;
    }

    public function setMotivo(?string $Motivo): self
    {
        $this->Motivo = $Motivo;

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

    public function getStatus(): int
    {
        return $this->Status;
    }

    public function setStatus(int $Status): self
    {
        $this->Status = $Status;

        return $this;
    }

    public function getData(): ?string
    {
        return $this->Data;
    }

    public function setData(?string $Data): self
    {
        $this->Data = $Data;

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

    public function getIdDenunciante(): ?int
    {
        return $this->IdDenunciante;
    }

    public function setIdDenunciante(?int $IdDenunciante): self
    {
        $this->IdDenunciante = $IdDenunciante;

        return $this;
    }

    public static function fromArray(array $dados): self
    {
        $denuncia = new self();

        $idDenuncia = $dados['IdDenuncia'] ?? $dados['idDenuncia'] ?? null;
        if ($idDenuncia !== null && $idDenuncia !== '') {
            $denuncia->setIdDenuncia((int) $idDenuncia);
        }
        if (array_key_exists('Motivo', $dados) || array_key_exists('motivo', $dados)) {
            $denuncia->setMotivo(trim((string) ($dados['Motivo'] ?? $dados['motivo'] ?? '')));
        }
        if (array_key_exists('Descricao', $dados) || array_key_exists('descricao', $dados)) {
            $desc = trim((string) ($dados['Descricao'] ?? $dados['descricao'] ?? ''));
            $denuncia->setDescricao($desc !== '' ? $desc : null);
        }
        if (array_key_exists('Status', $dados) || array_key_exists('status', $dados)) {
            $denuncia->setStatus((int) ($dados['Status'] ?? $dados['status'] ?? 0));
        }
        if (array_key_exists('Data', $dados)) {
            $denuncia->setData($dados['Data']);
        }
        if (array_key_exists('IdTrabalhador', $dados) || array_key_exists('idTrabalhador', $dados)) {
            $idTrab = $dados['IdTrabalhador'] ?? $dados['idTrabalhador'] ?? null;
            $denuncia->setIdTrabalhador($idTrab !== null && $idTrab !== '' ? (int) $idTrab : null);
        }
        if (array_key_exists('IdDenunciante', $dados) || array_key_exists('idDenunciante', $dados)) {
            $idDen = $dados['IdDenunciante'] ?? $dados['idDenunciante'] ?? null;
            $denuncia->setIdDenunciante($idDen !== null && $idDen !== '' ? (int) $idDen : null);
        }

        return $denuncia;
    }
}
