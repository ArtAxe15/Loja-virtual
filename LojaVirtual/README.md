# Loja Virtual - Active Record

Projeto didático em PHP + MySQL, sem framework.

Requisitos atendidos:
- 5 tabelas além de Usuario
- 2 relações 1:N
- 1 relação N:N
- formulários HTML
- inserts com validações
- JavaScript para a relação N:N

Relacionamentos:
Categoria 1:N Produto
Usuario 1:N Pedido
Pedido N:N Produto através de ItemPedido

Instalação:
1. Importe banco/loja.sql no MariaDB/MySQL.
2. Confira os dados de conexão em config/conexao.php.
3. Coloque a pasta em htdocs.
4. Acesse index.php pelo servidor local.
