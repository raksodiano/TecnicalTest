<template>
  <div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4>Editar Post</h4>

      <router-link to="/app/posts">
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


      <form @submit.prevent="submit">

        <div class="form-group d-flex flex-wrap py-2">
          <label class="w-full text-left" for="title">Título</label>
          <input
            id="title"
            v-model="form.title"
            type="text"
            class="form-control"
            required
          />
        </div>

        <div class="form-group d-flex flex-wrap py-2">
          <label class="w-full text-left" for="content">Contenido</label>
          <textarea
            id="content"
            v-model="form.content"
            class="form-control"
            rows="6"
            required
          ></textarea>
        </div>

        <div class="form-group d-flex flex-wrap py-2">
          <label class="w-full text-left" for="category_select">Categoría</label>

          <div class="d-flex w-100">
            <select
              id="category_select"
              v-model="form.category_id"
              class="form-control mr-2"
            >
              <option :value="null">Seleccione</option>
              <option
                v-for="category in categories"
                :key="category.id"
                :value="category.id"
              >
                {{ category.label }}
              </option>
            </select>
          </div>
        </div>

        <div class="form-group d-flex flex-wrap py-2">
          <label class="w-full text-left" for="status">Estado</label>
          <select
            id="status"
            v-model="form.status"
            class="form-control"
            required
          >
            <option :value="null">Seleccione</option>
            <option
              v-for="status in statuses"
              :key="status.id"
              :value="status.id"
            >
              {{ status.label }}
            </option>
          </select>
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
  name: "EditPostComponent",

  data() {
    return {
      loading: false,
      selectedCategory: null,

      form: {
        title: "",
        content: "",
        category_id: null,
        status: null
      },

      categories: [],
      statuses: [
        { id: 'DRAFT', label: 'Borrador' },
        { id: 'PUBLISHED', label: 'Publicado' }
      ],

      formErrors: []
    };
  },

  computed: {
  selectedCategoriesObjects() {
    return this.categories.filter(c =>
      this.form.categories.includes(c.id)
    );
  }
},

  mounted() {
    this.fetchPost();
  },

  methods: {

    async fetchPost() {
      try {
        const res = await api.get(`/api/posts/${this.$route.params.id}`);

        this.form = {
          title: res.data.title,
          content: res.data.content,
          category_id: res.data.category_id,
          status: res.data.status
        }
      } catch (error) {
        this.formErrors = extractLaravelErrors(error);
      }
      finally {
        this.fetchCategories();
      }

    },

    async fetchCategories() {
      const res = await api.get("/api/categories/list");
      this.categories = res.data;
    },

    async submit() {
      this.loading = true;

      try {
        await api.put(`/api/posts/${this.$route.params.id}`, this.form);
        this.$router.push("/app/posts");
      } catch (e) {
        this.formErrors = extractLaravelErrors(e);
      } finally {
        this.loading = false;
      }
    },

    addCategory() {
      if (!this.selectedCategory) return;

      if (!this.form.categories.includes(this.selectedCategory)) {
        this.form.categories.push(this.selectedCategory);
      }

      this.selectedCategory = null;
    },

    removeCategory(id) {
      this.form.categories = this.form.categories.filter(c => c !== id);
    }
  }
};
</script>
