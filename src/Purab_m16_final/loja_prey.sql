-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 28, 2026 at 02:22 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `loja_prey`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `palavra_passe` varchar(255) NOT NULL,
  `data_criacao` date DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `role` enum('admin','super_admin') NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `nome`, `email`, `palavra_passe`, `data_criacao`, `status`, `role`) VALUES
(1, 'purab', 'purab@gmail.com', 'admin', '2026-01-13', 1, 'super_admin'),
(2, 'Maria ', 'maria@gmail.com', '123', '2026-01-13', 1, 'admin'),
(3, 'NIRAV', 'nirav@gmail.com', '$2y$10$3TDTo2gzjkI3XBa6qFFkreGsPmWPt85KSl6UoV2.N8lbDA2aN7dHi', '2026-02-18', 1, 'admin'),
(4, 'mark', 'mark@gmail.com', '$2y$10$eCu75sVqdp9NJaI/aIakJ.ssAG5GAniTGefM3iw1M4IPEZtwKFvv6', '2026-02-23', 1, 'admin'),
(5, 'joao', 'joa@gmail.com', '$2y$10$u9ktAVDCJmZVCC1ZOui1ne3oadwwu5tx02VW/IvkK0f.7UBP8uxce', '2026-02-28', 0, 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `carrinho`
--

CREATE TABLE `carrinho` (
  `id_carrinho` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `data_criacao` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carrinho`
--

INSERT INTO `carrinho` (`id_carrinho`, `id_cliente`, `data_criacao`) VALUES
(1, 1, '2026-01-09'),
(6, 8, '2026-02-10'),
(7, 9, '2026-02-10'),
(8, 2, '2026-02-11'),
(9, 10, '2026-02-11'),
(10, 11, '2026-02-11'),
(11, 12, '2026-02-11'),
(12, 13, '2026-02-11'),
(15, 16, '2026-02-14'),
(17, 18, '2026-02-14'),
(18, 19, '2026-02-14'),
(19, 20, '2026-02-14'),
(20, 21, '2026-02-14'),
(21, 22, '2026-02-14'),
(22, 23, '2026-02-15'),
(23, 24, '2026-02-15'),
(24, 25, '2026-02-18'),
(25, 26, '2026-02-19'),
(26, 27, '2026-02-24'),
(27, 28, '2026-02-24'),
(28, 29, '2026-02-25'),
(29, 30, '2026-02-26'),
(30, 31, '2026-02-26'),
(31, 32, '2026-02-26'),
(32, 33, '2026-02-26'),
(33, 34, '2026-02-26'),
(34, 35, '2026-02-26'),
(35, 36, '2026-02-26'),
(36, 37, '2026-02-26'),
(37, 38, '2026-02-26'),
(38, 39, '2026-02-26'),
(39, 40, '2026-02-26'),
(40, 42, '2026-02-26'),
(41, 44, '2026-02-26'),
(42, 45, '2026-02-26'),
(43, 46, '2026-02-27');

-- --------------------------------------------------------

--
-- Table structure for table `carrinho_produto`
--

CREATE TABLE `carrinho_produto` (
  `cart_log_id` int(11) NOT NULL,
  `id_carrinho` int(11) NOT NULL,
  `id_produto` varchar(10) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carrinho_produto`
--

INSERT INTO `carrinho_produto` (`cart_log_id`, `id_carrinho`, `id_produto`, `quantidade`) VALUES
(13, 11, 'P3', 2),
(17, 8, 'P2', 3),
(62, 17, 'P1', 3),
(63, 20, 'P3', 1),
(164, 33, 'P3', 2),
(171, 34, 'P1', 1),
(172, 32, 'P4', 1),
(179, 1, 'P4', 1),
(190, 43, 'P4', 1),
(191, 43, 'P2', 1),
(192, 43, 'P1', 1),
(193, 43, 'P8', 1);

-- --------------------------------------------------------

--
-- Table structure for table `categoria`
--

CREATE TABLE `categoria` (
  `id_categoria` varchar(10) NOT NULL,
  `nome_categoria` varchar(100) NOT NULL,
  `descricao_categoria` varchar(255) DEFAULT NULL,
  `id_admin` int(11) NOT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categoria`
--

INSERT INTO `categoria` (`id_categoria`, `nome_categoria`, `descricao_categoria`, `id_admin`, `status`) VALUES
('C1', 'Popstickers', 'Tipos do dumplings sem sopa', 1, 1),
('C2', 'Dumplings', 'Dumplings congelados rápidos de preparar com sopa.', 2, 1),
('C4', 'Noodles', 'Various tipos de noodles', 1, 1),
('C5', 'hot dog', 'big ol hogdog\r\n', 1, 1),
('C7', 'massa', 'massa boa', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `cliente`
--

CREATE TABLE `cliente` (
  `id_cliente` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `apelido` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `nif` varchar(9) DEFAULT '999999999',
  `telefone` varchar(30) DEFAULT NULL,
  `palavra_passe` varchar(255) NOT NULL,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cliente`
--

INSERT INTO `cliente` (`id_cliente`, `nome`, `apelido`, `email`, `nif`, `telefone`, `palavra_passe`, `status`) VALUES
(1, 'purab', 'good', 'p@gmail.com', '294837949', '098080809809', '1', 1),
(2, 'nirey', 'god', 'n@gmail.com', '999999999', '098080809809', '1', 0),
(8, 'hel', 'asd', 'h@gmail.com', '999999999', '098080809809', '1', 1),
(9, 'a', 'a', 'a@gmail.com', '999999999', '098080809809', '1', 1),
(10, 'tiago', 'sd', 't@gmail.com', '999999999', '098080809809', '1', 0),
(11, 'rob', 'job', 'r@gmail.com', '999999999', '098080809809', '1', 1),
(12, 'man', 'asdf', 'm@gmail.com', '999999999', '098080809809', '1', 1),
(13, 'hell', 'good', 'i@gmail.com', '999999999', '098080809809', '1', 1),
(16, 'o', 'dd', 'o@gmail.com', '999999999', '098080809809', '1', 1),
(18, 'ui', 'sdf', 'ui@gmail.com', '999999999', '098080809809', '1', 1),
(19, 'r', 'rg', 'pp@gmail.com', '999999999', '098080809809', '1', 1),
(20, 'tt', 'ttt', 'ttt@gmail.com', '999999999', '098080809809', '1', 1),
(21, 'asdf', 'asdf', 'npp@gmail.com', '999999999', '098080809809', '1', 1),
(22, 'rr', 'rr', 'rag@gmail.com', '999999999', '098080809809', '1', 1),
(23, 'old', 'sd', 'uu@gmail.com', '999999999', '098080809809', '1', 1),
(24, 'conty', 'good', 'conty@gmail.com', '999999999', '098080809809', '1', 1),
(25, 'PeePee', 'CacaShart', 'fart@doodooshit.com', '999999999', '305645345345', '1234567890', 0),
(26, 'jijij', 'hi', 'hp@gmail.com', '999999999', '098080809809', '1', 1),
(27, 'new', 'sdf', 'ntt@gmail.com', '999999999', '098080809809', '1', 1),
(28, '', 'd', '', '999999999', '44', '1', 1),
(29, 'niruvrumvrum', 'shrestrumrum', 'niravstha69@gmail.com', '999999999', '67676767676767', '12345678901', 1),
(30, 'kite', 'good', 'kite@gmail.com', '999999999', '09808080980923423423', '1', 1),
(31, 'puu', 'good', 'pu@gmail.com', '999999999', '098080809809', 'purabshrestha', 1),
(32, 'python', 'asdf', 'py@gmail.com', '999999999', '44454545454', 'python', 1),
(33, 'gt', 'gt', 'gt@gmail.com', '999999999', '098080809809', 'python', 1),
(34, 'hyy', 'good', 'hyy@gmail.com', '999999999', '098080809809', 'python', 1),
(35, 'asdfas', 'asdfasdf', 'aasdfa@gmail.com', '999999999', '098080809809', 'safsdfasdfasdf', 1),
(36, 'Psi', 'Psi', 'psi@gmail.com', '999999999', '098080809809asdfasd', 'python', 1),
(37, 'psi', 'Psi', 'psi@gmail.com', '999999999', '53453435234tcwefvsdfvf', 'asdfasdfasdfa', 1),
(38, 'psi', 'Psi', 'psi@gmail.com', '999999999', 'dfgsdfasd', 'aasdfdfgsdfg', 1),
(39, 'whats ', 'up', 'ppp@gmail.com', '999999999', '098080805', 'asdfasdfasdf', 1),
(40, 'nirey', 'asdf', 'ii@gmail.com', '999999999', '305645340', 'hkljhklhlkjh', 1),
(41, '', '', '', '780790877', NULL, '', 1),
(42, 'pad', 'asdf', 'poo@gmail.com', '999999999', '098080809', 'lghgghlhglhg', 1),
(43, '', '', '', '234123412', NULL, '', 1),
(44, 'purab', 'good', 'pttt@gmail.com', '999999999', '098080805', 'asefasdfasdf', 1),
(45, 'pad', 'good', 'pbb@gmail.com', '242342342', '098080804', 'asdfasdfasdfasd', 1),
(46, 'psi_m16', 'psi', 'psi3@gmail.com', '000000000', '098080800', 'python', 1);

-- --------------------------------------------------------

--
-- Table structure for table `codigo_postal_geral`
--

CREATE TABLE `codigo_postal_geral` (
  `codigo_postal` varchar(20) NOT NULL,
  `cidade` varchar(80) NOT NULL,
  `localidade` varchar(80) DEFAULT NULL,
  `pais` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `codigo_postal_geral`
--

INSERT INTO `codigo_postal_geral` (`codigo_postal`, `cidade`, `localidade`, `pais`) VALUES
('124', 'almada', 'amladsf', 'Espanha'),
('2000-800', 'route 66', 'setubal', 'Portugal'),
('2013-05-13', 'oxford', 'ligma town', 'Portugal'),
('205-23177666', 'almada', 'setubal', 'Portugal'),
('205-231f', 'almada', 'setubal', 'Portugal'),
('205-231f234', 'almada', 'setubal', 'Portugal'),
('205-231s', 'sdfasdf', 'wer', 'Portugal'),
('22', 'kaush', 'winerer', 'Portugal'),
('2800255', 'almada', 'setubal', 'Portugal'),
('3333-333', 'almada', 'almada', 'Portugal'),
('34-4', 'almada', 'setubal', 'Espanha'),
('343', 'almada', 'setubal', 'Portugal'),
('34534534', 'route 66', 'setubal', 'Portugal'),
('34567890', 'dfghjkl', 'sdfghjk', 'Portugal'),
('34e4', 'almada', 'setubal', 'Portugal'),
('34e444', 'almada', 'setubal', 'Portugal'),
('34e444dfv', 'almada', 'setubal', 'Portugal'),
('34fg', 'asd', 'setubal', 'Portugal'),
('444', 'sdfasdf', 'wer', 'Portugal'),
('4444-440', 'almada', 'localidae', 'Portugal'),
('4444-444', 'almada', '', 'Portugal'),
('444f', 'almada', 'setubal', 'Portugal'),
('444m', 'almada', 'setubal', 'Portugal'),
('444rt', 'dfg', 'sdfg', 'Portugal'),
('444vb ', 'almada', 'setubal', 'Portugal'),
('454', 'bktp', 'wer', 'Portugal'),
('5555-555', 'almada', 'almada', 'Espanha'),
('56', 'route 66', 'setubal', 'Portugal'),
('57', 'route 66', 'setubal', 'Portugal'),
('9', 'sdfasdf', 'wer', 'Portugal'),
('erer', 'asdf', 'asdf', 'Portugal'),
('k.hfi', 'almada', 'setubal', 'Portugal'),
('SDFGS', 'almada', 'setubal', 'Portugal'),
('SDFGSjio', 'almada', 'setubal', 'Portugal');

-- --------------------------------------------------------

--
-- Table structure for table `encomenda`
--

CREATE TABLE `encomenda` (
  `id_encomenda` int(11) NOT NULL,
  `data_encomenda` date DEFAULT NULL,
  `estado` varchar(30) NOT NULL DEFAULT 'entregue',
  `id_cliente` int(11) NOT NULL,
  `id_admin` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `encomenda`
--

INSERT INTO `encomenda` (`id_encomenda`, `data_encomenda`, `estado`, `id_cliente`, `id_admin`) VALUES
(83, '2026-02-15', 'entregue', 1, NULL),
(84, '2026-02-15', 'entregue', 1, NULL),
(85, '2026-02-15', 'entregue', 1, NULL),
(86, '2026-02-15', 'entregue', 1, NULL),
(87, '2026-02-15', 'entregue', 1, NULL),
(88, '2026-02-15', 'entregue', 1, NULL),
(89, '2026-02-15', 'entregue', 1, NULL),
(90, '2026-02-15', 'entregue', 23, NULL),
(91, '2026-02-15', 'entregue', 23, NULL),
(92, '2026-02-15', 'entregue', 24, NULL),
(93, '2026-02-15', 'entregue', 24, NULL),
(94, '2026-02-15', 'entregue', 24, NULL),
(95, '2026-02-18', 'entregue', 1, NULL),
(96, '2026-02-18', 'entregue', 1, NULL),
(97, '2026-02-18', 'entregue', 25, NULL),
(98, '2026-02-19', 'entregue', 26, NULL),
(99, '2026-02-19', 'entregue', 1, NULL),
(100, '2026-02-23', 'entregue', 1, NULL),
(101, '2026-02-24', 'entregue', 27, NULL),
(102, '2026-02-24', 'entregue', 1, NULL),
(103, '2026-02-24', 'entregue', 1, NULL),
(104, '2026-02-24', 'entregue', 1, NULL),
(105, '2026-02-24', 'entregue', 1, NULL),
(106, '2026-02-24', 'entregue', 1, NULL),
(107, '2026-02-24', 'entregue', 1, NULL),
(108, '2026-02-24', 'entregue', 1, NULL),
(109, '2026-02-24', 'entregue', 1, NULL),
(110, '2026-02-24', 'entregue', 1, NULL),
(111, '2026-02-24', 'entregue', 1, NULL),
(112, '2026-02-24', 'entregue', 1, NULL),
(113, '2026-02-24', 'entregue', 1, NULL),
(114, '2026-02-24', 'entregue', 1, NULL),
(115, '2026-02-24', 'entregue', 28, NULL),
(116, '2026-02-24', 'entregue', 28, NULL),
(117, '2026-02-24', 'entregue', 28, NULL),
(118, '2026-02-25', 'entregue', 28, NULL),
(119, '2026-02-25', 'entregue', 28, NULL),
(120, '2026-02-25', 'entregue', 1, NULL),
(121, '2026-02-25', 'entregue', 1, NULL),
(122, '2026-02-25', 'entregue', 1, NULL),
(123, '2026-02-25', 'entregue', 1, NULL),
(127, '2026-02-25', 'entregue', 1, NULL),
(128, '2026-02-25', 'entregue', 1, NULL),
(129, '2026-02-25', 'entregue', 1, NULL),
(130, '2026-02-25', 'entregue', 1, NULL),
(131, '2026-02-25', 'entregue', 1, NULL),
(132, '2026-02-25', 'entregue', 1, NULL),
(133, '2026-02-25', 'entregue', 1, NULL),
(134, '2026-02-25', 'entregue', 1, NULL),
(137, '2026-02-25', 'entregue', 1, NULL),
(141, '2026-02-25', 'entregue', 1, NULL),
(144, '2026-02-25', 'entregue', 1, NULL),
(146, '2026-02-25', 'entregue', 1, NULL),
(147, '2026-02-25', 'entregue', 1, NULL),
(148, '2026-02-25', 'entregue', 1, NULL),
(149, '2026-02-25', 'entregue', 29, NULL),
(150, '2026-02-25', 'entregue', 29, NULL),
(151, '2026-02-25', 'entregue', 29, NULL),
(152, '2026-02-25', 'entregue', 29, NULL),
(153, '2026-02-26', 'Pendente', 29, NULL),
(154, '2026-02-26', 'Pendente', 35, NULL),
(155, '2026-02-26', 'Pendente', 35, NULL),
(156, '2026-02-26', 'Pendente', 35, NULL),
(157, '2026-02-26', 'Pendente', 35, NULL),
(158, '2026-02-26', 'Entregue', 35, NULL),
(159, '2026-02-26', 'Entregue', 33, NULL),
(160, '2026-02-26', 'Entregue', 1, NULL),
(161, '2026-02-26', 'Entregue', 1, NULL),
(162, '2026-02-26', 'Entregue', 1, NULL),
(163, '2026-02-26', 'Entregue', 1, NULL),
(164, '2026-02-26', 'Entregue', 1, NULL),
(165, '2026-02-26', 'Entregue', 1, NULL),
(166, '2026-02-26', 'Entregue', 36, NULL),
(167, '2026-02-26', 'Entregue', 39, NULL),
(168, '2026-02-26', 'Entregue', 40, NULL),
(169, '2026-02-26', 'Entregue', 42, NULL),
(170, '2026-02-26', 'Entregue', 44, NULL),
(171, '2026-02-26', 'Entregue', 44, NULL),
(172, '2026-02-26', 'Entregue', 45, NULL),
(173, '2026-02-27', 'Entregue', 46, NULL),
(174, '2026-02-27', 'Entregue', 46, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `encomenda_produto`
--

CREATE TABLE `encomenda_produto` (
  `id_encomenda_produto` int(11) NOT NULL,
  `id_encomenda` int(11) NOT NULL,
  `id_produto` varchar(50) NOT NULL,
  `quantidade` int(11) NOT NULL,
  `preco_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `encomenda_produto`
--

INSERT INTO `encomenda_produto` (`id_encomenda_produto`, `id_encomenda`, `id_produto`, `quantidade`, `preco_unitario`) VALUES
(34, 83, 'P1', 10, 250.00),
(35, 83, 'P3', 1, 150.00),
(36, 87, 'P3', 2, 150.00),
(37, 88, 'P1', 1, 250.00),
(38, 90, 'P1', 1, 250.00),
(39, 90, 'P2', 1, 200.00),
(40, 91, 'P5', 1, 300.00),
(41, 91, 'P6', 1, 20.00),
(42, 92, 'P1', 3, 250.00),
(43, 92, 'P4', 1, 140.00),
(44, 93, 'P8', 6, 15.00),
(45, 93, 'P3', 6, 150.00),
(46, 93, 'P4', 2, 140.00),
(47, 93, 'P5', 3, 300.00),
(48, 94, 'P3', 1, 150.00),
(49, 95, 'P3', 2, 150.00),
(50, 95, 'P4', 1, 140.00),
(51, 96, 'P4', 1, 140.00),
(53, 97, 'P5', 1, 300.00),
(54, 97, 'P6', 1, 20.00),
(55, 98, 'P1', 1, 250.00),
(56, 99, 'P4', 1, 140.00),
(57, 100, 'P1', 1, 250.00),
(58, 101, 'P1', 1, 250.00),
(59, 102, 'P2', 1, 200.00),
(60, 103, 'P2', 1, 200.00),
(61, 104, 'P4', 1, 140.00),
(62, 105, 'P2', 1, 200.00),
(63, 105, 'P1', 2, 250.00),
(64, 105, 'P3', 1, 150.00),
(67, 127, 'P2', 2, 200.00),
(68, 129, 'P3', 1, 150.00),
(69, 134, 'P3', 1, 150.00),
(74, 147, 'P3', 1, 150.00),
(75, 149, 'P2', 1, 200.00),
(76, 149, 'P7', 1, 25.00),
(77, 149, 'P5', 3, 300.00),
(78, 152, 'P1', 1, 250.00),
(79, 152, 'P4', 1, 140.00),
(80, 152, 'P6', 1, 20.00),
(81, 152, 'P5', 1, 300.00),
(82, 152, 'P3', 1, 150.00),
(83, 153, 'P5', 1, 300.00),
(84, 153, 'P4', 1, 140.00),
(85, 153, 'P3', 7, 150.00),
(86, 153, 'P2', 2, 200.00),
(87, 153, 'P1', 1, 250.00),
(88, 153, 'P8', 1, 15.00),
(89, 154, 'P2', 1, 200.00),
(90, 154, 'P4', 1, 140.00),
(91, 157, 'P3', 1, 150.00),
(92, 158, 'P2', 1, 200.00),
(93, 159, 'P3', 2, 150.00),
(100, 160, 'P2', 1, 200.00),
(101, 161, 'P4', 1, 140.00),
(102, 162, 'P2', 3, 200.00),
(103, 162, 'P3', 2, 150.00),
(104, 163, 'P2', 1, 200.00),
(105, 164, 'P1', 1, 250.00),
(106, 166, 'P3', 3, 150.00),
(107, 166, 'P7', 3, 25.00),
(108, 167, 'P1', 1, 250.00),
(109, 168, 'P1', 1, 250.00),
(110, 169, 'P3', 1, 150.00),
(111, 170, 'P4', 1, 140.00),
(112, 172, 'P4', 1, 140.00),
(113, 173, 'P7', 3, 25.00),
(114, 174, 'P2', 2, 200.00);

-- --------------------------------------------------------

--
-- Table structure for table `endereco`
--

CREATE TABLE `endereco` (
  `id_endereco` int(11) NOT NULL,
  `rua` varchar(150) NOT NULL,
  `codigo_postal` varchar(20) NOT NULL,
  `id_cliente` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `endereco`
--

INSERT INTO `endereco` (`id_endereco`, `rua`, `codigo_postal`, `id_cliente`) VALUES
(66, 'rua ', '2000-800', 1),
(104, 'rua cmdt', '444rt', 24),
(107, 'hfrg', '34567890', 25),
(108, 'rua cmdt', '205-23177666', 26),
(117, 'rua das flores', '124', 28),
(118, 'rua das flores', '124', 28),
(119, 'rua das futo', '444', 28),
(120, 'area 67', '2013-05-13', 29),
(121, 'area 67', '2013-05-13', 29),
(122, 'area 67', '2013-05-13', 29),
(123, 'new guy', '4444-440', 35),
(124, 'new guy', '4444-440', 35),
(125, 'new guy', '4444-440', 35),
(126, 'new guy', '4444-444', 33),
(127, 'Rua das flores', '3333-333', 36),
(128, 'new guy', '4444-444', 39),
(129, 'new guy', '4444-444', 40),
(130, 'new guy', '4444-444', 42),
(131, 'new guy', '4444-444', 44),
(132, 'new guy', '4444-444', 45),
(133, 'rua das flores', '5555-555', 46);

-- --------------------------------------------------------

--
-- Table structure for table `entrega`
--

CREATE TABLE `entrega` (
  `id_entrega` int(11) NOT NULL,
  `id_encomenda` int(11) NOT NULL,
  `id_endereco` int(11) NOT NULL,
  `estado` varchar(50) NOT NULL DEFAULT 'pendente',
  `tracking_code` varchar(100) DEFAULT NULL,
  `data_envio` datetime DEFAULT NULL,
  `data_entrega` datetime DEFAULT NULL,
  `data_criacao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `entrega`
--

INSERT INTO `entrega` (`id_entrega`, `id_encomenda`, `id_endereco`, `estado`, `tracking_code`, `data_envio`, `data_entrega`, `data_criacao`) VALUES
(72, 94, 104, 'Pendente', 'TK94', NULL, NULL, '2026-02-15 23:42:31'),
(75, 97, 107, 'Pendente', 'TK97', NULL, NULL, '2026-02-18 15:05:10'),
(76, 98, 108, 'Pendente', 'TK98', NULL, NULL, '2026-02-19 12:37:29'),
(84, 106, 66, 'Pendente', 'TK106', NULL, NULL, '2026-02-24 20:48:42'),
(85, 107, 66, 'Pendente', 'TK107', NULL, NULL, '2026-02-24 20:48:51'),
(86, 108, 66, 'Pendente', 'TK108', NULL, NULL, '2026-02-24 20:49:14'),
(87, 109, 66, 'Pendente', 'TK109', NULL, NULL, '2026-02-24 20:51:41'),
(88, 110, 66, 'Pendente', 'TK110', NULL, NULL, '2026-02-24 20:51:43'),
(89, 111, 66, 'Pendente', 'TK111', NULL, NULL, '2026-02-24 20:53:15'),
(90, 112, 66, 'Pendente', 'TK112', NULL, NULL, '2026-02-24 20:57:48'),
(91, 113, 66, 'Pendente', 'TK113', NULL, NULL, '2026-02-24 20:58:02'),
(92, 114, 66, 'Pendente', 'TK114', NULL, NULL, '2026-02-24 21:03:29'),
(95, 117, 117, 'Pendente', 'TK117', NULL, NULL, '2026-02-24 21:10:41'),
(96, 118, 118, 'Pendente', 'TK118', NULL, NULL, '2026-02-25 14:57:16'),
(97, 119, 119, 'Pendente', 'TK119', NULL, NULL, '2026-02-25 19:41:37'),
(98, 120, 66, 'Pendente', 'TK120', NULL, NULL, '2026-02-25 20:43:39'),
(99, 121, 66, 'Pendente', 'TK121', NULL, NULL, '2026-02-25 20:47:45'),
(100, 122, 66, 'Pendente', 'TK122', NULL, NULL, '2026-02-25 20:50:03'),
(101, 123, 66, 'Pendente', 'TK123', NULL, NULL, '2026-02-25 20:50:04'),
(102, 127, 66, 'Pendente', 'TK127', NULL, NULL, '2026-02-25 20:55:05'),
(103, 128, 66, 'Pendente', 'TK128', NULL, NULL, '2026-02-25 20:56:16'),
(104, 129, 66, 'Pendente', 'TK129', NULL, NULL, '2026-02-25 20:56:29'),
(105, 130, 66, 'Pendente', 'TK130', NULL, NULL, '2026-02-25 21:00:29'),
(106, 131, 66, 'Pendente', 'TK131', NULL, NULL, '2026-02-25 21:00:32'),
(107, 132, 66, 'Pendente', 'TK132', NULL, NULL, '2026-02-25 21:00:33'),
(108, 133, 66, 'Pendente', 'TK133', NULL, NULL, '2026-02-25 21:03:55'),
(109, 134, 66, 'Pendente', 'TK134', NULL, NULL, '2026-02-25 21:04:26'),
(112, 137, 66, 'Pendente', 'TK137', NULL, NULL, '2026-02-25 21:09:19'),
(116, 141, 66, 'Pendente', 'TK141', NULL, NULL, '2026-02-25 21:12:45'),
(119, 144, 66, 'Pendente', 'TK144', NULL, NULL, '2026-02-25 21:13:29'),
(121, 146, 66, 'Pendente', 'TK146', NULL, NULL, '2026-02-25 21:13:58'),
(122, 147, 66, 'Pendente', 'TK147', NULL, NULL, '2026-02-25 21:14:48'),
(123, 148, 66, 'Pendente', 'TK148', NULL, NULL, '2026-02-25 21:14:57'),
(124, 149, 120, 'pago', 'TK149', NULL, NULL, '2026-02-25 21:47:46'),
(125, 150, 121, 'pago', 'TK150', NULL, NULL, '2026-02-25 21:48:05'),
(126, 151, 122, 'pago', 'TK151', NULL, NULL, '2026-02-25 21:48:24'),
(127, 152, 120, 'pago', 'TK152', NULL, NULL, '2026-02-25 21:49:19'),
(128, 153, 120, 'pago', 'TK153', NULL, NULL, '2026-02-26 10:39:40'),
(129, 154, 123, 'Entregue', 'TK154', NULL, NULL, '2026-02-26 20:50:37'),
(130, 155, 124, 'Entregue', 'TK155', NULL, NULL, '2026-02-26 20:50:48'),
(131, 156, 125, 'Entregue', 'TK156', NULL, NULL, '2026-02-26 20:50:51'),
(132, 157, 123, 'Entregue', 'TK157', NULL, NULL, '2026-02-26 20:51:30'),
(133, 158, 123, 'Entregue', 'TK158', NULL, NULL, '2026-02-26 21:02:02'),
(134, 159, 126, 'Entregue', 'TK159', NULL, NULL, '2026-02-26 21:16:21'),
(135, 160, 66, 'Entregue', 'TK160', NULL, NULL, '2026-02-26 21:36:33'),
(136, 161, 66, 'Entregue', 'TK161', NULL, NULL, '2026-02-26 21:42:35'),
(137, 162, 66, 'Entregue', 'TK162', NULL, NULL, '2026-02-26 22:19:43'),
(138, 163, 66, 'Entregue', 'TK163', NULL, NULL, '2026-02-26 22:20:49'),
(139, 164, 66, 'Entregue', 'TK164', NULL, NULL, '2026-02-26 22:25:48'),
(140, 165, 66, 'Entregue', 'TK165', NULL, NULL, '2026-02-26 22:26:06'),
(141, 166, 127, 'Entregue', 'TK166', NULL, NULL, '2026-02-26 22:48:15'),
(142, 167, 128, 'Entregue', 'TK167', NULL, NULL, '2026-02-26 22:52:04'),
(143, 168, 129, 'Entregue', 'TK168', NULL, NULL, '2026-02-26 22:57:10'),
(144, 169, 130, 'Entregue', 'TK169', NULL, NULL, '2026-02-26 23:01:39'),
(145, 170, 131, 'Entregue', 'TK170', NULL, NULL, '2026-02-26 23:03:19'),
(146, 171, 131, 'Entregue', 'TK171', NULL, NULL, '2026-02-26 23:05:59'),
(147, 172, 132, 'Entregue', 'TK172', NULL, NULL, '2026-02-26 23:06:29'),
(148, 173, 133, 'Entregue', 'TK173', NULL, NULL, '2026-02-27 23:05:05'),
(149, 174, 133, 'Entregue', 'TK174', NULL, NULL, '2026-02-27 23:07:16');

-- --------------------------------------------------------

--
-- Table structure for table `pagamento`
--

CREATE TABLE `pagamento` (
  `id_pagamento` int(11) NOT NULL,
  `id_encomenda` int(11) NOT NULL,
  `metodo` varchar(50) NOT NULL,
  `estado` varchar(50) NOT NULL DEFAULT 'paid',
  `valor` decimal(10,2) NOT NULL,
  `data_pagamento` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pagamento`
--

INSERT INTO `pagamento` (`id_pagamento`, `id_encomenda`, `metodo`, `estado`, `valor`, `data_pagamento`) VALUES
(74, 83, 'mbway', 'paid', 3259.50, '2026-03-15 00:00:00'),
(75, 84, 'mbway', 'paid', 0.00, '2026-01-15 00:00:00'),
(76, 85, 'mbway', 'paid', 0.00, '2026-02-15 00:00:00'),
(77, 86, 'mbway', 'paid', 0.00, '2026-02-15 00:00:00'),
(78, 87, 'credit_card', 'paid', 369.00, '2026-02-15 00:00:00'),
(79, 88, 'paypal', 'paid', 307.50, '2026-02-15 00:00:00'),
(80, 89, 'paypal', 'paid', 0.00, '2026-02-15 00:00:00'),
(81, 90, 'mbway', 'paid', 553.50, '2026-02-15 00:00:00'),
(82, 91, 'paypal', 'paid', 393.60, '2026-02-15 00:00:00'),
(83, 92, 'paypal', 'paid', 1094.70, '2026-02-15 00:00:00'),
(84, 93, 'credit_card', 'paid', 2669.10, '2026-02-15 00:00:00'),
(85, 94, 'credit_card', 'paid', 184.50, '2026-02-15 00:00:00'),
(107, 95, 'paypal', 'paid', 541.20, '2026-02-18 00:00:00'),
(108, 96, 'credit_card', 'paid', 172.20, '2026-02-18 00:00:00'),
(109, 97, 'credit_card', 'paid', 435.42, '2026-02-18 00:00:00'),
(110, 98, 'paypal', 'paid', 307.50, '2026-02-19 00:00:00'),
(111, 99, 'mbway', 'paid', 172.20, '2026-02-19 00:00:00'),
(112, 100, 'paypal', 'paid', 307.50, '2026-02-23 00:00:00'),
(113, 101, 'paypal', 'paid', 307.50, '2026-02-24 00:00:00'),
(114, 102, 'mbway', 'paid', 246.00, '2026-02-24 00:00:00'),
(115, 103, 'paypal', 'Pendente', 246.00, '2026-02-24 00:00:00'),
(116, 104, 'paypal', 'Pendente', 172.20, '2026-02-24 00:00:00'),
(117, 105, 'paypal', 'paid', 1045.50, '2026-02-24 00:00:00'),
(118, 106, 'paypal', 'paid', 0.00, '2026-02-24 00:00:00'),
(119, 107, 'paypal', 'paid', 0.00, '2026-02-24 00:00:00'),
(120, 108, 'paypal', 'paid', 307.50, '2026-02-24 00:00:00'),
(121, 109, 'paypal', 'paid', 0.00, '2026-02-24 00:00:00'),
(122, 110, 'paypal', 'paid', 0.00, '2026-02-24 00:00:00'),
(123, 111, 'paypal', 'paid', 172.20, '2026-02-24 00:00:00'),
(124, 112, 'paypal', 'paid', 0.00, '2026-02-24 00:00:00'),
(125, 113, 'mbway', 'paid', 246.00, '2026-02-24 00:00:00'),
(126, 114, 'mbway', 'paid', 0.00, '2026-02-24 00:00:00'),
(127, 115, 'paypal', 'paid', 307.50, '2026-02-24 00:00:00'),
(128, 116, 'paypal', 'paid', 0.00, '2026-02-24 00:00:00'),
(129, 117, 'paypal', 'paid', 172.20, '2026-02-24 00:00:00'),
(130, 118, 'paypal', 'paid', 0.00, '2026-02-25 00:00:00'),
(131, 119, 'credit_card', 'paid', 0.00, '2026-02-25 00:00:00'),
(132, 120, 'credit_card', 'paid', 369.00, '2026-02-25 00:00:00'),
(133, 121, 'mbway', 'paid', 1968.00, '2026-02-25 00:00:00'),
(134, 122, 'mbway', 'paid', 0.00, '2026-02-25 00:00:00'),
(135, 123, 'mbway', 'paid', 0.00, '2026-02-25 00:00:00'),
(136, 127, 'paypal', 'paid', 492.00, '2026-02-25 00:00:00'),
(137, 128, 'paypal', 'paid', 0.00, '2026-02-25 00:00:00'),
(138, 129, 'mbway', 'paid', 184.50, '2026-02-25 00:00:00'),
(139, 130, 'mbway', 'paid', 0.00, '2026-02-25 00:00:00'),
(140, 131, 'mbway', 'paid', 0.00, '2026-02-25 00:00:00'),
(141, 132, 'mbway', 'paid', 0.00, '2026-02-25 00:00:00'),
(142, 133, 'mbway', 'paid', 0.00, '2026-02-25 00:00:00'),
(143, 134, 'credit_card', 'paid', 184.50, '2026-02-25 00:00:00'),
(146, 137, 'credit_card', 'paid', 0.00, '2026-02-25 00:00:00'),
(150, 141, 'credit_card', 'paid', 0.00, '2026-02-25 00:00:00'),
(153, 144, 'paypal', 'paid', 0.00, '2026-02-25 00:00:00'),
(155, 146, 'credit_card', 'paid', 0.00, '2026-02-25 00:00:00'),
(156, 147, 'paypal', 'paid', 184.50, '2026-02-25 00:00:00'),
(157, 148, 'paypal', 'paid', 0.00, '2026-02-25 00:00:00'),
(158, 149, 'paypal', 'pago', 1383.75, '2026-02-25 00:00:00'),
(159, 150, 'paypal', 'pago', 0.00, '2026-02-25 00:00:00'),
(160, 151, 'paypal', 'pago', 0.00, '2026-02-25 00:00:00'),
(161, 152, 'mbway', 'pago', 1057.80, '2026-02-25 00:00:00'),
(162, 153, 'paypal', 'pago', 2650.65, '2026-02-26 00:00:00'),
(163, 154, 'paypal', 'pago', 418.20, '2026-02-26 00:00:00'),
(164, 155, 'paypal', 'pago', 0.00, '2026-02-26 00:00:00'),
(165, 156, 'paypal', 'pago', 0.00, '2026-02-26 00:00:00'),
(166, 157, 'paypal', 'pago', 184.50, '2026-02-26 00:00:00'),
(167, 158, 'paypal', 'pago', 246.00, '2026-02-26 00:00:00'),
(168, 159, 'paypal', 'pago', 369.00, '2026-02-26 00:00:00'),
(169, 160, 'paypal', 'pago', 246.00, '2026-02-26 00:00:00'),
(170, 161, 'paypal', 'pago', 172.20, '2026-02-26 00:00:00'),
(171, 162, 'paypal', 'pago', 1107.00, '2026-02-26 00:00:00'),
(172, 163, 'paypal', 'pago', 246.00, '2026-02-26 00:00:00'),
(173, 164, 'paypal', 'pago', 307.50, '2026-02-26 00:00:00'),
(174, 165, 'paypal', 'pago', 0.00, '2026-02-26 00:00:00'),
(175, 166, 'paypal', 'pago', 645.75, '2026-02-26 00:00:00'),
(176, 167, 'paypal', 'pago', 307.50, '2026-02-26 00:00:00'),
(177, 168, 'paypal', 'pago', 307.50, '2026-02-26 00:00:00'),
(178, 169, 'mbway', 'pago', 184.50, '2026-02-26 00:00:00'),
(179, 170, 'paypal', 'pago', 172.20, '2026-02-26 00:00:00'),
(180, 171, 'paypal', 'pago', 0.00, '2026-02-26 00:00:00'),
(181, 172, 'paypal', 'pago', 172.20, '2026-02-26 00:00:00'),
(182, 173, 'paypal', 'pago', 92.25, '2026-02-27 00:00:00'),
(183, 174, 'paypal', 'pago', 492.00, '2026-02-27 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `produto`
--

CREATE TABLE `produto` (
  `id_produto` varchar(10) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `descricao_produto` varchar(255) DEFAULT NULL,
  `preco` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `id_categoria` varchar(10) NOT NULL,
  `id_admin` int(11) NOT NULL,
  `vendido` int(11) DEFAULT 0,
  `status` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produto`
--

INSERT INTO `produto` (`id_produto`, `nome`, `descricao_produto`, `preco`, `stock`, `id_categoria`, `id_admin`, `vendido`, `status`) VALUES
('P1', 'Porco clássica (50 unidades)', 'dumplings congelados de frango, 50 unidades', 250.00, 4, 'C7', 1, 11, 1),
('P2', 'Frango Salgado (50 unid)', 'dumplings congelados vegetarianos, 50 unidades', 200.00, 4, 'C2', 1, 17, 1),
('P3', 'Camarão e Carne Suína (50 unid)', 'dumplings camarao e carne 50 unid', 150.00, 10, 'C2', 2, 34, 1),
('P4', 'Vegano (40 unidades)', 'Dumplings vegano sem carne', 140.00, 5, 'C2', 2, 12, 1),
('P5', 'Potstickers (50 pc) - Frango Clássico', 'Potstickers (50 pc) - Frango Clássico saboroso', 300.00, 5, 'C1', 2, 9, 1),
('P6', 'Macarrão de Carne Refogada', 'Macarrão de carne refogada com carne de vaca e molho de tomate com sobor de asia', 20.00, 7, 'C4', 2, 2, 1),
('P7', 'Macarrão com óleo de cebolinha ', 'Macarrão carameliza com oleo de cebola', 25.00, 13, 'C4', 2, 7, 1),
('P8', 'Macarrão Dan Dan picante', 'Muito picante cuidade!', 15.00, 39, 'C4', 2, 7, 1),
('P9', 'MASSA', 'massa boa', 45.00, 12, 'C4', 1, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `produto_imagem`
--

CREATE TABLE `produto_imagem` (
  `id_imagem` int(11) NOT NULL,
  `id_produto` varchar(10) NOT NULL,
  `caminho_imagem` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produto_imagem`
--

INSERT INTO `produto_imagem` (`id_imagem`, `id_produto`, `caminho_imagem`) VALUES
(2, 'P2', 'img/p2.webp'),
(3, 'P3', 'img/p3.webp'),
(4, 'P4', 'img/p4.webp'),
(5, 'P5', 'img/p5.webp'),
(8, 'P6', 'img/p6.webp'),
(9, 'P7', 'img/p7.webp'),
(10, 'P8', 'img/p8.webp'),
(23, 'P1', 'img/p1.webp'),
(24, 'P9', 'img/1772236952_fav.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `carrinho`
--
ALTER TABLE `carrinho`
  ADD PRIMARY KEY (`id_carrinho`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indexes for table `carrinho_produto`
--
ALTER TABLE `carrinho_produto`
  ADD PRIMARY KEY (`cart_log_id`),
  ADD UNIQUE KEY `uq_cart_prod` (`id_carrinho`,`id_produto`),
  ADD KEY `id_produto` (`id_produto`);

--
-- Indexes for table `categoria`
--
ALTER TABLE `categoria`
  ADD PRIMARY KEY (`id_categoria`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indexes for table `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indexes for table `codigo_postal_geral`
--
ALTER TABLE `codigo_postal_geral`
  ADD PRIMARY KEY (`codigo_postal`);

--
-- Indexes for table `encomenda`
--
ALTER TABLE `encomenda`
  ADD PRIMARY KEY (`id_encomenda`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indexes for table `encomenda_produto`
--
ALTER TABLE `encomenda_produto`
  ADD PRIMARY KEY (`id_encomenda_produto`),
  ADD KEY `fk_encomenda` (`id_encomenda`),
  ADD KEY `fk_produto` (`id_produto`);

--
-- Indexes for table `endereco`
--
ALTER TABLE `endereco`
  ADD PRIMARY KEY (`id_endereco`),
  ADD KEY `codigo_postal` (`codigo_postal`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indexes for table `entrega`
--
ALTER TABLE `entrega`
  ADD PRIMARY KEY (`id_entrega`),
  ADD KEY `fk_entrega_encomenda` (`id_encomenda`),
  ADD KEY `fk_entrega_endereco` (`id_endereco`);

--
-- Indexes for table `pagamento`
--
ALTER TABLE `pagamento`
  ADD PRIMARY KEY (`id_pagamento`),
  ADD KEY `fk_pagamento_encomenda` (`id_encomenda`);

--
-- Indexes for table `produto`
--
ALTER TABLE `produto`
  ADD PRIMARY KEY (`id_produto`),
  ADD KEY `id_categoria` (`id_categoria`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indexes for table `produto_imagem`
--
ALTER TABLE `produto_imagem`
  ADD PRIMARY KEY (`id_imagem`),
  ADD KEY `id_produto` (`id_produto`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `carrinho`
--
ALTER TABLE `carrinho`
  MODIFY `id_carrinho` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `carrinho_produto`
--
ALTER TABLE `carrinho_produto`
  MODIFY `cart_log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=194;

--
-- AUTO_INCREMENT for table `cliente`
--
ALTER TABLE `cliente`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `encomenda`
--
ALTER TABLE `encomenda`
  MODIFY `id_encomenda` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=175;

--
-- AUTO_INCREMENT for table `encomenda_produto`
--
ALTER TABLE `encomenda_produto`
  MODIFY `id_encomenda_produto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `endereco`
--
ALTER TABLE `endereco`
  MODIFY `id_endereco` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=134;

--
-- AUTO_INCREMENT for table `entrega`
--
ALTER TABLE `entrega`
  MODIFY `id_entrega` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=150;

--
-- AUTO_INCREMENT for table `pagamento`
--
ALTER TABLE `pagamento`
  MODIFY `id_pagamento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=184;

--
-- AUTO_INCREMENT for table `produto_imagem`
--
ALTER TABLE `produto_imagem`
  MODIFY `id_imagem` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carrinho`
--
ALTER TABLE `carrinho`
  ADD CONSTRAINT `carrinho_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`);

--
-- Constraints for table `carrinho_produto`
--
ALTER TABLE `carrinho_produto`
  ADD CONSTRAINT `carrinho_produto_ibfk_1` FOREIGN KEY (`id_carrinho`) REFERENCES `carrinho` (`id_carrinho`),
  ADD CONSTRAINT `carrinho_produto_ibfk_2` FOREIGN KEY (`id_produto`) REFERENCES `produto` (`id_produto`);

--
-- Constraints for table `categoria`
--
ALTER TABLE `categoria`
  ADD CONSTRAINT `categoria_ibfk_1` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`);

--
-- Constraints for table `encomenda`
--
ALTER TABLE `encomenda`
  ADD CONSTRAINT `encomenda_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`),
  ADD CONSTRAINT `encomenda_ibfk_2` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`);

--
-- Constraints for table `encomenda_produto`
--
ALTER TABLE `encomenda_produto`
  ADD CONSTRAINT `fk_encomenda` FOREIGN KEY (`id_encomenda`) REFERENCES `encomenda` (`id_encomenda`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_produto` FOREIGN KEY (`id_produto`) REFERENCES `produto` (`id_produto`) ON DELETE CASCADE;

--
-- Constraints for table `endereco`
--
ALTER TABLE `endereco`
  ADD CONSTRAINT `endereco_ibfk_1` FOREIGN KEY (`codigo_postal`) REFERENCES `codigo_postal_geral` (`codigo_postal`),
  ADD CONSTRAINT `endereco_ibfk_2` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`);

--
-- Constraints for table `entrega`
--
ALTER TABLE `entrega`
  ADD CONSTRAINT `fk_entrega_encomenda` FOREIGN KEY (`id_encomenda`) REFERENCES `encomenda` (`id_encomenda`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_entrega_endereco` FOREIGN KEY (`id_endereco`) REFERENCES `endereco` (`id_endereco`) ON DELETE CASCADE;

--
-- Constraints for table `pagamento`
--
ALTER TABLE `pagamento`
  ADD CONSTRAINT `fk_pagamento_encomenda` FOREIGN KEY (`id_encomenda`) REFERENCES `encomenda` (`id_encomenda`) ON DELETE CASCADE;

--
-- Constraints for table `produto`
--
ALTER TABLE `produto`
  ADD CONSTRAINT `produto_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categoria` (`id_categoria`),
  ADD CONSTRAINT `produto_ibfk_2` FOREIGN KEY (`id_admin`) REFERENCES `admin` (`id_admin`);

--
-- Constraints for table `produto_imagem`
--
ALTER TABLE `produto_imagem`
  ADD CONSTRAINT `produto_imagem_ibfk_1` FOREIGN KEY (`id_produto`) REFERENCES `produto` (`id_produto`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
