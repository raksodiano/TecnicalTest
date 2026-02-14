<template>
  <div class="auth-layout">
    <b-container fluid class="auth-container d-flex align-items-center justify-content-center">
      <router-view />
    </b-container>
  </div>
</template>

<style>
.auth-layout {
  height: 100vh;
  overflow: hidden;
}

.auth-container {
  height: 100%;
}
</style>
