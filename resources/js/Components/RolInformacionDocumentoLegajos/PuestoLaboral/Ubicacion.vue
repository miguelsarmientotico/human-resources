<template>
  <div class="flex-grow-1">
    <!--<b-row>
      <b-col>
        <div class="p-4">
          Ubicacion Principal: Ninguna
        </div>
      </b-col>
      <b-col>
        <div class="p-4">
          Ubicacion Actual: Ninguna
        </div>
      </b-col>
    </b-row>
    <b-row>
      <b-col>
        <div class="p-4">
          Dependencia Principal: Ninguna
        </div>
      </b-col>
      <b-col>
        <div class="p-4">
          Dependencia Actual: Ninguna
        </div>
      </b-col>
    </b-row>
  -->
    <div class="pr-1 mt-3 mr-3">
      <b-modal
        id="modal-prevent-ubicacion"
        ref="modal-ubicacion"
        title="Asignar Ubicacion"
        hide-footer
      >
        <FormulateForm
          name="ubicacion_form"
          @submit="submitHandler"
        >
          <FormulateInput
            label="Ubicacion"
            name="ubicacion"
            placeholder="Seleccione la Ubicacion"
            type="select"
            :options="options_ubicacion"
            validation="required"
          />
          <FormulateInput
            label="Dependencia"
            name="dependencia"
            placeholder="Seleccione la Dependencia"
            type="select"
            :options="options_dependencia"
            validation="required"
          />
          <FormulateInput
            type="date"
            name="fecha_inicio"
            label="Fecha Inicio"
            validation="required"
            error-behavior="live"
          />
          <FormulateInput
            type="date"
            name="fecha_fin"
            label="Fecha Fin"
          />
          <FormulateInput
            type="submit"
            label="Crear"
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
          <b-button class="float-right btn btn-success" v-b-modal.modal-prevent-ubicacion>Nuevo</b-button>
        </b-col>
      </b-row>
      <b-table
        ref="tbl_ubicaciones"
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
        <template v-slot:cell(ubicacion)="row">
          {{row.item.ubicacion.nombre}}
        </template>
        <template v-slot:cell(dependencia)="row">
          {{row.item.dependencia.nombre}}
        </template>
        <template v-slot:cell(acciones)="row">
          <div v-if="!row.item.deleted_at">
            <b-button
              variant="success"
              size="sm"
              title="Principal"
              @click="principal(row.item)"
            >
              Principal
            </b-button>
            <b-button
              variant="outline-primary"
              size="sm"
              title="Actual"
              @click="actual(row.item)"
            >
              Actual
            </b-button>
            <b-button
              variant="danger"
              size="sm"
              title="Eliminar"
              @click="eliminar(row.item)"
            >
              <b-icon icon="trash"></b-icon>
            </b-button>
          </div>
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
    props: ['rol_informacion_documento_legajo'],
    inject: ['persona_id'],
    components: {
    },
    data() {
      return {
        principal:{
          ubicacion: null,
          dependencia: null,
        },
        actual:{
          ubicacion: null,
          dependencia: null,
        },
        ubicacion_dependencias: [],
        options_ubicacion: [],
        dependencias: [],
        options_dependencia: [],
        fields: [
          {
            key: "id",
            label: "Id",
            sortable: true,
            class: "text-center",
          },
          { key: "ubicacion", label: "Ubicacion", class: "text-center", sortable: true },
          { key: "dependencia", label: "Dependencia", class: "text-center", sortable: true },
          { key: "fecha_inicio", label: "Fecha de Inicio", class: "text-center", sortable: true },
          { key: "fecha_fin", label: "Fecha de Finalizacion", class: "text-center", sortable: true },
          { key: "es_principal", label: "Principal", class: "text-center", sortable: true },
          { key: "es_actual", label: "Actual", class: "text-center", sortable: true },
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
    created(){
      console.log('ubicacion rol', this.rol_informacion_documento_legajo);
    },
    mounted(){
      this.load_ubicaciones();
      this.load_dependencias();
    },
    beforeUpdate() {
      this.accion = "Crear";
    },
    methods: {
      async actualizarUbicacionDependencia(){
        
      },
      async submitHandler(data) {
        const ubicacion = await axios.post('escalafon/puestos_laborales/ubicaciones', {
          rol_informacion_documento_legajo_id: this.rol_informacion_documento_legajo.id,
          ...data,
        });
        if(ubicacion.status === 200){
          this.$refs['modal-ubicacion'].hide();
          this.$refs.tbl_ubicaciones.refresh();
        }
      },
      ordenarDependencias() {
        let dependenciasRes = [];
        const dependenciasTemp = this.dependencias.filter(element => element.parent_id === null);
        for (let i = 0; i < dependenciasTemp.length; i++) {
          dependenciasTemp[i].nombre = `${i + 1}. ${dependenciasTemp[i].nombre}`;
          dependenciasRes.push(dependenciasTemp[i]);
          let dependenciast = this.dependencias.filter(element => element.parent_id === dependenciasTemp[i].id);
          dependenciast.length !== 0 ? this.dependenciasAnidadas(`${i + 1}.`, dependenciasRes, dependenciast) : null;
        }
        return dependenciasRes;
      },

      dependenciasAnidadas(orden, dependenciasRes, dependenciast) {
        //debugger;
        for (let j = 0; j < dependenciast.length; j++) {
          dependenciast[j].nombre = `${orden}${j + 1}. ${dependenciast[j].nombre}`;
          dependenciasRes.push(dependenciast[j]);
          let dependenciasTemp = this.dependencias.filter(element => element.parent_id === dependenciast[j].id);
          dependenciasTemp.length !== 0 ? this.dependenciasAnidadas(`${orden}${j + 1}.`, dependenciasRes, dependenciasTemp) : null;
        }
      },
      convert_data(arr, value, label){
        return arr.map(item => ({
          label: item[`${label}`],
          value: item[`${value}`],
        }));
      },
      async load_ubicaciones(){
        const ubicaciones = await axios.get('api/ubicaciones');
        if(ubicaciones.status === 200){
          const data = ubicaciones.data;
          this.options_ubicacion = this.convert_data(data, 'id', 'nombre');
        }
        return [];
      },
      async load_dependencias(){
        const dependencias = await axios.get('api/dependencias');
        if(dependencias.status === 200){
          const data = dependencias.data;
          this.dependencias = data;
          this.options_dependencia = this.ordenarDependencias();
          this.options_dependencia = this.convert_data(this.options_dependencia, 'id', 'nombre');
          console.log(this.options_dependencia);

          //this.options_dependencia = this.convert_data(data, 'id', 'nombre');
        }
        return [];
      },
      refreshTable() {
        this.$refs.tbl_ubicaciones.refresh();
      },
      resetModal() {
        this.$formulate.reset('ubicacion_form')
      },
      async handleOk(bvModalEvent) {
        await this.submitHandler()
        console.log("data", bvModalEvent);
        this.$formulate.reset('ubicacion_form')
        bvModalEvent.preventDefault()
      },
      myProvider(ctx) {
        const promise = axios.get(`escalafon/puestos_laborales/ubicaciones/${this.rol_informacion_documento_legajo.id}`);

        return promise.then((response) => {
          console.log('response', response);
          const legajos = response.data;
          //this.actualizarUbicacionDependencia(response.data);
          return legajos || [];
        });
      },
      async principal(item){
        const promise = await axios.patch(`escalafon/puestos_laborales/ubicaciones/${item.id}`, {
          es_principal: true,
        });
        this.refreshTable();
      },
      async actual(item){
        const promise = await axios.patch(`escalafon/puestos_laborales/ubicaciones/${item.id}`, {
          es_actual: true,
        });
        this.refreshTable();
      },
      eliminar(item){
        //const promise = axios.delete(`escalafon/puestos_laborales/ubicaciones/${item.id}`);
        this.$bvModal
          .msgBoxConfirm("¿Esta seguro de querer desactivar este Legajo?", {
            title: "Desactivar Legajo",
            okVariant: "danger",
            okTitle: "SI",
            cancelTitle: "NO",
            centered: true,
          })
          .then((value) => {
            if (value) {
              this.$inertia.delete(route("escalafon.puestos_laborales.ubicacion_destroy", [item.id]));
              this.refreshTable();
            }
          });
      },
      async restaurar(item) {
        this.$bvModal
          .msgBoxConfirm("¿Esta seguro de querer restaurar esta Ubicacion?", {
            title: "Restaurar Ubicacion",
            okVariant: "primary",
            okTitle: "SI",
            cancelTitle: "NO",
            centered: true,
          })
          .then((value) => {
            if (value) {
              this.$inertia.post(route("escalafon.puestos_laborales.ubicacion_restore", [item.id]));
              this.refreshTable();
            }
          });
      },
    }
  };
</script>
