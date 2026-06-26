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
        <title>National Economic Development Authority Library Management Information System</title>
		<link rel="apple-touch-icon" sizes="180x180" href="./assets/img/favicons/apple-touch-icon.png">
		<link rel="icon" type="image/png" sizes="32x32" href="./assets/img/favicons/favicon-32x32.png">
		<link rel="icon" type="image/png" sizes="16x16" href="./assets/img/favicons/favicon-16x16.png">
		<link rel="manifest" href="./assets/img/favicons/site.webmanifest">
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
                        <div class="tab-pane" id="ad-adminProfileTab">
                            <?php require_once './pages/admin/view_admin_profile.php'; ?>
                        </div>
						
                        <!--Dashboard========================================-->
                        <div class="tab-pane active" id="ad-dashboardListTab">
                            <?php require_once './pages/dashboard/view_dashboard.php'; ?>
                        </div>
						
                        <!--Announcement========================================-->
                        <div class="tab-pane" id="ad-announcementListTab">
                            <?php require_once './pages/announcment/view_announcement_list.php'; ?>
                        </div>

                        <!--Book Circulation========================================-->
                        <div class="tab-pane" id="ad-circulationBookListTab">
                            <?php require_once './pages/admin/circulation/view_circulation.php'; ?>
                        </div>

                        <!--Book Downloads========================================-->
                        <div class="tab-pane" id="ad-borrowBookListTab">
                            <?php require_once './pages/admin/borrow/view_borrow.php'; ?>
                        </div>

                        <!--Return Book========================================-->
                        <div class="tab-pane" id="ad-returnBookListTab">
                            <?php require_once './pages/admin/return/view_returnbooks.php'; ?>
                        </div>

                        <!--Book Management========================================-->
                        <div class="tab-pane" id="ad-bookmanagementListTab">
                            <?php require_once './pages/admin/books/view_book_list.php'; ?>
                        </div>
						
                        <!--Book Category========================================-->
                        <div class="tab-pane" id="ad-cagtegortyListTab">
                            <?php require_once './pages/admin/books/category/view_category.php'; ?>
                        </div>
						
                        <!--Book Publisher========================================-->
                        <div class="tab-pane" id="ad-publisherListTab">
                            <?php require_once './pages/admin/books/publisher/view_publisher.php'; ?>
                        </div>
						
                        <!--Book Author========================================-->
                        <div class="tab-pane" id="ad-authorListTab">
                            <?php require_once './pages/admin/books/author/view_author.php'; ?>
                        </div>
						
                        <!--Book Rack========================================-->
                        <div class="tab-pane" id="ad-bookrackListTab">
                            <?php require_once './pages/admin/books/rack/view_rack.php'; ?>
                        </div>
						
                        <!--Update Books====================================-->
                        <div class="tab-pane" id="ad-bookUpdate">
                            <?php require_once './pages/admin/books/view_book_update.php'; ?>
                        </div>
                        
                        <!--Teacher List========================================-->
                        <div class="tab-pane" id="ad-teacherListTab">
                            <?php require_once './pages/admin/teacher/view_teacher_list.php'; ?>
                        </div>
                        
                        <!--Student List========================================-->
                        <div class="tab-pane" id="ad-studentListTab">
                            <?php require_once './pages/admin/student/view_student_list.php'; ?>
                        </div>
                        
                        <!--Update Student====================================-->
                        <div class="tab-pane" id="ad-studentUpdate">
                            <?php require_once './pages/admin/student/view_student_update.php'; ?>
                        </div>
                        
                        <!--Class Schedule========================================-->
                        <div class="tab-pane" id="ad-classScheduleTab">
                            <?php require_once './pages/admin/schedule/view_teacher_schedlist.php'; ?>
                        </div>
                        
                        <!--View Grades========================================-->
                        <div class="tab-pane" id="ad-studGrades">
                            <?php require_once './pages/admin/grade/view_student_grade.php'; ?>
                        </div>
                        
                        <!--Year Book ========================================-->
                        <div class="tab-pane" id="ad-yearBook">
                            <?php require_once './pages/admin/yearbook/view_yearbook.php'; ?>
                        </div>
                        
                        
                        <!--Members Archived========================================-->
                        <div class="tab-pane" id="ad-studArchived">
                            <?php require_once './pages/admin/student/view_student_archived_list.php'; ?>
                        </div>
                        
                        <!--Downloads Tracks========================================-->
                        <div class="tab-pane" id="ad-academicTrack">
                            <?php require_once './pages/admin/academic/view_academictrack.php'; ?>
                        </div>
                        <!--Subject========================================-->
                        <div class="tab-pane" id="ad-subjectList">
                            <?php require_once './pages/admin/subject/view_subject.php'; ?>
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
        
        <!--add update Schedule-->
        <?php require_once './pages/admin/schedule/view_add_update_schedule_modal.php'; ?>
		
        <!--add update Schedule-->
        <?php require_once './pages/admin/schedule/view_add_update_schedule_modal.php'; ?>
        
        <!--view Books-->
        <?php require_once './pages/admin/books/view_add_update_book_modal.php'; ?>
        
        <?php include_once './includes/footer.ext.php'; ?>
        <script src="pages/app.js"></script>
        <script src="pages/table.admin.js"></script>
        <script src="pages/table.teacher.js"></script>
        <script src="pages/admin/js_admin.js"></script>
        <script src="pages/announcment/js_announcement.js"></script>
		<script src="pages/dashboard/js_dashboard.js"></script>
		<script src="pages/admin/borrow/js_borrow.js"></script>
		<script src="pages/admin/circulation/js_circulation.js"></script>
		<script src="pages/admin/return/js_returnbooks.js"></script>
        <script src="pages/admin/teacher/js_teacher.js"></script>
        <script src="pages/admin/student/js_student.js"></script>
        <script src="pages/admin/academic/js_academic.js"></script>
        <script src="pages/admin/subject/js_subject.js"></script>
        <script src="pages/admin/schedule/js_schedule.js"></script>
        <script src="pages/admin/grade/js_grades.js"></script>
        <script src="pages/admin/yearbook/js_yearbook.js"></script>
		<!-- Books Management JS Required -->
		<script src="pages/admin/books/js_book.js"></script>
		<script src="pages/admin/books/category/js_category.js"></script>
		<script src="pages/admin/books/author/js_author.js"></script>
		<script src="pages/admin/books/publisher/js_publisher.js"></script>
		<script src="pages/admin/books/rack/js_rack.js"></script>
    </body>
</html>
