FROM php:7.4-cli

RUN apt-get update && apt-get install -y libsqlite3-dev && docker-php-ext-install sqlite3 pdo_sqlite

WORKDIR /app
COPY . /app

ENV OPENAI_API_KEY=your_openai_key_here

EXPOSE 8000

CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
