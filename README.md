Como Executar o Projeto

Clonar o repositório
- git clone https://github.com/Masson2/link-do-repositorio.git](https://github.com/Masson2/projeto.git)
- cd nome-do-projeto

Instalar dependências
- composer install

Criar arquivo .env
- cp .env.example .env
  
Configurar banco de dados no .env
- DB_DATABASE=nome_do_banco
- DB_USERNAME=root
- DB_PASSWORD=sua_senha
  
Gerar chave da aplicação
- php artisan key:generate

Rodar as migrations
- php artisan migrate

Iniciar servidor
- php artisan serve

Acesse:

http://127.0.0.1:8000
