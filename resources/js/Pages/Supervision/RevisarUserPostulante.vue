<template>
    <admin-layout>
        <div class="card">
            <div class="card-header">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('dashboard')">Inicio</inertia-link>
                    </li>
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('supervision.busquedageneral')">Busqueda General</inertia-link>
                    </li>
                    <li class="breadcrumb-item active">
                        {{ accion }} Usuario-Postulante
                    </li>
                </ol>
            </div>
            <div class="card-body">
                <b-alert show variant="success" v-if="$page.props.successMessage">
          {{ $page.props.successMessage }}</b-alert
        >
        <b-alert show variant="danger" v-if="$page.props.errorMessage">
          {{ $page.props.errorMessage }}
        </b-alert>
                <b-form>
                    <fieldset class="mb-3">
				        <legend align="left">Información de usuario: </legend>
                        <b-row>
                            <b-col cols="2">
                                <b-form-group
                                    id="input-group-3"
                                    label="Documento:"
                                    label-for="input-3"
                                >
                                    <b-form-input
                                        id="input-3"
                                        v-model="usuario.ndoc"                       
                                        :disabled="accion == 'Mostrar'"

                                    ></b-form-input>                        
                                </b-form-group> 
                            </b-col>    
                            <b-col cols="4">
                                <b-form-group
                                    id="input-group-3"
                                    label="Correo:"
                                    label-for="input-3"
                                >
                                    <b-form-input
                                        id="input-3"
                                        v-model="usuario.email"                       
                                        :disabled="accion == 'Mostrar'"
                                    ></b-form-input>                        
                                </b-form-group> 
                            </b-col>    

                        </b-row>

                        <b-row>
                            <b-col cols="4">
                                <b-form-group
                                    id="input-group-1"
                                    label="Nombres:"
                                    label-for="input-1"
                                >
                                    <b-form-input
                                        id="input-1"
                                        v-model="usuario.firstname"
                                        :disabled="accion == 'Mostrar'"
                                    ></b-form-input>    
                                    <div v-if="$page.props.errors.firstname" class="text-danger">
                                        {{ $page.props.errors.firstname }}
                                    </div>                       
                                </b-form-group>
                            </b-col>
                            <b-col cols="4">
                                <b-form-group
                                    id="input-group-1"
                                    label="Apellido Paterno:"
                                    label-for="input-1"
                                >
                                    <b-form-input
                                        id="input-1"
                                        v-model="usuario.fathername"
                                        :disabled="accion == 'Mostrar'"
                                        
                                    ></b-form-input>                        
                                </b-form-group>
                            </b-col>
                            <b-col cols="4">
                                <b-form-group
                                    id="input-group-1"
                                    label="Apellido Materno:"
                                    label-for="input-1"
                                >
                                    <b-form-input
                                        id="input-1"
                                        v-model="usuario.mothername"
                                        :disabled="accion == 'Mostrar'"
                                        
                                    ></b-form-input>                        
                                </b-form-group>
                            </b-col>
                        </b-row>
                    </fieldset> 

                    <fieldset v-if="postulante">
				        <legend align="left">Información Postulante: </legend>
                        <b-row>
                            <fieldset class="mr-4 ml-4 w-100">
                                <legend align="left">Datos de dirección actual</legend>
                                <b-row>
                                    <b-col md="4">
                                        <b-form-group
                                        id="input-group-9"
                                        label="Departamento:"
                                        label-for="input-9"
                                        >
                                        <b-form-select id="input-9" 
                                        :disabled="accion == 'Mostrar'"
                                        v-model="postulante.direccion_departamento_id">
                                            <template v-slot:first>
                                            <option :value="null" selected disabled>
                                                Seleccione...
                                            </option>
                                            </template>
                                            <option
                                            v-for="dpto in departamentos"
                                            :key="dpto.id"
                                            :value="dpto.id"
                                            >
                                            {{ dpto.description }}
                                            </option>
                                        </b-form-select>
                                        <div
                                            class="alert alert-danger"
                                            role="alert"
                                            v-if="false"
                                        >
                                            Seleccione departamento
                                        </div>
                                        </b-form-group>
                                    </b-col>
                                    <b-col md="4">
                                        <b-form-group
                                        id="input-group-10"
                                        label="Provincia:"
                                        label-for="input-10"
                                        >
                                        <b-form-select id="input-10" 
                                        :disabled="accion == 'Mostrar'"
                                        v-model="postulante.direccion_provincia_id">
                                            <template v-slot:first>
                                            <option :value="null" disabled>Seleccione...</option>
                                            </template>
                                            <option
                                            v-for="prov in provincias_dir"
                                            :key="prov.id"
                                            :value="prov.id"
                                            >
                                            {{ prov.description }}
                                            </option>
                                        </b-form-select>
                                        <div
                                            class="alert alert-danger"
                                            v-if="false"
                                            role="alert"
                                        >
                                            Seleccione provincia
                                        </div>
                                        </b-form-group>
                                    </b-col>
                                    <b-col md="4">
                                        <b-form-group
                                        id="input-group-11"
                                        label="Distrito:"
                                        label-for="input-11"
                                        >
                                        <b-form-select id="input-11" 
                                        :disabled="accion == 'Mostrar'"
                                        v-model="postulante.ubig_dire_id">
                                            <template v-slot:first>
                                            <option :value="null" disabled>Seleccione...</option>
                                            </template>
                                            <option
                                            v-for="dist in distritos_dir"
                                            :key="dist.id"
                                            :value="dist.ubigeo"
                                            >
                                            {{ dist.description }}
                                            </option>
                                        </b-form-select>
                                        <div
                                            v-if="false"
                                            class="alert alert-danger"
                                            role="alert"
                                        >
                                            Seleccione distrito
                                        </div>
                                        </b-form-group>
                                    </b-col>
                                </b-row>
                                <b-row>
                                    <b-col cols="12">
                                        <b-form-group
                                            id="input-group-3"
                                            label="Direccion:"
                                            label-for="input-3"
                                        >
                                            <b-form-input
                                                id="input-3"
                                                v-model="postulante.direccion"                       
                                                :disabled="accion == 'Mostrar'"
                                            ></b-form-input>                        
                                        </b-form-group> 
                                    </b-col>    
                                </b-row>
                            </fieldset>
                        </b-row>
                        <b-row>    
                            <fieldset class="mr-4 ml-4 w-100">
                                <legend align="left">Datos de Nacimiento</legend>
                                <b-row>
                                    <b-col md="6">
                                        <b-form-group
                                        id="input-group-15"
                                        label="Fecha de Nacimiento:"
                                        label-for="input-15"
                                        >
                                        <b-form-datepicker
                                            id="example-datepicker"
                                            v-model="postulante.fnac"
                                            :disabled="accion == 'Mostrar'"
                                            :max="fecha_limite"
                                            locale="es"
                                        ></b-form-datepicker>
                                        </b-form-group>
                                    </b-col>
                                    <b-col cols="6">
                                        <b-form-group
                                            id="input-group-3"
                                            label="Ubigeo de Nacimiento:"
                                            label-for="input-3"
                                        >
                                            <b-form-input
                                                id="input-3"
                                                v-model="postulante.ubig_naci_id"                       
                                                :disabled="accion == 'Mostrar'"
                                                maxlength="6"
                                            ></b-form-input>                        
                                        </b-form-group> 
                                    </b-col>    
                                </b-row>
                            </fieldset>
                            
                            
                            <!-- <b-col cols="3" offset-lg="1">
                                <b-form-group id="input-group-6" label="Tiene especialidades:" label-for="input-6">
                                    <b-form-checkbox id="input-6" v-model="admision_escuela_form.estado_especialidad" name="check-button" :disabled="accion == 'Mostrar'" switch>
                                    </b-form-checkbox>
                                    <div v-if="$page.props.errors.estado_especialidad" class="text-danger">
                                        {{ $page.props.errors.estado_especialidad }}
                                    </div>                    
                                </b-form-group>
                            </b-col> -->
                        </b-row>
                        <b-row>
                            <fieldset class="mr-4 ml-4 w-100">
                                <legend align="left">Datos Colegio de Procedencia</legend>
                                <b-row>
                                    <b-col md="4">
                                        <b-form-group
                                        id="input-group-9"
                                        label="Departamento:"
                                        label-for="input-9"
                                        >
                                        <b-form-select id="input-9" 
                                        :disabled="accion == 'Mostrar'"
                                        v-model="postulante.colegio_departamento_id">
                                            <template v-slot:first>
                                            <option :value="null" selected disabled>
                                                Seleccione...
                                            </option>
                                            </template>
                                            <option
                                            v-for="dpto in departamentos"
                                            :key="dpto.id"
                                            :value="dpto.id"
                                            >
                                            {{ dpto.description }}
                                            </option>
                                        </b-form-select>
                                        <div
                                            class="alert alert-danger"
                                            role="alert"
                                            v-if="false"
                                        >
                                            Seleccione departamento
                                        </div>
                                        </b-form-group>
                                    </b-col>
                                    <b-col md="4">
                                        <b-form-group
                                        id="input-group-10"
                                        label="Provincia:"
                                        label-for="input-10"
                                        >
                                        <b-form-select id="input-10" 
                                        :disabled="accion == 'Mostrar'"
                                        v-model="postulante.colegio_provincia_id">
                                            <template v-slot:first>
                                            <option :value="null" disabled>Seleccione...</option>
                                            </template>
                                            <option
                                            v-for="prov in provincias_colegio"
                                            :key="prov.id"
                                            :value="prov.id"
                                            >
                                            {{ prov.description }}
                                            </option>
                                        </b-form-select>
                                        <div
                                            class="alert alert-danger"
                                            v-if="false"
                                            role="alert"
                                        >
                                            Seleccione provincia
                                        </div>
                                        </b-form-group>
                                    </b-col>
                                    
                                    <b-col md="4">
                                        <b-form-group
                                        id="input-group-11"
                                        label="Distrito:"
                                        label-for="input-11"
                                        >
                                        <b-form-select id="input-11" 
                                        :disabled="accion == 'Mostrar'"
                                        v-model="postulante.colegio_ubigeo">
                                            <template v-slot:first>
                                            <option :value="null" disabled>Seleccione...</option>
                                            </template>
                                            <option
                                            v-for="dist in distritos_colegio"
                                            :key="dist.id"
                                            :value="dist.ubigeo"
                                            >
                                            {{ dist.description }}
                                            </option>
                                        </b-form-select>
                                        <div
                                            v-if="false"
                                            class="alert alert-danger"
                                            role="alert"
                                        >
                                            Seleccione distrito
                                        </div>
                                        </b-form-group>
                                    </b-col>
                                </b-row>
                                <b-row >
                                    <b-col md="6" >
                                        <b-form-group
                                        id="input-group-25"
                                        label="Centro Educativo:"
                                        label-for="input-25"
                                        >
                                        <v-select
                                            id="input-25"
                                            :disabled="accion == 'Mostrar'"
                                            v-model="postulante.colegio_id"
                                            :options="colegios_api"
                                            label="nombre"
                                            value="codigo"
                                            key="id"
                                            :reduce="(colegio) => colegio.codigo"
                                            placeholder="Búsqueda por nombre del centro educativo"
                                        />
                                        <div
                                            v-if="false"
                                            class="alert alert-danger"
                                            role="alert"
                                        >
                                            Seleccione colegio
                                        </div>
                                        </b-form-group>
                                    </b-col> 
                                    <!-- <b-col md="6">
                                        <b-form-group
                                        id="input-group-25"
                                        label="Centro Educativo:"
                                        label-for="input-25"
                                        >
                                        <b-form-select id="input-25" v-model="postulante.colegio_id" disabled>
                                            <option :value="datos_siac.direccion_alumno.ccol" selected>
                                            {{ datos_siac.direccion_alumno.colegio.nombre }}
                                            </option>
                                        </b-form-select>
                                        </b-form-group>
                                    </b-col> -->
                                    <b-col md="6">
                                        <b-form-group
                                        id="input-group-26"
                                        label="Año de Egreso del colegio:"
                                        label-for="input-26"
                                        >
                                        <b-form-select
                                            :disabled="accion == 'Mostrar'"
                                            id="input-26"
                                            v-model="postulante.ano_egre"
                                            
                                        >
                                            <template v-slot:first>
                                            <option :value="null" disabled>Seleccione...</option>
                                            </template>
                                            <option v-for="(year, i) in getYears" :key="i" :value="year">
                                            {{ year }}
                                            </option>
                                        </b-form-select>
                                        <div v-if="false" class="alert alert-danger" role="alert">
                                            Seleccione año de egreso
                                        </div>
                                        </b-form-group>
                                    </b-col>
                                </b-row>
                            </fieldset>
                        </b-row>

                    </fieldset>                                  
                </b-form>
                <b-button
                    class="mx-4"
                    v-if="accion == 'Mostrar'"
                    @click="accion = 'Editar'"
                    variant="warning"
                    >Editar</b-button
                >
                <b-button
                    v-else-if="accion == 'Editar'"
                    @click="actualizar"
                    variant="success"
                >
                    Actualizar
                </b-button>
            </div>
        </div>
    </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
    name: "admin.admision_escuela.mostrar",
    props: ["usuario", "postulante","departamentos"],
    components: {
        AdminLayout
    },
    data() {
        return {
            accion: "",
            provincias_dir: [],
            distritos_dir: [],
            provincias_colegio: [],
            distritos_colegio: [],
           
            // provincias_nac: [],
            // distritos_nac: [],

            provincias_api: [],
            distritos_api: [],
            colegios_api: [],
            fecha_limite:new Date()
        };
    },
    async created() {
        this.accion = "Mostrar";

        this.load_fecha_limite();

        if(this.postulante.direccion_departamento_id!=null &&this.postulante.direccion_provincia_id!=null){
            await this.loadProvincias(this.postulante.direccion_departamento_id)
            this.provincias_dir= [...this.provincias_api];

            await this.loadDistritos(this.postulante.direccion_provincia_id);
            this.distritos_dir= [...this.distritos_api];                        
        }
        if(this.postulante.colegio_ubigeo){
            await this.loadColegios(this.postulante.colegio_ubigeo);
            await this.loadProvincias(this.postulante.colegio_departamento_id)
            this.provincias_colegio= [...this.provincias_api];

            await this.loadDistritos(this.postulante.colegio_provincia_id);
            this.distritos_colegio= [...this.distritos_api];      
        }
    },
    methods: {
        
        actualizar() {
            this.$inertia.post(route("supervision.update_usuario_postulante", [this.usuario.id]),{
                'usuario':this.usuario,
                'postulante':this.postulante
            });
        },
        load_fecha_limite(){
            const now = new Date();
            var maxDate = new Date(now.getFullYear() - 15, 12, 31);
            this.fecha_limite =
            maxDate.getFullYear() + "-" + maxDate.getMonth() + "-" + maxDate.getDate();
        },
        
        async loadProvincias(departamento_id) {
            let me = this;

            await axios
                .get(`api/ubigeos/${departamento_id}/provincias`)
                .then(function (response) {
                   me.provincias_api = response.data;
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        async loadDistritos(provincia_id) {
            let me = this;

            await axios
                .get(`api/ubigeos/${provincia_id}/distritos`)
                .then(function (response) {
                    me.distritos_api = response.data;
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
        async loadColegios(colegio_ubig) {
            let me = this;

            await axios
                .get(`api/colegios/in/${colegio_ubig}`)
                .then(function (response) {
                    me.colegios_api = response.data;
                })
                .catch(function (error) {
                    console.log(error);
                });
        },
    },   
    watch: {
        "postulante.direccion_departamento_id": async function (val) {
            if (val != null) {
                await this.loadProvincias(val);
                this.provincias_dir= [...this.provincias_api];

                // if (!this.page_created) {
                //     this.Prdir = null;
                //     this.form.ubig_dire_id = null;
                //     this.select_dpto_dir = false;
                // }
            }
        },
        "postulante.direccion_provincia_id": async function (val) {
            if (val != null) {
                await this.loadDistritos(val);
                this.distritos_dir= [...this.distritos_api];

                // if (!this.page_created) {
                // this.form.ubig_dire_id = null;
                // this.select_prov_dir = false;
                // }
            }
        },
        "postulante.colegio_departamento_id": async function (val) {
            if (val != null) {
                await this.loadProvincias(val);
                this.provincias_colegio= [...this.provincias_api];

                // if (!this.page_created) {
                //     this.Prdir = null;
                //     this.form.ubig_dire_id = null;
                //     this.select_dpto_dir = false;
                // }
            }
        },
        "postulante.colegio_provincia_id": async function (val) {
            if (val != null) {
                await this.loadDistritos(val);
                this.distritos_colegio= [...this.distritos_api];

                // if (!this.page_created) {
                // this.form.ubig_dire_id = null;
                // this.select_prov_dir = false;
                // }
            }
        },
       
        "form.ubig_naci_id"() {
            if (!this.page_created) {
                this.select_dist_nac = false;
            }
        },
        
        Cextranjero: function (val) {
            if (val) {
                this.form.colegio_id = '0000';
                this.form.ubig_colegio = '040101';
                
            } else {
                this.form.colegio_ext = null;
                this.Dedu = null;
                this.Predu = null;
                this.form.colegio_id = null;
                this.form.ubig_colegio = null;
            }
        },
        "postulante.colegio_ubigeo": function (val) {
            if (val != null) {
                this.loadColegios(val);
                // if (!this.page_created && !this.Cextranjero) {
                // this.form.colegio_id = null;
                // this.select_dist_edu = false;
                // }
            }
        },
        
    },
    computed: {
        getYears() {
            let currentYear = new Date().getFullYear();
            let initRange = currentYear - 50;
            var years = [];
            for (let i = currentYear; i >= initRange; i--) {
                years.push(i);
            }
            return years;
        },
    },
};
</script>
<style scoped>
fieldset {
	border-radius: 4px;
	border: 1px solid #ddd;
	background-color: #fff;
	padding: 15px;
	height: auto;
}

legend {
	background-color: #fff;
	border: 1px solid #ddd;
	border-radius: 4px;
	font-size: 16px;
	font-weight: 600;
	padding: 3px 5px 3px 7px;
	width: auto;
}
</style>