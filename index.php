<?php
	// iniciar sessão
	ob_start();
	session_start();
	// Se a sessão já existir redirecionar para home
	if(isset($_SESSION['loginOnline']) && (isset($_SESSION['senhaOnline']))){
		header("location: paginas/home.php"); exit;
	}		
	// Conexão com banco de dados
	include("conexao/conecta.php");	
?>

<html> <!-- Código da página Login -->
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Login</title>    
		<link rel="stylesheet" href="css/login.css">
	</head>
	<body>	
		<div class="logo-collab"><img id="logo-collab" src="imagens/logo.png"/></div>
		
		<div class="login">	
			<?php
				//mensagem de acesso negado
				if(isset($_GET['acao'])){
					if(!isset($_POST['entrar'])){
						$acao = $_GET['acao'];
						if($acao=='negado'){
							echo "<script>alert('Erro ao acessar, você precisa realizar o Login!');</script>";
						}
					}
				}
				// coletar dados do formulário		
				if(isset($_POST['entrar'])){
						$login = trim(strip_tags($_POST['login']));
						$senha = trim(strip_tags($_POST['senha']));					
					// Comandos SQL
					$select = "SELECT login, senha, nivel FROM usuarios WHERE login=:login AND senha=:senha UNION
							   SELECT login, senha, nivel FROM coordenador WHERE login=:login AND senha=:senha UNION
							   SELECT login, senha, nivel FROM visitante WHERE login=:login AND senha=:senha UNION
							   SELECT login, senha, nivel FROM admin WHERE login=:login AND senha=:senha";
					try{
						$result = $conexao->prepare($select);
						$result->bindParam(':login', $login, PDO::PARAM_STR);
						$result->bindParam(':senha', $senha, PDO::PARAM_STR);
						$result->execute();
						$contar = $result->rowCount();								

							// Condição para verificar registro
							if($contar>0){
								// Guardando variávies da sessão
								$linha = $result->fetch(PDO::FETCH_ASSOC);
								$_SESSION['loginOnline'] = $linha["login"];
								$_SESSION['senhaOnline'] = $linha["senha"];
								$_SESSION['nivel']       = $linha["nivel"];
								// mensagem de sucesso e redirecionamento
								echo "<div class='alerta-sucesso'>Redirecionando...</div>";
								header("refresh: 0.2, paginas/home.php");
							}else{
								echo "<div class='alerta-incorreto'>Login ou senha incorreta!</div>";
							}		
					}catch(PDOException $e){
						echo $e;
					}
				}
			?>
			<div class="titulo-caixa">CONECTE-SE</div>
			<form class="form-login" action="" method="POST">	
				<div class="form-grupo">
					<input value="" type="text" name="login" placeholder="Login" maxlength="">
				</div>
				<div class="form-grupo">
					<input value="" type="password" name="senha" placeholder="Senha" maxlength="">
				</div>
				<input class="btn-entrar" name="entrar" type="submit" value="Entrar"/>					
				<a class="link-esqueceu" href="paginas/esqueceu-senha.php">Esqueceu sua senha?</a>
			</form>
		</div>
		<footer>
			<div class="logo-usf">
				<a href="http://www.usf.edu.br" target="blank">
				<img src="imagens/logo-usf.png" width=100></a>
			</div>
		</footer>
	</body>
</html>