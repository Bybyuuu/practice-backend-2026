# Ручные проверки API (curl)

## Переменные
```bash
BASE_URL="http://127.0.0.1:8001"
TOKEN="REPLACE_WITH_TOKEN"
MANAGER_TOKEN="REPLACE_WITH_MANAGER_TOKEN"
```

## Ресурсы
```bash
curl -i "$BASE_URL/api/resources" \
  -H "Accept: application/json"
```

## Бронирования
### Список броней (требует токен)
```bash
curl -i "$BASE_URL/api/bookings" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN"
```

### Создание брони
```bash
curl -i -X POST "$BASE_URL/api/bookings" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{
    "resource_id": 1,
    "start_at": "2026-03-06T10:00:00Z",
    "end_at":   "2026-03-06T11:00:00Z"
  }'
```

### Отмена брони
```bash
BOOKING_ID=2

curl -i -X POST "$BASE_URL/api/bookings/$BOOKING_ID/cancel" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{"reason":"Не смогу прийти"}'
```

### Смена статуса (только не Client)
Статусы: `0` pending, `1` confirmed, `2` cancelled, `3` completed.
```bash
BOOKING_ID=7

curl -i -X PATCH "$BASE_URL/api/bookings/$BOOKING_ID" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $MANAGER_TOKEN" \
  -d '{"status":1}'
```

## Отзывы
### Список отзывов (клиент)
```bash
curl -s "$BASE_URL/api/reviews" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN"
```

### Список отзывов (менеджер)
```bash
curl -s "$BASE_URL/api/reviews" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $MANAGER_TOKEN"
```

### Создать отзыв
```bash
curl -i -X POST "$BASE_URL/api/reviews" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{
    "booking_id": 7,
    "rating": 4,
    "comment": "Хорошо"
  }'
```

## Очистка кеша
```bash
php artisan optimize:clear
```
