// Sesión del admin: guarda el token del login, lo manda en cada petición
// y regresa al login cuando el servidor responde 401 (token vencido o inválido).
import axios from 'axios';

export function guardarSesion(token, usuario) {
    localStorage.setItem('token', token);
    localStorage.setItem('usuario', JSON.stringify(usuario));
}

export function cerrarSesion() {
    localStorage.removeItem('token');
    localStorage.removeItem('usuario');
}

// true si hay token y todavía no vence. Solo sirve para decidir qué pantalla mostrar:
// quien valida de verdad es el servidor, con la firma.
export function haySesion() {
    const token = localStorage.getItem('token');
    if (!token) return false;
    try {
        const datos = JSON.parse(atob(token.split('.')[1].replace(/-/g, '+').replace(/_/g, '/')));
        return datos.exp * 1000 > Date.now();
    } catch {
        return false;
    }
}

export function activarSesionEnAxios(router) {
    axios.interceptors.request.use((config) => {
        const token = localStorage.getItem('token');
        if (token) config.headers.Authorization = `Bearer ${token}`;
        return config;
    });

    axios.interceptors.response.use(
        (response) => response,
        (error) => {
            if (error.response?.status === 401) {
                cerrarSesion();
                if (router.currentRoute.value.meta.requiresAuth) router.push('/login');
            }
            return Promise.reject(error);
        }
    );
}