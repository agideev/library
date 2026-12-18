# Biblioteca de Livros

Aplicação web desenvolvida em PHP e MySQL para gerir uma biblioteca de livros. Permite cadastrar, listar, descarregar e eliminar livros, incluindo as respetivas capas e ficheiros PDF.

## Captura de ecrã

<!-- Adicionar captura de ecrã da aplicação aqui -->

![Biblioteca de Livros](assets/img/screenshot.png)

## Funcionalidades

- Cadastro de livros com título, autor, ano, descrição, capa e ficheiro PDF.
- Listagem de livros com capa, título, autor, ano e descrição.
- Download do ficheiro PDF de cada livro.
- Eliminação individual de livros, com confirmação e remoção dos ficheiros associados.
- Pré-visualização da capa no formulário de cadastro.
- Mensagens de feedback de sucesso ou erro após as operações.
- Apresentação de um estado vazio quando não existem livros cadastrados.

## Tecnologias

- **PHP:** PDO, sessões e validação de dados.
- **MySQL:** Armazenamento dos dados dos livros.
- **Tailwind CSS:** Estilização através de CDN.
- **Lucide Icons:** Ícones através de CDN.

## Estrutura de ficheiros

| Ficheiro | Responsabilidade |
|---|---|
| `index.php` | Lista os livros e permite descarregar ou eliminar cada livro. |
| `addbook.php` | Apresenta o formulário de cadastro de novos livros. |
| `books.php` | Contém as funções de acesso aos dados e o processamento das ações POST de cadastro e exclusão. |
| `download.php` | Gere o download do ficheiro PDF de um livro. |
| `db.php` | Estabelece a ligação PDO e cria automaticamente a tabela `books`. |
| `helpers.php` | Disponibiliza funções auxiliares para escape HTML, CSRF, mensagens flash e uploads. |
| `uploads/` | Diretório de armazenamento das capas e dos ficheiros PDF, criado automaticamente. |

## Requisitos

- PHP 8.0 ou superior.
- MySQL 5.7+ ou MariaDB 10.3+.
- Extensões PHP:
  - `pdo_mysql`
  - `fileinfo`
  - `mbstring`
- Servidor web: Apache, Nginx ou servidor embutido do PHP.
- Permissão de escrita no diretório do projeto para criar e gerir a pasta `uploads/`.

## Configuração da base de dados

Antes de executar a aplicação, é necessário criar a base de dados `library_db`.

Executa o seguinte comando SQL:

```sql
CREATE DATABASE IF NOT EXISTS library_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

A tabela `books` é criada automaticamente pelo ficheiro `db.php` na primeira execução, caso ainda não exista.

## Configuração da conexão

O ficheiro `db.php` obtém as credenciais de ligação à base de dados através de variáveis de ambiente.

Valores utilizados por defeito:

```env
DB_HOST=localhost
DB_NAME=library_db
DB_USER=root
DB_PASS=
```

Se necessário, os valores podem ser editados diretamente no ficheiro `db.php`. Esta alternativa não é recomendada em ambientes de produção.

## Instalação e execução

1. Coloca os ficheiros do projeto no diretório do servidor web, por exemplo, `htdocs/library` no XAMPP.
2. Cria a base de dados `library_db` utilizando o comando SQL apresentado anteriormente.
3. Confirma as credenciais de ligação no ficheiro `db.php` ou configura as respetivas variáveis de ambiente.
4. Garante que o servidor tem permissão de escrita no diretório do projeto.
5. Inicia o servidor web e acede ao ficheiro `index.php` através do navegador.

Na primeira execução, a aplicação cria automaticamente a tabela `books` e o diretório `uploads/`, caso ainda não existam.

## Utilização

- **`index.php`** — apresenta a lista de livros cadastrados e disponibiliza as opções **Baixar** e **Eliminar**.
- **`addbook.php`** — apresenta o formulário de cadastro, incluindo a pré-visualização da capa selecionada.
- **`download.php?id=N`** — descarrega o ficheiro PDF do livro identificado pelo respetivo ID.
- **Eliminação** — exige confirmação e remove o registo da base de dados, bem como os ficheiros associados no disco.

## Segurança

A aplicação implementa as seguintes medidas de segurança:

- Utilização de PDO com prepared statements em todas as consultas à base de dados.
- Escape da saída HTML através de `htmlspecialchars`, disponibilizado pela função `e()`.
- Proteção CSRF através de tokens em todos os formulários POST.
- Validação dos uploads através do MIME real (`mime_content_type`), do tamanho e da extensão dos ficheiros.
- Geração de nomes aleatórios para os ficheiros através de `bin2hex(random_bytes(16))`.
- Disponibilização dos PDFs exclusivamente através de `download.php`, utilizando o cabeçalho `Content-Disposition: attachment`.
- Inclusão do cabeçalho HTTP `X-Content-Type-Options: nosniff` nos downloads.
- Inicialização adequada das sessões PHP.

## Limites de upload

| Tipo de ficheiro | Formatos permitidos | Tamanho máximo |
|---|---|---|
| Capa | JPG, PNG e WEBP | 2 MB |
| Documento | PDF (`application/pdf`) | 50 MB |

## Notas

- A aplicação não disponibiliza visualização inline dos ficheiros PDF. Os documentos podem apenas ser descarregados.
- As capas e os PDFs são armazenados no diretório `uploads/`, sendo o respetivo caminho relativo guardado na base de dados.
- Ao eliminar um livro, os ficheiros associados também são removidos do disco.
- O processamento das ações POST em `books.php` só é executado quando o ficheiro é acedido diretamente, através de uma verificação que impede a execução do roteamento durante uma inclusão.
