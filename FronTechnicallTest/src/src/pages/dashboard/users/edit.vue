<template>
  <div>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4>Editar Usuario</h4>

      <router-link to="/app/users">
        <b-button variant="secondary">
          Volver
        </b-button>
      </router-link>
    </div>

  <b-card>
    <b-alert
      v-for="(error, index) in formErrors"
      :key="index"
      show
      variant="danger"
      class="mb-2"
    >
      {{ error }}
    </b-alert>

    <form @submit.prevent="submitForm">

      <div class="form-group d-flex flex-wrap py-2">
        <label class="w-full text-left" for="name">Name</label>
        <input
          id="name"
          v-model="form.name"
          type="text"
          class="form-control"
          required
        />
      </div>

      <div class="form-group d-flex flex-wrap py-2">
        <label class="w-full text-left" for="email">Email</label>
        <input
          id="email"
          v-model="form.email"
          type="email"
          class="form-control"
          required
        />
      </div>
      
      <div class="form-group d-flex flex-wrap py-2">
        <label class="w-full text-left" for="password">Password</label>
        <input
          id="password"
          v-model="form.password"
          type="password"
          class="form-control"
          required
        />
      </div>

      <button class="btn btn-primary mt-3" :disabled="loading">
        {{ loading ? "Saving..." : "Save" }}
      </button>

    </form>
  </b-card>

  </div>
</template>

<script>
import { extractLaravelErrors } from "@/helpers/showErrors";
import api from "@/services/api";
export default {
  name: "EditUserComponent",

  data() {
    return {
      loading: false,
      form: {
        name: "",
        email: "",
        password: "",
      },
      formErrors: []
    };
  },

  mounted() {
    this.fetchUser();
  },

  methods: {
    async fetchUser() {
      const response = await api.get(`/api/users/${this.$route.params.id}`);
      this.form = response.data;
    },
    async submitForm() {
      this.loading = true;

      try {
        await api.put(`/api/users/${this.$route.params.id}`, {
          ... this.form,
        });

        this.$router.push("/app/users");
      } catch (error) {
        this.formErrors = extractLaravelErrors(error);
        console.error("Error creando usuario:", error.response?.data || error);
      } finally {
        this.loading = false;
      }
    }
  }
};
</script>
