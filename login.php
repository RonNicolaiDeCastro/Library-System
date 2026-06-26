<?php
   $userid = '';
   $userno = '';
   $priv = '';
   $name = '';
?>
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
		<link rel="apple-touch-icon" sizes="180x180" href="./assets/img/favicons/apple-touch-icon.png">
		<link rel="icon" type="image/png" sizes="32x32" href="./assets/img/favicons/favicon-32x32.png">
		<link rel="icon" type="image/png" sizes="16x16" href="./assets/img/favicons/favicon-16x16.png">
		<link rel="manifest" href="./assets/img/favicons/site.webmanifest">
        <?php include './includes/header.ext.php'; ?>
		<style>
			.sweet-alert h2 {color:#000000 !important;}
			.reset-opt{margin-left:0 !important;margin-right:10px !important;}
		</style>
    </head>
    <body class="bg-black">
        <div class="sms-loading"></div>
                <div class="form-box" id="login-box">
                    <div class="header bg-blue">DCCLS - Login
                        <a href="index.php"><img src="assets/img/logo/dcomc-logo.png" alt="slogo" style="border-radius: 50%;" class="img-responsive" /></a>
                    </div>
                        <div class="body bg-gray">
                            <div class="tab-content">
                                <div class="tab-pane active" id="loginTab">
                                    <div class="form-group">
                                        <input type="text" id="userid" class="form-control" placeholder="User ID"/>
                                    </div>
                                    <div class="form-group">
                                        <input type="password" id="password" class="form-control" placeholder="Password"/>
                                    </div>
                                    <button type="button" onclick="login_user();" class="btn bg-blue btn-block">Sign me in</button> 
                                </div>
                                
                                <div class="tab-pane" id="registerTab">
                                   <label>Student No.</label>
                                   <div class="input-group">
                                        <input type="text" class="form-control" id="reg_studno" />
                                        <div class="input-group-btn">
                                            <button type="button" class="btn btn-primary" onclick="check_studentno();">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </div>
                                   </div>
                                    <label>Password</label>
                                    <input type="text" class="form-control" id="reg_password" readonly />
                                    <!--<label>ReType-Password</label>
                                    <input type="password" class="form-control" id="reg_repassword" />-->
                                    <label>Name</label>
                                    <input type="text" class="form-control" id="reg_name" readonly />
                                    <label>Date of Birth</label>
                                    <input type="date" class="form-control" id="reg_dob" />
                                    <label>Gender</label>
                                    <select id="reg_gender" class="form-control">
                                        <option value=""></option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                    </select>
                                    <label>Citizenship</label>
                                    <input type="text" class="form-control" id="reg_citizenship" />
                                    <label>Contact No.</label>
                                    <input type="number" class="form-control" id="reg_contactno" />
                                    <label>Email</label>
                                    <input type="text" class="form-control" id="reg_email" />
                                    <label>Address</label>
                                    <input type="text" class="form-control" id="reg_address" />
                                    <h4 class="headline">Emergency Contact</h4>
                                    <label>Name</label>
                                    <input type="text" class="form-control" id="reg_emName" />
                                    <label>Contact No</label>
                                    <input type="number" class="form-control" id="reg_emContact" />
                                    
                                    <br />
                                    <button id="reg-button" name="reg-button" type="button" onclick="register_student();" class="btn btn-success btn-block">Register</button> 
                                 </div>
                                
                                <div class="tab-pane" id="forgetPasswordTab">
                                    <div class="panel panel-primary">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">Forget Password</h4>
                                        </div>
                                        <div class="panel-body">
											<form action="" method="">
												<div class="form-group"> 
													<div class="radio">
														<label class="pull-left">
															<input class="reset-opt" type="radio" name="resetuser" value="student" checked>
															Student
														</label>
														<label class="pull-left m-l-35">
															<input class="reset-opt" type="radio" name="resetuser" value="teacher">
															Teacher
														</label>
													</div>
												</div>
                                                <label>Email Address</label>
                                                <input type="email" name="reset_email" id="reset_email" class="form-control input-sm" />
                                                <br />
                                                <button id="forgot_password_btn" type="button" class="btn btn-primary pull-right" onclick="forgot_password()">
                                                    <i id="f-icon" class="fa fa-envelope"></i> Submit
                                                </button>
                                            </form>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                           
                        </div>
                        <div class="footer bg-gray">                                                               
                             
                          <!--  <p><a href="#">I forgot my password</a></p>-->
                            <a href="#loginTab" data-toggle="tab" class="text-center">Login</a> <br />
                            <a href="#registerTab" data-toggle="tab" class="text-center">Register New Student</a> <br />
                            <a href="#forgetPasswordTab" data-toggle="tab" class="text-center">Forget Password</a>
                            
                        </div>

                    <div class="margin text-center">
                         <!-- <span>Choose to sign-in</span>
                        <br/>
                        <label><input type="checkbox" id="profLogin" > PROFESSOR</label>
                        <label><input type="checkbox" id="studLogin" > STUDENT</label>
                     
                        <button class="btn bg-light-blue btn-circle"><i class="fa fa-facebook"></i></button>
                        <button class="btn bg-aqua btn-circle"><i class="fa fa-twitter"></i></button>
                        <button class="btn bg-red btn-circle"><i class="fa fa-google-plus"></i></button>-->

                    </div>
                </div>
        <?php include './includes/footer.ext.php'; ?>
        <script src="pages/app.js"></script>
        <script src="pages/user/js_user-login.js"></script>
    </body>
</html>
