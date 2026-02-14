<template>
  <b-card
    title="Iniciar sesión"
    class="p-4"
    style="max-width: 400px; width: 100%;"
  >
    <b-form @submit.prevent="login">
      <b-form-group label="Email" label-for="email">
        <b-form-input
          id="email"
          v-model="form.email"
          type="email"
          required
          placeholder="Ingrese su email"
        />
        <span v-if="errors.email" class="text-danger">{{ errors.email }}</span>
      </b-form-group>

      <b-form-group label="Password" label-for="password">
        <b-form-input
          id="password"
          v-model="form.password"
          type="password"
          required
          placeholder="Ingrese su contraseña"
        />
        <span v-if="errors.password" class="text-danger">{{ errors.password }}</span>
      </b-form-group>

      <b-button type="submit" variant="primary" block class="mt-2">
        Ingresar
      </b-button>

      <div class="text-center mt-3">
        ¿No tienes cuenta?
        <router-link to="/register">Registrarse</router-link>
      </div>

    </b-form>
  </b-card>
</template>

<script>
import config from "@/config/config";
import api from "@/services/api";
import auth from "@/services/auth";

export default {
  name: "LoginPageComponent",
  data() {
    return {
      form: {
        email: "",
        password: ""
      },
      errors: {
        email: "",
        password: ""
      }
    };
  },
  methods: {
    async login() {

      this.errors = { email: "", password: "" };

      if (this.validateForm()) return;

      try {

        const response = await api.post("/oauth/token", {
          grant_type: "password",
          client_id: config.OAUTH_CLIENT_ID,
          client_secret: config.OAUTH_CLIENT_SECRET,
          username: this.form.email,
          password: this.form.password
        });

        const token = response.data.access_token;

        auth.token(token);

        const userResponse = await api.get("/api/auth/me");

        auth.login({
          token,
          user: userResponse.data
        });

        const redirect = this.$route.query.redirect || "/app";
        this.$router.push(redirect);

      } catch (error) {
        console.error(error);

        if (error.response && error.response.status === 400) {
          this.errors.password = "Credenciales incorrectas";
        }
      }
    },

    validateForm() {

      let hasError = false;

      if (!this.form.email) {
        this.errors.email = "El email es requerido";
        hasError = true;
      }

      if (!this.form.password) {
        this.errors.password = "La contraseña es requerida";
        hasError = true;
      }

      return hasError;
    }
  }
};

</script>


