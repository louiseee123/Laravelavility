<template>
  <v-container>
    <!-- Header bar -->
    <div class="header-bar">
      <h1 class="page-title">Products</h1>
      <AddProductModal />
    </div>
  </v-container>

  <!-- Table -->
  <div class="table-container">
    <table class="product-table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Description</th>
          <th>Color</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Created At</th>
          <th>Updated At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="product in products" :key="product.id">
          <td>{{ product.name }}</td>
          <td>{{ product.description }}</td>
          <td>{{ product.color }}</td>
          <td>{{ product.price }}</td>
          <td>{{ product.stock }}</td>
          <td>{{ new Date(product.created_at).toLocaleDateString() }}</td>
          <td>{{ new Date(product.updated_at).toLocaleDateString() }}</td>
          <td><v-btn class="delete-btn" @click="handleDelete(product.id)">Delete</v-btn></td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<style scoped>
/* 🔹 Page header bar */
.header-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 90%;
  max-width: 1000px;
  margin: 30px auto 10px auto;
}

/* 🔹 Page title */
.page-title {
  font-size: 1.8rem;
  font-weight: 700;
  color: #1f2937; /* neutral dark */
  margin: 0;
  letter-spacing: 0.5px;
}

/* 🔹 Table wrapper */
.table-container {
  display: flex;
  justify-content: center;
  margin-top: 10px;
}

/* 🔹 Product table */
.product-table {
  border-collapse: collapse;
  width: 90%;
  max-width: 1000px;
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 6px 24px rgba(0, 0, 0, 0.08);
}

/* Table header */
.product-table thead {
  background: linear-gradient(90deg, #2563eb, #1e40af);
  color: #fff;
  text-transform: uppercase;
  font-size: 13px;
  letter-spacing: 0.5px;
}

/* Table cells */
.product-table th,
.product-table td {
  padding: 14px 18px;
  text-align: left;
}

/* Row styling */
.product-table tbody tr {
  border-bottom: 1px solid #e5e7eb;
  transition: background 0.25s, transform 0.15s;
}

.product-table tbody tr:hover {
  background: #f9fafb;
  transform: scale(1.01);
}

/* Table text */
.product-table td {
  font-size: 15px;
  color: #374151;
}

/* 🔹 Buttons */
.delete-btn {
  background: #ef4444 !important;
  color: white !important;
  font-size: 13px;
  text-transform: none;
  padding: 6px 12px;
  border-radius: 6px;
  transition: background 0.2s;
}

.delete-btn:hover {
  background: #dc2626 !important;
}
</style>

<script setup> 
import axios from 'axios'
import { ref, onMounted } from 'vue'

const products = ref([])
const handleDelete = async (id) => {
  try {
    await axios.delete(`/api/delete/${id}`)
    // Refresh the product list after deletion
    fetchProducts()
  } catch (error) {
    console.error('Error deleting product:', error)
  }
}

const fetchProducts = async () => {
  try {
    const response = await axios.get('/api/products')
    products.value = response.data
  } catch (error) {
    console.error('Error fetching products:', error)
  }
}

onMounted(() => {
  fetchProducts()
})
</script>


