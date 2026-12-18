<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Home</title>
    <script src="https://unpkg.com/vue@3"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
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
            padding: 10px 15px;
            margin: 5px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div id="app" class="container">

    <h2>Home</h2>

    <label>Username</label>
    <input v-model="user.username" readonly>

    <label>Password</label>
    <input type="password" value="********" readonly>

    <button @click="ubah">Ubah</button>

    <button @click="logout">Logout</button>

</div>

<script>
const { createApp } = Vue;

createApp({

    data() {
        return {
            user: {}
        }
    },

    methods: {

        async checkLogin() {

            const response = await fetch('backend/me.php');

            if (!response.ok) {
                window.location.href = 'index.php';
                return;
            }

            const data = await response.json();
            this.user = data.user;
        },

        ubah() {
            window.location.href = 'edit.php';
        },

        async logout() {

            await fetch('backend/logout.php', {
                method: 'POST'
            });

            window.location.href = 'index.php';
        }

    },

    mounted() {
        this.checkLogin();
    }

}).mount('#app');
</script>

</body>
</html>