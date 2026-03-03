# Booking API — Liberty Fly
 Автор Зазымина А 1исп21
 Автор Зазымина А 1исп21
REST API для системы бронирования ресурсов в школе дрессировки собак «Liberty Fly».
Пользователи могут бронировать ресурс на определённый временной интервал. Система не допускает пересечения бронирований.

## Стек
- PHP 8.x
- Laravel 12
- База данных: PostgreSQL (можно MySQL)

## Роли
- **Admin** — управляет ресурсами и видит все бронирования
- **User** — бронирует ресурсы и видит только свои бронирования

## Документация
- ER-диаграмма: `docs/er-diagram.dbml`, `docs/er-diagr.jpg`
- Список эндпоинтов: `docs/endpoints.md`

## Запуск проекта (локально)
1) Установить зависимости:
```bash
composer install
```

## Тесты
Автотесты (PHPUnit):
```bash
composer test
```

Ручные проверки API (curl-примеры):
- `docs/manual-tests.md`


## Тесты - 1) подготавливаем переменные 
BASE_URL="http://127.0.0.1:8001"

TOKEN="4|v9UIkYtH6UF7T9GaKF2yi9YksedNuifVY2cDUlz0c14103f8"
MANAGER_TOKEN="5|U1Ou9u51dh8zsVyYFtN8sCCjTjOg3hgUqcvwAdwx861dec07"

## апи ресурсы 
curl -i "$BASE_URL/api/resources" \
  -H "Accept: application/json"

## гет апи токен указываем
 
 curl -i "$BASE_URL/api/bookings" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN"

## пост апи создание брони 
curl -i -X POST "$BASE_URL/api/bookings" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{
    "resource_id": 1,
    "start_at": "2026-03-06T10:00:00Z",
    "end_at":   "2026-03-06T11:00:00Z"
  }'

## отмена брони 

BOOKING_ID=2

curl -i -X POST "$BASE_URL/api/bookings/$BOOKING_ID/cancel" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{"reason":"Не смогу прийти"}'

## проверка смена статуса 

BOOKING_ID=7

curl -i -X PATCH "$BASE_URL/api/bookings/$BOOKING_ID" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $MANAGER_TOKEN" \
  -d '{"status":"confirmed"}'

## отзывы каждому свои (кл) мен
curl -s "$BASE_URL/api/reviews" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN"

## men
curl -s "$BASE_URL/api/reviews" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $MANAGER_TOKEN"

## создать отзыв 
curl -i -X POST "$BASE_URL/api/reviews" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{
    "booking_id": 7,
    "rating": 4,
    "comment": "Хорошо"
  }'


  ## чистим кеш 
  php artisan optimize:clear
