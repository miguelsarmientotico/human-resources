<template>
  <admin-layout>
    <b-card no-body>
      <div class="card-header">
        <!-- Holis -->
      </div>
    </b-card>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "admin.dashboard",
  components: {
    AdminLayout,
  },
  data() {
    return {
      renderKey: 1,
      modalidad: null,
    };
  },
  created() {

  },
  methods: {
    
  },
};
</script>
