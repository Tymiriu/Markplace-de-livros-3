<?php
$livros_destaque = [
    [
        "titulo" => "O Hobbit",
        "autor" => "J.R.R. Tolkien",
        "preco" => 49.90,
        "categoria" => "Fantasia",
        "img" => "img/hobbit.jpg",
        "badge" => "Mais Vendido"
    ],
    [
        "titulo" => "Harry Potter e a Pedra Filosofal",
        "autor" => "J.K. Rowling",
        "preco" => 59.90,
        "categoria" => "Fantasia",
        "img" => "img/hp.jpg",
        "badge" => "Favorito"
    ],
    [
        "titulo" => "Dom Casmurro",
        "autor" => "Machado de Assis",
        "preco" => 34.90,
        "categoria" => "Literatura Brasileira",
        "img" => "img/domcas.jpg",
        "badge" => "Clássico"
    ],
    [
        "titulo" => "1984",
        "autor" => "George Orwell",
        "preco" => 44.90,
        "categoria" => "Distopia",
        "img" => "img/1984.jpg",
        "badge" => "Essencial"
    ],
    [
        "titulo" => "Cem Anos de Solidão",
        "autor" => "Gabriel García Márquez",
        "preco" => 54.90,
        "categoria" => "Realismo Mágico",
        "img" => "img/solidao.jpg",
        "badge" => "Nobel"
    ],
    [
        "titulo" => "O Pequeno Príncipe",
        "autor" => "Antoine de Saint-Exupéry",
        "preco" => 29.90,
        "categoria" => "Ficção",
        "img" => "img/pp.jpg",
        "badge" => "Especial"
    ],
];

$categorias = ["Fantasia", "Romance", "Suspense", "Ficção Científica", "Literatura Brasileira", "Distopia", "Realismo Mágico"];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LivroGenius — Conhecimento ao seu alcance</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="header">
    <div class="container header__inner">
        <a href="index.php" class="logo">
            <div class="logo__icon" aria-hidden="true">
                <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
                    <rect width="36" height="36" rx="8" fill="#C8964A"/>
                    <rect x="8" y="9" width="20" height="3" rx="1.5" fill="#FFF8EE"/>
                    <rect x="8" y="14" width="20" height="3" rx="1.5" fill="#FFF8EE" opacity="0.7"/>
                    <rect x="8" y="19" width="14" height="3" rx="1.5" fill="#FFF8EE" opacity="0.5"/>
                    <rect x="6" y="7" width="3" height="22" rx="1.5" fill="#1A2742"/>
                </svg>
            </div>
            <span class="logo__name">LivroGenius</span>
        </a>

        <nav class="nav" aria-label="Navegação principal">
            <a href="#" class="nav__link">Início</a>
            <a href="#livros" class="nav__link">Livros</a>
            <a href="#categorias" class="nav__link">Categorias</a>
            <a href="#" class="nav__link">Promoções</a>
            <a href="#contato" class="nav__link">Contato</a>
        </nav>

        <div class="header__actions">
            <button class="btn-icon" aria-label="Buscar">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            </button>
            <button class="btn-icon" aria-label="Favoritos">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            </button>
            <button class="btn-cart" aria-label="Carrinho de compras">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                <span class="btn-cart__badge">0</span>
            </button>
        </div>
    </div>
</header>

<!-- ===== HERO ===== -->
<section class="hero">
    <div class="container hero__inner">
        <div class="hero__text">
            <span class="hero__eyebrow">Bem-vindo à LivroGenius</span>
            <h1 class="hero__title">Conhecimento ao<br><em>seu alcance</em></h1>
            <p class="hero__sub">Descubra mundos inteiros em cada página. Fantasia, romance, suspense e muito mais — com entrega rápida para todo o Brasil.</p>
            <div class="hero__cta">
                <a href="#livros" class="btn btn--primary">Explorar Catálogo</a>
                <a href="#categorias" class="btn btn--ghost">Ver Categorias</a>
            </div>
            <div class="hero__stats">
                <div class="stat">
                    <span class="stat__num">+12.000</span>
                    <span class="stat__label">Títulos</span>
                </div>
                <div class="stat__divider"></div>
                <div class="stat">
                    <span class="stat__num">48h</span>
                    <span class="stat__label">Entrega</span>
                </div>
                <div class="stat__divider"></div>
                <div class="stat">
                    <span class="stat__num">98%</span>
                    <span class="stat__label">Satisfação</span>
                </div>
            </div>
        </div>
        <div class="hero__visual" aria-hidden="true">
            <div class="hero__book-stack">
                <div class="book-card book-card--back">
                    <div class="book-card__spine"></div>
                </div>
                <div class="book-card book-card--mid">
                    <div class="book-card__spine"></div>
                </div>
                <div class="book-card book-card--front">
                    <div class="book-card__inner">
                        <div class="book-cover-art">
                            <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
                                <circle cx="40" cy="40" r="30" fill="#C8964A" opacity="0.2"/>
                                <path d="M20 55 Q40 20 60 55" stroke="#C8964A" stroke-width="2" fill="none"/>
                                <circle cx="40" cy="30" r="8" fill="#C8964A" opacity="0.5"/>
                            </svg>
                        </div>
                        <p class="book-card__title">O Hobbit</p>
                        <p class="book-card__author">J.R.R. Tolkien</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== CATEGORIAS ===== -->
<section class="section" id="categorias">
    <div class="container">
        <div class="section__head">
            <h2 class="section__title">Navegue por Categoria</h2>
            <a href="#" class="section__link">Ver todas →</a>
        </div>
        <div class="categorias-grid">
            <?php foreach ($categorias as $cat): ?>
            <a href="#" class="categoria-pill"><?= htmlspecialchars($cat) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== LIVROS EM DESTAQUE ===== -->
<section class="section section--alt" id="livros">
    <div class="container">
        <div class="section__head">
            <h2 class="section__title">Livros em Destaque</h2>
            <a href="#" class="section__link">Ver todos →</a>
        </div>
        <div class="livros-grid">
            <?php foreach ($livros_destaque as $livro): ?>
            <article class="livro-card">
                <div class="livro-card__img-wrap">
                    <div class="livro-card__img-placeholder" role="img" aria-label="Capa: <?= htmlspecialchars($livro['titulo']) ?>">
                        <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                            <rect x="6" y="4" width="36" height="40" rx="3" fill="#C8964A" opacity="0.15"/>
                            <rect x="6" y="4" width="4" height="40" rx="2" fill="#C8964A" opacity="0.4"/>
                            <rect x="14" y="12" width="20" height="2" rx="1" fill="#1A2742" opacity="0.3"/>
                            <rect x="14" y="17" width="15" height="2" rx="1" fill="#1A2742" opacity="0.2"/>
                            <rect x="14" y="22" width="18" height="2" rx="1" fill="#1A2742" opacity="0.2"/>
                        </svg>
                    </div>
                    <span class="livro-card__badge"><?= htmlspecialchars($livro['badge']) ?></span>
                </div>
                <div class="livro-card__body">
                    <span class="livro-card__cat"><?= htmlspecialchars($livro['categoria']) ?></span>
                    <h3 class="livro-card__title"><?= htmlspecialchars($livro['titulo']) ?></h3>
                    <p class="livro-card__author"><?= htmlspecialchars($livro['autor']) ?></p>
                    <div class="livro-card__footer">
                        <span class="livro-card__preco">R$ <?= number_format($livro['preco'], 2, ',', '.') ?></span>
                        <button class="btn btn--sm btn--primary">Comprar</button>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== BANNER PROMO ===== -->
<section class="promo-banner">
    <div class="container promo-banner__inner">
        <div class="promo-banner__text">
            <span class="promo-banner__eyebrow">Oferta Especial</span>
            <h2 class="promo-banner__title">Frete grátis em pedidos acima de R$ 99</h2>
            <p class="promo-banner__sub">Use o cupom <strong>LEITURA10</strong> e ganhe 10% de desconto na sua primeira compra.</p>
            <a href="#" class="btn btn--light">Aproveitar Agora</a>
        </div>
        <div class="promo-banner__deco" aria-hidden="true">
            <svg width="200" height="200" viewBox="0 0 200 200" fill="none">
                <circle cx="100" cy="100" r="80" fill="white" opacity="0.05"/>
                <circle cx="100" cy="100" r="55" fill="white" opacity="0.05"/>
                <circle cx="100" cy="100" r="30" fill="white" opacity="0.08"/>
                <path d="M60 130 L80 70 L100 110 L120 80 L140 130" stroke="white" stroke-width="2" opacity="0.3" fill="none"/>
            </svg>
        </div>
    </div>
</section>

<!-- ===== POR QUE ESCOLHER ===== -->
<section class="section">
    <div class="container">
        <h2 class="section__title section__title--center">Por que a LivroGenius?</h2>
        <div class="features-grid">
            <div class="feature">
                <div class="feature__icon">
                    <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/><path d="M12 8v8M8 12h8"/></svg>
                </div>
                <h3 class="feature__title">+12.000 Títulos</h3>
                <p class="feature__desc">Catálogo amplo com os maiores clássicos e lançamentos do mercado editorial.</p>
            </div>
            <div class="feature">
                <div class="feature__icon">
                    <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </div>
                <h3 class="feature__title">Entrega Rápida</h3>
                <p class="feature__desc">Receba em até 48 horas para as principais capitais do Brasil.</p>
            </div>
            <div class="feature">
                <div class="feature__icon">
                    <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3 class="feature__title">Compra Segura</h3>
                <p class="feature__desc">Pagamento criptografado e proteção total dos seus dados pessoais.</p>
            </div>
            <div class="feature">
                <div class="feature__icon">
                    <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                </div>
                <h3 class="feature__title">Suporte Humano</h3>
                <p class="feature__desc">Atendimento real via chat, e-mail ou WhatsApp de segunda a sábado.</p>
            </div>
        </div>
    </div>
</section>

<!-- ===== RODAPÉ ===== -->
<footer class="footer" id="contato">
    <div class="container footer__inner">
        <div class="footer__brand">
            <a href="index.php" class="logo logo--light">
                <div class="logo__icon" aria-hidden="true">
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
            <p class="footer__tagline">Conhecimento ao alcance de todos.</p>
        </div>
        <div class="footer__cols">
            <div class="footer__col">
                <h4 class="footer__col-title">Loja</h4>
                <a href="#" class="footer__link">Todos os Livros</a>
                <a href="#" class="footer__link">Categorias</a>
                <a href="#" class="footer__link">Promoções</a>
                <a href="#" class="footer__link">Lançamentos</a>
            </div>
            <div class="footer__col">
                <h4 class="footer__col-title">Conta</h4>
                <a href="php/login.php" class="footer__link">Entrar</a>
                <a href="php/cadastro.php" class="footer__link">Cadastrar</a>
                <a href="#" class="footer__link">Meus Pedidos</a>
                <a href="#" class="footer__link">Favoritos</a>
            </div>
            <div class="footer__col">
                <h4 class="footer__col-title">Contato</h4>
                <p class="footer__contact">contato@livrogenius.com.br</p>
                <p class="footer__contact">(41) 99999-0000</p>
                <p class="footer__contact">Curitiba, PR — Brasil</p>
            </div>
        </div>
    </div>
    <div class="footer__bottom">
        <div class="container">
            <p>&copy; <?= date('Y') ?> LivroGenius. Todos os direitos reservados.</p>
        </div>
    </div>
</footer>

</body>
</html>
