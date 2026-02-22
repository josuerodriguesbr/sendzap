require_once __DIR__ . '/init.php';

// carregar config para pegar os metadados
$config = sz_ler_json('config.json');

$titulo = "Convite Especial";
$mensagem = $config['mensagem'] ?? 'Olá! Veja os detalhes abaixo.';
$imagem = $config['imagem'] ?? '';
$link_original = $config['link'] ?? '';

// Captura opcional de telefone ou ID para filtros futuros no projeto de Rifas
$tel_contato = $_GET['tel'] ?? '';

// Garantir URL absoluta para a imagem
if ($imagem && !filter_var($imagem, FILTER_VALIDATE_URL)) {
    $protocolo = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https://' : 'http://';
    $base_caminho = str_replace('api/card.php', '', $_SERVER['REQUEST_URI']);
    $imagem = $protocolo . $_SERVER['HTTP_HOST'] . $base_caminho . '../' . $imagem;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo); ?></title>
    
    <!-- Meta tags OpenGraph para o WhatsApp renderizar o Card -->
    <meta property="og:title" content="<?php echo htmlspecialchars($titulo); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars(mb_strimwidth($mensagem, 0, 150, "...")); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($imagem); ?>">
    <meta property="og:image:type" content="image/png">
    <meta property="og:type" content="website">
    
    <style>
        body { font-family: 'Outfit', sans-serif; display: flex; align-items: center; justify-content: center; height: 100vh; background: #0f172a; color: white; margin: 0; padding: 20px; }
        .card { background: #1e293b; padding: 30px; border-radius: 16px; text-align: center; max-width: 400px; box-shadow: 0 10px 25px rgba(0,0,0,0.5); border: 1px solid #334155; }
        img { max-width: 100%; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.3); }
        h1 { font-size: 1.5rem; margin-bottom: 15px; color: #818cf8; }
        p { color: #94a3b8; margin-bottom: 25px; line-height: 1.5; }
        .btn { background: #6366f1; color: white; text-decoration: none; padding: 12px 24px; border-radius: 8px; font-weight: bold; transition: background 0.2s; display: inline-block; }
        .btn:hover { background: #4f46e5; }
    </style>
</head>
<body>
    <div class="card">
        <?php if ($imagem): ?>
            <img src="<?php echo htmlspecialchars($imagem); ?>" alt="Imagem do Convite">
        <?php endif; ?>
        <h1><?php echo htmlspecialchars($titulo); ?></h1>
        <p><?php echo nl2br(htmlspecialchars($mensagem)); ?></p>
        <?php if ($link_original): ?>
            <a href="<?php echo htmlspecialchars($link_original); ?>" class="btn">Abrir Link Original</a>
        <?php endif; ?>
    </div>
</body>
</html>
