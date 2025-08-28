  <div class="container section-title" data-aos="fade-up">
        <h2>Doctors</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <?php
              $sql  = "
SELECT d.* ,n.nationality_name,sd.service_name_kh,a.address_name,address_description
FROM pda_doctor as d 
INNER JOIN pda_nationality as n ON n.nationality_id = d.nationality_id
INNER JOIN pda_service as sd ON sd.service_id = d.service_id  
INNER JOIN pda_address as a ON d.address_id = a.address_id
";

 $result = mysqli_query($conn, $sql);

 $num_row = mysqli_num_rows($result);
 

 if( $num_row > 0){
    
while ($row = mysqli_fetch_array($result))
{

 
                ?>


                     <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <div class="team-member d-flex align-items-start">
              <div class="pic"><img src="assets/img/doctors/doctors-1.jpg" class="img-fluid" alt=""></div>
              <div class="member-info">
                <h4><?=$row['doctor_name']?></h4>
                <span><?=$row['service_name_kh']?></span>
                <p><?=$row['address_description']?></p>
                <div class="social">
                  <a href=""><i class="bi bi-twitter-x"></i></a>
                  <a href=""><i class="bi bi-facebook"></i></a>
                  <a href=""><i class="bi bi-instagram"></i></a>
                  <a href=""> <i class="bi bi-linkedin"></i> </a>
                </div>
              </div>
            </div>
          </div><!-- End Team Member -->
                  <?php
 }
                    }else{
                            echo 'No row';
                    }
                    
                    ?>  



        

         

        </div>

      </div>
