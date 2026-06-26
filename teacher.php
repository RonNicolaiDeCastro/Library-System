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
        <title>Daraga Community College Library System v1.0</title>
		<link rel="apple-touch-icon" sizes="180x180" href="./apple-touch-icon.png">
		<link rel="icon" type="image/png" sizes="32x32" href="./favicon-32x32.png">
		<link rel="icon" type="image/png" sizes="16x16" href="./favicon-16x16.png">
		<link rel="manifest" href="./site.webmanifest">
        <?php include_once './includes/header.ext.php'; ?>
    </head>
    <body class="skin-blue fixed">
        
        <?php include_once './includes/header.php'; ?>
        
        
        <div class="wrapper row-offcanvas row-offcanvas-left">
            <?php include_once './includes/left-menu.php'; ?>
            <aside class="right-side">
                <section class="content">
                    <div class="tab-content">
                        
                        <!--Admin Profile========================================-->
                        <div class="tab-pane" id="ad-teacherProfile">
                            <?php require_once './pages/teacher/view_teacher_profile.php'; ?>
                        </div>
                        
                        
                        <!--Announcement========================================-->
                        <div class="tab-pane active" id="ad-announcementListTab">
                            <?php require_once './pages/announcment/view_announcement_list.php'; ?>
                        </div>
                        
                        <!--Student Grades========================================-->
                        <div class="tab-pane" id="teacher-gradesTablist">
                            <?php require_once './pages/teacher/grades/view_student_grade_list.php'; ?>
                        </div>
                        
                        <!--Class Schedule========================================-->
                        <div class="tab-pane" id="teacher-classScheduleTab">
                            <?php require_once './pages/admin/schedule/view_teacher_schedlist.php'; ?>
                        </div>
                        
                        <!--Year Book ========================================-->
                        <div class="tab-pane" id="ad-yearBook">
                            <?php require_once './pages/admin/yearbook/view_yearbook.php'; ?>
                        </div>
                        
                    </div>
                </section>
            </aside>
        </div><!--End of Wrapper-->
        
        
        <!--MODAL=========================================-->
       
        <!--add update announcement modal-->
        <?php require_once './pages/announcment/view_add_update_an_modal.php'; ?>
        
        <!--add Update Teacher modal-->
        <?php require_once './pages/admin/teacher/view_add_update_teacher_modal.php'; ?>
        <!--Teacher Subjects -->
        <?php require_once './pages/admin/teacher/view_teacher_subjectlist.php'; ?>
        
        <!--add update Student modal-->
        <?php require_once './pages/admin/student/view_add_student_modal.php'; ?>
        
        
        
        
        <!--MODAL-=============================-->
        
        <!--Add Update Student Grades=============-->
        <?php require_once './pages/teacher/grades/view_add_update_student_grades_modal.php'; ?>
        
        
        
        
        <?php include_once './includes/footer.ext.php'; ?>
        <script src="pages/app.js"></script>
        <script src="pages/table.admin.js"></script>
        <script src="pages/table.teacher.js"></script>
        <script src="pages/teacher/js_teacher.js"></script>
        <script src="pages/announcment/js_announcement.js"></script>
        <script src="pages/teacher/grades/js_grades.js"></script>
        <script src="pages/admin/schedule/js_schedule.js"></script>
        <script src="pages/admin/yearbook/js_yearbook.js"></script>
       
    </body>
</html>
