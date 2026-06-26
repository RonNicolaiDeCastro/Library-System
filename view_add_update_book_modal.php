<div class="modal fade" id="add-new-book-modal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog">
			
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">ADD NEW BOOKS</h4>
                    </div>
					<form method="post" enctype="multipart/form-data" id="bookForm" data-toggle="validator" role="form">
                    <div class="modal-body">
						<!--<label>Book Id.</label>
						<input id="b_no" type="text" class="form-control input-sm" style="width: 200px;" disabled/> <br />-->
						<div class="row">
							<div class="col-sm-8">
								<label>Book Name</label>
								<input id="b_name" name="b_name" type="text" class="form-control input-sm"/>
							</div>
							<div class="col-sm-4">
								<label>ISBN No.</label>
								<input id="b_isbn" name="b_isbn" type="text" class="form-control input-sm"/>
							</div>
						</div>
						<br />
						<div class="row">
							<div class="col-sm-6">
								<label>Book Status</label>
								<select id="b_status" name="b_status" class="form-control input-sm">
									<option value=""><-Select-></option>
									<option value="1">Enable</option>
									<option value="0">Disable</option>
								</select>
							</div>
							<div class="col-sm-3">
								<label>Year Publish</label>
								<input id="b_year" name="b_year" type="number" class="form-control input-sm"/>
							</div>
							<div class="col-sm-3">
								<label>Place of Pub.</label>
								<input id="b_placepub" name="b_placepub" type="text" class="form-control input-sm"/>
							</div>
						</div>
						<br />
						<div class="row">
							<div class="col-sm-6">
								<label>Category</label>
								<select id="b_cat" name="b_cat" class="form-control input-sm">
									<option value=""><-Select-></option>
								</select>
							</div>
							<div class="col-sm-6">
								<label>Book Author</label>
								<!--<input id="b_aut" name="b_aut" type="text" class="form-control input-sm"/>-->
								<select id="b_aut" name="b_aut" class="form-control input-sm">
								</select>
							</div>
						</div>
						<br />
						<div class="row">
							<div class="col-sm-6">
								<label>Book Publisher</label>
								<select id="b_pub" name="b_pub" class="form-control input-sm">
									<option value=""><-Select-></option>
								</select>
							</div>
							<div class="col-sm-6">
								<label>Book Rack</label>
								<select id="b_rack" name="b_rack" class="form-control input-sm">
									<option value=""><-Select-></option>
								</select>
							</div>
						</div>
						<br />
						<div class="row">
							<div class="col-sm-6">
								<label>Item Type</label>
								<select id="b_itype" name="b_itype" class="form-control input-sm">
									<option value=""><-Select-></option>
									<option value="1">Magazine</option>
									<option value="2">Books</option>
								</select>
							</div>
							<div class="col-sm-6">
								<label>Notes</label>
								<input id="b_notes" type="text" class="form-control input-sm" />
							</div>
						</div>
						<br />
						<div class="row">
							<div class="col-sm-12">
								<label>Book Description</label>
								<textarea class="form-control input-sm" rows="5" id="b_desc"></textarea>
							</div>
						</div>
						<br />
						<div class="row">
							<div class="col-sm-4">
								<label>Book Quantity</label>
								<input id="b_qty" name="b_qty" type="number" class="form-control input-sm"/>
							</div>
							<div class="col-sm-4">
								<label>No. of Pages</label>
								<input id="b_pages" name="b_pages" type="number" class="form-control input-sm"/>
							</div>
							<div class="col-sm-4">
								<label>Date</label>
								<input id="b_date" name="b_date" type="text" class="form-control input-sm" disabled/>
							</div>
						</div>
						<br />
						<div class="row dm-uploader" id="drag-and-drop-zone">
							<!--<div class="col-sm-12" id="drop-area">
								<label for="b_img">Book Cover Photo</label>
								<input type="file" id="b_img">
								<p class="help-block">Picture should be in 432x574px and in a format of jpg,png and gif</p>
							</div>
							<div class="col-sm-8">
							  <div class="from-group">
								<label>Book Cover</label>
								<input type="text" class="form-control m-b-10" aria-describedby="fileHelp" placeholder="No image uploaded..." />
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
								  <input type="file" title='Click to add Files' name="file" id="file" />
								</div>
								<small class="status text-muted">Select a file or drag it over this area..</small>
							  </div>
							</div>
							<div class="col-sm-4">
							  <img src="assets/img/noimage.jpg" alt="..." class="img-thumbnail">
							</div>
						</div>-->
						
					
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" id="b_qtyRand" name="b_qtyRand" />
                        <button type="button" class="btn btn-primary btn-md pull-left" id="btn_save">
                            <i class="fa fa-save"></i> SAVE
                        </button>
						<button type="button" class="btn btn-danger btn-md" data-dismiss="modal" aria-label="Close">
							<i class="fa fa-times"></i> CLOSE
						</button>
                    </div>
                </div>
				</form>
            </div>
        </div>