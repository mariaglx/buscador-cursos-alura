# Buscador de cursos

Script de linha de comando em PHP que acessa a página de cursos de PHP da Alura e lista no terminal o nome de cada curso.

Projeto feito acompanhando um curso da Alura, durante um treinamento de desenvolvimento web.

## O que o projeto pratica

- **Composer:** gerenciamento de dependências e autoload no padrão PSR-4 (namespace `PHP\BuscadorDeCursos` apontando para `src/`).
- **Requisição HTTP com Guzzle:** a classe `Buscador` faz um `GET` na página de cursos.
- **Leitura do HTML com o DomCrawler do Symfony:** seleciona os títulos dos cursos pelo seletor CSS `h3.txt-heading-01.line-clamp-2`.
- **Injeção de dependência:** o `Buscador` recebe o cliente HTTP e o crawler pelo construtor, o que permite trocar o cliente real por um mock no teste.
- **Teste com PHPUnit:** `tests/TestBuscadorDeCursos.php` simula a resposta HTTP com mocks e confere que os 3 cursos do HTML de exemplo são encontrados, sem acessar a internet.
- **Qualidade de código:** PHP_CodeSniffer no padrão PSR-12 e análise estática com o Phan, configurados como scripts do Composer.

## Estrutura

```
├── buscar-cursos.php              # ponto de entrada: busca e imprime os cursos
├── functions.php                  # função auxiliar carregada pelo autoload
├── src/Buscador.php               # faz a requisição e extrai os títulos
├── tests/TestBuscadorDeCursos.php # teste com mocks do cliente HTTP
└── composer.json                  # dependências e scripts (test, cs, phan, check)
```

## Como executar

Requisitos: PHP 8.4 ou superior e Composer.

```bash
composer install
```

```bash
php buscar-cursos.php
```

## Verificações

| Comando | O que faz |
| :--- | :--- |
| `composer test` | Roda o teste com PHPUnit |
| `composer cs` | Confere o estilo de `src/` no padrão PSR-12 |
| `composer cs-fix` | Corrige automaticamente o que for possível no estilo |
| `composer phan` | Análise estática com o Phan |
| `composer check` | Roda os três: teste, estilo e análise estática |

O script `composer test` usa o caminho no formato do Windows (`tests\TestBuscadorDeCursos.php`). No Linux ou no macOS, rode o teste direto:

```bash
vendor/bin/phpunit tests
```

## Limitação

A busca depende das classes CSS da página da Alura. Se o site mudar o HTML, o seletor precisa ser atualizado em `src/Buscador.php`.

## Tecnologias

PHP 8.4 · Composer · Guzzle · Symfony DomCrawler e CssSelector · PHPUnit · PHP_CodeSniffer · Phan
