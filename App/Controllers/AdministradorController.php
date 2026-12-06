<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\ImagemUploader;
use App\Helpers\Validador;
use App\Models\Administrador;
use App\Models\Penalidade;
use App\Models\Trabalhador;
use App\Services\AdministradorService;
use App\Services\AcordoService;
use App\Services\TrabalhadorService;
use App\Services\DenunciaService;
use App\Services\PenalidadeService;
use PDOException;
use RuntimeException;
use Throwable;

class AdministradorController extends Controller
{
    private $administradorService;
    private $trabalhadorService;
    private $acordoService;
    private $denunciaService;
    private $penalidadeService;
    private ImagemUploader $imagemUploader;

    public function __construct()
    {
        $this->administradorService = new AdministradorService();
        $this->trabalhadorService    = new TrabalhadorService();
        $this->acordoService         = new AcordoService();
        $this->denunciaService       = new DenunciaService();
        $this->penalidadeService     = new PenalidadeService();
        $this->imagemUploader        = new ImagemUploader();
    }

    public function dashboard()
    {
        $this->autenticacaoRequired();
        $this->adminRequired();

        $totalUsuarios             = count($this->trabalhadorService->listarTodos());
        $totalAdministradores      = count($this->administradorService->listarTodos());
        $totalAcordosAtivos        = $this->acordoService->contarAtivos();
        $totalAcordosCancelados    = $this->acordoService->contarCancelados();
        $totalDenunciasPendentes   = $this->denunciaService->contarPendentes();

        return $this->view('ADM/DashboardAdm', [
            'totalUsuarios'           => $totalUsuarios,
            'totalAdministradores'    => $totalAdministradores,
            'totalAcordosAtivos'      => $totalAcordosAtivos,
            'totalAcordosCancelados'  => $totalAcordosCancelados,
            'totalDenunciasPendentes' => $totalDenunciasPendentes,
        ]);
    }

    public function listarAcordosCancelados()
    {
        $this->autenticacaoRequired();
        $this->adminRequired();

        return $this->view('ADM/acordosCancelados', [
            'acordos' => $this->acordoService->listarCanceladosParaAdmin(),
        ]);
    }

    public function cadastrarAdm()
    {
        $this->autenticacaoRequired();
        $this->adminRequired();

        return $this->view('ADM/cadastrarADM');
    }

    public function salvarAdm()
    {
        $this->autenticacaoRequired();
        $this->adminRequired();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect(URL_BASE . '/usuarios');
        }

        $adm = Administrador::fromArray($_POST);

        $confirmarSenha = $_POST['confirmarSenha'] ?? '';
        $arquivoFotoPerfil = $_FILES['arquivoFotoPerfil'] ?? null;
        $temUploadFotoPerfil = $arquivoFotoPerfil !== null
            && (int) ($arquivoFotoPerfil['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

        $fotoEnviada = null;
        try {
            $fotoEnviada = $this->imagemUploader->armazenar($arquivoFotoPerfil, 'perfis');
            if ($fotoEnviada !== null) {
                $adm->setFotoPerfil($fotoEnviada);
            }
        } catch (RuntimeException $erro) {
            return $this->view('ADM/cadastrarADM', [
                'erros' => ['fotoPerfil' => $erro->getMessage()],
                'usuario' => $adm->toArray(),
            ]);
        }

        $validador = new Validador();

        $validador
            ->obrigatorio('nome', $adm->getNome())
            ->obrigatorio('cpf', $adm->getCPF())
            ->cpf('cpf', (string) $adm->getCPF())
            ->obrigatorio('email', $adm->getEmail())
            ->email('email', (string) $adm->getEmail())
            ->obrigatorio('senha', $adm->getSenha())
            ->minLength('senha', (string) $adm->getSenha(), 6)
            ->senhaForte('senha', (string) $adm->getSenha())
            ->obrigatorio('confirmarSenha', $confirmarSenha, 'A confirmação de senha é obrigatória')
            ->confirmarSenha('confirmarSenha', (string) $adm->getSenha(), $confirmarSenha, 'As senhas não coincidem')
            ->obrigatorio('dataNascimento', $adm->getDataNascimento())
            ->idadeMinima(
                'dataNascimento',
                $adm->getDataNascimento(),
                18,
                'Não aceitamos menores de 18 anos'
            )
            ->maxLength('endereco', (string) $adm->getEndereco(), 255)
            ->obrigatorio('endereco', $adm->getEndereco())
            ->obrigatorio('genero', $adm->getGenero());

        if (! $temUploadFotoPerfil) {
            $fotoAtual = (string) ($adm->getFotoPerfil() ?? '');
            if ($fotoAtual !== '') {
                if (! $this->urlFotoPerfilValida($fotoAtual)) {
                    $validador->imagem(
                        'fotoPerfil',
                        $fotoAtual,
                        'Informe uma URL de imagem válida (HTTP ou HTTPS).'
                    );
                }
            } else {
                $adm->setFotoPerfil('https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=350&auto=format&fit=crop');
            }
        }

        if ($validador->temErros()) {
            return $this->view('ADM/cadastrarADM', [
                'erros'   => $validador->getErros(),
                'usuario' => $adm->toArray(),
            ]);
        }

        $fotoPerfil = (string) ($adm->getFotoPerfil() ?? '');
        if (! $temUploadFotoPerfil && $fotoPerfil !== ''
            && ! $this->urlFotoPerfilValida($fotoPerfil)) {
            return $this->view('ADM/cadastrarADM', [
                'erros' => ['fotoPerfil' => 'A URL da foto deve usar HTTP ou HTTPS.'],
                'usuario' => $adm->toArray(),
            ]);
        }

        try {
            $salvo = $this->administradorService->salvar($adm);
        } catch (PDOException $erro) {
            if ((string) ($erro->errorInfo[0] ?? $erro->getCode()) !== '23000'
                || (int) ($erro->errorInfo[1] ?? 0) !== 1062) {
                $this->imagemUploader->removerSeArmazenada($fotoEnviada, 'perfis');
                throw $erro;
            }

            return $this->view('ADM/cadastrarADM', [
                'erros' => ['cadastro' => 'Este CPF ou e-mail já está cadastrado.'],
                'usuario' => $adm->toArray(),
            ]);
        } catch (Throwable $erro) {
            $this->imagemUploader->removerSeArmazenada($fotoEnviada, 'perfis');
            throw $erro;
        }

        if (! $salvo) {
            return $this->view('ADM/cadastrarADM', [
                'erros' => ['cadastro' => 'Não foi possível cadastrar o administrador. Tente novamente.'],
                'usuario' => $adm->toArray(),
            ]);
        }

        return $this->redirect(URL_BASE . '/usuarios');
    }

    private function urlFotoPerfilValida(string $url): bool
    {
        $esquema = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return filter_var($url, FILTER_VALIDATE_URL) !== false
            && in_array($esquema, ['http', 'https'], true);
    }

    public function listarTodosUsuarios()
    {
        $this->autenticacaoRequired();
        $this->adminRequired();

        $trabalhadores   = $this->trabalhadorService->listarTodos();
        $administradores = $this->administradorService->listarTodos();

        $usuarios = [];

        foreach ($trabalhadores as $trabalhador) {
            $usuarios[] = [
                'IdUsuario'  => $trabalhador['IdTrabalhador'],
                'Nome'       => $trabalhador['Nome'],
                'Email'      => $trabalhador['Email'],
                'Genero'     => $trabalhador['Genero'],
                'FotoPerfil' => $trabalhador['FotoPerfil'],
                'Ativo'      => $trabalhador['Ativo'],
                'Tipo'       => 'trabalhador',
            ];
        }

        foreach ($administradores as $adm) {
            $usuarios[] = [
                'IdUsuario'  => $adm['IdAdm'],
                'Nome'       => $adm['Nome'],
                'Email'      => $adm['Email'],
                'Genero'     => $adm['Genero'],
                'FotoPerfil' => $adm['FotoPerfil'],
                'Ativo'      => $adm['Ativo'],
                'Tipo'       => 'adm',
            ];
        }

        return $this->view('Usuarios/listarTodos', [
            'usuarios' => $usuarios,
        ]);
    }

    public function editar()
    {
        $this->autenticacaoRequired();
        $this->adminRequired();

        $idUsuario = $_GET['idUsuario'] ?? null;
        $tipo      = $_GET['tipo'] ?? null;

        if (! $idUsuario || ! $tipo) {
            return $this->redirect(URL_BASE . '/usuarios');
        }

        $usuario = $tipo === 'adm'
            ? $this->administradorService->buscarPorId((int) $idUsuario)
            : $this->trabalhadorService->buscarPorId((int) $idUsuario);

        if (! $usuario) {
            return $this->redirect(URL_BASE . '/usuarios');
        }

        $usuario['IdUsuario'] = $tipo === 'adm' ? $usuario['IdAdm'] : $usuario['IdTrabalhador'];
        $usuario['Tipo']      = $tipo;

        return $this->view('Usuarios/editarUsuario', [
            'usuario' => $usuario,
        ]);
    }

    public function atualizar()
    {
        $this->autenticacaoRequired();
        $this->adminRequired();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect(URL_BASE . '/usuarios');
        }

        $tipo = $_POST['tipo'] ?? null;

        $usuario = $tipo === 'adm'
            ? Administrador::fromArray($_POST)
            : Trabalhador::fromArray($_POST);

        $validador = new Validador();

        $validador
            ->obrigatorio('nome', $usuario->getNome())
            ->obrigatorio('cpf', $usuario->getCPF())
            ->cpf('cpf', (string) $usuario->getCPF())
            ->obrigatorio('email', $usuario->getEmail())
            ->email('email', (string) $usuario->getEmail())
            ->obrigatorio('dataNascimento', $usuario->getDataNascimento())
            ->idadeMinima(
                'dataNascimento',
                $usuario->getDataNascimento(),
                18,
                'Não aceitamos menores de 18 anos'
            )
            ->maxLength('endereco', (string) $usuario->getEndereco(), 255)
            ->obrigatorio('endereco', $usuario->getEndereco())
            ->obrigatorio('genero', $usuario->getGenero())
            ->imagem('fotoPerfil', $usuario->getFotoPerfil());

        if ($validador->temErros()) {
            $usuarioDados = $usuario->toArray();
            $usuarioDados['IdUsuario'] = $_POST['idUsuario'] ?? null;
            $usuarioDados['Tipo']      = $tipo;

            return $this->view('Usuarios/editarUsuario', [
                'erros'   => $validador->getErros(),
                'usuario' => $usuarioDados,
            ]);
        }

        if ($usuario instanceof Administrador) {
            $this->administradorService->atualizar($usuario);
        } else {
            $this->trabalhadorService->atualizar($usuario);
        }

        return $this->redirect(URL_BASE . '/usuarios');
    }

    public function alterarStatus()
    {
        $this->autenticacaoRequired();
        $this->adminRequired();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect(URL_BASE . '/usuarios');
        }

        $idUsuario     = $_POST['idUsuario'] ?? null;
        $tipo          = $_POST['tipo'] ?? null;
        $status        = strtoupper(trim($_POST['ativo'] ?? ''));
        $diasSuspensao = !empty($_POST['diasSuspensao']) ? (int) $_POST['diasSuspensao'] : 7;
        $motivo        = trim($_POST['motivo'] ?? '');

        $statusValidos = ['ATIVO', 'INATIVO', 'SUSPENSO', 'BANIDO'];

        if (! $idUsuario || ! $tipo || ! in_array($status, $statusValidos, true)) {
            return $this->redirect(URL_BASE . '/usuarios');
        }

        $dataExpiraStatus = null;
        if ($status === 'SUSPENSO') {
            $dataExpiraStatus = date('Y-m-d H:i:s', strtotime("+{$diasSuspensao} days"));
        }

        if ($tipo === 'adm') {
            $this->administradorService->alterarStatus((int) $idUsuario, $status, $dataExpiraStatus);
        } else {
            $this->trabalhadorService->alterarStatus((int) $idUsuario, $status, $dataExpiraStatus);

            // Se for suspensão ou banimento e tiver motivo, registra penalidade
            if (in_array($status, ['SUSPENSO', 'BANIDO'], true) && !empty($motivo)) {
                $idAdm = (int) ($_SESSION['usuario_logado']['IdAdm'] ?? 0);
                $tipoPenalidade = $status === 'SUSPENSO'
                    ? PenalidadeService::TIPO_SUSPENSAO
                    : PenalidadeService::TIPO_BANIMENTO;

                $penalidade = (new Penalidade())
                    ->setIdAdm($idAdm)
                    ->setIdTrabalhador((int) $idUsuario)
                    ->setMotivo($motivo)
                    ->setTipo($tipoPenalidade);

                $this->penalidadeService->aplicarPenalidade(
                    $penalidade,
                    $diasSuspensao
                );
            }
        }

        $_SESSION['sucesso'] = 'Status do usuário atualizado com sucesso!';
        return $this->redirect(URL_BASE . '/usuarios');
    }

    public function listarDenuncias()
    {
        $this->autenticacaoRequired();
        $this->adminRequired();

        $statusFiltro = isset($_GET['status']) && $_GET['status'] !== '' ? (int) $_GET['status'] : null;
        $denuncias    = $this->denunciaService->listarDenuncias($statusFiltro);
        $penalidades  = $this->penalidadeService->listarTodas();

        $sucesso = $_SESSION['sucesso'] ?? null;
        $erro    = $_SESSION['erro'] ?? null;
        unset($_SESSION['sucesso'], $_SESSION['erro']);

        return $this->view('ADM/denuncias', [
            'denuncias'    => $denuncias,
            'penalidades'  => $penalidades,
            'statusFiltro' => $statusFiltro,
            'sucesso'      => $sucesso,
            'erro'         => $erro,
        ]);
    }

    public function avaliarDenuncia()
    {
        $this->autenticacaoRequired();
        $this->adminRequired();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->redirect(URL_BASE . '/adm/denuncias');
        }

        $idDenuncia = (int) ($_POST['idDenuncia'] ?? 0);
        $acao       = trim($_POST['acao'] ?? ''); // 'arquivar' ou 'penalizar'

        if ($idDenuncia <= 0) {
            $_SESSION['erro'] = 'Denúncia inválida.';
            return $this->redirect(URL_BASE . '/adm/denuncias');
        }

        if ($acao === 'arquivar') {
            $this->denunciaService->arquivarDenuncia($idDenuncia);
            $_SESSION['sucesso'] = 'Denúncia arquivada como improcedente.';
            return $this->redirect(URL_BASE . '/adm/denuncias');
        }

        return $this->redirect(URL_BASE . '/adm/denuncias');
    }


}
