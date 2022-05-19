<template>
    <div>
        <div id="layout-wrapper">
            <top-bar />          
            <side-bar /> 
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
    import SideBar from "./SideBarValidacion";

    export default {
        components: {
            TopBar,
            SideBar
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
