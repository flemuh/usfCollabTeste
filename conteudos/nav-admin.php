<div id="sidebar"  class="nav-collapse">
              <!-- sidebar menu start-->
              <ul class="sidebar-menu" id="nav-accordion">
              
                  <p class="centered"><a href="#"><img src="../imagens/icon-adm.png" class="img-circle" width="100"></a></p>
                  <h5 class="centered">ADMINISTRADOR</h5>                    
                  
				         <li class="mt">
                      <a class="" href="home.php?acao=painel">
                          <i class="fa fa-dashboard "></i>
                          <span>Painel Administrativo</span>
                      </a>
                 </li>
				  				  
                 <li class="sub-menu">
                      <a class="<?php if($acao == 'alimentar-sistema') echo 'active';?>" href="home.php?acao=alimentar-sistema">
                          <i class="fa fa-database"></i>
                          <span>Alimentar Sistema</span>
                      </a>
                 </li>

                 <li class="sub-menu">
                      <a href="javascript:;" >
                          <i class="fa fa-share-square-o"></i>
                          <span>Cadastrar</span>
                      </a>
                      <ul class="sub">
                          <li><a  href="#">Aluno</a></li>
                          <li><a  href="#">Coordenador</a></li>
                          <li><a  href="#">Visitante</a></li>
                          <li><a  href="#">Grupo</a></li>
                      </ul>
                  </li>

                  <li class="sub-menu">
                      <a href="javascript:;" >
                          <i class="fa fa-pencil-square-o"></i>
                          <span>Gerenciar</span>
                      </a>
                      <ul class="sub">
                          <li><a  href="general.html">Aluno</a></li>
                          <li><a  href="buttons.html">Coordenador</a></li>
                          <li><a  href="general.html">Visitante</a></li>
                          <li><a  href="buttons.html">Grupo</a></li>
                      </ul>
                  </li>

                  <li class="sub-menu">
                      <a href="javascript:;" >
                          <i class="fa fa-unlock-alt"></i>
                          <span>Alterar Permissões</span>
                      </a>
                  </li>

              </ul>
              <!-- sidebar menu end-->
</div>