<?php
    ob_start();
    session_start();
    // função para proteger as paginas, redireciona para index enquanto não houver login
    include("../funcoes/proteger-paginas.php");
    proteger();   
    // Conexão com banco de dados
    include("../conexao/conecta.php");
    // Coletando nível de acesso
    $nivel = $_SESSION['nivel'];
    // Verifica se o aluno está ativo em algum grupo
    include("../funcoes/verificar-ativo.php");
?>
<html lang="pt-br">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="Dashboard">
    <meta name="keyword" content="Dashboard, Bootstrap, Admin, Template, Theme, Responsive, Fluid, Retina">

    <title>USF COLLAB</title>
    
    <!-- CSS INTERNO -->
    <link rel="stylesheet" href="../css/home.css"/>

    <!-- Bootstrap core CSS -->
    <link href="../assets/css/bootstrap.css" rel="stylesheet">
    <!--external css-->
    <link rel="stylesheet" type="text/css" href="../assets/font-awesome/css/font-awesome.css">
    <link rel="stylesheet" type="text/css" href="../assets/css/zabuto_calendar.css">
    <link rel="stylesheet" type="text/css" href="../assets/js/gritter/css/jquery.gritter.css" />
    <link rel="stylesheet" type="text/css" href="../assets/lineicons/style.css">    
    
    <!-- Custom styles for this template -->
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/style-responsive.css" rel="stylesheet">

    <script src="../assets/js/chart-master/Chart.js"></script> 
  </head>

  <body>
    <section id="container" >
        <!-- ************************* TOP BAR CONTENT & NOTIFICATIONS ************************* -->
        <!--header start-->
        <header class="header black-bg">
                <!-- ** INCLUDE HEADER AQUI ** -->
            <?php                  
              // verificando níveis
              if($nivel == 0){ include("../conteudos/header-visitante.php"); }
              if($nivel == 1){ include("../conteudos/header-aluno.php"); }
              if($nivel == 2){ include("../conteudos/header-lider.php"); }
              if($nivel == 3){ include("../conteudos/header-coordenador.php"); }
              if($nivel == 4){ include("../conteudos/header-admin.php"); }
            ?> 
          </header>
        <!--header end-->
        
        <!-- ************************* SIDEBAR MENU ************************* -->
        <!--sidebar start-->
        <aside>
            <!-- ** INCLUDE NAV AQUI ** --> 
            <?php                  
              // verificando níveis
              if($nivel == 0){ include("../conteudos/nav-visitante.php"); }
              if($nivel == 1){ include("../conteudos/nav-aluno.php"); }
              if($nivel == 2){ include("../conteudos/nav-lider.php"); }
              if($nivel == 3){ include("../conteudos/nav-coordenador.php"); }
              if($nivel == 4){ include("../conteudos/nav-admin.php"); }
            ?>     
        </aside>
        <!--sidebar end-->
        
        <!-- ************************* CONTENT ************************* -->        
        <!--main content start-->
        <section id="main-content">
          <section class="tamanho-minimo">       
            <section class="wrapper">

              <!-- ** INCLUDE SECTION AQUI ** -->
              <?php 
                if(isset($_GET['acao'])){
                    $acao = $_GET['acao'];
                    // MEU PERFIL                   
                    if($acao == 'meu-perfil'){ include("../paginas/meu-perfil.php");}
                    // NOTIFICAÇÕES                   
                    if($acao == 'notificacoes'){ include("../paginas/notificacoes.php");}
                    // EVENTOS                   
                    if($acao == 'eventos'){ include("../paginas/eventos.php");}
                    // MEU GRUPO                   
                    if($acao == 'meu-grupo'){ include("../paginas/meu-grupo.php");}

                    // CADASTRAR GRUPO                   
                    if($acao == 'cadastrar-grupo'){
                      if($ativo == 0){
                        include("../paginas/cadastrar-grupo.php");
                      }else{
                        echo "Você já é membro de um Grupo!";
                      }
                    }

                    // PAINEL DE ADMINISTRADOR                                   
                    if($acao == 'painel'){
                      if($nivel == 4){
                        include("../paginas/painel-admin.php");
                      }else{
                        echo "Você não tem permissão de acesso!";
                      }                    
                    }

                    // GERENCIAR GRUPO                   
                    if($acao == 'gerenciar-grupo'){
                      if($nivel == 2 || $nivel == 3 || $nivel == 4){
                        include("../paginas/gerenciar-grupo.php");
                      }else{
                        echo "Você não tem permissão de acesso!";
                      }                    
                    }

                    // ALIMENTAR SISTEMA
                    if($acao == 'alimentar-sistema'){
                      if($nivel == 4){
                        include("../paginas/alimentar-sistema.php");
                      }else{
                        echo "Você não tem permissão de acesso!";
                      }                    
                    }

                } else{
                  // verificando níveis
                  if($nivel == 0){ include("../conteudos/section-visitante.php"); }
                  if($nivel == 1){ include("../conteudos/section-aluno.php"); }
                  if($nivel == 2){ include("../conteudos/section-lider.php"); }
                  if($nivel == 3){ include("../conteudos/section-coordenador.php"); }
                  if($nivel == 4){ include("../conteudos/section-admin.php"); }
                }
              ?>
            </section>
          </section> <!-- FIM DO TAMANHO MINIMO -->
        </section>
        <!--main content end-->

        <!-- ************************* FOOTER ************************* -->
        <!--footer start-->
        <footer class="site-footer">
            <div class="text-center">
              <img class="logo-rodape" src="../imagens/logo-claro.png" width=100>
              <br>USF - Universidade São Francisco | Todos os direitos reservados.
            </div>
        </footer>
        <!--footer end-->

    </section>

      <!-- js placed at the end of the document so the pages load faster -->
      <script src="../assets/js/jquery.js"></script>
      <script src="../assets/js/jquery-1.8.3.min.js"></script>
      <script src="../assets/js/bootstrap.min.js"></script>
      <script class="include" type="text/javascript" src="../assets/js/jquery.dcjqaccordion.2.7.js"></script>
      <script src="../assets/js/jquery.scrollTo.min.js"></script>
      <script src="../assets/js/jquery.nicescroll.js" type="text/javascript"></script> <!-- SCROLL PERSONALIZADO -->
      <script src="../assets/js/jquery.sparkline.js"></script>


      <!--common script for all pages-->
      <script src="../assets/js/common-scripts.js"></script>
      
      <!-- Scripts USFCOLLAB -->
      <script type="text/javascript" src="../js/funcoesJs.js"></script>




      <script type="text/javascript" src="../assets/js/gritter/js/jquery.gritter.js"></script>
      <script type="text/javascript" src="../assets/js/gritter-conf.js"></script>

      <!--script for this page-->
      <script src="../assets/js/sparkline-chart.js"></script>    
  	  <script src="../assets/js/zabuto_calendar.js"></script>

  	<!-- SCRIPT POPUP -->
  	<script type="text/javascript"> 
    //verificando se o storage possui a variável setada, caso contrário exibe o popup
    if (!window.sessionStorage.getItem("popup-exibida")){
           $(document).ready(function () {
          var unique_id = $.gritter.add({
            // (string | mandatory) the heading of the notification
            title: 'Bem vindo ao USFCOLLAB!',
            // (string | mandatory) the text inside the notification
            text: 'Se precisar de ajuda para utilizar o sistema, envie uma mensagem para <a href="http://www.usf.edu.br" target="_blank" style="color:#ffd777">www.usf.edu.br/mensagens</a>.',
            // (string | optional) the image to display on the left
            image: '../imagens/logo-quebracabeca.png',
            // (bool | optional) if you want it to fade out on its own or just sit there
            sticky: true,
            // (int | optional) the time you want it to be alive for before fading out
            time: '',
            // (string | optional) the class name you want to apply to that specific message
            class_name: 'my-sticky-class'
          });
          return false;
          });
    }
    // setar cookie para impedir uma nova exibição
     window.sessionStorage.setItem("popup-exibida", "1");
  	</script>

 <!--  	SCRIPT CALENDARIO -->
  	<script type="application/javascript">
          $(document).ready(function () {
              $("#date-popover").popover({html: true, trigger: "manual"});
              $("#date-popover").hide();
              $("#date-popover").click(function (e) {
                  $(this).hide();
              });
          
              $("#my-calendar").zabuto_calendar({
                  action: function () {
                      return myDateFunction(this.id, false);
                  },
                  action_nav: function () {
                      return myNavFunction(this.id);
                  },
                  ajax: {
                      url: "show_data.php?action=1",
                      modal: true
                  },
                  legend: [
                      {type: "text", label: "Special event", badge: "00"},
                      {type: "block", label: "Regular event", }
                  ]
              });
          });          
          
          function myNavFunction(id) {
              $("#date-popover").hide();
              var nav = $("#" + id).data("navigation");
              var to = $("#" + id).data("to");
              console.log('nav ' + nav + ' to: ' + to.month + '/' + to.year);
          }
      </script>
  </body>
</html>
