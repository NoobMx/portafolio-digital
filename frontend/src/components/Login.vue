<template>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title text-center mb-4">Iniciar Sesión</h4>
                        
                        <form @submit.prevent="login">
                            <div class="mb-3">
                                <label for="user" class="form-label">Usuario:</label>
                                <input 
                                    id="user" 
                                    v-model="userName" 
                                    type="text" 
                                    class="form-control" 
                                    placeholder="Ej. admin" 
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña:</label>
                                <input 
                                    id="password" 
                                    v-model="password" 
                                    type="password" 
                                    class="form-control" 
                                    placeholder="Contraseña" 
                                    required
                                >
                            </div>

                            <div 
                                v-if="error" 
                                class="alert alert-danger alert-dismissible fade show mt-3" 
                                role="alert"
                            >
                                {{ msgError }}
                                <button type="button" class="btn-close" @click="error = false" aria-label="Close"></button>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mt-2" :disabled="enviando">
                                <template v-if="enviando">
                                    <span class="spinner-border spinner-border-sm me-2" role="status"></span>Verificando…
                                </template>
                                <template v-else>Entrar</template>
                            </button>
                            <p v-if="enviando && lento" class="text-muted small text-center mt-3 mb-0">
                                Despertando el servidor, puede tardar unos segundos…
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';
import { guardarSesion } from '../sesion';

export default {
    name: 'AppLogin',
    data() {
        return {
            userName: '',
            password: '',
            error: false,
            msgError: '',
            enviando: false,
            lento: false,
            // Apuntamos a la raíz de tu servidor PHP
            //basePath: 'http://localhost:9000/'
            basePath: window.location.hostname === 'localhost' 
                ? 'http://localhost:9000/' 
                : 'https://portafolio-digital-production.up.railway.app/'
        };
    },
    methods: {
        async login() {
            this.enviando = true;
            this.lento = false;
            const aviso = setTimeout(() => { this.lento = true; }, 4000);
            try {
                this.error = false;
                const response = await axios.post(this.basePath + 'auth.php', {
                    user: this.userName,
                    password: this.password
                }, {
                    headers: { 'Content-Type': 'application/json' }
                });
                if (response.data.success) {
                    //!localStorage.setItem('usuario', JSON.stringify(response.data.user));
                    guardarSesion(response.data.token, response.data.user);
                    this.$router.push('/admin');
                } else {
                    this.error = true;
                    this.msgError = response.data.message || 'Usuario o contraseña incorrectos';
                }
            } catch (error) {
                this.error = true;
                this.msgError = error.response?.data?.message || error.response?.data?.error || 'Error al conectar con el servidor';
                console.error(error);
            } finally {
                clearTimeout(aviso);
                this.enviando = false;
            }
        }
    }
}
</script>

<style scoped>
.card {
  border-radius: 10px;
  border: none;
}
</style>