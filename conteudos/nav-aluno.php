<div id="sidebar"  class="nav-collapse ">
              <!-- sidebar menu start-->
              <ul class="sidebar-menu" id="nav-accordion">
              
                  <p class="centered"><a href="?acao=meu-perfil"><img src="../imagens/usuarios/jiraya.jpg" class="img-circle" width="100"></a></p>
                  <h5 class="centered"><?php echo $_SESSION['loginOnline'] ?></h5>
                    
                  <li class="mt">
                      <a class="active" href="?acao=meu-perfil">
                          <i class="fa fa-user"></i>
                          <span>Meu Perfil</span>
                      </a>
                  </li>
                  <?php
                     if($ativo==0){
                      echo "
                        <li class='sub-menu'>
                            <a href='?acao=cadastrar-grupo' >
                                <i class='fa fa-cogs'></i>
                                <span>Cadastrar Grupo</span>
                            </a>
                        </li>";
                      }

                    if($ativo==1){
                      echo '
                        <li class="sub-menu">
                            <a href="javascript:;" >
                                <i class="fa fa-book"></i>
                                <span>Compromissos</span>
                            </a>
                            <ul class="sub">
                                <li><a  href="?acao=notificacoes">Notificações</a></li>
                                <li><a  href="?acao=eventos">Eventos</a></li>
                            </ul>
                        </li>

                        <li class="sub-menu">
                            <a href="?acao=meu-grupo" >
                                <i class="fa fa-users "></i>
                                <span>Grupo</span>
                            </a>
                        </li>';
                    }
                  ?>

              </ul>
              <!-- sidebar menu end-->
  </div>