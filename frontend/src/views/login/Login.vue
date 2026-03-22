<template>
  <v-container
    fluid
    class="d-flex align-center justify-center"
    style="height: 100vh; background: linear-gradient(135deg, #1e1e2f, #121212);"
  >
    <v-card
      width="400"
      elevation="12"
      class="pa-8 rounded-xl"
    >
      <v-card-title class="text-h5 text-center mb-6 font-weight-bold">
        Bem-vindo
      </v-card-title>

      <v-text-field
        v-model="email"
        label="Email"
        variant="outlined"
        prepend-inner-icon="mdi-email"
        class="mb-4"
      />

      <v-text-field
        v-model="password"
        label="Senha"
        type="password"
        variant="outlined"
        prepend-inner-icon="mdi-lock"
        class="mb-6"
      />

      <v-btn
        block
        color="primary"
        size="large"
        class="rounded-lg"
        @click="login"
      >
        Entrar
      </v-btn>
    </v-card>
  </v-container>
</template>

<script setup>
import { ref } from 'vue'
import api from '@/services/api'
import { useRouter } from 'vue-router'

const email = ref('')
const password = ref('')
const router = useRouter()

const login = async () => {
  try {
    const res = await api.post('/login', {
      email: email.value,
      password: password.value
    })

    localStorage.setItem('token', res.data.token)
    localStorage.setItem('user_id', res.data.user.id)

    router.push(`/users/${res.data.user.id}/products`)
  } catch {
    alert('Email ou senha incorretos')
  }
}
</script>