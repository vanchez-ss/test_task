import { ref } from 'vue'
import axios from 'axios'
import { router } from '@inertiajs/vue3'

const token = ref(localStorage.getItem('auth_token') || null)
const user = ref(null)

export function useAuth() {
    const login = async (email, password) => {
        const { data } = await axios.post('/api/login', { email, password })
        token.value = data.token
        localStorage.setItem('auth_token', data.token)
        axios.defaults.headers.common['Authorization'] = `Bearer ${data.token}`
        router.visit('/admin/products')
    }

    const logout = () => {
        token.value = null
        user.value = null
        localStorage.removeItem('auth_token')
        delete axios.defaults.headers.common['Authorization']
        router.visit('/')
    }

    const isAuthenticated = () => !!token.value

    if (token.value) {
        axios.defaults.headers.common['Authorization'] = `Bearer ${token.value}`
    }

    return { token, user, login, logout, isAuthenticated }
}