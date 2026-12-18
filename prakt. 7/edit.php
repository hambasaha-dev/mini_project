<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil</title>
    <script src="https://unpkg.com/vue@3"></script>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            width: 350px;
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
            cursor: pointer;
        }
    </style>
</head>

<body>

<div id="app" class="container">

    <h2>Edit Profil</h2>

    <form @submit.prevent="simpan">

        <label>Username</label>

        <input v-model="username" readonly>

        <label>Email</label>

        <input type="email" v-model="email" required>

        <label>Password Lama</label>

        <input
            type="password"
            v-model="currentPassword"
            required
        >

        <label>Password Baru</label>

        <input
            type="password"
            v-model="newPassword"
            minlength="6"
            placeholder="Kosongkan jika tidak diganti"
        >

        <button type="submit">
            Simpan Perubahan
        </button>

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
            currentPassword: '',
            newPassword: '',
            info: ''
        }
    },

    methods: {

        async ambilData() {

            const response = await fetch('backend/me.php');

            if (!response.ok) {
                window.location.href = 'index.php';
                return;
            }

            const data = await response.json();

            this.username = data.user.username;
            this.email = data.user.email;
        },

        async simpan() {

            const response = await fetch(
                'backend/update_account.php',
                {
                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json'
                    },

                    body: JSON.stringify({
                        email: this.email,
                        current_password: this.currentPassword,
                        new_password: this.newPassword
                    })
                }
            );

            const data = await response.json();

            this.info = data.message;

            if (data.status === 'success') {

                setTimeout(() => {
                    window.location.href = 'home.php';
                }, 1500);

            }
        },

        kembali() {
            window.location.href = 'home.php';
        }

    },

    mounted() {
        this.ambilData();
    }

}).mount('#app');
</script>

</body>
</html>