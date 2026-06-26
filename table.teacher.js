/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
window.teacherTable = {
  
    
    //========================STUDENT GRADE LIST===========================//
    table_student_grade_list : function (id, data){
        $(id).DataTable({
            data : data,
            'columnDefs':[
                {
                    "targets":[7],
                    "data" :data,
                    "render":function (x){
                        if(app.userLogin().priv === 'teacher'){
                            return`
                                <button onclick="get_studentno('`+x.stud_no+`');" data-toggle="modal" data-target="#add-update-student-grades" type="button" class="btn btn-primary btn-xs">
                                    <i class="fa fa-credit-card"></i> View Grades
                                </button>
                            `;
                        }else{
                            return`
                                <button onclick="select_student_grade('`+x.stud_no+`');" data-toggle="modal" data-target="#view-grades-list" type="button" class="btn btn-primary btn-xs">
                                    <i class="fa fa-credit-card"></i> View Grades
                                </button>
                            `;
                        }
                    }
                }
            ],
            'columns':[
                { data : 'stud_no', sTitle : 'Stud. #' },
                { data : 'stud_lastname', sTitle : 'Lastname' },
                { data : 'stud_firstname', sTitle : 'Firstname' },
                { data : 'stud_dob', sTitle : 'Date of Birth' },
                { data : 'ac_name', sTitle : 'Academic Track' },
                { data : 'stud_yearlevel', sTitle : 'Grade Level' },
                { data : 'stud_email', sTitle : 'Email' },
                { data : null, sTitle : 'Options' },
            ],
            bDestroy: true
        });
    },
    
    
};

