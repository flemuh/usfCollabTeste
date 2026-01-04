
<html>  
	<head>
		<meta charset="utf-8">
		<title>Ops!</title>
		<link rel="stylesheet" href="../css/erro.css">
	</head>
	<body>

		<img src="../imagens/erro404.png"><br>
		<p>O arquivo que você está procurando foi<br>
		excluído ou movido de lugar!</p>

		<div id="codigo-erro">
		<?php 
			if(isset($_GET['erro'])){
				echo 'Erro: '.$_GET['erro'];
			}
		?>
		</div>
		
	</body>
</html>
	
