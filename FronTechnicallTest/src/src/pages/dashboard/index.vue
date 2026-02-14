<template>
  <div>
    <h2 class="mb-4">Dashboard</h2>
    <p class="mb-4 text-muted">Bienvenido al sistema.</p>

    <b-row>
      <b-col md="4" class="mb-4">
        <b-card
          v-if="user.role === 'ADMIN'"
          title="Categorías"
          class="text-center shadow-sm"
        >
          <p>Administrar categorías del sistema</p>
          <router-link to="/app/categories">
            <b-button variant="primary" block>
              Ir a Categorías
            </b-button>
          </router-link>
        </b-card>
      </b-col>

      <b-col md="4" class="mb-4">
        <b-card
          title="Posts"
          class="text-center shadow-sm"
        >
          <p>Administrar publicaciones</p>
          <router-link to="/app/posts">
            <b-button variant="success" block>
              Ir a Posts
            </b-button>
          </router-link>
        </b-card>
      </b-col>

      <b-col v-if="user.role === 'ADMIN'" md="4" class="mb-4">
        <b-card
          title="Usuarios"
          class="text-center shadow-sm"
        >
          <p>Administrar usuarios del sistema</p>
          <router-link to="/app/users">
            <b-button variant="warning" block>
              Ir a Usuarios
            </b-button>
          </router-link>
        </b-card>
      </b-col>
    </b-row>
  </div>
</template>

<script>
export default {
  name: "DashboardPageComponent",
  data() {
    return {
      user: JSON.parse(localStorage.getItem("auth_user"))
    };
  }
};
</script>
