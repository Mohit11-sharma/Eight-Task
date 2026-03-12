<?php
  $con=mysqli_connect('localhost','root','','employee');
  $sql="SELECT*FROM e_data";
  $result=mysqli_query($con,$sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>employee data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-10">
    <h2 class="heading mb-5">Employee Details</h2>
    <table class="table table-striped">
        <thead class="table-black">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Contact no.</th>
                <th>ID</th>
                <th>Experience</th>
                <th>Gender</th>
                <th>Output</th>
            </tr>
        </thead>
        <tbody>
            <?php
               while($row=mysqli_fetch_assoc($result)){
                 echo"<tr>
                 <td>".$row['name']."</td>
                 <td>".$row['email']."</td>
                 <td>".$row['contact']."</td>
                 <td>".$row['id']."</td>
                 <td>".$row['experience']."</td>
                 <td>".$row['gender']."</td>
                 <td>".$row['output']."</td>
                 </tr>";
               }
            ?>
        </tbody>

    </table>
    
</body>
</html>
<style>
.heading{
    text-align: center;
    margin-top: 20px;
}
</style>