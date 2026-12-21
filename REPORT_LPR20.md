# Отчёт по ЛПР № 20. Разработка REST API сервера на Laravel

**Дисциплина:** Web-программирование  
**Проект:** `C:\Users\каиржанова\Desktop\lpr-college15`  
**Вариант:** 15 — Колледж  
**Базовый проект:** ЛПР № 19 (БД, модели, связь Specialty → StudyGroup, M:N с Discipline)

---

## 1. Карточка персональных параметров

| Параметр | Значение |
|---|---|
| ФИО | Каиржанов Адиль |
| Группа | П-24-67Б |
| N | 15 |
| V = ((N − 1) mod 30) + 1 | 15 (Колледж) |
| SLUG | kairzhanov |
| PORT = 8100 + N | 8115 |
| ITEMS = 5 + (N mod 3) | 5 |
| CODE_L = 2 + (N mod 2) | 3 |
| CODE_D = 2 + (N mod 4) | 5 |
| DB | lpr_kairzhanov |
| PER_PAGE = 3 + (N mod 4) | 6 |
| MIN_LEN = 2 + (N mod 3) | 2 |
| STR_LEN = 100 + 3·N | 145 |
| SEED = 12 + N | 27 |
| PARENTS = 3 + (N mod 3) | 3 |
| ON_DELETE (N нечётный) | cascade |
| SORT (N нечётный) | по основному строковому полю `code`, А→Я (`orderBy('code')`) |
| FORMAT (N mod 3 = 0) | C |
| STAT (N mod 4 = 3) | sum |
| LAB_CODE | K7-ROSA (в `.env`; заменить на код занятия, который выдаст преподаватель) |

**Сущности варианта 15:**

- Родитель: `Specialty` — специальность (`code`, `name`);
- Основная: `StudyGroup` — группа (`code` str(20)→145, `course` int, `students_count` int, `start_year` int, `is_budget` bool; в ЛПР19 добавлено поле `description`);
- Связь M:N: `Discipline` — дисциплина.

**Данные:** специальность «Разработчик программного обеспечения» (код 06130100), группы П-24-67Б (8 студентов: Адиль, Влад, Ильяр, Батыр, Жандос, Жан, Милана, Кирилл), П-24-68Б, П-24-66Б и ещё 24 группы; всего 27 групп и 3 специальности.

### Лист контрольных точек

| КТ | Что показано | Время | Подпись преподавателя |
|---|---|---|---|
| 20.1 | Запуск коллекции при преподавателе; ответы 404 и 422 в формате C | | |

---

## 2. Наблюдения

### Наблюдение 1. Проверка ping в Postman

Запрос: `GET http://127.0.0.1:8115/api/ping` с заголовком `Accept: application/json`.

Ответ:

```json
{"message":"pong","time":"2026-12-21T07:07:10+00:00","student":"kairzhanov"}
```

- Статус: `200 OK`;
- Заголовок `Content-Type: application/json` (тело в UTF-8);
- Время ответа в Postman: около 30–60 мс.

`[СКРИНШОТ 1: окно Postman — запрос GET {{base_url}}/ping, адрес, статус 200, время, тело ответа, заголовок Content-Type]`

### Наблюдение 2. Повторный запуск коллекции

Коллекция: `postman/LPR20_Kairzhanov.postman_collection.json`, окружение: `postman/LPR20_kairzhanov.postman_environment.json`.

Результат первого запуска (Newman — тот же Runner, что и в Postman):

```text
iterations: 1, requests: 11, failed: 0
test-scripts: 11, prerequest-scripts: 11
assertions: 26, failed: 0
total run duration: 1337ms, average response time: 36ms
```

Результат второго запуска подряд:

```text
iterations: 1, requests: 11, failed: 0
assertions: 26, failed: 0
```

**Вывод:** все тесты прошли и при повторном запуске. Коллекция «самоочищается»: запрос 02 создаёт группу `П-24-69Я` и сохраняет её `id` в `item_id`, запрос 07 удаляет эту же группу, поэтому код `П-24-69Я` снова свободен и следующий запуск снова получает `201`. Если запуск прервать до запроса 07 (или запрос 07 не пройдёт), группа останется в БД, и при следующем запуске запрос 02 вернёт `422` («Группа с таким кодом уже существует») — тогда нужно удалить оставшуюся группу `П-24-69Я` или выполнить `php artisan migrate:fresh --seed`.

`[СКРИНШОТ 2: окно Postman — Run collection, все запросы и тесты зелёные]`

### Наблюдение 3. Ответы на вопросы по запросам 5, 6 и битому JSON

1. **Почему PATCH с одним полем вернул 200, а PUT с одним полем — 422?**

   В `StudyGroupApiRequest` переменная `$required` зависит от метода:

   ```php
   $required = $this->isMethod('PATCH') ? 'sometimes' : 'required';
   ```

   Для `PATCH` все обязательные поля получают правило `sometimes` — проверяются только те поля, которые реально пришли в теле. Поэтому `PATCH {"students_count": 10}` проходит валидацию, обновляется только `students_count`, ответ `200`.

   Для `PUT` поля обязательны (`required`): сущность заменяется целиком. В теле `{"students_count": 11}` нет `specialty_id`, `code`, `course`, `start_year` — валидация возвращает `422`, в `invalid` перечислены только отсутствующие обязательные поля (`students_count` ошибки не содержит, так как он передан корректно).

2. **Что вернёт `PATCH /api/groups` (без id) и почему?**

   Ответ `405 Method Not Allowed` в формате C:

   ```json
   {"code":405,"payload":null,"error":"Метод не поддерживается для этого адреса","timestamp":"...","sign":"kairzhanov/K7-ROSA"}
   ```

   Маршрут `/api/groups` (`api.groups.index`, `api.groups.store`) поддерживает только `GET`, `HEAD`, `POST`. Метод `PATCH` есть только у маршрута `/api/groups/{group}` (`api.groups.update`). Роутер Laravel выбрасывает `MethodNotAllowedHttpException` (наследник `HttpException`), который перехватывается render-замыканием в `bootstrap/app.php` и превращается в JSON формата C с кодом 405.

3. **Что вернёт POST с битым JSON `{"code":` и почему не 400?**

   Ответ `422 Unprocessable Content` в формате C, в `invalid` — ошибки обязательных полей `specialty_id`, `code`, `course`, `students_count`, `start_year`.

   Laravel при разборе тела запроса вызывает `json_decode` без исключения: при синтаксической ошибке возвращается `null`, и запрос рассматривается как запрос с пустым телом (никаких входных полей нет). Поэтому срабатывает обычная валидация `required` и возвращается `422`. Код `400` означает некорректный синтаксис запроса на уровне HTTP; Laravel по умолчанию не преобразует ошибку `json_decode` в `400`, а передаёт пустой массив входных данных в валидатор.

---

## 3. Журнал ошибок

### Ошибка 1. Неподходящая версия PHP при запуске Artisan

**Вывод терминала:**

```text
> & 'C:\OSPanel\modules\PHP-8.3\php.exe' artisan about
Fatal error: Uncaught RuntimeException: Composer detected issues in your platform:
Your Composer dependencies require a PHP version ">= 8.4.1". You are running 8.3.30.
in C:\Users\каиржанова\Desktop\lpr-college15\vendor\composer\platform_check.php:22
```

**Причина:** зависимости проекта (`laravel/framework` 13.48.0 и др.) требуют PHP 8.4.1 или новее, а я запустил Artisan через модуль OSPanel PHP 8.3.30. Composer сгенерировал `vendor/composer/platform_check.php`, который прерывает выполнение на неподходящей версии.

**Исправление:** все команды Artisan и Composer выполняю через PHP 8.5 из OSPanel:

```powershell
& 'C:\OSPanel\modules\PHP-8.5\php.exe' artisan about
php: 8.5.4, Laravel 13.48.0
```

На этом PHP проект работает, миграции, тесты и сервер на порту 8115 запускаются без ошибок.

### Ошибка 2. Ответ 404 после удаления приходил в отладочном формате Laravel, а не в формате C

**Вывод терминала (до добавления обработчиков исключений, часть 4):**

```json
GET /api/groups/28 -> 404
{
    "message": "No query results for model [App\\Models\\StudyGroup] 28",
    "exception": "Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException",
    "file": "C:\\Users\\каиржанова\\Desktop\\lpr-college15\\vendor\\laravel\\framework\\src\\Illuminate\\Foundation\\Exceptions\\Handler.php",
    "line": 754,
    "trace": [ ... ]
}
```

**Причина:** обращение к удалённой группе приводит к `ModelNotFoundException`, Laravel преобразует его в `NotFoundHttpException`, но у меня ещё не было своего render-замыкания для `HttpException`. При `APP_DEBUG=true` стандартный обработчик отдаёт подробный отладочный JSON с trace, а не `{"code":404,"payload":null,"error":"Ресурс не найден",...}`. Это нарушает требование единого формата ответа.

**Исправление:** в `bootstrap/app.php` в `withExceptions()` добавлены замыкания для `ValidationException` (422 + `invalid`), `HttpException` (404, 405, 401, 403 и др. в формате C) и `AuthenticationException` (401), причём только для запросов `api/*` — веб-страницы ЛПР19 продолжают работать как раньше. После исправления:

```json
GET /api/groups/28 -> 404
{"code":404,"payload":null,"error":"Ресурс не найден","timestamp":"2026-12-21T07:08:38+00:00","sign":"kairzhanov/K7-ROSA"}
```

`[СКРИНШОТ 3: терминал/Postman с ошибкой до исправления и после — по желанию]`

---

## 4. Таблица эндпоинтов API

Базовый URL: `http://127.0.0.1:8115/api`. Все ответы — `Content-Type: application/json`, кириллица без Unicode-escape.

| Метод | Адрес | Параметры | Пример тела запроса | Успех | Ошибки |
|---|---|---|---|---|---|
| GET | `/ping` | — | — | 200 `{message:"pong", time, student}` | — |
| GET | `/groups` | query: `q` (поиск по `code`), `sort` (`code`, `-code`, `course`, `-course`, `students_count`, `-students_count`, `start_year`, `-start_year`), `per_page` (1–50, по умолчанию 6) | — | 200, `payload` — массив, `page: {number, size, total_items, total_pages}` | 422 (`invalid: sort/per_page`) |
| POST | `/groups` | JSON-тело | `{"specialty_id":1,"code":"П-24-69Я","description":"Тестовая группа для Postman","course":3,"students_count":12,"start_year":2024,"is_budget":true}` | 201, `payload` — группа, заголовок `Location: .../api/groups/{id}` | 422 (`invalid`) |
| GET | `/groups/{group}` | путь: id группы | — | 200, `payload` — группа с `specialty` | 404 «Ресурс не найден» |
| PUT | `/groups/{group}` | путь: id; JSON-тело (все обязательные поля) | `{"specialty_id":1,"code":"П-24-69Я","description":"Полная замена","course":3,"students_count":10,"start_year":2024,"is_budget":true}` | 200, `payload` — обновлённая группа | 404, 422 |
| PATCH | `/groups/{group}` | путь: id; JSON-тело (только изменяемые поля) | `{"students_count":10}` | 200, `payload` — обновлённая группа | 404, 422 |
| DELETE | `/groups/{group}` | путь: id | — | 204, тело пустое | 404 |
| PATCH | `/groups` (без id) | — | `{"students_count":10}` | — | 405 «Метод не поддерживается для этого адреса» |
| POST | `/groups` с битым JSON | — | `{"code":` | — | 422 (`invalid` обязательных полей) |
| GET | `/groups/999999` | путь: несуществующий id | — | — | 404 «Ресурс не найден» |
| GET | `/nonexistent` | — | — | — | 404 «Ресурс не найден» |

**Обязательные поля для POST/PUT:** `specialty_id` (integer, exists:specialties,id), `code` (string, min:2, max:145, regex `^[А-ЯЁ]{1,2}-\d{2}-\d{2}[А-ЯЁ]$`, unique:study_groups,code), `course` (integer 1–4), `students_count` (integer 5–40), `start_year` (integer 2000–текущий год). Необязательные: `description` (nullable string max 2000), `is_budget` (boolean; принимается `true/false`, `1/0`, `yes/no`). Для PATCH любое из этих полей можно не передавать.

**Формат C (примеры):**

Успех (одна запись):

```json
{
  "code": 200,
  "payload": {
    "id": 1,
    "code": "П-24-67Б",
    "description": "Студенты: Адиль, Влад, Ильяр, Батыр, Жандос, Жан, Милана, Кирилл.",
    "course": 3,
    "students_count": 8,
    "start_year": 2024,
    "is_budget": "yes",
    "specialty": {"id": 1, "code": "06130100", "name": "Разработчик программного обеспечения"},
    "created_at": "2026-12-21T07:07:39+00:00"
  },
  "timestamp": "2026-12-21T07:08:14+00:00",
  "sign": "kairzhanov/K7-ROSA"
}
```

Список (с пагинацией):

```json
{
  "code": 200,
  "payload": [ ... ],
  "timestamp": "...",
  "sign": "kairzhanov/K7-ROSA",
  "page": {"number": 1, "size": 2, "total_items": 27, "total_pages": 14}
}
```

Ошибка валидации:

```json
{
  "code": 422,
  "payload": null,
  "error": "Ошибка валидации данных",
  "invalid": {"specialty_id": ["Поле «Специальность» обязательно."], "code": ["Поле «Код группы» обязательно."]},
  "timestamp": "...",
  "sign": "kairzhanov/K7-ROSA"
}
```

Ошибки 404/405 ключа `invalid` не содержат (он только для 422); `code` в теле всегда совпадает с HTTP-кодом; логические значения в ответах — `"yes"`/`"no"`; `timestamp` — `now()->toIso8601String()`; `sign` — `SLUG/LAB_CODE`.

---

## 5. Листинги

### `routes/api.php`

```php
<?php

use App\Http\Controllers\Api\StudyGroupController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', fn () => response()->json([
    'message' => 'pong',
    'time' => now()->toIso8601String(),
    'student' => config('lab.slug'),
]));

Route::name('api.')->group(function () {
    Route::apiResource('groups', StudyGroupController::class);
});
```

### `bootstrap/app.php`

```php
<?php

use App\Support\ApiFormat;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                return ApiFormat::error('Ошибка валидации данных', 422, $e->errors());
            }
        });

        $exceptions->render(function (HttpException $e, Request $request) {
            if ($request->is('api/*')) {
                $message = match ($e->getStatusCode()) {
                    401 => 'Ошибка аутентификации',
                    403 => 'Доступ запрещён',
                    404 => 'Ресурс не найден',
                    405 => 'Метод не поддерживается для этого адреса',
                    default => $e->getMessage() ?: 'Ошибка HTTP',
                };

                return ApiFormat::error($message, $e->getStatusCode());
            }
        });

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return ApiFormat::error('Ошибка аутентификации', 401);
            }
        });
    })->create();
```

### `app/Support/ApiFormat.php`

```php
<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

class ApiFormat
{
    public static function success(mixed $data, int $status = 200, array $extra = []): JsonResponse
    {
        return response()->json([
            'code' => $status,
            'payload' => $data,
            'timestamp' => now()->toIso8601String(),
            'sign' => config('lab.slug').'/'.config('lab.code'),
            ...$extra,
        ], $status, [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public static function error(string $message, int $status, array $fields = []): JsonResponse
    {
        $body = [
            'code' => $status,
            'payload' => null,
            'error' => $message,
        ];

        if ($status === 422) {
            $body['invalid'] = $fields;
        }

        $body['timestamp'] = now()->toIso8601String();
        $body['sign'] = config('lab.slug').'/'.config('lab.code');

        return response()->json($body, $status, [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
```

### `app/Http/Resources/StudyGroupResource.php`

```php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudyGroupResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'description' => $this->description,
            'course' => (int) $this->course,
            'students_count' => (int) $this->students_count,
            'start_year' => (int) $this->start_year,
            'is_budget' => $this->is_budget ? 'yes' : 'no',
            'specialty' => [
                'id' => $this->specialty_id,
                'code' => $this->whenLoaded('specialty', fn () => $this->specialty->code),
                'name' => $this->whenLoaded('specialty', fn () => $this->specialty->name),
            ],
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
```

### `app/Http/Controllers/Api/StudyGroupController.php`

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StudyGroupApiRequest;
use App\Http\Resources\StudyGroupResource;
use App\Models\StudyGroup;
use App\Support\ApiFormat;
use Illuminate\Http\Request;

class StudyGroupController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'sort' => ['sometimes', 'in:code,-code,course,-course,students_count,-students_count,start_year,-start_year'],
            'per_page' => ['sometimes', 'integer', 'between:1,50'],
        ]);

        $query = StudyGroup::with('specialty');

        if ($request->filled('q')) {
            $query->where('code', 'like', '%'.$request->query('q').'%');
        }

        $sort = $request->query('sort');
        $sort
            ? $query->orderBy(ltrim($sort, '-'), str_starts_with($sort, '-') ? 'desc' : 'asc')
            : $query->orderBy('code');

        $groups = $query->paginate($request->integer('per_page', 6));

        return ApiFormat::success(StudyGroupResource::collection($groups), 200, [
            'page' => [
                'number' => $groups->currentPage(),
                'size' => $groups->perPage(),
                'total_items' => $groups->total(),
                'total_pages' => $groups->lastPage(),
            ],
        ]);
    }

    public function store(StudyGroupApiRequest $request)
    {
        $group = StudyGroup::create($request->validated())->load('specialty');

        return ApiFormat::success(new StudyGroupResource($group), 201)
            ->header('Location', route('api.groups.show', $group));
    }

    public function show(StudyGroup $group)
    {
        return ApiFormat::success(new StudyGroupResource($group->load('specialty')));
    }

    public function update(StudyGroupApiRequest $request, StudyGroup $group)
    {
        $group->update($request->validated());

        return ApiFormat::success(new StudyGroupResource($group->load('specialty')));
    }

    public function destroy(StudyGroup $group)
    {
        $group->delete();

        return response()->noContent();
    }
}
```

### `app/Http/Requests/Api/StudyGroupApiRequest.php`

```php
<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyGroupApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $groupId = $this->route('group')?->id;
        $required = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        return [
            'specialty_id' => [$required, 'integer', 'exists:specialties,id'],
            'code' => [
                $required,
                'string',
                'min:2',
                'max:145',
                'regex:/^[А-ЯЁ]{1,2}-\d{2}-\d{2}[А-ЯЁ]$/u',
                Rule::unique('study_groups', 'code')->ignore($groupId),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'course' => [$required, 'integer', 'between:1,4'],
            'students_count' => [$required, 'integer', 'between:5,40'],
            'start_year' => [$required, 'integer', 'between:2000,'.date('Y')],
            'is_budget' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Поле «:attribute» обязательно.',
            'string' => 'Поле «:attribute» должно быть строкой.',
            'integer' => 'Поле «:attribute» должно быть целым числом.',
            'boolean' => 'Поле «:attribute» должно быть логическим значением.',
            'code.min' => 'Код группы — не менее :min символов.',
            'code.max' => 'Код группы — не более :max символов.',
            'code.unique' => 'Группа с таким кодом уже существует.',
            'code.regex' => 'Код группы должен быть в формате П-24-67Б.',
            'between' => 'Поле «:attribute» — от :min до :max.',
            'exists' => 'Выбранное значение поля «:attribute» не найдено.',
        ];
    }

    public function attributes(): array
    {
        return [
            'specialty_id' => 'Специальность',
            'code' => 'Код группы',
            'description' => 'Описание',
            'course' => 'Курс',
            'students_count' => 'Количество студентов',
            'start_year' => 'Год начала обучения',
            'is_budget' => 'Бюджет',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('is_budget') && is_string($this->input('is_budget'))) {
            $this->merge([
                'is_budget' => match (mb_strtolower($this->input('is_budget'))) {
                    'yes' => true,
                    'no' => false,
                    default => $this->input('is_budget'),
                },
            ]);
        }
    }
}
```

---

## 6. Postman

Файлы в папке `postman/` проекта:

- `postman/LPR20_Kairzhanov.postman_collection.json` — коллекция «LPR20 Каиржанов», запросы 00–10 (ping, список, создание, пустое тело, получение, PATCH, PUT, DELETE, 404, 405, битый JSON), тесты в Scripts → Post-response; на уровне коллекции pre-request скрипт добавляет `Accept: application/json`, такой же заголовок продублирован в каждом запросе;
- `postman/LPR20_kairzhanov.postman_environment.json` — окружение «LPR20 kairzhanov»: `base_url = http://127.0.0.1:8115/api`, `item_id =` (пусто), `lab_code = K7-ROSA` (должен совпадать с `LAB_CODE` в `.env`).

Проверка коллекции через Newman (тот же Postman Runner): 11 запросов, 26 проверок, 0 ошибок; повторный запуск — тоже 0 ошибок. Также `php artisan test` — 9 тестов ЛПР19, 64 проверки, все прошли.

`[СКРИНШОТ 4: Run collection в Postman]`

---

## 7. Ответы на контрольные вопросы

1. **Какие принципы REST нарушает адрес `GET /api/deleteAlbum?id=5`?**
   - Действие (`deleteAlbum`) вынесено в URL вместо HTTP-метода: по REST удаление — это `DELETE /api/albums/5`.
   - Используется `GET` для изменения состояния: GET должен быть безопасным (safe) и идемпотентным, не менять данные; иначе кэши, прокси, поисковые роботы и повторные запросы могут неожиданно удалять записи.
   - Ресурс задан не через путь (`/albums/5`), а через query-параметр `id`, что ломает единообразие адресации ресурсов.
   - Нарушается единообразие интерфейса: для CRUD должны использоваться стандартные методы `GET/POST/PUT/PATCH/DELETE` над одним и тем же URI коллекции/элемента, а не отдельные «глагольные» адреса.

2. **Чем отличаются коды 401 и 403? 404 и 405? Примеры запросов к моему API.**
   - `401 Unauthorized` — клиент не аутентифицирован: не передан или неверен токен/учётные данные. Пример: `POST /api/groups` без заголовка `Authorization: Bearer ...` при включённой защите Sanctum (в `bootstrap/app.php` для `AuthenticationException` возвращается `{"code":401,"payload":null,"error":"Ошибка аутентификации",...}`).
   - `403 Forbidden` — клиент аутентифицирован, но у него нет прав на действие (роль/права доступа). Пример: авторизованный пользователь без прав администратора пытается выполнить `DELETE /api/groups/1`; в формате C вернётся `code: 403`, «Доступ запрещён».
   - `404 Not Found` — ресурс или маршрут не существует. Пример: `GET /api/groups/999999` после удаления группы → `404`, `error: "Ресурс не найден"`.
   - `405 Method Not Allowed` — адрес существует, но метод для него не поддерживается. Пример: `PATCH /api/groups` без id → `405`, `error: "Метод не поддерживается для этого адреса"` (для `/api/groups` доступны только GET/HEAD/POST).

3. **Зачем при создании возвращать 201 и заголовок Location?**
   - `201 Created` точно сообщает клиенту, что запрос успешен и создан новый ресурс (в отличие от `200`, который не говорит о создании).
   - `Location` содержит абсолютный URI созданной записи (`http://127.0.0.1:8115/api/groups/28`), поэтому клиенту не нужно угадывать адрес или парсить тело — он сразу может выполнить `GET` по этому адресу. Это стандартное поведение HTTP/REST, полезное для клиентов и кэшей.

4. **Чем API Resource лучше, чем `return Album::all();`?**
   - Resource явно перечисляет поля, попадающие в API (контракт), не отдаёт лишние/служебные колонки БД и не ломается при изменении схемы.
   - Позволяет менять имена полей, приводить типы (`course` → int, `is_budget` → `"yes"/"no"`, даты → ISO 8601), вкладывать связанные сущности (`specialty` только если загружена через `whenLoaded`).
   - Даёт единообразную структуру ответа для всех записей и удобно работает с коллекциями/пагинацией; `Model::all()` сериализует все атрибуты «как есть» (сырые типы, `0/1` вместо `yes/no`, вложенные `specialty_id` без объекта родителя и т. п.).

5. **Как работает `sometimes` и почему один Form Request подходит и для PUT, и для PATCH?**
   - `sometimes` означает: правило применяется только если поле присутствует во входных данных; если поля нет — валидатор его пропускает (и в `validated()` его не будет).
   - В `StudyGroupApiRequest` `$required = $this->isMethod('PATCH') ? 'sometimes' : 'required'`. Для `PATCH` все обязательные поля становятся `sometimes`: можно прислать одно поле — проверятся и обновятся только присланные. Для `PUT` и `POST` используется `required`: требуется полный набор полей, иначе 422. Поэтому один класс запроса обслуживает и PUT, и PATCH, и POST.

6. **Что такое идемпотентность? Какие из ваших запросов идемпотентны?**
   - Идемпотентность — свойство операции: повторное выполнение одного и того же запроса даёт тот же результат на сервере, что и однократное.
   - `GET /api/groups`, `GET /api/groups/{id}`, `GET /api/ping` — безопасные и идемпотентные (данные не меняют).
   - `PUT /api/groups/{id}` — идемпотентен: повторная отправка того же полного тела приводит к тому же состоянию группы.
   - `DELETE /api/groups/{id}` — идемпотентен по смыслу HTTP: состояние сервера после одного и повторного удаления одинаково (запись удалена); хотя повторный запрос вернёт `404` вместо `204`, состояние ресурса не меняется.
   - `PATCH /api/groups/{id}` в моём API задаёт абсолютные значения полей, поэтому на практике повтор с тем же телом тоже идемпотентен, но по спецификации HTTP метод PATCH не обязан быть идемпотентным (например, `{"counter": "+1"}`).
   - `POST /api/groups` — не идемпотентен: каждый успешный вызов создаёт новую группу (повтор с тем же кодом вернёт 422 из-за unique, но без ограничения создавались бы дубли).

7. **Зачем маршрутам API префикс имён `name('api.')`? Что сломается без него?**
   - API-маршруты получают имена `api.groups.index`, `api.groups.store`, `api.groups.show`, `api.groups.update`, `api.groups.destroy` и не пересекаются с веб-маршрутами ЛПР19 `groups.index`, `groups.create`, `groups.store`, `groups.edit`, `groups.update`, `groups.destroy`.
   - Без префикса имена `groups.index`, `groups.store` и т. д. совпали бы: в Laravel при совпадении имён побеждает последний зарегистрированный маршрут. Тогда `redirect()->route('groups.index')` из веб-контроллера мог бы вести на API-адрес `/api/groups` (или наоборот), а `route('api.groups.show', $group)` для заголовка `Location` — на веб-маршрут или другой URL. Генерация ссылок по именам и `php artisan route:cache` стали бы неоднозначными.

---

## 8. Git

История коммитов ЛПР20 (каждый пункт — отдельный коммит):

- `ЛПР20 п.1: подключение API, Sanctum и ping`
- `ЛПР20 п.2: формат ответа C и ресурс StudyGroupResource`
- `ЛПР20 п.3: API-контроллер, Form Request и маршруты групп`
- `ЛПР20 п.4: ошибки API в формате C`
- `ЛПР20 п.5: коллекция и окружение Postman`

Файл истории: `git-log-lpr20.txt` в корне проекта (создан командой `git log --date=iso --stat > git-log-lpr20.txt`).
