<script setup lang="ts">
import Navigation from './components/Navigation.vue'

</script>

<template>
  <div class="min-h-screen bg-gray-200 flex flex-col">
    <Navigation/>
    <div class="p-4 flex flex-col items-center">
      <router-view></router-view>
    </div>
  </div>
</template>

<style scoped>

</style>
