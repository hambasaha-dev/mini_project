<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi</title>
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

    <h2>Registrasi</h2>

    <form @submit.prevent="simpan">

        <label>Username</label>
        <input v-model="username" required>

        <label>Email</label>
        <input type="email" v-model="email" required>

        <label>Password</label>
        <input type="password" v-model="password"
               minlength="5" required>

        <button type="submit">Simpan</button>

        <button type="button" @click="kembali">
            Kembali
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
            email: '',
            password: '',
            info: ''
        }
    },

    methods: {

        async simpan() {

            const response = await fetch('backend/register.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    username: this.username,
                    email: this.email,
                    password: this.password
                })
            });

            const data = await response.json();

            this.info = data.message;

            if (data.status === 'success') {

                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 1500);

            }
        },

        kembali() {
            window.location.href = 'index.php';
        }

    }

}).mount('#app');
</script>

</body>
</html>