<?php
session_start();
$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $erro = 'Preencha todos os campos.';
    } else {
        // Aqui você conectaria ao banco e validaria
        // Exemplo:
        // require_once '../php/db.php';
        // $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        // $stmt->execute([$email]);
        // $usuario = $stmt->fetch();
        // if ($usuario && password_verify($senha, $usuario['senha'])) {
        //     $_SESSION['usuario_id'] = $usuario['id'];
        //     header('Location: ../index.php');
        //     exit;
        // }
        $erro = 'E-mail ou senha inválidos.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar — LivroGenius</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { display: flex; flex-direction: column; min-height: 100vh; background: #F7F4EF; }
        .auth-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 24px;
        }
        .auth-card {
            background: white;
            border-radius: 16px;
            padding: 48px 40px;
            width: 100%;
            max-width: 420px;
            border: 1px solid rgba(26,39,66,0.08);
            box-shadow: 0 8px 40px rgba(26,39,66,0.06);
        }
        .auth-card__logo { margin-bottom: 32px; }
        .auth-card h1 { font-size: 1.6rem; margin-bottom: 6px; color: #1A2742; }
        .auth-card p { color: #6B7280; font-size: 0.9rem; margin-bottom: 32px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 600; color: #1A2742; margin-bottom: 8px; }
        .form-group input {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid rgba(26,39,66,0.15);
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            color: #1A2742;
            background: #FAFAFA;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }
        .form-group input:focus {
            border-color: #C8964A;
            box-shadow: 0 0 0 3px rgba(200,150,74,0.15);
            background: white;
        }
        .auth-btn { width: 100%; margin-top: 8px; padding: 14px; font-size: 1rem; border-radius: 8px; }
        .auth-footer { text-align: center; margin-top: 24px; font-size: 0.875rem; color: #6B7280; }
        .auth-footer a { color: #C8964A; font-weight: 600; }
        .alert { padding: 12px 16px; border-radius: 8px; font-size: 0.875rem; margin-bottom: 20px; }
        .alert--error { background: #FEF2F2; color: #991B1B; border: 1px solid #FCA5A5; }
    </style>
</head>
<body>
<header class="header">
    <div class="container header__inner">
        <a href="../index.php" class="logo">
            <div class="logo__icon">
                <svg width="30" height="30" viewBox="0 0 36 36" fill="none">
                    <rect width="36" height="36" rx="8" fill="#C8964A"/>
                    <rect x="8" y="9" width="20" height="3" rx="1.5" fill="#FFF8EE"/>
                    <rect x="8" y="14" width="20" height="3" rx="1.5" fill="#FFF8EE" opacity="0.7"/>
                    <rect x="8" y="19" width="14" height="3" rx="1.5" fill="#FFF8EE" opacity="0.5"/>
                    <rect x="6" y="7" width="3" height="22" rx="1.5" fill="#1A2742"/>
                </svg>
            </div>
            <span class="logo__name">LivroGenius</span>
        </a>
    </div>
</header>

<div class="auth-wrap">
    <div class="auth-card">
        <h1>Entrar</h1>
        <p>Acesse sua conta LivroGenius</p>

        <?php if ($erro): ?>
        <div class="alert alert--error"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" placeholder="seu@email.com" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn--primary auth-btn">Entrar</button>
        </form>
        <div class="auth-footer">
            Não tem conta? <a href="cadastro.php">Cadastre-se grátis</a>
        </div>
    </div>
</div>
</body>
</html>
