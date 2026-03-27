<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gry komputerowe</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <?php
      $server = "localhost";
      $user = "root";
      $password = "";
      $database = "gry";

      $connection = mysqli_connect($server, $user, $password, $database);
    ?>
    <div class="blok-nagl">
        <h1 class="nagl-title">Ranking gier komputerowych</h1>
    </div>
    <div class="blok-lew-sek">
        <h3 class="lew-title">Top 5 gier w tym miesiącu</h3>
        <ul class="lew-list">
            <?php
             $q = mysqli_query($connection,"SELECT nazwa, punkty FROM gry ORDER BY punkty DESC LIMIT 5");
             while ($row = mysqli_fetch_array($q)) {
                echo "<li class='lew-li'>";
                echo "<p class='lew-text'>".$row["nazwa"]."</p>";
                echo "<div class='lew-div'>".$row["punkty"]."</div>";
                echo "</li>";
             }
             ?>
        </ul>
        <h3 class="lew-title">Nasz sklep</h3>
        <a href="https://sklep.gry.pl/" class="lew-link">Tu kupisz gry</a>
        <h3 class="lew-title">Strone wykonał: </h3>
        <p class="lew-text">45263562671</p>
    </div>
    <div class="blok-srod-sek">
        <?php
        $t = mysqli_query($connection,"SELECT zdjecie, nazwa FROM gry");
        while ($row = mysqli_fetch_array($t)) { 

              $img = 0;
              $alt = 0;

              if ($row["zdjecie"] == "zamczysko.jpg"){
                $img = "imgs/zamczysko.jpg";
                $alt = "Zamczysko_cover";
              }
              elseif ($row["zdjecie"] == "WyprawaNaKsiezyc.jpg"){
                $img = "imgs/WyprawaNaKsiezyc.jpg";
                $alt = "WyprawaNaKsiezyc_cover";
              }  
              elseif ($row["zdjecie"] == "Persja.jpg"){
                $img = "imgs/Persja.jpg";
                $alt = "Persja_cover";
             }
               elseif ($row["zdjecie"] == "NieznanyLad.jpg"){
                $img = "imgs/NieznanyLad.jpg";
                $alt = "Nieznany_cover";
             }
               elseif ($row["zdjecie"] == "Mag.jpg"){
                $img = "imgs/Mag.jpg";
                $alt = "Mag_cover";
             }
               elseif ($row["zdjecie"] == "krokodyl.jpg"){
                $img = "imgs/krokodyl.jpg";
                $alt = "Krokodyl_cover";
             }
              elseif ($row["zdjecie"] == "katedra.jpg"){
                $img = "imgs/katedra.jpg";
                $alt = "Katedra_cover";
             }
              elseif ($row["zdjecie"] == "kalipso.jpg"){
                $img = "imgs/kalipso.jpg";
                $alt = "Kalipso_cover";
              }
              elseif ($row["zdjecie"] == "Czarodziejka.jpg"){
                $img = "imgs/Czarodziejka.jpg";
                $alt = "Czarodziejka_cover";
              }
              echo "<div class='gra'>";
              echo "<img src='".$img."' alt='".$alt."' class='srod-img'> ";
              echo "<p class='srod-text'>".$row['nazwa']."</p>";
              echo "</div>";
        }

             

          
          ?>
    </div>
    <div class="blok-praw-sek" >
         <h3 class="praw-title">Dodaj nową grę</h3>
       <form action="" class="praw-form" method="post">
    <label class="praw-label">nazwa</label>
    <input type="text" class="praw-inp" name="nazwa">

    <label class="praw-label">opis</label>
    <input type="text" class="praw-inp" name="opis">

    <label class="praw-label">cena</label>
    <input type="text" class="praw-inp" name="cena">

    <label class="praw-label">zdjecie</label>
    <input type="text" class="praw-inp" name="zdjecie">

    <button type="submit" class="praw-btn">DODAJ</button>
</form>

<?php
if (isset($_POST["nazwa"], $_POST["opis"], $_POST["cena"], $_POST["zdjecie"])) {

    $nazwa = $_POST["nazwa"];
    $opis = $_POST["opis"];
    $cena = $_POST["cena"];
    $zdjecie = $_POST["zdjecie"];

    $k = mysqli_query($connection, "
        INSERT INTO gry (nazwa, opis, cena, zdjecie) 
        VALUES ('$nazwa', '$opis', '$cena', '$zdjecie')
    ");
}
?>
    </div>
    <div class="blok-stopki">
        <form action="" class="stop-form" method="post">
            <input type="text" class="stop-inp" id="stop-id">
            <button class="stop-btn"> Pokaż opis</button>
            <?php
            if (isset($_POST["stop-id"])) {
    $stop = $_POST["stop-id"];

    $m = mysqli_query($connection, "
        SELECT opis FROM gry WHERE id = '$stop'
    ");

    $row = mysqli_fetch_array($m);
    echo $row["opis"];
}
            ?>
        </form>
    </div>
</body>
</html>