<template>
  <admin-layout>
    <b-card no-body>
      <b-alert show variant="success" v-if="$page.props.successMessage">
        {{ $page.props.successMessage }}
      </b-alert>
      <b-alert show variant="danger" v-if="$page.props.errorMessage">
        {{ $page.props.errorMessage }}
      </b-alert>
      <div class="card-header">
        <breadcum :tabs="tabs"></breadcum>
      </div>
      <div class="card-body">
        <b-form @submit="onSubmit" @reset="onReset" v-if="show">
          <b-form-group id="input-group-1" label="Nombre:" label-for="input-1">
            <b-form-input
              id="input-1"
              type="email"
              :value="datos.full_name"
              disabled
            ></b-form-input>
          </b-form-group>

          <b-form-group id="input-group-2" label="Modalidad:" label-for="input-2">
            <b-form-input id="input-2" :value="modalidad.nombre" disabled></b-form-input>
          </b-form-group>

          <b-form-group id="input-group-2" label="Programa actual:" label-for="input-2">
            <b-form-input id="input-2" :value="programa_actual" disabled></b-form-input>
          </b-form-group>

          <b-form-group id="input-group-3" label="Nuevo Programa:" label-for="input-3">
            <b-form-select
              id="input-3"
              v-model="form.escuela"
              :options="escuelas_permitidas"
              text-field="admision_escuela.escuela_dufa.nesc"
              value-field="admision_escuela.escuela_dufa.nues"
              description="Programa al que desea cambiarse el postulante."
              required
            >
              <template #first>
                <b-form-select-option value="" disabled
                  >-- Selecciona el programa al que desea cambiarse
                  --</b-form-select-option
                >
              </template>
            </b-form-select>
          </b-form-group>

          <b-form-group
            label="Especialidad:"
            label-for="especialidad-select"
            invalid-feedback="El campo es requerido"
            v-show="especialidades.length"
          >
            <select
              id="especialidad-select"
              v-model="form.especialidad"
              class="custom-select"
            >
              <option value="" selected disabled>Seleccione especialidad</option>
              <option v-for="e in especialidades" :key="e.numesp" :value="e.numesp">
                {{ e.nomesp }}
              </option>
            </select>
          </b-form-group>
          <b-form-group
            label="Instrumento musical:"
            label-for="instrumento-select"
            invalid-feedback="El campo es requerido"
            v-show="
              form.escuela == 471 && form.especialidad == 1 && especialidades.length
            "
          >
            <select
              id="instrumento-select"
              v-model="form.instrumento"
              class="custom-select"
            >
              <option value="" selected disabled>Seleccione instrumento</option>
              <option v-for="i in instrumentos" :key="i.id" :value="i.id">
                {{ i.nombre }}
              </option>
            </select>
          </b-form-group>

          <b-button type="submit" variant="primary">Establecer cambio</b-button>
          <b-button type="reset" variant="danger">Limpiar</b-button>
        </b-form>
      </div>
    </b-card>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import Breadcum from "@/Components/Breadcum";

export default {
  name: "supervision.cambio_carrera",
  props: [
    "inscripcion_id",
    "datos",
    "modalidad",
    "programa_actual",
    "nues_actual",
    "escuelas",
  ],
  components: {
    AdminLayout,
    Breadcum,
  },
  data() {
    return {
      tabs: [
        {
          name: "Inicio",
          path: route("admin.dashboard"),
        },
        {
          name: "Busqueda General",
          path: route("supervision.busquedageneral"),
        },
        {
          name: "Cambio de Carrera",
          path: "#",
          active: true,
        },
      ],
      form: {
        escuela: "",
        especialidad: "",
        instrumento: "",
      },
      show: true,
      especialidades: [],
      instrumentos: [],
      escuelas_permitidas: [],
    };
  },
  watch: {
    "form.escuela"(newValue, oldValue) {
      const escuela = this.escuelas.find(
        (escuela) => escuela.admision_escuela.escuela_dufa.nues === newValue
      );
      //this.error_escuela = false;
      if (escuela.admision_escuela.estado_especialidad) {
        // Si tiene al menos una especialidad
        this.especialidad = "";
        this.loadEspecialidades(newValue);
      } else {
        this.especialidades = [];
      }
    },
    "form.especialidad"(newValue, oldValue) {
      if (newValue == 1) {
        this.instrumento = "";
        this.loadInstrumentos();
      }
    },
  },
  created() {
    this.escuelas_permitidas = this.escuelas.filter((el) => {
      return el.admision_escuela.nues != this.nues_actual;
    });
  },
  methods: {
    onSubmit(event) {
      event.preventDefault();
      this.$inertia.post(
        route("supervision.establecer_cambio_programa", this.inscripcion_id),
        this.form
      );
    },
    onReset(event) {
      event.preventDefault();
      // Reset our form values
      this.form.escuela = "";
      this.form.especialidad = "";
      this.form.instrumento = "";
      // Trick to reset/clear native browser form validation state
      this.show = false;
      this.$nextTick(() => {
        this.show = true;
      });
    },
    async loadEspecialidades(nues) {
      try {
        const response = await axios.get(`api/escuelas/${nues}/especialidades`);
        this.especialidades = response.data;
      } catch (error) {
        console.log(error);
      }
    },
    async loadInstrumentos() {
      try {
        const response = await axios.get(`api/escuelas/instrumentos`);
        this.instrumentos = response.data;
      } catch (error) {
        console.log(error);
      }
    },
  },
};
</script>

<style lang="scss" scoped></style>
