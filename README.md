# Gerenciador de Tarefas

Aplicação web desenvolvida com o objetivo de auxiliar na organização de tarefas pessoais, acadêmicas e profissionais, permitindo cadastrar atividades, definir prioridades, acompanhar prazos e controlar o andamento das tarefas.

O projeto foi desenvolvido inicialmente como uma aplicação exclusivamente front-end, utilizando HTML, CSS e JavaScript. O armazenamento das tarefas é realizado por meio do localStorage do navegador, permitindo que os dados permaneçam disponíveis mesmo após atualizar a página.

## Versões do Projeto

O desenvolvimento do Gerenciador de Tarefas está dividido em duas versões:

- **Versão inicial - Front-end:** Esta versão apresenta a interface e as fucionalidades de gerenciamento de tarefas, desenvolvidas com HTML, CSS e JavaScript.

- **Versão atual - Front-end e Back-end:** [Acessar repositório no GitHub](https://github.com/Karen-Borges-10/Gerenciador_de_Tarefas). Esta versão amplia o projeto inicial com funcionalidades desenvolvidas em PHP puro, incluindo cadastro de usuário, login, logout e controle de acesso pro sessões.

### Funcionalidades desenvolvidas

- Cadastro de tarefas com descrição, categoria, prioridade e data de conclusão.
- Listagem dinâmica das tarefas cadastradas.
- Conclusão e reativação de tarefas.
- Exclusão de tarefas com confirmação.
- Filtro de tarefas por situação: todas, pedentes e concluídas.
- Filtro de tarefas por situação: todas, pedentes e concluídas.
- Filtro de tarefa por categoria.
- Indicadores com total de tarefas, tarefas pedentes e concluídas.
- Validação dos campos do formulário.
- Atualização dinâmica da interface sem recarregar a página.
- Armazenamento e recuperação das tarefas utilizando localStorage.

### Armazenamento de dados

As tarefas são armazenadas no localStorage do navegador, ultilizando JavaScript.

Dessa forma, as informações permanecem disponíveis após atualizar a página ou fechar e abrir novamente o navegador.

O armazenamento é realizado localmente no navegador, sem utilização de banco de dados ou Back-end nessa versão.