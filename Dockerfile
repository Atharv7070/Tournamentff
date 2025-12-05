# Use Apache + PHP image
FROM php:8.2-apache

# Enable Apache mod_rewrite (optional, but nice to have)
RUN a2enmod rewrite

# 👉 Install MySQL extensions (IMPORTANT)
RUN docker-php-ext-install mysqli pdo pdo_mysql \
    && docker-php-ext-enable mysqli pdo_mysql

# Copy all project files into Apache web root
COPY . /var/www/html

# Expose port 10000 (Render default)
EXPOSE 10000

# Make Apache listen on Render's PORT
CMD sed -i "s/80/${PORT:-10000}/g" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf \
    && apache2-foreground
