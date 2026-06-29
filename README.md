# Specimen 56

Reproductible specimen of a PHP legacy stack (~2016, telecom BSS context).

Stack: PHP 5.6 · Symfony 2.8 · Doctrine 2.5 · Twig 1.x · MySQL 5.7 · Redis · RabbitMQ · Elasticsearch 2 · jQuery 1.12 · Bootstrap 3

## Quick start

```bash
make up
curl localhost:8080
```

## Commands

| Command      | Description                        |
|--------------|------------------------------------|
| `make up`    | Start all services                 |
| `make down`  | Stop all services                  |
| `make logs`  | Follow container logs              |
| `make ps`    | Show running containers            |
| `make shell` | Open bash shell in php container   |
