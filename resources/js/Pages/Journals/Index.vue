<template>
  <div class="p-6">
    <h1 class="text-2xl font-bold">My Journal (test)</h1>
    <p class="mt-3">Welcome, <strong>{{ userEmail }}</strong>. This route is protected by auth.</p>
    <p class="mt-3 text-sm text-gray-600">If you are seeing this, auth is working 🎉</p>
  </div>
</template>

<script setup>
defineProps({
  userEmail: String
})
</script>
