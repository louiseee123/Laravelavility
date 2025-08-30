<template>
  <div>
    <!-- Open button -->
    <v-btn class="add-btn" @click="dialog = true">
      ➕ Add Product
    </v-btn>

    <!-- Modal -->
    <v-dialog v-model="dialog" max-width="500px">
      <v-card class="modal-card">
        <v-card-title class="modal-title">
          <span>Add Product</span>
        </v-card-title>

        <v-card-text>
          <v-text-field label="Product Name" v-model="product.name" outlined dense />
          <v-text-field label="Description" v-model="product.description" outlined dense />
          <v-text-field label="Color" v-model="product.color" outlined dense />
          <v-text-field label="Price" type="number" v-model="product.price" outlined dense />
          <v-text-field label="Stock" type="number" v-model="product.stock" outlined dense />
        </v-card-text>

        <v-card-actions class="modal-actions">
          <v-spacer></v-spacer>
          <v-btn class="cancel-btn" text @click="dialog = false">Cancel</v-btn>
          <v-btn class="save-btn" @click="saveProduct">Save</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </div>
</template>

<style scoped>
/* 🔹 Add Product button */
.add-btn {
  background: #22c55e !important; /* green */
  color: white !important;
  font-weight: 600;
  text-transform: none;
  border-radius: 8px;
  padding: 8px 18px;
  transition: background 0.2s;
}
.add-btn:hover {
  background: #16a34a !important;
}

/* 🔹 Modal card */
.modal-card {
  border-radius: 14px !important;
  box-shadow: 0 8px 28px rgba(0, 0, 0, 0.15) !important;
}

/* 🔹 Modal title */
.modal-title {
  font-size: 1.2rem;
  font-weight: 700;
  color: #1f2937;
  padding-bottom: 5px;
}

/* 🔹 Input fields */
.v-text-field {
  margin-bottom: 12px;
}

/* 🔹 Modal actions */
.modal-actions {
  padding: 12px 20px;
}

/* 🔹 Cancel button */
.cancel-btn {
  color: #6b7280 !important; /* gray */
  font-weight: 500;
  text-transform: none;
}

/* 🔹 Save button */
.save-btn {
  background: #2563eb !important; /* blue */
  color: white !important;
  font-weight: 600;
  text-transform: none;
  border-radius: 8px;
  padding: 6px 16px;
}
.save-btn:hover {
  background: #1e40af !important;
}
</style>

<script setup>
import { ref } from "vue"
import axios from "axios"

const dialog = ref(false)

const product = ref({
  name: "",
  description: "",
  color: "",
  price: null,
  stock: null,
})

const saveProduct = async () => {
  try {
    // Build FormData
    const formData = new FormData()
    formData.append("name", product.value.name)
    formData.append("description", product.value.description)
    formData.append("color", product.value.color)
    formData.append("price", product.value.price)
    formData.append("stock", product.value.stock)

    // Send request
    const response = await axios.post("/api/create", formData, {
      headers: {
        "Content-Type": "multipart/form-data",
      },
    })

    console.log("Product saved:", response.data)

    dialog.value = false
  } catch (error) {
    console.error("Error saving product:", error.response?.data || error.message)
  }
}
</script>
