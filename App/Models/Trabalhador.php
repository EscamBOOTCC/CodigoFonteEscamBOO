<?php
namespace App\Models;

class Trabalhador
{
    protected ?int $IdTrabalhador = null;
    protected ?string $Nome = null;
    protected ?string $CPF = null;
    protected ?string $Genero = null;
    protected ?string $Email = null;
    protected ?string $Senha = null;
    protected ?string $DataNascimento = null;
    protected ?string $FotoPerfil = null;
    protected ?string $Endereco = null;
    protected bool $StatusAcordo = false;
    protected string $Ativo = 'ATIVO';
    protected ?string $DataExpiraStatus = null;
    protected ?int $IdProfissao = null;
    protected ?int $IdGrandeArea = null;
    protected ?string $Biografia = null;
    protected ?string $Telefone = null;
    protected ?string $Instagram = null;
    protected ?string $Twitter = null;

    public function getIdTrabalhador(): ?int
    {
        return $this->IdTrabalhador;
    }

    public function setIdTrabalhador(?int $IdTrabalhador): self
    {
        $this->IdTrabalhador = $IdTrabalhador;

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

    public function isStatusAcordo(): bool
    {
        return $this->StatusAcordo;
    }

    public function setStatusAcordo(bool $StatusAcordo): self
    {
        $this->StatusAcordo = $StatusAcordo;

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

    public function getIdProfissao(): ?int
    {
        return $this->IdProfissao;
    }

    public function setIdProfissao(?int $IdProfissao): self
    {
        $this->IdProfissao = $IdProfissao;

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

    public function getBiografia(): ?string
    {
        return $this->Biografia;
    }

    public function setBiografia(?string $Biografia): self
    {
        $this->Biografia = $Biografia;

        return $this;
    }

    public function getTelefone(): ?string
    {
        return $this->Telefone;
    }

    public function setTelefone(?string $Telefone): self
    {
        $this->Telefone = $Telefone;

        return $this;
    }

    public function getInstagram(): ?string
    {
        return $this->Instagram;
    }

    public function setInstagram(?string $Instagram): self
    {
        $this->Instagram = $Instagram;

        return $this;
    }

    public function getTwitter(): ?string
    {
        return $this->Twitter;
    }

    public function setTwitter(?string $Twitter): self
    {
        $this->Twitter = $Twitter;

        return $this;
    }

    public static function fromArray(array $dados): self
    {
        $trabalhador = new self();

        $id = $dados['IdTrabalhador'] ?? $dados['idTrabalhador'] ?? $dados['idUsuario'] ?? null;
        if ($id !== null && $id !== '') {
            $trabalhador->setIdTrabalhador((int) $id);
        }

        if (array_key_exists('Nome', $dados) || array_key_exists('nome', $dados)) {
            $trabalhador->setNome(trim((string) ($dados['Nome'] ?? $dados['nome'] ?? '')));
        }
        if (array_key_exists('CPF', $dados) || array_key_exists('cpf', $dados)) {
            $trabalhador->setCPF(trim((string) ($dados['CPF'] ?? $dados['cpf'] ?? '')));
        }
        if (array_key_exists('Genero', $dados) || array_key_exists('genero', $dados)) {
            $genero = $dados['Genero'] ?? $dados['genero'] ?? null;
            $trabalhador->setGenero($genero !== '' ? $genero : null);
        }
        if (array_key_exists('Email', $dados) || array_key_exists('email', $dados)) {
            $trabalhador->setEmail(trim((string) ($dados['Email'] ?? $dados['email'] ?? '')));
        }
        if (array_key_exists('Senha', $dados) || array_key_exists('senha', $dados)) {
            $trabalhador->setSenha((string) ($dados['Senha'] ?? $dados['senha'] ?? ''));
        }
        if (array_key_exists('DataNascimento', $dados) || array_key_exists('dataNascimento', $dados)) {
            $dataNascimento = $dados['DataNascimento'] ?? $dados['dataNascimento'] ?? null;
            $trabalhador->setDataNascimento($dataNascimento !== '' ? $dataNascimento : null);
        }
        if (array_key_exists('FotoPerfil', $dados) || array_key_exists('fotoPerfil', $dados)) {
            $trabalhador->setFotoPerfil(trim((string) ($dados['FotoPerfil'] ?? $dados['fotoPerfil'] ?? '')));
        }
        if (array_key_exists('Endereco', $dados) || array_key_exists('endereco', $dados)) {
            $trabalhador->setEndereco(trim((string) ($dados['Endereco'] ?? $dados['endereco'] ?? '')));
        }
        if (array_key_exists('StatusAcordo', $dados) || array_key_exists('statusAcordo', $dados)) {
            $trabalhador->setStatusAcordo((bool) ($dados['StatusAcordo'] ?? $dados['statusAcordo'] ?? false));
        }
        if (array_key_exists('Ativo', $dados) || array_key_exists('ativo', $dados)) {
            $trabalhador->setAtivo((string) ($dados['Ativo'] ?? $dados['ativo'] ?? 'ATIVO'));
        }
        if (array_key_exists('DataExpiraStatus', $dados) || array_key_exists('dataExpiraStatus', $dados)) {
            $trabalhador->setDataExpiraStatus($dados['DataExpiraStatus'] ?? $dados['dataExpiraStatus'] ?? null);
        }
        if (array_key_exists('IdProfissao', $dados) || array_key_exists('idProfissao', $dados)) {
            $idProfissao = $dados['IdProfissao'] ?? $dados['idProfissao'] ?? null;
            $trabalhador->setIdProfissao($idProfissao !== null && $idProfissao !== '' ? (int) $idProfissao : null);
        }
        if (array_key_exists('IdGrandeArea', $dados) || array_key_exists('idGrandeArea', $dados)) {
            $idGrandeArea = $dados['IdGrandeArea'] ?? $dados['idGrandeArea'] ?? null;
            $trabalhador->setIdGrandeArea($idGrandeArea !== null && $idGrandeArea !== '' ? (int) $idGrandeArea : null);
        }
        if (array_key_exists('Biografia', $dados) || array_key_exists('biografia', $dados)) {
            $trabalhador->setBiografia(trim((string) ($dados['Biografia'] ?? $dados['biografia'] ?? '')));
        }
        if (array_key_exists('Telefone', $dados) || array_key_exists('telefone', $dados)) {
            $trabalhador->setTelefone(trim((string) ($dados['Telefone'] ?? $dados['telefone'] ?? '')));
        }
        if (array_key_exists('Instagram', $dados) || array_key_exists('instagram', $dados)) {
            $trabalhador->setInstagram(trim((string) ($dados['Instagram'] ?? $dados['instagram'] ?? '')));
        }
        if (array_key_exists('Twitter', $dados) || array_key_exists('twitter', $dados)) {
            $trabalhador->setTwitter(trim((string) ($dados['Twitter'] ?? $dados['twitter'] ?? '')));
        }

        return $trabalhador;
    }

    public function toArray(): array
    {
        return [
            'IdTrabalhador'    => $this->IdTrabalhador,
            'Nome'             => $this->Nome,
            'CPF'              => $this->CPF,
            'Genero'           => $this->Genero,
            'Email'            => $this->Email,
            'Senha'            => $this->Senha,
            'DataNascimento'   => $this->DataNascimento,
            'FotoPerfil'       => $this->FotoPerfil,
            'Endereco'         => $this->Endereco,
            'StatusAcordo'     => $this->StatusAcordo,
            'Ativo'            => $this->Ativo,
            'DataExpiraStatus' => $this->DataExpiraStatus,
            'IdProfissao'      => $this->IdProfissao,
            'IdGrandeArea'     => $this->IdGrandeArea,
            'Biografia'        => $this->Biografia,
            'Telefone'         => $this->Telefone,
            'Instagram'        => $this->Instagram,
            'Twitter'          => $this->Twitter,
        ];
    }
}
