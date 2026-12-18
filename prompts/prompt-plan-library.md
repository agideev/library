## Bibloteca de Livros.

## Estrutura dos ficheiros

`index.php:`
Apresenta a lista de livros cadastrados e permite baixar ou eliminar cada livro individualmente, sem disponibilizar a opção de visualização.

`download.php:`
Gerencia o processo de download dos livros, permitindo descarregar os ficheiros diretamente.

`db.php:`
Cria e disponibiliza a conexão com a base de dados MySQL e cria automaticamente as tabelas necessárias caso ainda não existam.

`helpers.php:`
Contém funções auxiliares reutilizáveis para apoiar o funcionamento do sistema.

`books.php:`
Responsável pelo processamento dos dados, incluindo operações de cadastro, exclusão e outras ações relacionadas com os livros.

`addbook.php:`
Apresenta o formulário de cadastro de novos livros, com ícones intuitivos nos campos de preenchimento e placeholders descritivos para facilitar a identificação das informações que devem ser inseridas.

## Campos do Formulario

1. **Título:** Nome do livro.
2. **Autor:** Nome do autor.
3. **Ano:** Ano de publicação.
4. **Descrição:** Breve resumo do livro.
5. **Capa do Livro:** Upload da imagem da capa com preview da imagem.
6. **PDF do Livro:** Upload do ficheiro PDF para permitir o download do livro.


## Configuração da Base de Dados

```env
DB_HOST: localhost
DB_NAME: library_db
DB_USER: root
DB_PASS:
```

## Armazenamento de Ficheiros

Todos os ficheiros enviados devem ser armazenados no diretório `/uploads`.

- Capas dos livros: imagens.
- Livros: ficheiros PDF.

## Paleta de Cores

1. **Branco:** Cor de fundo principal.
2. **Verde:** Cor principal da interface.
