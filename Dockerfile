# Use the official PHP image with Nginx
FROM php:8.1-fpm-alpine

# Install Nginx and curl for Formspree
RUN apk add --no-cache nginx curl

# Copy the website files to the Nginx HTML directory
COPY . /usr/share/nginx/html

# Copy custom Nginx configuration
COPY nginx.conf /etc/nginx/nginx.conf

# Create necessary directories
RUN mkdir -p /run/nginx

# Expose port 80
EXPOSE 80

# Start PHP-FPM and Nginx
CMD ["sh", "-c", "php-fpm -D && nginx -g 'daemon off;'"]
