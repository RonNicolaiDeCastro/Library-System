<?php
require_once '../../app.class.php';
require_once './barcodes/barcode.php';
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of book
 *
 * 
 */
class Book extends App{
	
	public  $b_no, $b_name, $b_img, $b_isbn, $b_desc, $b_status, $b_pub, $b_aut,
			$b_date, $b_rack, $qty, $b_year, $b_bplace, $b_type, $b_notes, $b_pages, $b_qty_rand, 
			$tmp, $filename, $chkFolder, $filepath, $ext, $q_bookid, $b_qtyRand,$booknum;
			
	public $ub_no, $ub_name, $ub_img, $ub_isbn, $ub_cat, $ub_aut, $ub_pub,
			$ub_rack, $ub_desc, $ub_status, $ub_date, $ub_year, $ub_pages, $ub_bplace, $ub_type, $ub_notes;
        


	function random_digits($length) {
		$result = '';
		for ($i = 0; $i < $length; $i++) {
			$result .= random_int(0, 9);
		}
		return $result;
	}

	function upload_book_cover(){
		try {
			if (
				!isset($_FILES['file']['error']) ||
				is_array($_FILES['file']['error'])
			) {
				throw new RuntimeException('Invalid parameters.');
			}

			switch ($_FILES['file']['error']) {
				case UPLOAD_ERR_OK:
					break;
				case UPLOAD_ERR_NO_FILE:
					throw new RuntimeException('No file sent.');
				case UPLOAD_ERR_INI_SIZE:
				case UPLOAD_ERR_FORM_SIZE:
					throw new RuntimeException('Exceeded filesize limit.');
				case UPLOAD_ERR_EXTENSION:
					throw new RuntimeException('File is Not Valid');
				default:
					throw new RuntimeException('Unknown errors.');
			}
			
			// file name
			$filename = $_FILES['file']['name'];

			// Location
			$location = '../../../files/'.$filename;

			// file extension
			$file_extension = pathinfo($location, PATHINFO_EXTENSION);
			$file_extension = strtolower($file_extension);

			// Valid image extensions
			$image_ext = array("jpg","png","jpeg","gif");

			$response = 0;
			if(in_array($file_extension,$image_ext)){
				// Upload file
				if(move_uploaded_file($_FILES['file']['tmp_name'],$location)){
					$response = $location;
				}
			}
			echo $response;

		} catch (RuntimeException $e) {
			// Something went wrong, send the err message as JSON
			http_response_code(400);

			echo json_encode([
				'status' => 'error',
				'message' => $e->getMessage()
			]);
		}

		
	}
	
    function get_book_table_list(){
        $g = "SELECT tblbooks.b_date <= date_sub(NOW(), interval 1 month) AS status, tblbooks.b_no,tblbooks.b_qty,tblbooks.b_name,tblbooks.b_img, tblbooks.b_qtyRand, 
				tblbooks.b_desc,tblbooks.b_isbn,tblbooks.b_status, tblbooks.b_year, tblbooks.b_bplace,
				tblbooks.b_date,tblbooks.b_type,tblbooks.b_notes,tblbooks.b_pages,tblcategory.cat_name,tblauthor.aut_name,
				tblpublisher.pub_name,tblrack.r_name FROM tblbooks  
				left join tblcategory on tblbooks.b_cat = tblcategory.cat_id
				left join tblauthor on tblbooks.b_aut = tblauthor.aut_id
				left join tblpublisher on tblbooks.b_pub = tblpublisher.pub_id
				left join tblrack on tblbooks.b_rack = tblrack.r_id where tblbooks.b_remove != 'true';";
        $r = $this->connect()->prepare($g);
        $r->execute();
        $bookinfo = $r->fetchAll();
        echo json_encode($bookinfo);
    }
	
    function get_book_qty_table_list(){
        $q = "SELECT tblbooks.b_qtyRand,tbl_bqty.* FROM tbl_bqty  
				left join tblbooks on tblbooks.b_qtyRand = tbl_bqty.q_bookid
				WHERE tbl_bqty.q_bookid = ?";
        $r = $this->connect()->prepare($q);
        $r->execute([$this->q_bookid]);
        $sinfo = $r->fetchAll();
        echo json_encode($sinfo);
    }
	
    function update_book(){
        try {
            $u = "UPDATE tblbooks SET b_name = :b_name, b_img = :b_img, b_isbn = :b_isbn,
                b_status = :b_status, b_cat = :b_cat, b_aut = :b_aut, b_pub = :b_pub, b_rack = :b_rack,
                b_desc = :b_desc, b_year = :b_year, b_bplace = :b_bplace,
                b_pages = :b_pages, b_notes = :b_notes, b_type = :b_type WHERE b_no = :b_no";
            $ru = $this->connect()->prepare($u);
            $ru->execute(array(
				':b_no' => $this->b_no,
			    ':b_name' => $this->b_name,
				':b_img' => $this->b_img,
				':b_img' => $this->b_img,
			    ':b_isbn' => $this->b_isbn,
			    ':b_status' => $this->b_status,
			    ':b_cat' => $this->b_cat,
			    ':b_aut' => $this->b_aut,
			    ':b_pub' => $this->b_pub,
			    ':b_rack' => $this->b_rack,
			    ':b_desc' => $this->b_desc,				
				//':b_date' => $this->b_date,
				':b_year' => $this->b_year,
				':b_bplace' => $this->b_bplace,
				':b_pages' => $this->b_pages,
				':b_notes' => $this->b_notes,
				':b_type' => $this->b_type				
            ));
            echo 'updated';
        } catch (\PDOException $exc) {
            echo $exc->getMessage();
        }
    }
		
    function edit_book(){
        $e = "SELECT tblbooks.b_no,tblbooks.b_qty,tblbooks.b_name,tblbooks.b_img, tblbooks.b_qtyRand, 
				tblbooks.b_desc,tblbooks.b_isbn,tblbooks.b_status, tblbooks.b_year, tblbooks.b_bplace,
				tblbooks.b_date,tblbooks.b_type,tblbooks.b_notes,tblbooks.b_pages,tblcategory.cat_id,tblauthor.aut_id,
				tblpublisher.pub_id,tblrack.r_id FROM tblbooks  
				left join tblcategory on tblbooks.b_cat = tblcategory.cat_id
				left join tblauthor on tblbooks.b_aut = tblauthor.aut_id
				left join tblpublisher on tblbooks.b_pub = tblpublisher.pub_id
				left join tblrack on tblbooks.b_rack = tblrack.r_id 
                WHERE tblbooks.b_no = ?";

        $r = $this->connect()->prepare($e);
        $r->execute([$this->b_no]);
        $sinfo = $r->fetch();
        echo json_encode($sinfo);
    }
    function save_new_book(){
        try {
			$s = "INSERT INTO tblbooks(b_name, b_isbn,b_status,b_cat,b_aut,
			     b_pub, b_rack, b_desc, b_date, b_qty,b_year, b_bplace, b_type, b_notes, b_pages, b_qtyRand)
			    VALUES(:b_name, :b_isbn, :b_status, :b_cat, :b_aut, 
				:b_pub, :b_rack, :b_desc, :b_date, :b_qty, :b_year, :b_bplace, :b_type, :b_notes, :b_pages, :b_qtyRand)";
			$rs= $this->connect()->prepare($s);
			$rs->execute(array(
				':b_name' => $this->b_name,
				':b_isbn' => $this->b_isbn,
				':b_status' => $this->b_status,
				':b_cat' => $this->b_cat,
				':b_aut' => $this->b_aut,
				':b_pub' => $this->b_pub,
				':b_rack' => $this->b_rack,
				':b_desc' => $this->b_desc,
				':b_date' => $this->b_date,
				':b_qty' => $this->b_qty,
				':b_year' => $this->b_year,
				':b_bplace' => $this->b_bplace,
				':b_type' => $this->b_type,
				':b_notes' => $this->b_notes,
				':b_pages' => $this->b_pages,
				':b_qtyRand' => $this->b_qtyRand
			));
			$bqty = 1;
			$barcode = new Barcode();
			while ($bqty <= $this->b_qty) {
				//echo $this->b_qty;
				$bq = 'INSERT INTO tbl_bqty (q_bookid, q_qty, q_barcode, q_status) 
						VALUES (:q_bookid, :q_qty, :q_barcode, :q_status );';
				//echo $this->b_qtyRand;
				$rs= $this->connect()->prepare($bq);
				$barcodes = $this->random_digits(13);
				$rs->execute(array(
					':q_bookid' => $this->b_qtyRand,
					':q_qty' => 'C'.$bqty,
					':q_barcode' => $barcodes,
					':q_status' => 'Available'
				));
				
				$text = trim($barcodes);
				$filename = $text.'.jpg';
				$barcode->generate($text,$filename);
				
				$bqty++;
			}

        echo 'saved';   
        } catch (\PDOException $exc) {
            echo $exc->getMessage();
        }
    }
	
    function remove_book($istrue){
        $re = "UPDATE tblbooks SET b_remove = ? WHERE b_no = ?";
        $r = $this->connect()->prepare($re);
        $r->execute([$istrue, $this->booknum]);
        echo 'removed';
    }
            
}//End of Class           

$b = new Book();

if(isset($_POST['gbooklist']) && !empty($_POST['gbooklist'])){
    $b->get_book_table_list();
}

if(isset($_POST['gbookqtylist']) && !empty($_POST['gbookqtylist'])){
	$q_bookid = filter_input(0, 'q_bookid');
	$b->q_bookid = $q_bookid;
    $b->get_book_qty_table_list();
}

if(isset($_FILES['file']) && !empty($_FILES['file'])){
	echo $_FILES['file']['name'];
	$b->upload_book_cover();
}

if(isset($_POST['sbook']) && !empty($_POST['sbook'])){
    $b_name = filter_input(0, 'b_name');
    $b_isbn = filter_input(0, 'b_isbn');
    $b_status = filter_input(0, 'b_status');
    $b_cat = filter_input(0, 'b_cat');
    $b_aut = filter_input(0, 'b_aut');
    $b_pub = filter_input(0, 'b_pub');
    $b_rack = filter_input(0, 'b_rack');
    $b_desc = filter_input(0, 'b_desc');
	$b_status = filter_input(0, 'b_status');
	$b_date = filter_input(0, 'b_date');
	$b_qty = filter_input(0, 'b_qty');
	$b_year = filter_input(0, 'b_year');
	$b_bplace = filter_input(0, 'b_bplace');
	$b_type = filter_input(0, 'b_type');
	$b_notes = filter_input(0, 'b_notes');
	$b_pages = filter_input(0, 'b_pages');
	$b_qtyRand = filter_input(0, 'b_qtyRand');
	
    $b->b_name = $b_name;
    $b->b_isbn = $b_isbn; 
    $b->b_status = $b_status;
    $b->b_cat = $b_cat;
    $b->b_aut = $b_aut;
    $b->b_pub = $b_pub;
    $b->b_rack = $b_rack;
    $b->b_desc = $b_desc;
	$b->b_status = $b_status;
	$b->b_date = $b_date;
	$b->b_qty = $b_qty;
	$b->b_year = $b_year;
	$b->b_bplace = $b_bplace;
	$b->b_type = $b_type;
	$b->b_notes = $b_notes;
	$b->b_pages = $b_pages;
	$b->b_qtyRand = $b_qtyRand;
    $b->save_new_book();
	//$b->get_book_table_list();
}

if(isset($_POST['ebook']) && !empty($_POST['ebook'])){
    $b_no = filter_input(0, 'b_no');
    $b->b_no = $b_no;
    $b->edit_book();
}

if(isset($_POST['ubook']) && !empty($_POST['ubook'])){
    $ub_no = filter_input(0, 'ub_no');
    $ub_name = filter_input(0, 'ub_name');
    $ub_isbn = filter_input(0, 'ub_isbn');
    $ub_status = filter_input(0, 'ub_status');
    $ub_cat = filter_input(0, 'ub_cat');
    $ub_aut = filter_input(0, 'ub_aut');
    $ub_pub = filter_input(0, 'ub_pub');
    $ub_rack = filter_input(0, 'ub_rack');
	$ub_desc = filter_input(0, 'ub_desc');
	$ub_date = filter_input(0, 'ub_date');
	$ub_year = filter_input(0, 'ub_year');
	$ub_bplace = filter_input(0, 'ub_bplace');
	$ub_pages = filter_input(0, 'ub_pages');
	$ub_type = filter_input(0, 'ub_type');
	$ub_notes = filter_input(0, 'ub_notes');
	$ub_img = filter_input(0, 'ub_img');
	
    $b->b_no = $ub_no;
	$b->b_name = $ub_name;
    $b->b_isbn = $ub_isbn; 
    $b->b_status = $ub_status;
    $b->b_cat = $ub_cat;
    $b->b_aut = $ub_aut;
    $b->b_pub = $ub_pub;
    $b->b_rack = $ub_rack;
    $b->b_desc = $ub_desc;
	$b->b_status = $ub_status;
	$b->b_date = $ub_date;
	$b->b_year = $ub_year;
	$b->b_bplace = $ub_bplace;
	$b->b_type = $ub_type;
	$b->b_notes = $ub_notes;
	$b->b_pages = $ub_pages;
	$b->b_img = $ub_img;
    $b->update_book();
}


if(isset($_POST['dtempbook']) && !empty($_POST['dtempbook'])){
    $booknum = filter_input(0, 'bookno');
    $istrue = filter_input(0, 'istrue');
    $b->booknum = $booknum;
    
    $b->remove_book($istrue);
}