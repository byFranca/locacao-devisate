# Devisate Construções

Sistema web de locação de máquinas e equipamentos para construção, feito em PHP puro com MySQL.

A Devisate é uma empresa fictícia. Nada aqui é real nem tem a pretensão de virar produto: o projeto nasceu como trabalho do curso técnico em Desenvolvimento de Sistemas, mas a gente tratou como se fosse um sistema de verdade, com cuidado de segurança, organização de código e acabamento visual. O objetivo é aprender fazendo.

**Site no ar:** https://byfranca.helioho.st/

> O projeto está concluído. O que vier daqui para frente é adicional.

---

## O que o sistema faz

A ideia é simples: a empresa tem um catálogo de equipamentos e os clientes alugam o que precisarem. Por trás disso existe uma área administrativa para manter tudo organizado.

O sistema tem três tipos de usuário, cada um com um nível de acesso diferente:

**Cliente**
Navega pelo catálogo, abre a página de cada equipamento, solicita locações e acompanha as próprias em "Minhas locações", onde também pode cancelá-las. Não altera nada além do que o sistema oferece para ele.

**Gerente**
Cuida do dia a dia da operação: gerencia locações, manutenções e promoções, cadastra equipamentos novos e troca as fotos. Não pode editar os equipamentos já cadastrados.

**Administrador**
Tem acesso total ao painel em `/admin`. Gerencia equipamentos, usuários, marcas, categorias, locações, manutenções e promoções, pode inativar registros, alterar preços e mudar o perfil de acesso de outros usuários.

---

## Funcionalidades

- Cadastro e login com sessão, proteção contra CSRF e limite de tentativas de login
- Validação de CPF/CNPJ no cadastro
- Preenchimento automático de endereço a partir do CEP
- Catálogo de equipamentos e página individual de cada item
- Painel administrativo com gerenciamento de equipamentos, usuários, marcas e categorias
- Cadastro de equipamentos com upload e remoção de fotos
- Solicitação, acompanhamento e cancelamento de locações
- Controle do status das locações pela equipe
- Controle de manutenções (adicionar, iniciar, concluir e cancelar)
- Promoções de equipamentos (adicionar, editar e excluir)
- Gráficos com Chart.js, alimentados por uma API própria, com visões diferentes para a equipe e para o cliente
- Edição de perfil
- Controle de acesso por perfil (cliente, gerente e administrador)
- Tema claro e escuro, com a cor de destaque mudando conforme o cargo
- Páginas de erro próprias (403, 404 e 500)
- SEO básico (`robots.txt`, `sitemap.xml` e metadados na página de login)

---

## Tecnologias

- **PHP** (procedural, com PDO para falar com o banco)
- **MySQL**
- **HTML, CSS e JavaScript** puros, sem framework
- **Chart.js** para os gráficos
- **Laragon** como ambiente de desenvolvimento local

---

## Como o projeto está organizado

```
├── index.php          Ponto de entrada, redireciona para o login
├── actions/           Scripts que processam os formulários, separados por assunto
├── api/               Dados dos gráficos (admin e usuário)
├── assets/
│   ├── css/           Um CSS por página, mais variaveis.css com as cores e temas
│   └── js/            Scripts de cada tela (menu, tema, CEP, fotos, gráficos...)
├── config/            Configuração geral e conexão com o banco
├── database/          Script de criação do banco e dados de exemplo
├── includes/          Peças reaproveitadas: header, footer, autenticação, CSRF...
├── pages/
│   ├── admin/         Telas de administração e gerência
│   ├── errors/        Páginas 403, 404 e 500
│   ├── public/        Login e cadastro
│   └── user/          Home, catálogo, equipamento, locações e perfil
└── repositories/      Classes que fazem as consultas ao banco
```

A regra geral é: a página (`pages/`) só monta a tela, o formulário envia para um script em `actions/`, e quem conversa com o banco são as classes de `repositories/`.

---

## Banco de dados

O script `database/devisateconstrucao.sql` cria toda a estrutura. As tabelas principais são:

- `usuarios` e `clientes`: contas de acesso e dados dos clientes
- `categorias` e `equipamentos`: o catálogo
- `imagem_equipamentos`: fotos dos equipamentos
- `agendamentos`, `emprestimos` e `manutencoes`: locações e manutenção
- `promocoes`: preços promocionais e período de validade

O arquivo `database/insertsExemplo.sql` traz dados de teste para você não começar com o sistema vazio.

---

## Rodando na sua máquina

O banco de dados do projeto fica hospedado online e as credenciais ficam fora do repositório, então **quem clonar não consegue rodar a versão original direto**. Para testar por conta própria, dá para montar um banco local:

1. Clone o repositório dentro da pasta `www` do Laragon (ou `htdocs`, se usar XAMPP):
   ```bash
   git clone https://github.com/byfranca/locacao-devisate.git
   ```
2. Crie um banco MySQL e importe `database/devisateconstrucao.sql`. Se quiser dados de teste, importe também `database/insertsExemplo.sql`.
3. Copie o `.env.example` para `.env` e preencha com os dados do seu banco local.
4. Confira o `BASE_URL` em `config/app.php`. Se o projeto estiver numa subpasta, ela precisa aparecer ali. No servidor de produção ele fica vazio.
5. Abra o projeto pelo navegador.

### Usuários de demonstração

O sistema disponibiliza alguns usuários pré-cadastrados para facilitar a avaliação das funcionalidades.

**Senha padrão:** `123456`

| E-mail | Perfil |
|---|---|
| admin@gmail.com | ADMIN |
| gerente1@gmail.com | GERENTE |
| cliente1@gmail.com | CLIENTE |

Todas as contas teste utilizam a mesma senha (`123456`), armazenada no banco de dados por meio de hash.

---

## Painel em Java

O Devisate também tem um painel desktop feito em **JavaFX**, mantido em um repositório separado. Ele é exclusivo para administradores, serve apenas para visualização (gráficos e tabelas) e se conecta ao mesmo banco MySQL do site.

---

## Sobre

Projeto desenvolvido em trio por estudantes do curso técnico em Desenvolvimento de Sistemas, com fins exclusivamente educacionais. A empresa, os equipamentos e os dados que aparecem no sistema são inventados.
## **Autores**
| [<img src="https://github.com/byFranca.png" width="80" style="border-radius:50%"/>](https://github.com/byFranca) | [<img src="https://github.com/RyanAugustoResende.png" width="80" style="border-radius:50%"/>](https://github.com/RyanAugustoResende) | [<img src="https://github.com/apothesi.png" width="80" style="border-radius:50%"/>](https://github.com/apothesi)|
|:---:|:---:|:---:|
| **Miguel França** | **Ryan Resende** | **Murilo Souza Targa** |
| [github.com/byFranca](https://github.com/byFranca) | [github.com/RyanAugustoResende](https://github.com/RyanAugustoResende) | [github.com/apothesi](https://github.com/apothesi)|
