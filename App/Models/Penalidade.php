<?php
namespace App\Models;

class Penalidade
{
    protected ?int $IdPenalidade = null;
    protected ?string $Motivo = null;
    protected ?int $Tipo = null;
    protected string $Status = 'APLICADA';
    protected ?string $Data = null;
    protected ?int $IdAdm = null;
    protected ?int $IdTrabalhador = null;
    protected ?int $IdDenuncia = null;

    public function getIdPenalidade(): ?int
    {
        return $this->IdPenalidade;
    }

    public function setIdPenalidade(?int $IdPenalidade): self
    {
        $this->IdPenalidade = $IdPenalidade;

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

    public function getTipo(): ?int
    {
        return $this->Tipo;
    }

    public function setTipo(?int $Tipo): self
    {
        $this->Tipo = $Tipo;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->Status;
    }

    public function setStatus(string $Status): self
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

    public function getIdAdm(): ?int
    {
        return $this->IdAdm;
    }

    public function setIdAdm(?int $IdAdm): self
    {
        $this->IdAdm = $IdAdm;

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

    public function getIdDenuncia(): ?int
    {
        return $this->IdDenuncia;
    }

    public function setIdDenuncia(?int $IdDenuncia): self
    {
        $this->IdDenuncia = $IdDenuncia;

        return $this;
    }

    public static function fromArray(array $dados): self
    {
        $penalidade = new self();

        $id = $dados['IdPenalidade'] ?? $dados['idPenalidade'] ?? null;
        if ($id !== null && $id !== '') {
            $penalidade->setIdPenalidade((int) $id);
        }
        if (array_key_exists('Motivo', $dados) || array_key_exists('motivo', $dados)) {
            $penalidade->setMotivo(trim((string) ($dados['Motivo'] ?? $dados['motivo'] ?? '')));
        }
        if (array_key_exists('Tipo', $dados) || array_key_exists('tipo', $dados)) {
            $tipo = $dados['Tipo'] ?? $dados['tipo'] ?? null;
            $penalidade->setTipo($tipo !== null && $tipo !== '' ? (int) $tipo : null);
        }
        if (array_key_exists('Status', $dados) || array_key_exists('status', $dados)) {
            $penalidade->setStatus((string) ($dados['Status'] ?? $dados['status'] ?? 'APLICADA'));
        }
        if (array_key_exists('Data', $dados)) {
            $penalidade->setData($dados['Data']);
        }
        if (array_key_exists('IdAdm', $dados) || array_key_exists('idAdm', $dados)) {
            $idAdm = $dados['IdAdm'] ?? $dados['idAdm'] ?? null;
            $penalidade->setIdAdm($idAdm !== null && $idAdm !== '' ? (int) $idAdm : null);
        }
        if (array_key_exists('IdTrabalhador', $dados) || array_key_exists('idTrabalhador', $dados)) {
            $idTrab = $dados['IdTrabalhador'] ?? $dados['idTrabalhador'] ?? null;
            $penalidade->setIdTrabalhador($idTrab !== null && $idTrab !== '' ? (int) $idTrab : null);
        }
        if (array_key_exists('IdDenuncia', $dados) || array_key_exists('idDenuncia', $dados)) {
            $idDen = $dados['IdDenuncia'] ?? $dados['idDenuncia'] ?? null;
            $penalidade->setIdDenuncia($idDen !== null && $idDen !== '' && (int) $idDen > 0 ? (int) $idDen : null);
        }

        return $penalidade;
    }
}
