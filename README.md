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
=======
# Преддипломная практика — Бэкенд-разработка

Веб-программирование | 2026

---

## О практике

Цель практики — самостоятельно спроектировать и реализовать REST API для реального сценария использования. Вы выбираете один из двух проектов, проектируете базу данных и структуру API, пишете код, тесты, документацию и упаковываете всё в Docker.

**Длительность:** хтобзнал
**Формат:** еженедельные онлайн-встречи + очные встречи раз в 2 недели

---

## Проекты

| #   | Проект                                   | Описание                                                           |
| --- | ---------------------------------------- | ------------------------------------------------------------------ |
| 1   | [Booking API](./projects/booking-api.md) | Система бронирования ресурсов (переговорки, номера, рабочие места) |
| 2   | [Survey API](./projects/survey-api.md)   | Сервис опросов и голосований с аналитикой результатов              |

Выберите один проект и сообщите преподавателю до первой встречи.

---

## Стек (на выбор)

- **PHP** — Laravel
- **Node.js** — Express.js
- **Python** — Flask / Django
- **Go** — Gin / Echo

База данных: MySQL или PostgreSQL.

---

## Чекпоинты

| #   | Тема                       |
| --- | -------------------------- |
| 1   | Проектирование и старт     |
| 2   | Авторизация и базовый CRUD |
| 3   | Основная бизнес-логика     |
| 4   | Продвинутый функционал     |
| 5   | Тесты, Swagger, Docker     |
| 6   | Финализация и защита       |

Требования к каждому чекпоинту публикуются в начале соответствующей недели.

---

## Как работать

1. **Форкните** этот репозиторий
2. Создайте ветку `dev` — работайте в ней
3. На каждый чекпоинт открывайте **Merge Request** в свой форк: `dev → main`
4. Проводится ревью и комментаруется в MR

### Структура вашего репозитория

```
├── README.md          # Описание проекта, инструкция по запуску
├── docs/
│   └── er-diagram.png # ER-диаграмма (или ссылка на dbdiagram.io)
├── src/               # Код приложения (структура зависит от стека)
├── tests/             # Автотесты
├── Dockerfile
├── docker-compose.yml
└── .gitignore
```

---

## Требования к сдаче

- [ ] REST API — корректные HTTP-методы и коды ответов
- [ ] Аутентификация (JWT)
- [ ] Валидация входных данных
- [ ] Swagger / OpenAPI документация
- [ ] Минимум 5 автотестов
- [ ] Docker — проект запускается через `docker-compose up`
- [ ] README с описанием и инструкцией по запуску
- [ ] Осмысленная история коммитов

---

## Полезные ссылки

- [Swagger/OpenAPI](https://swagger.io/specification/)
- [dbdiagram.io](https://dbdiagram.io) — проектирование ER-диаграмм
- [Postman](https://www.postman.com) — тестирование API
- [Docker — Getting Started](https://docs.docker.com/get-started/)
>>>>>>> upstream/main
