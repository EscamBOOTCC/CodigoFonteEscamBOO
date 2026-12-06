<?php

namespace App\Repositories;

use App\Database\ConnectionFactory;
use App\Models\Administrador;

class AdministradorRepository
{
    private $conn;

    public function __construct()
    {
        $this->conn = ConnectionFactory::getConnection();
    }

    public function findById(int $id): ?array
    {
        $sql = "SELECT
                    IdAdm,
                    Nome,
                    CPF,
                    Genero,
                    Email,
                    DataNascimento,
                    FotoPerfil,
                    Endereco,
                    Ativo
                FROM ADM
                WHERE IdAdm = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':id' => $id
        ]);

        $adm = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $adm ?: null;
    }

    public function findAll(): array
    {
        $sql = "SELECT
                    IdAdm,
                    Nome,
                    Email,
                    Genero,
                    FotoPerfil,
                    Ativo
                FROM ADM";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute();

        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT
                    IdAdm,
                    Nome,
                    CPF,
                    Genero,
                    Email,
                    Senha,
                    FotoPerfil,
                    Ativo,
                    DataExpiraStatus
                FROM ADM
                WHERE Email = :email";

        $stmt = $this->conn->prepare($sql);

        $stmt->execute([
            ':email' => $email
        ]);

        $adm = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $adm ?: null;
    }

    public function salvar(Administrador $adm)
    {
        $sql = "INSERT INTO ADM
                    (
                        Nome,
                        CPF,
                        Genero,
                        Email,
                        Senha,
                        DataNascimento,
                        FotoPerfil,
                        Endereco,
                        Ativo
                    )
                VALUES
                    (
                        :nome,
                        :cpf,
                        :genero,
                        :email,
                        :senha,
                        :dataNascimento,
                        :fotoPerfil,
                        :endereco,
                        :ativo
                    )";

        $stmt = $this->conn->prepare($sql);

        $sucesso = $stmt->execute([
            ':nome' => $adm->getNome(),
            ':cpf' => $adm->getCPF(),
            ':genero' => $adm->getGenero(),
            ':email' => $adm->getEmail(),
            ':senha' => password_hash(
                (string) $adm->getSenha(),
                PASSWORD_DEFAULT
            ),
            ':dataNascimento' => $adm->getDataNascimento(),
            ':fotoPerfil' => $adm->getFotoPerfil(),
            ':endereco' => $adm->getEndereco(),
            ':ativo' => $adm->getAtivo()
        ]);

        if ($sucesso) {
            return $this->conn->lastInsertId();
        }

        return false;
    }

    public function buscarStatusPorId(int $idAdm): ?string
{
    $sql = "SELECT Ativo FROM ADM WHERE IdAdm = :id LIMIT 1";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindValue(':id', $idAdm, \PDO::PARAM_INT);
    $stmt->execute();

    $resultado = $stmt->fetch(\PDO::FETCH_ASSOC);
    return $resultado ? $resultado['Ativo'] : null;
}

    public function atualizar(Administrador $adm)
    {
        $sql = "UPDATE ADM SET
                    Nome = :nome,
                    CPF = :cpf,
                    Genero = :genero,
                    Email = :email,
                    DataNascimento = :dataNascimento,
                    FotoPerfil = :fotoPerfil,
                    Endereco = :endereco
                WHERE IdAdm = :idAdm";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nome' => $adm->getNome(),
            ':cpf' => $adm->getCPF(),
            ':genero' => $adm->getGenero(),
            ':email' => $adm->getEmail(),
            ':dataNascimento' => $adm->getDataNascimento(),
            ':fotoPerfil' => $adm->getFotoPerfil(),
            ':endereco' => $adm->getEndereco(),
            ':idAdm' => $adm->getIdAdm()
        ]);
    }

    public function alterarStatus(int $idAdm, string $status, ?string $dataExpiraStatus = null): bool
    {
        $sql = "UPDATE ADM
                SET Ativo = :status,
                    DataExpiraStatus = :dataExpiraStatus
                WHERE IdAdm = :idAdm";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':status'           => $status,
            ':dataExpiraStatus' => $dataExpiraStatus,
            ':idAdm'            => $idAdm
        ]);
    }

}