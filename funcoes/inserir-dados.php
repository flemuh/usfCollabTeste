<?php

if(isset($_POST['valor'])){
$array = $_POST['valor'];

$c = 0;

foreach($array as $posicao => $valor):

	switch($c){
		case 0:
		$login = $valor;
		$ra = $valor;
		break;

		case 1:
		$nome = $valor;
		break;

		case 2:
		$curso = $valor;
		break;

		case 3:
		$semestre = $valor;
		break;

		case 4:
		$campus = $valor;
		break;

		case 5:
		$email = $valor;
		break;

		case 6:
		$senha = $valor;
	
		$conexao = new PDO('mysql:host=localhost;dbname=bdusf', 'root', '');
        try{
			$sql = 'INSERT INTO alunos (login, senha, ra, nome, curso, semestre, campus, email)
								VALUES (?, ?, ?, ?, ?, ?, ?, ?)';

			$stm = $conexao->prepare($sql);
			$retorno = false;


			$stm->bindValue(1, $login);
    		$stm->bindValue(2, $senha);
    		$stm->bindValue(3, $ra);
			$stm->bindValue(4, $nome);
			$stm->bindValue(5, $curso);
			$stm->bindValue(6, $semestre);
			$stm->bindValue(7, $campus);
			$stm->bindValue(8, $email);
			$retorno = $stm->execute();

		}catch(Exception $erro){
			echo 'Erro: ' . $erro->getMessage();
		}
		break;
	}

	if($c < 6){
		$c++;
	}else{
		$ra       = "";
		$login    = "";
	    $nome     = "";
	    $curso    = "";
	    $semestre = "";
	    $campus   = "";
	    $email    = "";
		$senha    = "";
		$c = 0;
	}

endforeach;
	header('Location: ../paginas/send-file.php');
} else {
	
}
?>	