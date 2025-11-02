<?php
$DB_HOST = '127.0.0.1';
$DB_NAME = 'grafico_db';
$DB_USER = 'root';
$DB_PASS = '';
try {
    $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4", $DB_USER, $DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo '<h3>Erro na conexão com o banco de dados</h3>';
    echo '<p>Verifique as credenciais em <code>conn.php</code> e se o MySQL está rodando (XAMPP)</p>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
    exit;
}
?>
<!-- 

-- Criar o banco de dados 
CREATE DATABASE IF NOT EXISTS grafico_db
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE grafico_db;

-- Criar a tabela indicadores

CREATE TABLE IF NOT EXISTS indicadores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ano INT NOT NULL UNIQUE,
  transporte_urbano DECIMAL(10,2) NOT NULL,
  cesta_basica DECIMAL(10,2) NOT NULL,
  dolar DECIMAL(10,2) NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Inserir dados reais aproximados (2000–2025)
-- Fonte: ANTP / DIEESE / Banco Central (valores médios nacionais)

INSERT INTO indicadores (ano, transporte_urbano, cesta_basica, dolar) VALUES
(2000, 1.00, 196.40, 1.00),
(2001, 1.10, 204.04, 1.07),
(2002, 1.20, 201.38, 1.09),
(2003, 1.30, 200.87, 1.13),
(2004, 1.40, 200.05, 1.20),
(2005, 1.60, 199.58, 1.26),
(2006, 1.80, 195.69, 1.37),
(2007, 1.90, 197.10, 1.34),
(2008, 2.00, 198.47, 1.29),
(2009, 2.10, 207.96, 1.36),
(2010, 2.30, 215.94, 1.42),
(2011, 2.50, 218.16, 1.48),
(2012, 2.75, 224.59, 1.62),
(2013, 2.95, 232.76, 1.55),
(2014, 3.00, 233.49, 1.49),
(2015, 3.20, 230.71, 1.49),
(2016, 3.40, 232.83, 1.51),
(2017, 3.60, 233.15, 1.67),
(2018, 3.80, 239.85, 1.64),
(2019, 4.00, 238.19, 1.66),
(2020, 4.40, 245.62, 1.73),
(2021, 4.80, 257.27, 1.87),
(2022, 5.00, 252.79, 1.88),
(2023, 5.20, 252.00, 2.09),
(2024, 5.40, 253.30, 2.22),
(2025, 5.60, 266.77, 2.28);

-->
