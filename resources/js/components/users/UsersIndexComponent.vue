<template>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 d-flex align-items-stretch">
                <div class="card w-100">
                    <div class="card-body p-4">
                        <h5 class="card-title fw-semibold mb-4">Lista de Usuarios</h5>
                        <div class="row mb-3">
                            <div class="col-md-6 d-flex align-items-center">
                                <select v-model="filters.role" class="form-select" @change="getData">
                                    <option value="">Todos los Roles</option>
                                    <option v-for="role in roles" :key="role.key" :value="role.key">{{ role.value }}</option>
                                </select>
                                <div class="input-group">
                                    <input type="text" class="form-control search-control" placeholder="Buscar..." v-model="filters.searchv" @keyup.enter="getData">
                                    <button class="btn btn-outline-secondary" @click="getData"><i class="ti ti-search"></i></button>
                                </div>
                            </div>
                            <div class="col-md-6 text-end">
                                <button v-if="in_array_perms('create')" class="btn btn-light px-4" @click="redirectToCreateUser">Nuevo Usuario</button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table text-nowrap mb-0 align-middle">
                                <thead class="text-dark fs-4">
                                    <tr>
                                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Usuario</h6></th>
                                        <!-- <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Correo electrónico</h6></th> -->
                                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Teléfono</h6></th>
                                        <th class="border-bottom-0"><h6 class="fw-semibold mb-0">Rol</h6></th>
                                        <th class="border-bottom-0 text-center"><h6 class="fw-semibold mb-0">Acciones</h6></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(user, inx) in users.data" :key="user.id">
                                        <td><h6 class="fw-semibold mb-1">{{ user.firstname }} {{ user.lastname }}</h6></td>
                                        <!-- <td><span>{{ user.email }}</span></td> -->
                                        <td><span>{{ user.phone }}</span></td>
                                        <td>
                                            <span v-if="user.role_id == 1">Administrador</span>
                                            <span v-else-if="user.role_id == 2">Instalador</span>
                                            <span v-else-if="user.role_id == 3">Cliente</span>
                                            <span v-else>Desconocido</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center align-items-center gap-2">
                                                <a class="btn btn-light btn-sm" :href="'/users/edit/' + user.uuid">
                                                    <i class="ti ti-pencil"></i>
                                                </a>
                                                <a v-if="user.role_id == 3" class="btn btn-light btn-sm" :href="'/users/show/' + user.uuid">
                                                    <i class="ti ti-settings"></i>
                                                </a>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="flexSwitchCheckDefault" :checked="user.deleted_at === null" @change="toggleDelete(user.id, inx)">
                                                    <label class="form-check-label" for="flexSwitchCheckDefault">
                                                        {{ user.deleted_at === null ? 'Activo' : 'Inactivo' }}
                                                    </label>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            <Bootstrap5Pagination :data="users" @pagination-change-page="getData"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>  
<script>
export default {
    name: 'UsersIndexComponent',
    props: {
    },
    data() {
        return {
            message: 'Componente de ejemplo',
            users:[],
            roles: [],
            filters: {
                searchv: '',
                page: null,
                role: '' // Filtro para roles
            },
        };
    },
    beforeCreate() {
    },
    created() {
    },
    beforeMount() {
    },
    mounted() {
        this.$apiAuth(axios,this.getData);
    },
    beforeUpdate() {
    },
    updated() {
    },
    beforeUnmount() {
    },
    unmounted() {
        console.log('unmounted');
    },
    methods: {
        getRoles() {
            axios.get("/api/roles").then((res) => {
                if (res.data.status) {
                    this.roles = res.data.roles;
                }
            }).catch((error) => {
                console.log(error);
            });
        },
        getData(page){
            if(typeof this.filters !== 'undefined'){
                    if(page != null && typeof page === 'number') {
                        this.filters['page'] = page;
                    }

                    if(typeof searchv !== 'undefined'){
                        this.filters['searchv'] = searchv;
                    }
            }
            this.users = [];
            axios.get('/api/users/index',{
                params:this.filters
            }).then(res => {
                if(res?.data?.status){
                this.users = res.data.users;
                this.getRoles();
                }
            }).catch(error => {
                console.log(error)
            })
        },
        toggleDelete(userId, index) {
            if (this.users.data[index].deleted_at === null) {
                // Lógica para marcar como eliminado
                swal({
                    title: "¿Estás seguro?",
                    icon: "warning",
                    buttons: {
                        cancel: "Cancelar",
                        confirm: {
                            text: "Continuar",
                            value: true,
                            visible: true,
                            className: "btn-danger",
                            closeModal: true
                        }
                    },
                    dangerMode: true,
                }).then((willDelete) => {
                    if (willDelete) {
                        axios.delete(`/api/users/delete/${userId}`).then(res => {
                            if (res.data.status) {
                            this.users.data[index].deleted_at = new Date(); // Por ejemplo, establecer la fecha actual como deleted_at
                            } else {
                            console.log('Error al eliminar');
                            }
                        }).catch(error => {
                            console.error('Error:', error);
                        });
                    }else{
                        this.getData();
                    }
                });
            } else {
                // Lógica para restaurar (si es necesario)
                // Por ejemplo, restaurar desde la papelera
                axios.post(`/api/users/restore/${userId}`).then(res => {
                    if (res.data.status) {
                    this.users.data[index].deleted_at = null; // Restaurar eliminación
                    } else {
                    console.log('Error al restaurar');
                    }
                }).catch(error => {
                    console.error('Error:', error);
                });
            }
        },
        in_array_perms(perm){
            /* return(this.arrayperms.includes(perm)); */
        }
    },
    watch: {
        inputValue(newValue, oldValue) {
            console.log('Nuevo valor de entrada:', newValue);
            console.log('Valor anterior de entrada:', oldValue);
        }
    },
};
</script>
<style>
.btn {
    --bs-btn-border-width: none;
}
</style>
<style scoped>

</style>
