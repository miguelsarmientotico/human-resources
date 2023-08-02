<template>
  <div>
    <div id="layout-wrapper">
      <top-bar />          
      <side-bar-documentos :user_emisores="user_emisores" /> 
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
import SideBarDocumentos from "./SideBarDocumentos";

export default {
  props: ['user_emisores'],
  components: {
    TopBar,
    SideBarDocumentos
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
