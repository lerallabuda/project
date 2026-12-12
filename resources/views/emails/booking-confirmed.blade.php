<!DOCTYPE html>
<html lang="ru">
<body style="font-family: Arial, sans-serif; color: #33302D; background: #F7F1E8; padding: 24px;">
    <h1 style="color: #9C543B;">Zen Co. — вы записаны!</h1>
    <p>Здравствуйте, {{ $booking->user->name }}!</p>
    <p>Ваше бронирование подтверждено:</p>
    <ul>
        <li><strong>Занятие:</strong> {{ $booking->schedule->yogaClass->title }}</li>
        <li><strong>Дата и время:</strong> {{ $booking->schedule->starts_at->format('d.m.Y, H:i') }}</li>
        <li><strong>Длительность:</strong> {{ $booking->schedule->yogaClass->duration }} мин</li>
    </ul>
    <p>Отменить запись можно в личном кабинете до начала занятия.</p>
    <p>До встречи в студии!</p>
</body>
</html>