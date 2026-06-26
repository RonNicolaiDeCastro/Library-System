							<div class="box box-primary">
								<div class="box-header">
									<h4 class="box-title">
									<?php if($priv === "admin"){ 
									   echo 'LIBRARIAN - UPDATE BOOKS';
										}else{
										echo 'UPDATE BOOKS';
										}
									?>
									</h4>
								</div>
								<div class="box-body">
									<div class="row">
                                        <div class="col-md-4 col-sm-4">
                                            <label>BOOK NUMBER</label>
                                            <input id="ub_no" type="text" class="form-control" readonly/>
                                            
                                        </div> 
                                        <div class="col-md-4 col-sm-4">
                                            <label>Book Status</label>
                                            <select id="ub_status" name="ub_status" class="form-control" <?php if($priv === 'admin'){ echo '';}else{ echo 'readonly'; }  ?>>
												<option value=""><-Select-></option>
												<option value="1">Enable</option>
												<option value="0">Disable</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4 col-sm-4">
                                            <label>Book Name</label>
                                            <input id='ub_name' type="text" class="form-control" <?php if($priv === 'admin'){ echo '';}else{ echo 'readonly'; }  ?> />
                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <label>ISBN #</label>
                                            <input id="ub_isbn" type="text" class="form-control" <?php if($priv === 'admin'){ echo '';}else{ echo 'readonly'; }  ?> />
                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <label>Book Type</label>
                                            <select id="ub_type" name="ub_type" class="form-control" <?php if($priv === 'admin'){ echo '';}else{ echo 'readonly'; }  ?>>
												<option value=""><-Select-></option>
												<option value="1">Magazine</option>
												<option value="2">Books</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4 col-sm-4">
                                            <label>Publication Year</label>
                                            <input id="ub_year" name="ub_year" type="number" class="form-control" <?php if($priv === 'admin'){ echo '';}else{ echo 'readonly'; }  ?> />
                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <label>Category</label>
											<select id="ub_cat" name="ub_cat" class="form-control input-sm">
												<option value=""><-Select-></option>
											</select>
                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <label>Book Author</label>
											<select id="ub_aut" class="form-control input-sm">
											</select>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4 col-sm-4">
                                            <label>Book Publisher</label>
											<select id="ub_pub" class="form-control input-sm">
												<option value=""><-Select-></option>
											</select>
                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <label>Book Rack</label>
											<select id="ub_rack" class="form-control input-sm">
												<option value=""><-Select-></option>
											</select>
                                        </div>
                                        <div class="col-md-4 col-sm-4">
                                            <label>No. of Pages</label>
                                            <input id="ub_pages"  name="ub_pages" type="number" class="form-control" <?php if($priv === 'admin'){ echo '';}else{ echo 'readonly'; }  ?> />
                                        </div>
                                        
										
                                        <div class="col-md-12">
                                            <label>Description</label>
											<textarea class="form-control input-sm" rows="5" id="ub_desc" <?php if($priv === 'admin'){ echo '';}else{ echo 'readonly'; }  ?>></textarea><br>
                                        </div>
                                        <div class="col-md-6">
                                            <label>Notes</label>
                                            <input id="ub_notes" name="ub_notes" type="text" class="form-control" <?php if($priv === 'admin'){ echo '';}else{ echo 'readonly'; }  ?> />
                                        </div>
                                        <div class="col-md-6">
                                            <label>Place of Publication</label>
                                            <input id="ub_bplace" name="ub_bplace" type="text" class="form-control" <?php if($priv === 'admin'){ echo '';}else{ echo 'readonly'; }  ?> />
                                        </div>
                                    </div>
                                    
                                    
                                    <hr />
                                    
                                    <div class="row dm-uploader" id="drag-and-drop-zone">
                                        <div class="col-md-9 col-sm-9">
											  <div class="from-group">
												<label>Book Cover</label>
												<input type="text" id="ub_img_src" name="ub_img_src" class="form-control m-b-10" aria-describedby="fileHelp" placeholder="No image uploaded..." disabled />
													<div class="progress progress-striped active d-none" style="height: 36px;">
													 <div class="progress-bar progress-bar-success" role="progressbar"
														aria-valuenow="0" aria-valuemin="0" aria-valuemax="0">
														0%
													  </div>
													</div>
											  </div>
											  <div class="form-group">
												<div role="button" class="btn btn-primary">
												  <i class="fa fa-folder-o fa-fw"></i> Browse Files
												  <input type="file" title='Click to add Files' name="b_img" id="b_img" />
												</div>
												<small class="status text-muted">Select a file or drag it over this area..</small>
											  </div>
                                        </div>
                                        <div class="col-md-3 col-sm-3">
                                            <img src="assets/img/noimage.jpg" alt="..." id="ub_img" class="img-thumbnail">
                                        </div>                                       
                                    </div>
                                    
                                    <hr />
                                    <h4>Additional Book Detais</h4>
                                    <div class="row">
										<div class="box-body">
											<table class="table table-bordered table-hover" style="width: 100%;" id="table-bookqty-list"></table>
										</div>
                                    </div>
    </div>
    <div class="box-footer clearfix">
		<input type="hidden" name="hb_img" id="hb_img" />
        <button type="button" class="btn btn-success btn-lg pull-right" onclick="update_book();">
            <i class="fa fa-save"></i> UPDATE
        </button>
        <button type="button" class="btn btn-primary btn-lg pull-right" onclick="app.activeTab('ad-bookmanagementListTab');" style="margin-right:10px">
            <i class="fa fa-save"></i> BACK
        </button>
    </div>
</div>