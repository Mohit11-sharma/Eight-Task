<?php
session_start();

// maine yaha par function ko sanitize karwa liya
function test_input($data){
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Initialize variables
$nameErr=$emailErr=$contactErr=$idErr=$expErr=$genderErr="";
$name=$mail=$contact=$id=$exp=$gender="";
$output="";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    // maine yaha validation lagaye
    if(empty($_POST["names"])){
        $nameErr="Name is required";
    } else {
        $name=test_input($_POST["names"]);
    }

    if(empty($_POST["mails"])){
        $emailErr="Email is required";
    } else {
        $mail=test_input($_POST["mails"]);
    }

    if(empty($_POST["conts"])){
        $contactErr="Contact is required";
    } else {
        $contact=test_input($_POST["conts"]);
    }

    if(empty($_POST["ids"])){
        $idErr="ID is required";
    } else {
        $id=test_input($_POST["ids"]);
    }

    if(empty($_POST["exps"])){
        $expErr="Experience is required";
    } else {
        $exp=test_input($_POST["exps"]);
    }

    if(empty($_POST["genders"])){
        $genderErr="Gender is required";
    } else {
        $gender=test_input($_POST["genders"]);
    }



    // condetion or output 
    if($exp>=0 && $exp<=2){
        $output="Fresher";
    } elseif($exp>=3 && $exp<=5){
        $output="Junior";
    } elseif($exp>=6 && $exp<=9){
        $output="Senior";
    } elseif($exp>=10){
        $output="Project Manager";
    }

    // Agar koi error hai to yaha se form redirect back ho jaega html form par 
    if($nameErr || $emailErr || $contactErr || $idErr || $expErr || $genderErr){
        $_SESSION['errors'] = [
            'name' => $nameErr,
            'email' => $emailErr,
            'contact' => $contactErr,
            'id' => $idErr,
            'exp' => $expErr,
            'gender' => $genderErr
        ];

        $_SESSION['old_input'] = [
            'name' => $name,
            'email' => $mail,
            'contact' => $contact,
            'id' => $id,
            'exp' => $exp,
            'gender' => $gender
        ];

        //  maine location lagai ki kis page par error jani hai 
        // header ka malab server se browser me message jaega matlaab redirect ho jaega
        header("Location: index.php");
        // yaha par maine exit kiya taki aage ka code execute na ho vahi condetion baar baar cheak ho
        exit();
    } else {
        // yaha database me data ko fetch kar liya
        $con=mysqli_connect('localhost','root','','employee');
        if(!$con){
            die("Database Connection Failed: " . mysqli_connect_error());
        }

        $query="INSERT INTO e_data(name,email,contact,id,experience,gender,output) 
                VALUES('$name','$mail','$contact','$id','$exp','$gender','$output')";
        mysqli_query($con,$query);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Employee Data</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>


<!-- fir yaha par condetion lagai if -->

<?php if(!empty($name) && !empty($mail) && !empty($contact) && !empty($id) && !empty($exp) && !empty($gender))
{
 echo'<body class="container mt-5">

<h2 class="text-center mb-4">Employee Data</h2>
 <table class="table table-bordered table-primary">
  <thead class="table-dark">
    <tr>
      <th>Employee Name</th>
      <th>Email</th>
      <th>Contact No.</th>
      <th>Employee Id</th>
      <th>Experience</th>
      <th>Gender</th>
      <th>Output</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>'.$name.'</td>
      <td>'.$mail.'</td>
      <td>'.$contact.'</td>
      <td>'.$id.'</td>
      <td>'.$exp.'</td>
      <td>'.$gender.'</td>
      <td>'.$output.'</td>
    </tr>
  </tbody>
</table>';
}

?>

</body>
</html>
