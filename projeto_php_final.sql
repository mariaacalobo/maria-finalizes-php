-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Tempo de geração: 31-Jul-2025 às 15:49
-- Versão do servidor: 8.0.42
-- versão do PHP: 8.2.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de dados: `projeto_php_final`
--
DROP DATABASE IF EXISTS `projeto_php_final`;
CREATE DATABASE IF NOT EXISTS `projeto_php_final` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `projeto_php_final`;

-- --------------------------------------------------------

--
-- Estrutura da tabela `admin`
--

DROP TABLE IF EXISTS `admin`;
CREATE TABLE `admin` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nivel_acesso` enum('admin','gestor') NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura da tabela `consultas`
--

DROP TABLE IF EXISTS `consultas`;
CREATE TABLE `consultas` (
  `id` int NOT NULL,
  `utilizador_id` int NOT NULL,
  `data_consulta` datetime NOT NULL,
  `observacoes` text,
  `status` enum('pendente','cancelado','confirmado') DEFAULT 'pendente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Extraindo dados da tabela `consultas`
--

INSERT INTO `consultas` (`id`, `utilizador_id`, `data_consulta`, `observacoes`, `status`) VALUES
(1, 1, '2025-06-12 15:30:00', 'dfghjfg', 'cancelado'),
(2, 1, '2025-06-12 15:30:00', 'dfghjfg', 'pendente'),
(5, 1, '2025-07-07 15:30:00', 'vou comer queijo', 'pendente'),
(6, 2, '2025-08-01 10:30:00', 'teste', 'pendente'),
(7, 3, '2025-08-13 17:30:00', 'outro teste', 'pendente'),
(8, 3, '2025-08-07 04:03:00', 'teste para ver se user tá autenticado', 'pendente');

-- --------------------------------------------------------

--
-- Estrutura da tabela `noticias`
--

DROP TABLE IF EXISTS `noticias`;
CREATE TABLE `noticias` (
  `id` int NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `corpo` text NOT NULL,
  `data` datetime DEFAULT CURRENT_TIMESTAMP,
  `imagem` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Extraindo dados da tabela `noticias`
--

INSERT INTO `noticias` (`id`, `titulo`, `corpo`, `data`, `imagem`) VALUES
(1, 'Notícia 1', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed volutpat ac sapien eu placerat. Nulla facilisi. Sed quis posuere diam, sit amet sollicitudin enim. Mauris maximus eget purus vel rutrum. Donec lorem lectus, lobortis suscipit orci et, maximus ornare elit. Maecenas rhoncus nec nisl non ullamcorper. Curabitur blandit pellentesque magna vitae dapibus. Aenean eu aliquet elit, quis elementum felis. Maecenas lectus felis, facilisis non consectetur id, tempus a tortor. Donec urna augue, pellentesque nec tristique eu, fermentum sed odio. Morbi ultricies ex nisl, rutrum venenatis mi malesuada eu. Cras aliquam dolor quis mauris efficitur, nec porttitor felis gravida. Etiam ut tristique risus, eu congue enim. Cras nec orci pretium sapien pretium tristique eget cursus tellus.', '2025-06-23 16:58:41', 'imgs/685979b155f94.jpg'),
(2, 'Notícia 2', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed volutpat ac sapien eu placerat. Nulla facilisi. Sed quis posuere diam, sit amet sollicitudin enim. Mauris maximus eget purus vel rutrum. Donec lorem lectus, lobortis suscipit orci et, maximus ornare elit. Maecenas rhoncus nec nisl non ullamcorper. Curabitur blandit pellentesque magna vitae dapibus. Aenean eu aliquet elit, quis elementum felis. Maecenas lectus felis, facilisis non consectetur id, tempus a tortor. Donec urna augue, pellentesque nec tristique eu, fermentum sed odio. Morbi ultricies ex nisl, rutrum venenatis mi malesuada eu. Cras aliquam dolor quis mauris efficitur, nec porttitor felis gravida. Etiam ut tristique risus, eu congue enim. Cras nec orci pretium sapien pretium tristique eget cursus tellus.', '2025-06-23 17:00:23', ''),
(3, 'Notícia 3', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed volutpat ac sapien eu placerat. Nulla facilisi. Sed quis posuere diam, sit amet sollicitudin enim. Mauris maximus eget purus vel rutrum. Donec lorem lectus, lobortis suscipit orci et, maximus ornare elit. Maecenas rhoncus nec nisl non ullamcorper. Curabitur blandit pellentesque magna vitae dapibus. Aenean eu aliquet elit, quis elementum felis. Maecenas lectus felis, facilisis non consectetur id, tempus a tortor. Donec urna augue, pellentesque nec tristique eu, fermentum sed odio. Morbi ultricies ex nisl, rutrum venenatis mi malesuada eu. Cras aliquam dolor quis mauris efficitur, nec porttitor felis gravida. Etiam ut tristique risus, eu congue enim. Cras nec orci pretium sapien pretium tristique eget cursus tellus.', '2025-06-23 17:00:34', ''),
(4, 'Notícia 4', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed volutpat ac sapien eu placerat. Nulla facilisi. Sed quis posuere diam, sit amet sollicitudin enim. Mauris maximus eget purus vel rutrum. Donec lorem lectus, lobortis suscipit orci et, maximus ornare elit. Maecenas rhoncus nec nisl non ullamcorper. Curabitur blandit pellentesque magna vitae dapibus. Aenean eu aliquet elit, quis elementum felis. Maecenas lectus felis, facilisis non consectetur id, tempus a tortor. Donec urna augue, pellentesque nec tristique eu, fermentum sed odio. Morbi ultricies ex nisl, rutrum venenatis mi malesuada eu. Cras aliquam dolor quis mauris efficitur, nec porttitor felis gravida. Etiam ut tristique risus, eu congue enim. Cras nec orci pretium sapien pretium tristique eget cursus tellus.', '2025-06-23 17:00:45', ''),
(5, 'Notícia 5', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed volutpat ac sapien eu placerat. Nulla facilisi. Sed quis posuere diam, sit amet sollicitudin enim. Mauris maximus eget purus vel rutrum. Donec lorem lectus, lobortis suscipit orci et, maximus ornare elit. Maecenas rhoncus nec nisl non ullamcorper. Curabitur blandit pellentesque magna vitae dapibus. Aenean eu aliquet elit, quis elementum felis. Maecenas lectus felis, facilisis non consectetur id, tempus a tortor. Donec urna augue, pellentesque nec tristique eu, fermentum sed odio. Morbi ultricies ex nisl, rutrum venenatis mi malesuada eu. Cras aliquam dolor quis mauris efficitur, nec porttitor felis gravida. Etiam ut tristique risus, eu congue enim. Cras nec orci pretium sapien pretium tristique eget cursus tellus.', '2025-06-23 17:00:52', '');

-- --------------------------------------------------------

--
-- Estrutura da tabela `projetos`
--

DROP TABLE IF EXISTS `projetos`;
CREATE TABLE `projetos` (
  `id` int NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `descricao` text,
  `tecnologias` varchar(255) DEFAULT NULL,
  `duracao` varchar(100) DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `data_criacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Extraindo dados da tabela `projetos`
--

INSERT INTO `projetos` (`id`, `titulo`, `descricao`, `tecnologias`, `duracao`, `imagem`, `data_criacao`) VALUES
(1, 'Portal Clínica Veterinária', 'Sistema online para marcação de consultas, histórico de animais e pagamento digital.', 'HTML5, CSS3, PHP 8, MySQL, Bootstrap 4', '3 semanas', '../imgs/clinica_vet.jpg', '2025-06-16 14:37:29'),
(2, 'Website para Canil Municipal', 'Plataforma de adoção com perfis de cães, filtros de pesquisa e painel de voluntários.', 'Laravel 10, Blade, MySQL, Bootstrap 5', '4 semanas', '../imgs/canil.jpg', '2025-06-16 14:37:29'),
(3, 'E-commerce de Cosméticos', 'Loja virtual responsiva com carrinho, Stripe e área de cliente.', 'PHP, JavaScript, Stripe API, Bootstrap 4', '2 semanas', '../imgs/cosmeticos.jpeg', '2025-06-16 14:37:29');

-- --------------------------------------------------------

--
-- Estrutura da tabela `utilizadores`
--

DROP TABLE IF EXISTS `utilizadores`;
CREATE TABLE `utilizadores` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `tipo` enum('admin','user') NOT NULL DEFAULT 'user',
  `ativo` tinyint(1) NOT NULL DEFAULT '1',
  `nome` varchar(100) DEFAULT NULL,
  `apelido` varchar(100) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `data_registo` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Extraindo dados da tabela `utilizadores`
--

INSERT INTO `utilizadores` (`id`, `username`, `email`, `password`, `tipo`, `ativo`, `nome`, `apelido`, `telefone`, `data_registo`) VALUES
(1, 'mariaacalobo', 'mariaacalobo@gmail.com', '3ba97047a2396ec4ae7b92eef10c5ee0', 'admin', 1, 'Maria', 'Lobo', '915947806', '2025-06-16 13:29:41'),
(2, 'testemaria', 'sehunakgae@gmail.com', 'df5ea29924d39c3be8785734f13169c6', 'user', 1, 'Ana', 'Coelho', '91234567', '2025-07-31 12:10:15'),
(3, 'zedasgatas', 'mariaanalobo@ua.pt', 'eac74af5bb582afc34451a35c16335e5', 'user', 1, 'Zé', 'Pisco', '910000000', '2025-07-31 15:35:01');

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Índices para tabela `consultas`
--
ALTER TABLE `consultas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `utilizador_id` (`utilizador_id`);

--
-- Índices para tabela `noticias`
--
ALTER TABLE `noticias`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `projetos`
--
ALTER TABLE `projetos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `consultas`
--
ALTER TABLE `consultas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `noticias`
--
ALTER TABLE `noticias`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `projetos`
--
ALTER TABLE `projetos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `utilizadores`
--
ALTER TABLE `utilizadores`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `consultas`
--
ALTER TABLE `consultas`
  ADD CONSTRAINT `consultas_ibfk_1` FOREIGN KEY (`utilizador_id`) REFERENCES `utilizadores` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
