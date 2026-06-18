-- ============================================
--  LivroGenius — Banco de Dados
--  Importe este arquivo no phpMyAdmin
-- ============================================

CREATE DATABASE IF NOT EXISTS livrogenius
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE livrogenius;

-- ============================================
--  TABELA: categorias
-- ============================================
CREATE TABLE IF NOT EXISTS categorias (
    id    INT          NOT NULL AUTO_INCREMENT,
    nome  VARCHAR(100) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
--  TABELA: usuarios
-- ============================================
CREATE TABLE IF NOT EXISTS usuarios (
    id          INT          NOT NULL AUTO_INCREMENT,
    nome        VARCHAR(150) NOT NULL,
    email       VARCHAR(200) NOT NULL UNIQUE,
    senha       VARCHAR(255) NOT NULL,
    criado_em   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
--  TABELA: produtos
-- ============================================
CREATE TABLE IF NOT EXISTS produtos (
    id            INT             NOT NULL AUTO_INCREMENT,
    nome          VARCHAR(200)    NOT NULL,
    descricao     TEXT,
    preco         DECIMAL(10, 2)  NOT NULL,
    imagem        VARCHAR(255),
    categoria_id  INT,
    estoque       INT             NOT NULL DEFAULT 0,
    criado_em     DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT fk_produto_categoria
        FOREIGN KEY (categoria_id) REFERENCES categorias (id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
--  TABELA: pedidos
-- ============================================
CREATE TABLE IF NOT EXISTS pedidos (
    id            INT      NOT NULL AUTO_INCREMENT,
    usuario_id    INT      NOT NULL,
    data_pedido   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status        ENUM('pendente','pago','enviado','entregue','cancelado')
                           NOT NULL DEFAULT 'pendente',
    total         DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    PRIMARY KEY (id),
    CONSTRAINT fk_pedido_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
--  TABELA: itens_pedido  (relaciona pedidos ↔ produtos)
-- ============================================
CREATE TABLE IF NOT EXISTS itens_pedido (
    id          INT            NOT NULL AUTO_INCREMENT,
    pedido_id   INT            NOT NULL,
    produto_id  INT            NOT NULL,
    quantidade  INT            NOT NULL DEFAULT 1,
    preco_unit  DECIMAL(10,2)  NOT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_item_pedido
        FOREIGN KEY (pedido_id) REFERENCES pedidos (id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_item_produto
        FOREIGN KEY (produto_id) REFERENCES produtos (id)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
--  DADOS DE EXEMPLO
-- ============================================
INSERT INTO categorias (nome) VALUES
    ('Fantasia'),
    ('Romance'),
    ('Suspense'),
    ('Ficção Científica'),
    ('Literatura Brasileira'),
    ('Distopia'),
    ('Realismo Mágico');

INSERT INTO produtos (nome, descricao, preco, imagem, categoria_id, estoque) VALUES
    ('O Hobbit',                     'A aventura de Bilbo Bolseiro pela Terra-média.',            49.90, 'img/hobbit.jpg',   1, 50),
    ('Harry Potter e a Pedra Filosofal', 'O início da saga do bruxo mais famoso do mundo.',       59.90, 'img/hp.jpg',       1, 80),
    ('Dom Casmurro',                 'O ciúme de Bentinho e o enigma de Capitu.',                 34.90, 'img/domcas.jpg',   5, 30),
    ('1984',                         'A distopia clássica de George Orwell.',                     44.90, 'img/1984.jpg',     6, 40),
    ('Cem Anos de Solidão',          'A saga da família Buendía em Macondo.',                     54.90, 'img/solidao.jpg',  7, 25),
    ('O Pequeno Príncipe',           'A jornada poética do príncipe que veio das estrelas.',      29.90, 'img/pp.jpg',       4, 100);
