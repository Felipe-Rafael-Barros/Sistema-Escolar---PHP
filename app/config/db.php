<?php




/* Resumo do por que usar MySQli ou PDO:

MySQLi é ideal para projetos que trabalham exclusivamente com bancos de dados MySQL. Ele oferece interfaces procedurais e orientadas a objetos, além de suporte direto a recursos específicos do MySQL.

O PDO é mais adequado para projetos que possam precisar interagir com vários tipos de banco de dados, graças à sua API unificada.
*/

$host = "localhost"; //"127.0.0.1";
$usuario = "root";
$senha = "admin123";
$bancoDeDados = "sistemaescolar";
$port = 3306;


//$pdo = new PDO("mysql:host=$hostname;port=$port;dbname=$database", $username, $dbpassword);


$conexao = new mysqli($host, $usuario, $senha, $bancoDeDados);

echo("pegou!");