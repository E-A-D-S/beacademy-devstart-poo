# Programação orientada a objetos em PHP

Exercícios do módulo de POO, das primeiras classes até um projeto com controllers, views e autoload PSR-4.

## Conteúdo

| Pasta (`MODULO02/`) | Assunto |
|---|---|
| `aula01` | Classes, objetos e atributos |
| `aula02` | Métodos e encapsulamento |
| `aula03` | Construtor, promoção de propriedades e composição |
| `aula04` | Herança, classes abstratas e `final` |
| `aula05` | Métodos estáticos e interfaces |
| `aula06` | Composer, namespaces e geração de PDF com dompdf |
| `projeto-final` | Estrutura MVC: rotas, controllers e views |

## Um exemplo rodando

```console
$ cd MODULO02/aula05/aula-interfaces && php index.php
Funcionou

$ cd .. && php index.php
ops, CPF invalido
```

No primeiro, `ValidarBR` e `ValidarUS` implementam a mesma interface. No segundo, o validador estático recusa um CPF com tamanho errado.

## O que pratiquei

Encapsulamento, herança, interfaces, tipagem estrita, autoload com Composer e a separação entre controller e view.

## Tecnologias

PHP 8.1 ou superior (usa `readonly`; testado no PHP 8.3), Composer (PSR-4) e dompdf 1.2.2.

## Como rodar

```bash
git clone https://github.com/E-A-D-S/beacademy-devstart-poo.git
cd beacademy-devstart-poo/MODULO02

(cd aula03 && php index.php)                  # objetos no terminal
(cd aula06 && php index.php > exemplo.pdf)    # gera um PDF
```

Projeto MVC (rotas `/`, `/produtos` e `/produtos/novo`, ainda só com os títulos das telas):

```bash
cd projeto-final/public
php -S localhost:8000
```

O projeto foi escrito no Windows. No Linux ou macOS, antes de subir o servidor, crie uma cópia com o nome de arquivo que o autoload espera:

```bash
cp ../src/Controller/abstractController.php ../src/Controller/AbstractController.php
```

## Sobre o projeto

Feito em junho de 2022, no curso Devstart (Paylivre e BeAcademy). Projeto de estudo mantido como registro; as versões são as da época.

Em 2026 reorganizei o repositório, revisando os dados de exemplo e a documentação, com IA como ferramenta de apoio nessa revisão.
