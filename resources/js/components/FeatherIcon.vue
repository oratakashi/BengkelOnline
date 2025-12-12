<template>
  <i :data-feather="name" :class="className"></i>
</template>

<script setup>
import { onMounted, watch, ref } from 'vue';
import feather from 'feather-icons';

const props = defineProps({
  name: {
    type: String,
    required: true
  },
  className: {
    type: String,
    default: ''
  }
});

const iconRef = ref(null);

const updateIcon = () => {
  feather.replace();
};

onMounted(() => {
  updateIcon();
});

watch(() => props.name, () => {
  updateIcon();
});
</script>

