<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

defineProps({
  propertyId: Number
});

const form = useForm({
  rating: 5,
  comment: ''
});

const submit = () => {
  form.post(`/property/${propertyId}/review`, {
    onFinish: () => form.reset('comment')
  });
};
</script>

<template>
  <form @submit.prevent="submit" class="bg-white shadow rounded p-4 space-y-2">
    <div>
      <label class="block text-gray-700">Rating</label>
      <select v-model="form.rating" class="mt-1 w-full border rounded px-2 py-1">
        <option v-for="n in 5" :key="n" :value="n">{{ n }}</option>
      </select>
    </div>

    <div>
      <label class="block text-gray-700">Comment</label>
      <textarea v-model="form.comment" class="mt-1 w-full border rounded px-2 py-1"></textarea>
    </div>

    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
      Submit
    </button>
  </form>
</template>
