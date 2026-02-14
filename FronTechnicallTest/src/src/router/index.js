import auth from "@/services/auth";
import Vue from "vue";
import Router from "vue-router";

import AuthLayout from "@/layouts/AuthLayout.vue";
import MainLayout from "@/layouts/MainLayout.vue";

import Dashboard from "@/pages/dashboard/index.vue";
import Login from "@/pages/login/index.vue";
import Register from "@/pages/register/index.vue";

Vue.use(Router);

const router = new Router({
  mode: "history",
  routes: [
    {
      path: "/",
      redirect: "/login"
    },
    {
      path: "",
      component: AuthLayout,
      children: [
        {
          path: "login",
          name: "login",
          component: Login
        }
      ]
    },
    {
      path: "/register",
      component: AuthLayout,
      children: [
        {
          path: "",
          name: "register",
          component: Register
        }
      ]
    },
    {
      path: "/app",
      component: MainLayout,
      meta: { requiresAuth: true },
      children: [
        {
          path: "",
          name: "dashboard",
          component: Dashboard
        },
        {
          path: "categories",
          name: "categories",
          component: () => import("@/pages/dashboard/categories/index.vue"),
        },
        {
          path: "categories/create",
          name: "create-category",
          component: () => import("@/pages/dashboard/categories/create.vue")
        },
        {
          path: "categories/:id/edit",
          name: "edit-category",
          component: () => import("@/pages/dashboard/categories/edit.vue")
        },
        {
          path: "posts",
          name: "posts",
          component: () => import("@/pages/dashboard/posts/index.vue")
        },
        {
          path: "posts/create",
          name: "create-post",
          component: () => import("@/pages/dashboard/posts/create.vue")
        },
        {
          path: "posts/:id/edit",
          name: "edit-post",
          component: () => import("@/pages/dashboard/posts/edit.vue")
        },
        {
          path: "users",
          name: "users",
          component: () => import("@/pages/dashboard/users/index.vue")
        },
        {
          path: "users/create",
          name: "create-user",
          component: () => import("@/pages/dashboard/users/create.vue")
        },
        {
          path: "users/:id/edit",
          name: "edit-user",
          component: () => import("@/pages/dashboard/users/edit.vue")
        }
      ]
    },
    { path: "*", redirect: "/login" }
  ]
});

router.beforeEach((to, from, next) => {

  const isAuth = auth.isAuthenticated();

  // Si requiere auth y no está logueado
  if (to.meta.requiresAuth && !isAuth) {
    return next({
      path: "/login",
      query: { redirect: to.fullPath }
    });
  }

  // Si ya está logueado y quiere ir a login/register
  if ((to.path === "/login" || to.path === "/register") && isAuth) {
    return next("/app");
  }

  next();
});
export default router;
