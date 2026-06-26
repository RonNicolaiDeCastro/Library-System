<?php require_once './includes/auth.inc.php'; ?>
<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title>Daraga Community College Library System v1.0 - Student</title>
		<link rel="apple-touch-icon" sizes="180x180" href="./assets/img/favicons/apple-touch-icon.png">
		<link rel="icon" type="image/png" sizes="32x32" href="./assets/img/favicons/favicon-32x32.png">
		<link rel="icon" type="image/png" sizes="16x16" href="./assets/img/favicons/favicon-16x16.png">
		<link rel="manifest" href="./assets/img/favicons/site.webmanifest">
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
        <?php include_once './includes/header.ext.php'; ?>
    </head>
    <body class="skin-blue fixed">
        
        <?php include_once './includes/header.php'; ?>
        
        
        <div class="wrapper row-offcanvas row-offcanvas-left">
			<aside class="left-side sidebar-offcanvas">
				<section class="sidebar">
						<div class="user-panel">
							<!--<div class="pull-left image">
								<img src="assets/img/logo/user01.png" class="img-circle" alt="User Image" />
							</div>
							<div class="pull-left info">
								<p><a href="#stud-Profile" data-toggle="tab">Hello, <?php echo $name; ?></a></p>
								<a href="#"><i class="fa fa-circle text-success prof-online"></i> <?php echo $priv; ?></a>
							</div>-->
						</div>
						<ul class="sidebar-menu">
							<li class="active">
								<a href="#ad-dashboardStudentListTab" data-toggle="tab">
									<i class="fa fa-home"></i> <span>Home</span>
								</a>
							</li>
							<li>
								<a href="#borrow-books" data-toggle="tab">
									<i class="fa fa-book"></i> <span>My Borrowed Books</span>
								</a>
							</li>
							<li>
								<a href="#stud-schedule" data-toggle="tab">
									<i class="fa fa-bell"></i> <span>Notification</span>
								</a>
							</li>
							<li>
								<a href="#library-card" data-toggle="tab">
									<i class="fa fa-credit-card"></i> <span>My Library Card</span>
								</a>
							</li>
						</ul>
				</section>
			</aside>
            <aside class="right-side">
                <section class="content">
                    <div class="tab-content">
                        
                        <!--Profile========================================-->
                        <div class="tab-pane" id="stud-Profile">
                            <?php require_once './pages/admin/student/view_student_update.php'; ?>
                        </div>
                        
                        <!--Dashboard========================================-->
                        <div class="tab-pane active" id="ad-dashboardStudentListTab">
                            <?php require_once './pages/student/view_student_dashboard.php'; ?>
                        </div>
						
                         <!--Announcement========================================-->
                        <div class="tab-pane" id="ad-announcementListTab">
                            <?php require_once './pages/announcment/view_announcement_list.php'; ?>
                        </div>
                        
                         
                         <!--Grades========================================-->
                        <div class="tab-pane" id="borrow-books">
                            <?php require_once './pages/student/books/borrowed-book.php'; ?>
                        </div>
                         
                         <!--My Schedule========================================-->
                        <div class="tab-pane" id="library-card">
                            <?php require_once './pages/student/books/library-card.php'; ?>
                        </div>
                        
                    </div>
                </section>
            </aside>
        </div><!--End of Wrapper-->
        
        
        <!--MODAL=========================================-->
       
        <!--add update announcement modal-->
        <?php require_once './pages/announcment/view_add_update_an_modal.php'; ?>
        
        <!--add update Student modal-->
        <?php require_once './pages/admin/student/view_add_student_modal.php'; ?>
        
        
        <?php include_once './includes/footer.ext.php'; ?>
        <script src="pages/app.js"></script>
        <script src="pages/table.admin.js"></script>
        <script src="pages/table.student.js"></script>
        <script src="pages/announcment/js_announcement.js"></script>
        <script src="pages/admin/student/js_student.js"></script>
        <script src="pages/student/books/js_studbooks.js"></script>
       
    </body>
</html>
