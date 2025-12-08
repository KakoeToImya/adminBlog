<script setup>
    import { ref, onMounted } from 'vue';
    import { useRouter } from 'vue-router';
    import { useAuthStore } from '@/stores/auth';
    import axios from 'axios'

    const router = useRouter();
    const authStore = useAuthStore();
    const posts = ref([]);
    const stats = ref({
        posts: 0,
        users: 0,
    });

    onMounted(()=>{
        loadData();
    });

     async function loadData() {
        const [statsRes, postsRes] = await Promise.all([
            axios.get('/admin/stats'),
            axios.get('/admin/posts'),
        ]);
        
        stats.value = statsRes.data;
        posts.value = postsRes.data;
        
    }
    async function deletePost(post){
        if (confirm(`удалить пост "${post.title}"?`)) {
            await axios.delete(`/admin/posts/${post.id}`);
            posts.value = posts.value.filter(p => p.id !== post.id);
            const res = axios.get('/admin/stats');
            stats.value = res.data || { posts: 0, users: 0};
        }
    }

    async function logout(){
        if (confirm('выйти')) {
            await authStore.logout();
            router.push('/login');
        }
    }

    async function excel() {
        await axios.get('/admin/export',{
            responseType: 'blob',
        }).then((obj)=>{
            console.log(obj.data);
            const url = URL.createObjectURL(obj.data);
            const link = document.createElement('a');
            link.href= url;
            link.download ='posts.xlsx';
            document.body.appendChild(link);
            link.click();
            link.remove();
            URL.revokeObjectURL(url);
        });
        
    }
</script>

<template>
    <div class="dashboard">
        <div class="header">
            <div class="header-left">
                <h1>Админ панель</h1>
            </div>
            <div class="header-right">
                <button @click="logout" class="logout-btn">Выйти</button>
            </div>
        </div>

        <div class="content">
            <div class="stats">
                <h2>Статистика</h2>
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-value">{{ stats.posts }}</div>
                        <div class="stat-label">Постов</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-value">{{ stats.users }}</div>
                        <div class="stat-label">Пользователей</div>
                    </div>
                </div>
            </div>
            <div class="posts">
                <h2>Посты</h2>
                <div class="table-container">
                    <table class="posts-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Заголовок</th>
                                <th>Контент</th>
                                <th>Автор</th>
                                <th>кнопка</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="post in posts" :key="post.id">
                                <td class="id">{{ post.id }}</td>
                                <td class="title">{{ post.title }}</td>
                                <td class="excerpt">{{ post.excerpt }}...</td>
                                <td class="author">{{ post.author_name }}</td>
                                <td class="actions">
                                    <button @click="deletePost(post)" class="delete-btn">
                                        Удалить
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <a href="#" @click="excel">скачать</a>
            </div>
        </div>
    </div>
</template>

<style scoped>
    .dashboard {
        font-family: Arial, sans-serif;
        background: #f5f5f5;
        min-height: 100vh;
    }

    .header {
        background: white;
        padding: 15px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #ddd;
        width: 1200px;
        margin: 0 auto;
    }

    .header h1 {
        margin: 0;
        font-size: 24px;
        color: #333;
    }

    .header-right {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .logout-btn {
        padding: 8px 20px;
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
    }

    .logout-btn:hover {
        background: #c82333;
    }

    .content {
        width: 1200px;
        margin: 30px auto;
        padding: 0 40px;
    }

    .stats {
        margin-bottom: 40px;
    }

    .stats h2 {
        color: #333;
        margin-bottom: 20px;
        font-size: 20px;
    }

    .stats-grid {
        display: flex;
        gap: 30px;
    }

    .stat-item {
        flex: 1;
        background: white;
        padding: 25px;
        border: 1px solid #ddd;
        border-radius: 8px;
        text-align: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .stat-value {
        font-size: 36px;
        font-weight: bold;
        color: #007bff;
        margin-bottom: 10px;
    }

    .stat-label {
        color: #666;
        font-size: 16px;
    }

    .posts h2 {
        color: #333;
        margin-bottom: 20px;
        font-size: 20px;
    }

    .table-container {
        background: white;
        border: 1px solid #ddd;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .posts-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .posts-table th {
        background: #f8f9fa;
        padding: 15px;
        text-align: left;
        border-bottom: 2px solid #dee2e6;
        color: #495057;
        font-weight: bold;
    }

    .posts-table td {
        padding: 15px;
        border-bottom: 1px solid #eee;
        vertical-align: top;
    }

    .posts-table tr:hover {
        background: #f8f9fa;
    }

    .id {
        width: 60px;
        color: #666;
        font-weight: bold;
    }

    .title {
        width: 200px;
        font-weight: 500;
        color: #333;
    }

    .excerpt {
        width: 400px;
        color: #555;
        line-height: 1.4;
    }

    .author {
        width: 150px;
        color: #666;
    }

    .date {
        width: 100px;
        color: #777;
        white-space: nowrap;
    }

    .actions {
        width: 100px;
        text-align: center;
    }

    .delete-btn {
        padding: 6px 12px;
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
    }

    .delete-btn:hover {
        background: #c82333;
    }
</style>