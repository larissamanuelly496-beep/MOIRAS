-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: moiras-mysql
-- Tempo de geração: 04/12/2026 às 18:22
-- Versão do servidor: 8.0.46
-- Versão do PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `moiras`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `categorias`
--

CREATE TABLE `categorias` (
  `id` int UNSIGNED NOT NULL,
  `nome` varchar(80) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `categorias`
--

INSERT INTO `categorias` (`id`, `nome`, `descricao`) VALUES
(1, 'Crochê', NULL),
(2, 'Amigurumi', NULL),
(3, 'Bordado', NULL),
(4, 'Costura', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `comentarios`
--

CREATE TABLE `comentarios` (
  `id` int UNSIGNED NOT NULL,
  `usuario_id` int UNSIGNED NOT NULL,
  `publicacao_id` int UNSIGNED NOT NULL,
  `texto` text NOT NULL,
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `comentarios`
--

INSERT INTO `comentarios` (`id`, `usuario_id`, `publicacao_id`, `texto`, `criado_em`) VALUES
(3, 2, 10, 'l8ndddo', '2026-12-04 17:38:30'),
(4, 2, 9, 'divo', '2026-12-04 17:40:10'),
(5, 3, 8, 'lindooo', '2026-12-04 17:42:21'),
(6, 3, 10, 'querooo', '2026-12-04 17:42:31');

-- --------------------------------------------------------

--
-- Estrutura para tabela `curtidas`
--

CREATE TABLE `curtidas` (
  `id` int UNSIGNED NOT NULL,
  `usuario_id` int UNSIGNED NOT NULL,
  `publicacao_id` int UNSIGNED NOT NULL,
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `curtidas`
--

INSERT INTO `curtidas` (`id`, `usuario_id`, `publicacao_id`, `criado_em`) VALUES
(44, 7, 5, '2026-11-21 18:13:55'),
(46, 7, 8, '2026-11-21 18:14:00'),
(52, 2, 7, '2026-12-04 17:40:36'),
(53, 2, 6, '2026-12-04 17:40:38'),
(56, 3, 8, '2026-12-04 17:55:51'),
(57, 3, 9, '2026-12-04 17:55:54'),
(59, 3, 5, '2026-12-04 17:55:57'),
(60, 3, 6, '2026-12-04 17:55:58'),
(62, 3, 7, '2026-12-04 17:58:26'),
(63, 3, 10, '2026-12-04 18:00:59'),
(64, 6, 10, '2026-12-04 18:03:07'),
(65, 6, 9, '2026-12-04 18:03:08'),
(66, 6, 8, '2026-12-04 18:03:08'),
(67, 6, 5, '2026-12-04 18:03:11'),
(68, 6, 6, '2026-12-04 18:03:12'),
(69, 6, 7, '2026-12-04 18:03:13');

-- --------------------------------------------------------

--
-- Estrutura para tabela `perfis`
--

CREATE TABLE `perfis` (
  `id` int UNSIGNED NOT NULL,
  `usuario_id` int UNSIGNED NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `biografia` text,
  `especialidades` varchar(255) DEFAULT NULL,
  `atualizado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `perfis`
--

INSERT INTO `perfis` (`id`, `usuario_id`, `foto`, `biografia`, `especialidades`, `atualizado_em`) VALUES
(2, 2, 'uploads/perfis/105d5d3caf885fba88ee32dad0d32431.png', 'Ahhh...\r\nComo amo o Crochê!', 'Crochê, Tricô, Bordado, Costura, Macramê, Cerâmica, Pintura, Amigurumi, Artesanato em tecido', '2026-11-20 19:42:09'),
(4, 3, 'uploads/perfis/usuario_3_b17b58476e39e357.jpg', '', 'Pintura, Reciclagem criativa', '2026-11-20 20:04:29'),
(5, 4, 'uploads/perfis/usuario_4_f4714b0527c0959c.png', '', 'Cerâmica, Pintura, Sabonetes artesanais, Velas artesanais, Artesanato em tecido', '2026-11-20 20:06:42'),
(6, 5, 'uploads/perfis/bccb178a19c15114a59fdb972ac4a4d6.png', '', 'Crochê, Tricô, Bordado, Costura, Bijuterias e acessórios, Reciclagem criativa', '2026-11-20 20:35:16'),
(7, 6, 'uploads/perfis/2f5e0e4743d2507280fddf423560f936.png', 'Venha ver os meus trabalhos!!', 'Crochê, Bordado, Macramê, Cerâmica, Sabonetes artesanais, Reciclagem criativa, Marcenaria artesanal', '2026-11-20 21:10:31'),
(8, 7, NULL, 'desenha amo.', 'Cerâmica, Pintura, Papelaria artesanal, Velas artesanais, Reciclagem criativa', '2026-11-21 18:12:48');

-- --------------------------------------------------------

--
-- Estrutura para tabela `publicacoes`
--

CREATE TABLE `publicacoes` (
  `id` int UNSIGNED NOT NULL,
  `usuario_id` int UNSIGNED NOT NULL,
  `categoria_id` int UNSIGNED DEFAULT NULL,
  `titulo` varchar(150) NOT NULL,
  `descricao` text,
  `imagem` varchar(255) DEFAULT NULL,
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `seguidores`
--

CREATE TABLE `seguidores` (
  `id` int UNSIGNED NOT NULL,
  `seguidor_id` int UNSIGNED NOT NULL,
  `seguido_id` int UNSIGNED NOT NULL,
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `trabalhos`
--

CREATE TABLE `trabalhos` (
  `id` int UNSIGNED NOT NULL,
  `usuario_id` int UNSIGNED NOT NULL,
  `titulo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descricao` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `categoria` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `trabalhos`
--

INSERT INTO `trabalhos` (`id`, `usuario_id`, `titulo`, `descricao`, `categoria`, `foto`, `criado_em`) VALUES
(5, 6, 'Bolsa', 'Bolsa azul, com um flor', 'Crochê', 'uploads/trabalhos/961f4386fe5f114ba7268efbffdc594f.jpg', '2026-11-20 21:11:21'),
(6, 6, 'SNOOPY', '#snoopy #coquette', 'Amigurumi', 'uploads/trabalhos/96db5f0106ccfeab98f1d9a2b7d94405.png', '2026-11-21 17:04:23'),
(7, 6, 'Caderninhos', 'Caderninhos coloridos;.', 'Papelaria artesanal', 'uploads/trabalhos/d5b72ef3dcffc8a11d9a69c2d65ff552.png', '2026-11-21 18:02:44'),
(8, 3, 'Gato preto', 'Gato preto com pintura do fundo em laranja com estrlas.', 'Pintura', 'uploads/trabalhos/a001a05d438362c67c8ba4a8d9ce4831.png', '2026-11-21 18:06:19'),
(9, 7, 'Xicara', 'Xicara de pato, amaroto.', 'Cerâmica', 'uploads/trabalhos/a317910c03ec6328543be41d0a6c5183.png', '2026-11-21 18:13:44'),
(10, 2, 'Carro de corrida', 'Carro de corrida da formula 1.', 'Amigurumi', 'uploads/trabalhos/1a5abc771f60785109b878bf2c6a174e.png', '2026-12-04 17:35:44');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int UNSIGNED NOT NULL,
  `nome` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `senha` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `criado_em` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `criado_em`) VALUES
(2, 'Larissa', 'larissamanuelly496@gmail.com', '$2y$10$7LCpQ/X3dTMoYMsdRKFooOboyJIEQWJNM.xJmG32PXBg2uPnJInEi', '2026-10-23 11:14:49'),
(3, 'jasmini', 'jasminibecker2@gmail.com', '$2y$10$qH5YmQMvd349q4hac36FjuSuVVvknwgqdBBOUeDqXQ9UG.eotxZqm', '2026-11-20 17:19:14'),
(4, 'Munique', 'munique01@gmail.com', '$2y$10$wkrmQGIT6kLS1qTj.vUIOeoThl3yYMdl00Mcs5x72Z9hqVi8ECR0y', '2026-11-20 18:12:51'),
(5, 'Ana gaby', 'anagaby21@gmail.com', '$2y$10$GSOp6O.5HmBYw88C564R/uoxYtV3A0JSPjLQsejsu0hFIAth.qOQa', '2026-11-20 20:34:13'),
(6, 'Nicoli', 'nick@gmail.com', '$2y$10$OCm8141ff4lJeiXFMgn86eJ6efBv0HHr/LOO7RSV9rpbTRe76Wsi6', '2026-11-20 21:09:12'),
(7, 'isaaa', 'isa03@gmail.com', '$2y$10$PjJPfejYneJtsYfKUPOozuMRsMc1gR917Dk02JJiEDVyUjvSyqwum', '2026-11-21 18:12:00');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices de tabela `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_comentarios_usuario` (`usuario_id`),
  ADD KEY `fk_comentarios_publicacao` (`publicacao_id`);

--
-- Índices de tabela `curtidas`
--
ALTER TABLE `curtidas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_curtida_usuario_publicacao` (`usuario_id`,`publicacao_id`),
  ADD KEY `fk_curtidas_publicacao` (`publicacao_id`);

--
-- Índices de tabela `perfis`
--
ALTER TABLE `perfis`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `publicacoes`
--
ALTER TABLE `publicacoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_publicacoes_usuario` (`usuario_id`),
  ADD KEY `fk_publicacoes_categoria` (`categoria_id`),
  ADD KEY `idx_publicacoes_criado_em` (`criado_em`);

--
-- Índices de tabela `seguidores`
--
ALTER TABLE `seguidores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_seguidores` (`seguidor_id`,`seguido_id`),
  ADD KEY `fk_seguidos_usuario` (`seguido_id`);

--
-- Índices de tabela `trabalhos`
--
ALTER TABLE `trabalhos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_trabalhos_usuario` (`usuario_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `curtidas`
--
ALTER TABLE `curtidas`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT de tabela `perfis`
--
ALTER TABLE `perfis`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `publicacoes`
--
ALTER TABLE `publicacoes`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `seguidores`
--
ALTER TABLE `seguidores`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `trabalhos`
--
ALTER TABLE `trabalhos`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `comentarios`
--
ALTER TABLE `comentarios`
  ADD CONSTRAINT `fk_comentarios_trabalho` FOREIGN KEY (`publicacao_id`) REFERENCES `trabalhos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_comentarios_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `curtidas`
--
ALTER TABLE `curtidas`
  ADD CONSTRAINT `fk_curtidas_trabalho` FOREIGN KEY (`publicacao_id`) REFERENCES `trabalhos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_curtidas_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `perfis`
--
ALTER TABLE `perfis`
  ADD CONSTRAINT `fk_perfis_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `publicacoes`
--
ALTER TABLE `publicacoes`
  ADD CONSTRAINT `fk_publicacoes_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_publicacoes_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `seguidores`
--
ALTER TABLE `seguidores`
  ADD CONSTRAINT `fk_seguidores_usuario` FOREIGN KEY (`seguidor_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_seguidos_usuario` FOREIGN KEY (`seguido_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `trabalhos`
--
ALTER TABLE `trabalhos`
  ADD CONSTRAINT `fk_trabalhos_usuarios` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
