<script setup>
import axios from 'axios';
import { FilterMatchMode } from '@primevue/core/api';
import Column from 'primevue/column';
import DataTable from 'primevue/datatable';
import InputText from 'primevue/inputtext';
import { computed, onMounted, ref } from 'vue';

const columnas = [
    { campo: 'codigo', titulo: 'Código', ejemplo: 'Ej. EQ' },
    { campo: 'cliente', titulo: 'Cliente', ejemplo: 'Ej. Norte' },
    { campo: 'tipo', titulo: 'Tipo', ejemplo: 'Ej. Laptop' },
    { campo: 'estado', titulo: 'Estado', ejemplo: 'Ej. Entregado' },
    { campo: 'fecha_entrega', titulo: 'Fecha de Entrega', ejemplo: 'Ej. 2026-11' },
];

function crearFiltros() {
    return Object.fromEntries(
        columnas.map(({ campo }) => [campo, { value: null, matchMode: FilterMatchMode.CONTAINS }]),
    );
}

const equipos = ref([]);
const filtros = ref(crearFiltros());
const cargando = ref(true);
const error = ref(false);
const hayFiltros = computed(() => Object.values(filtros.value).some(({ value }) => Boolean(value)));

async function cargarEquipos() {
    cargando.value = true;
    error.value = false;

    try {
        const { data } = await axios.get('/api/equipos', {
            headers: { Accept: 'application/json' },
        });
        equipos.value = data;
    } catch {
        error.value = true;
    } finally {
        cargando.value = false;
    }
}

onMounted(cargarEquipos);
</script>

<template>
    <header class="site-header">
        <div class="site-header__content">
            <span class="site-brand">Leasein</span>
        </div>
    </header>

    <main class="inventory">
        <div class="inventory-heading">
            <h1 id="equipos-titulo">Equipos</h1>
        </div>

        <div v-if="error" class="inventory-feedback" role="alert">
            <p>No se pudieron cargar los equipos.</p>
            <button class="inventory-button" type="button" @click="cargarEquipos">Reintentar</button>
        </div>
        <p v-else-if="cargando" class="inventory-feedback" role="status">Cargando equipos…</p>

        <section v-else class="inventory-panel" aria-labelledby="equipos-titulo">
            <div class="inventory-toolbar">
                <p class="inventory-total">
                    {{ equipos.length }} {{ equipos.length === 1 ? 'equipo registrado' : 'equipos registrados' }}
                </p>
                <button
                    class="inventory-button"
                    type="button"
                    :disabled="!hayFiltros"
                    @click="filtros = crearFiltros()"
                >
                    Limpiar filtros
                </button>
            </div>

            <DataTable
                v-model:filters="filtros"
                :value="equipos"
                data-key="id"
                filter-display="row"
                :pt="{
                    tableContainer: { class: 'inventory-scroll', tabindex: 0, role: 'region', 'aria-label': 'Tabla de equipos' },
                }"
            >
                <template #empty>
                    <p class="inventory-empty" role="status">
                        {{ hayFiltros ? 'No hay equipos que coincidan con los filtros.' : 'No hay equipos registrados.' }}
                    </p>
                </template>

                <Column
                    v-for="columna in columnas"
                    :key="columna.campo"
                    :field="columna.campo"
                    :header="columna.titulo"
                    :header-class="`inventory-column--${columna.campo}`"
                    :show-filter-menu="false"
                    :show-clear-button="false"
                >
                    <template #filter="{ filterModel, filterCallback }">
                        <InputText
                            v-model="filterModel.value"
                            class="inventory-filter"
                            :aria-label="`Filtrar por ${columna.titulo}`"
                            :placeholder="columna.ejemplo"
                            @input="filterCallback()"
                        />
                    </template>

                    <template #body="{ data }">
                        <span v-if="columna.campo === 'codigo'" class="equipment-code">{{ data.codigo }}</span>
                        <span v-else-if="columna.campo === 'estado'" class="equipment-status" :data-estado="data.estado">
                            {{ data.estado }}
                        </span>
                        <time v-else-if="columna.campo === 'fecha_entrega'" :datetime="data.fecha_entrega">
                            {{ data.fecha_entrega }}
                        </time>
                        <template v-else>{{ data[columna.campo] }}</template>
                    </template>
                </Column>
            </DataTable>
        </section>
    </main>
</template>
