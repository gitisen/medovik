<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Подтверждение адреса электронной почты</title>
    <style>
        p {
            margin: 0 0 0 0;
        }
    </style>
</head>
<body>
    <p>Уважаемый(ая) клиент,</p>
    <br>
    <p> Для завершения регистрации на сайте Medovikoff.store необходимо подтвердить ваш адрес электронной почты.</p>
    <p> Для подтверждения просто перейдите по ссылке ниже:</p>
    <p><a href="{{ $verificationUrl }}">{{ $verificationUrl }}</a></p>
    <br>
    <p> Обратите внимание:</p>
    <p> Ссылка действительна в течение 24 часов.</p>
    <p> Если вы не запрашивали подтверждение, проигнорируйте это письмо или сообщите нам об этом.</p>
    <br>
    <p>Нужна помощь?</p>
    <p>Обратитесь в службу поддержки: info@medovikoff.store</p>
    <br>
    <br>
    <br>
    <p>
        С уважением, 
        <br>
        Команда Medovikoff.store
    </p>

</body>
</html>
