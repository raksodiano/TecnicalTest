<template>
  <div>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4>Categorías</h4>

      <router-link to="/app/categories/create">
        <b-button variant="primary">
          Nueva categoría
        </b-button>
      </router-link>
    </div>

    <b-card>
      <b-table
        :items="categories"
        :fields="fields"
        striped
        hover
        responsive
      >

        <template #cell(status)="row">
          <p class="text-uppercase mb-0">
            {{ row.item.status }}
          </p>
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

            <b-dropdown-item @click="editCategory(row.item)">
              Editar
            </b-dropdown-item>
            <b-dropdown-item @click="updateStatus(row.item)">
              {{ row.item.status === "ENABLED" ? "Desactivar" : "Activar" }}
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
      id="delete-modal"
      ref="deleteModal"
      title="Confirmar eliminación"
      :categoryToDelete="categoryToDelete"
      :loadingDelete="loadingDelete"
      @confirm-delete="confirmDelete"
    />

  </div>
</template>

<script>
import ModalDeleteComponent from "@/components/modals/categories/ModalDelete.vue";
import api from "@/services/api";

export default {
  name: "CategoriesPageComponent",
  components: {
    ModalDeleteComponent
  },
  data() {
    return {
      categories: [],
      fields: [
        { key: "label", label: "Label" },
        { key: "name", label: "Name" },
        { key: "description", label: "Descripción" },
        { key: "status", label: "Estado" },
        { key: "actions", label: "Opciones" }
      ],
      currentPage: 1,
      perPage: 15,
      totalRows: 0,
      categoryToDelete: null,
      loadingDelete: false
    };
  },

  watch: {
    currentPage() {
      this.fetchCategories();
    }
  },

  mounted() {
    this.fetchCategories();
  },

  methods: {
    async fetchCategories() {
      const response = await api.get("/api/categories", {
        params: {
          page: this.currentPage,
          per_page: this.perPage
        }
      });

      this.categories = response.data.data;
      this.totalRows = response.data.total;
    },

    editCategory(category) {
      this.$router.push(`/app/categories/${category.id}/edit`);
    },

    openDeleteModal(category) {
      this.categoryToDelete = category;
      this.$refs.deleteModal.show();
    },

    async confirmDelete() {
      if (!this.categoryToDelete) return;

      this.loadingDelete = true;

      try {
        await api.delete(`/api/categories/${this.categoryToDelete.id}`);

        this.$refs.deleteModal.hide();

        this.categories = this.categories.filter(
          (category) => category.id !== this.categoryToDelete.id
        );

        this.totalRows--;
      } catch (error) {
        console.error("Error eliminando:", error);
      } finally {
        this.loadingDelete = false;
        this.categoryToDelete = null;
      }
    },
    async updateStatus(category) {
      try {
        await api.put(`/api/categories/status/${category.id}`, {
          status: category.status === "ENABLED" ? "DISABLED" : "ENABLED"
        });
        category.status = category.status === "ENABLED" ? "DISABLED" : "ENABLED";
      } catch (error) {
        console.error("Error actualizando estado:", error);
      }
    }
  }
};
</script>
