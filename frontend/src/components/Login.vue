<script setup>
    import {ref} from 'vue'
    import {useRouter} from 'vue-router'
    import { useAuthStore } from '@/stores/auth';

    const router =useRouter();
    const authStore = useAuthStore();
    const email = ref('');
    const password = ref('');

    async function login() {
        const result = await authStore.login(email.value, password.value);
        if(result.success){
            router.push('/');
        }
        else{
            console.log('ошибка в логине или пароле');
        }

    }

</script>

<template>
    <div class="enter">
        <h2>вход в админку</h2>

        <input type="text" v-model="email" placeholder="email" class="login">
        <input type="password" v-model="password" placeholder="password" class="login">

        <button @click="login()" class="login-btn">Войти</button>
    </div>
</template>

<style >
    .enter{
        padding: 20px;
        max-width: 400px; 
        margin: 100px auto;
    }
    .login{
        display: block;
        width: 100%; 
        margin: 10px 0; 
        padding: 10px;
    }
    .login-btn{
        padding: 10px 20px; 
        background: blue; 
        color: white; 
        border: none;
    }
</style>