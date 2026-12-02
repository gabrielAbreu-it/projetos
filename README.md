# Help Desk TI

Trabalho A3: sistema de chamados de suporte e inventário de equipamentos, em PHP, MySQL e Bootstrap.

## Acessos de demonstração

| Perfil | E-mail | Senha |
|---|---|---|
| Administrador | admin@helpdesk.local | Admin@123 |
| Técnico | carlos@helpdesk.local | Tecnico@123 |
| Solicitante | mariana@helpdesk.local | Usuario@123 |

## O que o sistema tem

- CRUD de departamentos, usuários, categorias, equipamentos, chamados e interações.
- Login com sessão, três perfis, CSRF, senhas com hash e bloqueio por tentativas.
- Busca avançada de chamados e equipamentos.
- PDF de chamados, de equipamentos e do relatório consolidado.

Documentação completa: `docs/Documentacao.pdf`.

## Bibliotecas incluídas

Bootstrap 5.3 e Bootstrap Icons (MIT) e FPDF 1.84 (licença permissiva). Não é preciso Composer nem internet.
