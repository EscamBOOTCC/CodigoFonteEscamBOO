<?php
namespace App\Models;

class GrandesAreas
{
    protected ?int $IdGrandeArea = null;
    protected ?string $Nome = null;

    public function getIdGrandeArea(): ?int
    {
        return $this->IdGrandeArea;
    }

    public function setIdGrandeArea(?int $IdGrandeArea): self
    {
        $this->IdGrandeArea = $IdGrandeArea;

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

    public static function fromArray(array $dados): self
    {
        $area = new self();

        $id = $dados['IdGrandeArea'] ?? $dados['idGrandeArea'] ?? $dados['id'] ?? null;
        if ($id !== null && $id !== '') {
            $area->setIdGrandeArea((int) $id);
        }
        if (array_key_exists('Nome', $dados) || array_key_exists('nome', $dados)) {
            $area->setNome(trim((string) ($dados['Nome'] ?? $dados['nome'] ?? '')));
        }

        return $area;
    }
}
