<script setup>
import FrontendLayout from '@/Layouts/FrontendLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

// Example data — replace with backend props
const { props } = usePage();

const property = props.property ?? {
  id: 1,
  title: 'Cozy Apartment in Downtown',
  description: '2 bed, 2 bath, 1000 sqft, modern amenities.',
  price: 1200,
  location: 'Kathmandu, Nepal',
  images: ['/images/property1.jpg'],
  roomsAvailable: 2,
  rating: 4.5
};

const landlord = props.landlord ?? {
  name: 'Mr. Sharma',
  rating: 4.7,
  totalReviews: 23
};

const reviews = props.reviews ?? [
  { id: 1, user: 'Tenant A', comment: 'Great place!', rating: 5 },
  { id: 2, user: 'Tenant B', comment: 'Nice landlord', rating: 4 },
];

const newReview = ref({ rating: 5, comment: '' });

const submitReview = () => {
  // Example Inertia post to backend
  console.log('Submitting review', newReview.value);
  newReview.value.comment = '';
  newReview.value.rating = 5;
};
</script>

<template>
  <Head title="Property Details" />

  <FrontendLayout>
    <!-- Property Images & Info -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="md:col-span-2 space-y-4">
        <img :src="property.images[0]" class="w-full h-64 object-cover rounded shadow" alt="Property Image" />
        
        <div class="bg-white p-4 rounded shadow">
          <h2 class="text-2xl font-semibold">{{ property.title }}</h2>
          <p class="text-gray-600 mt-1">{{ property.location }}</p>
          <p class="text-gray-800 font-bold mt-2">₹{{ property.price }}/month</p>
          <p class="mt-2 text-gray-700">{{ property.description }}</p>
          <p class="mt-2 text-gray-600">Rooms Available: {{ property.roomsAvailable }}</p>
          <p class="mt-2 text-gray-600">Rating: {{ property.rating }} ⭐</p>
        </div>
      </div>

      <!-- Landlord Info -->
      <div class="space-y-4">
        <div class="bg-white p-4 rounded shadow">
          <h3 class="text-lg font-semibold">{{ landlord.name }}</h3>
          <p class="text-gray-600">Rating: {{ landlord.rating }} ⭐</p>
          <p class="text-gray-600">Total Reviews: {{ landlord.totalReviews }}</p>
        </div>
      </div>
    </div>

    <!-- Reviews Section -->
    <div class="mt-8">
      <h2 class="text-xl font-semibold mb-4">Reviews</h2>
      
      <!-- List of reviews -->
      <div class="space-y-4">
        <div v-for="review in reviews" :key="review.id" class="bg-white p-4 rounded shadow">
          <div class="flex justify-between">
            <span class="font-semibold">{{ review.user }}</span>
            <span>{{ review.rating }} ⭐</span>
          </div>
          <p class="mt-1 text-gray-600">{{ review.comment }}</p>
        </div>
      </div>

      <!-- Review Form -->
      <div class="mt-4 bg-white p-4 rounded shadow">
        <h3 class="font-semibold text-gray-700 mb-2">Add a Review</h3>
        <div class="space-y-2">
          <div>
            <label class="block text-gray-700">Rating</label>
            <select v-model="newReview.rating" class="mt-1 w-full border rounded px-2 py-1">
              <option v-for="n in 5" :key="n" :value="n">{{ n }}</option>
            </select>
          </div>
          <div>
            <label class="block text-gray-700">Comment</label>
            <textarea v-model="newReview.comment" class="mt-1 w-full border rounded px-2 py-1"></textarea>
          </div>
          <button @click="submitReview" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
            Submit
          </button>
        </div>
      </div>
    </div>
  </FrontendLayout>
</template>
