<template>
  <div>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4>Usuarios</h4>

      <router-link to="/app/users/create">
        <b-button variant="primary">
          Nuevo usuario
        </b-button>
      </router-link>
    </div>

    <b-card>
      <b-table
        :items="users"
        :fields="fields"
        striped
        hover
        responsive
      >

        <template #cell(status)="row">
          <b-badge
            :variant="row.item.status === 'ACTIVE' ? 'success' : 'secondary'"
          >
            {{ row.item.status }}
          </b-badge>
        </template>

        <template #cell(actions)="row">
          <b-dropdown
            size="sm"
            variant="link"
            toggle-class="text-decoration-none"
            no-caret
            right
          >
            <template #button-content>
              ⋮
            </template>

            <b-dropdown-item @click="editUser(row.item)">
              Editar
            </b-dropdown-item>

            <b-dropdown-item
              class="text-danger"
              @click="openDeleteModal(row.item)"
            >
              Eliminar
            </b-dropdown-item>
          </b-dropdown>
        </template>

      </b-table>

      <div class="mt-3 d-flex justify-content-center">
        <b-pagination
          v-model="currentPage"
          :total-rows="totalRows"
          :per-page="perPage"
        />
      </div>
    </b-card>

    <ModalDeleteComponent
      ref="deleteModal"
      :categoryToDelete="userToDelete"
      :loadingDelete="loadingDelete"
      @confirm-delete="confirmDelete"
    />
  </div>
</template>

<script>
import ModalDeleteComponent from "@/components/modals/users/ModalDelete.vue";
import api from "@/services/api";

export default {
  name: "UsersPageComponent",
  components: { ModalDeleteComponent },

  data() {
    return {
      users: [],
      fields: [
        { key: "name", label: "Nombre" },
        { key: "email", label: "Email" },
        { key: "role", label: "Rol" },
        { key: "actions", label: "Opciones" }
      ],
      currentPage: 1,
      perPage: 10,
      totalRows: 0,
      userToDelete: null,
      loadingDelete: false
    };
  },

  watch: {
    currentPage() {
      this.fetchUsers();
    }
  },

  mounted() {
    this.fetchUsers();
  },

  methods: {
    async fetchUsers() {
      const response = await api.get("/api/users", {
        params: {
          page: this.currentPage,
          per_page: this.perPage,
          role: 'USER'
        }
      });

      this.users = response.data.data;
      this.totalRows = response.data.total;
    },

    editUser(user) {
      this.$router.push(`/app/users/${user.id}/edit`);
    },

    openDeleteModal(user) {
      this.userToDelete = user;
      this.$refs.deleteModal.show();
    },

    async confirmDelete() {
      if (!this.userToDelete) return;

      this.loadingDelete = true;

      try {
        await api.delete(`/api/users/${this.userToDelete.id}`);

        this.users = this.users.filter(
          user => user.id !== this.userToDelete.id
        );

        this.$refs.deleteModal.hide();
      } finally {
        this.loadingDelete = false;
        this.userToDelete = null;
      }
    }
  }
};
</script>
