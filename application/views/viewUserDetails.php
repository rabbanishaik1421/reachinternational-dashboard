<div class="page-wrapper" style="min-height: 309px;">
	<div class="container-fluid pt-25">
      <div class="row">
      <!--div class="col-md-5  toppad  pull-right col-md-offset-3 ">
           <A href="edit.html" >Edit Profile</A>

        <A href="edit.html" >Logout</A>
       <br>
<p class=" text-info">May 05,2014,03:00 pm </p>
      </div-->
        <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 col-xs-offset-0 col-sm-offset-0 col-md-offset-3 col-lg-offset-3 toppad" >
   
   
          <div class="panel panel-danger">
            <div class="panel-heading">
           <h3 class="panel-title   pull-left2"><?=$userdetails->name?></h3> 
           
            </div>
            <div class="panel-body  card-view">
              <div class="row">
                <div class="col-md-3 col-lg-3 " align="center"> <img alt="User Pic" src="<?php  if(isset($userdetails->profile_pic)) { echo base_url()."uploads/".$userdetails->profile_pic; } else { echo 'https://www.bighandi.com/img/profile-demo.png'; } ?>" class="img-circle img-responsive">   <!--A  class=" pull-right2" href="<?=base_url()?>addNew/<?=$userdetails->userId?>" >Edit </A--></div>
                
                <!--<div class="col-xs-10 col-sm-10 hidden-md hidden-lg"> <br>
                  <dl>
                    <dt>DEPARTMENT:</dt>
                    <dd>Administrator</dd>
                    <dt>HIRE DATE</dt>
                    <dd>11/12/2013</dd>
                    <dt>DATE OF BIRTH</dt>
                       <dd>11/12/2013</dd>
                    <dt>GENDER</dt>
                    <dd>Male</dd>
                  </dl>
                </div>-->
                <div class=" col-md-9 col-lg-9 "> 
                  <table class="table table-user-information">
                    <tbody>
                      
                      <tr>
                        <td>Role:</td>
                        <td><?=$userdetails->rolename?></td>
                      </tr>
                      <tr>
                      <td>License Copy:</td>
                        <td><img src="<?=base_url()."uploads/".$userdetails->license_copy?>"/ width="30px" height="30px"><a  class="ml-20 btn317 btn-success btn-anim" href="<?=base_url()."uploads/".$userdetails->license_copy?>"  style=" padding: 1px 4px;" target="_blank">View</a></td>
                      </tr>   
					  <tr>
                      <td>License Expire:</td>
                        <td><?php $yrdata= strtotime($userdetails->license_exp);echo date('d M Y', $yrdata); ?></td>
                      </tr>
                      <tr>   
					  <tr>
                      <td>License Type:</td>
                        <td><?=$userdetails->license_type?></td>
                      </tr>
                      <tr>
                      <td>Police Verification:</td>
                        <td><img src="<?=base_url()."uploads/".$userdetails->police_verification?>"/ width="30px" height="30px"><a  class="ml-20  btn317 btn-success btn-anim" href="<?=base_url()."uploads/".$userdetails->police_verification?>" target="_blank" style=" padding: 1px 4px;">View</a></td>
                      </tr>
                      <td>ESI Number:</td>
                        <td><?=$userdetails->esi_no?></td>
                      </tr>
                      <tr>
                        <td>PF Number:</td>
                        <td><?=$userdetails->pf_no?></td>
                      </tr>
                      <tr>
                        <td>Date of Birth</td>
                        <td><?php $yrdata= strtotime($userdetails->dob);echo date('d M Y', $yrdata); ?></td>
                      </tr>
                      <!--tr>
                      
                        <td>Gender</td>
                        <td>Female</td>
                      </tr-->
                        <tr>
                        <td>Address</td>
                        <td><?=$userdetails->address?></td>
                      </tr>
                      <tr>
                        <td>Email</td>
                        <td><a href="mailto:<?=$userdetails->email?>"><?=$userdetails->email?></a></td>
                      </tr>
                        <td>Mobile Number </td>
                        <td><?=$userdetails->mobile?>
                        </td>
                           
                      </tr>
                     
                    </tbody>
                  </table>
                  
                  <!--a href="#" class="btn btn-primary">My Sales Performance</a>
                  <a href="#" class="btn btn-primary">Team Sales Performance</a-->
                </div>
              </div>
            </div>
               
            
          </div>
        </div>
      </div>
    </div>
    </div>
	