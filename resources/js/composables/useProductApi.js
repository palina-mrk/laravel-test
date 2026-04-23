import { ref } from 'vue';
import axios from 'axios';

export function useProductApi() {
    const loading = ref(false);
    const error = ref(null);

    async function fetchProducts(params = {}) {
        loading.value = true;
        error.value = null;
        try {
            const { data } = await axios.get('/api/products', { params });

            return data;
        } catch (e) {
            error.value = e.response?.data?.message ?? 'Не удалось загрузить товары.';

            throw e;
        } finally {
            loading.value = false;
        }
    }

    async function fetchProduct(id) {
        loading.value = true;
        error.value = null;
        try {
            const { data } = await axios.get(`/api/products/${id}`);

            return data.data;
        } catch (e) {
            if (e.response?.status === 404) {
                error.value = 'Товар не найден.';
            } else {
                error.value = e.response?.data?.message ?? 'Не удалось загрузить товар.';
            }

            throw e;
        } finally {
            loading.value = false;
        }
    }

    async function fetchCategories() {
        const { data } = await axios.get('/api/categories');

        return data.data;
    }

    async function createProduct(payload) {
        const { data } = await axios.post('/api/products', payload);

        return data.data;
    }

    async function updateProduct(id, payload) {
        const { data } = await axios.put(`/api/products/${id}`, payload);

        return data.data;
    }

    async function deleteProduct(id) {
        await axios.delete(`/api/products/${id}`);
    }

    return {
        loading,
        error,
        fetchProducts,
        fetchProduct,
        fetchCategories,
        createProduct,
        updateProduct,
        deleteProduct,
    };
}
