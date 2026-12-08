<?php
/** Kết nối PDO tới CSDL webmypham trên XAMPP / MySQL. */
function getConnection(): PDO
{
    $host = 'localhost';
    $dbName = 'webmypham';
    $username = 'root';
    $password = ''; // Mặc định XAMPP để trống mật khẩu root.
    $charset = 'utf8mb4';

    $dsn = "mysql:host={$host};dbname={$dbName};charset={$charset}";
    return new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
