<template>
  <div class="w-full">
    <b-navbar variant="primary">
      <b-container>
        <b-navbar-brand>
          <router-link to="/app">
            <span style="color: #333">
              Mi App
            </span>
          </router-link>
        </b-navbar-brand>
        <b-navbar-nav class="ml-auto">
          <b-button size="sm" variant="light" @click="logout">
            Logout
          </b-button>
        </b-navbar-nav>
      </b-container>
    </b-navbar>

    <b-container class="mt-4">
      <router-view />
    </b-container>
  </div>
</template>

<script>
import auth from "@/services/auth";

export default {
  name: "MainLayoutComponent",
  methods: {
    logout() {
      auth.logout();
      this.$router.push("/login");
    }
  }
};
</script>
