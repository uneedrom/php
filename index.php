<?php
class Animal
{
    public $weight, $age, $color;

    function __construct($weight, $age, $color)
    {
        $this->weight = $weight;
        $this->age = $age;
        $this->color = $color;
    }

    function getInfo()
    {
        echo "Вес: $this->weight, Возраст: $this->age, Окрас: $this->color";
    }
}

class Lion extends Animal
{

    public $griva;

    function __construct($weight, $age, $color, $griva)
    {
        parent::__construct($weight, $age, $color);
        $this->griva = $griva;
    }
    function calculateDailyFood()
    {
        $food = $this->weight * 0.06;
        echo "Суточная норма мяса: " . round($food, 1) . " кг";
    }
    function getInfo()
    {
        echo parent::getInfo() . ", Грива: $this->griva см";
    }
}

class Rabbit extends Animal
{
    public $ushi;

    function __construct($weight, $age, $color, $ushi)
    {
        parent::__construct($weight, $age, $color);
        $this->ushi = $ushi;
    }

    function calculateSluhRange()
    {
        $range = $this->ushi * 5;
        echo "Дальность слуха: до $range метров";
    }

    function getInfo()
    {
        echo parent::getInfo() . ", Уши: $this->ushi см";
    }
}

class Wolf extends Animal
{
    public $staya;

    function __construct($weight, $age, $color, $staya)
    {
        parent::__construct($weight, $age, $color);
        $this->staya = $staya;
    }

    function calculateHunt()
    {
        $success = 40 + ($this->staya * 7);
        echo "Успешная охота стаи: " . $success . "%";
    }

    function getInfo()
    {
        echo parent::getInfo() . ", Стая: $this->staya особей";
    }
}

$lion = new Lion(190, 5, "золотистый", 45);
$rabbit = new Rabbit(2, 1, "белый", 15);
$wolf = new Wolf(60, 3, "серый", 8);

function formValidate()
{
    $errors = [];
    $success = false;

    if (isset($_POST)) {
        $name = trim($_POST['name'] ?? '');
        $tel = trim($_POST['tel'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if (empty($name)) {
            $errors[] = "Имя обязательно";
        } elseif (strlen($name) < 2) {
            $errors[] = "Имя не менее 2 символов";
        }

        if (empty($tel)) {
            $errors[] = "Телефон обязателен";
        } elseif (strlen($tel) > 12) {
            $errors[] = "Телефон не больше 12 символов";
        } elseif (strlen($tel) < 1) {
            $errors[] = "Телефон не менее 1 символа";
        } elseif (!preg_match("/^\+?[1-9]\d{1,14}$/", trim($tel))) {
            $errors[] = "Телефон не соответствует формату";
        }

        if (empty($email)) {
            $errors[] = "Email обязателен";
        } elseif (strlen($email) < 4) {
            $errors[] = "Email не менее 4 символов";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Неверный формат Email";
        }

        if (empty($errors)) {
            $success = true;
            // Здесь сохранение в бд
        }
    }

    return [
        'errors' => $errors,
        'success' => $success
    ];
}

$result = formValidate();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ПР 6</title>
    <style>
        body {
            font-family: 'Manrope', Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="tel"],
        input[type="email"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 12px;
            box-sizing: border-box;
        }

        button {
            background: #007cba;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
        }

        button:hover {
            background: #005a87;
        }

        .error {
            color: red;
            margin: 10px 0;
        }

        .success {
            color: green;
            margin: 10px 0;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h2>Форма</h2>

    <? if ($result['success']) { ?>
        <div class="success">Форма успешно отправлена</div>
    <? } ?>

    <? if (!empty($result['errors'])) { ?>
        <div class="errors">
            <? foreach ($result['errors'] as $error) { ?>
                <div class="error">
                    <?= $error ?>
                </div>
            <? } ?>
        </div>
    <? } ?>

    <form method="POST">
        <div class="form-group">
            <label for="name">Имя:</label>
            <input type="text" id="name" name="name" value="<?php echo $_POST['name'] ?? ''; ?>">
        </div>

        <div class="form-group">
            <label for="phone">Телефон:</label>
            <input type="tel" id="tel" name="tel" value="<?php echo $_POST['tel'] ?? ''; ?>">
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input type="text" id="email" name="email" value="<?php echo $_POST['email'] ?? ''; ?>">
        </div>

        <button type="submit">Отправить</button>
    </form>

    <div class="animals">
        <h2>Животные</h2>

        <div class="animal-card">
            <h3>Лев</h3>
            <p><strong>Информация:</strong> <?= $lion->getInfo() ?></p>
            <div> <?= $lion->calculateDailyFood() ?></div>
        </div>

        <div class="animal-card">
            <h3>Кролик</h3>
            <p><strong>Информация:</strong> <?= $rabbit->getInfo() ?></p>
            <div> <?= $rabbit->calculateSluhRange() ?></div>
        </div>

        <div class="animal-card">
            <h3>Волк</h3>
            <p><strong>Информация:</strong> <?= $wolf->getInfo() ?></p>
            <div> <?= $wolf->calculateHunt() ?></div>
        </div>
    </div>
</body>

</html>