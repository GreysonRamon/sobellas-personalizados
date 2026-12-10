-- ==========================================================================
-- SOBELLAS PERSONALIZADOS — criação do banco de dados (MySQL)
-- --------------------------------------------------------------------------
-- COMO USAR (no XAMPP):
-- 1. Abra o phpMyAdmin (http://localhost/phpmyadmin).
-- 2. Clique na aba "Importar".
-- 3. Escolha este arquivo (banco.sql) e clique em "Executar".
-- Pronto: o banco "sobellas_db" e a tabela "produtos" serão criados
-- com 3 produtos de exemplo. Apague os exemplos e cadastre os
-- produtos reais na aba "Inserir" da tabela produtos.
--
-- O QUE CADA COLUNA SIGNIFICA:
-- id         número do produto (criado sozinho, um por um)
-- nome       nome do produto, ex.: "Topo de bolo personalizado"
-- categoria  grupo do produto, ex.: "Topos", "Caixas", "Lembrancinhas"
-- preco      preço com 2 casas decimais, ex.: 25.00
-- descricao  texto curto que aparece no cartão do produto
-- tem_opcao  1 = o produto tem escolha (ex.: tema padrão ou com nome/idade),
--            0 = não tem escolha
-- ==========================================================================

CREATE DATABASE IF NOT EXISTS sobellas_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE sobellas_db;

CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    categoria VARCHAR(80) NOT NULL,
    preco DECIMAL(10, 2) NOT NULL,
    descricao TEXT,
    tem_opcao TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Produtos de exemplo (apague e cadastre os reais):
INSERT INTO produtos (nome, categoria, preco, descricao, tem_opcao) VALUES
('Topo de bolo personalizado', 'Topos', 25.00, 'Topo de bolo com nome e idade da festa.', 1),
('Caixa personalizada', 'Caixas', 8.50, 'Caixinha personalizada com o tema da festa.', 1),
('Lembrancinha personalizada', 'Lembrancinhas', 5.00, 'Lembrancinha com o tema da festa.', 0);
