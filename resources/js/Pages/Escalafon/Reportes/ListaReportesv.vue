<template>
  <admin-layout>
    <b-card header="Reporte" header-tag="header" footer="" footer-tag="">
      <b-container class="bv-example-row">
        <b-row>
          <b-col>
            <div>
              <b-form-group label="Firmantes" label-for="tags-with-dropdown">
                <v-select
                  v-model="searchText"
                  :options="availableOptions"
                  label="text"
                  multiple
                  @input="onSelect"
                  placeholder="Añadir Firmantes"
                ></v-select>
              </b-form-group>
            </div>
          </b-col>
          <b-col>
            <div v-if="selectedOptions.length > 0">
              <h5>Firmantes seleccionados:</h5>
              <ul>
                <li v-for="option in selectedOptions" :key="option.value">
                  
                  {{ option.text }}
                  <button @click="removeSelectedOption(option)">Eliminar</button>
                </li>
              </ul>
            </div>
            <div v-else>
              <p>No hay firmantes seleccionados.</p>
            </div>
          </b-col>
        </b-row>
      </b-container>
    </b-card>
  </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";

export default {
  name: "escalafon.busqueda",
  components: {
    AdminLayout,
  },
  data() {
    return {
      searchText: '',
      selectedOptions: [],
      optionsAll: [
        { value: "a", text: "a" },
        { value: "b", text: "b" },
        { value: "c", text: "d" },
        { value: "f", text: "f" },
      ],
      options: [
        { value: null, text: "Selecciona una opción" },
        { value: "ndoc", text: "Documento de identidad" },
        { value: "nombre_completo", text: "Apellidos y Nombres" },
        { value: "general", text: "General" },
      ],
    };
  },
  methods: {
    availableOptions() {
      // Filtrar las opciones disponibles para excluir los elementos ya seleccionados
      return this.optionsAll.filter(
        (opt) => !this.searchText || !this.searchText.includes(opt.text)
      );
    },
    removeSelectedOption(option) {
      // Función para eliminar un ítem seleccionado desde la columna 2
      const index = this.selectedOptions.findIndex((opt) => opt.value === option.value);
      if (index !== -1) {
        this.selectedOptions.splice(index, 1);
      }
    },
    onSelect(value) {
      this.selectedOptions = value;
      console.log("Fui Seleccionado",this.selectedOptions);
    },
    // availableOptions() {
    //   return this.optionsAll.filter(
    //     (opt) => !this.selectedOption.some((selected) => selected.value === opt.value)
    //   );
    // },
  },
};
</script>