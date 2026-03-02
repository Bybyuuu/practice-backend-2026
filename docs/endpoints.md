# API Booking System (Liberty Fly)

## Аутентификация (Sanctum)

### POST /api/auth/register
Регистрация пользователя  
Доступ: Все

### POST /api/auth/login
Авторизация пользователя (выдача токена)  
Доступ: Все

### GET /api/auth/me
Текущий пользователь  
Доступ: Авторизованные

### POST /api/auth/logout
Выход (удаление текущего токена)  
Доступ: Авторизованные

## Ресурсы

### GET /api/resources
Получение списка ресурсов  
Доступ: Все

## Бронирования

### POST /api/bookings
Создание бронирования  
Доступ: Авторизованные

### GET /api/bookings
Получение списка бронирований  
Client — только свои  
Остальные роли — все

### PATCH /api/bookings/{booking}
Смена статуса бронирования  
Client — запрещено  
Доступ: Авторизованные

### POST /api/bookings/{booking}/cancel
Отмена бронирования  
Client — только своё  
Остальные роли — любое

#### Статусы бронирования (числа)
`0` — pending  
`1` — confirmed  
`2` — cancelled  
`3` — completed

## Отзывы

### GET /api/reviews
Список отзывов  
Client — только свои  
Остальные роли — все

### POST /api/reviews
Создание отзыва  
Client — только для confirmed/completed брони
