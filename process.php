<?php
require_once 'config.php';

$event_name = trim($_POST['event_name'] ?? '');
$participant_name = trim($_POST['participant_name'] ?? '');
$company = trim($_POST['company'] ?? '');
$email = trim($_POST['email'] ?? '');

$errors = [];

if (empty($event_name)) {
    $errors[] = "Введите название мероприятия";
} elseif (mb_strlen($event_name) < 2 || mb_strlen($event_name) > 100) {
    $errors[] = "Название мероприятия должно быть от 2 до 100 символов";
}

if (empty($participant_name)) {
    $errors[] = "Введите имя участника";
} else {
    if (!preg_match("/^[а-яА-ЯёЁa-zA-Z\s-]+$/u", $participant_name)) {
        $errors[] = "Имя участника должно содержать только буквы, пробелы и дефисы";
    } elseif (mb_strlen($participant_name) < 2 || mb_strlen($participant_name) > 100) {
        $errors[] = "Имя участника должно быть от 2 до 100 символов";
    }
}

if (!empty($company) && mb_strlen($company) > 100) {
    $errors[] = "Название компании не должно превышать 100 символов";
}

if (empty($email)) {
    $errors[] = "Введите email";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Некорректный формат email";
} elseif (mb_strlen($email) > 100) {
    $errors[] = "Email не должен превышать 100 символов";
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Результат регистрации</title>
    <link rel="stylesheet" href="css/message.css">
</head>

<body class="<?php echo empty($errors) ? 'success-bg' : 'error-bg'; ?>">
    <?php
    if (!empty($errors)) {
        echo "<h2 class='error-title'>Ошибка при заполнении формы</h2>";
        echo "<ul class='error-list'>";
        foreach ($errors as $error) {
            echo "<li>$error</li>";
        }
        echo "</ul>";
        echo "<a href='form.html' class='back-button error-button'>Вернуться к форме</a>";

    } else {
        $stmt = $conn->prepare("INSERT INTO event_registration (event_name, participant_name, company, email) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $event_name, $participant_name, $company, $email);

        if ($stmt->execute()) {
            echo "<h2 class='success-title'>Данные успешно сохранены!</h2>";
            echo "<p class='message-text'>Спасибо за регистрацию на мероприятие</p>";
            echo "<a href='form.html' class='back-button'>Назад к форме</a>";
        } else {
            echo "<h2 class='error-title'>Ошибка при сохранении данных</h2>";
            echo "<p class='message-text'>" . $stmt->error . "</p>";
            echo "<a href='form.html' class='back-button error-button'>Вернуться</a>";
        }

        $stmt->close();
    }
    $conn->close();
    ?>
    </div>
</body>

</html>
