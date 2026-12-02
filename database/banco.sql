-- Desafio Tecnico PHP Junior: importar no phpMyAdmin.
-- ATENCAO: a importacao abaixo recria a tabela produtos e remove dados anteriores.
CREATE DATABASE IF NOT EXISTS desafio_php_junior
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE desafio_php_junior;

DROP TABLE IF EXISTS produtos;
CREATE TABLE produtos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome VARCHAR(100) NOT NULL,
  categoria VARCHAR(50) NOT NULL,
  preco DECIMAL(10,2) NOT NULL,
  quantidade INT NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO produtos (nome, categoria, preco, quantidade) VALUES
('Mouse USB', 'Perifericos', 35.00, 20),
('Teclado', 'Perifericos', 75.00, 15),
('Monitor 24 polegadas', 'Monitores', 850.00, 8),
('Pendrive 32 GB', 'Armazenamento', 45.00, 30),
('SSD 480 GB', 'Armazenamento', 280.00, 12);
