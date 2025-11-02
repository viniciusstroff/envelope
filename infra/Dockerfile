FROM php:8.4-cli

##################### USER CREATION #######################
RUN useradd -ms /bin/bash deployer \
  && usermod -a -G www-data deployer

WORKDIR /home/deployer

# Instala dependências do sistema
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    curl \
    libzip-dev \
    && docker-php-ext-install zip

# Instala Xdebug
RUN pecl install xdebug && docker-php-ext-enable xdebug

# Instala Composer globalmente
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

############### PROJECT HOME CREATION #####################
COPY . /opt/envelope
RUN mkdir -p /opt/envelope \
  && chown -R deployer:deployer /opt/envelope
# Copia arquivos do projeto
# COPY . .

##################### NON ROOT USER #######################
USER deployer

##################### PROJECT DIR #########################
WORKDIR /opt/envelope

ENTRYPOINT [ "/opt/envelope/infra/entrypoint.sh" ]