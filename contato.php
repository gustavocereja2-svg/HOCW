<?php
include 'conexao.php';
$mensagem_status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = htmlspecialchars($_POST['nome']);
    $email = htmlspecialchars($_POST['email']);
    $telefone = htmlspecialchars($_POST['telefone']);
    $mensagem = htmlspecialchars($_POST['mensagem']);

    // Verifica se a conexão existe
    if ($conn) {
        $stmt = $conn->prepare("INSERT INTO contatos (nome, email, telefone, mensagem) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $nome, $email, $telefone, $mensagem);

        if ($stmt->execute()) {
            // Sucesso
            $mensagem_status = "<div style='padding:15px; background: linear-gradient(45deg, #0a5599, #843f99, #f012d1, #f01f5c, #f66e06); color:white; border-radius:8px; margin-bottom:20px; text-align:center; font-weight:bold; box-shadow: 0 4px 15px rgba(0,0,0,0.1);'>Mensagem enviada com sucesso!</div>";
        } else {
            // Erro SQL
            $mensagem_status = "<div style='padding:15px; background:#f01f5c; color:white; border-radius:8px; margin-bottom:20px; text-align:center; font-weight:bold;'>Erro ao enviar: " . $stmt->error . "</div>";
        }
        $stmt->close();
    } else {
        // Erro Conexão
        $mensagem_status = "<div style='padding:15px; background:#f01f5c; color:white; border-radius:8px; margin-bottom:20px; text-align:center;'>Erro: Falha na conexão com o banco de dados.</div>";
    }
}

if (isset($conn)) {
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato - Hoc Works</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    
    <!-- HEADER -->
    <header>
        <a href="index.html" class="logo-wrapper">
            <img src="img/logo-principal.svg" alt="Hoc Works" class="logo-img logo-principal">
            <img src="img/logo-negativo.svg" alt="Hoc Works" class="logo-img logo-negativo">
        </a>
        <div class="nav-container">
            <nav>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="empresa.html">A Empresa</a></li>
                    <li><a href="solucoes.html">Soluções</a></li>
                    <li><a href="contato.php">Contato</a></li>
                </ul>
            </nav>
            <button id="theme-toggle" class="theme-switch" aria-label="Alternar Tema"></button>
        </div>
    </header>

    <section class="reveal">
        <h1 style="text-align: center; margin-bottom: 3rem;" class="text-destaque">Vamos falar de futuro?</h1>
        
        <div class="contact-grid">
            <!-- Formulário -->
            <div>
                <?php echo $mensagem_status; ?>
                <form action="contato.php" method="POST">
                    <label for="nome">Nome Completo</label>
                    <input type="text" id="nome" name="nome" required placeholder="Digite seu nome">

                    <label for="email">E-mail Corporativo</label>
                    <input type="email" id="email" name="email" required placeholder="voce@empresa.com">

                    <label for="telefone">Telefone / WhatsApp</label>
                    <input type="tel" id="telefone" name="telefone" placeholder="(11) 99999-9999">

                    <label for="mensagem">Descreva seu desafio</label>
                    <textarea id="mensagem" name="mensagem" rows="5" required placeholder="Conte um pouco sobre o que sua empresa precisa..."></textarea>

                    <button type="submit" class="btn-primary" style="width: 100%;">ENVIAR MENSAGEM</button>
                </form>
            </div>

            <!-- Mapa e Dados -->
            <div>
                <!-- Container do Mapa com classe para o CSS agir -->
                <div class="map-container" style="margin-bottom: 2rem;">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3656.053703957866!2d-46.5966689!3d-23.6023985!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ce5b932822167d%3A0x6295551351119564!2sEstr.%20das%20L%C3%A1grimas%2C%202461%20-%20S%C3%A3o%20Jo%C3%A3o%20Cl%C3%ADmaco%2C%20S%C3%A3o%20Paulo%20-%20SP%2C%2004232-000!5e0!3m2!1spt-BR!2sbr!4v1700000000000!5m2!1spt-BR!2sbr" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                
                <h3 style="color: var(--roxo-senior);">Hoc Works Tower</h3>
                <p style="opacity: 0.9;">
                    Estrada das Lágrimas, 2461<br>
                    Bairro São João Clímaco, Heliópolis<br>
                    São Paulo - SP<br>
                    CEP 04232-000
                </p>
                <br>
                <h4 style="color: var(--azul-limpo);">Canais Diretos</h4>
                <p><strong>Comercial:</strong> contato@hocworks.com.br</p>
                <p><strong>Parcerias:</strong> partners@hocworks.com.br</p>
                <p><strong>Telefone:</strong> +55 (11) 99999-9999</p>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="social-links">
            <a href="https://instagram.com/hocworks" target="_blank" class="social-icon" aria-label="Siga-nos no Instagram">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                    <defs>
                        <linearGradient id="gradiente-instagram" x1="0%" y1="100%" x2="100%" y2="0%">
                            <stop offset="0%" style="stop-color:#f66e06;stop-opacity:1" />
                            <stop offset="50%" style="stop-color:#f01f5c;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#843f99;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                    <path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/>
                </svg>
            </a>
        </div>
        <p style="margin-top: 1rem; font-size: 0.9rem; opacity: 0.7;">
            &copy; 2025 Hoc Works. Construindo o amanhã do seu negócio, hoje.
        </p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>