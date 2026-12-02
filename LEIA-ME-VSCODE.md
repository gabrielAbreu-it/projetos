# Abrindo no VS Code

1. Extraia o zip e use **Arquivo > Abrir Pasta** escolhendo a pasta `helpdesk` (a raiz, não uma subpasta).
2. Aceite instalar a extensão recomendada **PHP Intelephense**. Com ela, `Ctrl+Clique` em qualquer função
   (ex.: `usuario()`, `consultar()`, `filtros_chamados()`) abre o arquivo onde ela está definida, e
   `Shift+F12` lista onde ela é usada. É assim que se vê como os arquivos se ligam.
3. Importe `database/01_estrutura.sql` e depois `database/02_carga_inicial.sql` no MySQL (phpMyAdmin ou
   a extensão MySQL do VS Code).
4. Rode:
   - XAMPP: copie a pasta para `htdocs` e abra `http://localhost/helpdesk/`; ou
   - PHP instalado: `Ctrl+Shift+B` (tarefa "Iniciar servidor PHP") e abra `http://localhost:8000/`.

## Como os arquivos se conectam

Toda página começa carregando `includes/init.php`, que lê `config/config.php` e carrega, nesta ordem:
`constantes.php` → `funcoes.php` → `db.php` → `sessao.php` → `csrf.php` → `auth.php`.

Exemplo, `chamados/index.php`:
- `includes/init.php` — sessão, banco, CSRF e funções gerais;
- `chamados/_filtros.php` — filtros da busca avançada, que por sua vez carrega `chamados/_funcoes.php` (permissões e SQL de prazo);
- `includes/cabecalho.php` e `rodape.php` — layout Bootstrap.
