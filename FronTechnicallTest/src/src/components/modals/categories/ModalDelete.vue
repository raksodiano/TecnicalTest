<template>
  <div>
        <b-modal
      id="delete-modal"
      ref="deleteModal"
      title="Confirmar eliminación"
      hide-footer
    >
      <div>
        <p>
          ¿Estás seguro de eliminar la categoría
          <strong>{{ categoryToDelete?.name }}</strong>?
        </p>

        <div class="d-flex justify-content-end mt-3">
          <b-button
            variant="secondary"
            class="mr-2"
            @click="$refs.deleteModal.hide()"
            :disabled="loadingDelete"
          >
            Cancelar
          </b-button>

          <b-button
            variant="danger"
            @click="confirmDelete"
            :disabled="loadingDelete"
          >
            {{ loadingDelete ? "Eliminando..." : "Eliminar" }}
          </b-button>
        </div>
      </div>
    </b-modal>
  </div>
</template>

<script>
export default {
  name: "ModalDeleteComponent",
  props: {
    categoryToDelete: {
      type: Object,
      default: null
    },
    loadingDelete: {
      type: Boolean,
      default: false
    }
  },
  methods: {
    confirmDelete() {
      this.$emit("confirm-delete");
    },
    show() {
      this.$refs.deleteModal.show();
    },
    hide() {
      this.$refs.deleteModal.hide();
    },
    confirm() {
      this.$emit("confirm");
    }
  }
}
</script>
