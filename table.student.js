/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
window.studentTable = {
  
    table_my_grade_list : function (id, data){
        $(id).DataTable({
            data : data,
           /* 'columnDefs':[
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
            ],*/
            'columns':[
                { data : 'ac_name', sTitle : 'Academic Track' },
                { data : 'sub_code', sTitle : 'Sub Code' },
                { data : 'sub_description', sTitle : 'Sub Desciption' },
                { data : 'g_quarter', sTitle : 'Quarter' },
                { data : 'g_grade', sTitle : 'Grade' },
                { data : 't_firstname', sTitle : 'Teacher' }
            ],
            bDestroy: true
        });
    },
    
     table_my_schedule_list : function (id, data){
        $(id).DataTable({
            data : data,
            'columnDefs':[
                {
                    "targets":[3],
                    "data" :data,
                    "render":function (x){
                        if(x.sched_timef === null){
                            return '';
                       }else{
                            return app.convertTimeString(x.sched_timef)+" = "+ app.convertTimeString(x.sched_timet);
                       }
                    }
                }
            ],
            'columns':[
                { data : 'sub_code', sTitle : 'Sub Code' },
                { data : 'sub_description', sTitle : 'Sub Desciption' },
                { data : 'sched_day', sTitle : 'Day' },
                { data : null, sTitle : 'Time' },
                { data : 'sched_room', sTitle : 'Room' },
                { data : 't_firstname', sTitle : 'Teacher' }
            ],
            bDestroy: true
        });
    },
    
     table_my_borrowedbook_list : function (id, data){
        $(id).DataTable({
            data : data,
            'columns':[
                { data : 'b_name', sTitle : 'Book Name' },
                { data : 'trans_b_id', sTitle : 'Barcode' },
                { data : 'trans_date_bor', sTitle : 'Borrowed Date' },
                { data : 'trans_due_date', sTitle : 'Due Date' },
				{ data : 'trans_date_return', sTitle : 'Date Returned' },
                { data : 'trans_status', sTitle : 'Status' }
            ],
            bDestroy: true
        });
    },    
    
    
};
