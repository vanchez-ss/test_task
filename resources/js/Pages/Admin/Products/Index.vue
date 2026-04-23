<script setup>
import { ref, onMounted } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import { useProductApi } from '@/composables/useProductApi'
import { useAuth } from '@/composables/useAuth'

const { products, pagination, loading, fetchProducts, deleteProduct } = useProductApi()
const { logout } = useAuth()

const showConfirm = ref(false)
const productToDelete = ref(null)
const currentPage = ref(1)

onMounted(() => fetchProducts())

const confirmDelete = (product) => {
    productToDelete.value = product
    showConfirm.value = true
}

const handleDelete = async () => {
    await deleteProduct(productToDelete.value.id)
    showConfirm.value = false
    fetchProducts()
}

const goToPage = (page) => {
    currentPage.value = page
    fetchProducts({ page })
}
</script>

<template>
    <div class="container">
        <header class="page-header">
            <h1>Управление товарами</h1>
            <div class="header-actions">
                <Link href="/admin/products/create" class="btn-primary">+ Добавить товар</Link>
                <button @click="logout" class="btn-logout">Выйти</button>
            </div>
        </header>

        <div v-if="loading">Загрузка...</div>

        <div v-else class="products-grid">
            <div v-for="product in products" :key="product.id" class="product-card">
                <span class="category">{{ product.category.name }}</span>
                <h2>{{ product.name }}</h2>
                <p>{{ product.description }}</p>
                <div class="footer">
                    <strong>{{ Number(product.price).toLocaleString('ru-RU') }} ₽</strong>
                    <div>
                        <Link :href="`/admin/products/${product.id}/edit`" class="btn-secondary">Редактировать</Link>
                        <button @click="confirmDelete(product)" class="btn-danger">Удалить</button>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="showConfirm" class="modal-overlay">
            <div class="modal-content">
                <h2>Подтверждение удаления</h2>
                <p>Удалить товар <strong>{{ productToDelete?.name }}</strong>?</p>
                <div class="button-group">
                    <button class="btn-confirm" @click="handleDelete">Да, удалить</button>
                    <button class="btn-cancel" @click="showConfirm = false">Отмена</button>
                </div>
            </div>
        </div>
        
        <div v-if="pagination" class="pagination">
            <button
                v-for="page in pagination.last_page"
                :key="page"
                @click="goToPage(page)"
                :class="{ active: page === pagination.current_page }"
            >
                {{ page }}
            </button>
        </div>
    </div>
</template>