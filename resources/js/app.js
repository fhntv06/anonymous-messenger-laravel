import './bootstrap';
import Vue from 'vue';

// Компонент формы сообщения
Vue.component('message-form', {
    template: `
        <div class="message-form">
            <h3>Отправить сообщение</h3>
            <form @submit.prevent="sendMessage">
                <div class="form-group">
                    <label>Ваш псевдоним:</label>
                    <input 
                        v-model="form.sender_pseudonym"
                        type="text" 
                        required 
                        maxlength="100"
                        placeholder="Введите ваш псевдоним"
                    >
                </div>
                
                <div class="form-group">
                    <label>Псевдоним получателя:</label>
                    <input 
                        v-model="form.receiver_pseudonym"
                        type="text" 
                        required 
                        maxlength="100"
                        placeholder="Введите псевдоним получателя"
                    >
                </div>
                
                <div class="form-group">
                    <label>Сообщение:</label>
                    <textarea 
                        v-model="form.message"
                        required 
                        maxlength="500"
                        placeholder="Введите сообщение (макс. 500 символов)"
                        rows="4"
                    ></textarea>
                    <div class="char-count">{{ form.message.length }}/500</div>
                </div>
                
                <div class="form-group">
                    <label>Файл (опционально):</label>
                    <input 
                        type="file"
                        @change="handleFileUpload"
                        ref="fileInput"
                    >
                    <small>Максимальный размер: 10MB</small>
                </div>
                
                <div class="form-group">
                    <label>Время самоуничтожения:</label>
                    <select v-model="form.expiration_time">
                        <option value="5min">5 минут</option>
                        <option value="30min">30 минут</option>
                        <option value="1hour">1 час</option>
                    </select>
                </div>
                
                <button 
                    type="submit" 
                    :disabled="loading || !isFormValid"
                    class="send-button"
                >
                    {{ loading ? 'Отправка...' : 'Отправить' }}
                </button>
            </form>
        </div>
    `,
    props: {
        loading: Boolean
    },
    data() {
        return {
            form: {
                sender_pseudonym: '',
                receiver_pseudonym: '',
                message: '',
                file: null,
                expiration_time: '5min'
            }
        }
    },
    computed: {
        isFormValid() {
            return this.form.sender_pseudonym && 
                   this.form.receiver_pseudonym && 
                   this.form.message &&
                   this.form.message.length <= 500
        }
    },
    methods: {
        handleFileUpload(event) {
            this.form.file = event.target.files[0]
        },
        sendMessage() {
            this.$emit('message-sent', { ...this.form })
            this.resetForm()
        },
        resetForm() {
            this.form.message = ''
            this.form.file = null
            this.$refs.fileInput.value = ''
        }
    }
});

// Компонент списка сообщений
Vue.component('message-list', {
    template: `
        <div class="message-list">
            <h3>Входящие сообщения</h3>
            
            <div class="receiver-input">
                <input 
                    v-model="receiverPseudonym"
                    type="text"
                    placeholder="Введите ваш псевдоним для просмотра сообщений"
                    @input="updateReceiver"
                >
            </div>
            
            <div v-if="loading && messages.length === 0" class="loading">
                Загрузка...
            </div>
            
            <div v-else-if="messages.length === 0" class="empty-state">
                Нет сообщений
            </div>
            
            <div v-else class="messages">
                <div 
                    v-for="message in messages" 
                    :key="message.id"
                    :class="['message-item', { unread: !message.is_read }]"
                    @mouseenter="markAsRead(message)"
                >
                    <div class="message-header">
                        <span class="sender">От: {{ message.sender_pseudonym }}</span>
                        <span class="time">{{ formatTime(message.created_at) }}</span>
                    </div>
                    
                    <div class="message-content">
                        {{ message.message }}
                    </div>
                    
                    <div v-if="message.has_file" class="file-attachment">
                        <button 
                            @click="downloadFile(message)"
                            class="download-btn"
                        >
                            📎 {{ message.file_name }}
                        </button>
                    </div>
                    
                    <div class="message-footer">
                        <span class="expires">Истекает: {{ formatExpiration(message.expires_at) }}</span>
                    </div>
                </div>
            </div>
            
            <div v-if="hasMore" class="load-more">
                <button 
                    @click="loadMore"
                    :disabled="loading"
                    class="load-more-btn"
                >
                    {{ loading ? 'Загрузка...' : 'Загрузить еще' }}
                </button>
            </div>
        </div>
    `,
    props: {
        messages: Array,
        loading: Boolean,
        hasMore: Boolean,
        currentPage: Number
    },
    data() {
        return {
            receiverPseudonym: ''
        }
    },
    methods: {
        updateReceiver() {
            this.$emit('receiver-changed', this.receiverPseudonym)
        },
        loadMore() {
            this.$emit('load-more')
        },
        markAsRead(message) {
            this.$emit('mark-read', message)
        },
        downloadFile(message) {
            this.$emit('download-file', message)
        },
        formatExpiration(expiresAt) {
            return new Date(expiresAt).toLocaleString('ru-RU')
        },
        formatTime(time) {
            return new Date(time).toLocaleString('ru-RU')
        }
    }
});

// Главное Vue приложение
new Vue({
    el: '#app',
    data: {
        messages: [],
        loading: false,
        sending: false,
        currentPage: 1,
        lastPage: 1,
        receiverPseudonym: ''
    },
    computed: {
        hasMore() {
            return this.currentPage < this.lastPage
        }
    },
    methods: {
        async loadMessages(page = 1) {
            if (!this.receiverPseudonym) return
            
            this.loading = true
            try {
                const response = await axios.get('/api/messages', {
                    params: {
                        receiver_pseudonym: this.receiverPseudonym,
                        page: page
                    }
                })
                
                if (page === 1) {
                    this.messages = response.data.data
                } else {
                    this.messages = [...this.messages, ...response.data.data]
                }
                
                this.currentPage = response.data.current_page
                this.lastPage = response.data.last_page
            } catch (error) {
                console.error('Error loading messages:', error)
                alert('Не удалось загрузить сообщения')
            } finally {
                this.loading = false
            }
        },
        
        async loadMoreMessages() {
            if (this.hasMore) {
                await this.loadMessages(this.currentPage + 1)
            }
        },
        
        async handleNewMessage(messageData) {
            this.sending = true
            try {
                const formData = new FormData()
                Object.keys(messageData).forEach(key => {
                    if (key === 'file' && messageData.file) {
                        formData.append('file', messageData.file)
                    } else {
                        formData.append(key, messageData[key])
                    }
                })
                
                await axios.post('/api/messages', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                })
                
                alert('Сообщение отправлено')
                
                // Если сообщение для текущего получателя, обновляем список
                if (messageData.receiver_pseudonym === this.receiverPseudonym) {
                    this.loadMessages(1)
                }
            } catch (error) {
                console.error('Error sending message:', error)
                alert('Не удалось отправить сообщение')
            } finally {
                this.sending = false
            }
        },
        
        async markAsRead(message) {
            if (!message.is_read) {
                try {
                    await axios.post(`/api/messages/${message.id}/read`)
                    message.is_read = true
                } catch (error) {
                    console.error('Error marking message as read:', error)
                }
            }
        },
        
        async downloadFile(message) {
            try {
                const response = await axios.get(`/api/messages/${message.id}/download`, {
                    responseType: 'blob'
                })
                
                const url = window.URL.createObjectURL(new Blob([response.data]))
                const link = document.createElement('a')
                link.href = url
                link.setAttribute('download', message.file_name)
                document.body.appendChild(link)
                link.click()
                link.remove()
                window.URL.revokeObjectURL(url)
            } catch (error) {
                console.error('Error downloading file:', error)
                alert('Не удалось скачать файл')
            }
        }
    }
});