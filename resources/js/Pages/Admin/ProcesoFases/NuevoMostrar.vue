<template>
  <admin-layout>
    <div class="card">
      <div class="card-header">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="route('dashboard')">Inicio</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="route('admin.proceso_fases.index')"
              >Lista de Modalidades</inertia-link
            >
          </li>
          <li class="breadcrumb-item active">{{ accion }} Modalidades</li>
        </ol>
      </div>
      <div class="card-body">
        <b-form>
          <b-form-group id="input-group-2" label="Proceso:" label-for="input-2">
            <b-form-select
              v-model="proceso_faseForm.proceso_id"
              :options="procesos"
              size="sm"
              :disabled="accion == 'Mostrar'"
            >
              <template v-slot:first>
                <option :value="null" disabled>Seleccione...</option>
              </template>
            </b-form-select>
            <div v-if="$page.props.errors.proceso_id" class="text-danger">
              {{ $page.props.errors.proceso_id }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label="Fase:" label-for="input-2">
            <b-form-select
              v-model="proceso_faseForm.fase_id"
              :options="fases"
              size="sm"
              :disabled="accion == 'Mostrar'"
            >
              <template v-slot:first>
                <option :value="null" disabled>Seleccione...</option>
              </template>
            </b-form-select>
            <div v-if="$page.props.errors.fase_id" class="text-danger">
              {{ $page.props.errors.fase_id }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-26" label="Año:" label-for="input-26">
            <b-form-select
              id="input-26"
              v-model="proceso_faseForm.anho"
              :disabled="accion == 'Mostrar'"
              size="sm"
            >
              <template v-slot:first>
                <option :value="null" disabled>Seleccione...</option>
              </template>
              <option v-for="(year, i) in getYears" :key="i" :value="year">
                {{ year }}
              </option>
            </b-form-select>
            <div v-if="$page.props.errors.anho" class="text-danger">
              {{ $page.props.errors.anho }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label-for="checkboxes">
            <b-form-checkbox
              id="input-40"
              v-model="proceso_faseForm.activo"
              name="check-button"
              :disabled="accion == 'Mostrar'"
              switch
            >
              Activo
            </b-form-checkbox>
            <div v-if="$page.props.errors.activo" class="text-danger">
              {{ $page.props.errors.activo }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label-for="checkboxes">
            <b-form-checkbox
              id="input-41"
              v-model="proceso_faseForm.activo_insc"
              name="check-button"
              :disabled="accion == 'Mostrar'"
              switch
            >
              Activo Insc
            </b-form-checkbox>
            <div v-if="$page.props.errors.activo_insc" class="text-danger">
              {{ $page.props.errors.activo_insc }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label-for="checkboxes">
            <b-form-checkbox
              id="input-42"
              v-model="proceso_faseForm.activo_reg"
              name="check-button"
              :disabled="accion == 'Mostrar'"
              switch
            >
              Activo Reg
            </b-form-checkbox>
            <div v-if="$page.props.errors.activo_reg" class="text-danger">
              {{ $page.props.errors.activo_reg }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label-for="checkboxes">
            <b-form-checkbox
              id="input-43"
              v-model="proceso_faseForm.activo_busqueda"
              name="check-button"
              :disabled="accion == 'Mostrar'"
              switch
            >
              Activo Busqueda
            </b-form-checkbox>
            <div v-if="$page.props.errors.activo_busqueda" class="text-danger">
              {{ $page.props.errors.activo_busqueda }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label-for="checkboxes">
            <b-form-checkbox
              id="input-44"
              v-model="proceso_faseForm.activo_conf"
              name="check-button"
              :disabled="accion == 'Mostrar'"
              switch
            >
              Activo confirmación turno Ceprunsa
            </b-form-checkbox>
            <div v-if="$page.props.errors.activo_conf" class="text-danger">
              {{ $page.props.errors.activo_conf }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label-for="checkboxes">
            <b-form-checkbox
              id="input-44"
              v-model="proceso_faseForm.descargar_carnet"
              name="check-button"
              :disabled="accion == 'Mostrar'"
              switch
            >
              Descargar carnets
            </b-form-checkbox>
            <div v-if="$page.props.errors.descargar_carnet" class="text-danger">
              {{ $page.props.errors.descargar_carnet }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label-for="checkboxes">
            <b-form-checkbox
              id="input-45"
              v-model="proceso_faseForm.descargar_carnet_suficiencia"
              name="check-button"
              :disabled="accion == 'Mostrar'"
              switch
            >
              Descargar carnets suficiencia
            </b-form-checkbox>
            <div
              v-if="$page.props.errors.descargar_carnet_suficiencia"
              class="text-danger"
            >
              {{ $page.props.errors.descargar_carnet_suficiencia }}
            </div>
          </b-form-group>
          <b-form-group id="input-group-2" label-for="checkboxes">
            <b-form-checkbox
              id="input-46"
              v-model="proceso_faseForm.cambio_carrera"
              name="check-button"
              :disabled="accion == 'Mostrar'"
              switch
            >
              Cambio de carrera
            </b-form-checkbox>
            <div v-if="$page.props.errors.cambio_carrera" class="text-danger">
              {{ $page.props.errors.cambio_carrera }}
            </div>
          </b-form-group>
          <b-form-group
            v-if="proceso_faseForm.cambio_carrera"
            id="input-group-2"
            label="Tipo cambio de carrera:"
            label-for="input-2"
          >
            <b-form-select
              v-model="proceso_faseForm.tipo_cambio_carrera"
              :options="tipo_carrera_cambio"
              size="sm"
              :disabled="accion == 'Mostrar'"
            >
              <template v-slot:first>
                <option :value="null" disabled>Seleccione...</option>
              </template>
            </b-form-select>
            <div v-if="$page.props.errors.tipo_cambio_carrera" class="text-danger">
              {{ $page.props.errors.tipo_cambio_carrera }}
            </div>
          </b-form-group>
          <b-button v-if="accion == 'Crear'" @click="registrar" variant="success">
            Registrar
          </b-button>
          <b-button
            v-else-if="accion == 'Mostrar'"
            @click="accion = 'Editar'"
            variant="warning"
            >Editar</b-button
          >
          <b-button v-else-if="accion == 'Editar'" @click="actualizar" variant="success">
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
  name: "admin.proceso_fases.mostrar",
  props: ["proceso_fase", "procesos", "fases"],
  components: {
    AdminLayout,
  },
  data() {
    return {
      accion: "",
      tipo_carrera_cambio: [
        { value: 1, text: "Dentro de la misma área excluyendo suficiencia" },
        { value: 2, text: "Dentro de la misma área incluyendo suficiencia" },
        { value: 3, text: "Fuera de la misma área excluyendo suficiencia" },
        { value: 4, text: "Fuera de la misma área incluyendo suficiencia" },
      ],
      proceso_faseForm: {
        proceso_id: null,
        fase_id: null,
        anho: null,
        activo: false,
        activo_insc: false,
        activo_reg: false,
        activo_busqueda: false,
        activo_conf: false,
        descargar_carnet: false,
        descargar_carnet_suficiencia: false,
        cambio_carrera: false,
        tipo_cambio_carrera: null,
      },
    };
  },
  created() {
    if (!this.proceso_fase || !this.proceso_fase.id) {
      this.accion = "Crear";
    } else {
      this.proceso_faseForm = {
        id: this.proceso_fase.id,
        proceso_id: this.proceso_fase.proceso_id,
        fase_id: this.proceso_fase.fase_id,
        anho: this.proceso_fase.anho,
        activo: this.proceso_fase.activo,
        activo_insc: this.proceso_fase.activo_insc,
        activo_reg: this.proceso_fase.activo_reg,
        activo_conf: this.proceso_fase.activo_conf,
        activo_busqueda: this.proceso_fase.activo_busqueda,
        descargar_carnet: this.proceso_fase.descargar_carnet,
        descargar_carnet_suficiencia: this.proceso_fase.descargar_carnet_suficiencia,
        cambio_carrera: this.proceso_fase.cambio_carrera,
        tipo_cambio_carrera: this.proceso_fase.tipo_cambio_carrera,
      };

      this.accion = "Mostrar";
    }
  },
  methods: {
    registrar() {
      this.$inertia.post(route("admin.proceso_fases.store"), this.proceso_faseForm);
    },
    actualizar() {
      this.$inertia.put(
        route("admin.proceso_fases.update", [this.proceso_fase.id]),
        this.proceso_faseForm
      );
    },
  },
  computed: {
    getYears() {
      let currentYear = new Date().getFullYear() + 1;
      let initRange = currentYear - 50;
      var years = [];
      years.push(currentYear + 1);

      for (let i = currentYear; i >= initRange; i--) {
        years.push(i);
      }

      return years;
    },
  },
};
</script>
