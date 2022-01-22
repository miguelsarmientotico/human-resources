<template>
    <admin-layout>
        <div class="card">
            <div class="card-header">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('dashboard')"
                            >Inicio</inertia-link
                        >
                    </li>
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('admin.colegios.index')"
                            >Lista de colegios</inertia-link
                        >
                    </li>
                    <li class="breadcrumb-item active">{{ accion }} colegio</li>
                </ol>
            </div>
            <div class="card-body">
                <b-form>
                    <!--<b-form-group
                        id="input-group-1"
                        label="Codigo:"
                        label-for="input-1"
                    >
                        <b-form-input
                            id="input-1"
                            v-model="form.codigo"
                            placeholder="Codigo"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div
                            v-if="$page.props.errors.codigo"
                            class="text-danger"
                        >
                            {{ $page.props.errors.codigo }}
                        </div>
                    </b-form-group>-->
                    <b-form-group
                        id="input-group-1"
                        label="Nombre:"
                        label-for="input-1"
                    >
                        <b-form-input
                            id="input-1"
                            v-model="form.nombre"
                            placeholder="Nombre"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div
                            v-if="$page.props.errors.nombre"
                            class="text-danger"
                        >
                            {{ $page.props.errors.nombre }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-7"
                        label="Código modular:"
                        label-for="input-7"
                    >
                        <b-form-input
                            id="input-7"
                            v-model="form.codigo_modular"
                            placeholder="Código modular"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                            type="number"
                        ></b-form-input>
                        <div
                            v-if="$page.props.errors.codigo_modular"
                            class="text-danger"
                        >
                            {{ $page.props.errors.codigo_modular }}
                        </div>
                    </b-form-group>
                    <b-form-group
                        id="input-group-2"
                        label="Tipo:"
                        label-for="input-2"
                    >
                        <b-form-select 
                            v-model="form.tipo"
                            :options="tipos" 
                            :disabled="accion == 'Mostrar'"
                        >
                            <template v-slot:first>
                                <option :value="null" disabled>Seleccione...</option>
                            </template>
                        </b-form-select>
                        <div v-if="$page.props.errors.tipo" class="text-danger">
                            {{ $page.props.errors.tipo }}
                        </div>
                    </b-form-group>
                    <!--<b-form-group
                        id="input-group-3"
                        label="Nivel:"
                        label-for="input-3"
                    >
                        <b-form-input
                            id="input-3"
                            v-model="form.nivel"
                            placeholder="SME/SMJ/PRO/NULL//SAD/SEA/SEM/A/3/S/SMA/COAR"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div
                            v-if="$page.props.errors.nivel"
                            class="text-danger"
                        >
                            {{ $page.props.errors.nivel }}
                        </div>
                    </b-form-group>-->
                    <!--<b-form-group
                        id="input-group-4"
                        label="Pais:"
                        label-for="input-4"
                    >
                        <b-form-input
                            id="input-4"
                            v-model="form.pais"
                            placeholder="3 digitos del pais"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.pais" class="text-danger">
                            {{ $page.props.errors.pais }}
                        </div>
                    </b-form-group>-->
                    <!--<b-form-group id="input-group-2" label="Documento de identidad:" label-for="input-2">
                        <b-form-select 
                            v-model="operadorForm.docu_tipo_id" 
                            :options="docu_tipos" 
                            size="sm" 
                            :disabled="accion == 'Mostrar'"
                        ></b-form-select>
                        <div v-if="$page.props.errors.docu_tipo_id" class="text-danger">
                            {{ $page.props.errors.docu_tipo_id }}
                        </div>                               
                    </b-form-group>-->
                    <!--<b-form-group
                        id="input-group-2"
                        label="Ubigeo:"
                        label-for="input-2"
                    >
                        <b-form-select
                            v-model="form.ubig_dire_id"
                            :options="ubigeos"
                            size="sm"
                            :disabled="accion == 'Mostrar'"
                        ></b-form-select>
                        <div
                            v-if="$page.props.errors.ubig_dire_id"
                            class="text-danger"
                        >
                            {{ $page.props.errors.ubig_dire_id }}
                        </div>
                    </b-form-group>-->
                    
                    <b-row>
                      <b-col cols="4">
                        <b-form-group
                          id="input-group-9"
                          label="Departamento:"
                          label-for="input-9"
                        >
                          <b-form-select id="input-9" v-model="departamento" :disabled="accion == 'Mostrar'">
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
                        </b-form-group>
                      </b-col>
                      <b-col cols="4">
                        <b-form-group
                          id="input-group-10"
                          label="Provincia:"
                          label-for="input-10"
                        >
                          <b-form-select id="input-10" v-model="provincia" :disabled="accion == 'Mostrar'">
                            <template v-slot:first>
                              <option :value="null" disabled>Seleccione...</option>
                            </template>
                            <option
                              v-for="prov in provincias"
                              :key="prov.id"
                              :value="prov.id"
                            >
                              {{ prov.description }}
                            </option>
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                      <b-col cols="4">
                        <b-form-group
                          id="input-group-11"
                          label="Distrito:"
                          label-for="input-11"
                        >
                          <b-form-select id="input-11" v-model="form.ubig_dire_id" :disabled="accion == 'Mostrar'">
                            <template v-slot:first>
                              <option :value="null" disabled>Seleccione...</option>
                            </template>
                            <option
                              v-for="dist in distritos"
                              :key="dist.id"
                              :value="dist.ubigeo"
                            >
                              {{ dist.description }}
                            </option>
                          </b-form-select>
                        </b-form-group>
                      </b-col>
                    </b-row>
                    
                    <b-form-group
                        id="input-group-5"
                        label="Ubigeo seleccionado:"
                        label-for="input-5"
                    >
                        <b-form-input
                            id="input-5"
                            v-model="form.ubig_dire_id"
                            placeholder="Ubigeo seleccionado"
                            autocomplete="off"
                            readonly
                        ></b-form-input>
                        <div
                            v-if="$page.props.errors.ubig_dire_id"
                            class="text-danger"
                        >
                            {{ $page.props.errors.ubig_dire_id }}
                        </div>
                    </b-form-group>
                    <b-button
                        v-if="accion == 'Crear'"
                        @click="registrar"
                        variant="success"
                    >
                        Registrar
                    </b-button>
                    <b-button
                        v-else-if="accion == 'Mostrar'"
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
                </b-form>
            </div>
        </div>
    </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
    name: "admin.colegios.mostrar",
    props: ["colegio", "departamentos"],
    components: {
        AdminLayout
    },
    data() {
        return {
            accion: "",
            form: this.colegio,
            tipos: [
                { value: 1, text: "Nacional" },
                { value: 2, text: "Parroquial" },
                { value: 3, text: "Particular" },
            ],
            departamento: null,
            provincia: null,
            provincias: [],
            distritos: [],
            page_created: true,
        };
    },
    created() {
        if (!this.colegio.codigo) {
            this.accion = "Crear";
            this.page_created = false;
        } else {
            this.completeData(this.colegio);
            this.accion = "Mostrar";
        }
    },
    methods: {
        completeData(data){
            this.departamento = data.departamento;
            this.provincia = data.provincia;
            this.form.ubig_dire_id = data.ubig_dire_id;
        },
        registrar() {
            this.$inertia.post(route("admin.colegios.store"), this.form);
        },
        actualizar() {
            this.$inertia.put(
                route("admin.colegios.update", [this.colegio.codigo]),
                this.form
            );
        },
        async loadProvincias(departamento_id) {
        let me = this;

        await axios
            .get(`api/ubigeos/${departamento_id}/provincias`)
            .then(function (response) {
            me.provincias = response.data;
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
            me.distritos = response.data;
            })
            .catch(function (error) {
            console.log(error);
            });
        },
    },
    watch: {
        departamento: function(val){
            if (val != null) {
                this.loadProvincias(val);
                if (!this.colegio.codigo){
                this.provincia = null;
                this.form.ubig_dire_id = null;
                }
            }
        },
        provincia: function(val){
            if (val != null) {
                this.loadDistritos(val);
                if (!this.colegio.codigo){
                this.form.ubig_dire_id = null;
                }
            }
        },
    }
};
</script>
