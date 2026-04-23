<script setup>
import { ref, onMounted } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import { useProductApi } from '@/composables/useProductApi'
import { useAuth } from '@/composables/useAuth'

const props = defineProps({
    productId: [String, Number],
})

const { product, categories, loading, fetchProduct, fetchCategories, updateProduct } = useProductApi()
const { isAuthenticated, logout } = useAuth()

if (!isAuthenticated()) {
    router.visit('/admin/login')
}

const form = ref({
    name: '',
    category_id: '',
    description: '',
    price: '',
})

const errors = ref({})
const saving = ref(false)
const serverError = ref('')

onMounted(async () => {
    await Promise.all([
        fetchProduct(props.productId),
        fetchCategories(),
    ])
    // Заполняем форму данными товара
    form.value = {
        name: product.value.name,
        category_id: product.value.category_id,
        description: product.value.description ?? '',
        price: product.value.price,
    }
})

const validate = () => {
    errors.value = {}
    if (!form.value.name) errors.value.name = 'Название обязательно'
    if (!form.value.category_id) errors.value.category_id = 'Выберите категорию'
    if (!form.value.price || Number(form.value.price) <= 0)
        errors.value.price = 'Цена должна быть больше 0'
    return Object.keys(errors.value).length === 0
}

const submit = async () => {
    if (!validate()) return

    saving.value = true
    serverError.value = ''
    try {
        await updateProduct(props.productId, {
            ...form.value,
            price: Number(form.value.price),
        })
        router.visit('/admin/products')
    } catch (e) {
        if (e.response?.status === 422) {
            errors.value = e.response.data.errors
        } else if (e.response?.status === 403) {
            serverError.value = 'Нет доступа. Войдите снова.'
        } else {
            serverError.value = 'Что-то пошло не так. Попробуйте ещё раз.'
        }
    } finally {
        saving.value = false
    }
}
</script>

<template>
    <div class="container">
        <header class="page-header">
            <h1>Редактировать товар</h1>
            <div class="header-actions">
                <Link href="/admin/products" class="btn-secondary">← К списку</Link>
                <button @click="logout" class="btn-logout">Выйти</button>
            </div>
        </header>

        <div v-if="loading" class="loading">Загрузка данных...</div>

        <div v-else class="form-card">
            <div v-if="serverError" class="alert-error">{{ serverError }}</div>

            <div class="field">
                <label>Название <span class="required">*</span></label>
                <input
                    v-model="form.name"
                    type="text"
                    placeholder="Введите название товара"
                    :class="{ 'input-error': errors.name }"
                />
                <span v-if="errors.name" class="error-msg">{{ errors.name }}</span>
            </div>

            <div class="field">
                <label>Категория <span class="required">*</span></label>
                <select
                    v-model="form.category_id"
                    :class="{ 'input-error': errors.category_id }"
                >
                    <option value="">Выберите категорию</option>
                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                        {{ cat.name }}
                    </option>
                </select>
                <span v-if="errors.category_id" class="error-msg">{{ errors.category_id }}</span>
            </div>

            <div class="field">
                <label>Описание</label>
                <textarea
                    v-model="form.description"
                    rows="4"
                    placeholder="Введите описание товара"
                    :class="{ 'input-error': errors.description }"
                />
                <span v-if="errors.description" class="error-msg">{{ errors.description }}</span>
            </div>

            <div class="field">
                <label>Цена (₽) <span class="required">*</span></label>
                <input
                    v-model="form.price"
                    type="number"
                    min="0.01"
                    step="0.01"
                    placeholder="0.00"
                    :class="{ 'input-error': errors.price }"
                />
                <span v-if="errors.price" class="error-msg">{{ errors.price }}</span>
            </div>

            <div class="form-actions">
                <Link href="/admin/products" class="btn-secondary">Отмена</Link>
                <button @click="submit" :disabled="saving" class="btn-primary">
                    <span v-if="saving">Сохранение...</span>
                    <span v-else>Сохранить изменения</span>
                </button>
            </div>
        </div>
    </div>
</template>