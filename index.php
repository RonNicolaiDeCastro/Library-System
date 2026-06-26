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
        <?php include './includes/header.opac.php'; ?>
		<style>

		</style>
		
    </head>
    <body id="main-search-page">
			<div class="container">
			  <div class="row">
			    <div class="col-sm-12 hidden-xs">
			      <div class="bs-example" data-example-id="default-navbar">
			        <nav class="navbar navbar-default opac-nav">
			          <div class="container-fluid">
			            <div class="navbar-header">
			              <button type="button" class="collapsed navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
			                <span class="sr-only">Toggle navigation</span>
			                <span class="icon-bar"></span>
			                <span class="icon-bar"></span>
			                <span class="icon-bar"></span>
			              </button>
			              <a href="index.php" class="navbar-brand"><img src="./assets/img/logo/dcomc-logo.png" class="img-responsive logo-opac" /><span>DARAGA COMMUNITY COLLEGE <br>LIBRARY</span></a>
			            </div>
			            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
			              <ul class="nav navbar-nav navbar-right" style="margin-top: 20px;">
			                <li>
			                  <a href="index.php">OPAC</a>
			                </li>						  
			                <li>
			                  <a href="javascript:void(Tawk_API.toggle())">Ask Librarian </a>
			                </li>
							<li>
							  <a href="login.php">Login</a>
							</li>
			              </ul>
			            </div>
			          </div>
			        </nav>
			      </div>
			    </div>
			  </div>
			</div>
			<div class="container">
			  <div class="row">
			    <div class="col-md-6 col-md-offset-3">
					<h1 class="opac-header-search"> Online Public Access Catalog</h1>
					  <form class="opac-search-form" action="category.php" method="get">
						<div class="form-group opac-search-form-group" style="margin-bottom:20px;">
						  <input type="text" name="search_title" id="search_title" class="form-control opac-search-input-field" placeholder="Search for Book Title..." value=""/>
						  <button type="submit" name="search_btn" id="search_btn" class="btn btn-default opac-search-button" value="1"><i class='fa fa-search fa-1x' style='color:#fff'></i></button>
						</div>
					  </form>
				</div>
			  </div>
			</div>
		 <footer id="footer" style="">
			<div class="container">
			  <div class="row">
			    <div class="col-xs-12">
				<h4 style="margin:0;padding:0;">Daraga Community College Library System v1.0</h4>
				<p>Salvation, Daraga Albay</p>
				<p>dcomcdeans2020office@gmail.com</p>
				</div>
			  </div>
			</div>
		 </footer>
        <?php include './includes/footer.ext.php'; ?>
        <script src="pages/app.js"></script>
		
		<script type="text/javascript">
			//get all data from the form
			   $(document).ready(function (){					

			   });
		</script>
		<!--Start of Tawk.to Script-->
		<script type="text/javascript">
		var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
		(function(){
		var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
		s1.async=true;
		s1.src='https://embed.tawk.to/6728f4714304e3196adcef93/1ibrvln3g';
		s1.charset='UTF-8';
		s1.setAttribute('crossorigin','*');
		s0.parentNode.insertBefore(s1,s0);
		})();
		</script>
		<!--End of Tawk.to Script-->
    </body>
</html>