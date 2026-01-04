<?php

    // Conexão com banco de dados
    include("../conexao/conecta.php");

    try{

		$consulta = $conexao->prepare("SELECT * FROM usuarios where login = :login;");
		$consulta->bindParam(':login', $_SESSION['loginOnline'], PDO::PARAM_STR);
		$consulta->execute();
		$linha = $consulta->fetch(PDO::FETCH_ASSOC);
		// guarda na variavel $ativo
		$ativo = $linha["ativo"];
	
	}catch(PDOException $e){
		echo $e;
	}
?>