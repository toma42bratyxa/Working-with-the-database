# 🖼️ PHP Image Gallery & Comments System

Учебный проект по разработке веб-галереи с системой комментариев, выполненный в рамках практической работы.

## 🚀 Основной функционал
* **Галерея:** Просмотр загруженных изображений всеми пользователями.
* **Загрузка файлов:** Авторизованные пользователи могут загружать изображения (с валидацией размера и типа файла).
* **Система комментариев:** Добавление комментариев к фото (только для авторизованных) и их просмотр.
* **Удаление:** Каскадное удаление данных. При удалении изображения автоматически удаляются связанные с ним файлы на диске и записи в БД.
* **Интерфейс:** Адаптивная верстка на Bootstrap 5 с обработкой ошибок.

## 🛠 Технологии
* **Backend:** PHP 8.x
* **Database:** MySQL (PDO)
* **Frontend:** HTML5, CSS3, Bootstrap 5, jQuery (CDN)
* **Auth:** PHP Sessions

## 📂 Структура проекта
```text
Working-with-the-database/
├── actions/             # Логика обработки форм (добавление, удаление)
├── config/              # Файлы конфигурации и подключение к БД
├── uploads/             # Папка для хранения изображений (физические файлы)
├── index.php            # Главная страница (интерфейс и галерея)
└── README.md            # Документация проекта

⚙️ Установка и запуск
Клонируйте репозиторий:

Bash
git clone [https://github.com/твой-логин/название-репо.git](https://github.com/твой-логин/название-репо.git)

Настройка базы данных:

Создайте базу данных в MySQL (например, gallery_db).

Импортируйте структуру таблиц из файла (или выполните SQL-запрос из раздела ниже).

Конфигурация:

Отредактируйте файл config/db.php, указав ваши данные для подключения к localhost.

Убедитесь, что у папки uploads/ есть права на запись (chmod 777 для Linux/Mac).

Имитация авторизации:

В учебных целях авторизация в проекте эмулируется через $_SESSION['user_id'] = 1 в файле конфигурации.

📊 Схема базы данных
SQL
CREATE TABLE images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    user_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    image_id INT NOT NULL,
    author_name VARCHAR(100) NOT NULL,
    text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (image_id) REFERENCES images(id) ON DELETE CASCADE
);
