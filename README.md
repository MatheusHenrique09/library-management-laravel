# 📚 Library Management (Laravel)

[![Tests](https://github.com/MatheusHenrique09/library-management-laravel/actions/workflows/tests.yml/badge.svg)](https://github.com/MatheusHenrique09/library-management-laravel/actions/workflows/tests.yml)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
[![License: MIT](https://img.shields.io/badge/license-MIT-green.svg)](LICENSE)

Sistema web de **gerenciamento de acervo de biblioteca**: cadastro, consulta, edição e exclusão de livros, com painel de indicadores, filtro por gênero, capas, busca em tempo real, validação no servidor, login e perfis de acesso.

![Demonstração do sistema](assets/demo.gif)

---

## ✨ Funcionalidades

- **Painel inicial:** banner de boas-vindas e cards com total de livros, disponíveis, indisponíveis e gêneros
- **CRUD completo de livros:** título, autor, ISBN, gênero, ano de publicação, preço, número de exemplares e capa
- **Clientes e empréstimos:** cadastro de clientes (nome, e-mail, telefone e CPF opcional, exibido mascarado), registro de empréstimo com prazo, devolução e tela que mostra quem está com cada livro, com contato e situação (em dia, atrasado ou devolvido). O estoque de exemplares é ajustado automaticamente e livro ou cliente com histórico não podem ser excluídos
- **Capas:** upload opcional (JPG, PNG ou WebP, até 2 MB) com miniatura na tabela e ícone padrão quando não há capa. A imagem antiga é apagada ao trocar a capa ou excluir o livro
- **Filtro por gênero:** combinado com a busca e a paginação
- **Badges coloridas por gênero**, com cor padrão para gêneros novos
- **Busca em tempo real:** a lista é filtrada enquanto você digita (JavaScript puro). **Enter** ou **Buscar** procura em todo o acervo, no servidor
- **Validação no servidor** (`BookRequest`), com mensagens em português:
  - ISBN de 10 ou 13 dígitos, **único**, com ou sem hífens
  - ano de publicação entre 1000 e o ano seguinte; exemplares e preço com limites
- **Preço com vírgula ou ponto:** `49,90`, `49.90` e `1.234,56` são convertidos para o formato do banco
- **Sanitização em duas camadas:** o navegador bloqueia `<` e `>` nos campos de texto, e o servidor remove tags HTML antes de validar. As views escapam toda saída (`{{ }}`)
- **Disponibilidade:** livro sem exemplares aparece como "Indisponível"
- **Paginação** de 10 itens, mantendo a busca, e mensagens de sucesso
- **Login e dois perfis**, verificados no servidor (Policy):

  | Ação | Funcionário | Administrador |
  |---|:---:|:---:|
  | Consultar e buscar | ✅ | ✅ |
  | Cadastrar e editar | ✅ | ✅ |
  | Excluir | ❌ | ✅ |

- Bloqueio de login após 5 tentativas erradas por minuto (e-mail + IP) e sessão renovada no login
- Interface responsiva: menu lateral (Início, Livros, Empréstimos, Clientes, Configurações, Sobre) no computador e menu retrátil no celular

---

## 🛠️ Tecnologias

PHP 8.2+, Laravel 12 (Eloquent, Form Requests, Policies, Storage), SQLite, Blade, Bootstrap 5.3 e Bootstrap Icons (via CDN), PHPUnit e GitHub Actions.

---

## 🚀 Como executar

Pré-requisitos: PHP 8.2+ com a extensão SQLite, Composer e Git.

```bash
git clone https://github.com/MatheusHenrique09/library-management-laravel.git
cd library-management-laravel

composer install
cp .env.example .env            # Windows (PowerShell): copy .env.example .env
php artisan key:generate

touch database/database.sqlite  # Windows (PowerShell): New-Item database/database.sqlite -ItemType File
php artisan migrate --seed
php artisan storage:link        # serve as capas enviadas
php artisan serve
```

Acesse **http://localhost:8000**.

### Usuários de demonstração

O seeder cria `admin@biblioteca.test` (administrador) e `funcionario@biblioteca.test` (funcionário) e **mostra as senhas geradas no terminal**. Para definir as suas, preencha `SEED_ADMIN_PASSWORD` e `SEED_EMPLOYEE_PASSWORD` no `.env` antes do `migrate --seed`.

Os livros, clientes e empréstimos do seeder são **dados de demonstração** (clientes fictícios com e-mails `example.com`): títulos de domínio público com ISBNs aleatórios, que não correspondem a edições reais.

### Testes

```bash
php artisan test
```

Cobrem painel de contadores, filtro por gênero, upload de capa (válido e inválido), listagem, busca, paginação, cadastro, preço com vírgula, normalização de ISBN, remoção de tags HTML, ISBN duplicado, limites de validação, escape de saída, login, bloqueio por tentativas e permissões por perfil.

---

## 📂 Estrutura principal

```
app/
├── Http/Controllers/{BookController,Auth/LoginController}.php
├── Http/Requests/BookRequest.php   # sanitização, normalização e validação
├── Models/Book.php                 # busca, filtro, disponibilidade e cor do gênero
└── Policies/BookPolicy.php         # permissões por perfil
database/{migrations,factories,seeders}/
resources/views/{layouts,books,auth,pages}/
public/images/banner.svg           # ilustração do banner
tests/{Unit,Feature}/
```

---

## 🗺️ Roadmap

- [ ] Multa por atraso e renovação de empréstimos
- [ ] Autores e gêneros como entidades próprias
- [ ] Importação e exportação em CSV
- [ ] Gerenciamento de usuários

---

## 📄 Licença

Distribuído sob a [MIT License](LICENSE).

Desenvolvido por [Matheus Henrique](https://github.com/MatheusHenrique09)

