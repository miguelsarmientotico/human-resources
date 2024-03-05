<template>
  <b-container id="faq" class="faq_area section_padding_130">
    <b-row justify-content-center>
      <b-col cols="12" sm="10" lg="8">
        <b-card class="section_heading text-center wow fadeInUp" :data-wow-delay="'0.2s'" v-bind:style="{ visibility: 'visible', animationDelay: '0.2s', animationName: 'fadeInUp' }">
          <h3>Preguntas Frecuentes</h3>
          <p>Estas son las preguntas frecuentes para el Sistema de Recursos Humanos.</p>
          <div class="line"></div>
        </b-card>
      </b-col>
    </b-row>
    <b-row justify-content-center>
      <b-col cols="12" sm="10" lg="8">
          <b-card class="border-0 wow fadeInUp" :data-wow-delay="'0.2s'" v-bind:style="{ visibility: 'visible', animationDelay: '0.2s', animationName: 'fadeInUp' }">
            <b-card-header id="headingOne" :style="{backgroundColor: '#ffffff'}">
              <b-button block v-b-toggle.collapseOne variant="link" class="mb-0">
                Que hacer si mi institucion no se encuentra en la lista de instituciones?<i class="lni-chevron-up"></i>
              </b-button>
            </b-card-header>
            <b-collapse id="collapseOne" aria-labelledby="headingOne" parent="faqAccordion">
              <b-card-body>
                <p> Envie el nombre de la institucion junto con el Departamento, Provincia y Distrito donde se ubica a: 
                      <a class="font-weight-medium text-primary" href="mailto:sisrrhhadm@unsa.edu.pe">
                        sisrrhhadm@unsa.edu.pe
                      </a>
                  desde su correo UNSA.
                </p>
              </b-card-body>
            </b-collapse>
          </b-card>
          <!--
          <b-card class="border-0 wow fadeInUp" :data-wow-delay="'0.3s'" v-bind:style="{ visibility: 'visible', animationDelay: '0.3s', animationName: 'fadeInUp' }">
            <b-card-header id="headingTwo" :style="{backgroundColor: '#ffffff'}">
              <b-button block v-b-toggle.collapseTwo variant="link" class="mb-0">
                The apps isn't installing?<i class="lni-chevron-up"></i>
              </b-button>
            </b-card-header>
            <b-collapse id="collapseTwo" aria-labelledby="headingTwo" parent="faqAccordion">
              <b-card-body>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto quidem facere deserunt sint animi sapiente vitae suscipit.</p>
                <p>Appland is completely creative, lightweight, clean &amp; super responsive app landing page.</p>
              </b-card-body>
            </b-collapse>
          </b-card>
          <b-card class="border-0 wow fadeInUp" :data-wow-delay="'0.4s'" v-bind:style="{ visibility: 'visible', animationDelay: '0.4s', animationName: 'fadeInUp' }">
            <b-card-header id="headingThree" :style="{backgroundColor: '#ffffff'}">
              <b-button block v-b-toggle.collapseThree variant="link" class="mb-0">
                Contact form isn't working?<i class="lni-chevron-up"></i>
              </b-button>
            </b-card-header>
            <b-collapse id="collapseThree" aria-labelledby="headingThree" parent="faqAccordion">
              <b-card-body>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Architecto quidem facere deserunt sint animi sapiente vitae suscipit.</p>
                <p>Appland is completely creative, lightweight, clean &amp; super responsive app landing page.</p>
              </b-card-body>
            </b-collapse>
          </b-card>
          -->
        <!-- Support Button-->
        <b-card class="support-button text-center d-flex align-items-center justify-content-center mt-4 wow fadeInUp" :data-wow-delay="'0.5s'" v-bind:style="{ visibility: 'visible', animationDelay: '0.5s', animationName: 'fadeInUp' }">
          <i class="lni-emoji-sad"></i>
          <p class="mb-0 px-2">Tienes otra pregunta?</p>
          <b-link href="mailto:sisrrhhadm@unsa.edu.pe">
            Contactanos
          </b-link>
        </b-card>
      </b-col>
    </b-row>
  </b-container>
</template>

<script>
  export default {
  }
</script>
<style>
  body{
    margin-top:20px;
  }
  .section_padding_130 {
      padding-top: 130px;
      padding-bottom: 130px;
  }
  .faq_area {
      position: relative;
      z-index: 1;
      background-color: #f5f5ff;
  }

  .faq-accordian {
      position: relative;
      z-index: 1;
  }
  .faq-accordian .card {
      position: relative;
      z-index: 1;
      margin-bottom: 1.5rem;
  }
  .faq-accordian .card:last-child {
      margin-bottom: 0;
  }
  .faq-accordian .card .card-header {
      background-color: #ffffff;
      padding: 0;
      border-bottom-color: #ebebeb;
  }
  .faq-accordian .card .card-header h6 {
      cursor: pointer;
      padding: 1.75rem 2rem;
      color: #3f43fd;
      display: -webkit-box;
      display: -ms-flexbox;
      display: flex;
      -webkit-box-align: center;
      -ms-flex-align: center;
      -ms-grid-row-align: center;
      align-items: center;
      -webkit-box-pack: justify;
      -ms-flex-pack: justify;
      justify-content: space-between;
  }
  .faq-accordian .card .card-header h6 span {
      font-size: 1.5rem;
  }
  .faq-accordian .card .card-header h6.collapsed {
      color: #070a57;
  }
  .faq-accordian .card .card-header h6.collapsed span {
      -webkit-transform: rotate(-180deg);
      transform: rotate(-180deg);
  }
  .faq-accordian .card .card-body {
      padding: 1.75rem 2rem;
  }
  .faq-accordian .card .card-body p:last-child {
      margin-bottom: 0;
  }

  @media only screen and (max-width: 575px) {
      .support-button p {
          font-size: 14px;
      }
  }

  .support-button i {
      color: #3f43fd;
      font-size: 1.25rem;
  }
  @media only screen and (max-width: 575px) {
      .support-button i {
          font-size: 1rem;
      }
  }

  .support-button a {
      text-transform: capitalize;
      color: #2ecc71;
  }
  @media only screen and (max-width: 575px) {
      .support-button a {
          font-size: 13px;
      }
  }
</style>
