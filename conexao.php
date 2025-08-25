<?php 
define('HOST' , '127.0.0.1');
define('usuario' , 'root');
define('SENHA' , ''); 
define('DB' , 'ti');

$conexao = mysqli_connect(HOST, usuario, SENHA, DB) or die("Erro ao conectar ao banco de dados: " . mysqli_connect_error());

?>