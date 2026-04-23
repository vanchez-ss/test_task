import { ref } from 'vue'
import axios from 'axios'

export function useProductApi() {
    const products = ref([])
    const product = ref(null)
    const categories = ref([])
    const pagination = ref(null)
    const loading = ref(false)
    const errors = ref({})

    const fetchProducts = async (params = {}) => {
        loading.value = true
        try {
            const { data } = await axios.get('/api/products', { params })
            products.value = data.data
            pagination.value = data.meta
        } finally {
            loading.value = false
        }
    }

    const fetchProduct = async (id) => {
        loading.value = true
        try {
            const { data } = await axios.get(`/api/products/${id}`)
            product.value = data.data
        } finally {
            loading.value = false
        }
    }

    const fetchCategories = async () => {
        const { data } = await axios.get('/api/categories')
        categories.value = data.data
    }

    const createProduct = async (form) => {
        errors.value = {}
        const { data } = await axios.post('/api/products', form)
        return data
    }

    const updateProduct = async (id, form) => {
        errors.value = {}
        const { data } = await axios.put(`/api/products/${id}`, form)
        return data
    }

    const deleteProduct = async (id) => {
        await axios.delete(`/api/products/${id}`)
    }

    return {
        products, product, categories, pagination,
        loading, errors,
        fetchProducts, fetchProduct, fetchCategories,
        createProduct, updateProduct, deleteProduct,
    }
}