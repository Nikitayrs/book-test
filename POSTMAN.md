# Postman коллекция для Book Catalog API

## Импорт коллекции

1. Открыть Postman
2. Нажать **Import** (кнопка в левом верхнем углу)
3. Выбрать файл `postman_collection.json`
4. Нажать **Import**

## Настройка переменных

После импорта:

1. Перейти в **Collections** → **Book Catalog API**
2. Нажать на три точки (...) → **Edit**
3. Перейти на вкладку **Variables**
4. Убедиться, что:
   - `baseUrl` = `http://localhost:8080`
   - `token` = (пустая строка)

## Порядок тестирования

### 1. Сначала авторизуйтесь

**POST /api/login**
```json
{
    "username": "admin",
    "password": "admin123"
}
```

После успешного ответа токен автоматически сохранится в переменную `token`.

### 2. Тестируйте публичные endpoints

- GET /api/books - список книг
- GET /api/books/1 - книга по ID
- GET /api/authors - список авторов
- GET /api/authors/1 - автор по ID
- GET /api/report?year=1869 - топ авторов

### 3. Тестируйте защищённые endpoints

Для создания/обновления/удаления используется токен из шага 1.

## Описание эндпоинтов

| Метод | URL | Доступ | Описание |
|-------|-----|--------|----------|
| POST | /api/login | Все | Авторизация |
| POST | /api/register | Все | Регистрация |
| GET | /api/books | Все | Список книг |
| GET | /api/books/{id} | Все | Книга по ID |
| POST | /api/books | Только токен | Создать книгу |
| PUT | /api/books/{id} | Только токен | Обновить книгу |
| DELETE | /api/books/{id} | Только токен | Удалить книгу |
| GET | /api/authors | Все | Список авторов |
| GET | /api/authors/{id} | Все | Автор по ID |
| POST | /api/authors | Только токен | Создать автора |
| PUT | /api/authors/{id} | Только токен | Обновить автора |
| DELETE | /api/authors/{id} | Только токен | Удалить автора |
| GET | /api/report?year=YYYY | Все | Топ-10 авторов |
| POST | /api/subscribe/{id} | Все | Подписка на автора |

## Устранение проблем

### 401 Unauthorized
- Убедитесь, что выполнили login и получили токен
- Проверьте, что токен сохранён в переменную `token`

### 404 Not Found
- Проверьте, что контейнеры запущены: `docker-compose ps`
- Проверьте URL: `curl http://localhost:8080/`

### Connection refused
- Запустите контейнеры: `docker-compose up -d`