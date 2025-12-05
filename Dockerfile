# Use official PHP + Apache image
FROM php:8.2-apache

# Enable Apache mod_rewrite (optional but useful)
RUN a2enmod rewrite

# Copy project files into Apache web root
COPY . /var/www/html

# Render gives a PORT env variable (e.g. 10000)
# Apache normally listens on 80, so we change it.
EXPOSE 10000

CMD sed -i "s/80/${PORT:-10000}/g" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf \
    && apache2-foreground
