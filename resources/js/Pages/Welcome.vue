<template>
    <div style="background-color: #64001D">
        <div class="account-pages my-4 pt-sm-4">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <a href="#" class="mb-4 d-block auth-logo">
                                <!--
                                <img src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/siscaja/siscaja_blanco_transparente.png" alt="" height="85" class="logo logo-dark"-->
                                <img src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/siscaja/siscaja_blanco_transparente.png" alt="" height="85" class="logo logo-light">
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row align-items-center justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card">   
                            <div class="card-body p-3"> 
                                <div class="text-center mt-2">
                                    <h5 style="font-style: bold; color: #380000; font-weight:700; line-height:26px; font-size:24px">Bienvenid@s</h5>
                                    <p style="font-style: bold; color: #74788D; font-weight:700; line-height:26px; font-size:16px">Inicie sesión para ingresar al SISTEMA DE SUBDIRECCION DE RECURSOS HUMANOS</p>
                                </div>
                                <div class="p-2 mt-3">
                                    
                                    <jet-validation-errors class="mb-4" />

                                    <form @submit.prevent="submit" class="d-none">

                                        <div class="form-group">
                                            <label for="email">Nombre de usuario</label>
                                            <input type="email" v-model="form.email" class="form-control" id="email" placeholder="Ingrese su correo electrónico">
                                        </div>

                                        <div class="form-group">
                                            <div class="float-right">
                                                <a v-if="canResetPassword" href="#" class="text-muted">¿Se te olvidó tu contraseña?</a>
                                            </div>
                                            <label for="userpassword">Contraseña</label>
                                            <input type="password" v-model="form.password" class="form-control" id="userpassword" placeholder="Ingrese su contraseña">
                                        </div>

                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" v-model="form.remember" class="custom-control-input" id="auth-remember-check">
                                            <label class="custom-control-label" for="auth-remember-check">Recuérdame</label>
                                        </div>
                                        
                                        <div class="mt-3 text-right">
                                            <button class="btn btn-primary w-sm waves-effect waves-light" type="submit">Iniciar sesión</button>
                                        </div>
                                       
                                        <div v-if="$page.props.errorLoginMessage" class="mt-3">
                                            <p class="text-danger font-weight-bold">¡Acceso denegado!</p>
                                            <p class="text-danger">{{ $page.props.errorLoginMessage }}</p>
                                        </div>
                                        
                                        <div class="mt-4 text-center">
                                            <p class="mb-0">¿No tienes una cuenta? <a href="#" class="font-weight-medium text-primary"> Regístrate ahora </a> </p>
                                        </div>
                                    </form>
                                    <form @submit.prevent="submit">
                                        <div class="m-4 text-center">
                                            <!-- <div class="signin-other-title">
                                                <h5 class="font-size-14 mb-3 title login_redes_sociales p-1">Iniciar sesión con</h5>
                                            </div> -->
                                            <b-button size="lg" pill inline variant="danger" :href="`${app_url}/google`">
                                                <b-icon icon="google"  ></b-icon>  Iniciar sesion con Google 
                                            </b-button>
                                        </div>
                                        <div v-if="$page.props.errorLoginMessage" class="mt-3">
                                            <p class="text-danger font-weight-bold">¡Acceso denegado!</p>
                                            <p class="text-danger">{{ $page.props.errorLoginMessage }}</p>
                                        </div>
                                        <h5 class="font-size-14 mb-3 title login_redes_sociales p-1"></h5>                                        
                                    </form>
                                    <div class="mt-4 text-center">
                                        <p class="mb-0">Si no tiene correo institucional, no conoce su contraseña o tiene algún problema para ingresar, póngase en contacto con 
                                            <a class="font-weight-medium text-primary"> soportecorreo@unsa.edu.pe </a> desde su correo particular.
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end container -->
        </div>
    </div>
</template>
<script>
    import JetAuthenticationCard from '@/Jetstream/AuthenticationCard'
    import JetAuthenticationCardLogo from '@/Jetstream/AuthenticationCardLogo'
    import JetButton from '@/Jetstream/Button'
    import JetInput from '@/Jetstream/Input'
    import JetCheckbox from '@/Jetstream/Checkbox'
    import JetLabel from '@/Jetstream/Label'
    import JetValidationErrors from '@/Jetstream/ValidationErrors'

    export default {
        components: {
            JetAuthenticationCard,
            JetAuthenticationCardLogo,
            JetButton,
            JetInput,
            JetCheckbox,
            JetLabel,
            JetValidationErrors
        },

        props: {
            canResetPassword: Boolean,
            status: String
        },

        data() {
            return {
                app_url: this.$root.app_url,
                form: this.$inertia.form({
                    email: '',
                    password: '',
                    remember: false
                })
            }
        },

        created() {
            let sitebody = document.body;
            sitebody.classList.add("authentication-bg")
        },  

        methods: {
            submit() {
                this.form
                    .transform(data => ({
                        ... data,
                        remember: this.form.remember ? 'on' : ''
                    }))
                    .post(this.route('login'), {
                        onFinish: () => this.form.reset('password'),
                    })
            }
        }
    }
</script>
<style scoped>
    .login_redes_sociales {
        color: red
    }
</style>