# Проanonymous-messenger-laravel

## Структура проекта
anonymous-messenger-laravel /<br>
├── docker-compose.yml<br>
├── Dockerfile<br>
├── .env<br>
├── app/<br>
├── config/<br>
├── database/<br>
├── resources/<br>
│   ├── js/<br>
│   │   ├── app.js<br>
│   │   └── components/<br>
│   └── views/<br>
├── routes/<br>
└── package.json

## Деплой

Вся подготовка проекта сведена в Dockerfile, но если что-то пошло не так, то Вам необходимо сделать следующее:
1. Инициализация миграции (таблиц):  
`php artisan migrate:fresh`  
`php artisan migrate:fresh --seed`  


2. Поднять Front-End:  
`npm install`  
`npm run build`

При запуске Docker контейнеров сначала запустите контейнер с MySQL,
т.к. в противном случае возникнет ошибка, когда контейнер с приложением не сможет соединиться с базой данных.

Проект запустится по адресу http://localhost:8000.  
Зарегистрируйте своего пользователя и войдите в систему.  
Приложение Anonymous-messenger доступно по адресу: http://localhost:8000/messenger.  
Обменивайтесь сообщениями с другим пользователем, которого укажете в строке **Receiver Nickname**.

## Тестирование
В целях тестирования создана фабрика MessageFactory и сид MessageSeeder для создания мок данных.  
Данные первого пользователя:
- логин user1
- почта user1@gmail.com
- пароль 123

Данные второго пользователя:
- логин user2
- почта user2@gmail.com
- пароль 123

Также создана фабрика MessageFactory и сид MessageSeeder для создания мок данных сообщения для пользователей user1 и user2.

## Поддержка
В случае внесения изменений запустите локальный dev-server для Front-end командой:  
`npm run dev`  
