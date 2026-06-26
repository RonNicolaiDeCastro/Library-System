<?php
$userid = '';
$userno = '';
$priv = '';
$name = '';
require_once 'pages/app.class.php';
require_once 'pages/libraries/Zebra_Pagination.php';

$opc = new App();

// how many records should be displayed on a page?
$records_per_page = 8;
// instantiate the pagination object
$pagination = new Zebra_Pagination();

if(isset($_GET['catid']) && !empty($_GET['catid'])){
$catid = $_GET['catid'];
$g = "SELECT tblbooks.b_no,tblbooks.b_qty,tblbooks.b_name,tblbooks.b_img, tblbooks.b_qtyRand, 
		tblbooks.b_desc,tblbooks.b_isbn,tblbooks.b_status, tblbooks.b_year, tblbooks.b_bplace,
		tblbooks.b_date,tblbooks.b_type,tblbooks.b_notes,tblbooks.b_pages,tblcategory.cat_name,tblauthor.aut_name,
		tblpublisher.pub_name,tblrack.r_name FROM tblbooks  
		left join tblcategory on tblbooks.b_cat = tblcategory.cat_id
		left join tblauthor on tblbooks.b_aut = tblauthor.aut_id
		left join tblpublisher on tblbooks.b_pub = tblpublisher.pub_id
		left join tblrack on tblbooks.b_rack = tblrack.r_id WHERE tblbooks.b_cat = $catid AND tblbooks.b_remove != 'true' LIMIT " . (($pagination->get_page() - 1) * $records_per_page) . ", " . $records_per_page . "";
}elseif(isset($_GET['pubid']) && !empty($_GET['pubid'])){
$pubid = $_GET['pubid'];	
$g = "SELECT tblbooks.b_no,tblbooks.b_qty,tblbooks.b_name,tblbooks.b_img, tblbooks.b_qtyRand, 
		tblbooks.b_desc,tblbooks.b_isbn,tblbooks.b_status, tblbooks.b_year, tblbooks.b_bplace,
		tblbooks.b_date,tblbooks.b_type,tblbooks.b_notes,tblbooks.b_pages,tblcategory.cat_name,tblauthor.aut_name,
		tblpublisher.pub_name,tblrack.r_name FROM tblbooks  
		left join tblcategory on tblbooks.b_cat = tblcategory.cat_id
		left join tblauthor on tblbooks.b_aut = tblauthor.aut_id
		left join tblpublisher on tblbooks.b_pub = tblpublisher.pub_id
		left join tblrack on tblbooks.b_rack = tblrack.r_id WHERE tblbooks.b_pub = $pubid AND tblbooks.b_remove != 'true' LIMIT " . (($pagination->get_page() - 1) * $records_per_page) . ", " . $records_per_page . "";		
}elseif(isset($_GET['search_title']) && !empty($_GET['search_title'])){
$searchkeyword = $_GET['search_title'];
$g = "SELECT tblbooks.b_no,tblbooks.b_qty,tblbooks.b_name,tblbooks.b_img, tblbooks.b_qtyRand, 
		tblbooks.b_desc,tblbooks.b_isbn,tblbooks.b_status, tblbooks.b_year, tblbooks.b_bplace,
		tblbooks.b_date,tblbooks.b_type,tblbooks.b_notes,tblbooks.b_pages,tblcategory.cat_name,tblauthor.aut_name,
		tblpublisher.pub_name,tblrack.r_name FROM tblbooks  
		left join tblcategory on tblbooks.b_cat = tblcategory.cat_id
		left join tblauthor on tblbooks.b_aut = tblauthor.aut_id
		left join tblpublisher on tblbooks.b_pub = tblpublisher.pub_id
		left join tblrack on tblbooks.b_rack = tblrack.r_id WHERE tblbooks.b_name LIKE '$searchkeyword%' AND tblbooks.b_remove != 'true' LIMIT " . (($pagination->get_page() - 1) * $records_per_page) . ", " . $records_per_page . "";	
}else{
	
$g = "SELECT tblbooks.b_no,tblbooks.b_qty,tblbooks.b_name,tblbooks.b_img, tblbooks.b_qtyRand, 
		tblbooks.b_desc,tblbooks.b_isbn,tblbooks.b_status, tblbooks.b_year, tblbooks.b_bplace,
		tblbooks.b_date,tblbooks.b_type,tblbooks.b_notes,tblbooks.b_pages,tblcategory.cat_name,tblauthor.aut_name,
		tblpublisher.pub_name,tblrack.r_name FROM tblbooks  
		left join tblcategory on tblbooks.b_cat = tblcategory.cat_id
		left join tblauthor on tblbooks.b_aut = tblauthor.aut_id
		left join tblpublisher on tblbooks.b_pub = tblpublisher.pub_id
		left join tblrack on tblbooks.b_rack = tblrack.r_id WHERE tblbooks.b_remove != 'true' LIMIT " . (($pagination->get_page() - 1) * $records_per_page) . ", " . $records_per_page . "";	
}

$r = $opc->connect()->prepare($g);
$r->execute();
$bookinfo = $r->fetchAll(PDO::FETCH_OBJ);

if(isset($_GET['catid']) && !empty($_GET['catid'])){
	$rsql = "SELECT COUNT(*) AS row,tblbooks.b_cat FROM tblbooks WHERE tblbooks.b_cat = ".$_GET['catid']."";
}elseif(isset($_GET['pubid']) && !empty($_GET['pubid'])){
	$rsql = "SELECT COUNT(*) AS row,tblbooks.b_pub FROM tblbooks WHERE tblbooks.b_pub = ".$_GET['pubid']."";
}elseif(isset($_GET['search_title']) && !empty($_GET['search_title'])){
	$rsql = "SELECT COUNT(*) AS row FROM tblbooks WHERE tblbooks.b_name LIKE '".$_GET['search_title']."%'";
}else{
	$rsql = "SELECT COUNT(*) AS row FROM tblbooks";	
}
$rows  = $opc->connect()->prepare($rsql);
$rows->execute();
$rowcount = $rows->fetch();
$pagination->records($rowcount['row']);
$pagination->records_per_page($records_per_page);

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
			<li><a href="login.php">Login</a></li>
          </ul>
        </div><!--/.nav-collapse -->
      </div>
    </nav>
	

			<div class="container container-opac">    
				<div class="row">
					<div class="col-xs-12">
						<ol class="breadcrumb">
						  <li><a href="/">Home</a></li>
						  <?php 
							if(isset($_GET['catid']) && !empty($_GET['catid'])){
									$rsql = "SELECT tblbooks.b_cat,tblcategory.* FROM tblbooks INNER JOIN tblcategory ON tblbooks.b_cat = tblcategory.cat_id WHERE tblbooks.b_cat = ".$_GET['catid']." GROUP BY tblcategory.cat_name";
									$rows  = $opc->connect()->prepare($rsql);
									$rows->execute();
									$rowcount = $rows->fetch();
									echo '
									<li><a href="category.php">Books Category</a></li>
									<li class="active">'.$rowcount['cat_name'].'</li>
									';
							}
							elseif(isset($_GET['pubid']) && !empty($_GET['pubid'])){
									$rsql = "SELECT tblbooks.b_pub,tblpublisher.* FROM tblbooks INNER JOIN tblpublisher ON tblbooks.b_pub = tblpublisher.pub_id WHERE tblbooks.b_pub = ".$_GET['pubid']." GROUP BY tblpublisher.pub_name";
									$rows  = $opc->connect()->prepare($rsql);
									$rows->execute();
									$rowcount = $rows->fetch();
									echo '
									<li><a href="category.php">Books Category</a></li>
									<li class="active">'.$rowcount['pub_name'].'</li>
									';
							}elseif(isset($_GET['search_title']) && !empty($_GET['search_title'])){
									echo '
									<li><a href="category.php">Books Category</a></li>
									<li class="active">Search Result for '.$_GET['search_title'].'</li>
									';
							}else{
								echo '<li class="active">Books Category</li>';
							}
						  ?>
						</ol>
					</div>
				</div>
				<div class="row">
					<div class="col-sm-3">&nbsp;</div>
					<div class="col-xs-12 col-sm-6">
					  <form class="opac-search-form" action="">
						<div class="form-group opac-search-form-group" style="margin-bottom:20px;">
						  <input type="text" name="search_title" id="search_title" class="form-control opac-search-input-field" placeholder="Search for Book Title..." value="<?php if(isset($_GET['search_title']) && !empty($_GET['search_title'])){echo $_GET['search_title'];} ?>"/>
						  <button type="submit" name="search_btn" id="search_btn" class="btn btn-default opac-search-button" value="1"><i class='fa fa-search fa-1x' style='color:#fff'></i></button>
						</div>
					  </form>
					</div>
					<div class="col-sm-3">&nbsp;</div>				
				</div>
				<div class="row">
					<div class="col-sm-2 left-menu">
					  <h4>Book Categories</h4>
					  <ol id="category-list" class="list-unstyled">
					  
					  </ol>
					  
					  <h4>Book Publisher</h4>
					  <ol id="publisher-list" class="list-unstyled">
					  
					  </ol>
					</div>
					<div class="col-sm-10">
						<div id="books-category" class="row">
							
							<?php
								foreach($bookinfo as $row) {
									$b_name = mb_strimwidth($row->b_name, 0, 50, "...");
									$b_pub = mb_strimwidth($row->pub_name, 0, 15, "...");
							?>
										<div class='col-xs-6 col-sm-3' style='padding-top:15px;padding-bottom: 15px;'>
											<div class='animate-fade product-main-wrapper'>
												<a href="book_product.php?pid=<?php echo $row->b_no;?>">
												<div class='product-thumb-img' style='background-image:url(files/<?php echo $row->b_img; ?>)'></div>
												<div class='product-wrapper'>
													<p class='product-name'><!--<span class='label label-success'>New</span>&nbsp;--><strong><?php echo $b_name; ?></strong></p>
													<p><strong>ISBN:</strong> <?php echo $row->b_isbn; ?></p>
													<p><strong>Year:</strong> <?php echo $row->b_year; ?></p>
													<p><strong>Publisher:</strong> <?php echo $b_pub; ?></p>
													<p><strong>Pages: </strong><?php echo $row->b_pages; ?></p>
												</div>
												</a>
											</div>
										</div>
							<?php
								}
							?>
						</div>
					</div>
				</div>
			</div>
			<div class="container">
				<div class="row">
					<div class="col-xs-12" style="margin:15px 0"><?php $pagination->render(); ?></div>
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