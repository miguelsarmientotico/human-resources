<template>
    <div style="background-color:#64001D; min-height: 101vh;">
        <div class="home-btn d-none d-sm-block">
            <a href="#" class="text-dark"><i class="mdi mdi-home-variant h2"></i></a>
        </div>
        <div class="account-pages my-0 pt-sm-4">
            <div class="container">
                <div class="row mt-5">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <a href="#" class="mb-4 d-block auth-logo">
                                <!-- <img src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/unsadenuncias/logounsadenuncias.png" alt="" height="85" class="logo logo-dark"> -->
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
                                    <h5 style="color:#380000; font-size: 1.125rem; font-style: bold; font-weight: 700; line-height: 24px;">Bienvenid@s</h5>
                                    <p style="color:#74788D; font-size: 1rem; font-weight: 550; line-height: 24px;">Inicie sesión para ingresar al SISTEMA DE <br> SUBDIRECCION DE RECURSOS HUMANOS.</p>
                                </div>
                                <div class="p-0 mt-3">
                                    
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
                                            <b-button size="lg" pill inline variant="danger" :href="`google`">
                                            <!-- <b-button size="lg" pill inline variant="danger" :href="`${app_url}/google`"> -->
                                                <b-icon icon="google"  ></b-icon>  Iniciar sesion con Google 
                                            </b-button>

                                        </div>
                                                <!-- <h5 class="font-size-14 mb-3 title login_redes_sociales p-1"></h5> -->
                                        
                                    </form>
                                    <div class="mt-0 text-center">
                                        <p style="font-size: 0.75rem; color:#495057;">Si no tiene correo institucional, no conoce su contraseña o tiene algún problema para ingresar, póngase en contacto con <a class="font-weight-medium text-primary"> soportecorreo@unsa.edu.pe </a> desde su correo particular.</p>

                                    </div>
                                </div>

                            </div>
                        </div>
                        <!-- <div style="margin-bottom: 2.5rem !important;"> -->
                            <!-- <p>SISTEMA DE SS © 2021. Elaborado con <i class="mdi mdi-heart text-danger"></i> por OUIS-UNSA</p> -->
                        <!-- </div>  -->
                    </div>
                </div>
            </div>
            <!-- end container -->
        </div>
    </div>
    <!-- <jet-authentication-card>
        <template #logo>
            <jet-authentication-card-logo />
        </template>

        <jet-validation-errors class="mb-4" />

        <div v-if="status" class="mb-4 font-medium text-sm text-green-600">
            {{ status }}
        </div>

        <form @submit.prevent="submit">
            <div>
                <jet-label for="email" value="Email" />
                <jet-input id="email" type="email" class="mt-1 block w-full" v-model="form.email" required autofocus />
            </div>

            <div class="mt-4">
                <jet-label for="password" value="Password" />
                <jet-input id="password" type="password" class="mt-1 block w-full" v-model="form.password" required autocomplete="current-password" />
            </div>

            <div class="block mt-4">
                <label class="flex items-center">
                    <jet-checkbox name="remember" v-model="form.remember" />
                    <span class="ml-2 text-sm text-gray-600">Remember me</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-4">
                <inertia-link v-if="canResetPassword" :href="route('password.request')" class="underline text-sm text-gray-600 hover:text-gray-900">
                    Forgot your password?
                </inertia-link>

                <jet-button class="ml-4" :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                    Login
                </jet-button>
            </div>
        </form>
    </jet-authentication-card> -->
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
        color: #a6b0cf
    }
</style>