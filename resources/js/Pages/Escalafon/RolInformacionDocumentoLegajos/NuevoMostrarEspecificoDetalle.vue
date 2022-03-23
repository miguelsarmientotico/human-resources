<template>
  <admin-layout>
    <div class="card">
      <div class="card-body">
        <div>
          <b-card no-body>
            <b-tabs pills card vertical start v-model="tabIndex">
              <b-tab 
                title="Rol" 
                :disabled="rolTab()"
              >
                <b-form>
                  <b-form-group id="input-group-2" label="Seleccionar Rol:" label-for="input-2">
                    <b-form-select 
                      id="input-9" 
                      v-model="formRolInformacion.rol_usuario_id"
                      :disabled="accion == 'Mostrar'"
                    >
                      <template v-slot:first>
                        <option :value="null" selected >
                          Seleccione...
                        </option>
                      </template>
                      <option
                        v-for="rol_usuario in rol_usuarios"
                        :key="rol_usuario.id"
                        :value="rol_usuario.id"
                      >
                        {{ rol_usuario.nombre }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.institucion" class="text-danger">
                      {{ $page.props.errors.institucion }}
                    </div>
                  </b-form-group>

                  <b-button
                    v-if="accionRol == 'Crear'"
                    @click="registrar"
                    variant="success"
                  >
                    Siguiente
                  </b-button>
                  <b-button
                    v-else-if="accionRol == 'Mostrar'"
                    @click="accionRol = 'Editar'"
                    variant="warning"
                  >Editar</b-button
                >
                  <b-button
                    v-else-if="accionRol == 'Editar'"
                    @click="actualizarRol"
                    variant="success"
                  >
                    Actualizar
                  </b-button>
                </b-form>
              </b-tab>
              <b-tab 
                title="Informacion"
                :disabled="informacionTab()"
              >
                <b-form>
                  <b-form-group id="input-group-2" label="Codigo:" label-for="input-2">
                    <b-form-input
                      id="input-2" v-model="formInformacionRol.codigo"
                      placeholder="Codigo del Trabajador"
                      autocomplete="off"
                      :readonly="accion == 'Mostrar'"
                      :formatter="formatter"
                    ></b-form-input>
                    <div v-if="$page.props.errors.description" class="text-danger">
                      {{ $page.props.errors.description }}
                    </div>                               
                  </b-form-group>

                  <b-form-group id="input-group-2" label="Estado:" label-for="input-2">
                    <b-form-input
                      id="input-2"
                      v-model="formInformacionRol.estado"
                      placeholder="Estado del Trabajador"
                      autocomplete="off"
                      :readonly="accion == 'Mostrar'"
                      :formatter="formatter"
                    ></b-form-input>
                    <div v-if="$page.props.errors.description" class="text-danger">
                      {{ $page.props.errors.description }}
                    </div>                               
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Horas Semanales:" label-for="input-2">
                    <b-form-input
                      id="input-2"
                      v-model="formInformacionRol.horas_semanales"
                      placeholder="Duracion Semanal de Actividades"
                      autocomplete="off"
                      :readonly="accion == 'Mostrar'"
                      :formatter="formatter"
                    ></b-form-input>
                    <div v-if="$page.props.errors.description" class="text-danger">
                      {{ $page.props.errors.description }}
                    </div>                               
                  </b-form-group>

                  <b-form-group id="input-group-2" label="Seleccionar Cargo:" label-for="input-2">
                    <b-form-select 
                      id="input-9" 
                      v-model="formInformacionRol.cargo_laboral_id"
                      :disabled="accion == 'Mostrar'"
                    >
                      <template v-slot:first>
                        <option :value="null" selected >
                          Seleccione...
                        </option>
                      </template>
                      <option
                        v-for="cargo_laboral in cargo_laborales"
                        :key="cargo_laboral.id"
                        :value="cargo_laboral.id"
                      >
                        {{ cargo_laboral.nombre }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.institucion" class="text-danger">
                      {{ $page.props.errors.institucion }}
                    </div>
                  </b-form-group>

                  <b-form-group id="input-group-2" label="Seleccionar Tipo de Categoria:" label-for="input-2">
                    <b-form-select 
                      id="input-9" 
                      v-model="formInformacionRol.tipo_categoria_id"
                      :disabled="accion == 'Mostrar'"
                    >
                      <template v-slot:first>
                        <option :value="null" selected >
                          Seleccione...
                        </option>
                      </template>
                      <option
                        v-for="tipo_categoria in tipo_categorias"
                        :key="tipo_categoria.id"
                        :value="tipo_categoria.id"
                      >
                        {{ tipo_categoria.descripcion }}
                      </option>
                    </b-form-select>
                    <div v-if="$page.props.errors.institucion" class="text-danger">
                      {{ $page.props.errors.institucion }}
                    </div>
                  </b-form-group>
                  <b-form-group id="input-group-2" label="Observacion:" label-for="input-2">
                    <b-form-input
                      id="input-2"
                      v-model="formInformacionRol.observacion"
                      placeholder="Observacion"
                      autocomplete="off"
                      :readonly="accion == 'Mostrar'"
                      :formatter="formatter"
                    ></b-form-input>
                    <div v-if="$page.props.errors.description" class="text-danger">
                      {{ $page.props.errors.description }}
                    </div>                               
                  </b-form-group>
                  <b-button
                    v-if="accionInfo == 'Crear'"
                    @click="registrarInformacionRol"
                    variant="success"
                  >
                    Registrar
                  </b-button>
                  <b-button
                    v-else-if="accionInfo == 'Mostrar'"
                    @click="accionInfo = 'Editar'"
                    variant="warning"
                  >Editar</b-button
                >
                  <b-button
                    v-else-if="accionInfo == 'Editar'"
                    @click="actualizarInfo"
                    variant="success"
                  >
                    Actualizar
                  </b-button>
                </b-form>
              </b-tab>
            </b-tabs>
          </b-card>
        </div>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "ubigeos.mostrar",
  props: [
    "rol_usuarios",
    "persona",
    "rol_informacion_documento_legajo", 
    "cargo_laborales", 
    "tipo_categorias",
    'informacion_role'
  ],
  components: {
    AdminLayout
  },
  data() {
    return {
      tabIndex: 0,
      index: 1,
      totalRows: 1,
      currentPage: 1,
      perPage: 15,
      pageOptions: [30, 50, 100],
      sortBy: null,
      sortDesc: false,
      sortDirection: "asc",
      filter: null,
      accion: "",
      accionRol: "",
      accionInfo: "",
      formRolInformacion:{
        persona_id: !this.persona?this.persona.id:null,
        rol_usuario_id: null,
      },
      formInformacionRol:{
        cargo_laboral_id: null,
        tipo_categoria_id: null,
      },
      ubigeost: [],
      tabState: true,
      tabRol: false,
      tabInfo: false

    };
  },
  created() {
    //console.log("rol informacion documento legajo", this.rol_informacion_documento_legajo);
    //console.log("rol informacion documento legajo", this.rol_informacion_documento_legajo.id);
    //console.log("informacion_role", this.informacion_role);
    //console.log("rol_ususarios", this.rol_usuarios);
    //console.log("cargo_laboral_id", this.cargo_laborales);
    //console.log("tipo_categorias", this.tipo_categorias);
    //console.log("person", this.persona);

    if(this.$page.props.successMessage){
      this.tabIndex++;
      console.log("data", this.$page.props);
    }
    if (!this.rol_informacion_documento_legajo || !this.rol_informacion_documento_legajo.id) {
      this.accionRol = "Crear";
      this.accionInfo = "Crear";
    } 
    else {
      this.formRolInformacion = {
        persona_id: this.rol_informacion_documento_legajo.persona_id,
        rol_usuario_id: this.rol_informacion_documento_legajo.rol_usuario_id,
      };
      this.accionRol = "Mostrar";
      this.formInformacionRol = {
        codigo: this.informacion_role.codigo,
        estado: this.informacion_role.estado,
        horas_semanales: this.informacion_role.horas_semanales,
        cargo_laboral_id: this.informacion_role.cargo_laboral_id,
        tipo_categoria_id: this.informacion_role.tipo_categoria_id,
        observacion: this.informacion_role.observacion,
        rol_informacion_documento_legajo_id: this.informacion_role.rol_informacion_documento_legajo_id
      };
      this.accionInfo = "Mostrar";
    }
    console.log("acction", this.accion);
    //debugger;
  },
  methods: {
    rolTab () {
      //console.log("data", this.$page.props);
      if(this.accionRol==="Mostrar"||this.accionRol==="Editar"){
        return false;
      }
      try{
        if(this.$page.props.successMessage.tipo ===2){
          this.accion = "Mostrar";
          return false;
        }
        else{
          return true;
        }
      }
      catch(e){

      }
      if(!this.tabState ){
        return true;
      }
      else{
        return false;
      }
    },
    informacionTab () {
      if(this.accionInfo==="Mostrar"||this.accionInfo==="Editar"){
        return false;
      }
      //console.log("data", this.$page.props);
      try{
        if(this.$page.props.successMessage.tipo ===1 || this.$page.props.successMessage.tipo ===2){
          this.tabState = false
          return false;
        }
        else{
          return true;
        }
      }
      catch(e){
      }
      return true;
    },
    formatter (value) {
      return value.toUpperCase();
    },
    formatter3 (value) {
      return this.formatter(value).substring(0,3);
    },
    formatter2 (value) {
      return this.formatter(value).substring(0,2);
    },
    formatter6 (value) {
      return this.formatter(value).substring(0,6);
    },
    registrar() {
      console.log('rol informacion',this.formRolInformacion);
      this.$inertia.post(route("escalafon.rolstore"), this.formRolInformacion);

    },
    registrarInformacionRol() {
      this.formInformacionRol.rol_informacion_documento_legajo_id = this.$page.props.successMessage.rol_informacion_documento_legajo.id;
      console.log('form', this.formInformacionRol);
      this.$inertia.post(route("escalafon.rolinformacionstore"), this.formInformacionRol);
    },
    actualizar() {
      this.$inertia.put(route("escalafon.rol_informacion_documento_legajo.rol_informacion_documento_legajos.update", [this.rol_informacion_documento_legajo.id]), this.formRolInformacion);
    },
    actualizarRol() {
      console.log("actualizando Rol");
      this.$inertia.put(route("escalafon.rolupdate", [this.rol_informacion_documento_legajo.id]), this.formRolInformacion);
      this.accionRol="Mostrar";
    },
    actualizarInfo() {
      this.$inertia.put(route("escalafon.rolinformacionupdate", [this.informacion_role.id]), this.formInformacionRol);
      this.accionInfo="Mostrar";
    },
    
    onFiltered(filteredItems) {
      this.totalRows = filteredItems.length;
      this.currentPage = 1;
    },
  }
};
</script>
