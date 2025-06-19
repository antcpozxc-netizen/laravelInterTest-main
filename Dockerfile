FROM php:8.2-apache

# ติดตั้ง PHP extensions ที่ Laravel ต้องใช้
RUN apt-get update && apt-get install -y \
    zip unzip git curl libpng-dev libonig-dev libxml2-dev libzip-dev ca-certificates \
    && docker-php-ext-install pdo pdo_mysql zip

# อัปเดต CA certificates
RUN update-ca-certificates

# เปิด mod_rewrite
RUN a2enmod rewrite

# กำหนด working directory
WORKDIR /var/www/html

# คัดลอกโปรเจกต์ Laravel เข้า container
COPY . /var/www/html

# ติดตั้ง Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# ✅ ติดตั้ง dependencies ทั้ง dev และ production
RUN composer install --optimize-autoloader && composer clear-cache

# ให้สิทธิ์การเขียนกับ storage และ bootstrap/cache
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# เปลี่ยน DocumentRoot ของ Apache ไปยัง public/
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf

# ✅ คัดลอก CA certificate เข้า container
COPY storage/certs/ca.pem /var/www/html/storage/certs/ca.pem
RUN chmod 644 /var/www/html/storage/certs/ca.pem

# ✅ คัดลอก entrypoint ที่จะรัน migration + seed
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# เริ่มต้นด้วย entrypoint.sh
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]

# เปิดพอร์ตให้ Apache ใช้งาน
EXPOSE 80
