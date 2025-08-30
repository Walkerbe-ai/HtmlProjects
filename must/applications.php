<!DOCTYPE html>
<?php include 'applic.php';?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заявки</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section class="reg">
        <form action="applic2.php" method="post" enctype="multipart/form-data">
            <div>
                <h1>Создание заявки</h1>
                <label>Фамилия:</label><br>
                <input type="text" name="surname" required><br><br>
                <label>Имя:</label><br>
                <input type="text" name="name" required><br><br>
                <label>Отчество:</label><br>
                <input type="text" name="patronymic" required><br><br>
                <label>Электронная почта:</label><br>
                <input type="email" name="email" required><br><br>
                <label>Название курса:</label><br><br>
                <select name="id_course" id="operation">
                <?php
                    foreach($items as $item){
                      echo "<option value='$item[Name]'>$item[Name]</option>";}  
                  ?>
                </select><br><br>
                <input type="submit" id="btn" style="margin: 0;" value="Оставить заявку" >
            </div>
        </form>   
        
                
    </section>

</body>
</html>