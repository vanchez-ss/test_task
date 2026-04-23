<script setup>
import { ref } from 'vue'
import { useAuth } from '@/composables/useAuth'

const { login } = useAuth()

const form = ref({ email: '', password: '' })
const error = ref('')
const loading = ref(false)

const submit = async () => {
    loading.value = true
    error.value = ''
    try {
        await login(form.value.email, form.value.password)
    } catch {
        error.value = 'Неверный логин или пароль'
    } finally {
        loading.value = false
    }
}
</script>

<template>
    <div class="login-page">
        <div class="login-form">
            <h1>Вход в панель</h1>
            <div v-if="error" class="error">{{ error }}</div>
            <input v-model="form.email" type="email" placeholder="Email" />
            <input v-model="form.password" type="password" placeholder="Пароль" />
            <button @click="submit" :disabled="loading">
                {{ loading ? 'Вход...' : 'Войти' }}
            </button>
        </div>
    </div>
</template>