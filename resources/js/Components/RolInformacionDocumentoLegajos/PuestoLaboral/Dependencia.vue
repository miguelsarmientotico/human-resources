<template>
  <div class="card flex-grow-1">
    <b-row>
      <b-col>
        <div class="p-4 mt-3 mr-3">
          Dependencia Principal: Ninguna
        </div>
      </b-col>
      <b-col>
        <div class="p-4 mt-3 mr-3">
          Dependencia Actual: Ninguna
        </div>
      </b-col>
    </b-row>
    <b-row>
      <b-col>
        <div class="p-4 mt-3 mr-3">
          Ubicacion Principal: Ninguna
        </div>
      </b-col>
      <b-col>
        <div class="p-4 mt-3 mr-3">
          Ubicacion Actual: Ninguna
        </div>
      </b-col>
    </b-row>
    <div class="pr-1 mt-3 mr-3">
      <b-modal
        id="modal-prevent-dependencia"
        ref="modal"
        title="Asignar Dependencia"
        @show="resetModal"
        @hidden="resetModal"
        @ok="handleOk"
      >
        <FormulateForm
          @submit="submitHandler"
        >
          <FormulateInput
            label="Dependencia"
            name="dependencia"
            placeholder="Seleccione la Dependencia"
            type="select"
            :options="['Bologna', 'Rome', 'Florence']"
            validation="required"
          />
        </FormulateForm>
      </b-modal>
    </div>
    <div class="card-body">
      <b-row>
        <b-col sm="12" offset-md="3" md="5" lg="5" class="my-1">
          <b-form-group
            label="Buscar: "
            label-cols-sm="3"
            label-align-sm="right"
            label-size="sm"
            label-for="filterInput"
            class="mb-0"
          >
            <b-input-group size="sm">
              <b-form-input
                v-model="filter"
                type="search"
                id="filterInput"
                placeholder="Escriba el texto a buscar..."
              ></b-form-input>
              <b-input-group-append>
                <b-button :disabled="!filter" @click="filter = ''">Limpiar</b-button>
              </b-input-group-append>
            </b-input-group>
          </b-form-group>
        </b-col>
        <b-col>
          <b-button class="float-right btn btn-success" v-b-modal.modal-prevent-dependencia>Nuevo</b-button>
        </b-col>
      </b-row>
      <b-table
        ref="tbl_dependencias"
        show-empty
        striped
        hover
        bordered
        small
        responsive
        stacked="md"
        :items="myProvider"
        :fields="fields"
        :current-page="currentPage"
        :per-page="perPage"
        :filter="filter"
        :sort-by:sync="sortBy"
        :sort-desc:sync="sortDesc"
        :sort-direction="sortDirection"
        @filtered="onFiltered"
        empty-text="No hay legajos para mostrar"
        empty-filtered-text="No hay legajos que coincidan con su búsqueda."
      >
        <template v-slot:cell(acciones)="row">
          <b-button
            v-if="!row.item.deleted_at"
            variant="danger"
            size="sm"
            title="Eliminar"
            @click="eliminar(row.item)"
          >
            <b-icon icon="trash"></b-icon>
          </b-button>

          <b-button
            v-else
            variant="success"
            size="sm"
            title="Restaurar"
            @click="restaurar(row.item)"
          >
            <b-icon icon="check"></b-icon>
          </b-button>
        </template>
      </b-table>
      <b-row>
        <b-col offset-md="8" md="4" class="my-1">
          <b-pagination
            v-model="currentPage"
            :total-rows="totalRows"
            :per-page="perPage"
            align="fill"
            size="sm"
            class="my-0"
          ></b-pagination>
        </b-col>
      </b-row>
    </div>
  </div>
</template>
<script>
  export default {
    name: "component.puesto_laboral",
    components: {
    },
    data() {
      return {
        fields: [
          {
            key: "id",
            label: "Id",
            sortable: true,
            class: "text-center",
          },
          { key: "dependencia", label: "Dependencia", class: "text-center", sortable: true },
          { key: "fecha_inicio", label: "Fecha de Inicio", class: "text-center", sortable: true },
          { key: "fecha_fin", label: "Fecha de Finalizacion", class: "text-center", sortable: true },
          { key: "estado", label: "Estado", class: "text-center", sortable: true },
          { key: "acciones", label: "Acciones", class: "text-center" },
        ],
        index: 1,
        totalRows: 1,
        currentPage: 1,
        perPage: 5,
        sortBy: null,
        sortDesc: false,
        sortDirection: "asc",
        filter: null,
      };
    },
    beforeUpdate() {
      this.accion = "Crear";
    },
    created() {
    },
    computed: {
      actualizarDrop(valor) {
      },
    },
    methods: {
      async submitHandler(data) {
        this.isLoading = true;
        setTimeout(()=>{
          this.isLoading = false
        }, 10000);
        console.log(data);
      },
      myProvider(ctx) {
        //console.log(this.rol_informacion_documento_legajos);

        let params = "?page=" + ctx.currentPage + "&size=" + ctx.perPage + "&persona_id=" + this.persona.id;
        //debugger;
        if (ctx.filter !== "" && ctx.filter !== null) {
          params += "&filter=" + ctx.filter;
        }

        if (ctx.sortBy !== "" && ctx.sortBy !== null) {
          params += "&sortby=" + ctx.sortBy + "&sortdesc=" + ctx.sortDesc;
        }
        console.log(params);

        const promise = axios.get(`escalafon/rol_informacion_documento_legajos${params}`);

        return promise.then((response) => {
          const legajos = response.data.data;
          this.totalRows = response.data.total;
          //console.log('legajos',legajos);
          return legajos || [];
        });
      },
    }
  };
</script>
