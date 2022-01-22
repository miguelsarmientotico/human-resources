<template>
    <ol class="breadcrumb float-left">
        <li class="breadcrumb-item" v-for="tab in tabs" :key="tab.name" :class="tab.active ? 'active': ''">
            <inertia-link :href="tab.path">{{ tab.name }}</inertia-link>
        </li>
    </ol>
</template>

<script>
    export default {
        name: "Breadcum",
        props: {
            tabs: { type: Array },
        },
    }
</script>