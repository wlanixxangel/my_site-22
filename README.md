# Students MVC

Проект сохраняет страницы студентов и товаров и добавляет задания ЛР7 и СР7: MVC, сущности User/Course/Enrollment, репозитории и запись на курсы.

## Запуск

1. Open Server Panel 6.x должен использовать PHP 8.2+ с PDO MySQL и публичную папку `public`.
2. Создайте `students_db` и сохраните существующую таблицу `users`.
3. Выполните `database/01_courses_and_enrollments.sql`, затем `database/02_sample_data.sql`.
4. Настройки подключения к учебной базе находятся в `core.php`.

## Файлы

- `core.php` — единое PDO-подключение, автозагрузка и HTML-экранирование.
- `app/Models` — сущности User, Course, Enrollment и Product.
- `app/Repositories` — SQL-запросы и преобразование строк в объекты.
- `app/Controllers` и `app/Views` — обработчики и страницы без дополнительных стилей.
- `public/index.php` — публичный маршрутизатор.
- `database` — схема курсов и записей, а также демонстрационные данные.

Главная показывает исходные списки студентов и товаров. Каталог курсов: `/?action=courses`. Страница записей пользователя: `/?action=enrollments&user_id=1`.
