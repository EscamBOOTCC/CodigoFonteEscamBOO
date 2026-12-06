<?php
namespace App\Models;

class Acordo
{
    protected ?int $IdAcordo = null;
    protected ?int $IdMatch = null;
    protected int $Status = 0;
    protected bool $ConfirmacaoTrabalhadorUm = false;
    protected bool $ConfirmacaoTrabalhadorDois = false;
    protected ?string $DataCriacao = null;
    protected ?string $DataConclusao = null;
    protected ?string $JustificativaCancelamento = null;

    public function getIdAcordo(): ?int
    {
        return $this->IdAcordo;
    }

    public function setIdAcordo(?int $IdAcordo): self
    {
        $this->IdAcordo = $IdAcordo;

        return $this;
    }

    public function getIdMatch(): ?int
    {
        return $this->IdMatch;
    }

    public function setIdMatch(?int $IdMatch): self
    {
        $this->IdMatch = $IdMatch;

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

    public function isConfirmacaoTrabalhadorUm(): bool
    {
        return $this->ConfirmacaoTrabalhadorUm;
    }

    public function setConfirmacaoTrabalhadorUm(bool $ConfirmacaoTrabalhadorUm): self
    {
        $this->ConfirmacaoTrabalhadorUm = $ConfirmacaoTrabalhadorUm;

        return $this;
    }

    public function isConfirmacaoTrabalhadorDois(): bool
    {
        return $this->ConfirmacaoTrabalhadorDois;
    }

    public function setConfirmacaoTrabalhadorDois(bool $ConfirmacaoTrabalhadorDois): self
    {
        $this->ConfirmacaoTrabalhadorDois = $ConfirmacaoTrabalhadorDois;

        return $this;
    }

    public function getDataCriacao(): ?string
    {
        return $this->DataCriacao;
    }

    public function setDataCriacao(?string $DataCriacao): self
    {
        $this->DataCriacao = $DataCriacao;

        return $this;
    }

    public function getDataConclusao(): ?string
    {
        return $this->DataConclusao;
    }

    public function setDataConclusao(?string $DataConclusao): self
    {
        $this->DataConclusao = $DataConclusao;

        return $this;
    }

    public function getJustificativaCancelamento(): ?string
    {
        return $this->JustificativaCancelamento;
    }

    public function setJustificativaCancelamento(?string $JustificativaCancelamento): self
    {
        $this->JustificativaCancelamento = $JustificativaCancelamento;

        return $this;
    }

    public static function fromArray(array $dados): self
    {
        $acordo = new self();

        $idAcordo = $dados['IdAcordo'] ?? $dados['idAcordo'] ?? $dados['id'] ?? null;
        if ($idAcordo !== null && $idAcordo !== '') {
            $acordo->setIdAcordo((int) $idAcordo);
        }
        if (array_key_exists('IdMatch', $dados) || array_key_exists('idMatch', $dados)) {
            $idMatch = $dados['IdMatch'] ?? $dados['idMatch'] ?? null;
            $acordo->setIdMatch($idMatch !== null && $idMatch !== '' ? (int) $idMatch : null);
        }
        if (array_key_exists('Status', $dados) || array_key_exists('status', $dados)) {
            $acordo->setStatus((int) ($dados['Status'] ?? $dados['status'] ?? 0));
        }
        if (array_key_exists('ConfirmacaoTrabalhadorUm', $dados)) {
            $acordo->setConfirmacaoTrabalhadorUm((bool) $dados['ConfirmacaoTrabalhadorUm']);
        }
        if (array_key_exists('ConfirmacaoTrabalhadorDois', $dados)) {
            $acordo->setConfirmacaoTrabalhadorDois((bool) $dados['ConfirmacaoTrabalhadorDois']);
        }
        if (array_key_exists('DataCriacao', $dados)) {
            $acordo->setDataCriacao($dados['DataCriacao']);
        }
        if (array_key_exists('DataConclusao', $dados)) {
            $acordo->setDataConclusao($dados['DataConclusao']);
        }
        if (array_key_exists('JustificativaCancelamento', $dados) || array_key_exists('justificativa', $dados)) {
            $just = trim((string) ($dados['JustificativaCancelamento'] ?? $dados['justificativa'] ?? ''));
            $acordo->setJustificativaCancelamento($just !== '' ? $just : null);
        }

        return $acordo;
    }
}
