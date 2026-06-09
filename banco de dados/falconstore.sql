-- Falcon Store V3 - Banco de dados completo
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- Tabela de clientes
CREATE TABLE `cliente` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela de produtos (gerenciada pelo ADM)
CREATE TABLE `produto` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(255) NOT NULL,
  `descricao` text DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  `preco_original` decimal(10,2) DEFAULT NULL,
  `estoque` int(11) NOT NULL DEFAULT 0,
  `imagem` varchar(255) DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela do carrinho
CREATE TABLE `carrinho` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `produto_id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `preco` decimal(10,2) NOT NULL,
  `quantidade` int(11) DEFAULT 1,
  `imagem` varchar(255) DEFAULT NULL,
  `cliente_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_produto` (`produto_id`),
  KEY `fk_cliente` (`cliente_id`),
  CONSTRAINT `fk_produto` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`),
  CONSTRAINT `fk_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela de favoritos
CREATE TABLE `favorito` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `criado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_fav` (`cliente_id`,`produto_id`),
  CONSTRAINT `fk_fav_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`id`),
  CONSTRAINT `fk_fav_produto` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela de biblioteca (jogos comprados)
CREATE TABLE `biblioteca` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cliente_id` int(11) NOT NULL,
  `produto_id` int(11) NOT NULL,
  `comprado_em` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_bib` (`cliente_id`,`produto_id`),
  CONSTRAINT `fk_bib_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`id`),
  CONSTRAINT `fk_bib_produto` FOREIGN KEY (`produto_id`) REFERENCES `produto` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Produtos padrão (inseridos pelo ADM)
INSERT INTO `produto` (`nome`, `descricao`, `preco`, `preco_original`, `estoque`, `imagem`) VALUES
('GTA VI', 'Roube carros, quebre regras e conquiste a cidade do seu jeito.', 799.90, 1099.90, 50, 'imagem/gta-6.jpg'),
('Cyberpunk 2077', 'Num futuro onde tudo é conectado, sua única chance de liberdade é hackear o sistema.', 79.90, 249.90, 100, 'imagem/cyberpunkhd.png'),
('F1 22', 'A linha de chegada é só o começo. Sinta a velocidade onde cada segundo vale tudo.', 69.90, 229.90, 80, 'imagem/f1.png'),
('Hell Let Loose', 'Guerra tática de verdade. 50 vs 50 em batalhas históricas da Segunda Guerra Mundial.', 59.90, 199.90, 60, 'imagem/hell.jpg'),
('Spider-Man Remastered', 'Seja o Homem-Aranha em Nova York com gráficos e jogabilidade de nova geração.', 109.90, 299.90, 40, 'imagem/spyder.jpg'),
('The Last of Us Part I', 'Uma jornada devastadora pela América pós-apocalíptica. Sobrevivência acima de tudo.', 119.90, 349.90, 35, 'imagem/thelast.jpeg'),
('EA SPORTS FC 25', 'O melhor do futebol com seu time favorito na palma da mão.', 89.70, 299.90, 90, 'imagem/fc25.jpg'),
('God of War', 'Kratos e Atreus enfrentam os deuses nórdicos numa aventura épica e emocionante.', 99.90, 279.90, 45, 'imagem/gow.jpg');

COMMIT;
