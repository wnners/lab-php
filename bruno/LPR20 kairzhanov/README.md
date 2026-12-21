# Коллекция Bruno — ЛПР № 20 (REST API)

Каиржанов Адиль · П-24-67Б · вариант 15 · `base_url = http://127.0.0.1:8115/api`

## Что внутри

| # | Запрос | Ожидаемый код | Что проверяется |
|---|---|---|---|
| 00 | `GET /ping` | 200 | `message=pong`, `student=kairzhanov` |
| 01 | `GET /groups?per_page=2&sort=-code` | 200 | формат C, блок `page`, сортировка по убыванию, `is_budget` = `yes`/`no` |
| 02 | `POST /groups` | 201 | `Location`, поля созданной группы, `item_id` сохраняется в переменную |
| 03 | `POST /groups` с `{}` | 422 | ошибки полей в `invalid` |
| 04 | `GET /groups/{{item_id}}` | 200 | та же группа, что создана |
| 05 | `PATCH /groups/{{item_id}}` с одним полем | 200 | изменилось только переданное поле (`sometimes`) |
| 06 | `PUT /groups/{{item_id}}` с одним полем | 422 | для PUT остальные поля `required` |
| 07 | `DELETE /groups/{{item_id}}` | 204 | тело ответа пустое |
| 08 | `GET /groups/{{item_id}}` после удаления | 404 | `error = "Ресурс не найден"`, без `invalid` |
| 09 | `PATCH /groups` (без id) | 405 | метод не поддерживается |
| 10 | `POST /groups` с битым JSON | 422 | сработала валидация, а не 400 |

## Как открыть в Bruno

Коллекция уже добавлена в рабочее пространство Bruno (`My Workspace`) — формат **OpenCollection**
(`opencollection.yml` + `*.yml`), нативный для Bruno 4.x.

1. Запустить сервер (в папке проекта):
   ```powershell
   php artisan serve --port=8115
   ```
2. Открыть Bruno — коллекция **LPR20 kairzhanov** уже в левой панели, активна вкладка `00 Ping`.
   Если её нет: меню Bruno → **Open Collection** → выбрать папку
   `C:\Users\каиржанова\Desktop\lpr-college15\bruno\LPR20 kairzhanov`.
3. **Обязательно** выбрать окружение **LPR20 kairzhanov** в выпадающем списке окружений
   (справа вверху панели запроса). Если стоит «No Environment» / пусто — `{{base_url}}` не подставится.
   В окружении: `base_url = http://127.0.0.1:8115/api`, `lab_code = K7-ROSA`, `item_id` (пустой, заполнится сам).
4. Нажать **Send**. Вкладка **Tests** — зелёные галочки, **Response** — JSON в формате C.

## Как прогнать все запросы сразу

- В приложении: правой кнопкой по коллекции → **Run** (Collection Runner) → **Run**.
- Или из терминала (папка коллекции):
  ```powershell
  npx @usebruno/cli run . --env "LPR20 kairzhanov"
  ```

Результат последнего прогона: **11 из 11 запросов passed** — отчёт в `bruno/bruno-run-report.html` (открывается в браузере) и `bruno/bruno-run-report.json`.

## Сценарий показа на 3 минуты

1. **00 ping** — сервер жив, `student = kairzhanov`.
2. **01 список** — формат C (`code`, `payload`, `timestamp`, `sign`), `page`, сортировка `-code`.
3. **02 создание** — 201 + `Location: /api/groups/{id}`; id автоматически попал в `{{item_id}}` (скрипт `bru.setEnvVar`).
4. **03 пустое тело** — 422, ошибки по полям в `invalid`.
5. **04 / 05** — GET и PATCH по `{{item_id}}`, 200.
6. **05 vs 06** — PATCH с одним полем 200, PUT с одним полем 422 (в FormRequest для PATCH `sometimes`, для PUT `required`).
7. **07 / 08** — DELETE 204 с пустым телом, затем GET 404 «Ресурс не найден».
8. **09** — `PATCH /api/groups` без id → 405; **10** — битый JSON → 422, а не 400.

## Если запрос 02 вернул 422 «код уже существует»

Значит, от прерванного прогона осталась группа `П-24-69Я`. Варианты: удалить её запросом 07 (подставив id) или пересоздать БД:

```powershell
php artisan migrate:fresh --seed
```

Полный прогон коллекции сам удаляет созданную группу (07), поэтому повторный запуск ничего не ломает.

## Переменные

- `{{base_url}}` — адрес API;
- `{{item_id}}` — id созданной группы, выставляется в скрипте запроса 02;
- `{{lab_code}}` — код занятия для `sign` (`kairzhanov/K7-ROSA`), менять в `environments/LPR20 kairzhanov.yml`.
