<?php
namespace App\Models;

class Administrador
{
    protected ?int $IdAdm = null;
    protected ?string $Nome = null;
    protected ?string $CPF = null;
    protected ?string $Genero = null;
    protected ?string $Email = null;
    protected ?string $Senha = null;
    protected ?string $DataNascimento = null;
    protected ?string $FotoPerfil = null;
    protected ?string $Endereco = null;
    protected string $Ativo = 'ATIVO';
    protected ?string $DataExpiraStatus = null;

    public function getIdAdm(): ?int
    {
        return $this->IdAdm;
    }

    public function setIdAdm(?int $IdAdm): self
    {
        $this->IdAdm = $IdAdm;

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

    public function getCPF(): ?string
    {
        return $this->CPF;
    }

    public function setCPF(?string $CPF): self
    {
        $this->CPF = $CPF;

        return $this;
    }

    public function getGenero(): ?string
    {
        return $this->Genero;
    }

    public function setGenero(?string $Genero): self
    {
        $this->Genero = $Genero;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->Email;
    }

    public function setEmail(?string $Email): self
    {
        $this->Email = $Email;

        return $this;
    }

    public function getSenha(): ?string
    {
        return $this->Senha;
    }

    public function setSenha(?string $Senha): self
    {
        $this->Senha = $Senha;

        return $this;
    }

    public function getDataNascimento(): ?string
    {
        return $this->DataNascimento;
    }

    public function setDataNascimento(?string $DataNascimento): self
    {
        $this->DataNascimento = $DataNascimento;

        return $this;
    }

    public function getFotoPerfil(): ?string
    {
        return $this->FotoPerfil;
    }

    public function setFotoPerfil(?string $FotoPerfil): self
    {
        $this->FotoPerfil = $FotoPerfil;

        return $this;
    }

    public function getEndereco(): ?string
    {
        return $this->Endereco;
    }

    public function setEndereco(?string $Endereco): self
    {
        $this->Endereco = $Endereco;

        return $this;
    }

    public function getAtivo(): string
    {
        return $this->Ativo;
    }

    public function setAtivo(string $Ativo): self
    {
        $this->Ativo = $Ativo;

        return $this;
    }

    public function getDataExpiraStatus(): ?string
    {
        return $this->DataExpiraStatus;
    }

    public function setDataExpiraStatus(?string $DataExpiraStatus): self
    {
        $this->DataExpiraStatus = $DataExpiraStatus;

        return $this;
    }

    public static function fromArray(array $dados): self
    {
        $adm = new self();

        $idAdm = $dados['IdAdm'] ?? $dados['idAdm'] ?? $dados['idUsuario'] ?? null;
        if ($idAdm !== null && $idAdm !== '') {
            $adm->setIdAdm((int) $idAdm);
        }

        if (array_key_exists('Nome', $dados) || array_key_exists('nome', $dados)) {
            $adm->setNome(trim((string) ($dados['Nome'] ?? $dados['nome'] ?? '')));
        }
        if (array_key_exists('CPF', $dados) || array_key_exists('cpf', $dados)) {
            $adm->setCPF(trim((string) ($dados['CPF'] ?? $dados['cpf'] ?? '')));
        }
        if (array_key_exists('Genero', $dados) || array_key_exists('genero', $dados)) {
            $genero = $dados['Genero'] ?? $dados['genero'] ?? null;
            $adm->setGenero($genero !== '' ? $genero : null);
        }
        if (array_key_exists('Email', $dados) || array_key_exists('email', $dados)) {
            $adm->setEmail(trim((string) ($dados['Email'] ?? $dados['email'] ?? '')));
        }
        if (array_key_exists('Senha', $dados) || array_key_exists('senha', $dados)) {
            $adm->setSenha((string) ($dados['Senha'] ?? $dados['senha'] ?? ''));
        }
        if (array_key_exists('DataNascimento', $dados) || array_key_exists('dataNascimento', $dados)) {
            $dataNascimento = $dados['DataNascimento'] ?? $dados['dataNascimento'] ?? null;
            $adm->setDataNascimento($dataNascimento !== '' ? $dataNascimento : null);
        }
        if (array_key_exists('FotoPerfil', $dados) || array_key_exists('fotoPerfil', $dados)) {
            $adm->setFotoPerfil(trim((string) ($dados['FotoPerfil'] ?? $dados['fotoPerfil'] ?? '')));
        }
        if (array_key_exists('Endereco', $dados) || array_key_exists('endereco', $dados)) {
            $adm->setEndereco(trim((string) ($dados['Endereco'] ?? $dados['endereco'] ?? '')));
        }
        if (array_key_exists('Ativo', $dados) || array_key_exists('ativo', $dados)) {
            $adm->setAtivo((string) ($dados['Ativo'] ?? $dados['ativo'] ?? 'ATIVO'));
        }
        if (array_key_exists('DataExpiraStatus', $dados) || array_key_exists('dataExpiraStatus', $dados)) {
            $adm->setDataExpiraStatus($dados['DataExpiraStatus'] ?? $dados['dataExpiraStatus'] ?? null);
        }

        return $adm;
    }

    public function toArray(): array
    {
        return [
            'IdAdm'            => $this->IdAdm,
            'Nome'             => $this->Nome,
            'CPF'              => $this->CPF,
            'Genero'           => $this->Genero,
            'Email'            => $this->Email,
            'Senha'            => $this->Senha,
            'DataNascimento'   => $this->DataNascimento,
            'FotoPerfil'       => $this->FotoPerfil,
            'Endereco'         => $this->Endereco,
            'Ativo'            => $this->Ativo,
            'DataExpiraStatus' => $this->DataExpiraStatus,
        ];
    }
}
