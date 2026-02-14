<template>
  <div class="container">
    <h2>Edit Category</h2>

    <form @submit.prevent="submitForm">
      <div class="form-group d-flex flex-wrap py-2">
        <label class="w-full text-left" for="name">Name</label>
        <input id="name" v-model="form.name" type="text" class="form-control" required />
      </div>

      <div class="form-group d-flex flex-wrap py-2">
        <label class="w-full text-left" for="description">Description</label>
        <textarea id="description" v-model="form.description" class="form-control"></textarea>
      </div>

      <div class="form-group d-flex flex-wrap py-2">
        <label class="w-full text-left" for="status">Status</label>
        <select id="status" v-model="form.status" class="form-control">
          <option value="ENABLED">ENABLED</option>
          <option value="DISABLED">DISABLED</option>
        </select>
      </div>

      <button class="btn btn-primary mt-3">Save</button>
    </form>
  </div>
</template>

<script>
import api from "@/services/api";

export default {
  name: "EditCategoryPageComponent",
  data() {
    return {
      category: null,
      form: {
        label: "",
        name: "",
        description: "",
        status: "ENABLED",
      },
    };
  },
  mounted() {
    this.fetchCategory();
  },
  methods: {
    async fetchCategory() {
      const id = this.$route.params.id;
      const response = await api.get(`/api/categories/one/${id}`);
      this.category = response.data;
      this.form = {
        label: response.data.label,
        name: response.data.name,
        description: response.data.description,
        status: response.data.status
      };
    },
    async submitForm() {
      const id = this.$route.params.id;
      try {
        await api.put(`/api/categories/${id}`, {
          label: this.form.name,
          name: this.form.name,
          description: this.form.description,
          status: this.form.status
        });
        this.$router.push("/app/categories");
      } catch (error) {
        console.error(error);
      }
    },
  },
};
</script>
