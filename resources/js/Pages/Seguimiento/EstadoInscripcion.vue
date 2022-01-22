<template>
  <div id="layout-wrapper">
    <top-bar-postulante />
    <hr />
    <br />
    <br />
    <b-card no-body>
      <b-card-body>
        <b-card-text>
          <div class="mt-3 text-center">
            <b-button
              class="m-2 text-center"
              :href="route('modalidades')"
              style="background-color: #661122"
            >
              <i class="fas fa-arrow-left"></i> Atrás</b-button
            >
          </div>

          <div
            class="p-3 mb-2 text-dark border container"
            style="background-color: #661122"
          >
            <div style="font-size: 30px; text-align: center; color: #fff">
              <b>{{ modalidad.nombre }}</b>
              <div v-if="modalidad.proceso_id == 3">
                <div style="font-size: 20px; text-align: center; color: #fff">
                  Submodalidad: {{ tipo_extraordinario.descripcion }}
                </div>
              </div>
            </div>
            <ul class="timeline">
              <li>
                <div class="timeline-time">
                  <span class="date">{{ preinscrito[0] }}</span>
                  <span class="time">{{ preinscrito[1] }}</span>
                </div>

                <div class="timeline-icon">
                  <a href="javascript:;">&nbsp;</a>
                </div>

                <div class="timeline-body">
                  <div class="timeline-header">
                    <div class="d-flex justify-content-start align-items-center">
                      <div class="rounded-circle poll-icon-container text-success">
                        <svg
                          width="3em"
                          height="3em"
                          viewBox="1.5 2 20 20"
                          class="bi bi-box-arrow-in-up-right svg-icon"
                          fill="#fff"
                          xmlns="http://www.w3.org/2000/svg"
                        >
                          <path
                            fill-rule="evenodd"
                            d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0z"
                          />
                          <path
                            d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z"
                          />
                          <path
                            d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3z"
                          />
                        </svg>
                      </div>
                      <span class="username mx-1">Preinscrito</span>
                    </div>
                  </div>
                  <div class="timeline-content">
                    <p>
                      Preinscripción registrada. Tus datos y documentos serán revisados a
                      la brevedad, revisa continuamente aquí el estado de tu expediente.
                    </p>
                  </div>
                </div>
              </li>

              <li v-if="data_atencion.estado == 2">
                <div class="timeline-time">
                  <span class="date">{{ observado[0] }}</span>
                  <span class="time">{{ observado[1] }}</span>
                </div>

                <div class="timeline-icon">
                  <a href="javascript:;">&nbsp;</a>
                </div>

                <div class="timeline-body">
                  <div class="timeline-header">
                    <div class="d-flex justify-content-start align-items-center">
                      <div class="rounded-circle poll-icon-container text-success">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="3em"
                          height="3em"
                          viewBox="-3.5 -2 20 20"
                          fill="#fff"
                          class="bi bi-exclamation-triangle"
                        >
                          <path
                            d="M7.938 2.016A.13.13 0 0 1 8.002 2a.13.13 0 0 1 .063.016.146.146 0 0 1 .054.057l6.857 11.667c.036.06.035.124.002.183a.163.163 0 0 1-.054.06.116.116 0 0 1-.066.017H1.146a.115.115 0 0 1-.066-.017.163.163 0 0 1-.054-.06.176.176 0 0 1 .002-.183L7.884 2.073a.147.147 0 0 1 .054-.057zm1.044-.45a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566z"
                          />
                          <path
                            d="M7.002 12a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 5.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995z"
                          />
                        </svg>
                      </div>
                      <span class="username mx-1">Preinscripción observada</span>
                    </div>
                  </div>
                  <div v-if="!deshabilitado">
                    <div class="timeline-content">
                      <p>Su preinscripción tiene observaciones a corregir.</p>
                    </div>
                    <button
                      @click="verObservaciones"
                      class="btn btn-primary f-s-12 rounded-corner"
                    >
                      Ver observaciones
                    </button>
                  </div>
                  <div v-else>
                    <div
                      class="alert alert-danger"
                      style="font-size: 14px; text-align: center"
                    >
                      <strong>INSCRIPCIONES CULMINADAS</strong>
                      <br />Comunicarse con DUA (dua@unsa.edu.pe)
                    </div>
                  </div>
                </div>
              </li>

              <li v-if="data_atencion.estado == 1 && atenciones.length > 1">
                <div class="timeline-time">
                  <span class="date">{{ corregido[0] }}</span>
                  <span class="time">{{ corregido[1] }}</span>
                </div>

                <div class="timeline-icon">
                  <a href="javascript:;">&nbsp;</a>
                </div>

                <div class="timeline-body">
                  <div class="timeline-header">
                    <div class="d-flex justify-content-start align-items-center">
                      <div class="rounded-circle poll-icon-container text-success">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="3em"
                          height="3em"
                          viewBox="-3.5 -3 20 20"
                          fill="#fff"
                          class="bi bi-file-earmark-check"
                        >
                          <path
                            d="M10.854 7.854a.5.5 0 0 0-.708-.708L7.5 9.793 6.354 8.646a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0l3-3z"
                          />
                          <path
                            d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z"
                          />
                        </svg>
                      </div>
                      <span class="username mx-1">Observaciones corregidas</span>
                    </div>
                  </div>
                  <div v-if="!deshabilitado">
                    <div class="timeline-content">
                      <p>Se le informará si sus documentos fueron aceptados.</p>
                    </div>
                  </div>
                  <div v-else>
                    <div
                      class="alert alert-danger"
                      style="font-size: 14px; text-align: center"
                    >
                      <strong>INSCRIPCIONES CULMINADAS</strong>
                      <br />Si ya realizo el pago, por favor espere que actualicen su
                      información. <br />Comunicarse con DUA (dua@unsa.edu.pe)
                    </div>
                  </div>
                </div>
              </li>

              <li v-if="data_atencion.estado == 'R'">
                <div class="timeline-time">
                  <span class="date">{{ rechazado[0] }}</span>
                  <span class="time">{{ rechazado[1] }}</span>
                </div>

                <div class="timeline-icon">
                  <a href="javascript:;">&nbsp;</a>
                </div>

                <div class="timeline-body">
                  <div class="timeline-header">
                    <div class="d-flex justify-content-start align-items-center">
                      <div class="rounded-circle poll-icon-container text-success">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="3em"
                          height="3em"
                          viewBox="-3.5 -2 20 20"
                          fill="#fff"
                          class="bi bi-exclamation-triangle"
                        >
                          <path
                            d="M7.938 2.016A.13.13 0 0 1 8.002 2a.13.13 0 0 1 .063.016.146.146 0 0 1 .054.057l6.857 11.667c.036.06.035.124.002.183a.163.163 0 0 1-.054.06.116.116 0 0 1-.066.017H1.146a.115.115 0 0 1-.066-.017.163.163 0 0 1-.054-.06.176.176 0 0 1 .002-.183L7.884 2.073a.147.147 0 0 1 .054-.057zm1.044-.45a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566z"
                          />
                          <path
                            d="M7.002 12a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 5.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995z"
                          />
                        </svg>
                      </div>
                      <span class="username mx-1">Preinscripción rechazada</span>
                    </div>
                  </div>
                  <div>
                    <div class="timeline-content">
                      Su expediente fue rechazado por el siguiente motivo: <br>
                      <p>{{ razon_rechazo }}</p>
                    </div>
                  </div>
                </div>
              </li>

              <li
                v-if="
                  (inscripcion.estado == 5 ||
                    inscripcion.estado == 2 ||
                    inscripcion.estado == 3) &&
                  data_atencion.estado < 8
                "
              >
                <div class="timeline-time">
                  <span class="date">{{ aceptado[0] }}</span>
                  <span class="time">{{ aceptado[1] }}</span>
                </div>

                <div class="timeline-icon">
                  <a href="javascript:;">&nbsp;</a>
                </div>

                <div class="timeline-body">
                  <div class="timeline-header">
                    <div class="d-flex justify-content-start align-items-center">
                      <div class="rounded-circle poll-icon-container text-success">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="3em"
                          height="3em"
                          viewBox="-3.5 -3 20 20"
                          fill="#fff"
                          class="bi bi-file-pdf"
                        >
                          <path
                            d="M4 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H4zm0 1h8a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1z"
                          />
                          <path
                            d="M4.603 12.087a.81.81 0 0 1-.438-.42c-.195-.388-.13-.776.08-1.102.198-.307.526-.568.897-.787a7.68 7.68 0 0 1 1.482-.645 19.701 19.701 0 0 0 1.062-2.227 7.269 7.269 0 0 1-.43-1.295c-.086-.4-.119-.796-.046-1.136.075-.354.274-.672.65-.823.192-.077.4-.12.602-.077a.7.7 0 0 1 .477.365c.088.164.12.356.127.538.007.187-.012.395-.047.614-.084.51-.27 1.134-.52 1.794a10.954 10.954 0 0 0 .98 1.686 5.753 5.753 0 0 1 1.334.05c.364.065.734.195.96.465.12.144.193.32.2.518.007.192-.047.382-.138.563a1.04 1.04 0 0 1-.354.416.856.856 0 0 1-.51.138c-.331-.014-.654-.196-.933-.417a5.716 5.716 0 0 1-.911-.95 11.642 11.642 0 0 0-1.997.406 11.311 11.311 0 0 1-1.021 1.51c-.29.35-.608.655-.926.787a.793.793 0 0 1-.58.029zm1.379-1.901c-.166.076-.32.156-.459.238-.328.194-.541.383-.647.547-.094.145-.096.25-.04.361.01.022.02.036.026.044a.27.27 0 0 0 .035-.012c.137-.056.355-.235.635-.572a8.18 8.18 0 0 0 .45-.606zm1.64-1.33a12.647 12.647 0 0 1 1.01-.193 11.666 11.666 0 0 1-.51-.858 20.741 20.741 0 0 1-.5 1.05zm2.446.45c.15.162.296.3.435.41.24.19.407.253.498.256a.107.107 0 0 0 .07-.015.307.307 0 0 0 .094-.125.436.436 0 0 0 .059-.2.095.095 0 0 0-.026-.063c-.052-.062-.2-.152-.518-.209a3.881 3.881 0 0 0-.612-.053zM8.078 5.8a6.7 6.7 0 0 0 .2-.828c.031-.188.043-.343.038-.465a.613.613 0 0 0-.032-.198.517.517 0 0 0-.145.04c-.087.035-.158.106-.196.283-.04.192-.03.469.046.822.024.111.054.227.09.346z"
                          />
                        </svg>
                      </div>
                      <span class="username mx-1">Preinscripción aceptada</span>
                    </div>
                  </div>
                  <div class="timeline-content">
                    <p>
                      Su preinscripción esta aceptada y puede descargar su orden de pago.
                    </p>
                  </div>
                  <div class="timeline-footer">
                    <button
                      @click="generarConstancia"
                      class="btn btn-primary tw-gap-4f-s-12 rounded-corner"
                    >
                      Descargar constancia de Preinscripción
                    </button>
                  </div>
                  <div v-if="inscripcion.estado == 5">
                    <div v-if="habilitado_pago">
                      <b-alert show variant="success m-1">
                        <b>Importante: </b> Puede realizar su pago ya se encuentra
                        habilitado en el banco.
                      </b-alert>
                    </div>
                    <div v-else>
                      <b-alert show variant="danger m-1">
                        <b>Importante: </b> Espere 24 horas para realizar el pago al
                        banco (Días hábiles, no fines de semana), debe revisar constantemente ésta página.
                      </b-alert>
                    </div>
                  </div>
                </div>
              </li>

              <li v-if="inscripcion.estado == 2 || inscripcion.estado == 3">
                <div class="timeline-time">
                  <span class="date">{{ inscrito[0] }}</span>
                  <span class="time">{{ inscrito[1] }}</span>
                </div>

                <div class="timeline-icon">
                  <a href="javascript:;">&nbsp;</a>
                </div>

                <div class="timeline-body">
                  <div class="timeline-header">
                    <div class="d-flex justify-content-start align-items-center">
                      <div class="rounded-circle poll-icon-container text-success">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="3em"
                          height="3em"
                          viewBox="-3.5 -3 20 20"
                          fill="#fff"
                          class="bi bi-file-earmark-person"
                        >
                          <path d="M11 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                          <path
                            d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2v9.255S12 12 8 12s-5 1.755-5 1.755V2a1 1 0 0 1 1-1h5.5v2z"
                          />
                        </svg>
                      </div>
                      <span class="username mx-1">Confirmación de Inscripción</span>
                    </div>
                  </div>
                  <div class="timeline-content">
                    <div v-if="inscripcion.estado == 2 && confirmar_turno">
                      <p>
                        Debe seleccionar el turno para sus clases de preparación del
                        Ceprunsa.
                      </p>
                    </div>
                    <div v-if="inscripcion.estado == 2 && !confirmar_turno">
                      <p>
                        La confirmación de turnos para el Ceprunsa ha finalizado.
                      </p>
                    </div>
                    <div v-if="inscripcion.estado == 3">
                      <div v-if="modalidad.proceso_id == 2">
                        <p>
                          Usted ya se encuentra habilitado para sus clases, si tiene
                          problemas para descargar su ficha inicie sesión nuevamente.
                        </p>
                        <b-alert show variant="danger m-1">
                          <b>Importante: </b> Su correo para el acceso a sus clases
                          virtuales es: {{ inscripcion.correo_ceprunsa }} y su contraseña
                          para el acceso es el número de su DNI.
                        </b-alert>
                      </div>
                      <div v-else>
                        Usted ya se encuentra habilitado para rendir su examen, si tiene
                        problemas para descargar su ficha inicie sesión nuevamente.
                      </div>
                    </div>
                    <div v-if="reintegro_status">
                      <b-alert show variant="danger m-1">
                        <b>Importante: </b> Usted tiene un Reintegro pendiente de pago,
                        debe cancelarlo para poder participar del proceso
                        {{ modalidad.proceso }} {{ modalidad.fase }} {{ modalidad.anho }}.
                        <b
                          >Descargue nuevamente su constancia de Preinscripción para ver
                          el monto y detalle de su deuda.</b
                        >
                      </b-alert>
                    </div>
                    <div v-if="deuda_status">
                      <b-alert show variant="danger m-1">
                        <b>Importante: </b> Usted tiene una deuda pendiente, debe
                        cancelarlo para poder participar del proceso
                        {{ modalidad.proceso }} {{ modalidad.fase }} {{ modalidad.anho }}.
                        Descargue nuevamente su constancia de Preinscripción para ver el
                        monto y verifique que haya realizado el pago correcto.
                      </b-alert>
                    </div>
                  </div>
                  <div
                    v-if="inscripcion.estado == 2 && !reintegro_status && !deuda_status && confirmar_turno"
                    class="timeline-footer"
                  >
                    <button
                      @click="seleccionarTurno"
                      class="btn btn-success tw-gap-4f-s-12 rounded-corner"
                    >
                      Elegir turno de clases Ceprunsa
                    </button>
                  </div>
                  <div
                    v-if="inscripcion.estado == 3 && !reintegro_status && !deuda_status"
                    class="timeline-footer"
                  >
                    <button
                      @click="generarConstanciaFinal"
                      class="btn btn-primary tw-gap-4f-s-12 rounded-corner"
                    >
                      Descargar ficha de Inscripción final
                    </button>
                  </div>
                </div>
              </li>

              <li v-if="inscripcion.estado == 3 && habilitado_carnet_suficiencia">
                <div class="timeline-time">
                  <span class="date"></span>
                  <span class="time"></span>
                </div>

                <div class="timeline-icon">
                  <a href="javascript:;">&nbsp;</a>
                </div>

                <div class="timeline-body">
                  <div class="timeline-header">
                    <div class="d-flex justify-content-start align-items-center">
                      <div class="rounded-circle poll-icon-container text-success">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="3em"
                          height="3em"
                          viewBox="-3.5 -3 20 20"
                          fill="#fff"
                          class="bi bi-file-earmark-person"
                        >
                          <path d="M11 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                          <path
                            d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2v9.255S12 12 8 12s-5 1.755-5 1.755V2a1 1 0 0 1 1-1h5.5v2z"
                          />
                        </svg>
                      </div>
                      <span class="username mx-1"
                        >Descarga de Carnet Evaluación Suficiencia</span
                      >
                    </div>
                  </div>
                  <div class="timeline-content">
                    <p>
                      El carnet indica el lugar donde rendirá su evaluación, preséntelo de
                      forma obligatoria el día de su examen.
                    </p>
                  </div>
                  <div class="timeline-footer">
                    <button
                      @click="generarCarnetSuficiencia"
                      class="btn btn-primary tw-gap-4f-s-12 rounded-corner"
                    >
                      Descarga de Carnet Evaluación Suficiencia
                    </button>
                    <b-alert show variant="info m-1">
                      <b>Importante: </b> Algún aviso.
                    </b-alert>
                  </div>
                </div>
              </li>

              <li v-if="inscripcion.estado == 3 && habilitado_carnet">
                <div class="timeline-time">
                  <span class="date"></span>
                  <span class="time"></span>
                </div>

                <div class="timeline-icon">
                  <a href="javascript:;">&nbsp;</a>
                </div>

                <div class="timeline-body">
                  <div class="timeline-header">
                    <div class="d-flex justify-content-start align-items-center">
                      <div class="rounded-circle poll-icon-container text-success">
                        <svg
                          xmlns="http://www.w3.org/2000/svg"
                          width="3em"
                          height="3em"
                          viewBox="-3.5 -3 20 20"
                          fill="#fff"
                          class="bi bi-file-earmark-person"
                        >
                          <path d="M11 8a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                          <path
                            d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2v9.255S12 12 8 12s-5 1.755-5 1.755V2a1 1 0 0 1 1-1h5.5v2z"
                          />
                        </svg>
                      </div>
                      <span class="username mx-1">Descarga de Carnet Final</span>
                    </div>
                  </div>
                  <div class="timeline-content">
                    <p>
                      El carnet indica el lugar donde rendirá su evaluación, preséntelo de
                      forma obligatoria el día de su examen.
                    </p>
                  </div>
                  <div class="timeline-footer">
                    <button
                      @click="generarCarnetFinal"
                      class="btn btn-primary tw-gap-4f-s-12 rounded-corner"
                    >
                      Descargar Carnet final de Inscripción
                    </button>
                    <b-alert show variant="info m-1">
                      <b>Importante: </b> Para postulantes de Artes, Arquitectura,
                      Enfermeria y Medicina solo es válido este carnet de color guinda y
                      no el anterior de color azul que ya fue utilizado en el examen de
                      suficiencia.
                    </b-alert>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </b-card-text>
      </b-card-body>
    </b-card>
  </div>
</template>

<script>
import AppLayout from "@/Layouts/AppLayout";
import JetButton from "@/Jetstream/Button";
import TopBarPostulante from "@/Layouts/TopBarPostulante";

export default {
  props: [
    "inscripcion",
    "atenciones",
    "escuela",
    "turnos",
    "modalidad",
    "recibos",
    "tipo_extraordinario",
  ],
  components: {
    AppLayout,
    JetButton,
    TopBarPostulante,
  },
  data() {
    return {
      preinscrito: [],
      observado: [],
      rechazado: [],
      aceptado: [],
      inscrito: [],
      last: this.atenciones.length - 1,
      data_atencion: "",
      corregido: [],
      habilitado_pago: false,
      turnos_data: new Array(this.turnos.length),
      reintegro_status: false,
      deuda_status: false,
      deshabilitado: false,
      habilitado_carnet_suficiencia: false,
      habilitado_carnet: false,
      suma_total: 0,
      suma_pagada: 0,
      confirmar_turno: false,
    };
  },
  created() {
    for (var i = 0; i < this.turnos.length; i++)
      this.turnos_data[i] =
        this.turnos[i].descripcion +
        " (" +
        this.turnos[i].hora_inicio +
        " - " +
        this.turnos[i].hora_fin +
        ")";

    this.preinscrito = this.inscripcion.created_at.split(" ", -1);

    if (this.inscripcion.estado == 3)
      this.inscrito = this.inscripcion.finished_at.split(" ", -1);

    this.data_atencion = this.atenciones[this.last];
    if (this.data_atencion.estado == 2)
      this.observado = this.atenciones[this.last].fecha_atendido.split(" ", -1);

    if (this.data_atencion.estado == 'R'){
      this.rechazado = this.atenciones[this.last].fecha_atendido.split(" ", -1);
      this.razon_rechazo = this.atenciones[this.last].razon;
    }

    if (this.data_atencion.estado == 3)
      this.aceptado = this.atenciones[this.last].fecha_atendido.split(" ", -1);

    if (this.data_atencion.estado == 1 && this.atenciones.length > 1)
      this.corregido = this.atenciones[this.last].fecha_asignado.split(" ", -1);

    if (this.inscripcion.estado == 5) this.verificarPago();

    if (!this.escuela.estado || !this.modalidad.activo_reg) this.deshabilitado = true;

    if (this.escuela.estado_suficiencia && this.modalidad.descargar_carnet_suficiencia)
      this.habilitado_carnet_suficiencia = true;

    if (this.modalidad.proceso_id == 2 && this.modalidad.activo_conf) this.confirmar_turno = true;
    if (this.modalidad.descargar_carnet) this.habilitado_carnet = true;

    for (var i = 0; i < this.recibos.length; i++) {
      if (this.recibos[i].tipo_pag == "I" || this.recibos[i].tipo_pag == "P1"){
        this.suma_total = this.suma_total + parseFloat(this.recibos[i].monto_total);
        this.suma_pagada = this.suma_pagada + parseFloat(this.recibos[i].monto_pagado);
        if (parseFloat(this.recibos[i].monto_pagado) < parseFloat(this.recibos[i].monto_total)){
          this.deuda_status = true;
        }
      }
      if (this.recibos[i].tipo_pag == "R"){
        this.suma_pagada = this.suma_pagada + parseFloat(this.recibos[i].monto_pagado);
        if ((parseFloat(this.recibos[i].monto_pagado) < parseFloat(this.recibos[i].monto_total))){
          this.reintegro_status = true;
        }
         if (parseFloat(this.suma_total) <= parseFloat(this.suma_pagada)){
          this.deuda_status = false;
        }
      }
    }
  },
  mounted() {
    history.pushState(null, null, location.href);
    window.onpopstate = function () {
      window.location = this.route("modalidades");
    };
  },
  methods: {
    verObservaciones() {
      this.$inertia.get(route("preinscripciones.seguimiento.observaciones"), {
        inscripcion_id: this.inscripcion.id,
        atencion_id: this.data_atencion.id,
      });
    },
    generarConstancia() {
      window.open(route("preinscripciones.generarpdf", this.inscripcion.id), "_blank");
    },
    generarConstanciaFinal() {
      window.open(
        route("preinscripciones.generarpdffinal", this.inscripcion.id),
        "_blank"
      );
    },
    generarCarnetSuficiencia() {
      window.open(
        route("preinscripciones.generarpdfcarnet", this.inscripcion.id),
        "_blank"
      );
    },
    generarCarnetFinal() {
      window.open(
        route("preinscripciones.generarpdfcarnet", this.inscripcion.id),
        "_blank"
      );
    },
    async verificarPago() {
      await axios.get(`api/verificar/${this.inscripcion.id}`).then((response) => {
        if (response.data.habilitado) {
          this.habilitado_pago = true;
        }
      });
    },
    seleccionarTurno() {
      const Swal = require("sweetalert2");
      var self = this;
      Swal.fire({
        title: "Seleccione el turno:",
        input: "select",
        inputOptions: this.turnos_data,
        inputPlaceholder: this.turnos.length
          ? "Elija un turno de la lista"
          : "No hay turnos en este momento",
        showCancelButton: true,
      }).then(function (inputValue) {
        if (inputValue) {
          let values = {
            inscripcion: self.inscripcion.id,
            turno: self.turnos[inputValue.value].id,
          };
          axios.post(route("preinscripciones.matricula"), values).then((response) => {
            if (response.data.status) {
              self.inscripcion.estado = 3;
              self.inscripcion.correo_ceprunsa = response.data.info;
              self.show_mensaje(response.data.mensaje, response.data.status);
            } else {
              self.show_mensaje(response.data.mensaje, response.data.status);
              setTimeout(function () {
                window.location.reload(true);
              }, 3000);
            }
          });
        }
      });
    },
    show_mensaje(mensaje, status) {
      const h = this.$createElement;
      const vNodesMsg = h("p", { class: ["text-center", "mb-0"] }, [mensaje]);
      const vNodesTitle = h(
        "div",
        { class: ["d-flex", "flex-grow-1", "align-items-baseline", "mr-2"] },
        [h("strong", { class: "mr-2" }, "Mensaje:")]
      );
      this.$bvToast.toast([vNodesMsg], {
        title: [vNodesTitle],
        solid: true,
        variant: status ? "success" : "danger",
      });
    },
  },
};
</script>

<style lang="scss" scoped>
body {
  margin-top: 20px;
  background: #eee;
}

.timeline {
  list-style-type: none;
  margin: 0;
  padding: 0;
  position: relative;
}

.timeline:before {
  content: "";
  position: absolute;
  top: 5px;
  bottom: 5px;
  width: 5px;
  background: #ffffff;
  left: 20%;
  margin-left: -2.5px;
}

.timeline > li {
  position: relative;
  min-height: 50px;
  padding: 20px 0;
}

.timeline .timeline-time {
  position: absolute;
  left: 0;
  width: 18%;
  text-align: right;
  top: 30px;
}

.timeline .timeline-time .date,
.timeline .timeline-time .time {
  display: block;
  font-weight: 600;
}

.timeline .timeline-time .time {
  line-height: 16px;
  font-size: 12px;
  color: #fff;
}

.timeline .timeline-time .date {
  line-height: 24px;
  font-size: 20px;
  color: #fff;
}

.timeline .timeline-icon {
  left: 15%;
  position: absolute;
  width: 10%;
  text-align: center;
  top: 40px;
}

.timeline .timeline-icon a {
  text-decoration: none;
  width: 20px;
  height: 20px;
  display: inline-block;
  border-radius: 20px;
  background: #661122;
  line-height: 10px;
  color: #fff;
  font-size: 14px;
  border: 5px solid #f7ce14;
  transition: border-color 0.2s linear;
}

.timeline .timeline-body {
  margin-left: 23%;
  margin-right: 17%;
  background: #fff;
  position: relative;
  padding: 20px 25px;
  border-radius: 6px;
}

.timeline .timeline-body:before {
  content: "";
  display: block;
  position: absolute;
  border: 10px solid transparent;
  border-right-color: #fff;
  left: -20px;
  top: 20px;
}

.timeline .timeline-body > div + div {
  margin-top: 15px;
}

.timeline .timeline-body > div + div:last-child {
  margin-bottom: -20px;
  padding-bottom: 20px;
  border-radius: 0 0 6px 6px;
}

.timeline-header {
  padding-bottom: 10px;
  border-bottom: 1px solid #e2e7eb;
  line-height: 30px;
}

.timeline-header .username {
  font-size: 16px;
  font-weight: 600;
}

.timeline-header .username,
.timeline-header .username a {
  color: #2d353c;
}

.timeline img {
  max-width: 100%;
  display: block;
}

.timeline-content {
  letter-spacing: 0.25px;
  line-height: 18px;
  font-size: 13px;
}

.timeline-content:after,
.timeline-content:before {
  content: "";
  display: table;
  clear: both;
}

.timeline-title {
  margin-top: 0;
}

.timeline-footer {
  background: #fff;
  border-top: 1px solid #e2e7ec;
  padding-top: 15px;
}

.timeline-footer a:not(.btn) {
  color: #575d63;
}

.timeline-footer a:not(.btn):focus,
.timeline-footer a:not(.btn):hover {
  color: #2d353c;
}

.timeline-likes {
  color: #6d767f;
  font-weight: 600;
  font-size: 12px;
}

.timeline-likes .stats-right {
  float: right;
}

.timeline-likes .stats-total {
  display: inline-block;
  line-height: 20px;
}

.timeline-likes .stats-icon {
  float: left;
  margin-right: 5px;
  font-size: 9px;
}

.timeline-likes .stats-icon + .stats-icon {
  margin-left: -2px;
}

.timeline-likes .stats-text {
  line-height: 20px;
}

.timeline-likes .stats-text + .stats-text {
  margin-left: 15px;
}

.timeline-comment-box {
  background: #f2f3f4;
  margin-left: -25px;
  margin-right: -25px;
  padding: 20px 25px;
}

.timeline-comment-box .user {
  float: left;
  width: 34px;
  height: 34px;
  overflow: hidden;
  border-radius: 30px;
}

.timeline-comment-box .user img {
  max-width: 100%;
  max-height: 100%;
}

.timeline-comment-box .user + .input {
  margin-left: 44px;
}

.lead {
  margin-bottom: 20px;
  font-size: 21px;
  font-weight: 300;
  line-height: 1.4;
}

.text-danger,
.text-red {
  color: #ff5b57 !important;
}

.svg-icon {
  display: block;
  margin: 0 auto;
  position: absolute;
  top: calc(50% - 14px);
  left: calc(50% - 14px);
}
.poll-icon-container {
  height: 50px;
  width: 50px;
  position: relative;
  border-radius: 50%;
  background-color: #661122;
}
</style>
