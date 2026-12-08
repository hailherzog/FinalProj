<?php 
function connectDB() 
{ 
    $config = parse_ini_file("/……./db.ini"); //TODO: Read note above 
    $dbh = new PDO($config['dsn'], $config['username'], $config['password']); 
    $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
    return $dbh; 
    
} 
?> 