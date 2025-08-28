<div class="content">
               <div class="row">
                    <div class="col-lg-8 offset-lg-2">
                        <?php
						#DTR12-08-2025100210
						$generateDoctorCode = "DTR".date('dmY').rand(100,900);



           
      $msg_d_num = "<span style = 'color:red;'>please input the number of Doctor</span>";
      $msg_d_nn = "<span style = 'color:red;'>please input the name doctor</span>";
      $error1 = $error2 = "";

      #DTR12082025175500767
      $GenerateDoctorcode = "DTR" . date('dmY') . time();

 
    $d_number = $d_name = $d_phone =$dob =$email = "";


    $license_number= $nameErr  =  $d_phoneErr =$emailErr = $na =$agreeErr ="";
    $d_name = $d_number = $d_phone = $dob = $email = $date_of_birth ="";
    $d_license_num;

    $errors = [];  // store error by index00,
    $d_number = $_POST['txt_license_num'] ?? '';
    $d_name   = $_POST['txt_doctor_name'] ?? '';
    $dob = $_POST['txt_doctor_dob'] ?? '';
    $d_phone = $_POST['txt_doctor_phone'] ?? '';
    $email = $_POST['txt_email'] ?? '';
    $photo = $_FILES['fdoctor_photo']['name'] ?? '';
   
    if (isset($_POST['btnAddDoctor'])) {
          
        
        if (empty($d_number)) {  
            $license_number = "Doctor LicenseNumber  is required";  
        } else {  
            $name = input_data($d_number);  
            if (!preg_match("/^[a-zA-Z ]*$/", $name)) {  
                $license_number = "Only alphabets and white space are allowed";  
            }  
        }  


        if (empty($d_name)) {  
            $nameErr = "Doctor Name is required";  
        } else {  
            $d_name = input_data($d_name);  
            if (!preg_match("/^[a-zA-Z ]*$/", $d_name)) {  
                $nameErr = "Only alphabets and white space are allowed";  
            }  
        }

    }

    function input_date($data) {
        
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data ;
    }
    ?>

      
    
						
						
                    </div>
                </div>
                

                <div class="row">
                  
                    <div class="col-lg-8 offset-lg-2">
                        <h4 class="page-title">Add Doctor</h4>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-8 offset-lg-2">
                        <form method="POST" enctype="mutipart/form-data">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Doctor Code <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="txt_doctor_code" value="<?=$generateDoctorCode;?>" readonly >
                                      
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Doctor Number <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" value="<?=$d_number;?>"  name="txt_license_num">
                                        <span style='color:red'>* <?php echo $license_number; ?></span>  
                                    
                                    </div>
                                </div> 
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>DoctorName <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" value=""  name = "txt_doctor_name">
                                        <span style='color:red'>* <?php echo $nameErr; ?></span>  
                                     
                                    </div>
                                </div>
								  <div class="col-sm-6">
									<div class="form-group gender-select">
										<label class="gen-label">Gender:</label>
										<div class="form-check-inline">
											<label class="form-check-label">
												<input type="radio" name="rbo_genderid" value="1" class="form-check-input"   >Male
                                              
											</label>
                                            
										</div>
										<div class="form-check-inline">
											<label class="form-check-label">
												<input type="radio" name="rbo_genderid" value="2" class="form-check-input">Female
                                              
											</label>
										</div>
									</div>
                                </div>
								<div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Date of Birth</label>
                                        <div class="cal-icon">
                                            <input type="text" class="form-control datetimepicker" name ="txt_doctor_dob">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Phone <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="txt_doctor_phone">
                                          
                                    </div>
                                </div>   <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Email </label>
                                        <input class="form-control" type="email" name = "txt_email">
                                    </div> 
                                </div>
									<div class="col-sm-6 col-md-6 col-lg-6">
											<div class="form-group">
												<label>Nationality</label>
												<select class="form-control select select2-hidden-accessible" tabindex="-1" aria-hidden="true">
													<option>***Choose a Nationality***</option>
												<?php
$sql = mysqli_query($conn, "SELECT * FROM pda_nationality");

if (mysqli_num_rows($sql) > 0) {
    while ($row = mysqli_fetch_array($sql)) {
        echo '<option value="'.$row['nationality_id'].'">'.$row['nationality_name'].'</option>';
    }
} else {
    echo '<option disabled>No nationality data found</option>';
}
?>

												</select>
											</div>
										</div>
                              
								
                              
								<div class="col-sm-12">
									<div class="row">
										
										<div class="col-sm-6 col-md-6 col-lg-6">
											<div class="form-group">
												<label>Service</label>
												<select class="form-control select select2-hidden-accessible" tabindex="-1" aria-hidden="true">
													<option>***Please choose service***</option>
																									<?php
														$sql = mysqli_query($conn, "SELECT * FROM pda_service");

														if (mysqli_num_rows($sql) > 0) {
															while ($row = mysqli_fetch_array($sql)) {
																echo '<option value="'.$row['service_id'].'">'.$row['service_name_kh'].'</option>';
															}
														} else {
															echo '<option disabled>No nationality data found</option>';
														}
														?>
																										</select>
											</div>
										</div>
									
										<div class="col-sm-6 col-md-6 col-lg-6">
											<div class="form-group">
												<label>Address</label>
												<select class="form-control select select2-hidden-accessible" tabindex="-1" aria-hidden="true">
													<option>California</option>
													<option>Alaska</option>
													<option>Alabama</option>
												</select>
											</div>
										</div>
									
									</div>
								</div>
                              
                                <div class="col-sm-12">
									<div class="form-group">
										<label>Photo</label>
										<div class="profile-upload">
											<div class="upload-img">
												<img alt="" src="assets/img/user.jpg">
											</div>
											<div class="upload-input">
												<input type="file" class="form-control" name="fdoctor_photo">
											</div>
										</div>
									</div>
                                </div>
                            </div>
							<div class="form-group">
                                <label>Short Biography</label>
                                <textarea class="form-control" name="tar_boi_graphy" rows="3" cols="30"></textarea>
                            </div>
                            <div class="form-group">
                                <label class="display-block">Status</label>
								<div class="form-check form-check-inline">
									<input class="form-check-input" type="radio" name="rbo_status" value="0" checked >
									<label class="form-check-label" >
									Active
									</label>
								</div>
								<div class="form-check form-check-inline">
									<input class="form-check-input" type="radio" name="rbo_status"  value="option2">
									<label class="form-check-label">
									Inactive
									</label>
								</div>
                            </div>
                            <div class="m-t-20 text-center">
                                <button class="btn btn-primary submit-btn" type="submit" name="btnAddDoctor">Create Doctor</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>