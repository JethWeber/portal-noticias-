FROM php:8.3-apache

# Instala dependências do sistema e extensões PHP necessárias
RUN apt-get update && apt-get install -y \
    libzip-dev \
    libsqlite3-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo pdo_sqlite zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Habilita módulos Apache necessários (ex.: rewrite para URLs amigáveis, se aplicável)
RUN a2enmod rewrite

# Define o diretório de trabalho
WORKDIR /var/www/html

# Copia os arquivos do projeto para o container
COPY src/ /var/www/html/

# Copia o banco de dados SQLite (se existir localmente) ou cria o diretório para persistência
RUN mkdir -p /var/www/data && chown -R www-data:www-data /var/www/data /var/www/html

# Define permissões para o usuário www-data (boa prática para segurança)
RUN chown -R www-data:www-data /var/www/html && chmod -R 755 /var/www/html

# Expõe a porta 80 para o Apache
EXPOSE 80

# Volume para persistir o banco de dados SQLite (declarado aqui para referência, mas gerenciado no docker-compose)
VOLUME /var/www/data

# Comando padrão para iniciar o Apache em foreground
CMD ["apache2-foreground"]