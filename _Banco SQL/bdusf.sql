-- phpMyAdmin SQL Dump
-- version 4.3.11
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: 28-Fev-2016 às 20:08
-- Versão do servidor: 5.6.24
-- PHP Version: 5.6.8

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `bdusf`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `id` int(11) NOT NULL,
  `login` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `nivel` int(11) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `admin`
--

INSERT INTO `admin` (`id`, `login`, `senha`, `nivel`) VALUES
(1, 'admin', 'admin', 4);

-- --------------------------------------------------------

--
-- Estrutura da tabela `alunos`
--

CREATE TABLE IF NOT EXISTS `alunos` (
  `id` int(11) NOT NULL,
  `login` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `nivel` int(11) NOT NULL DEFAULT '1',
  `ra` varchar(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `curso` varchar(200) NOT NULL,
  `semestre` int(11) NOT NULL,
  `campus` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=161 DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `alunos`
--

INSERT INTO `alunos` (`id`, `login`, `senha`, `nivel`, `ra`, `nome`, `curso`, `semestre`, `campus`, `email`) VALUES
(145, '2201400511', '11111111111', 1, '2201400511', 'RAFAEL DE ABREU REZENDE', 'ANAL. E DESENV. DE SISTEMAS', 5, 'ITATIBA', 'RAFAELDEABREUREZENDE@HOTMAIL.COM'),
(146, '2201400512', '22222222222', 1, '2201400512', 'GABRIEL GODOY', 'ANAL. E DESENV. DE SISTEMAS', 5, 'ITATIBA', 'GABRIEL@GABRIEL.COM'),
(147, '2201400513', '33333333333', 1, '2201400513', 'MIRIAM FERREIRA', 'ANAL. E DESENV. DE SISTEMAS', 5, 'ITATIBA', 'MIRIAM@MIRIAM.COM'),
(148, '2201400514', '44444444444', 1, '2201400514', 'DIEGO SOUSA', 'ANAL. E DESENV. DE SISTEMAS', 5, 'ITATIBA', 'DIEGO@DIEGO.COM'),
(149, '2201400515', '55555555555', 1, '2201400515', 'MESSI', 'ANAL. E DESENV. DE SISTEMAS', 5, 'ITATIBA', 'MESSI@MESSI.COM'),
(150, '2201400516', '66666666666', 1, '2201400516', 'CRISTIANO RONALDO', 'ANAL. E DESENV. DE SISTEMAS', 5, 'ITATIBA', 'CRISTIANO@CRISTIANO.COM'),
(151, '2201400517', '77777777777', 1, '2201400517', 'RICARDINHO', 'ANAL. E DESENV. DE SISTEMAS', 5, 'ITATIBA', 'RICARDINHO@RICARDINHO.COM'),
(152, '2201400518', '88888888888', 1, '2201400518', 'ROBSON DE OLIVERA', 'ANAL. E DESENV. DE SISTEMAS', 5, 'ITATIBA', 'ROBSON@ROBSON.COM'),
(153, '2201400519', '99999999999', 1, '2201400519', 'ALEX MARTINS', 'ANAL. E DESENV. DE SISTEMAS', 5, 'ITATIBA', 'ALEX@ALEX.COM'),
(154, '2201400520', '12345678912', 1, '2201400520', 'RAFAEL FERREIRA', 'ANAL. E DESENV. DE SISTEMAS', 5, 'ITATIBA', 'RAFAEL@RAFAEL.COM'),
(155, '2201400521', '23456789234', 1, '2201400521', 'RAFAEL LEITE', 'ANAL. E DESENV. DE SISTEMAS', 5, 'ITATIBA', 'RAFAEL@LEITE.COM'),
(156, '2201400522', '34567892345', 1, '2201400522', 'RAFAEL OLIVEIRA', 'ANAL. E DESENV. DE SISTEMAS', 5, 'ITATIBA', 'RAFAEL@OLIVEIRA.COM'),
(157, '2201400523', '45678901234', 1, '2201400523', 'PATRICIA', 'ANAL. E DESENV. DE SISTEMAS', 5, 'ITATIBA', 'PATRICIA@PATRICIA.COM'),
(158, '2201400524', '56789012345', 1, '2201400524', 'FILIPE ALVES', 'ANAL. E DESENV. DE SISTEMAS', 5, 'ITATIBA', 'FILIPE@FILIPE.COM'),
(159, '2201400525', '67890123446', 1, '2201400525', 'ANDERSON SOUSA', 'ANAL. E DESENV. DE SISTEMAS', 5, 'ITATIBA', 'ANDERSON@ANDERSON.COM'),
(160, '2201400526', '78901234567', 1, '2201400526', 'JULIO APARECIDO', 'ANAL. E DESENV. DE SISTEMAS', 5, 'ITATIBA', 'JULIO@JULIO.COM');

-- --------------------------------------------------------

--
-- Estrutura da tabela `coordenador`
--

CREATE TABLE IF NOT EXISTS `coordenador` (
  `id` int(11) NOT NULL,
  `login` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `nivel` int(11) NOT NULL,
  `re` bigint(20) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `curso` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `coordenador`
--

INSERT INTO `coordenador` (`id`, `login`, `senha`, `nivel`, `re`, `nome`, `curso`, `email`) VALUES
(1, 'vania', 'vania', 3, 123456789, 'Vania', 'ADS', 'vania@usf.com.br');

-- --------------------------------------------------------

--
-- Estrutura da tabela `usuarios`
--

CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int(11) NOT NULL,
  `login` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `nivel` tinyint(4) NOT NULL,
  `ra` bigint(20) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `curso` varchar(255) NOT NULL,
  `semestre` varchar(255) NOT NULL,
  `campus` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `login`, `senha`, `nivel`, `ra`, `nome`, `curso`, `semestre`, `campus`, `email`) VALUES
(2, 'aluno', 'aluno', 1, 0, 'Gabriel', 'ADS', '5', 'Itatiba', 'gabriel@usf.com.br'),
(5, 'lider', 'lider', 2, 0, 'Rafael', 'ADS', '5', 'Itatiba', 'rafael@usf.com.br');

-- --------------------------------------------------------

--
-- Estrutura da tabela `visitante`
--

CREATE TABLE IF NOT EXISTS `visitante` (
  `id` int(11) NOT NULL,
  `login` varchar(255) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `nivel` int(11) NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

--
-- Extraindo dados da tabela `visitante`
--

INSERT INTO `visitante` (`id`, `login`, `senha`, `nivel`) VALUES
(1, 'visitante', 'visitante', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `alunos`
--
ALTER TABLE `alunos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `coordenador`
--
ALTER TABLE `coordenador`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `visitante`
--
ALTER TABLE `visitante`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `alunos`
--
ALTER TABLE `alunos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=161;
--
-- AUTO_INCREMENT for table `coordenador`
--
ALTER TABLE `coordenador`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `visitante`
--
ALTER TABLE `visitante`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
