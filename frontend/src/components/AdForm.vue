<script setup lang="ts">
import CardContainer from './CardContainer.vue'
import { ref } from 'vue'
import axios from 'axios'

const form = ref({
  text: '',
})
const file = ref(null)
const previewUrl = ref(null)
const loading = ref(false)
const success = ref('')
const serverError = ref('')
const errors = ref({})

const onFileChange = (e) => {
  const selected = e.target.files[0]
  if (selected) {
    file.value = selected
    if (selected.type.startsWith('image/')) {
      previewUrl.value = URL.createObjectURL(selected)
    } else {
      previewUrl.value = null
    }
  }
}

const resetForm = () => {
  form.value.text = ''
  file.value = null
  previewUrl.value = null
  success.value = ''
  serverError.value = ''
  errors.value = {}
}

const handleSubmit = async () => {
  loading.value = true
  success.value = ''
  serverError.value = ''
  errors.value = {}

  try {
    const data = new FormData()
    data.append('text', form.value.text)
    if (file.value) {
      data.append('file', file.value)
    }

    axios.defaults.baseURL = "https://localhost";
    axios.defaults.withCredentials = true;

    await axios.get('/sanctum/csrf-cookie');

    axios.interceptors.request.use(config => {
      const token = decodeURIComponent(
        document.cookie.split('; ')
          .find(row => row.startsWith('XSRF-TOKEN='))
          ?.split('=')[1]
      );
      if (token) {
        config.headers['X-XSRF-TOKEN'] = token;
      }
      return config;
    });

    const response = await axios.post('/api/v1/ads', data, {
      headers: { 
        'Content-Type': 'multipart/form-data',
        'Accept': 'application/json'
      }
    })

    resetForm()
    success.value = response.data.message
  } catch (err) {
    if (err.response?.status === 422) {
      errors.value = err.response.data.errors
    } else {
      serverError.value =
        err.response?.data?.message || 'Server Error.'
    }
  } finally {
    loading.value = false
  }
}
</script>

<template>
    <CardContainer>
  <form
    @submit.prevent="handleSubmit"
  >
    <h2 class="text-2xl font-semibold mb-2">Create Advertisement</h2>

    <!-- Text -->
    <div>
      <label for="text" class="block text-sm font-medium text-gray-700 mb-1">
        Text
      </label>
      <textarea
        id="text"
        v-model="form.text"
        rows="4"
        class="w-full rounded-lg border border-gray-300 p-3 focus:ring-2 focus:ring-indigo-400 focus:outline-none"
        placeholder="Input text ..."
      ></textarea>
      <p v-if="errors.text" class="text-red-600 text-sm mt-1">
        {{ errors.text[0] }}
      </p>
    </div>

    <!-- File -->
    <div>
      <label class="block text-sm font-medium text-gray-700 mb-1">
        File
      </label>
      <input
        type="file"
        @change="onFileChange"
        class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none p-2"
        accept=".jpg"
        required
      />
      <p v-if="errors.file" class="text-red-600 text-sm mt-1">
        {{ errors.file[0] }}
      </p>
    </div>

    <!-- Preview -->
    <div v-if="previewUrl" class="mt-2">
      <p class="text-sm text-gray-700 mb-1">Preview:</p>
      <img
        v-if="file && file.type.startsWith('image/')"
        :src="previewUrl"
        alt="Preview"
        class="w-[275px] object-cover rounded-lg border"
      />
      <p v-else class="text-sm text-gray-600">{{ file?.name }}</p>
    </div>

    <!-- Success & Errors -->
    <p v-if="success" class="text-green-600 text-sm my-2">{{ success }}</p>
    <p v-if="serverError" class="text-red-600 text-sm my-2">{{ serverError }}</p>

    <!-- Buttons -->
    <div class="flex justify-end gap-2 pt-2">
      <button
        type="button"
        @click="resetForm"
        class="px-4 py-2 text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-100"
      >
        Clear
      </button>
      <button
        type="submit"
        :disabled="loading"
        class="px-4 py-2 text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 disabled:opacity-50"
      >
        {{ loading ? 'Sending...' : 'Send' }}
      </button>
    </div>
  </form>
  </CardContainer>
</template>

