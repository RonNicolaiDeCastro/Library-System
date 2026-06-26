/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
$(function (){
   "use strict";
   var url = "pages/admin/books/book.class.php";
   var b_imgs;
   var b_no, b_name, b_img, b_isbn, b_desc, b_status, b_cat,
		b_pub, b_aut, b_rack, b_date, b_qty, b_year, b_bplace, 
		b_type, b_notes, b_pages, file, b_qtyRand;
		
   var ub_no, ub_img, ub_name, ub_isbn, ub_desc, ub_status, ub_cat,
		ub_pub, ub_aut, ub_rack, ub_date, ub_qty, ub_year, ub_pages,
		ub_qtyRand, ub_notes, ub_bplace, ub_img_src, hb_img, ufile, ub_type;
   
   $(document).ready(function (){
	   
	   
	   //validate form
		$('#bookForm').bootstrapValidator({
			feedbackIcons: {
				valid: 'glyphicon glyphicon-ok',
				invalid: 'glyphicon glyphicon-remove',
				validating: 'glyphicon glyphicon-refresh'
			},
			fields: {
				b_name: {
					validators: {
						notEmpty: {
							message: 'This is required'
						}
					}
				},
				b_isbn: {
					validators: {
						notEmpty: {
							message: 'This is required'
						}
					}
				},
				b_status: {
					validators: {
						notEmpty: {
							message: 'Please select status'
						}
					}
				},
				b_year: {
					validators: {
						notEmpty: {
							message: 'Please select year'
						}
					}
				},
				b_cat: {
					validators: {
						notEmpty: {
							message: 'Please select category'
						}
					}
				},
				b_aut: {
					validators: {
						notEmpty: {
							message: 'Please select author'
						}
					}
				},
				b_pub: {
					validators: {
						notEmpty: {
							message: 'Please select publisher'
						}
					}
				},
				b_rack: {
					validators: {
						notEmpty: {
							message: 'Please select book rack'
						}
					}
				},
				b_qty: {
					validators: {
						notEmpty: {
							message: 'Required field'
						}
					}
				},
				b_pages: {
					validators: {
						notEmpty: {
							message: 'Enter no. of pages'
						}
					}
				}
			}
		});
	   
	   //Form value Initialize
	   b_name = $('#b_name');
	   b_isbn = $('#b_isbn');
	   b_desc = $('#b_desc');
	   b_status = $('#b_status');
	   b_cat = $('#b_cat');
	   b_pub = $('#b_pub');
	   b_aut = $('#b_aut');
	   b_rack = $('#b_rack');
	   b_qty = $('#b_qty');
	   b_date = $('#b_date');
	   b_year = $('#b_year');
	   b_bplace = $('#b_placepub');
	   b_type = $('#b_itype');
	   b_notes = $('#b_notes');
	   b_pages = $('#b_pages');
	   b_qtyRand = $('#b_qtyRand');
	   //b_img = $('#file');
	   
	   
	   //Update Fields
	   //$('#b_date').val(app.currentDate());
	   ub_no = $('#ub_no');
	   ub_name = $('#ub_name');
	   ub_isbn = $('#ub_isbn');
	   ub_desc = $('#ub_desc');
	   ub_status = $('#ub_status');
	   ub_cat = $('#ub_cat');
	   ub_pub = $('#ub_pub');
	   ub_aut = $('#ub_aut');
	   ub_rack = $('#ub_rack');
	   ub_qty = $('#ub_qty');
	   //ub_date = $('#ub_date');
	   ub_year = $('#ub_year');
	   ub_pages = $('#ub_pages');
	   ub_notes = $('#ub_notes');
	   ub_bplace = $('#ub_bplace');
	   ub_type = $('#ub_type');
	   ub_qtyRand = $('#ub_qtyRand');
	   ub_img = $('#ub_img');
	   ub_img_src = $('#ub_img_src');
	   hb_img = $('#hb_img');
	   
       //Functions
       get_book_table_list();
	   $('#b_date').val(app.currentDate());
   });
   
	// Not much here just checking the file info
	$('#b_img').change(function(){
		b_img=$(this).prop('files'),
			file=b_img[0]
		console.log(file.name);
		console.log(file.size);
		console.log(file.type);
		$('#hb_img').val(file.name);
	});
	
	function ui_single_update_active(element, active)
	{
	  element.find('div.progress').toggleClass('d-none', !active);
	  element.find('input[type="text"]').toggleClass('d-none', active);

	  element.find('input[type="file"]').prop('disabled', active);
	  element.find('.btn').toggleClass('disabled', active);

	  element.find('.btn i').toggleClass('fa-circle-o-notch fa-spin', active);
	  element.find('.btn i').toggleClass('fa-folder-o', !active);
	}
	
	function ui_single_update_progress(element, percent, active)
	{
	  active = (typeof active === 'undefined' ? true : active);

	  var bar = element.find('div.progress-bar');

	  bar.width(percent + '%').attr('aria-valuenow', percent);
	  bar.toggleClass('progress-bar-striped progress-bar-animated', active);

	  if (percent === 0){
		bar.html('');
	  } else {
		bar.html(percent + '%');
	  }
	}

	function ui_single_update_status(element, message, color)
	{
	  color = (typeof color === 'undefined' ? 'muted' : color);

	  element.find('small.status').prop('class','status text-' + color).html(message);
	}
 
	/*
	* For the sake keeping the code clean and the examples simple this file
	* contains only the plugin configuration & callbacks.
	* 
	* UI functions ui_* can be located in:
	*   - assets/demo/uploader/js/ui-main.js
	*   - assets/demo/uploader/js/ui-multiple.js
	*   - assets/demo/uploader/js/ui-single.js
	*/
	$('#drag-and-drop-zone').dmUploader({ //
	url: url,
	maxFileSize: 3000000, // 3 Megs max
	multiple: false,
	allowedTypes: 'image/*',
	extFilter: ['jpg','jpeg','png','gif'],
	onDragEnter: function(){
	  // Happens when dragging something over the DnD area
	  this.addClass('active');
	},
	onDragLeave: function(){
	  // Happens when dragging something OUT of the DnD area
	  this.removeClass('active');
	},
	onInit: function(){
	  // Plugin is ready to use
	  this.find('input[type="text"]').val('');
	},
	onComplete: function(){
	  // All files in the queue are processed (success or error)
	},
	onNewFile: function(id, file){
	  // When a new file is added using the file selector or the DnD area
	  if (typeof FileReader !== "undefined"){
		var reader = new FileReader();
		var img = this.find('img');
		
		reader.onload = function (e) {
		  img.attr('src', e.target.result);
		}
		reader.readAsDataURL(file);
	  }
	},
	onBeforeUpload: function(id){
	  // about tho start uploading a file
	  ui_single_update_progress(this, 0, true);      
	  ui_single_update_active(this, true);

	  ui_single_update_status(this, 'Uploading...');
	},
	onUploadProgress: function(id, percent){
	  // Updating file progress
	  ui_single_update_progress(this, percent);
	},
	onUploadSuccess: function(id, data){
	  var response = JSON.stringify(data);

	  // A file was successfully uploaded
	  ui_single_update_active(this, false);

	  // You should probably do something with the response data, we just show it
	  this.find('input[type="text"]').val(response);

	  ui_single_update_status(this, 'Upload completed.', 'success');
	},
	onUploadError: function(id, xhr, status, message){
	  // Happens when an upload error happens
	  ui_single_update_active(this, false);
	  ui_single_update_status(this, 'Error: ' + message, 'danger');
	},
	onFallbackMode: function(){
	  // When the browser doesn't support this plugin :(
	  ui_add_log('Plugin cant be used here, running Fallback callback', 'danger');
	},
	onFileSizeError: function(file){
	  ui_single_update_status(this, 'File excess the size limit', 'danger');

	  ui_add_log('File \'' + file.name + '\' cannot be added: size excess limit', 'danger');
	},
	onFileTypeError: function(file){
	  ui_single_update_status(this, 'File type is not an image', 'danger');

	  ui_add_log('File \'' + file.name + '\' cannot be added: must be an image (type error)', 'danger');
	},
	onFileExtError: function(file){
	  ui_single_update_status(this, 'File extension not allowed', 'danger');

	  ui_add_log('File \'' + file.name + '\' cannot be added: must be an image (extension error)', 'danger');
	}
	});
   
   
   var get_book_table_list = function (){
        var data = {
            gbooklist : 'getbooklist'
        };
        app.ajaxRequest(url,'json',data,function (e){
           adminTable.table_book_list('#table-book-list',e);
        });
   };
   
   var get_book_qty_table_list = function (_bookid){
        var data = {
            gbookqtylist : 'getbookqtylist',
			q_bookid : _bookid
        };

        app.ajaxRequest(url,'json',data,function (e){
           adminTable.table_book_qty_list('#table-bookqty-list',e);
        });
   };
  
  
	//$('#btn_save').click(function(){
	//	var fd = new FormData();
	//	var files = $('#file')[0].files[0];
	//	fd.append('file',files);

	//	// AJAX request
	//	$.ajax({
	//		url: url,
	//		type: 'post',
	//		data: fd,
	//		contentType: false,
	//		processData: false,
	//		success: function(response){
	//			if(response != 0){
					// Show image preview
	//				console.log("Success");
	//			}else{
	//				console.log("Error");
	//			}
	//		}
	//	});
	//});
   
    $("#btn_save").click(function () {
		var validator = $("#bookForm").data("bootstrapValidator");
		validator.validate();
		if(validator.isValid()) { save_new_book(); }
    });
	
    $("#newBook").click(function () {
		$('#bookForm')[0].reset();
	   $('#b_date').val(app.currentDate());	   
		function Str_Random(length) {
			let result = '';
			const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
			
			// Loop to generate characters for the specified length
			for (let i = 0; i < length; i++) {
				const randomInd = Math.floor(Math.random() * characters.length);
				result += characters.charAt(randomInd);
			}
			return result;
		}
		$('#b_qtyRand').val(Str_Random(10));
    });
   
   window.save_new_book = function (){
            var data = {
                sbook : 'savenewbook',
                b_name : b_name.val(),
                b_isbn : b_isbn.val(),
                b_status : b_status.val(),
                b_cat : b_cat.val(),
                b_aut : b_aut.val(),
                b_pub : b_pub.val(),
                b_rack : b_rack.val(),
                b_desc : b_desc.val(),
				b_status : b_status.val(),
				b_date : b_date.val(),
				b_qty : b_qty.val(),
				b_year : b_year.val(),
				b_bplace : b_bplace.val(),
				b_type : b_type.val(),
				b_notes : b_notes.val(),
				b_pages : b_pages.val(),
				b_qtyRand : b_qtyRand.val()
				//b_img : b_img_chk
            };
			console.log(data);
            app.ajaxRequest(url,'',data,function (e){
               console.log(e); 
                    if(e.toString() === 'saved'){
						swal({
						  title: "Saved!",
						  text: 'Successfuly Saved',
						  type: 'success',
						}, function(inputValue){
						  console.log("You wrote", inputValue);
						  if (inputValue == true) {
							  $('#add-new-book-modal').modal('hide');
						  }
						});
                    get_book_table_list();
					}
            });
   };
   
   window.edit_book = function (_b_no){
       var data = {
            ebook : 'editbook',
            b_no : _b_no
       };

       app.ajaxRequest(url,'json',data,function (e){
		   console.log(e);
			ub_no.val(e.b_no),
			ub_name.val(e.b_name),
			ub_isbn.val(e.b_isbn),
			ub_status.val(e.b_status),
			ub_cat.val(e.cat_id),
			ub_aut.val(e.aut_id),
			ub_pub.val(e.pub_id),
			ub_rack.val(e.r_id),
			ub_desc.val(e.b_desc),
			ub_status.val(e.b_status),
			//ub_date.val(e.b_date),
			ub_year.val(e.b_year),
			ub_qty.val(e.b_qty),
			ub_pages.val(e.b_pages),
			ub_bplace.val(e.b_bplace),
			ub_notes.val(e.b_notes),
			ub_qtyRand.val(e.b_qtyRand),
			ub_img.attr("src","./files/"+e.b_img);
			//ub_img_src.val("./files/"+e.b_img);
			hb_img.val(e.b_img);
			get_book_qty_table_list(e.b_qtyRand);
       });
   };
   
   
   window.update_book = function (){
       var data  = {
            ubook : 'updatebook',			
			ub_no : ub_no.val(),
			ub_name : ub_name.val(),
			ub_isbn : ub_isbn.val(),
			ub_status : ub_status.val(),
			ub_cat : ub_cat.val(),
			ub_aut : ub_aut.val(),
			ub_pub : ub_pub.val(),
			ub_rack : ub_rack.val(),
			ub_desc : ub_desc.val(),
			//ub_date : ub_date.val(),
			ub_year : ub_year.val(),
			ub_bplace : ub_bplace.val(),
			ub_pages : ub_pages.val(),
			ub_type : ub_type.val(),
			ub_notes : ub_notes.val(),
			ub_img : hb_img.val()

       };
	   console.log(data);
       app.ajaxRequest(url,'',data,function (e){
		   console.log(e);
			if(e.toString() === 'updated'){
				swal('Saved', 'Successfuly Saved', 'success');
			} 
       });
       
   };
   
   window.delete_book = function (_bookno,istrue){
       //console.log(_studno);
        var data = {
            dtempbook : 'deletetemporarybooks',
            bookno : _bookno,
            istrue : istrue
        };
        app.ajaxRequest(url,'',data,function (e){
           console.log(e); 
			if(e.toString() === 'removed'){
				swal({
				  title: "Remove!",
				  text: 'Book successfuly remove',
				  type: 'success',
				}, function(inputValue){
				  if (inputValue == true) {
					  get_book_table_list();
				  }
				});
			}
        });
   };
    
});