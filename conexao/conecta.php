<?php
		try{
		$conexao= new PDO('mysql:host=localhost;dbname=bdusf','root','');
		$conexao ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		}catch(PDOException $e){
			$e = $e->getMessage();				
			header("Location: paginas/erro.php?erro=$e"); 
		}
?>