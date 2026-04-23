<script setup>
import { ref, watch, onMounted } from 'vue'
import { Link } from '@inertiajs/vue3'
import { useProductApi } from '@/composables/useProductApi'

const { products, categories, pagination, loading, fetchProducts, fetchCategories } = useProductApi()

const selectedCategory = ref('')
const searchQuery = ref('')
const currentPage = ref(1)
let debounceTimer = null

onMounted(() => {
    fetchCategories()
    fetchProducts()
})

watch(selectedCategory, () => {
    currentPage.value = 1
    fetchProducts({ 
        category_id: selectedCategory.value || undefined, 
        search: searchQuery.value || undefined,
        page: 1 
    })
})

watch(searchQuery, () => {
    currentPage.value = 1
    clearTimeout(debounceTimer)
    debounceTimer = setTimeout(() => {
        fetchProducts({ 
            category_id: selectedCategory.value || undefined, 
            search: searchQuery.value || undefined,
            page: 1 
        })
    }, 300)
})

const goToPage = (page) => {
    currentPage.value = page
    fetchProducts({ 
        category_id: selectedCategory.value || undefined,
        search: searchQuery.value || undefined,
        page 
    })
}
</script>

<template>
    <div class="container">
        <h1>Каталог товаров</h1>

        <div class="filters-section">
            <div class="search-wrapper">
                <input 
                    v-model="searchQuery"
                    type="text" 
                    placeholder="Поиск товаров..."
                    class="search-input"
                >
                <span v-if="searchQuery" class="search-clear" @click="searchQuery = ''">✕</span>
            </div>

            <select v-model="selectedCategory" class="category-select">
                <option value="">Все категории</option>
                <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                    {{ cat.name }}
                </option>
            </select>
        </div>

        <div v-if="loading" class="loading-state">
            <div class="spinner"></div>
            <p>Загрузка товаров...</p>
        </div>

        <div v-else-if="products.length === 0" class="empty-state">
            <p>😔 Товары не найдены</p>
        </div>

        <div v-else class="products-grid">
            <div v-for="product in products" :key="product.id" class="product-card">
                <span class="category">{{ product.category.name }}</span>
                <h2>{{ product.name }}</h2>
                <p>{{ product.description }}</p>
                <div class="footer">
                    <strong>{{ Number(product.price).toLocaleString('ru-RU') }} ₽</strong>
                    <Link :href="`/product/${product.id}`">Подробнее →</Link>
                </div>
            </div>
        </div>

        <div v-if="pagination && pagination.last_page > 1" class="pagination">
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