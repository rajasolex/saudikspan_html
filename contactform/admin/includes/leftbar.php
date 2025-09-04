<?php
session_start();
error_reporting(0);
include('./config.php');
?>

 <div class="main-menu menu-fixed menu-dark menu-accordion menu-shadow" data-scroll-to-active="true">
    <div class="main-menu-content">
      <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
        <li class=" nav-item"><a href="dashboard.php?p=567345436657687698789677"><i class="ft-grid"></i><span class="menu-title" data-i18n="nav.dash.main">Dashboard</span></a>
        </li>
     <li class=" nav-item"><a href="#"><i class="la la-envelope"></i><span class="menu-title" data-i18n="nav.page_headers.main">Manage Contact</span></a>
          <ul class="menu-content">
            <li><a class="menu-item" href="todays-contact.php" data-i18n="nav.page_headers.headers_breadcrumbs_basic">Today Contacts</a>
            </li>
            <li><a class="menu-item" href="last-sevendays-contacts.php" data-i18n="nav.page_headers.headers_breadcrumbs_top">Last 7 Days Contacts</a>
            </li>
        <li><a class="menu-item" href="all-contacts.php" data-i18n="nav.page_headers.headers_breadcrumbs_top">
        All Contacts</a>
            </li>
          </ul>
        </li>

  

        <li class=" nav-item"><a href="#"><i class="la la-download"></i><span class="menu-title" data-i18n="nav.footers.main">Report</span></a>
          <ul class="menu-content">
            <li><a class="menu-item" href="select-dates.php" data-i18n="nav.footers.footer_light">Between Dates</a>
            </li>
            <li><a class="menu-item" href="search.php" data-i18n="nav.footers.footer_dark">Search</a>
            </li>         
          </ul>
        </li>

        <li class=" nav-item"><a href="index_edit.php"><i class="ft-globe"></i><span class="menu-title" data-i18n="nav.dash.main">Edit Home Page</span></a>
        </li>

    <li class=" nav-item"><a href="#"><i class="ft-globe"></i><span class="menu-title" data-i18n="nav.footers.main">Edit Page-1 Project Pics</span></a>

      <?php 
          $sql ="SELECT id,projectName from projectspage1";
            $query = $dbh -> prepare($sql);
              $query->execute();
                $results=$query->fetchAll(PDO::FETCH_OBJ);
                $cnt=1;
                  if($query->rowCount() > 0):
                    foreach($results as $result):
                  ?>

      <ul class="menu-content">

        <li><a class="menu-item" href="../../project_gallery/edit_pics/?galId=<?php echo htmlentities ($result->id);?>" data-i18n="nav.footers.footer_light"><?php echo htmlentities ($result->id);?> &nbsp; <?php echo htmlentities($result->projectName);?></a></li>

      </ul>

      <?php $cnt++;?>
      <?php endforeach;?>
      <?php endif;?>
    </li>  
        
    <li class=" nav-item"><a href="#"><i class="ft-globe"></i><span class="menu-title" data-i18n="nav.footers.main">Edit Page-2 Project Pics</span></a>

      <?php 
          $sql ="SELECT id,projectName from projectspage2";
            $query = $dbh -> prepare($sql);
              $query->execute();
                $results=$query->fetchAll(PDO::FETCH_OBJ);
                $cnt=1;
                  if($query->rowCount() > 0):
                    foreach($results as $result):
                  ?>

      <ul class="menu-content">

        <li><a class="menu-item" href="../../project_gallery/edit_pics/?galId=<?php echo htmlentities ($result->id);?>" data-i18n="nav.footers.footer_light"><?php echo htmlentities ($result->id);?> &nbsp; <?php echo htmlentities($result->projectName);?></a></li>

      </ul>

      <?php $cnt++;?>
      <?php endforeach;?>
      <?php endif;?>
    </li>  

        
    <li class=" nav-item"><a href="#"><i class="ft-globe"></i><span class="menu-title" data-i18n="nav.footers.main">Edit Page-3 Project Pics</span></a>

      <?php 
          $sql ="SELECT id,projectName from projectspage3";
            $query = $dbh -> prepare($sql);
              $query->execute();
                $results=$query->fetchAll(PDO::FETCH_OBJ);
                $cnt=1;
                  if($query->rowCount() > 0):
                    foreach($results as $result):
                  ?>

      <ul class="menu-content">

        <li><a class="menu-item" href="../../project_gallery/edit_pics/?galId=<?php echo htmlentities ($result->id);?>" data-i18n="nav.footers.footer_light"><?php echo htmlentities ($result->id);?> &nbsp; <?php echo htmlentities($result->projectName);?></a></li>

      </ul>

      <?php $cnt++;?>
      <?php endforeach;?>
      <?php endif;?>
    </li>  
        
    <li class=" nav-item"><a href="#"><i class="ft-globe"></i><span class="menu-title" data-i18n="nav.footers.main">Edit Page-4 Project Pics</span></a>

      <?php 
          $sql ="SELECT id,projectName from projectspage4";
            $query = $dbh -> prepare($sql);
              $query->execute();
                $results=$query->fetchAll(PDO::FETCH_OBJ);
                $cnt=1;
                  if($query->rowCount() > 0):
                    foreach($results as $result):
                  ?>

      <ul class="menu-content">

        <li><a class="menu-item" href="../../project_gallery/edit_pics/?galId=<?php echo htmlentities ($result->id);?>" data-i18n="nav.footers.footer_light"><?php echo htmlentities ($result->id);?> &nbsp; <?php echo htmlentities($result->projectName);?></a></li>

      </ul>

      <?php $cnt++;?>
      <?php endforeach;?>
      <?php endif;?>
    </li>  
        
    <li class=" nav-item"><a href="#"><i class="ft-globe"></i><span class="menu-title" data-i18n="nav.footers.main">Edit Page-5 Project Pics</span></a>

      <?php 
          $sql ="SELECT id,projectName from projectspage5";
            $query = $dbh -> prepare($sql);
              $query->execute();
                $results=$query->fetchAll(PDO::FETCH_OBJ);
                $cnt=1;
                  if($query->rowCount() > 0):
                    foreach($results as $result):
                  ?>

      <ul class="menu-content">

        <li><a class="menu-item" href="../../project_gallery/edit_pics/?galId=<?php echo htmlentities ($result->id);?>" data-i18n="nav.footers.footer_light"><?php echo htmlentities ($result->id);?> &nbsp; <?php echo htmlentities($result->projectName);?></a></li>

      </ul>

      <?php $cnt++;?>
      <?php endforeach;?>
      <?php endif;?>
    </li>  

    <li class=" nav-item"><a href="logout.php"><i class="ft-power"></i><span class="menu-title" data-i18n="nav.dash.main">Logout</span></a>
    </li>
        <!-- <li class=" nav-item"><a href="update-email.php"><i class="la la-envelope"></i><span class="menu-title" data-i18n="nav.dash.main">Update Email</span></a>
        </li> -->

   
      </ul>
    </div>
  </div>