# Continuação do Desenvolvimento — Biblioteca de Livros

Continuando o desenvolvimento da **Biblioteca de Livros**, siga todas as instruções e especificações previamente definidas pelo programador responsável pelo projecto. Não altere a estrutura existente nem modifique funcionalidades já implementadas sem necessidade.

## Objectivo

Implementar um sistema de autenticação de utilizadores com funcionalidades de login, registo e logout, integrado com a base de dados existente.

## Workflow

### 1. Base de Dados

Criar a tabela `users` com os seguintes campos:

- `id`: Identificador único, chave primária e incremento automático.
- `name`: Nome do utilizador.
- `email`: Endereço de e-mail, único.
- `password`: Palavra-passe armazenada com hash.
- `role`: Nível de acesso (`admin` ou `user`).
- `created_at`: Data de criação da conta.

**SQL:**

```sql
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 2. `auth.php`

Responsável pelo processamento das requisições de autenticação, utilizando respostas no formato JSON.

Deve processar:
- Login.
- Registo de novos utilizadores.

Implementar validações, gestão de sessões e armazenamento seguro das palavras-passe utilizando `password_hash()` e `password_verify()`.

### 3. `login.php`

Criar a interface de autenticação com os seguintes campos:

- **Email:** label, placeholder e ícone.
- **Password:** label, placeholder e ícone.

Adicionar validação individual dos campos e apresentação dos respectivos erros.

### 4. `register.php`

Criar a interface de registo com os seguintes campos:

- **Name:** label, placeholder e ícone.
- **Email:** label, placeholder e ícone.
- **Password:** label, placeholder e ícone.
- **Confirmation:** confirmação da palavra-passe, com label, placeholder e ícone.

Adicionar validação individual dos campos e apresentação dos respectivos erros.

### 5. `logout.php`

Responsável por terminar a sessão do utilizador.

- Destruir a sessão activa utilizando `session_destroy()`.
- Limpar os dados existentes na sessão.
- Garantir que o utilizador deixa de estar autenticado.
- Redireccionar para `login.php` após terminar a sessão.
- Impedir o acesso às páginas protegidas após o logout.

### 6. `helpers.php`

Adicionar as seguintes funções auxiliares:

- **`is_admin()`**: Verifica se o utilizador autenticado possui privilégios de administrador.
- **`is_logged()`**: Verifica se existe um utilizador com sessão iniciada.
- **`redirect($page)`**: Redirecciona o utilizador para outra página PHP.

As funções devem respeitar a estrutura e os padrões já utilizados no projecto.

## Requisitos de funcionamento

1. As requisições de login e registo devem ser realizadas através de JavaScript `fetch()`, sem recarregamento da página.
2. O servidor deve responder em JSON.
3. Cada campo deve apresentar individualmente o respectivo erro de validação.
4. Os erros devem ser renderizados directamente junto ao campo correspondente.
5. Implementar um loader do tipo spinner, com animação de rotação, nos botões dos formulários durante o processamento.
6. Impedir submissões duplicadas enquanto uma requisição estiver em andamento.
7. Apresentar mensagens de sucesso e redireccionar o utilizador quando a autenticação for concluída com sucesso.

## Interface e Design

Criar formulários modernos, minimalistas e responsivos, com especial atenção à experiência de utilização em dispositivos móveis.

Utilizar:

- **Branco:** cor principal de fundo.
- **Verde:** cor principal da interface e dos elementos de destaque.

Manter a identidade visual e os padrões de design já estabelecidos na Biblioteca de Livros.

## Configuração da Base de Dados

Utilizar a conexão PDO já existente no projecto:

```php
require __DIR__ . '/db.php';
// db.php está na raiz do projecto.
// Ao ser importado, disponibiliza a variável $pdo.
```

Utilizar `$pdo` em todas as operações com a base de dados, através de prepared statements.

## Considerações finais

- Não duplicar funcionalidades já existentes.
- Não criar ficheiros ou dependências desnecessárias.
- Preservar a estrutura actual do projecto.
- Garantir segurança no tratamento das sessões e dos dados dos utilizadores.
- O primeiro utilizador administrador deve ser definido de forma segura, sem permitir que qualquer pessoa se registe como administrador.
- Manter o código organizado, legível e consistente com os padrões existentes.

## Regra fundamental — Execução autónoma

**Não faça perguntas, não solicite confirmações nem apresente sugestões antes de executar as instruções.**

A sua função é implementar exactamente o que foi solicitado, seguindo as especificações fornecidas.

- Não interrompa o desenvolvimento para pedir esclarecimentos.
- Não questione decisões técnicas ou estruturais já definidas.
- Não proponha alternativas em vez de implementar o solicitado.
- Não acrescente funcionalidades que não foram pedidas.
- Não altere decisões previamente estabelecidas.
- Se algum detalhe de implementação não estiver especificado, tome uma decisão técnica adequada, mantendo a coerência com a estrutura existente.

**Regra principal:** Receba as instruções, analise o projecto e execute directamente o trabalho solicitado. No final, apresente apenas um resumo objectivo das alterações realizadas.
