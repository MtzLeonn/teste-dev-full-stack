<template>
  <v-container>

    <!-- HEADER -->
    <v-row class="mb-4">
      <v-col>
        <h2 class="text-h5 font-weight-bold">Produtos</h2>
      </v-col>

      <v-col class="text-right">
        <v-btn color="primary" prepend-icon="mdi-plus" @click="openDialog">
          Novo Produto
        </v-btn>
      </v-col>
    </v-row>

    <!-- TABELA -->
    <v-card elevation="3" rounded="xl">
      <v-data-table
        :items="products"
        :headers="headers"
        class="elevation-0"
      >

        <!-- AÇÕES -->
        <template #item.actions="{ item }">
          <v-btn
            icon="mdi-pencil"
            variant="text"
            color="primary"
            @click="editProduct(item)"
          />

          <v-btn
            icon="mdi-delete"
            variant="text"
            color="red"
            @click="deleteProduct(item.id)"
          />
        </template>

      </v-data-table>
    </v-card>

    <!-- MODAL -->
    <v-dialog v-model="dialog" max-width="500">
      <v-card rounded="xl">

        <v-card-title class="text-h6">
          {{ form.id ? 'Editar Produto' : 'Novo Produto' }}
        </v-card-title>

        <v-card-text>

          <v-text-field
            v-model="form.nome"
            label="Nome"
            variant="outlined"
          />

          <v-text-field
            v-model="form.preco"
            label="Preço"
            type="number"
            variant="outlined"
          />

        </v-card-text>

        <v-card-actions>
          <v-spacer />

          <v-btn variant="text" @click="dialog = false">
            Cancelar
          </v-btn>

          <v-btn color="success" @click="saveProduct">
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
import { useRoute } from 'vue-router'

const route = useRoute()
const products = ref([])
const dialog = ref(false)

const form = ref({
  id: null,
  nome: '',
  preco: ''
})

const headers = [
  { title: 'ID', key: 'id' },
  { title: 'Nome', key: 'nome' },
  { title: 'Preço', key: 'preco' },
  { title: 'Ações', key: 'actions', sortable: false }
]

const fetchProducts = async () => {
  const res = await api.get(`/users/${route.params.id}/products`)
  products.value = res.data
}

onMounted(fetchProducts)

const openDialog = () => {
  form.value = { id: null, nome: '', preco: '' }
  dialog.value = true
}

const editProduct = (item) => {
  form.value = { ...item }
  dialog.value = true
}

const saveProduct = async () => {
  if (form.value.id) {
    await api.put(`/products/${form.value.id}`, form.value)
  } else {
   await api.post('/products', {
  ...form.value,
  user_id: route.params.id
})
  }

  dialog.value = false
  fetchProducts()
}

const deleteProduct = async (id) => {
  if (confirm('Deseja excluir?')) {
    await api.delete(`/products/${id}`)
    fetchProducts()
  }
}
</script>