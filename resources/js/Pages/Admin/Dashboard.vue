<template>
  <div class="d-flex flex-row bd-highlight mb-3 widthScreen heightScreen ">
    <div class="d-flex flex-column widthSidebar heightTotal sidebarStyle">
      <div class="sidebarStyle">
        UNSA
      </div>
      <div class="sidebarStyle">
        <a>
          Menu
        </a>
      </div>
    </div>
    <div class="p-2 bd-highlight widthContent heightTotal colorContent contentStyle">
      Flex item 2
    </div>
  </div>
</template>
<style lang="scss">
.colorBase {
  background-color: red;
}

.colorSidebar {
  background-color: #611C35;
}
.colorContent {
  background-color: #2E5077
}
.widthSidebar {
  width: 15%;
}
.widthContent {
  width: 85%;
}
.heightTotal {
  height: 100%
}
.heightScreen {
  height: 100vh
}
.sidebarStyle { 
  padding: 10px
}
.contentStyle {
  padding: 10px
}

</style>
<script>
  import TopNavbar from '@/Layouts/TopNavbar.vue'
  import ContentFooter from '@/Layouts/ContentFooter.vue'
  import DashboardContent from '@/Layouts/Content.vue'
  import MobileMenu from '@/Layouts/MobileMenu.vue'
  export default {
    components: {
      TopNavbar,
      ContentFooter,
      DashboardContent,
      MobileMenu
    },
    methods: {
      toggleSidebar () {
        if (this.$sidebar.showSidebar) {
          this.$sidebar.displaySidebar(false)
        }
      }
    }
  }

</script>