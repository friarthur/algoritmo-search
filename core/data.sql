-- Active: 1732501947506@@127.0.0.1@3306@algoritmo
CREATE DATABASE algoritmo;
use algoritmo;
CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  address VARCHAR(255),
  category VARCHAR(80),
  lat DECIMAL(10,8) NOT NULL,
  lng DECIMAL(11,8) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_lat_lng (lat, lng)
);
INSERT INTO services (name, address, category, lat, lng)
VALUES
('Barbearia Central', 'Rua A, 123, Cidade', 'Barbearia', -23.550520, -46.633308),
('Cabeleireiro Bela', 'Av B, 45', 'Cabeleireiro', -23.548000, -46.632000);
INSERT INTO services (name, address, category, lat, lng)
VALUES
('Barbearia Porto Bela', 'Av. Ipiranga, 1000, Porto Alegre', 'Barbearia', -30.0346, -51.2177),
('Cabeleireiro Glam', 'Rua Riachuelo, 250, Porto Alegre', 'Cabeleireiro', -30.0325, -51.2290),
('Academia Vida Saudável', 'Av. Protásio Alves, 1500, Porto Alegre', 'Academia', -30.0368, -51.2102),
('Padaria Pão Quente', 'Rua Voluntários da Pátria, 500, Porto Alegre', 'Padaria', -30.0312, -51.2250),
('Restaurante Sabor Gaúcho', 'Av. Goethe, 1200, Porto Alegre', 'Restaurante', -30.0380, -51.2155),
('Cafeteria Aroma & Sabor', 'Rua Domingos Martins, 300, Porto Alegre', 'Cafeteria', -30.0350, -51.2200);

DESCRIBE services;
