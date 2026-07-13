Работа проверялась на php 5.6.40. 

Для корректного исполнения нужно чтобы были установлены в php.ini:

short_open_tag = On
extension=php_openssl.dll
extension=php_pdo_mysql.dll

Для авторизации на сайте - Логин admin, пароль qwerty

В init.php нужно указать путь к корневой папке в BASE_URL
