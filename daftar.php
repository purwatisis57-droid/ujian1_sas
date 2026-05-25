<?php 
include 'koneksi.php';

if(isset($_POST['submit'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "INSERT INTO tb_users (username, email, password) VALUES ('$username', '$email', '$password')";
    $eksekusi = mysqli_query($conn, $query);

  
}
?>

<form action="daftar.php" method="POST">
  <label for="username">username:</label>
    <input type="text" name="username" placeholder="username" required><br><br>
    <label for="email">Email:</label>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <label for="password">Password:</label>
    <input type="password" name="password"  placeholder="Password" required><br>
    <button type="submit" name="submit">Daftar</button>
</form>