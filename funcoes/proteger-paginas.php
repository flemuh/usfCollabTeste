<?php
	if(!function_exists("proteger")){ //verifica se a função não existe
		function proteger(){
			//caso não exista nenhuma sessão iniciada, cria nova sessão
			if(!isset($_SESSION)){ 
				session_start();
			}
			// Se a sessão não existir redirecionar para index
			if(!isset($_SESSION['loginOnline']) && (!isset($_SESSION['senhaOnline']))){
				header("location: ../index.php?acao=negado"); exit;
			}
		}
	}
?>