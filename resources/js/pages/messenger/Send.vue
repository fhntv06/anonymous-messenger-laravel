<script setup lang="ts">
import { ref, reactive } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import axios from 'axios';
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';
import { dashboard, messenger } from '@/routes';

const { nickname: initialNickname } = defineProps({
    nickname: String,
})

const nickname = ref(initialNickname || '')
const sending = ref(false);
const message = ref({ value: { type: 'success', text: '' } });
let isShowResultMessage = false;

const form = reactive({
    receiver_nickname: '',
    content: '',
    file: null,
    expires_in: 5,
});

const expiryOptions = [
    { value: 5, label: '5 minutes' },
    { value: 30, label: '30 minutes' },
    { value: 60, label: '1 hour' },
];

const handleFileUpload = (event: EventTarget) => {
    form.file = event.target.files[0];
};

const setShowResultMessage = (isShow: boolean) => {
    isShowResultMessage = isShow

    console.log({isShowResultMessage})
}
const showResultMessage = () => {
    setShowResultMessage(true)

    const timer = setTimeout(() => {
        setShowResultMessage(false)
        clearTimeout(timer)
    }, 1000)
}

const sendMessage = async () => {
    sending.value = true;

    try {
        const formData = new FormData();
        formData.append('receiver_nickname', form.receiver_nickname);
        formData.append('content', form.content);
        // @ts-ignore
        formData.append('expires_in', form.expires_in);

        if (form.file) {
            formData.append('file', form.file);
        }

        await axios.post('/api/messenger/send', formData, {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        });

        message.value = {
            type: 'success',
            text: 'Message sent successfully!',
        };

        // Reset form
        form.content = '';
        form.file = null;

        // @ts-ignore
        document.getElementById('file').value = '';

        showResultMessage()
    } catch (error) {
        message.value = {
            type: 'error',
            text:
                'Error sending message: ' +
                // @ts-ignore
                (error.response?.data?.message || error.message),
        };
    } finally {
        sending.value = false;
    }
};
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Messenger',
        href: messenger().url,
    },
];
</script>

<template>
    <Head title="Send message" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
                class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border"
            >
                <div
                    class="min-h-screen bg-gradient-to-br from-blue-500 to-purple-600 py-8"
                >
                    <div class="mx-auto max-w-4xl px-4">
                        <!-- Header -->
                        <div class="mb-8 text-center">
                            <h1 class="mb-2 text-4xl font-bold text-white">
                                Anonymous Messenger
                            </h1>
                            <p class="text-blue-100">
                                Send messages without revealing your identity
                            </p>
                        </div>

                        <!-- Navigation -->
                        <div class="mb-8 flex justify-center gap-4">
                            <Link
                                :href="'/messenger/' + nickname"
                                class="rounded-lg px-6 py-2 font-semibold text-white transition hover:bg-blue-50 bg-blue-800 pointer-events-none"
                            >
                                Send Message
                            </Link>
                            <Link
                                :href="'/messenger/' + nickname"
                                class="rounded-lg bg-white px-6 py-2 font-semibold text-blue-600 transition hover:bg-blue-50"
                            >
                                View Messages
                            </Link>
                        </div>

                        <!-- Send Message Form -->
                        <div class="mb-6 rounded-2xl bg-white p-6 shadow-xl">
                            <h2 class="mb-6 text-2xl font-bold text-gray-800">
                                Send Anonymous Message
                            </h2>

                            <form @submit.prevent="sendMessage" class="space-y-6">
                                <!-- Receiver Nickname -->
                                <div>
                                    <label
                                        for="receiver"
                                        class="mb-2 block text-sm font-medium text-gray-700"
                                    >
                                        Receiver Nickname:
                                    </label>
                                    <input
                                        id="receiver"
                                        v-model="form.receiver_nickname"
                                        type="text"
                                        required
                                        maxlength="50"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-transparent focus:ring-2 focus:ring-blue-500"
                                        placeholder="Enter receiver's nickname"
                                    />
                                </div>

                                <!-- Message Content -->
                                <div>
                                    <label
                                        for="content"
                                        class="mb-2 block text-sm font-medium text-gray-700"
                                    >
                                        Message:
                                    </label>
                                    <textarea
                                        id="content"
                                        v-model="form.content"
                                        required
                                        maxlength="500"
                                        rows="4"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-transparent focus:ring-2 focus:ring-blue-500"
                                        placeholder="Enter your message (max 500 characters)"
                                    ></textarea>
                                    <div class="mt-1 text-right text-sm text-gray-500">
                                        {{ form.content.length }}/500
                                    </div>
                                </div>

                                <!-- File Upload -->
                                <div>
                                    <label
                                        for="file"
                                        class="mb-2 block text-sm font-medium text-gray-700"
                                    >
                                        File (optional):
                                    </label>
                                    <input
                                        id="file"
                                        type="file"
                                        @change="handleFileUpload"
                                        class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-transparent focus:ring-2 focus:ring-blue-500"
                                    />
                                    <div
                                        v-if="form.file"
                                        class="mt-2 rounded-lg bg-blue-50 p-3"
                                    >
                                        <p class="text-sm text-blue-700">
                                            Selected file: {{ form.file.name }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Expiration Time -->
                                <div>
                                    <label
                                        class="mb-2 block text-sm font-medium text-gray-700"
                                    >
                                        Message expires in:
                                    </label>
                                    <div class="flex gap-6">
                                        <label
                                            v-for="option in expiryOptions"
                                            :key="option.value"
                                            class="flex items-center"
                                        >
                                            <input
                                                type="radio"
                                                v-model="form.expires_in"
                                                :value="option.value"
                                                class="mr-2 text-blue-600 focus:ring-blue-500"
                                            />
                                            <span class="text-gray-700">{{
                                                    option.label
                                                }}</span>
                                        </label>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <button
                                    type="submit"
                                    :disabled="sending"
                                    class="w-full rounded-lg bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-3 font-semibold text-white transition hover:from-blue-700 hover:to-purple-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                                >
                                    {{ sending ? 'Sending...' : 'Send Anonymous Message' }}
                                </button>
                            </form>

                            <!-- Success/Error Messages -->
                            <div
                                v-if="isShowResultMessage"
                                class="mt-4 rounded-lg p-4"
                                :class="
                        message.type === 'success'
                            ? 'bg-green-50 text-green-700'
                            : 'bg-red-50 text-red-700'
                    "
                            >
                                {{ message.text }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </AppLayout>
</template>
