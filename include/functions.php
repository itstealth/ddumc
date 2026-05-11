<?php
function ShowName($table, $column, $id)
{
  $obj = new lib;
  $query = mysqli_fetch_object(mysqli_query($obj->con(), "SELECT $column as c FROM $table WHERE `id`='$id' "));
  return $query->c;
}

function lastId($table)
{
  $obj = new lib;
  return mysqli_fetch_object(mysqli_query($obj->con(), "SELECT id from $table order by id desc limit 1"))->id;
}


function ShowColumnName($table, $findcolumn, $matchcolumn, $value)
{
  $obj = new lib;
  $query = mysqli_fetch_object(mysqli_query($obj->con(), "SELECT $findcolumn as f from $table where $matchcolumn='$value' "));
  return $query->f;
}

/************End Products********************* */
define("MAX_SIZE", "20");

function getExtension($str)
{
  $i = strrpos($str, ".");
  if (!$i) {
    return "";
  }
  $l = strlen($str) - $i;
  $ext = substr($str, $i + 1, $l);
  return $ext;
}


function ShowUrl($table, $column, $id)
{
  $obj = new lib;
  $query = mysqli_fetch_object(mysqli_query($obj->con(), "SELECT $column as c from $table where id='$id' "))->c;
  return $query;
}

//--------------------------------valid user login----------------------//
function Phd_login()
{
  $obj = new lib;
  if (isset($_POST['phdlogin'])) {

    $email = htmlspecialchars($_POST['email'], ENT_QUOTES);
    // date('d-m-Y', strtotime($var));
    $password = md5($_POST['date']);
    $valid_user = mysqli_query($obj->con(), "SELECT * FROM `phd_registration` WHERE `email`='$email' and `password`='$password' and `status`='1' ");
    $captcha = htmlspecialchars($_POST['captcha'], ENT_QUOTES);

    if ($captcha == $_SESSION['var_code']) {
      if (mysqli_num_rows($valid_user) == '1') {
        $user_row = mysqli_fetch_object($valid_user);
        $_SESSION['phd_user'] = $user_row->name;
        $_SESSION['phd_user_id'] = $user_row->id;
        echo '<script type="text/javascript">window.location.href="phd-user";</script>';
      } else {
        $url = "phdlogin?failed";
        echo '<script type="text/javascript">window.location.href="' . $url . '";</script>';
      }
    } else {
      echo "<script>alert('Invalid Captcha Try again...')</script>";
    }
  }
}


//--------------------------- Unlink Image ----------------------------//
function UnlinkImage($folder, $column, $table, $id)
{
  $obj = new lib;
  $sel_query = mysqli_fetch_object(mysqli_query($obj->con(), "SELECT $column as col from $table where id='$id' "));
  $img = $sel_query->col;
  unlink("img/$folder/$img");
}


function imageUpload($image, $cnt, $folder)
{
  $_FILES['image1'] = $image;
  //This function reads the extension of the file. It is used to determine if the file  is an image by checking the extension.
  //get the original name of the file from the clients machine
  $filename = stripslashes($_FILES['image1']['name']);
  //get the extension of the file in a lower case format
  $extension = getExtension($filename);
  $extension = strtolower($extension);
  if (($extension != "jpg") && ($extension != "jpeg") && ($extension != "png") && ($extension != "mp4") && ($extension != "csv") && ($extension != "doc") && ($extension != "docx") && ($extension != "docx") && ($extension != "txt")) {
    //print error successMsg
    //echo "<span class='successMsg'>File Not Uploaded</span>";
    $errors = 1;
  } else {
    $size = filesize($_FILES['image1']['tmp_name']);
    //compare the size with the maxim size we defined and print error if bigger
    if ($size > MAX_SIZE * 1024 * 10) {
      //echo "<span class='successMsg'>File is big in size</span>";
      $errors = 2;
    }

    //we will give an unique name, for example the time in unix time format
    $image_name = time() . $cnt . '.' . $extension;
    //the new name will be containing the full path where will be stored (images folder)
    $newname = "img/" . $folder . "/" . $image_name;
    $copied = copy($_FILES['image1']['tmp_name'], $newname);
    if (!$copied) {
      //echo "<span class='message'>File not Copied</span>";
      $errors = 3;
    }
  }
  return @$image_name;
}

function imageUpload2($image, $cnt, $folder)
{
  $_FILES['image1'] = $image;
  //This function reads the extension of the file. It is used to determine if the file  is an image by checking the extension.
  //get the original name of the file from the clients machine
  $filename = stripslashes($_FILES['image1']['name']);
  //get the extension of the file in a lower case format
  $extension = getExtension($filename);
  $extension = strtolower($extension);
  if ($extension != "pdf") {
    //print error successMsg
    //echo "<span class='successMsg'>File Not Uploaded</span>";
    return $errors = 1;
  } else {
    $size = filesize($_FILES['image1']['tmp_name']);
    //compare the size with the maxim size we defined and print error if bigger
    if ($size > MAX_SIZE * 1024 * 10) {
      //echo "<span class='successMsg'>File is big in size</span>";
      $errors = 2;
    }

    //we will give an unique name, for example the time in unix time format
    $image_name = time() . $cnt . '.' . $extension;
    //the new name will be containing the full path where will be stored (images folder)
    $newname = "img/" . $folder . "/" . $image_name;
    $copied = copy($_FILES['image1']['tmp_name'], $newname);
    if (!$copied) {
      //echo "<span class='message'>File not Copied</span>";
      $errors = 3;
    }
    return @$image_name;
  }
}

function AdmissionApply()
{
  $obj = new lib;
  if (isset($_POST['admission_btn'])) {
    $subject = htmlspecialchars($_POST['subject'], ENT_QUOTES);
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES);
    $mobile = htmlspecialchars($_POST['mobile'], ENT_QUOTES);
    $email = htmlspecialchars($_POST['email'], ENT_QUOTES);
    $country = htmlspecialchars($_POST['country'], ENT_QUOTES);
    $state = htmlspecialchars($_POST['state'], ENT_QUOTES);
    $city = htmlspecialchars($_POST['city'], ENT_QUOTES);
    $location = htmlspecialchars($_POST['location'], ENT_QUOTES);
    $query = htmlspecialchars($_POST['query'], ENT_QUOTES);
    $program = htmlspecialchars($_POST['program'], ENT_QUOTES);
    $course = htmlspecialchars($_POST['course'], ENT_QUOTES);
    $captcha = htmlspecialchars($_POST['captcha'], ENT_QUOTES);

    if ($captcha == $_SESSION['var_code']) {
      $sql =  mysqli_num_rows(mysqli_query($obj->con(), "SELECT `email` FROM `admission` WHERE `email`='$email'"));
      if ($sql == 0) {
        $qry = mysqli_query($obj->con(), "INSERT INTO `admission`(`name`, `mobile`, `email`, `country`, `state`, `city`, `location`, `query`, `program`, `course`, `pdate`) VALUES ('$name', '$mobile', '$email', '$country', '$state', '$city', '$location', '$query', '$program', '$course', NOW())");
        if ($qry) {
          echo '<script>window.location.href="admission?success=true"</script>';
        }
      } else {
        echo "<script>alert('Email Already Exist...')</script>";
      }
    } else {
      echo "<script>alert('Invalid Captcha Try again...')</script>";
    }
  }
}



function phd_ragistration()
{
  $obj = new lib;
  if (isset($_POST['examination'])) {
    $subject = htmlspecialchars($_POST['subject'], ENT_QUOTES);
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES);
    $father_name = htmlspecialchars($_POST['father_name'], ENT_QUOTES);
    $mother_name = htmlspecialchars($_POST['mother_name'], ENT_QUOTES);
    $dob = htmlspecialchars($_POST['dob'], ENT_QUOTES);
    $gender = htmlspecialchars($_POST['gender'], ENT_QUOTES);
    $place_b = htmlspecialchars($_POST['place_b'], ENT_QUOTES);
    $category = htmlspecialchars($_POST['category'], ENT_QUOTES);
    $marital = htmlspecialchars($_POST['marital'], ENT_QUOTES);
    $physically_challenged = htmlspecialchars($_POST['physically_challenged'], ENT_QUOTES);
    $aadhar_number = htmlspecialchars($_POST['aadhar_number'], ENT_QUOTES);
    $nationality = htmlspecialchars($_POST['nationality'], ENT_QUOTES);
    $exam_qualified = htmlspecialchars($_POST['exam_qualified'], ENT_QUOTES);
    $exam_center = htmlspecialchars($_POST['exam_center'], ENT_QUOTES);
    $address = htmlspecialchars($_POST['address'], ENT_QUOTES);
    $city = htmlspecialchars($_POST['city'], ENT_QUOTES);
    $state = htmlspecialchars(str_replace(".", " ", "$_POST[state]"), ENT_QUOTES);
    $mobile = htmlspecialchars($_POST['mobile'], ENT_QUOTES);
    $email = htmlspecialchars($_POST['email'], ENT_QUOTES);
    $check_address = htmlspecialchars($_POST['check_address'], ENT_QUOTES);
    if ($check_address == 'yes') {
      $address2 = $address;
      $city2 = $city;
      $state2 = $state;
      $mobile2 = $mobile;
      $email2 = $email;
    } else {
      $address2 = htmlspecialchars($_POST['address2'], ENT_QUOTES);
      $city2 = htmlspecialchars($_POST['city2'], ENT_QUOTES);
      $state2 = htmlspecialchars($_POST['state2'], ENT_QUOTES);
      $mobile2 = htmlspecialchars($_POST['mobile2'], ENT_QUOTES);
      $email2 = htmlspecialchars($_POST['email2'], ENT_QUOTES);
    }

    $employment_status = htmlspecialchars($_POST['employment_status'], ENT_QUOTES);
    if ($employment_status == 'Employed') {
      $organisation = htmlspecialchars($_POST['organisation'], ENT_QUOTES);
      $designation = htmlspecialchars($_POST['designation'], ENT_QUOTES);
      $date_of_organi = htmlspecialchars($_POST['date_of_organi'], ENT_QUOTES);
    } else {
      $organisation = '';
      $designation = '';
      $date_of_organi = '';
    }
    $place = htmlspecialchars($_POST['place'], ENT_QUOTES);
    $cdate = htmlspecialchars($_POST['cdate'], ENT_QUOTES);
    $password = md5($dob);
    $photo = imageUpload($_FILES['photo'], '1', 'student_data');
    $signature = imageUpload($_FILES['signature'], '2', 'student_data');
    $captcha = htmlspecialchars($_POST['captcha'], ENT_QUOTES);

    if ($captcha == $_SESSION['var_code']) {
      $sql =  mysqli_num_rows(mysqli_query($obj->con(), "SELECT `email` FROM `phd_registration` WHERE `email`='$email'"));
      if ($sql == 0) {
        $qry = mysqli_query($obj->con(), "INSERT INTO `phd_registration` (`subject`, `name`, `father_name`, `mother_name`, `dob`, `gender`, `place_b`, `category`, `marital`, `physically_challenged`, `aadhar_number`, `nationality`, `exam_qualified`, `exam_center`, `address`, `city`, `state`, `mobile`, `email`, `check_address`, `address2`, `city2`, `state2`, `mobile2`, `email2`, `employment_status`, `organisation`, `designation`, `date_of_organi`, `place`, `cdate`, `photo`, `signature`, `password`, `status`, `date`) VALUES ('$subject', '$name', '$father_name', '$mother_name', '$dob', '$gender', '$place_b', '$category', '$marital', '$physically_challenged', '$aadhar_number', '$nationality', '$exam_qualified', '$exam_center', '$address', '$city', '$state', '$mobile', '$email', '$check_address', '$address2', '$city2', '$state2', '$mobile2', '$email2', '$employment_status', '$organisation', '$designation', '$date_of_organi', '$place', '$cdate', '$photo', '$signature', '$password', '1', NOW())");

        $q = mysqli_query($obj->con(), "SELECT `id` FROM `phd_registration` ORDER BY `id` DESC limit 1");
        $r = mysqli_fetch_object($q);

        // Checks if user sent an empty form
        if (!empty(array_filter($_POST['exam_passed'])) || $_POST['exam_passed'] !== "") {

          // Loop through each file in files[] array
          foreach ($_POST['exam_passed'] as $key => $value) {
            $exam_passed = htmlspecialchars($_POST['exam_passed'][$key], ENT_QUOTES);
            $branch_sub = htmlspecialchars($_POST['branch_sub'][$key], ENT_QUOTES);
            $board = htmlspecialchars($_POST['board'][$key], ENT_QUOTES);
            $month_year = htmlspecialchars($_POST['month_year'][$key], ENT_QUOTES);
            $division = htmlspecialchars($_POST['division'][$key], ENT_QUOTES);
            $marks = htmlspecialchars($_POST['marks'][$key], ENT_QUOTES);
            $grade = htmlspecialchars($_POST['grade'][$key], ENT_QUOTES);
            echo "INSERT INTO `phd_registration_detail` (`student_id`, `exam_passed`, `branch_sub`, `board`, `month_year`, `division`, `marks`, `grade`, `date`) VALUES ('$r->id', '$exam_passed', '$branch_sub',  '$board', '$month_year','$division', '$marks', '$grade',NOW())";
            $query = mysqli_query($obj->con(), "INSERT INTO `phd_registration_detail` (`student_id`, `exam_passed`, `branch_sub`, `board`, `month_year`, `division`, `marks`, `grade`, `date`) VALUES ('$r->id', '$exam_passed', '$branch_sub',  '$board', '$month_year','$division', '$marks', '$grade',NOW())");
            if ($query) {
              echo "<script>alert('Data Submitted')</script>";

              $valid_user = mysqli_query($obj->con(), "SELECT * FROM `phd_registration` WHERE `email`='$email' and `password`='$password' and `status`='1' ");

              if (mysqli_num_rows($valid_user) == '1') {
                $user_row = mysqli_fetch_object($valid_user);
                $_SESSION['phd_user'] = $user_row->name;
                $_SESSION['phd_user_id'] = $user_row->id;
                echo '<script type="text/javascript">window.location.href="phd-preview";</script>';
              }
            }
          }
        }
      } else {
        echo "<script>alert('Already Exixt...')</script>";
        echo '<script>window.location.href="phd-registration"</script>';
      }
    } else {
      echo "<script>alert('Invalid Captcha Try again...')</script>";
    }
  }
}



function update_phd_exam($id)
{
  $obj = new lib;
  if (isset($_POST['update_exam'])) {
    $subject = htmlspecialchars($_POST['subject'], ENT_QUOTES);
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES);
    $father_name = htmlspecialchars($_POST['father_name'], ENT_QUOTES);
    $mother_name = htmlspecialchars($_POST['mother_name'], ENT_QUOTES);
    $dob = htmlspecialchars($_POST['dob'], ENT_QUOTES);
    $gender = htmlspecialchars($_POST['gender'], ENT_QUOTES);
    $place_b = htmlspecialchars($_POST['place_b'], ENT_QUOTES);
    $category = htmlspecialchars($_POST['category'], ENT_QUOTES);
    $marital = htmlspecialchars($_POST['marital'], ENT_QUOTES);
    $physically_challenged = htmlspecialchars($_POST['physically_challenged'], ENT_QUOTES);
    $aadhar_number = htmlspecialchars($_POST['aadhar_number'], ENT_QUOTES);
    $nationality = htmlspecialchars($_POST['nationality'], ENT_QUOTES);
    $exam_qualified = htmlspecialchars($_POST['exam_qualified'], ENT_QUOTES);
    $exam_center = htmlspecialchars($_POST['exam_center'], ENT_QUOTES);
    $address = htmlspecialchars($_POST['address'], ENT_QUOTES);
    $city = htmlspecialchars($_POST['city'], ENT_QUOTES);
    $state = htmlspecialchars(str_replace(".", " ", "$_POST[state]"), ENT_QUOTES);
    $mobile = htmlspecialchars($_POST['mobile'], ENT_QUOTES);
    $email = htmlspecialchars($_POST['email'], ENT_QUOTES);
    $check_address = htmlspecialchars($_POST['check_address'], ENT_QUOTES);
    if ($check_address == 'yes') {
      $address2 = $address;
      $city2 = $city;
      $state2 = $state;
      $mobile2 = $mobile;
      $email2 = $email;
    } else {
      $address2 = htmlspecialchars($_POST['address2'], ENT_QUOTES);
      $city2 = htmlspecialchars($_POST['city2'], ENT_QUOTES);
      $state2 = htmlspecialchars($_POST['state2'], ENT_QUOTES);
      $mobile2 = htmlspecialchars($_POST['mobile2'], ENT_QUOTES);
      $email2 = htmlspecialchars($_POST['email2'], ENT_QUOTES);
    }
    $employment_status = htmlspecialchars($_POST['employment_status'], ENT_QUOTES);
    if ($employment_status == 'Employed') {
      $organisation = htmlspecialchars($_POST['organisation'], ENT_QUOTES);
      $designation = htmlspecialchars($_POST['designation'], ENT_QUOTES);
      $date_of_organi = htmlspecialchars($_POST['date_of_organi'], ENT_QUOTES);
    } else {
      $organisation = '';
      $designation = '';
      $date_of_organi = '';
    }
    $place = htmlspecialchars($_POST['place'], ENT_QUOTES);
    $cdate = htmlspecialchars($_POST['cdate'], ENT_QUOTES);

    $photo = imageUpload($_FILES['photo'], '1', 'student_data');
    $signature = imageUpload($_FILES['signature'], '2', 'student_data');

    if ($photo) {
      UnlinkImage("student_data", "photo", "phd_registration", $id);
      $img = ", photo='$photo'";
    } else {
      $img = '';
    }

    if ($signature) {
      UnlinkImage("student_data", "signature", "phd_registration", $id);
      $img1 = ", signature='$signature'";
    } else {
      $img1 = '';
    }
    $password = md5($dob);
    $captcha = htmlspecialchars($_POST['captcha'], ENT_QUOTES);

    if ($captcha == $_SESSION['var_code']) {
      if (!empty($name)) {
        $qry = mysqli_query($obj->con(), "UPDATE `phd_registration` SET `subject`='$subject',`name`='$name',`father_name`='$father_name',`mother_name`='$mother_name',`dob`='$dob',`gender`='$gender',`place_b`='$place_b',`category`='$category',`marital`='$marital',`physically_challenged`='$physically_challenged',`aadhar_number`='$aadhar_number',`nationality`='$nationality',`exam_qualified`='$exam_qualified',`exam_center`='$exam_center',`address`='$address',`city`='$city',`state`='$state',`mobile`='$mobile',`email`='$email',`check_address`='$check_address',`address2`='$address2',`city2`='$city2',`state2`='$state2',`mobile2`='$mobile2',`email2`='$email2',`employment_status`='$employment_status',`organisation`='$organisation',`designation`='$designation',`date_of_organi`='$date_of_organi',`place`='$place', `password`='$password', `cdate`='$cdate' $img $img1  WHERE `id` = '$id'");

        // Checks if user sent an empty form

        $q = mysqli_query($obj->con(), "SELECT * FROM `phd_registration_detail` WHERE `student_id`='$id' ORDER BY `id` LIMIT 1");
        $r = mysqli_fetch_object($q);
        $i = $r->id;
        foreach ($_POST['exam_passed'] as $key => $value) {
          $cn = $i++;
          $exam_passed = htmlspecialchars($_POST['exam_passed'][$key], ENT_QUOTES);
          $branch_sub = htmlspecialchars($_POST['branch_sub'][$key], ENT_QUOTES);
          $board = htmlspecialchars($_POST['board'][$key], ENT_QUOTES);
          $month_year = htmlspecialchars($_POST['month_year'][$key], ENT_QUOTES);
          $division = htmlspecialchars($_POST['division'][$key], ENT_QUOTES);
          $marks = htmlspecialchars($_POST['marks'][$key], ENT_QUOTES);
          $grade = htmlspecialchars($_POST['grade'][$key], ENT_QUOTES);
          // echo "UPDATE `phd_registration_detail` SET `exam_passed`='$exam_passed', `branch_sub`='$branch_sub', `board`='$board', `month_year`='$month_year', `division`='$division', `marks`='$marks', `grade`='$grade' WHERE `id` = '$cn'";
          $query = mysqli_query($obj->con(), "UPDATE `phd_registration_detail` SET `exam_passed`='$exam_passed', `branch_sub`='$branch_sub', `board`='$board', `month_year`='$month_year', `division`='$division', `marks`='$marks', `grade`='$grade' WHERE `id` = '$cn'");
          if ($query) {

            echo '<script>window.location.href="phd-preview"</script>';
          }
        }
      }
    } else {
      echo "<script>alert('Invalid Captcha Try again...')</script>";
    }
  }
}






function PhdPassword()
{
  $obj = new lib;
  if (isset($_POST['reset'])) {

    $email = htmlspecialchars($_POST['email'], ENT_QUOTES);
    $name = mysqli_fetch_object(mysqli_query($obj->con(), "SELECT name FROM phd_registration where email='$email' order by id desc "))->name;
    if ($name) {
      $password = rand('00000', '99999');
      $p = md5($password);
      $to = $email;

      $subject = "IIMT University | Reset Password";

      $msg = "Dear $name your IIMT University New password is-";
      $msg .= "<br><br><center><strong>$password</strong></center> ";

      $headers  = 'MIME-Version: 1.0' . "\r\n";
      $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
      $headers .= 'From:  info@iimtu.edu.in' . "\r\n";

      $retval = mail($to, $subject, $msg, $headers);
      $db_qry = mysqli_query($obj->con(), "UPDATE phd_registration set password='$p' where email='$email'  ");

      if ($db_qry) {

        $url = "login?reset=success";
        echo '<script type="text/javascript">window.location.href="' . $url . '";</script>';
      }
    } else {
      echo '<script>alert("Wrong Email Id");</script>';
    }
  }
}



function contects()
{
  $obj = new lib;
  if (isset($_POST['contect_submit'])) {
    $subjects = htmlspecialchars($_POST['subject'], ENT_QUOTES);
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES);
    $email = htmlspecialchars($_POST['email'], ENT_QUOTES);
    $mobile = htmlspecialchars($_POST['phone'], ENT_QUOTES);
    $address = htmlspecialchars($_POST['address'], ENT_QUOTES);
    $message = htmlspecialchars($_POST['message'], ENT_QUOTES);
    $captcha = htmlspecialchars($_POST['captcha'], ENT_QUOTES);

    if ($captcha == $_SESSION['var_code']) {
      if (!empty($name)) {
        $qry = mysqli_query($obj->con(), "INSERT INTO `contact` (`name`, `email`, `mobile`, `subject`, `address`, `message`, `date`) VALUES ('$name', '$email', '$mobile', '$subjects', '$address', '$message',  NOW())");
        if ($qry) {

          $subject = "IIMT University | Contact Us";

          $msg = "Name: $name <br> Email: $email <br> Mobile: $mobile <br> Subject: $subjects <br> Address: $address <br> Message: $message";
          $headers  = 'MIME-Version: 1.0' . "\r\n";
          $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
          $headers .= 'From:  no-reply@iimtu.edu.in' . "\r\n";
          $to = 'mail@iimtu.com';
          $retval = mail($to, $subject, $msg, $headers);
          // echo "<script>alert('Data Submitted')</script>";
          // echo '<script>window.location.href="contact"</script>';
          echo '<div class="btn btn-success">Contact Data Submitted...</div>';
        }
      }
    } else {
      echo "<script>alert('Invalid Captcha Try again...')</script>";
    }
  }
}


function add_career()
{
  $obj = new lib;
  if (isset($_POST['career'])) {
    $fname = htmlspecialchars($_POST['fname'], ENT_QUOTES);
    $lname = htmlspecialchars($_POST['lname'], ENT_QUOTES);
    $dob = htmlspecialchars($_POST['dob'], ENT_QUOTES);
    $gender = htmlspecialchars($_POST['gender'], ENT_QUOTES);
    $marital = htmlspecialchars($_POST['marital'], ENT_QUOTES);
    $father_husband = htmlspecialchars($_POST['father_husband'], ENT_QUOTES);
    $year = htmlspecialchars($_POST['year'], ENT_QUOTES);
    $month = htmlspecialchars($_POST['month'], ENT_QUOTES);
    $qualificaiton_d = htmlspecialchars($_POST['qualificaiton_d'], ENT_QUOTES);
    $skills = htmlspecialchars($_POST['skills'], ENT_QUOTES);
    $r_address = htmlspecialchars($_POST['r_address'], ENT_QUOTES);
    $state = htmlspecialchars($_POST['state'], ENT_QUOTES);
    $city = htmlspecialchars($_POST['city'], ENT_QUOTES);
    $tel_no = htmlspecialchars($_POST['tel_no'], ENT_QUOTES);
    $mobile = htmlspecialchars($_POST['mobile'], ENT_QUOTES);
    $email = htmlspecialchars($_POST['email'], ENT_QUOTES);
    $organization = htmlspecialchars($_POST['organization'], ENT_QUOTES);
    $c_industry = htmlspecialchars($_POST['c_industry'], ENT_QUOTES);
    $area_functional = htmlspecialchars($_POST['area_functional'], ENT_QUOTES);
    $location = htmlspecialchars($_POST['location'], ENT_QUOTES);
    $area_interest = htmlspecialchars($_POST['area_interest'], ENT_QUOTES);
    $apply = htmlspecialchars($_POST['apply'], ENT_QUOTES);


    $document = imageUpload2($_FILES['docum'], '1', 'career');
    if ($document == 1) {
      echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
      <strong>File Error!</strong> Please Upload pdf format only.
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
    } else {
      if (!empty($fname)) {
        $qry = mysqli_query($obj->con(), "INSERT INTO `career_detail` (`first_name`, `lname`, `dob`, `gender`, `marital`, `father_husband`, `ex_year`, `ex_month`, `qualificaiton_d`, `skills`, `document`, `r_address`, `state`, `city`, `tel_no`, `mobile`, `email`, `organization`, `c_industry`, `area_functional`, `location`, `area_interest`, `apply`, `m_date`) VALUES ('$fname', '$lname', '$dob', '$gender', '$marital', '$father_husband', '$year', '$month', '$qualificaiton_d', '$skills', '$document', '$r_address', '$state', '$city', '$tel_no', '$mobile', '$email', '$organization', '$c_industry', '$area_functional', '$location', '$area_interest', '$apply', NOW())");
        if ($qry) {
          echo "<script>alert('Data Submitted')</script>";
          // echo '<script>window.location.href="index"</script>';
        }
      }
    }
  }
}


function studentgrievance()
{
  $obj = new lib;
  if (isset($_POST['btn_grieavence'])) {
    $fname = htmlspecialchars($_POST['fname'], ENT_QUOTES);
    $lname = htmlspecialchars($_POST['lname'], ENT_QUOTES);
    $fathername = htmlspecialchars($_POST['f_name'], ENT_QUOTES);
    $roll_no = htmlspecialchars($_POST['roll'], ENT_QUOTES);
    $enroll_no = htmlspecialchars($_POST['enroll'], ENT_QUOTES);
    $adhaar = htmlspecialchars($_POST['adhaar'], ENT_QUOTES);
    $email = htmlspecialchars($_POST['email'], ENT_QUOTES);
    $phone = htmlspecialchars($_POST['phone'], ENT_QUOTES);
    $course = htmlspecialchars($_POST['course'], ENT_QUOTES);
    $semester = htmlspecialchars($_POST['semester'], ENT_QUOTES);
    $subject = htmlspecialchars($_POST['sub'], ENT_QUOTES);
    $description = htmlspecialchars($_POST['description'], ENT_QUOTES);
    $captcha = htmlspecialchars($_POST['captcha'], ENT_QUOTES);
    $file = imageUpload($_FILES['files'], '1', 'grievance');
    if ($captcha == $_SESSION['student_captcha']) {
      if (!empty($fname)) {
        $qry = mysqli_query($obj->con(), "INSERT INTO student_grievance(fname,lname,father_name,roll_no,enroll_no,adhaar,email,phone,course,semester,p_subject,p_description,files,m_date) VALUES('$fname','$lname','$fathername','$roll_no','$enroll_no','$adhaar','$email','$phone','$course','$semester','$subject','$description','$file',NOW())");
      }
      if ($qry) {
        $url = "student-grievance?save=true";
        echo '<script type="text/javascript">window.location.href="' . $url . '";</script>';
      }
    } else {
      $url = "student-grievance?captcha=false";
      echo '<script type="text/javascript">window.location.href="' . $url . '";</script>';
    }
  }
}



function facultygrievance()
{
  $obj = new lib;
  if (isset($_POST['btn_faculty'])) {
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES);
    $adhaar = htmlspecialchars($_POST['adhaar'], ENT_QUOTES);
    $email = htmlspecialchars($_POST['email'], ENT_QUOTES);
    $phone = htmlspecialchars($_POST['phone'], ENT_QUOTES);
    $subject = htmlspecialchars($_POST['sub'], ENT_QUOTES);
    $stakeholder = htmlspecialchars($_POST['stake'], ENT_QUOTES);
    $description = htmlspecialchars($_POST['description'], ENT_QUOTES);
    $captcha = htmlspecialchars($_POST['captcha'], ENT_QUOTES);
    if ($captcha == $_SESSION['student_captcha']) {
      if (!empty($name)) {
        $qry = mysqli_query($obj->con(), "INSERT INTO faculty_grievance(name,adhaar,email,phone,stakeholder,p_subject,p_description) VALUES('$name','$adhaar','$email','$phone','$stakeholder','$subject','$description')");
      }
      if ($qry) {
        $url = "faculty-grievance?save=true";
        echo '<script type="text/javascript">window.location.href="' . $url . '";</script>';
      }
    } else {
      $url = "faculty-grievance?captcha=false";
      echo '<script type="text/javascript">window.location.href="' . $url . '";</script>';
    }
  }
}


function FeePayment()
{
  $obj = new lib;
  if (isset($_POST['btn_payment'])) {
    $fee_type = htmlspecialchars($_POST['fee_type'], ENT_QUOTES);
    $registration_no = htmlspecialchars($_POST['registration_no'], ENT_QUOTES);
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES);
    $email = htmlspecialchars($_POST['email'], ENT_QUOTES);
    $phone = htmlspecialchars($_POST['phone'], ENT_QUOTES);
    $college = htmlspecialchars($_POST['college'], ENT_QUOTES);
    $course = htmlspecialchars($_POST['course'], ENT_QUOTES);
    $amount = htmlspecialchars($_POST['amount'], ENT_QUOTES);
    $captcha = htmlspecialchars($_POST['captcha'], ENT_QUOTES);
    if ($captcha == $_SESSION['student_captcha']) {
      if (!empty($name)) {
        $qry = mysqli_query($obj->con(), "INSERT INTO `fee_payment`(`fee_type`, `registration_no`, `name`, `email`, `phone`, `college`, `course`, `amount`, `m_date`) VALUES ('$fee_type', '$registration_no', '$name', '$email', '$phone', '$college', '$course', '$amount', NOW())");
      }
      if ($qry) {
        $url = "pay/index.php?payment=" . lastId('fee_payment');
        echo '<script type="text/javascript">window.location.href="' . $url . '";</script>';
      }
    } else {
      $url = "fee-payment?captcha=false";
      echo '<script type="text/javascript">window.location.href="' . $url . '";</script>';
    }
  }
}


function npf_register()
{
  $obj = new lib;
  if (isset($_POST['btn_npf'])) {
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES);
    $email = htmlspecialchars($_POST['email'], ENT_QUOTES);
    $title = htmlspecialchars($_POST['title'], ENT_QUOTES);
    $phone = htmlspecialchars($_POST['phone'], ENT_QUOTES);
    $state = htmlspecialchars($_POST['state'], ENT_QUOTES);
    $city = htmlspecialchars($_POST['city'], ENT_QUOTES);
    $program = htmlspecialchars($_POST['program'], ENT_QUOTES);
    $course = htmlspecialchars($_POST['course'], ENT_QUOTES);
    $captcha = htmlspecialchars($_POST['captcha'], ENT_QUOTES);
    if ($captcha == $_SESSION['student_captcha']) {
      if (!empty($name)) {
        $qry = mysqli_query($obj->con(), "INSERT INTO `npf`(`name`, `email`, `title`, `phone`, `state`, `city`, `program`, `course`, `m_date`) VALUES ('$name', '$email', '$title', '$phone', '$state', '$city', '$program', '$course',NOW())");
      }
      if ($qry) {
        echo '<script type="text/javascript">alert("Data Submited Successfully...")</script>';
      }
    } else {
      echo '<script type="text/javascript">alert("Captcha Failed...")</script>';
    }
  }
}


function MDPApply()
{
  $obj = new lib;
  if (isset($_POST['mdp_apply'])) {
    date_default_timezone_set('Asia/Kolkata');
    $d = date('Y-m-d');
    $name = htmlspecialchars($_POST['name'], ENT_QUOTES);
    $program = htmlspecialchars($_POST['program'], ENT_QUOTES);
    $email = htmlspecialchars($_POST['email'], ENT_QUOTES);
    $mobile = htmlspecialchars($_POST['mobile'], ENT_QUOTES);
    $state = htmlspecialchars($_POST['state'], ENT_QUOTES);
    $city = htmlspecialchars($_POST['city'], ENT_QUOTES);
    $address = htmlspecialchars($_POST['address'], ENT_QUOTES);
    $captcha = htmlspecialchars($_POST['captcha'], ENT_QUOTES);
    if ($captcha == $_SESSION['var_code']) {
      if (!empty($name)) {
        $qry = mysqli_query($obj->con(), "INSERT INTO `mdp_apply`(`program`, `name`, `email`, `mobile`, `city`, `state`, `address`, `m_date`) VALUES ('$program', '$name', '$email', '$mobile', '$city', '$state', '$address', '$d')");
      }
      if ($qry) {
        echo '<div class="alert alert-success" role="alert">MDP Apply Successfully...</div>';
      }
    } else {
      echo '<div class="alert alert-danger" role="alert">Captcha Failed...</div>';
    }
  }
}
