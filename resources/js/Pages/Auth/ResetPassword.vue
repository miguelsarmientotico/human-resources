<template>
    <div>
        <div class="home-btn d-none d-sm-block">
            <a href="#" class="text-dark"><i class="mdi mdi-home-variant h2"></i></a>
        </div>
        <div class="account-pages my-4 pt-sm-4">
            <div class="container">
              <div class="row align-items-center justify-content-center mt-5">
                  <div class="col-md-8 col-lg-6 col-xl-5 ">
                      <div class="card">   
                        <div class="row ">
                            <div class="col-lg-12 mt-3">
                                <div class="text-center">
                                    <a href="#" class=" d-block auth-logo">
                                        <img src="https://cdn.jsdelivr.net/gh/unsa-cdn/static/sisadmision/sisadmision_morado_transparente.png" alt="" height="140" class="mx-auto logo logo-dark">
                                    </a>
                                </div>
                            </div>
                        </div>
                          <div class="card-body p-3"> 
                              <div class="p-2 ">
                                  <jet-validation-errors class="text-danger" />
                                  <form @submit.prevent="submit" >

                                      <div class="form-group">
                                          <label for="email">Correo electrónico de usuario</label>
                                          <input type="email" v-model="form.email" class="form-control" id="email" placeholder="Ingrese su correo electrónico">
                                      </div>

                                      <div class="form-group">
										  
                                          <label for="userpassword">Contraseña</label>
                                          <input type="password" v-model="form.password" class="form-control" id="userpassword" placeholder="Ingrese su contraseña">
                                      </div>
                                    <div class="form-group">
										  
                                          <label for="userpassword">Confirmar contraseña</label>
                                          <input type="password" v-model="form.password_confirmation" class="form-control" id="userpassword" placeholder="Ingrese su contraseña">
                                      </div>
                                     
                                      
                                      <div class="mt-3 text-center">
                                          <button class="btn btn-login col-12" type="submit">
											  <b-icon icon="lock" class="text-left"></b-icon>
											    Reset Password
											  </button>
                                      </div>
                                      
                                      <div v-if="$page.props.errorLoginMessage" class="mt-3">
                                          <p class="text-danger font-weight-bold">¡Acceso denegado!</p>
                                          <p class="text-danger">{{ $page.props.errorLoginMessage }}</p>
                                      </div>
                                      
                                      
                                  </form>
                                  
                                  <!-- <div class="mt-4 text-center">
                                      <p class="mb-0">Si no tiene correo institucional, no conoce su contraseña o tiene algún problema para ingresar, póngase en contacto con <a class="font-weight-medium text-primary"> soportecorreo@unsa.edu.pe </a> desde su correo particular.</p>

                                  </div> -->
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
    import JetLabel from '@/Jetstream/Label'
    import JetValidationErrors from '@/Jetstream/ValidationErrors'

    export default {
        components: {
            JetAuthenticationCard,
            JetAuthenticationCardLogo,
            JetButton,
            JetInput,
            JetLabel,
            JetValidationErrors
        },

        props: {
            email: String,
            token: String,
        },

        data() {
            return {
                form: this.$inertia.form({
                    token: this.token,
                    email: this.email,
                    password: '',
                    password_confirmation: '',
                })
            }
        },

        methods: {
            submit() {
                this.form.post(this.route('password.update'), {
                    onFinish: () => this.form.reset('password', 'password_confirmation'),
                })
            }
        }
    }
</script>
<style scoped>
    .btn-login, .btn-login:active, .btn-login:visited {
        background-color: #7e2525 !important;
        color: white;
    }
    .btn-login:hover{
        background-color: #af2828 !important;
        color: white;
    }
</style>