<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Изучаем php</title>
</head>
<body>
    <?php
        $work = [
        'work_name' => ['Google', 'Adobe', 'Яндекс', 'Ozon'],
        'work_date' => ['2023-настоящее время', '2015-2022', '2017-настоящее время', '2024-2025'],
        'work_desc' => ['Уникальная работа', 'Креативная работа', 'Необычная атмосфера', 'Много баз данных']
        ]
    ?>
    <h1 class="head">Опыт работы</h1>
    <div class="content">
        <div class="content__work">
            <h2 class="name">
                <?php echo $work['work_name'][0]; ?>
            </h2>
            <p class="text">Период работы:<br> 
                <span>
                    <?php echo $work['work_date'][0]; ?>
                </span>
            </p>
            <p class="text">Описаниe: <br>
                <span>
                    <?php echo $work['work_desc'][0]; ?>
                </span>
            </p>
        </div>
        <div class="content__work">
            <h2 class="name">
                <?php echo $work['work_name'][1]; ?>
            </h2>
            <p class="text">Период работы:<br> 
                <span>
                    <?php echo $work['work_date'][1]; ?>
                </span>
            </p>
            <p class="text">Описаниe: <br>
                <span>
                    <?php echo $work['work_desc'][1]; ?>
                </span>
            </p>
        </div>
        <div class="content__work">
            <h2 class="name">
                <?php echo $work['work_name'][2]; ?>
            </h2>
            <p class="text">Период работы:<br> 
                <span>
                    <?php echo $work['work_date'][2]; ?>
                </span>
            </p>
            <p class="text">Описаниe: <br>
                <span>
                    <?php echo $work['work_desc'][2]; ?>
                </span>
            </p>
        </div>
        <div class="content__work">
            <h2 class="name">
                <?php echo $work['work_name'][3]; ?>
            </h2>
            <p class="text">Период работы:<br> 
                <span>
                    <?php echo $work['work_date'][3]; ?>
                </span>
            </p>
            <p class="text">Описаниe: <br>
                <span>
                    <?php echo $work['work_desc'][3]; ?>
                </span>
            </p>
        </div>
    </div>
</body>
</html>
