<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { Head, Link } from '@inertiajs/vue3';
import axios from 'axios'
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard, messenger } from '@/routes/index.js';
import type { BreadcrumbItem } from '@/types';

const { nickname: initialNickname, messages: initialMessages } = defineProps({
    nickname: String,
    messages: Object
})

const nickname = ref(initialNickname || '')

const messages = ref(initialMessages || { data: [] })
const loading = ref(false)
const realTimeEnabled = ref(true)
let autoUpdateTimer = 0

const loadMessages = async (url = null) => {
    if (!nickname.value.trim()) return

    loading.value = true

    try {
        const response = await axios.get(url || `/api/messenger/${nickname.value}`)
        messages.value = response.data
    } catch (error) {
        console.error('Error loading messages:', error)
        messages.value = { data: [] }
    } finally {
        loading.value = false
    }
}

const autoUpdate = () => {
    autoUpdateTimer = setInterval(loadMessages, 2000)
}

const loadPage = (url) => {
    if (url) {
        loadMessages(url)
    }
}

const toggleRealTime = () => {
    // Real-time functionality would go here
    realTimeEnabled.value = !realTimeEnabled.value

    if (realTimeEnabled.value) {
        autoUpdate()
    } else {
        clearInterval(autoUpdateTimer)
    }
}

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    })
}

// Load messages if nickname is provided in props
onMounted(() => {
    if (initialNickname) {
        loadMessages()
    }
})

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Messenger',
        href: messenger().url,
    },
    {
        title: 'View messages',
    },
];
</script>
<template>
    <Head title="View messages" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="min-h-screen bg-gradient-to-br from-blue-500 to-purple-600 py-8">
            <div class="max-w-4xl mx-auto px-4">
                <!-- Header -->
                <div class="text-center mb-8">
                    <h1 class="text-4xl font-bold text-white mb-2">View Messages</h1>
                    <p class="text-blue-100">Enter your nickname to see received messages</p>
                </div>

                <!-- Navigation -->
                <div class="flex justify-center gap-4 mb-8">
                    <Link
                        href="/messenger/"
                        class="px-6 py-2 bg-white text-blue-600 rounded-lg font-semibold hover:bg-blue-50 transition"
                    >
                        Send Message
                    </Link>
                    <Link
                        :href="'/messenger/' + nickname"
                        class="rounded-lg px-6 py-2 font-semibold text-white transition hover:bg-blue-50 bg-blue-800 pointer-events-none"
                    >
                        View Messages
                    </Link>
                </div>

                <!-- Messages Container -->
                <div class="bg-white rounded-2xl shadow-xl p-6">
                    <!-- Nickname Input -->
                    <div class="mb-6">
                        <label for="nickname" class="block text-sm font-medium text-gray-700 mb-2">
                            Your Nickname:
                        </label>
                        <div class="flex gap-4">
                            <input
                                id="nickname"
                                v-model="nickname"
                                type="text"
                                class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                disabled
                            >
                            <button
                                @click="loadMessages"
                                :disabled="loading"
                                class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition disabled:opacity-50"
                            >
                                {{ loading ? 'Loading...' : 'Load Messages' }}
                            </button>
                        </div>
                    </div>

                    <!-- Messages List -->
                    <div v-if="messages.data && messages.data.length" class="space-y-4">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-800">
                                Messages for: <span class="text-blue-600">{{ nickname }}</span>
                            </h3>
                            <button
                                @click="toggleRealTime"
                                class="px-4 py-2 text-sm rounded-lg font-semibold transition"
                                :class="realTimeEnabled ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-green-100 text-green-700 hover:bg-green-200'"
                            >
                                {{ realTimeEnabled ? 'Stop Auto-Update' : 'Enable Auto-Update' }}
                            </button>
                        </div>

                        <!-- Messages -->
                        <div v-for="message in messages.data" :key="message.id" class="border-l-4 border-blue-500 bg-gray-50 p-4 rounded-r-lg">
                            <p class="text-gray-800 mb-3">{{ message.content }}</p>

                            <!-- File Attachment -->
                            <div v-if="message.file_path" class="mb-3">
                                <a
                                    :href="`/api/messenger/${message.id}/download`"
                                    target="_blank"
                                    class="inline-flex items-center gap-2 px-3 py-1 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    {{ message.file_original_name }}
                                </a>
                            </div>

                            <!-- Message Metadata -->
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>Received: {{ formatDate(message.created_at) }}</span>
                                <span>Expires: {{ formatDate(message.expires_at) }}</span>
                            </div>
                        </div>

                        <!-- Pagination -->
                        <div v-if="messages.links" class="flex justify-center items-center gap-4 mt-6">
                            <button
                                v-for="link in messages.links"
                                :key="link.label"
                                @click="loadPage(link.url)"
                                :disabled="!link.url || link.active"
                                class="px-4 py-2 rounded-lg font-semibold transition"
                                :class="link.active
                ? 'bg-blue-600 text-white'
                : link.url
                  ? 'bg-gray-200 text-gray-700 hover:bg-gray-300'
                  : 'bg-gray-100 text-gray-400 cursor-not-allowed'
              "
                                v-html="link.label"
                            ></button>
                        </div>
                    </div>

                    <!-- No Messages -->
                    <div v-else-if="messages.data && !messages.data.length" class="text-center py-8">
                        <p class="text-gray-500 text-lg">No messages found for this nickname</p>
                    </div>

                    <!-- Instructions -->
                    <div v-else class="text-center py-8">
                        <p class="text-gray-500">Enter your nickname to see received messages</p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

