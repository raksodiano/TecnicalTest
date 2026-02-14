import axios from "axios";
import config from "@/config/config";
import auth from "@/services/auth";
import router from "@/router";

const api = axios.create({
  baseURL: config.API_URL,
  headers: {
    Accept: "application/json",
    "Content-Type": "application/json"
  }
});

/*
|--------------------------------------------------------------------------
| Request Interceptor
|--------------------------------------------------------------------------
| Agrega automáticamente el Bearer token
*/
api.interceptors.request.use(config => {
  const token = auth.getToken();
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

/*
|--------------------------------------------------------------------------
| Response Interceptor
|--------------------------------------------------------------------------
| Si token expira → logout automático
*/
api.interceptors.response.use(
  response => response,
  error => {
    if (error.response && error.response.status === 401) {
      auth.logout();
      router.push("/login");
    }
    return Promise.reject(error);
  }
);

export default api;
