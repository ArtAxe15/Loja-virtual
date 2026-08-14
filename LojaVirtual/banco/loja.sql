CREATE DATABASE IF NOT EXISTS loja_virtual;
USE loja_virtual;

CREATE TABLE usuario (
 id_usuario INT AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 senha VARCHAR(255) NOT NULL
);

CREATE TABLE categoria (
 id_categoria INT AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE produto (
 id_produto INT AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(100) NOT NULL,
 descricao VARCHAR(255),
 preco DECIMAL(10,2) NOT NULL,
 estoque INT NOT NULL,
 id_categoria INT NOT NULL,
 FOREIGN KEY (id_categoria) REFERENCES categoria(id_categoria)
);

CREATE TABLE forma_pagamento (
 id_pagamento INT AUTO_INCREMENT PRIMARY KEY,
 descricao VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE pedido (
 id_pedido INT AUTO_INCREMENT PRIMARY KEY,
 data_pedido DATE NOT NULL,
 valor_total DECIMAL(10,2) NOT NULL DEFAULT 0,
 id_usuario INT NOT NULL,
 id_pagamento INT NOT NULL,
 FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario),
 FOREIGN KEY (id_pagamento) REFERENCES forma_pagamento(id_pagamento)
);

CREATE TABLE item_pedido (
 id_pedido INT NOT NULL,
 id_produto INT NOT NULL,
 quantidade INT NOT NULL,
 valor_unitario DECIMAL(10,2) NOT NULL,
 PRIMARY KEY (id_pedido, id_produto),
 FOREIGN KEY (id_pedido) REFERENCES pedido(id_pedido) ON DELETE CASCADE,
 FOREIGN KEY (id_produto) REFERENCES produto(id_produto)
);

INSERT INTO categoria (nome) VALUES ('Eletrônicos'),('Livros'),('Informática');
INSERT INTO forma_pagamento (descricao) VALUES ('Pix'),('Cartão'),('Boleto');
INSERT INTO usuario (nome,email,senha) VALUES ('Usuário Teste','teste@email.com','123456');
INSERT INTO produto (nome,descricao,preco,estoque,id_categoria)
VALUES ('Mouse','Mouse USB',59.90,20,3),('Livro PHP','Livro para estudos',89.90,10,2);
