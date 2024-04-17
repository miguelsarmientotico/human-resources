require('./bootstrap');

// Import modules...
import Vue from 'vue';
//import Buefy from 'buefy'
//import 'buefy/dist/buefy.css'
import { createPinia, PiniaVuePlugin } from 'pinia';
import { App as InertiaApp, plugin as InertiaPlugin } from '@inertiajs/inertia-vue';
import { InertiaProgress } from '@inertiajs/progress';
import { ValidationProvider, extend, localize } from 'vee-validate';
import { ValidationObserver } from 'vee-validate';
import * as rules from "vee-validate/dist/rules";
//import { messages } from 'vee-validate/dist/locale/es.json';
import es from 'vee-validate/dist/locale/es.json';
import vSelect from 'vue-select'
Vue.component('v-select', vSelect)
import 'vue-select/dist/vue-select.css';
import * as VueGoogleMaps from "vue2-google-maps";
import VueFormulate from '@braid/vue-formulate';
import { es as spanish } from '@braid/vue-formulate-i18n';
import piniaPluginPersistedstate from 'pinia-plugin-persistedstate'

import FormulateVSelectPlugin from '@cone2875/vue-formulate-select'
import 'vue-select/dist/vue-select.css';


//Vue.use(Buefy, {
//defaultIconPack: 'fas',
//});
Vue.use(VueFormulate, {
    plugins: [
        spanish,
        FormulateVSelectPlugin,
    ],
    locale: 'es'
});

Vue.use(VueGoogleMaps, {
    load: {
        key: "AIzaSyDp3Ud3SixagW8bJOwtosy5bBMB5JRNS_k"
    },
});

const app = document.getElementById('app');
Vue.mixin({ methods: { route } });
Vue.use(InertiaPlugin);
Vue.use(PiniaVuePlugin);
const pinia = createPinia();
pinia.use(piniaPluginPersistedstate);

import { BootstrapVue, IconsPlugin } from 'bootstrap-vue'

Vue.use(BootstrapVue)
Vue.use(IconsPlugin)

import Permissions from "./Plugins/Permissions";
Vue.use(Permissions);

Vue.filter("capitalize", function (value) {
    if (!value)
        return '';
    value = value.toString();
    return value.charAt(0).toUpperCase() + value.slice(1);
});

// Install VeeValidate rules and localization
Object.keys(rules).forEach(rule => {
    extend(rule, rules[rule]);
});

localize('es', es);

// Add a rule.
extend('secret', {
    validate: value => value === 'example',
    message: 'This is not the magic word'
});

// Register it globally
Vue.component('ValidationProvider', ValidationProvider);
Vue.component('ValidationObserver', ValidationObserver);

import config from "./config"

new Vue({
    data: {
        app_url: config.APP_URL
    },
    render: (h) =>
        h(InertiaApp, {
            props: {
                initialPage: JSON.parse(app.dataset.page),
                resolveComponent: (name) => require(`./Pages/${name}`).default,
            },
        }),
    pinia,
}).$mount(app);

InertiaProgress.init({ color: '#4B5563' });
