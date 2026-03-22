<template>
  <v-container>

    <!-- HEADER -->
    <v-row class="mb-4">
      <v-col>
        <h2 class="text-h5 font-weight-bold">Usuários</h2>
      </v-col>

      <v-col class="text-right">
        <v-btn color="primary" prepend-icon="mdi-plus" @click="openDialog">
          Novo Usuário
        </v-btn>
      </v-col>
    </v-row>

    <!-- TABELA -->
    <v-card elevation="3" rounded="xl">
      <v-data-table
        :items="users"
        :headers="headers"
        class="elevation-0"
      >

        <!-- AÇÕES -->
        <template #item.actions="{ item }">
          <v-btn
            icon="mdi-pencil"
            variant="text"
            color="primary"
            @click="editUser(item)"
          />

          <v-btn
            icon="mdi-delete"
            variant="text"
            color="red"
            @click="deleteUser(item.id)"
          />
        </template>

      </v-data-table>
    </v-card>

    <!-- MODAL -->
    <v-dialog v-model="dialog" max-width="500">
      <v-card rounded="xl">

        <v-card-title class="text-h6">
          {{ form.id ? 'Editar Usuário' : 'Novo Usuário' }}
        </v-card-title>

        <v-card-text>

          <v-text-field
            v-model="form.nome"
            label="Nome"
            variant="outlined"
          />

          <v-text-field
            v-model="form.cpf"
            label="CPF"
            variant="outlined"
          />

          <v-text-field
            v-model="form.email"
            label="Email"
            variant="outlined"
          />

          <v-text-field
            v-model="form.password"
            label="Senha"
            type="password"
            variant="outlined"
          />

        </v-card-text>

        <v-card-actions>
          <v-spacer />

          <v-btn variant="text" @click="dialog = false">
            Cancelar
          </v-btn>

          <v-btn color="success" @click="saveUser">
            Salvar
          </v-btn>

        </v-card-actions>

      </v-card>
    </v-dialog>

  </v-container>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api'

const users = ref([])
const dialog = ref(false)

const form = ref({
  id: null,
  nome: '',
  cpf: '',
  email: '',
  password: ''
})

const headers = [
  { title: 'Nome', key: 'nome' },
  { title: 'Email', key: 'email' },
  { title: 'Ações', key: 'actions' }
]

const loadUsers = async () => {
  const res = await api.get('/users')
  users.value = res.data
}

const openDialog = () => {
  form.value = {}
  dialog.value = true
}

const saveUser = async () => {
  if (form.value.id) {
    await api.put(`/users/${form.value.id}`, form.value)
  } else {
    await api.post('/users', form.value)
  }

  dialog.value = false
  loadUsers()
}

const editUser = (user) => {
  form.value = { ...user }
  dialog.value = true
}

const deleteUser = async (id) => {
  await api.delete(`/users/${id}`)
  loadUsers()
}

onMounted(loadUsers)
</script>