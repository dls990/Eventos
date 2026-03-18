1. Estrutura MVC (O Fluxo)
O sistema funciona como uma conversa entre três camadas:

Model (Dados): Faz o "trabalho sujo" no banco de dados (SELECT, INSERT, DELETE).

View (Interface): É o que o usuário vê (HTML/CSS). Exibe as tabelas e os cards.

Controller (Lógica): É o intermediário. Ele recebe o clique do usuário, pede os dados ao Model e escolhe qual View mostrar.

2. Principais Classes
O sistema é dividido por responsabilidades:

Evento (Model/Controller): Gerencia a criação, edição e exclusão dos eventos (os cards com data, local e limite de vagas).

Usuário (Model/Controller): Gerencia o cadastro das pessoas (nome, e-mail e telefone) exibidos na tabela centralizada.

Inscrição (Model/Controller): Realiza o vínculo entre um Usuário e um Evento, buscando as listas de ambos para preencher os campos de seleção.