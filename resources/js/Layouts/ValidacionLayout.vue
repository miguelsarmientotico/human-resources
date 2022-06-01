<template>
  <div>
    <div id="layout-wrapper">
      <top-bar />          
      <side-bar-validacion :info_validaciones="info_validaciones" /> 
      <!-- ============================================================== -->
      <!-- Start right Content here -->
      <!-- ============================================================== -->
      <div class="main-content">
        <div class="page-content">
          <div class="container-fluid">
            <slot></slot>
          </div>                
        </div>            
      </div>            
    </div>    
  </div>
</template>

<script>
import TopBar from "./TopBar";
import SideBarValidacion from "./SideBarValidacion";

export default {
  props: ['info_validaciones'],
  components: {
    TopBar,
    SideBarValidacion
  },
  created() {
    console.log("layout", this.info_validaciones);
  },
  data() {
    return {
      showingNavigationDropdown: false,
    }
  },
  methods: {
    logout() {
      this.$inertia.post(route("logout"));
    },
  }
}
</script>

<style>
.vertical-collpsed {
  min-height: 100% !important;
}
</style>
