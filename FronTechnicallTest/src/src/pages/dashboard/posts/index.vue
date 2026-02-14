<template>
  <div>

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3 class="mb-0">Posts</h3>

      <b-button
        variant="primary"
        @click="goToCreate"
      >
        Nuevo Post
      </b-button>
    </div>

    <!-- Grid -->
    <div class="row">
      <div
        v-for="post in posts"
        :key="post.id"
        class="col-md-4 mb-4"
      >
        <b-card
          :title="post.title"
          class="h-100 d-flex flex-column"
        >
          <p class="text-muted small mb-2">
            {{ post.user?.name }}
          </p>

          <p class="mb-3 flex-grow-1">
            {{ truncate(post.content) }}
          </p>

          <div class="mb-3">
            <b-badge
              :style="post.status === 'PUBLISHED' ? 'background-color: #28a745; color: white;' : 'background-color: #6c757d; color: white;'"
            >
              {{ post.status }}
            </b-badge>
          </div>

          <!-- Actions -->
          <div v-if="post.user.id === user.id || user.role === 'ADMIN'" class="d-flex gap-3 justify-content-center mt-auto">
            <b-button
              size="sm"
              variant="warning"
              @click="editPost(post.id)"
            >
              Editar
            </b-button>

            <b-button
              size="sm"
              variant="danger"
              @click="deletePost(post.id)"
            >
              Borrar
            </b-button>

            <b-button
              size="sm"
              variant="success"
              :disabled="post.status === 'PUBLISHED'"
              @click="publishPost(post.id)"
            >
              Publicar
            </b-button>
          </div>

        </b-card>
      </div>
    </div>

    <!-- Load More -->
    <div class="text-center mt-3">
      <b-button
        v-if="hasMore"
        variant="primary"
        @click="loadMore"
        :disabled="loading"
      >
        {{ loading ? "Cargando..." : "Cargar más" }}
      </b-button>

      <p v-else class="text-muted">
        No hay más registros
      </p>
    </div>

  </div>
</template>

<script>
import api from "@/services/api";
import auth from "@/services/auth";

export default {
  name: "PostsPageComponent",

  data() {
    return {
      posts: [],
      page: 1,
      perPage: 10,
      total: 0,
      loading: false,
      hasMore: true,
      user: auth.getUser()
    };
  },

  mounted() {
    this.fetchPosts();
  },

  methods: {
    goToCreate() {
      this.$router.push("/app/posts/create");
    },

    editPost(id) {
      this.$router.push(`/app/posts/${id}/edit`);
    },

    async deletePost(id) {
      if (!confirm("¿Seguro que deseas eliminar este post?")) return;

      try {
        await api.delete(`/api/posts/${id}`);
        this.posts = this.posts.filter(p => p.id !== id);
      } catch (error) {
        console.error("Error eliminando post:", error);
      }
    },

    async publishPost(id) {
      try {
        await api.put(`/api/posts/status/${id}`, {
          status: "PUBLISHED"
        });

        const post = this.posts.find(p => p.id === id);
        if (post) post.status = "PUBLISHED";

      } catch (error) {
        console.error("Error publicando post:", error);
      }
    },

    async fetchPosts() {
      if (this.loading) return;

      this.loading = true;

      try {
        const response = await api.get("/api/posts", {
          params: {
            page: this.page,
            per_page: this.perPage
          }
        });

        const data = response.data;
        this.posts = [...this.posts, ...data.data];
        this.total = data.total;

        if (this.posts.length >= this.total) {
          this.hasMore = false;
        }

      } catch (error) {
        console.error("Error cargando posts:", error);
      } finally {
        this.loading = false;
      }
    },

    loadMore() {
      this.page++;
      this.fetchPosts();
    },

    truncate(text, length = 120) {
      if (!text) return "";
      return text.length > length
        ? text.substring(0, length) + "..."
        : text;
    }
  }
};
</script>
