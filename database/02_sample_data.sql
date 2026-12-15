-- Safe to run more than once: do not duplicate the sample course titles or enrollments.
INSERT INTO courses (title, description, price)
SELECT 'Основы PHP', 'Введение в серверную разработку', 1500.00
WHERE NOT EXISTS (SELECT 1 FROM courses WHERE title = 'Основы PHP');

INSERT INTO courses (title, description, price)
SELECT 'MySQL для разработчика', 'Проектирование и запросы к БД', 1200.00
WHERE NOT EXISTS (SELECT 1 FROM courses WHERE title = 'MySQL для разработчика');

INSERT INTO courses (title, description, price)
SELECT 'Архитектура MVC', 'Разделение приложения на слои', 1800.00
WHERE NOT EXISTS (SELECT 1 FROM courses WHERE title = 'Архитектура MVC');

-- These two examples are inserted when the existing users table has at least two users.
INSERT IGNORE INTO enrollments (user_id, course_id, status)
SELECT u.id, c.id, 'active'
FROM users AS u
JOIN courses AS c ON c.title = 'Основы PHP'
WHERE u.id = (SELECT MIN(id) FROM users);

INSERT IGNORE INTO enrollments (user_id, course_id, status)
SELECT u.id, c.id, 'active'
FROM users AS u
JOIN courses AS c ON c.title = 'MySQL для разработчика'
WHERE u.id = (SELECT MIN(id) FROM users WHERE id > (SELECT MIN(id) FROM users));
