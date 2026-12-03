=== SecureForm Validator — Lesson 3.2.61 ===
Contributors: student
Tags: forms, validation, security, education
Requires at least: 6.0
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later

Учебный плагин для демонстрации клиентской и серверной валидации формы.

== Установка ==
1. Скопируйте папку secureform-validator в wp-content/plugins/.
2. Скопируйте assets/style.css и assets/app.js из корня проекта в папку плагина assets/.
3. Активируйте плагин в админ-панели WordPress → Плагины.
4. Создайте страницу и добавьте шорткод [secureform].

== Правила ==
Имя: обязательный текст 2–60 символов.
Email: обязательный корректный адрес, максимум 254 символа.
Сообщение: обязательный текст 10–2000 символов.
Скрытое поле website: honeypot, значение проверяется сервером.

== REST API ==
POST /wp-json/secureform/v1/submit
JSON: {"name":"Тест","email":"test@example.com","message":"Учебное сообщение"}
Сервер проверяет тип, формат, длину, honeypot, ограничивает частоту, очищает значения.
Данные не сохраняются и не отправляются по почте.

== Важно ==
Используйте только тестовые данные на разрешённом учебном WordPress стенде.