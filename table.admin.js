/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
window.adminTable = {
  
    
    //====================================SCHEDULE TABLE===========================================//
    table_schedule_list : function (id, data){
        $(id).DataTable({
            data : data,
            'columnDefs':[
               {
                   "targets":[3],
                   "data" : data,
                   "render": function (x){
                       if(x.sched_timef === null){
                            return '';
                       }else{
                            return app.convertTimeString(x.sched_timef)+" = "+ app.convertTimeString(x.sched_timet);
                       }
                   }
               },
               {
                   "targets":[4],
                   "data" : data,
                   "render": function (x){
                       if(x.t_lastname === null){
                            return '';
                       }else{
                            return x.t_lastname+" "+ x.t_firstname;
                       }
                   }
               },
               
               {
                    "targets":[6],
                    "data" :data,
                    "render":function (x){
                        if(app.userLogin().priv === 'teacher'){ 
                            return '';
                        }else{
                            return`
                                <button data-toggle="modal" data-target="#add-udpdate-schedule" onclick="get_teacher_subject_details(`+x.ts_id+`);" type="button" class="btn btn-primary btn-xs">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button onclick="delete_schedule(`+x.sched_id+`);" type="button" class="btn btn-danger btn-xs">
                                    <i class="fa fa-times"></i> Delete
                                </button>
                                `;
                           }
                    }
                }
            ],
            'columns':[
                { data : 'sub_code', sTitle : 'Subject Code' },
                { data : 'sub_description', sTitle : 'Description' },
                { data : 'sched_day', sTitle : 'Day' },
                { data : null, sTitle : 'Time' },
                { data : null, sTitle : 'Intructor' },
                { data : 'sched_room', sTitle : 'Room' },
                { data : null, sTitle : 'Options' }
            ],
            bDestroy: true
        });
    },    
    	
    //====================================ACADEMIC TRACKS TABLE===========================================//
    table_subject_list : function (id, data){
        $(id).DataTable({
            data : data,
            'columnDefs':[
                {
                    "targets":[5],
                    "data" :data,
                    "render":function (x){
                        return`
                            <button onclick="edit_subject(`+x.sub_id+`);" type="button" class="btn btn-primary btn-xs">
                                <i class="fa fa-edit"></i> Edit
                            </button>
                            <button onclick="delete_subject(`+x.sub_id+`);" type="button" class="btn btn-danger btn-xs">
                                <i class="fa fa-times"></i> Delete
                            </button>
                        `;
                    }
                }
            ],
            'columns':[
                { data : 'ac_name', sTitle : 'Courses' },
                { data : 'sub_gradelevel', sTitle : 'Year Level' },
                { data : 'sub_code', sTitle : 'Code' },
                { data : 'sub_description', sTitle : 'Description' },
                { data : 'sub_units', sTitle : 'Units' },
                { data : null, sTitle : 'Options' }
            ],
            bDestroy: true
        });
    },
    
    //====================================ACADEMIC TRACKS TABLE===========================================//
    table_academic_list : function (id, data){
        $(id).DataTable({
            data : data,
            'columnDefs':[
                {
                    "targets":[1],
                    "data" :data,
                    "render":function (x){
                        return`
                            <button onclick="edit_academic(`+x.ac_id+`);" type="button" class="btn btn-primary btn-xs">
                                <i class="fa fa-edit"></i> Edit
                            </button>
                            <button onclick="delete_academic(`+x.ac_id+`);" type="button" class="btn btn-danger btn-xs">
                                <i class="fa fa-times"></i> Delete
                            </button>
                        `;
                    }
                }
            ],
            'columns':[
                { data : 'ac_name', sTitle : 'Course Title' },
                { data : null, sTitle : 'Options' }
            ],
            bDestroy: true
        });
    },
  
    table_student_archived_list : function (id, data){
        $(id).DataTable({
            data : data,
            'columnDefs':[
                {
                    "targets":[7],
                    "data" : data,
                    "render": function (x){
                            
                            return`<button onclick="remove_student('`+x.stud_no+`',false);" type="button" class="btn btn-success btn-xs">
                                    <i class="fa fa-check"></i> Restore
                                </button>
                                `;
                    }   
                }
            ],
            'columns':[
                { data : 'stud_no', sTitle : 'Student No' },
                { data : 'stud_firstname', sTitle : 'Firstname' },
                { data : 'stud_lastname', sTitle : 'Lastname' },
                { data : 'stud_contactno', sTitle : 'Contact No' },
                { data : 'stud_yearlevel', sTitle : 'Gradelevel' },
                { data : 'stud_academic', sTitle : 'Academic Track' },
                { data : 'stud_email', sTitle : 'Email' },
                { data : null, sTitle : 'Options' }
            ],
            bDestroy: true
            
        });
    },
  
    //====================================STUDENT LIST TABLE===========================================//
    table_student_list : function (id, data){
		//console.log(data);
        $(id).DataTable({
            data : data,
            'createdRow' : function (row,data){
                if(data.stud_isregistered == '' || data.stud_isregistered === 'false'){
                    $('td', row).css('background-color', 'rgba(244,94,61,0.3)');
                }else if(data.stud_isapproved === '' || data.stud_isapproved === 'false'){
                    $('td', row).css('background-color', 'rgba(244,170,66,0.3)');
                }else{
                    $('td', row).css('background-color', 'rgba(2,239,37,0.3)');
                }
            },
            'columnDefs':[
                {
                    "targets":[7],
                    "data" : data,
                    "render": function (x){
                         if(x.stud_isregistered == '' || x.stud_isregistered === 'false'){
                            return `
                               <button type="button" class="btn btn-primary btn-xs" disabled>
                                   <i class="fa fa-edit"></i> Edit
                               </button>
                               <button onclick="remove_student('`+x.stud_no+`',true);" type="button" class="btn btn-danger btn-xs">
                                   <i class="fa fa-times"></i> Remove
                               </button>
                           `;    
                         }else if(x.stud_isapproved == 'true'){
                             return `
                                <button onclick="app.activeTab('ad-studentUpdate'); edit_student('`+x.stud_no+`')" type="button" class="btn btn-primary btn-xs">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button onclick="remove_student('`+x.stud_no+`',true);" type="button" class="btn btn-danger btn-xs">
                                    <i class="fa fa-times"></i> Remove
                                </button>
                            `;
                         }else{
                             return `
                                <button onclick="approve_student('`+x.stud_no+`')" type="button" class="btn btn-success btn-xs">
                                    <i class="fa fa-check"></i> Approved
                                </button>
                                <button type="button" class="btn btn-primary btn-xs">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button onclick="remove_student('`+x.stud_no+`',true);" type="button" class="btn btn-danger btn-xs">
                                    <i class="fa fa-times"></i> Remove
                                </button>
                            `;
                         }
                    }   
                }
            ],
            'columns':[
                { data : 'stud_no', sTitle : 'Student No' },
                { data : 'stud_firstname', sTitle : 'Firstname' },
                { data : 'stud_lastname', sTitle : 'Lastname' },
                { data : 'stud_contactno', sTitle : 'Contact No' },
                { data : 'stud_yearlevel', sTitle : 'Year Level' ,
				  "render": function(data, type, row, meta){
					if(data == '1'){
					  data = 'First Year';
					}else if(data == '2'){
					  data = 'Second Year';
					}else if(data == '3'){
					  data = 'Third Year';
					}else{
					  data = 'Fourth Year';
					}
					return data;
				  }
				},
                { data : 'ac_name', sTitle : 'Academic Track' },
                { data : 'stud_email', sTitle : 'Email' },
                { data : null, sTitle : 'Options' }
            ],
            bDestroy: true
        });
    },
    
    //====================================TEACHER LIST TABLE===========================================//
    table_teacher_list : function (id, data){
        $(id).DataTable({
            data : data,
            'columnDefs':[
                {
                    "targets":[5],
                    "data" : data,
                    "render": function (x){
                             return `
                                <button data-toggle="modal" data-target="#teacher-subject-modal"  onclick="assign_teacher_subjet('`+x.t_no+`')" type="button" class="btn btn-primary btn-xs">
                                    <i class="fa fa-book"></i> Subjects
                                </button>
                                <button data-toggle="modal" data-target="#add-udpdate-teacher"  onclick="edit_teacher(`+x.t_id+`);" type="button" class="btn btn-primary btn-xs">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button onclick="delete_teacher('`+x.t_id+`');" type="button" class="btn btn-danger btn-xs">
                                    <i class="fa fa-times"></i> Delete
                                </button>
                            `;
                    }   
                }
            ],
            'columns':[
                { data : 't_no', sTitle : 'Teacher No' },
                { data : 't_firstname', sTitle : 'Firstname' },
                { data : 't_lastname', sTitle : 'Lastname' },
                { data : 't_contact', sTitle : 'Contact No' },
                { data : 't_email', sTitle : 'Email' },
                { data : null, sTitle : 'Options' }
            ],
            bDestroy: true
        });
    },

    //====================================BOOK LIST TABLE===========================================//
    table_book_list : function (id, data){
        $(id).DataTable({
            data : data,
            'columnDefs':[
                {	
                    "targets":[10],
                    "data" : data,
                    "render": function (x){
                             return `
                                <button data-toggle="modal" onclick="app.activeTab('ad-bookUpdate'); edit_book(`+x.b_no+`);" type="button" class="btn btn-primary btn-xs m-b-10">
                                    <i class="fa fa-edit"></i> Edit
                                </button>
                                <button onclick="delete_book('`+x.b_no+`','true');" type="button" class="btn btn-danger btn-xs m-b-10">
                                    <i class="fa fa-times"></i> Delete
                                </button>
                            `;
                    }
                }
            ],
            'columns':[
                { data : 'b_no', sTitle : 'Book ID' },
				{ data : 'b_img', sTitle : 'Book Cover',
				  "render": function(data, type, row, meta){
					if(data == null){
					  data = '<img src="./files/noimage.jpg" alt="No Image" height="80" width="60"/>';
					}else{
					  data = '<img src="./files/' + data + '" alt="' + data + '" height="80" width="60" />';
					}
					return data;
				  }
				},
                { data : 'b_name', sTitle : 'Book Name' },
                { data : 'b_isbn', sTitle : 'ISBN' },
                { data : 'pub_name', sTitle : 'Publisher' },
                { data : 'status', sTitle : 'Status',
				  "render": function(data, type, row, meta){
					if(data == 1){
					  data = '<span class="label label-danger">Old Stock</span>';
					}else{
					  data = '<span class="label label-success">Newly Added</span>';
					}
					return data;
				  }
				},
                { data : 'r_name', sTitle : 'Rack' },
                { data : 'b_qty', sTitle : 'No. of Copy' },
                { data : 'b_date', sTitle : 'Date Added'},
                { data : 'cat_name', sTitle : 'Category'},
                { data : null, sTitle : 'Options' }
            ],
			initComplete: function () {
				this.api().columns([4,6,9]).every( function () {
					var title = this.title();
					var column = this;
					var select = $('<select class="m-l-5 input-sm"><option value="">--Filter '+title+'--</option></select>')
						.appendTo( $('#filter-book') )
						.on( 'change', function () {
							var val = $.fn.dataTable.util.escapeRegex(
								$(this).val()
							);
	 
							column
								.search( val ? '^'+val+'$' : '', true, false )
								.draw();
						} );
	 
					column.data().unique().sort().each( function ( d, j ) {
						select.append( '<option value="'+d+'">'+d+'</option>' );
					} );
				} );
			},
            bDestroy: true
        });
    },

	
    //====================================QUANTITY BOOKS TABLE===========================================//
    table_book_qty_list : function (id, data){
        $(id).DataTable({
            data : data,
			layout: {
				top: {
					buttons: [
						{
							extend: 'print',
							exportOptions: {
								stripHtml : false,
								columns: [0, 1, 2, 3] 
								//specify which column you want to print
		 
							}
						}
		 
					]
				}
			},
            'createdRow' : function (row,data){
                if(data.q_status == 'Available'){
                    $('td', row).css('background-color', 'rgba(2,239,37,0.3)');
                }else if(data.q_status === 'Checked Out'){
                    $('td', row).css('background-color', 'rgba(244,170,66,0.3)');
                }else{
                    $('td', row).css('background-color', 'rgba(244,94,61,0.3)');
                }
            },
            'columnDefs':[
                {
                    "targets":[-1],
                    "data" :data,
                    "render":function (x){
                        return`
                            <button onclick="disable_book(`+x.q_id+`);" type="button" class="btn btn-danger btn-xs">
                                <i class="fa fa-times"></i> Disable
                            </button>
                        `;
                    }
                }
            ],
            'columns':[
                { data : 'q_id', sTitle : 'Item #' },
                { data : 'q_bookid', sTitle : 'Book Id' },
                { data : 'q_qty', sTitle : 'Book Copy' },
                { data : 'q_barcode', sTitle : 'Barcode',
				  "render": function(data, type, row, meta){
					if(type == 'display'){
					  data = '<img src="pages/admin/books/barcodes/' + data + '.jpg" alt="' + data + '" height="75" width="200" />';
					}
					return data;
				  } 
				},
				{ data : 'q_status', sTitle : 'Status' },
                { data : null, sTitle : 'Options' }
            ],
            bDestroy: true
        });
    },
	
    //====================================CATEGORY TABLE===========================================//
    table_category_list : function (id, data){
        $(id).DataTable({
            data : data,
            'columnDefs':[
                {
                    "targets":[1],
                    "data" :data,
                    "render":function (x){
                        return`
                            <button onclick="edit_category(`+x.cat_id+`);" type="button" class="btn btn-primary btn-xs">
                                <i class="fa fa-edit"></i> Edit
                            </button>
                            <button onclick="delete_category(`+x.cat_id+`);" type="button" class="btn btn-danger btn-xs">
                                <i class="fa fa-times"></i> Delete
                            </button>
                        `;
                    }
                }
            ],
            'columns':[
                { data : 'cat_name', sTitle : 'Category' },
                { data : null, sTitle : 'Options' }
            ],
            bDestroy: true
        });
    },
	
    //====================================AUTHOR TABLE===========================================//
    table_author_list : function (id, data){
        $(id).DataTable({
            data : data,
            'columnDefs':[
                {
                    "targets":[1],
                    "data" :data,
                    "render":function (x){
                        return`
                            <button onclick="edit_author(`+x.aut_id+`);" type="button" class="btn btn-primary btn-xs">
                                <i class="fa fa-edit"></i> Edit
                            </button>
                            <button onclick="delete_author(`+x.aut_id+`);" type="button" class="btn btn-danger btn-xs">
                                <i class="fa fa-times"></i> Delete
                            </button>
                        `;
                    }
                }
            ],
            'columns':[
                { data : 'aut_name', sTitle : 'Authors Name' },
                { data : null, sTitle : 'Options' }
            ],
            bDestroy: true
        });
    },
	
    //====================================PUBLISHER TABLE===========================================//
    table_publisher_list : function (id, data){
        $(id).DataTable({
            data : data,
            'columnDefs':[
                {
                    "targets":[1],
                    "data" :data,
                    "render":function (x){
                        return`
                            <button onclick="edit_publisher(`+x.pub_id+`);" type="button" class="btn btn-primary btn-xs">
                                <i class="fa fa-edit"></i> Edit
                            </button>
                            <button onclick="delete_publisher(`+x.pub_id+`);" type="button" class="btn btn-danger btn-xs">
                                <i class="fa fa-times"></i> Delete
                            </button>
                        `;
                    }
                }
            ],
            'columns':[
                { data : 'pub_name', sTitle : 'Publisher Name' },
                { data : null, sTitle : 'Options' }
            ],
            bDestroy: true
        });
    },
	
    //====================================BOOK RACK TABLE===========================================//
    table_rack_list : function (id, data){
        $(id).DataTable({
            data : data,
            'columnDefs':[
                {
                    "targets":[1],
                    "data" :data,
                    "render":function (x){
                        return`
                            <button onclick="edit_rack(`+x.r_id+`);" type="button" class="btn btn-primary btn-xs">
                                <i class="fa fa-edit"></i> Edit
                            </button>
                            <button onclick="delete_rack(`+x.r_id+`);" type="button" class="btn btn-danger btn-xs">
                                <i class="fa fa-times"></i> Delete
                            </button>
                        `;
                    }
                }
            ],
            'columns':[
                { data : 'r_name', sTitle : 'Book Rack Name' },
                { data : null, sTitle : 'Options' }
            ],
            bDestroy: true
        });
    },
	
    //====================================BOOK DASHBOARD TABLE===========================================//
    table_dashboardbook_list : function (id, data){
        $(id).DataTable({
            data : data,
            'createdRow' : function (row,data){
                if(data.q_status == 'Available'){
                    $('td', row).css('background-color', 'rgba(2,239,37,0.3)');
                }else if(data.q_status === 'Checked Out'){
                    $('td', row).css('background-color', 'rgba(244,170,66,0.3)');
                }else{
                    $('td', row).css('background-color', 'rgba(244,94,61,0.3)');
                }
            },
            'columns':[
				{ data : 'q_bookid', sTitle : 'Book Id' },
                { data : 'b_name', sTitle : 'Book Name' },
                { data : 'b_isbn', sTitle : 'ISBN No.' },
				{ data : 'b_pages', sTitle : 'Pages' },
				{ data : 'q_qty', sTitle : 'Book Copy' },
				{ data : 'q_barcode', sTitle : 'Barcode' },
				{ data : 'q_status', sTitle : 'Book Status' }
            ],
            bDestroy: true
        });
    },
	
    //====================================BOOK BORROWED TABLE===========================================//
    table_dashboardbook_list : function (id, data){
        $(id).DataTable({
            data : data,
			order: [[0, 'desc']],
            'createdRow' : function (row,data){
                if(data.trans_status == 'Checked Out'){
                    $('td', row).css('background-color', 'rgba(2,239,37,0.3)');
                }else if(data.trans_status === 'Returned'){
                    $('td', row).css('background-color', 'rgba(39, 200, 245, 0.32)');
                }else{
					//On Due row color
                    $('td', row).css('background-color', 'rgba(244,94,61,0.3)');
                }
            },
            'columnDefs':[
                {
                    "targets":[-1],
                    "data" :data,
                    "render":function (x){
					    if(x == 'Checked Out'){
					        return`<span class="badge bg-green text-center">Checked Out</span>`;
					    }else if(x == 'Returned'){
					        return`<span class="badge bg-light-blue text-center">Returned</span>`;
					    }else{
					        return`<span class="badge bg-red text-center blink_me">On Due</span>`;
					    }
                    }
                }
            ],
            'columns':[
				{ data : 'trans_id', sTitle : '#' },
				{ data : 'b_name', sTitle : 'Book Name' },
				{ data : 'q_barcode', sTitle : 'Barcode' },
                { data : 'b_isbn', sTitle : 'ISBN No.' },
                { data : 'name', sTitle : 'Borrowee Name' },
				{ data : 'trans_user_type', sTitle : 'User Type' },
				{ data : 'trans_date_bor', sTitle : 'Date Borrowed' },
				{ data : 'trans_due_date', sTitle : 'Due Date' },
				{ data : 'trans_date_return', sTitle : 'Date Return' },
				{ data : 'trans_status', sTitle : 'Book Status' }
            ],
            bDestroy: true
        });
    },
};

