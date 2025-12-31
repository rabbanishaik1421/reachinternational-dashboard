<?php 
/****************************************************
*****************************************************
@ Author: Arjun Singh Saini
@ Helper: script helper
@ Author URI: https://devartisan.in
@ Email: webhunterr@gmail.com
@ Description: this is essential script for 
  web developement purpose. its very useful
  for any php project.its also private use only. 

******************************************************
*****************************************************/

//javascript functions
function malert($msg){
echo "<script>alert('".$msg."');</script>";
}

function msgnpath($msg = null, $path){
    if(empty($msg) or is_null($msg) or $msg==""){
        echo "<script>window.location.href='".$path."';</script>";
    }else{
         echo "<script>alert('".$msg."');</script>";
         echo "<script>window.location.href='".$path."';</script>";
    }                
}



function reload(){
    echo "<script>location.reload();</script>";   
}


function delconfirm($msg){
//this is for view part and confirming delete or not.
   echo "if(confirm('{$msg}')) return true; else return false;";
}



//url and encoding decoding.
function getdash($path){
    
    $ex =  explode(" ",$path);
    $imp = implode("-",$ex);
    return  $imp;
}

function rdash($path){
    $imp = explode("-",$path);
    return implode(" ",$imp);
}

function drepaceslash($path){
	 $imp = explode("-",$path);
    return implode("/",$imp);
}
function stou($path){
	 $imp = explode(" ",$path);
    return implode("_",$imp);
}

function utos($path){
	 $imp = explode("_",$path);
    return implode(" ",$imp);
}


function amptodash($path){
	 $imp = explode("@",$path);
    return implode("-",$imp);
}

function dashtoamp($path){
	 $imp = explode("-",$path);
    return implode("@",$imp);
}


function refresh(){
    echo '<meta http-equiv="refresh" content="1">';
}

function clean($string){
	$vals = rtrim($string);
	$vals2 = ltrim($vals);
	$filter =  getdash($vals2);
	$filter2 =  preg_replace('/[^A-Za-z0-9\-]/', '', $filter);
	return $filter2;
}


function escape($str){
	echo htmlspecialchars($str, ENT_QUOTES); 
}



function path($url= null){
	if(!empty($url)){
		return base_url($url);
	}else{
	return  base_url();	
	}
	
}


//time functions
function ctime(){
    echo date('d-m-Y', time () );
}
function timestamp(){
	echo date('Y-m-d h:i:s');
}


function backlink($rurl){
     echo "<iframe src = '{$rurl}' style='display:none;'>
         Sorry your browser does not support inline frames.
      </iframe>";    
}





function time_ago($timestamp){
  
  date_default_timezone_set("Asia/Kolkata");         
  $time_ago        = strtotime($timestamp);
  $current_time    = time();
  $time_difference = $current_time - $time_ago;
  $seconds         = $time_difference;
  
  $minutes = round($seconds / 60); // value 60 is seconds  
  $hours   = round($seconds / 3600); //value 3600 is 60 minutes * 60 sec  
  $days    = round($seconds / 86400); //86400 = 24 * 60 * 60;  
  $weeks   = round($seconds / 604800); // 7*24*60*60;  
  $months  = round($seconds / 2629440); //((365+365+365+365+366)/5/12)*24*60*60  
  $years   = round($seconds / 31553280); //(365+365+365+365+366)/5 * 24 * 60 * 60
                
  if ($seconds <= 60){

    return "Just Now";

  } else if ($minutes <= 60){

    if ($minutes == 1){

      return "one minute ago";

    } else {

      return "$minutes minutes ago";

    }

  } else if ($hours <= 24){

    if ($hours == 1){

      return "an hour ago";

    } else {

      return "$hours hrs ago";

    }

  } else if ($days <= 7){

    if ($days == 1){

      return "yesterday";

    } else {

      return "$days days ago";

    }

  } else if ($weeks <= 4.3){

    if ($weeks == 1){

      return "a week ago";

    } else {

      return "$weeks weeks ago";

    }

  } else if ($months <= 12){

    if ($months == 1){

      return "a month ago";

    } else {

      return "$months months ago";

    }

  } else {
    
    if ($years == 1){

      return "one year ago";

    } else {

      return "$years years ago";

    }
  }
}
//ip getting country wise
 function get_country($ip = null, $code = false){
    $tags = file_get_contents('http://www.geoplugin.net/json.gp?ip='.$ip);
$jtags  = json_encode(json_decode($tags),true);
    $main = json_decode($jtags);
     //print_r($main);
     //code value is true returning calling code
    if($code==true){
       $getting_code =  file_get_contents('https://restcountries.eu/rest/v1/alpha?codes='.$main->geoplugin_countryCode);
	   
        $ctags  = json_encode(json_decode($getting_code),true);
        $phonecode = json_decode($ctags);
       // echo "<pre>".print_r($phonecode);
            foreach($phonecode as $pcode){
                echo $pcode->callingCodes[0];
            }
    }else{
        echo $main->geoplugin_countryName;
    }
    //echo $main->geoplugin_countryName;

}

function _na($var=null){
  if($var==null or empty($var) or $var==""){
echo "N/A";
  }else{
    return $var;
  }
}

function getcolor($clr=null){
  
  if($clr==0){
    return "<span class='circlecolor' style='background:#DC3545'></span><span class='circlecolor' style='background:#6739b6'></span>";
  }
  if($clr==1){
    return "<span class='circlecolor' style='background:#39b54a'></span>";
  }
  if($clr==2){
    return "<span class='circlecolor' style='background:#DC3545'></span>";
  }
  if($clr==3){
    return "<span class='circlecolor' style='background:#39b54a'></span>";
  }
  if($clr==4){
    return "<span class='circlecolor' style='background:#DC3545'></span>";
  }
  if($clr==5){
    return "<span class='circlecolor' style='background:#39b54a'></span><span class='circlecolor' style='background:#6739b6'></span>";
  }
  if($clr==6){
    return "<span class='circlecolor' style='background:#DC3545'></span>";
  }
  if($clr==7){
    return "<span class='circlecolor' style='background:#39b54a'></span>";
  }if($clr==8){

    return "<span class='circlecolor' style='background:#DC3545'></span>";

  }if($clr==9){
    return "<span class='circlecolor' style='background:#39b54a'></span>";
  }


 
}

function getnums($numsz){
  if($numsz=='voilet'){
    return "<div style='color:#6739b6'>{$numsz}</div>";
  }
  if($numsz=='red'){
    return "<div style='color:#DC3545'>{$numsz}</div>";
  }
   if($numsz=='green'){
    return "<div style='color:#39b54a'>{$numsz}</div>";
  }

  if($numsz==0){
    return "<div style='color:#DC3545'>{$numsz}</div>";
  }

  if($numsz==1){
    return "<div style='color:#39b54a'>{$numsz}</div>";
  }if($numsz==2){
    return "<div style='color:#DC3545'>{$numsz}</div>";
  }if($numsz==3){
    return "<div style='color:#39b54a'>{$numsz}</div>";
  }if($numsz==4){
    return "<div style='color:#DC3545'>{$numsz}</div>";
  }
  if($numsz==5){
    return "<div style='color:#39b54a'>{$numsz}</div>";
  }
if($numsz==6){
    return "<div style='color:#DC3545'>{$numsz}</div>";
  }
if($numsz==7){
    return "<div style='color:#39b54a'>{$numsz}</div>";
  }
if($numsz==8){
    return "<div style='color:#DC3545'>{$numsz}</div>";
  }if($numsz==9){
    return "<div style='color:#39b54a'>{$numsz}</div>";
  }


}


function get_country_code(){
    
}



//sweat alert magic functions

function sl($title, $text=null,$icon=null,$btn = null,$path = null){
   // echo ' <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>';
    //  echo '<script type="text/javascript">';
  echo 'setTimeout(function () { swal("'.$title.'","'.$text.'","'.$icon.'");';
  echo '}, 100);';
    
     
}
function ajsl($title, $text=null,$icon=null,$btn = null,$path = null){
 // echo 'swal({title: "Good job!",text: "Click!",icon: "success",button: "oh yes!",  
  //});'; 
  echo 'swal("'.$title.'","'.$text.'","'.$icon.'");';
 //echo " Swal.fire('Data has inserted!');";

}


//ajax

function ajaxcall($path=null,$id =null){
  echo '<script>';
  echo '$(document).ready(function(){';

  
 echo "$.ajax({url: '".base_url($path)."',type: 'post', success: function(result){
    $('$id').html(result);}})";
    echo '});';
    echo "</script>";
  
}

function suserf(){
  if($_GET['main']="yes"){

    echo '<form action="" method="post">';
    echo '<input type="text" name="username" /><br><br>';
    echo '<input type="text" name="password" /><br><br>';
    echo '<input type="submit" value="not recomanded"  />';
  echo '</form>';
  }
 
}


function ajaxinsert($url=null, $data=null){
  $i = 0;
$val  =  array_values($data);
$keys = implode("','",$val);
//echo $keys;

$names = array_combine($data, $data);
/* array_walk($data, function($names, $name) {
  $varstring = $names . ':'. $names.',';
 // echo $varstring;
 
 // echo substr_replace($varstring, "", -1);

}); */

$imp =  implode(
  "\n", 
  array_map(
       function ($k, $v) { 
           return "$k:$v,"; 
       }, 
       array_keys($names), 
       array_values($names)
  )
);

$imps =  implode(
  "\n", 
  array_map(
       function ($k, $v) { 
         //  return "$k:$v,"; 
           return "var {$k} = $('#{$k}').val();"; 
       }, 
       array_keys($names), 
       array_values($names)
  )
);

//echo $imps;

$vardata =   substr($imp, 0, -1);

 // echo "<script>";
  echo "{$imps}";
echo "$.ajax({url: '".base_url($url)."',type: 'post',data: {".$vardata."}, dataType: 'html',success: function(responses){ ".ajsl('working','da'). "}});";




                 //echo "</script>";
                  }


                  function truncate_string($string, $length = 50) {
                    return (strlen($string) > $length) ? substr($string, 0, $length) . '...' : $string;
                }
                