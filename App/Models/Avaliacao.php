<?php
namespace App\Models;

class Avaliacao
{
    // PARCEIRO: nota dada ao trabalhador do outro lado do acordo (compõe a reputação).
    // ESCAMBO: nota dada ao acordo/processo de troca em si (não tem avaliado).
    public const TIPO_PARCEIRO = 'PARCEIRO';
    public const TIPO_ESCAMBO  = 'ESCAMBO';

    protected ?int $IdAvaliacao = null;
    protected ?float $Nota;
    protected ?string $Data;
    protected ?string $Comentario;
    protected string $Tipo;
    protected ?int $IdServico;
    protected ?int $IdAcordo;
    protected ?int $IdAvaliador;
    protected ?int $IdAvaliado;

    public function __construct(
        ?float $Nota = null,
        ?string $Comentario = null,
        ?int $IdServico = null,
        ?int $IdAcordo = null,
        ?int $IdAvaliador = null,
        ?int $IdAvaliado = null,
        string $Tipo = self::TIPO_PARCEIRO,
        ?string $Data = null
    ) {
        $this->Nota        = $Nota;
        $this->Comentario  = $Comentario;
        $this->IdServico   = $IdServico;
        $this->IdAcordo    = $IdAcordo;
        $this->IdAvaliador = $IdAvaliador;
        $this->IdAvaliado  = $IdAvaliado;
        $this->Tipo        = $Tipo;
        $this->Data        = $Data;
    }

    public function getIdAvaliacao(): ?int
    {
        return $this->IdAvaliacao;
    }

    public function setIdAvaliacao(?int $IdAvaliacao): self
    {
        $this->IdAvaliacao = $IdAvaliacao;

        return $this;
    }

    public function getNota(): ?float
    {
        return $this->Nota;
    }

    public function setNota(?float $Nota): self
    {
        $this->Nota = $Nota;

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

    public function getComentario(): ?string
    {
        return $this->Comentario;
    }

    public function setComentario(?string $Comentario): self
    {
        $this->Comentario = $Comentario;

        return $this;
    }

    public function getTipo(): string
    {
        return $this->Tipo;
    }

    public function setTipo(string $Tipo): self
    {
        $this->Tipo = $Tipo;

        return $this;
    }

    public function getIdServico(): ?int
    {
        return $this->IdServico;
    }

    public function setIdServico(?int $IdServico): self
    {
        $this->IdServico = $IdServico;

        return $this;
    }

    public function getIdAcordo(): ?int
    {
        return $this->IdAcordo;
    }

    public function setIdAcordo(?int $IdAcordo): self
    {
        $this->IdAcordo = $IdAcordo;

        return $this;
    }

    public function getIdAvaliador(): ?int
    {
        return $this->IdAvaliador;
    }

    public function setIdAvaliador(?int $IdAvaliador): self
    {
        $this->IdAvaliador = $IdAvaliador;

        return $this;
    }

    public function getIdAvaliado(): ?int
    {
        return $this->IdAvaliado;
    }

    public function setIdAvaliado(?int $IdAvaliado): self
    {
        $this->IdAvaliado = $IdAvaliado;

        return $this;
    }

    public static function fromArray(array $dados): self
    {
        $comentario = trim((string) ($dados['Comentario'] ?? $dados['comentario'] ?? ''));

        $avaliacao = new self(
            isset($dados['Nota']) || isset($dados['nota']) ? (float) ($dados['Nota'] ?? $dados['nota']) : null,
            $comentario !== '' ? $comentario : null,
            isset($dados['IdServico']) || isset($dados['idServico']) ? (int) ($dados['IdServico'] ?? $dados['idServico']) : null,
            isset($dados['IdAcordo']) || isset($dados['idAcordo']) ? (int) ($dados['IdAcordo'] ?? $dados['idAcordo']) : null,
            isset($dados['IdAvaliador']) || isset($dados['idAvaliador']) ? (int) ($dados['IdAvaliador'] ?? $dados['idAvaliador']) : null,
            isset($dados['IdAvaliado']) || isset($dados['idAvaliado']) ? (int) ($dados['IdAvaliado'] ?? $dados['idAvaliado']) : null,
            (string) ($dados['Tipo'] ?? $dados['tipo'] ?? self::TIPO_PARCEIRO),
            $dados['Data'] ?? $dados['data'] ?? null
        );

        $idAvaliacao = $dados['IdAvaliacao'] ?? $dados['idAvaliacao'] ?? null;
        if ($idAvaliacao !== null && $idAvaliacao !== '') {
            $avaliacao->setIdAvaliacao((int) $idAvaliacao);
        }

        return $avaliacao;
    }
}
