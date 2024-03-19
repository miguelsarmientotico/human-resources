<template>
  <div class="container">
    <div class="heading">heading</div>
    <div class="content">
      <div class="box">box1</div>
      <div class="box">box2</div>
      <div class="box">box3</div>
      <div class="box">box3</div>
    </div>
  </div>
</template>

<script>
export default {
  name: "escalafon.dependencias.show",
  components: {},
  data() {
    return {};
  },
  created() {},
  methods: {},
};
</script>

<style>
.container {
  display: flex;
  flex-direction: column;
  height: 100vh;
  overflow:hidden;
}

.heading {
  background: #9D8189;
  padding: 2rem;
  min-height: 10rem;
}

.content {
  background: #FFE5D9;
  flex: 1 ;
  padding: 2rem;
  overflow: auto;
}

.box {
  background: #D8E2DC;
  padding: 7rem;
}

</style>