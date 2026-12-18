<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <script src="https://unpkg.com/vue@3"></script>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            width: 320px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            padding: 10px;
            width: 48%;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div id="app" class="container">

    <h2>Login</h2>

    <form @submit.prevent="login">

        <label>Username</label>
        <input v-model="username" required>

        <label>Password</label>
        <input type="password" v-model="password" required>

        <button type="submit">Login</button>

        <button type="button" @click="registrasi">
            Registrasi
        </button>

    </form>

    <p>{{ info }}</p>

</div>

<script>
const { createApp } = Vue;

createApp({

    data() {
        return {
            username: '',
            password: '',
            info: ''
        }
    },

    methods: {

        registrasi() {
            window.location.href = 'register.php';
        },

        async login() {

            const response = await fetch('backend/login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    username: this.username,
                    password: this.password
                })
            });

            const data = await response.json();

            if (data.status === 'success') {
                window.location.href = 'home.php';
            } else {
                this.info = data.message;
            }
        }

    }

}).mount('#app');
</script>

</body>
</html>