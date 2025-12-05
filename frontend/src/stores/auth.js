import {ref} from 'vue';
import axios from 'axios';
import {defineStore} from 'pinia';


export const useAuthStore = defineStore('auth', ()=>{
    const user = ref('null');
    const token = ref(localStorage.getItem('token'));

    axios.defaults.baseURL = 'http://localhost:8000/api';
    if(token.value){
        axios.defaults.headers.common['Authorization'] = `Bearer ${token.value}`;
    }

    async function login(email, password){
        const response = await axios.post('/login',{email, password});
        token.value = response.data.token;
        user.value = response.data.user;
        localStorage.setItem('token',token.value);
        axios.defaults.headers.common['Authorization'] = `Bearer ${token.value}`;

        return {success: true};
    }

    async function logout() {
        try {
            if (token.value) {
                await axios.post('/logout')
            }
        } 
        finally{
            localStorage.removeItem('token')
            user.value = null
            token.value = null
            delete axios.defaults.headers.common['Authorization']
        }

    }

    function checkAuth() {
        if (!token.value) {
            return false;
        }
        try{
            const response = axios.get('/me');
            user.value = response.data;
            return true;
        }
        catch{
            logout();
            return false;
        }
    }

    return {user, token, login, logout, checkAuth};

});