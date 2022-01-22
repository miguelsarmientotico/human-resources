<template>
  <admin-layout>
    <!-- Table -->
    <report-table
      ref="provider_table"
      :fields="fields"
      :provider_url="'operador/reportes/viewingresantes'"
      :sortBy="'id'"
      :modalidades="modalidades_activas"
      :breadcum_tabs="tabs"
    >
      <template slot="header-actions">
        <div>
          <b-button variant="success" @click="updatePuntajes"
            >Actualizar Puntajes</b-button
          >
          <b-button variant="success" @click="updateCuis"
            >Actualizar CUI</b-button
          >
          <!--<b-button variant="success" @click="$bvModal.show('bv-modal-upload')"
            >Actualizar Correos</b-button
          >-->
          <!--<b-button variant="success" @click="$bvModal.show('bv-modal-upload')"
            >Actualizar varios</b-button
          >-->
        </div>
      </template>
      <template v-slot:cell(acciones)="row">
        <b-button
          variant="success"
          size="sm"
          @click="consulta_selected(row.item)"
          ><b-icon icon="eye"></b-icon
        ></b-button>
      </template>
    </report-table>

    <b-modal id="bv-modal-upload" hide-footer>
      <template #modal-title> Subir documento </template>
      <div class="d-block text-center">
        <b-form-file
          v-model="ingresantes_file"
          :state="Boolean(ingresantes_file)"
          placeholder="Escoge un archivo o arrastralo aqui..."
          drop-placeholder="Arrastrar aqui..."
          accept=".xlsx, .csv"
        ></b-form-file>
      </div>
      <b-button class="mt-3 bg-success" @click="updateIngresantesData"
        >Subir</b-button
      >
      <b-button class="mt-3 bg-danger" @click="$bvModal.hide('bv-modal-upload')"
        >Cerrar</b-button
      >
    </b-modal>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import ReportTable from "@/Components/ReportTable";

export default {
  name: "operador.reportes.viewinscritos",
  props: ["modalidades_activas"],
  components: {
    AdminLayout,
    ReportTable,
  },
  data() {
    return {
      ingresantes_file: null,
      modalidad: null,
      tipo: 0,
      fields: [
        {
          key: "id",
          label: "ID",
          sortable: true,
          class: "text-center",
        },
        { key: "postulante.user.full_name", label: "Nombre", sortable: false },
        { key: "postulante.user.email", label: "Correo", sortable: false },
        {
          key: "escuela.nesc",
          label: "Programa",
          class: "text-center",
          sortable: false,
        },
        {
          key: "nro_expediente",
          label: "Nro. Expediente",
          class: "text-center",
          sortable: true,
        },
        {
          key: "puntaje",
          label: "Puntaje",
          class: "text-center",
          sortable: false,
        },
        {
          key: "postulante.cui",
          label: "CUI",
          class: "text-center",
          sortable: true,
        },
        { key: "acciones", label: "Acciones", class: "text-center" },
      ],
      tabs: [
        {
          name: "Inicio",
          path: route("admin.dashboard"),
        },
        {
          name: "Reporte de inscritos",
          path: "#",
          active: true,
        },
      ],
    };
  },
  methods: {
    consulta_selected(item) {
      this.$inertia.get(route("supervision.revisar", { inscripcion: item.id }));
    },
    updatePuntajes() {
      this.tipo = 1;
      this.$bvModal.show("bv-modal-upload");
    },
    updateCuis() {
      this.tipo = 2;
      this.$bvModal.show("bv-modal-upload");
    },
    updateIngresantesData() {
      if (!this.ingresantes_file) {
        alert("Seleccione un archivo!");
        return null;
      }

      let formData = new FormData();
      formData.append("ingresantes", this.ingresantes_file);
      formData.append("proceso_fase_id", this.$refs.provider_table.modalidad);
      formData.append("tipo", this.tipo);

      console.log("formdata: ", formData);
      axios
        .post("import/ingresantes-data", formData, {
          headers: {
            "Content-Type": "multipart/form-data",
          } /*
          onUploadProgress: (progressEvent) => {
            me.$set(me.files, i, {
              ...me.files[i],
              uploadPercentage: parseInt(
                Math.round(
                  (progressEvent.loaded / progressEvent.total) * 100
                )
              ),
            });
          },*/,
        })
        .then((response) => {
          alert("respuesta: " + response.data.message);
          console.log(response.data);

          this.$bvModal.hide("bv-modal-upload");
          this.$refs.provider_table.refreshTable();
        })
        .catch((error) => {
          alert("Ocurrio un error, comunicarse con soporte");
          console.log("Error", error.response);
        });
    },
  },
};
</script>
