<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.personales.index')">Lista de Personas</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('escalafon.rolinformaciondocumentolegajopersona', persona)">
              Puesto Laboral - {{persona.apellido_paterno}} {{persona.apellido_materno}}, {{persona.nombres}}
            </inertia-link>
          </li>
          <li class="breadcrumb-item active">Creando Informacion Rol</li>
        </ol>
      </div>

      <div class="p-4 color-font d-flex">
        <div class="card-body">
          <div>
            <b-card no-body>
              <b-form>
                <b-form-group id="input-group-2" label="Horas Semanales:" label-for="input-2">
                  <b-input-group prepend="Horas y Minutos" class="mb-2">
                    <b-form-input type="number" aria-label="Horas"  v-model="dataTime.horas"></b-form-input>
                    <b-form-input type="number" aria-label="Minutos" v-model="dataTime.minutos"></b-form-input>
                  </b-input-group>
                  <div v-if="errors.horas.value" class="text-danger">
                    {{ errors.horas.message }}
                  </div>
                </b-form-group>
                <b-form-group id="input-group-2" label="Fecha de Inicio:" label-for="input-2">
                  <b-form-input
                    id="input-2"
                    v-model="formInformacionRol.fecha_inicio"
                    placeholder="Nombre"
                    autocomplete="off"
                    type="date"
                    :readonly="accionInfo == 'Mostrar'"
                  ></b-form-input>
                  <div v-if="$page.props.errors.descripcion" class="text-danger">
                    {{ $page.props.errors.descripcion }}
                  </div>
                </b-form-group>
                <b-form-group id="input-group-2" label="Fecha de Finalizacion:" label-for="input-2">
                  <b-form-input
                    id="input-2"
                    v-model="formInformacionRol.fecha_fin"
                    placeholder=""
                    autocomplete="off"
                    type="date"
                    :readonly="accionInfo == 'Mostrar'"
                  ></b-form-input>
                  <div v-if="$page.props.errors.descripcion" class="text-danger">
                    {{ $page.props.errors.descripcion }}
                  </div>
                </b-form-group>
                <b-form-group id="input-group-2" label="Observacion:" label-for="input-2">
                  <b-form-input
                    id="input-2"
                    v-model="formInformacionRol.observacion"
                    placeholder="Observacion"
                    autocomplete="off"
                    :readonly="accionInfo == 'Mostrar'"
                    :formatter="formatter"
                  ></b-form-input>
                  <div v-if="errors.observacion.value" class="text-danger">
                    {{ errors.observacion.message }}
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
                  @click="actualizarInformacionRol"
                  variant="success"
                >
                  Actualizar
                </b-button>
              </b-form>
            </b-card>
          </div>
        </div>
      </div>
    </div>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import TableCargoLaboral from "@/Components/Tables/TableCargoLaboral";
import FormCargoLaboral from "@/Components/Forms/FormCargoLaboral";
import moment from 'moment';
export default {
  name: "escalafon.historiales.show",
  props: ["informacion_role","rol_informacion_documento_legajo"],
  components: {
    AdminLayout,
    moment,
    TableCargoLaboral,
    FormCargoLaboral
  },
  data() {
    //const responseTipoInstituciones = await axios.get(`escalafon/tipo_instituciones`);
    //const responseUbigeos = await axios.get(`escalafon/ubigeos`);
    //console.log(responseTipoInstituciones);
    //console.log(responseUbigeos);
    return {
      dataTime:{
        horas: 0,
        minutos: 0,
      },
      formInformacionRol:{
      },
      persona : {},
      errors:{
        rol: {
          message: 'No se asigno ningun rol',
          value: false,
        },
        codigo: {
          message: 'No se asigno ningun Codigo',
          value: false,
        },
        horas: {
          message: 'No se asigno ninguna Hora',
          value: false,
        },
        cargo: {
          message: 'No se asigno ningun Cargo',
          value: false,
        },
        categoria: {
          message: 'No se asigno ningun Categoria',
          value: false,
        },
        observacion: {
          message: 'No se asigno ningun Observacion',
          value: false,
        }
      },
      accionInfo: "",
      file1: null,
      file2: null,
      accion: "",
      institucionForm: {
        tipo_periodo_id: null,
        informacion_rol_id: null,
      },
      // ejemplo para los selects
      selected: null,
      options: [
          { value: null, text: 'Seleccione una opcion' }
      ]
      // datapicker'
    };
  },
  created() {
    this.persona = !this.rol_informacion_documento_legajo ? this.informacion_role.rol_informacion_documento_legajo.persona : this.rol_informacion_documento_legajo.persona ;

    if (!this.informacion_role || !this.informacion_role.id) {
      this.accionInfo = "Crear";
    } else {
      this.formInformacionRol = {
        horas_semanales: this.informacion_role.horas_semanales,
        fecha_inicio: this.informacion_role.fecha_inicio,
        fecha_fin: this.informacion_role.fecha_fin,
        observacion: this.informacion_role.observacion,
        rol_informacion_documento_legajo_id: this.informacion_role.rol_informacion_documento_legajo_id,
      };
      this.dataTime = this.convertTimeToHoursAndMinutes(this.informacion_role.horas_semanales);
      this.accionInfo = "Mostrar";
    }
  },
  methods: {
    convertTimeToHoursAndMinutes(total_minutos){
      total_minutos = parseInt(total_minutos, 10);
      return {horas: parseInt(Math.floor(total_minutos/60)), minutos: parseInt(total_minutos % 60)};
    },
    convertTimeToMinutes(horas, minutos){
      horas = parseInt(horas, 10);
      minutos = parseInt(minutos, 10);
      return (horas*60)+minutos;
    },
    async registrarInformacionRol() {
      this.formInformacionRol.rol_informacion_documento_legajo_id = this.rol_informacion_documento_legajo.id;
      this.formInformacionRol.dias_trabajo = moment(this.formInformacionRol.fecha_fin).add(1, 'days').diff(moment(this.formInformacionRol.fecha_inicio), 'days');
      this.formInformacionRol.horas_semanales = this.convertTimeToMinutes(this.dataTime.horas, this.dataTime.minutos);
      // console.log(this.formInformacionRol.dias_trabajo);
      //if(!this.formInformacionRol.horas_semanales){
        //this.errors.horas.value=true;
        //return;
      //}
      //if(!this.formInformacionRol.rol_informacion_documento_legajo_id ){
        //this.formInformacionRol.rol_informacion_documento_legajo_id = this.$page.props.successMessage.rol_informacion_documento_legajo.id;
      //}
      //console.log('form', this.formInformacionRol);
      //if(!this.formInformacionRol.observacion){
        //this.errors.observacion.value=true;
        //return;
      //}
      await this.$inertia.post(route("escalafon.informacion_roles.store"), this.formInformacionRol);
    },
    async actualizarInformacionRol() {
      this.formInformacionRol.rol_informacion_documento_legajo_id = this.rol_informacion_documento_legajo.id;
      this.formInformacionRol.dias_trabajo = moment(this.formInformacionRol.fecha_fin).add(1, 'days').diff(moment(this.formInformacionRol.fecha_inicio), 'days');
      this.formInformacionRol.horas_semanales = this.convertTimeToMinutes(this.dataTime.horas, this.dataTime.minutos);
      // console.log(this.formInformacionRol.dias_trabajo);
      //if(!this.formInformacionRol.horas_semanales){
        //this.errors.horas.value=true;
        //return;
      //}
      //if(!this.formInformacionRol.rol_informacion_documento_legajo_id ){
        //this.formInformacionRol.rol_informacion_documento_legajo_id = this.$page.props.successMessage.rol_informacion_documento_legajo.id;
      //}
      //console.log('form', this.formInformacionRol);
      //if(!this.formInformacionRol.observacion){
        //this.errors.observacion.value=true;
        //return;
      //}
      //await this.$inertia.post(route("escalafon.informacion_roles.store"), this.formInformacionRol);
      await this.$inertia.put(route("escalafon.informacion_roles.update", [this.formInformacionRol.id]), this.formInformacionRol);
    },
    formatter (value) {
      return value.toUpperCase();
    },
    formatter2 (value) {
      return this.formatter(value).substring(0,2);
    },
    registrar() {
      try{
        if(this.institucionForm.informacion_rol_id===null){
          this.institucionForm.informacion_rol_id = this.informacion_role.id;
        }
      }
      catch(error){
      }
      console.log("registrar",this.institucionForm);
      this.formInformacionRol.rol_informacion_documento_legajo_id = this.rol_informacion_documento_legajo.id;
      //this.$inertia.post(route("escalafon.historiales.store"), this.institucionForm);
    },
    actualizar() {
      this.$inertia.put(route("escalafon.informacion_roles.update", [this.informacion_role.id]), this.formInformacionRol);
    },
    cancelar() {
      this.$inertia.get(route("escalafon.historiales.index"));
    }
  },
};
</script>
<style scoped>
::v-deep .nav-pills .mytab .nav-link:not(.active) {
  background-color: #F6F6F6 !important;
}
::v-deep .nav-pills .mytab .nav-link {
  background-color: #64001D !important;
}
.tab-content > .tab-pane {
  border: 1px solid;
  border-left: 0px none;
  border-color: #F6F6F6;
}
body {
  font-family: 'Saira Semi Condensed', sans-serif;
}

.color-font {
  background-color: #F2F3F4;
}

.w-fonts {
  width: 30%;
  background-color: #FFFFFF;
  margin-top: 40px;
  margin-bottom: 40px
}

.tick {
  position: relative;
  top: 0.5vh
}

.main {
  height: auto;
  width: 35vw;
  background-color: white;
  margin: auto;
  position: relative;
  top: 15vh;
  padding: 3vh
}

.picture img {
  height: 8vw;
  width: 8vw;
  position: relative;
  top: 1vw
}

.add {
  background-color: #43a047;
  position: relative;
  top: 3vw;
  right: 2vw
}

.name {
  font-size: 20px
}

.details p {
  position: relative;
  top: 1vw
}

.name i {
  color: blue
}

td {
  text-align: center
}

tr {
  border: 2px solid white
}

.table {
  margin-top: 2vw
}

.edit {
  background-color: #43a047;
  width: 90%;
  color: #fff !important
}

@media only screen and (max-width: 425px) {
  .main {
    width: 100vw;
    height: auto
  }

  .picture img {
    height: 40vw;
    width: 40vw;
    position: relative;
    left: 5vw
  }

  .details p {
    position: relative;
    top: 5vw
  }

  .add {
    position: relative;
    top: 8vw
  }
}

@media only screen and (max-height: 725px) {
  .main {
    height: auto
  }
}
</style>
