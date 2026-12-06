<?php
namespace App\Models;

class MatchClass
{
    protected ?int $IdMatch = null;
    protected ?string $Data = null;
    protected int $Status = 0;
    protected ?int $IdTrabalhadorUm = null;
    protected ?int $IdTrabalhadorDois = null;
    protected ?int $IdServicoOrigem = null;
    protected ?int $IdServicoDestino = null;
    protected ?string $Mensagem = null;

    public function getIdMatch(): ?int
    {
        return $this->IdMatch;
    }

    public function setIdMatch(?int $IdMatch): self
    {
        $this->IdMatch = $IdMatch;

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

    public function getStatus(): int
    {
        return $this->Status;
    }

    public function setStatus(int $Status): self
    {
        $this->Status = $Status;

        return $this;
    }

    public function getIdTrabalhadorUm(): ?int
    {
        return $this->IdTrabalhadorUm;
    }

    public function setIdTrabalhadorUm(?int $IdTrabalhadorUm): self
    {
        $this->IdTrabalhadorUm = $IdTrabalhadorUm;

        return $this;
    }

    public function getIdTrabalhadorDois(): ?int
    {
        return $this->IdTrabalhadorDois;
    }

    public function setIdTrabalhadorDois(?int $IdTrabalhadorDois): self
    {
        $this->IdTrabalhadorDois = $IdTrabalhadorDois;

        return $this;
    }

    public function getIdServicoOrigem(): ?int
    {
        return $this->IdServicoOrigem;
    }

    public function setIdServicoOrigem(?int $IdServicoOrigem): self
    {
        $this->IdServicoOrigem = $IdServicoOrigem;

        return $this;
    }

    public function getIdServicoDestino(): ?int
    {
        return $this->IdServicoDestino;
    }

    public function setIdServicoDestino(?int $IdServicoDestino): self
    {
        $this->IdServicoDestino = $IdServicoDestino;

        return $this;
    }

    public function getMensagem(): ?string
    {
        return $this->Mensagem;
    }

    public function setMensagem(?string $Mensagem): self
    {
        $this->Mensagem = $Mensagem;

        return $this;
    }

    public static function fromArray(array $dados): self
    {
        $match = new self();

        $idMatch = $dados['IdMatch'] ?? $dados['idMatch'] ?? null;
        if ($idMatch !== null && $idMatch !== '') {
            $match->setIdMatch((int) $idMatch);
        }

        if (array_key_exists('Data', $dados) || array_key_exists('data', $dados)) {
            $match->setData($dados['Data'] ?? $dados['data'] ?? null);
        }
        if (array_key_exists('Status', $dados) || array_key_exists('status', $dados)) {
            $match->setStatus((int) ($dados['Status'] ?? $dados['status'] ?? 0));
        }
        if (array_key_exists('IdTrabalhadorUm', $dados) || array_key_exists('idTrabalhadorUm', $dados)) {
            $idUm = $dados['IdTrabalhadorUm'] ?? $dados['idTrabalhadorUm'] ?? null;
            $match->setIdTrabalhadorUm($idUm !== null && $idUm !== '' ? (int) $idUm : null);
        }
        if (array_key_exists('IdTrabalhadorDois', $dados) || array_key_exists('idTrabalhadorDois', $dados) || array_key_exists('idTrabalhadorDestino', $dados)) {
            $idDois = $dados['IdTrabalhadorDois'] ?? $dados['idTrabalhadorDois'] ?? $dados['idTrabalhadorDestino'] ?? null;
            $match->setIdTrabalhadorDois($idDois !== null && $idDois !== '' ? (int) $idDois : null);
        }
        if (array_key_exists('IdServicoOrigem', $dados) || array_key_exists('idServicoOrigem', $dados)) {
            $idOrigem = $dados['IdServicoOrigem'] ?? $dados['idServicoOrigem'] ?? null;
            $match->setIdServicoOrigem($idOrigem !== null && $idOrigem !== '' && (int) $idOrigem > 0 ? (int) $idOrigem : null);
        }
        if (array_key_exists('IdServicoDestino', $dados) || array_key_exists('idServicoDestino', $dados)) {
            $idDestino = $dados['IdServicoDestino'] ?? $dados['idServicoDestino'] ?? null;
            $match->setIdServicoDestino($idDestino !== null && $idDestino !== '' && (int) $idDestino > 0 ? (int) $idDestino : null);
        }
        if (array_key_exists('Mensagem', $dados) || array_key_exists('mensagem', $dados)) {
            $msg = $dados['Mensagem'] ?? $dados['mensagem'] ?? '';
            $match->setMensagem(is_string($msg) ? trim($msg) : null);
        }

        return $match;
    }

    public function toArray(): array
    {
        return [
            'IdMatch'          => $this->IdMatch,
            'Data'             => $this->Data,
            'Status'           => $this->Status,
            'IdTrabalhadorUm'  => $this->IdTrabalhadorUm,
            'IdTrabalhadorDois'=> $this->IdTrabalhadorDois,
            'IdServicoOrigem'  => $this->IdServicoOrigem,
            'IdServicoDestino' => $this->IdServicoDestino,
            'Mensagem'         => $this->Mensagem,
        ];
    }
}
