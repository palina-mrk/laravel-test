import { computed, ref } from 'vue';
import axios from 'axios';
import { TOKEN_KEY } from '../bootstrap';

const token = ref(typeof localStorage !== 'undefined' ? (localStorage.getItem(TOKEN_KEY) ?? '') : '');

export function useAuth() {
    const isAuthenticated = computed(() => Boolean(token.value));

    function setToken(value) {
        const next = value ?? '';
        token.value = next;
        if (next) {
            localStorage.setItem(TOKEN_KEY, next);
        } else {
            localStorage.removeItem(TOKEN_KEY);
        }
    }

    async function login(email, password) {
        const { data } = await axios.post('/api/login', { email, password });
        setToken(data.token);

        return data;
    }

    async function logout() {
        try {
            if (token.value) {
                await axios.post('/api/logout');
            }
        } finally {
            setToken(null);
        }
    }

    return {
        token,
        isAuthenticated,
        setToken,
        login,
        logout,
    };
}
