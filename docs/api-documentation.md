# API Documentation

## Auth

### POST /api/auth/register
Регистрация нового пользователя.

Поля:
- name
- email
- password
- password_confirmation
- role (optional)

---

### POST /api/auth/login
Авторизация пользователя.

Поля:
- email
- password

Ответ:
- token
- user

---

### GET /api/auth/me
Получение текущего пользователя.

Требует Bearer token.

---

### POST /api/auth/logout
Выход пользователя.

Требует Bearer token.

---

## Resources

### GET /api/resources
Получить список ресурсов.

Поддержка:
- пагинация
- сортировка
- фильтрация по type
- фильтрация по is_active

---

### GET /api/resources/{id}
Получить один ресурс.

---

### GET /api/resources/available
Получить список свободных ресурсов.

Параметры:
- start_at
- end_at
- type (optional)

---

### POST /api/resources
Создать ресурс.

Доступ:
- manager
- admin

---

### PATCH /api/resources/{id}
Обновить ресурс.

Доступ:
- manager
- admin

---

### DELETE /api/resources/{id}
Удалить ресурс.

Доступ:
- manager
- admin

---

## Bookings

### GET /api/bookings
Получить список бронирований.

Доступ:
- client: только свои
- manager/admin: все

---

### POST /api/bookings
Создать бронирование.

Поля:
- resource_id
- start_at
- end_at

---

### POST /api/bookings/{id}/cancel
Отменить бронирование.

Поля:
- reason

---

### PATCH /api/bookings/{id}
Изменить статус бронирования.

Поля:
- status

Доступ:
- manager/admin

---

## Reviews

### GET /api/reviews
Получить отзывы.

Доступ:
- client: только свои
- manager/admin: все

---

### POST /api/reviews
Создать отзыв.

Поля:
- booking_id
- rating
- comment

Ограничения:
- только для confirmed/completed booking
- один booking = один review