<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header('Location: entrar.php');
    exit;
}

require_once __DIR__ . '/../includes/conexao.php';

$mensagem = '';
$erro = '';

try {
    $sql = "SELECT nome, email, telefone
            FROM usuarios
            WHERE id = :id";

    $consulta = $pdo->prepare($sql);
    $consulta->execute([
        ':id' => $_SESSION['usuario_id']
    ]);

    $usuario = $consulta->fetch();

    if (!$usuario) {
        session_destroy();
        header('Location: entrar.php');
        exit;
    }

} catch (PDOException $e) {
    error_log($e->getMessage());
    $erro = 'Não foi possível carregar seus dados.';
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Minha Conta - AmigoPet</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="inicio.php">AmigoPet</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="inicio.php">Início</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="pets.php">Pets</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="como-funciona.php">Como funciona</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="minha-conta.php">Minha conta</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="sair.php">Sair</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-5">

    <div class="text-center mb-4">
        <h1>Minha Conta</h1>
        <p>Confira suas informações cadastradas no AmigoPet.</p>
    </div>

    <?php if ($erro): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php elseif (isset($usuario)): ?>

        <div class="card mx-auto shadow-sm" style="max-width: 600px;">
            <div class="card-body p-4">

                <div class="text-center mb-4">
                    <div style="font-size: 55px;">🐾</div>
                    <h3>
                        Olá, <?= htmlspecialchars($usuario['nome']) ?>!
                    </h3>
                </div>

                <hr>

                <p>
                    <strong>Nome:</strong><br>
                    <?= htmlspecialchars($usuario['nome']) ?>
                </p>

                <p>
                    <strong>E-mail:</strong><br>
                    <?= htmlspecialchars($usuario['email']) ?>
                </p>

                <p>
                    <strong>Telefone:</strong><br>
                    <?= htmlspecialchars($usuario['telefone']) ?>
                </p>

                <hr>

                <div class="d-grid gap-2">
                    <a href="inicio.php" class="btn btn-primary">
                        Voltar ao início
                    </a>

                    <a href="sair.php" class="btn btn-outline-danger">
                        Sair da conta
                    </a>
                </div>

            </div>
        </div>

    <?php endif; ?>

</main>

<footer class="text-center py-4">
    <p>© 2026 AmigoPet - Todos os direitos reservados.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
