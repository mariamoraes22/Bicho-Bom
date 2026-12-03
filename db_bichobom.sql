-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 03/12/2026 às 19:45
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `db_bichobom`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_funcionarios`
--

CREATE TABLE `tb_funcionarios` (
  `id_funcionario` int(11) NOT NULL,
  `nome_funcionario` varchar(100) NOT NULL,
  `email_funcionario` varchar(120) NOT NULL,
  `senha_funcionario` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_funcionarios`
--

INSERT INTO `tb_funcionarios` (`id_funcionario`, `nome_funcionario`, `email_funcionario`, `senha_funcionario`) VALUES
(1, 'teste', 'teste@gmail.com', '1234'),
(2, 'teste', 'testee@gmail.com', '1111'),
(3, 'dudateste', 'dudateste@gmail.com', '$2y$10$/2m2O1qMBP1WTOWdJgmMJem4r/qg3lDnqO8Ks7RdGf53v1I7Ij1AG'),
(4, 'dudateste', 'dudatestee@gmail.com', '$2y$10$RjBrKWMpolJ8eH85u2rs.eRTlcFd7UZG4Rm6xnGx1JizBeUro1qM6');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_pets`
--

CREATE TABLE `tb_pets` (
  `id_pet` int(11) NOT NULL,
  `nome_pet` varchar(100) NOT NULL,
  `idade_pet` varchar(20) NOT NULL,
  `raca_pet` varchar(100) NOT NULL,
  `sexo_pet` varchar(10) NOT NULL,
  `tutor_pet` varchar(100) NOT NULL,
  `especie_pet` varchar(50) NOT NULL,
  `imagem` varchar(255) NOT NULL,
  `id_tutor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_pets`
--

INSERT INTO `tb_pets` (`id_pet`, `nome_pet`, `idade_pet`, `raca_pet`, `sexo_pet`, `tutor_pet`, `especie_pet`, `imagem`, `id_tutor`) VALUES
(5, 'Thor', '3', 'Golden Retriever', 'Fêmea', 'Maria Moraes', 'Cachorro', 'pets_6b11a91ed8a3b.jpeg', NULL),
(6, 'Luna', '2', 'Siamês', 'Fêmea', 'Carlos Eduardo', 'Gato', 'pets_6b11b5fd8a933.jpeg', NULL),
(7, 'Mel', '4', 'Shih-tzu', 'Fêmea', 'Ana Beatriz', 'Cachorro', 'pets_6b11b60c13e89.jpeg', NULL),
(8, 'Bob', '1', 'Bulldog Francês', 'Macho', 'João Pedro', 'Cachorro', 'pets_6b11b61b566d6.jpg', NULL),
(9, 'Nina', '5', 'Persa', 'Fêmea', 'Fernanda Lima', 'Gato', 'pets_6b11b62561d08.jpeg', NULL),
(10, 'Piu', '2', 'Calopsita', 'Macho', 'Lucas Santos', 'Ave', 'pets_6b11b62e62fc6.webp', NULL),
(11, 'Pipoca', '1', 'Hamster Sírio', 'Fêmea', 'Juliana Alves', 'Roedor', 'pets_6b11b63b06de7.jpg', NULL),
(12, 'Rex', '6', 'Pastor Alemão', 'Macho', 'Rafael Costa', 'Cachorro', 'pets_6b11b6447a2fc.webp', NULL),
(13, 'Mia', '3', 'SRD (Vira-lata)', 'Fêmea', 'Camila Rocha', 'Gato', 'pets_6b11b64cc9d02.jpg', NULL),
(14, 'Fred', '8', 'Jabuti', 'Macho', 'Gabriel Souza', 'Outro', 'pets_6b11b691ca204.png', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_servicos`
--

CREATE TABLE `tb_servicos` (
  `id_servicos` int(11) NOT NULL,
  `nome_servico` varchar(100) NOT NULL,
  `desc_servico` varchar(255) NOT NULL,
  `preco_servico` decimal(10,2) NOT NULL,
  `data_servico` date NOT NULL,
  `hora_servico` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_servicos`
--

INSERT INTO `tb_servicos` (`id_servicos`, `nome_servico`, `desc_servico`, `preco_servico`, `data_servico`, `hora_servico`) VALUES
(1, 'Banho e Tosa Completa', 'Banho relaxante, secagem, corte de unhas e tosa higiênica ou na máquina.', 75.00, '2026-12-05', '09:00:00'),
(2, 'Banho Simples', 'Banho com shampoo neutro, secagem e escovação dos pelos.', 45.00, '2026-12-05', '10:30:00'),
(3, 'Consulta Veterinária', 'Avaliação clínica geral, check-up preventivo e orientação nutricional.', 120.00, '2026-12-06', '14:00:00'),
(4, 'Tosa Higiênica', 'Aparação de pelos nas patinhas, região íntima e rosto para maior conforto.', 35.00, '2026-12-06', '15:30:00');

-- --------------------------------------------------------

--
-- Estrutura para tabela `tb_tutores`
--

CREATE TABLE `tb_tutores` (
  `id_tutor` int(11) NOT NULL,
  `nome_tutor` varchar(100) NOT NULL,
  `email_tutor` varchar(100) NOT NULL,
  `telefone_tutor` varchar(20) NOT NULL,
  `cpf_tutor` varchar(14) DEFAULT NULL,
  `endereco_tutor` varchar(255) DEFAULT NULL,
  `senha_tutor` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `tb_tutores`
--

INSERT INTO `tb_tutores` (`id_tutor`, `nome_tutor`, `email_tutor`, `telefone_tutor`, `cpf_tutor`, `endereco_tutor`, `senha_tutor`) VALUES
(1, 'duda', 'duda@gmail.com', '14998307471', NULL, NULL, '$2y$10$IhoSUM6RBby9ImpasA1DW.dINAvBP9XXWyWgPKC21XLIRWCnWn/bq'),
(2, 'mariateste', 'teste@gmail.com', '14998307471', NULL, NULL, '$2y$10$78gmBcoPhvAdT.jMn47MXuT6oYHexEZQcIUrNNyR9y.AmYSH7K0UK');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `tb_funcionarios`
--
ALTER TABLE `tb_funcionarios`
  ADD PRIMARY KEY (`id_funcionario`);

--
-- Índices de tabela `tb_pets`
--
ALTER TABLE `tb_pets`
  ADD PRIMARY KEY (`id_pet`),
  ADD KEY `id_tutor` (`id_tutor`);

--
-- Índices de tabela `tb_servicos`
--
ALTER TABLE `tb_servicos`
  ADD PRIMARY KEY (`id_servicos`);

--
-- Índices de tabela `tb_tutores`
--
ALTER TABLE `tb_tutores`
  ADD PRIMARY KEY (`id_tutor`),
  ADD UNIQUE KEY `email_tutor` (`email_tutor`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `tb_funcionarios`
--
ALTER TABLE `tb_funcionarios`
  MODIFY `id_funcionario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `tb_pets`
--
ALTER TABLE `tb_pets`
  MODIFY `id_pet` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `tb_servicos`
--
ALTER TABLE `tb_servicos`
  MODIFY `id_servicos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `tb_tutores`
--
ALTER TABLE `tb_tutores`
  MODIFY `id_tutor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `tb_pets`
--
ALTER TABLE `tb_pets`
  ADD CONSTRAINT `tb_pets_ibfk_1` FOREIGN KEY (`id_tutor`) REFERENCES `tb_tutores` (`id_tutor`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
