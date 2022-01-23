<template>
    <admin-layout>
        <div class="card">
            <div class="card-header">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('dashboard')">Inicio</inertia-link>
                    </li>
                    <li class="breadcrumb-item">
                        <inertia-link :href="route('admin.tipo_docs.index')">Tipos de documentos</inertia-link>
                    </li>
                    <li class="breadcrumb-item active">
                        {{ accion }} tipo de documento
                    </li>
                </ol>
            </div>
            <div class="card-body">
                <b-form>
                    <b-form-group id="input-group-1" label="Titulo:" label-for="input-1">
                        
                        <b-form-input
                            id="input-1"
                            v-model="form.titulo"
                            placeholder="Titulo"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.titulo" class="text-danger">
                            {{ $page.props.errors.titulo }}
                        </div>                               
                    </b-form-group>
                    <b-form-group id="input-group-2" label="Descripcion:" label-for="input-2">
                        <quill-editor
                                id="descripcion"
                                ref="myQuillEditor"
                                v-model="form.descripcion"
                                :options="editorOption"
                                required
                                @blur="onEditorBlur($event)"
                                @focus="onEditorFocus($event)"
                                @ready="onEditorReady($event)"
                            /> 
                        <div v-if="$page.props.errors.descripcion" class="text-danger">
                            {{ $page.props.errors.descripcion }}
                        </div>                               
                    </b-form-group>
                    <b-form-group id="input-group-3" label="Extension:" label-for="input-3">
                        <b-form-input
                            id="input-3"
                            v-model="form.ext_permitida"
                            placeholder="Extension permitida"
                            autocomplete="off"
                            :readonly="accion == 'Mostrar'"
                        ></b-form-input>
                        <div v-if="$page.props.errors.ext_permitida" class="text-danger">
                            {{ $page.props.errors.ext_permitida }}
                        </div>                               
                    </b-form-group>
                    <b-button
                        v-if="accion == 'Crear'"
                        @click="registrar"
                        variant="success"
                    >
                        Registrar
                    </b-button>
                    <b-button
                        v-else-if="accion == 'Mostrar'"
                        @click="accion = 'Editar'"
                        variant="warning"
                        >Editar</b-button
                    >
                    <b-button
                        v-else-if="accion == 'Editar'"
                        @click="actualizar"
                        variant="success"
                    >
                        Actualizar
                    </b-button>
                </b-form>
            </div>
        </div>
    </admin-layout>
</template>

<script>
import AdminLayout from "@/Layouts/AdminLayout";
import 'quill/dist/quill.core.css';
import 'quill/dist/quill.snow.css';
import 'quill/dist/quill.bubble.css';
import { quillEditor } from 'vue-quill-editor';

export default {
    name: "admin.tipo_docs.mostrar",
    props: ["tipo_doc"],
    components: {
        AdminLayout,
        quillEditor,
    },
    data() {
        return {
            accion: "",
            form: {},
            editorOption: {
                // Some Quill options...
            },
        };
    },
    computed: {
        editor() {
            return this.$refs.myQuillEditor.quill
        },
    },
    created() {
        if (!this.tipo_doc || !this.tipo_doc.id) {
            this.accion = "Crear";
        } else {
            this.form = {
                id: this.tipo_doc.id,
                titulo: this.tipo_doc.titulo,
                descripcion: this.tipo_doc.descripcion,
                ext_permitida: this.tipo_doc.ext_permitida,
            };

            this.accion = "Mostrar";
        }
    },
    methods: {
        registrar() {
            this.$inertia.post(route("admin.tipo_docs.store"), this.form);
        },
        actualizar() {
            this.$inertia.put(route("admin.tipo_docs.update", [this.tipo_doc.id]), this.form);
        },
        onEditorBlur(quill) {
            //console.log('editor blur!', quill)
        },
        onEditorFocus(quill) {
            //console.log('editor focus!', quill)
        },
        onEditorReady(quill) {
            //console.log('editor ready!', quill)
        },
        onEditorChange({ quill, html, text }) {
            //console.log('editor change!', quill, html, text)
            this.form.descripcion = html
        },
    }
};
</script>