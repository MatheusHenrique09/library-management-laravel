# 📚 Sistema de Gerenciamento de Biblioteca

Aplicação CRUD completa desenvolvida para gerenciamento de acervo bibliográfico, focada em interface responsiva, sanitização de dados no frontend e validações sólidas no backend.

---

## 🎬 Demonstração do Projeto

![Demonstração do Sistema](assets/demo.gif)

> *Dica: Se você salvou a gravação da tela como `.mp4`, basta arrastar o arquivo de vídeo diretamente na tela de edição do `README.md` no GitHub para que ele crie o player de vídeo automaticamente.*

---

## 🛠️ Tecnologias Utilizadas

- **Backend:** PHP 8.x / Laravel 12
- **Banco de Dados:** SQLite
- **Frontend:** Blade, Bootstrap 5.3 & Bootstrap Icons
- **Interatividade:** JavaScript Vanilla (Sanitização e Filtro em Tempo Real)

---

## 📌 Funcionalidades e Destaques Técnicos

- 📖 **Listagem e Busca Dinâmica:** Tabela responsiva com paginação nativa do Laravel e filtro interativo em tempo real via JavaScript.
- ➕ **Cadastro de Livros com Sanitização:** Entrada flexível de valores monetários (suporte a vírgula e ponto decimal via JS) convertidos para o padrão do banco de dados no envio.
- ✏️ **Edição Segura:** Pré-carregamento dinâmico dos dados e preservação de campos via `old()` em caso de falhas na validação.
- 🛡️ **Validação Centralizada:** Utilização de `StoreBibliotecaRequest` (Form Request) para validação robusta de tipos, regras e obrigatoriedade no servidor.
- ⚡ **Feedback Amigável ao Usuário:** Mensagens de sucesso do sistema (*flash messages*) e caixas de alerta claras para erros de preenchimento.

---

## ⚙️ Como Executar o Projeto Localmente

### Pré-requisitos
- PHP >= 8.2
- Composer
- Extensão SQLite habilitada no PHP

### Passo a Passo

1. **Clonar o repositório:**
   ```bash
   git clone [https://github.com/SEU_USUARIO/SEU_REPOSITORIO.git](https://github.com/SEU_USUARIO/SEU_REPOSITORIO.git)
   cd SEU_REPOSITORIO
