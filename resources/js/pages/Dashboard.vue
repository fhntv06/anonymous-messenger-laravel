<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 border-b-2 border-gray-300 pb-4 mb-8">
                Проanonymous-messenger-laravel
            </h1>

            <h2 class="text-2xl md:text-3xl font-semibold text-gray-800 mt-10 mb-4">
                Структура проекта
            </h2>
            <div class="bg-gray-100 p-6 rounded-lg font-mono text-sm md:text-base overflow-x-auto">
                anonymous-messenger-laravel /<br>
                ├── docker-compose.yml<br>
                ├── Dockerfile<br>
                ├── .env<br>
                ├── app/<br>
                ├── config/<br>
                ├── database/<br>
                ├── resources/<br>
                │ &nbsp;&nbsp; ├── js/<br>
                │ &nbsp;&nbsp; │ &nbsp;&nbsp; ├── app.js<br>
                │ &nbsp;&nbsp; │ &nbsp;&nbsp; └── components/<br>
                │ &nbsp;&nbsp; └── views/<br>
                ├── routes/<br>
                └── package.json
            </div>

            <h2 class="text-2xl md:text-3xl font-semibold text-gray-800 mt-10 mb-4">
                Деплой
            </h2>
            <p class="text-gray-700 mb-4 leading-relaxed">
                Вся подготовка проекта сведена в Dockerfile, но если что-то пошло не так, то Вам необходимо сделать следующее:
            </p>

            <p class="text-gray-700 mt-6 mb-2 font-medium">1. Инициализация миграции (таблиц):</p>
            <div class="bg-gray-900 text-green-400 p-4 rounded-lg mb-6 overflow-x-auto">
                <code>php artisan migrate:fresh</code><br>
                <code>php artisan migrate:fresh --seed</code>
            </div>

            <p class="text-gray-700 mt-6 mb-2 font-medium">2. Поднять Front-End:</p>
            <div class="bg-gray-900 text-green-400 p-4 rounded-lg mb-6 overflow-x-auto">
                <code>npm install</code><br>
                <code>npm run build</code>
            </div>

            <p class="text-gray-700 mb-4 leading-relaxed">
                При запуске Docker контейнеров сначала запустите контейнер с MySQL,
                т.к. в противном случае возникнет ошибка, когда контейнер с приложением не сможет соединиться с базой данных.
            </p>

            <p class="text-gray-700 mb-2">
                Проект запустится по адресу
                <a href="http://localhost:8000" class="text-blue-600 hover:text-blue-800 underline">http://localhost:8000</a>.
            </p>
            <p class="text-gray-700 mb-2">Зарегистрируйте своего пользователя и войдите в систему.</p>
            <p class="text-gray-700 mb-4">
                Приложение Anonymous-messenger доступно по адресу:
                <a href="http://localhost:8000/messenger" class="text-blue-600 hover:text-blue-800 underline">http://localhost:8000/messenger</a>.
            </p>
            <p class="text-gray-700 leading-relaxed">
                Обменивайтесь сообщениями с другим пользователем, которого укажете в строке
                <span class="font-semibold text-gray-900">Receiver Nickname</span>.
            </p>

            <h2 class="text-2xl md:text-3xl font-semibold text-gray-800 mt-10 mb-4">
                Тестирование
            </h2>
            <p class="text-gray-700 mb-4 leading-relaxed">
                В целях тестирования создана фабрика MessageFactory и сид MessageSeeder для создания мок данных.
            </p>

            <p class="text-gray-700 font-medium mt-6 mb-2">Данные первого пользователя:</p>
            <ul class="list-disc list-inside text-gray-700 mb-6 space-y-1">
                <li>логин user1</li>
                <li>почта user1@gmail.com</li>
                <li>пароль 123</li>
            </ul>

            <p class="text-gray-700 font-medium mt-6 mb-2">Данные второго пользователя:</p>
            <ul class="list-disc list-inside text-gray-700 mb-6 space-y-1">
                <li>логин user2</li>
                <li>почта user2@gmail.com</li>
                <li>пароль 123</li>
            </ul>

            <p class="text-gray-700 leading-relaxed">
                Также создана фабрика MessageFactory и сид MessageSeeder для создания мок данных сообщения для пользователей user1 и user2.
            </p>

            <h2 class="text-2xl md:text-3xl font-semibold text-gray-800 mt-10 mb-4">
                Поддержка
            </h2>
            <p class="text-gray-700 mb-4 leading-relaxed">
                В случае внесения изменений запустите локальный dev-server для Front-end командой:
            </p>
            <div class="bg-gray-900 text-green-400 p-4 rounded-lg overflow-x-auto">
                <code>npm run dev</code>
            </div>
        </div>
    </AppLayout>
</template>
