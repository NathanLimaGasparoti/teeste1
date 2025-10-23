<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CARRINHO</title>
    <link rel="stylesheet" href="assets/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
   <header class="navbar" id="inicio">
    <div class="topo-preto">
        <div class="logo">
            <img src="imagens/ssaraiva.png" alt="Logo" />
            <span><strong>Editora</strong><br />Arame Farpado</span>
        </div>

        <div class="login-carrinho-container">
            <div class="login-area">
                <i class="fas fa-user"></i>
                <div class="login-texto">
                    <?php if (isset($_SESSION['cliente_nome'])): ?>
                        <span class="usuario" style="color: red;">Aramado,</span><br>
                        <strong><?= htmlspecialchars($_SESSION['cliente_nome']) ?></strong><br>
                        <a href="logout_cliente.php" style="color: white; text-decoration: none;">Sair</a>
                    <?php else: ?>
                        <span class="usuario">Arame farpado 💀</span><br>
                        <a href="login2.php#login">Entre</a> ou <a href="login2.php#cadastro"><strong>cadastre-se</strong></a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Carrinho movido para cá -->
            <div class="carrinho-topo">
                <a href="carrinho.php">
                    <i class="fas fa-shopping-cart"></i>
                    <?php
                    $quantidadeCarrinho = 0;
                    if (isset($_SESSION['cliente_id'])) {
                        include_once 'painel12/includes/conexao.php';
                        $stmt = $pdo->prepare("SELECT SUM(quantidade) FROM carrinho_itens WHERE cliente_id = ?");
                        $stmt->execute([$_SESSION['cliente_id']]);
                        $quantidadeCarrinho = (int) $stmt->fetchColumn();
                    }
                    ?>
                    <span class="carrinho-contador"><?= $quantidadeCarrinho ?></span>
                </a>
            </div>
        </div>
    </div>

    <div class="menu-vermelho">
        <button class="hamburguer" id="btnMenu">
            <i class="fas fa-bars"></i>
        </button>

        <nav>
            <ul>
                <li><a href="#inicio">Início</a></li>
                <li><a href="#catalogo">Loja</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="#">Antologias</a></li>
                <li><a href="#">Manifesto incógnito</a></li>
                <li><a href="#">Serviços</a></li>
            </ul>
        </nav>

        <div class="busca">
            <input type="text" placeholder="Buscar..." />
            <i class="fas fa-search lupa"></i>
        </div>
    </div>
</header>








<footer class="rodape">
  <div class="container-rodape">

    <div class="coluna-rodape">
      <h2 class="logoRoda">ARAME FARPADO</h2>
      <p>Inspire-se com as melhores histórias. Conheça nosso catálogo e mergulhe na leitura!</p>
    </div>

    <div class="coluna-rodape">
      <h3>Links</h3>
      <ul>
        <li><a href="#inicio">Inicio</a></li>
        <li><a href="#catalogo">Loja</a></li>
        <li><a href="#contato">Blog</a></li>
        <li><a href="#novidades">Antologias</a></li>
        <li><a href="#novidades">Manifesto</a></li>
        <li><a href="#novidades">Serviços</a></li>
      </ul>
    </div>

    <div class="coluna-rodape">
      <h3>Contato</h3>
      <p>Email: contato@ArameFarpado.com</p>
      <p>WhatsApp: (11) 99999-9999</p>
    </div>

    <div class="coluna-rodape">
      <h3>Siga-nos</h3>
      <div class="redes-sociais">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-x-twitter"></i></a>
      </div>
    </div>

  </div>

  <div class="copy">
    <p>&copy; 2025 Arame Farpado. Todos os direitos reservados.</p>
  </div>
</footer>











<script>
     //parte hamburguer
const btnMenu = document.getElementById('btnMenu');
const navMenu = document.querySelector('.menu-vermelho nav');

btnMenu.addEventListener('click', () => {
  navMenu.classList.toggle('ativo');
  btnMenu.classList.toggle('ativo');

  // troca o ícone do Font Awesome
  const icon = btnMenu.querySelector('i');
  icon.classList.toggle('fa-bars');
  icon.classList.toggle('fa-times');
});
</script>
</body>

</html>