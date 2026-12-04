<?php
/** Local XAMPP defaults; override with database.php . */
function nc_get_pdo(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;
    $config = require is_file(__DIR__.'/database.php') ? __DIR__.'/database.php' : __DIR__.'/database.example.php';
    try {
        $pdo = new PDO(sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s',$config['host'],$config['port'],$config['database'],$config['charset']),$config['username'],$config['password'],[
            PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES=>false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        error_log($e->getMessage()); http_response_code(503);
        exit('Banco indisponível. Inicie o MySQL no XAMPP, importe o SQL e confira backend/config/database.php.');
    }
}