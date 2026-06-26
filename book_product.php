<?php
$userid = '';
$userno = '';
$priv = '';
$name = '';
require_once 'pages/app.class.php';

$book_id = $_GET['pid'];
$opcbookprod = new App();

$sql = "SELECT tblbooks.b_no,tblbooks.b_qty,tblbooks.b_name,tblbooks.b_img, tblbooks.b_qtyRand, 
				tblbooks.b_desc,tblbooks.b_isbn,tblbooks.b_status, tblbooks.b_year, tblbooks.b_bplace,
				tblbooks.b_date,tblbooks.b_type,tblbooks.b_notes,tblbooks.b_pages,tblcategory.*,tblauthor.*,
				tblpublisher.*,tblrack.* FROM tblbooks  
				left join tblcategory on tblbooks.b_cat = tblcategory.cat_id
				left join tblauthor on tblbooks.b_aut = tblauthor.aut_id
				left join tblpublisher on tblbooks.b_pub = tblpublisher.pub_id
				left join tblrack on tblbooks.b_rack = tblrack.r_id 
                WHERE tblbooks.b_no = ?";
$r = $opcbookprod->connect()->prepare($sql);
$r->execute([$book_id]);
$sinfo = $r->fetch();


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
    <body id="category-page">
		<!-- Fixed navbar -->
		<nav class="navbar navbar-default navbar-fixed-top category-page">
		  <div class="container">
			<div class="navbar-header">
			  <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
				<span class="sr-only">Toggle navigation</span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
			  </button>
			  <a class="navbar-brand hidden-xs" href="index.php"><img src="./assets/img/logo/dcomc-logo.png" class="img-responsive logo-opac" /><span>DARAGA COMMUNITY COLLEGE <br>LIBRARY</span></a>
			  <a class="mobile-header hidden-lg hidden-sm hidden-md" href="index.php"><img src="./assets/img/logo/dcomc-logo.png" class="img-responsive logo-opac-mobile" /><span class="logo-opac-mobile-span">DARAGA COMMUNITY COLLEGE LIBRARY</span></a>
			</div>
			<div id="navbar" class="collapse navbar-collapse">
			  <ul class="nav navbar-nav navbar-right opac-nav-ul">
				<li><a href="index.php">OPAC</a></li>						  
				<li><a href="javascript:void(Tawk_API.toggle())">Ask Librarian</a></li>
				<li><a href="./login">Login</a></li>
			  </ul>
			</div><!--/.nav-collapse -->
		  </div>
		</nav>
	

			<div class="container container-opac">    
				<div class="row">
					<div class="col-xs-12">
						<ol class="breadcrumb">
						  <li><a href="/">Home</a></li>
						  <li><a href="category.php">Books Category</a></li>
						  <li class="active"><?php echo $sinfo['b_name']; ?></li>
						</ol>
					</div>
				</div>

				<div class="row product-info-wrapper">
					<div class="col-xs-12 col-sm-4">
						<div class="product-image-wrapper">
							<img src="files/<?php echo $sinfo['b_img']; ?>" class="img-responsive"/>
						</div>
					</div>
					<div class="col-xs-12 col-sm-8">
						<h1><i class="fa fa-bookmark"></i> <?php echo $sinfo['b_name']; ?></h1>
						<p><strong><i class="fa fa-barcode"></i> ISBN No.:</strong> <?php echo $sinfo['b_isbn']; ?></p>
						<p><strong><i class="fa fa-calendar-o"></i> Publication Year:</strong> <?php echo $sinfo['b_year']; ?></p>
						<p><strong><i class="fa fa-building-o"></i> Publication Place:</strong> <?php echo $sinfo['b_bplace']; ?></p>
						<p><strong><i class="fa fa-print"></i> Publisher:</strong> <?php echo $sinfo['pub_name']; ?></p>
						<p><strong><i class="fa fa-user"></i> Author(s):</strong> <?php echo $sinfo['aut_name']; ?></p>
						<p><strong><i class="fa fa-sitemap"></i> Book Rack:</strong> <?php echo $sinfo['r_name']; ?></p>
						<input type="hidden" name="pid" id="pid" value="<?php echo $sinfo['b_qtyRand']; ?>" />
						<p>&nbsp;</p>
						<button class="btn bg-blue btn-social"><i class="fa fa-facebook"></i> <span>Like us on Facebook</span></button>
						<button class="btn bg-red btn-social"><i class="fa fa-google-plus"></i> <span>Share with your circles</span></button>
						<button class="btn bg-aqua btn-social"><i class="fa fa-twitter"></i> <span>Tweet to the globe</span></button>
					</div>
					<div class="col-xs-12">
						<div class="product-description-wrapper">
							<div class="box box-solid box-primary">
                                <div class="box-header" style="background:#034085">
                                    <h3 class="box-title">Product Description</h3>
                                </div>
                                <div class="box-body">
                                    <p><?php echo $sinfo['b_desc']; ?></p>
                                </div><!-- /.box-body -->
                            </div>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-xs-12">
					<hr />
						<div class="book-copies-wrapper">
						<h3 class="box-title"><i class="fa fa-archive"></i> Books Copies</h3>
						<table class="table table-bordered table-hover" style="width: 100%;" id="table-bookproduct-list"></table>
						</div>
					</div>
				</div>
			</div>
			<div class="container">
				<div class="row">
					<div class="col-xs-12">
						<div class="recommended-books-wrapper">
							<h3><i class="fa fa-thumbs-up"></i> Recommend Books </h3>
							<div id="recommended-books" class="owl-carousel owl-theme"></div>
						</div>						
					</div>						
				</div>
			</div>
			 <footer id="footer">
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
        <?php include './includes/footer.opac.php'; ?>
        <script src="pages/app.js"></script>
    </body>
</html>