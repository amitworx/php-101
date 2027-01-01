# Web Development Using Modern PHP: code examples

Runnable examples, projects and exercise solutions for the book
*Web Development Using Modern PHP: From Beginner to Advanced, One Small Step at a Time* by Amit Sharma.

## Quick start

You need PHP 8.4 or newer and [Composer](https://getcomposer.org/).

```
git clone https://github.com/amitworx/php-101
cd php-101
composer install
cd chapters/ch01-introduction
php hello.php
```

Go into the chapter's folder before you run an example, because some of them read or write files next to them.

## Layout

- `TOC.md`: the list of chapters.
- `chapters/chNN-topic/`: every example printed in chapter NN. An example that can run on its own has a `.out` file with its expected output.
- `chapters/chNN-topic/solutions/`: exercise solutions that check themselves.
- `tests/`: runs every example and compares it with its `.out` file.
- `compose.yaml`: PostgreSQL and Redis, for the few examples that need them.

Examples that need a newer PHP, PostgreSQL or Redis say so in a comment at the top. All people, shops and data are invented.

## Run the tests

```
docker compose up -d --wait
composer test
```

Without Docker, the PostgreSQL and Redis examples are skipped.

## License

MIT. See `LICENSE`.
