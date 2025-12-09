<template>
    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center gap-4 mb-4">
                <div class="position-relative">
                    <div class="border border-2 border-primary rounded-circle">
                        <img src="/public/assets/images/profile/user-1.jpg" class="rounded-circle m-1" alt="user1" width="60">
                    </div>
                    <!-- <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-primary"> 3
                        <span class="visually-hidden">unread messages</span>
                    </span> -->
                </div>
                <div>
                    <h3 class="fw-semibold">{{ user_admin.firstname }} {{ user_admin.lastname }}</h3>
                    <span>{{ now }}</span>
                </div>
            </div>
        </div>
        <!-- chacar esta pagina para arrglar esto -->
        <!-- https://bootstrapdemos.adminmart.com/modernize/dist/main/index.html -->
        
        <div class="col-12">
        </div>
        <div class="col-lg-12">
            <div class="table-responsive mb-4 border rounded-1">
                <table class="table text-nowrap mb-0 align-middle">
                    <thead class="text-dark fs-4">
                        <tr>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">#</h6>
                            </th>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">Nombre</h6>
                            </th>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">PON S/N</h6>
                            </th>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">IP</h6>
                            </th>
                            <th>
                                <h6 class="fs-4 fw-semibold mb-0">Status</h6>
                            </th>
                            <th class="text-center">
                                <h6 class="fs-4 fw-semibold mb-0">Acciones</h6>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(user, inx) in users.data" :key="user.id">
                            <td>{{ inx + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="/public/assets/images/profile/user-circle.png" class="rounded-circle" width="40" height="40">
                                    <div class="ms-3">
                                        <h6 class="fs-4 fw-semibold mb-0">{{ user.firstname }} {{ user.lastname }}</h6>
                                        <span class="fw-normal" v-if="user.role_id == 3">Cliente</span>
                                        <span class="fw-normal" v-else>Desconocido</span>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center">
                                    <span v-if="user.internet_service.sn == null && !user.internet_service.ip" class="mb-1 badge bg-warning-subtle text-warning">Pendiente</span>
                                    <span v-else-if="user.internet_service.sn" class="mb-1 badge bg-info-subtle text-info">{{ user.internet_service.sn }}</span>
                                    <span v-else class="mb-1 badge bg-secondary-subtle text-secondary">No aplica</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center">
                                    <span v-if="user.internet_service.ip == null && !user.internet_service.sn" class="mb-1 badge bg-warning-subtle text-warning">Pendiente</span>
                                    <span v-else-if="user.internet_service.ip" class="mb-1 badge bg-info-subtle text-info">{{ user.internet_service.ip }}</span>
                                    <span v-else class="mb-1 badge bg-secondary-subtle text-secondary">No aplica</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex align-items-center">
                                    <div v-if="user.last_payment">
                                        <span v-if="user.last_payment.status == 'paid'" class="mb-1 badge text-bg-success">Pagado</span>
                                        <span v-else class="mb-1 badge text-bg-danger">Pendiente</span>
                                    </div>
                                    <div v-else>
                                        <span class="mb-1 badge  bg-secondary-subtle text-secondary">Sin información</span>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    <a class="btn btn-light" :href="'/users/edit/' + user.uuid">
                                        <i class="ti ti-pencil"></i>
                                    </a>
                                    <a v-if="user.role_id == 3" class="btn btn-light" :href="'/users/show/' + user.uuid">
                                        <i class="ti ti-credit-card"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- <div class="col-lg-4 d-flex align-items-stretch">
            <div class="card w-100">
                <div class="card-body p-4">
                    <div class="mb-4">
                        <h5 class="card-title fw-semibold">Recent Transactions</h5>
                    </div>
                    <ul class="timeline-widget mb-0 position-relative mb-n5">
                        <li class="timeline-item d-flex position-relative overflow-hidden">
                            <div class="timeline-time text-dark flex-shrink-0 text-end">
                                09:30
                            </div>
                            <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                                <span class="timeline-badge border-2 border border-primary flex-shrink-0 my-8"></span>
                                <span class="timeline-badge-border d-block flex-shrink-0"></span>
                            </div>
                            <div class="timeline-desc fs-3 text-dark mt-n1">
                                Payment received from John Doe of $385.90
                            </div>
                        </li>
                        <li class="timeline-item d-flex position-relative overflow-hidden">
                            <div class="timeline-time text-dark flex-shrink-0 text-end">
                                10:00 am
                            </div>
                            <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                                <span class="timeline-badge border-2 border border-info flex-shrink-0 my-8"></span>
                                <span class="timeline-badge-border d-block flex-shrink-0"></span>
                            </div>
                            <div class="timeline-desc fs-3 text-dark mt-n1 fw-semibold">
                                New sale recorded
                                <a href="javascript:void(0)" class="text-primary d-block fw-normal">#ML-3467</a>
                            </div>
                        </li>
                        <li class="timeline-item d-flex position-relative overflow-hidden">
                            <div class="timeline-time text-dark flex-shrink-0 text-end">
                                12:00 am
                            </div>
                            <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                                <span class="timeline-badge border-2 border border-success flex-shrink-0 my-8"></span>
                                <span class="timeline-badge-border d-block flex-shrink-0"></span>
                            </div>
                            <div class="timeline-desc fs-3 text-dark mt-n1">
                                Payment was made of $64.95 to Michael
                            </div>
                        </li>
                        <li class="timeline-item d-flex position-relative overflow-hidden">
                            <div class="timeline-time text-dark flex-shrink-0 text-end">
                                09:30 am
                            </div>
                            <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                                <span class="timeline-badge border-2 border border-warning flex-shrink-0 my-8"></span>
                                <span class="timeline-badge-border d-block flex-shrink-0"></span>
                            </div>
                            <div class="timeline-desc fs-3 text-dark mt-n1 fw-semibold">
                                New sale recorded
                                <a href="javascript:void(0)" class="text-primary d-block fw-normal">#ML-3467</a>
                            </div>
                        </li>
                        <li class="timeline-item d-flex position-relative overflow-hidden">
                            <div class="timeline-time text-dark flex-shrink-0 text-end">
                                09:30 am
                            </div>
                            <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                                <span class="timeline-badge border-2 border border-danger flex-shrink-0 my-8"></span>
                                <span class="timeline-badge-border d-block flex-shrink-0"></span>
                            </div>
                            <div class="timeline-desc fs-3 text-dark mt-n1 fw-semibold">
                                New arrival recorded
                            </div>
                        </li>
                        <li class="timeline-item d-flex position-relative overflow-hidden">
                            <div class="timeline-time text-dark flex-shrink-0 text-end">
                                12:00 am
                            </div>
                            <div class="timeline-badge-wrap d-flex flex-column align-items-center">
                                <span class="timeline-badge border-2 border border-success flex-shrink-0 my-8"></span>
                            </div>
                            <div class="timeline-desc fs-3 text-dark mt-n1">Payment Done</div>
                        </li>
                    </ul>
                </div>
            </div>
        </div> -->
    </div>
</template>
  
<script>
import moment from 'moment';
export default {
    name: 'DashboardComponent',
    props: {
        user_admin: {
            type: Text,
            required: false
        }
    },
    data() {
        return {
            users:[],
            filters: {
                searchv: '',
                page: null,
                role: '' // Filtro para roles
            },
            now: ''
        };
    },
    mounted() {
        this.getData();
    },
    filters: {
        moment: function(date) {
            return moment(date).locale('es').format('LL');
        },
    },
    methods: {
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
            axios.get('/api/users/status_pay_user',{
                params:this.filters
            }).then(res => {
                if(res?.data?.status){
                    this.users = res.data.users;
                }
            }).catch(error => {
                console.log(error)
            })
            this.now = new Date();
        },
    },
};
</script>
<style scoped>

</style>  
  