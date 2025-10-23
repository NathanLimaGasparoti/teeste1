<!DOCTYPE html>
<?php
session_start();
include 'painel12/includes/conexao.php';

$erro = "";

// ====== LOGIN CLIENTE ======
if (isset($_POST['acao']) && $_POST['acao'] === 'login') {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    $sql = $pdo->prepare("SELECT * FROM clientes WHERE email = ?");
    $sql->execute([$email]);
    $cliente = $sql->fetch(PDO::FETCH_ASSOC);

    if ($cliente) {
        if (password_verify($senha, $cliente['senha'])) {
            $_SESSION['cliente_id'] = $cliente['id'];
            $_SESSION['cliente_nome'] = $cliente['nome'];
            $_SESSION['user_tipo'] = 'cliente';
            header("Location: index.php");
            exit;
        } else {
            $erro = "Senha incorreta.";
        }
    } else {
        $erro = "E-mail não encontrado.";
    }
}

// ====== CADASTRO CLIENTE ======
if (isset($_POST['acao']) && $_POST['acao'] === 'cadastro') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $senha = $_POST['senha'];
    $senha_confirma = $_POST['senha_confirma'] ?? '';

    if ($senha !== $senha_confirma) {
        $erro = "As senhas não coincidem.";
    } else {
        $check = $pdo->prepare("SELECT id FROM clientes WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $erro = "E-mail já cadastrado!";
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $sql = $pdo->prepare("INSERT INTO clientes (nome, email, telefone, senha) VALUES (?, ?, ?, ?)");
            if ($sql->execute([$nome, $email, $telefone, $senhaHash])) {
                $erro = "✅ Cadastro realizado com sucesso! Agora faça login.";
            } else {
                $erro = "Erro ao cadastrar cliente.";
            }
        }
    }
}
?>

<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login Clientes</title>
  <link rel="stylesheet" href="assets/login.css" />
  <script defer src="assets/login.js"></script>
</head>
<body>
  <div class="container">
    <div class="tabs">
      <div class="tab" data-tab="login">Login</div>
      <div class="tab" data-tab="cadastro">Cadastro</div>
      <div class="tab" data-tab="esqueceu">Esqueceu a Senha</div>
    </div>

    <!-- Login -->
    <form id="login" class="tab-content" method="post" novalidate>
      <input type="hidden" name="acao" value="login" />
      <label for="login-email">Email</label>
      <input type="email" id="login-email" name="email" placeholder="seu@email.com" required />
      <label for="login-password">Senha</label>
      <input type="password" id="login-password" name="senha" placeholder="Senha" required />
      <button type="submit">Entrar</button>
      <a href="index.php">Voltar ao site</a>
    </form>

    <!-- Mensagem de erro ou sucesso -->
    <?php if (!empty($erro)) : ?>
      <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <!-- Cadastro -->
    <form id="cadastro" class="tab-content" method="post" novalidate>
      <input type="hidden" name="acao" value="cadastro" />
      
      <label for="nome">Nome</label>
      <input type="text" id="nome" name="nome" placeholder="Seu nome" required />
      
      <label for="cad-email">Email</label>
      <input type="email" id="cad-email" name="email" placeholder="seu@email.com" required />

      <label for="telefone">Telefone</label>
      <input type="tel" id="telefone" name="telefone" placeholder="(99) 99999-9999" required />

      <label for="cad-password">Senha</label>
      <input type="password" id="cad-password" name="senha" placeholder="Crie uma senha" required />

      <label for="cad-confirm">Confirmar Senha</label>
      <input type="password" id="cad-confirm" name="senha_confirma" placeholder="Repita a senha" required />

      <button type="submit">Cadastrar</button>
    </form>

    <!-- Esqueceu a senha -->
    <form id="esqueceu" class="tab-content">
      <label for="rec-email">Digite seu email</label>
      <input type="email" id="rec-email" placeholder="seu@email.com" required />
      <button type="submit">Recuperar Senha</button>
    </form>
  </div>
</body>
</html>
