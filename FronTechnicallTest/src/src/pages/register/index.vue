<template>
  <b-card
    title="Registro"
    class="p-4"
    style="max-width: 400px; width: 100%;"
  >
    <b-alert
      v-for="(error, index) in formErrors"
      :key="index"
      show
      variant="danger"
      class="mb-2"
    >
      {{ error }}
    </b-alert>

    <b-form @submit.prevent="register">
      <b-form-group label="Nombre">
        <b-form-input
          v-model="form.name"
          required
          placeholder="Ingrese su nombre"
        />
      </b-form-group>

      <b-form-group label="Email">
        <b-form-input
          v-model="form.email"
          type="email"
          required
          placeholder="Ingrese su email"
        />
      </b-form-group>

      <b-form-group label="Password">
        <b-form-input
          v-model="form.password"
          type="password"
          required
          placeholder="Ingrese su contraseña"
        />
      </b-form-group>

      <b-button type="submit" variant="success" block>
        Registrarse
      </b-button>

      <div class="text-center mt-3">
        ¿Ya tienes cuenta?
        <router-link to="/login">Iniciar sesión</router-link>
      </div>
    </b-form>
  </b-card>
</template>

<script>
import { extractLaravelErrors } from "@/helpers/showErrors";
import api from "@/services/api";

export default {
  name: "RegisterPageComponent",
  data() {
    return {
      form: {
        name: "",
        email: "",
        password: ""
      },
      formErrors: []
    };
  },
  methods: {
    async register() {
      this.loading = true;

      try {
        await api.post("/api/auth/register", {
          ... this.form,
        });

        this.$router.push("/login");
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


