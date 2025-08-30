
<!DOCTYPE html>
<html lang="en">
<?php include 'regist.php';?>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Главная страница</title>
    <link rel="stylesheet" href="style.css">
   
</head>
<body>
   
    <div class="div_center">
      <h1 id="zag">Курсы программирования</h1>
    </div>
    
    <div class="div_center">
        <div class="container">
          <div class="card">
            <div class="image">
              <img src="img/<?php echo $row['Photo']?>" alt="" />
            </div>
            <div id="div_xz">
              <h2> <?php echo "<p>$row[Description]</p>"?></h2>
              <h2><?php echo "<p>Длительность(в неделях): $row[Duration]</p>"?></h2>
              <h2><?php echo "<p>Цена: $row[Cost] р.</p>"?></h2>
            </div>
          </div>
          
          <div class="card">
           <div class="image">
              <img src="img/<?php echo $row2['Photo']?>" alt="" />
            </div>
            <div id="div_xz">
              <h2> <?php echo "<p>$row2[Description]</p>"?></h2>
              <h2><?php echo "<p>Длительность(в неделях): $row2[Duration]</p>"?></h2>
              <h2><?php echo "<p>Цена: $row2[Cost] р.</p>"?></h2>
            </div>
          </div>
          
          <div class="card">
            <div class="image">
              <img src="img/<?php echo $row3['Photo']?>" alt="" />
            </div>
            <div id="div_xz">
              <h2> <?php echo "<p>$row3[Description]</p>"?></h2>
              <h2><?php echo "<p>Длительность(в неделях): $row3[Duration]</p>"?></h2>
              <h2><?php echo "<p>Цена: $row3[Cost] р.</p>"?></h2>
            </div>
          </div>
        </div>
      </div>   
      
      <div class="div_center">
        <input type="submit"  value="Записаться" onclick="location.href='applications.php'" id="btn"/> 
      </div>
    
    
</body>
</html>