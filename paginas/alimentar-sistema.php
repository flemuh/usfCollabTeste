<div class="col-md-12" style="margin: auto;">
  
  <h1><i class="fa fa-angle-right"></i> Alimentar Sistema</h1>  

    <form action="" name="formulario" method="post" enctype="multipart/form-data">
      <input type="hidden" name="MAX_FILE_SIZE" value="4000000" />
      <input type="file" name="file" onchange="this.form.submit();"/>
      <div class="file-false"><span class="glyphicon glyphicon-file"></span></div>

  </form>
    
	
</div>	

<?php

if(isset($_FILES['file']['tmp_name'])){

    // Exigindo requisião da classe SimplesXLSX
  require_once "../funcoes/SimpleXLSX.class.php";
    
    //Instanciando conexão 
  $conexao = new PDO('mysql:host=localhost;dbname=bdusf', 'root', '');

    // Adicionar o arquivo enviado e já verificado à uma variável
  $arquivo  = $_FILES['file']['tmp_name'];

    // Instanciando classe SimpleXLSX, criando objeto XLSX
  $xlsx = new SimpleXLSX($arquivo);
    
    // Criando estrutura da Tabela    
  echo '<div class="col-md-12" style="margin: auto;">
            <div class="content-panel">
              <h4><i class="fa fa-angle-right"></i> Tabela de Alunos</h4>';
                  
  echo '<table class="table" style="margin-top: -990px;">
         <thead><td>RA</td><td>Nome</td><td>CURSO</td><td>SEMESTRE</td><td>CAMPUS</td><td>EMAIL</td><td>CPF</td>';

  // Coletando Colunas
  list($cols,) = $xlsx->dimension();

  // Adicionando as linhas da tabela aos Arrays e percorrendo-os
  foreach($xlsx->rows() as $chave => $valor):
        if ($chave == 0) continue; // Pulando Linha de Cabeçalho
          echo '<tr>';
          $ra       = trim($valor[0]);
          $nome     = trim($valor[1]);
          $curso    = trim($valor[2]);
          $semestre = trim($valor[3]);
          $campus   = trim($valor[4]);
          $email    = trim($valor[5]);
          $login    = trim($valor[0]);
          $senha    = trim($valor[6]);
          $cpf      = trim($valor[6]);

        echo '<form action="../funcoes/inserir-dados.php" name="form" method="post" enctype="multipart/form-data">';
            echo '<td><input type="text" name="valor[]" size="11" value="'.$ra.'"/></td>';
            echo '<td><input type="text" name="valor[]" size="25" value="'.$nome.'"/></td>';
            echo '<td><input type="text" name="valor[]" size="25" value="'.$curso.'"/></td>';
            echo '<td><input type="text" name="valor[]" size="2"  value="'.$semestre.'"/></td>';
            echo '<td><input type="text" name="valor[]" size="10" value="'.$campus.'"/></td><br />';
            echo '<td><input type="text" name="valor[]" size="15" value="'.$email.'"/></td><br />';
            echo '<td><input type="text" name="valor[]" size="11" value="'.$cpf.'"/></td><br />';
            echo '<td>

                      <a class="check" style="display: none;">
                        <i class="fa fa-check-square"></i>
                      </a>
                      <a class="spin">
                        <i class="fa fa-spinner fa-pulse"></i>
                      </a>
                      <button class="btn btn-danger btn-xs"><i class="fa fa-trash-o "></i></button>
                  </td>';
            
    endforeach;
    echo '</table>';
    echo '<button type="submit" class="btn btn-success btn-lg" value="enviar">Enviar
    <span class="glyphicon glyphicon-chevron-right"></span></button>';
    echo '</form>';

    /*$retorno = $xlsx->inserirDados();

    if($retorno == true){
      echo "Tabela inserida com sucesso!";
    } else {
      echo "Esses dados ja existem no banco de dados!";
    }*/

} else {

  }

?>