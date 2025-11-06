<script setup lang="ts">
import { ref, onMounted } from 'vue'
import axios from 'axios'
import CardContainer from './CardContainer.vue'

interface Ad {
  id: number
  text: string
  created_at: string
  updated_at: string
  clicks_count: number
  impression_count: number
}

const ads = ref<Ad[]>([])
const error = ref<string | null>(null)
const loading = ref<boolean>(true)

// Fetching Ads
const fetchAds = async () => {
  try {
    const response = await axios.get('https://localhost/api/v1/ads')
    loading.value = false
    ads.value = response.data.ads

  } catch (err: any) {
    error.value = err.message || 'Nie udało się pobrać danych'
  }
}

const formatDate = (dateStr: string) => {
  const date = new Date(dateStr)
  return date.toLocaleString()
}

onMounted(() => {
  fetchAds()
})
</script>

<template>
  <CardContainer class="p-1">
    <h2 class="text-2xl font-bold mb-4 text-violet-700 text-center">Advertisement List</h2>

    <!-- Table -->
    <table class="min-w-full border border-gray-400 rounded-lg overflow-hidden border ">
      <thead class="bg-violet-200">
        <tr>
          <th class="border px-4 py-2 text-left">Id</th>
          <th class="border px-4 py-2 text-left">Text</th>
          <th class="border px-4 py-2 text-left">Clicks</th>
          <th class="border px-4 py-2 text-left">Impressions</th>
          <th class="border px-4 py-2 text-left">Created At</th>
          <th class="border px-4 py-2 text-left">Links</th>
        </tr>
      </thead>
      <tbody>

        <!-- Ads -->
        <tr v-for="ad in ads" :key="ad.id" class="hover:bg-gray-50">
          <td class="border px-4 py-2">{{ ad.id }}</td>
          <td class="border px-4 py-2">{{ ad.text }}</td>
          <td class="border px-4 py-2">{{ ad.clicks_count }}</td>
          <td class="border px-4 py-2">{{ ad.impression_count }}</td>
          <td class="border px-4 py-2">{{ formatDate(ad.created_at) }}</td>
          <td class="border px-4 py-2">
            <a
              :href="`https://localhost/storage/ads/${ad.id}/index.html`"
              target="_blank"
            >
              <svg class="p-1 bg-violet-200 hover:bg-violet-700 hover:text-gray-100 rounded-md size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
              </svg>
            </a>
          </td>
        </tr>

      </tbody>
    </table>

    <div v-if="loading" class="text-violet-600 mt-4 flex flex-row justify-center items-center">
        <div class="p-2">Loading</div>
        <div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
            </svg>
        </div>

    </div>

    <!-- Error -->
    <div v-if="error" class="text-red-600 mt-4">
      API connection error: {{ error }}
    </div>
  </CardContainer>
</template>

<style scoped>
</style>
