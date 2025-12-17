<template>
    <div class="container-fluid">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-4">Datos de cliente </h5>
                    <div class="row">
                        <div style="justify-content: center; align-items: center; display: flex;" class="col-lg-6 text-center">
                            <div>
                                <div class="text-center pb-4">
                                    <img src="../../../../public/assets/images/logos/skylink.png" alt="modernize-img" class="img-fluid" width="180"/>
                                </div>
                                <h4 class="card-title">{{ formData.firstname }}</h4>
                                <p class="card-subtitle mb-4">
                                    {{ formData.lastname }}
                                </p>
                                <div>
                                    <span class=" align-items-center">
                                        {{ formData.email }}
                                    </span>
                                    <span class="fs-2 align-items-center"><br>
                                        {{ formData.phone }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <h4 class="card-title">Plan actual : <span class="text-success">{{ formData.internet_service.service_name }}</span></h4>
                            <p class="card-subtitle">Gracias por ser un miembro {{ formData.internet_service.service_name }} y apoyar nuestro servicio.</p>
                            <div class="d-flex align-items-center justify-content-between mt-7 mb-3">
                                <div class="d-flex align-items-center gap-3">
                                <div class="text-bg-light rounded-1 p-6 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-world text-dark d-block fs-7" width="22" height="22"></i>
                                </div>
                                <div>
                                    <p class="mb-0">Plan actual</p>
                                    <h5 class="fs-4 fw-semibold">${{ formData.internet_service.price }} Por Mes</h5>
                                </div>
                                </div>
                            </div>
                            <hr>
                            <div v-if="hasPaidThisMonth == false">
                                <div v-if="pendingMonths.length > 0">
                                    <h4>Meses pendientes:</h4>
                                    <ul>
                                        <li v-for="(month, index) in pendingMonths" :key="index">
                                            {{ month.month }} <span v-if="month.is_current_month">(mes actual)</span>
                                        </li>
                                    </ul>

                                    <!-- Mostrar total base sin el cargo extra -->
                                    <p><strong>Subtotal: ${{ totalToPay - extraCharge }}</strong></p>

                                    <!-- Mostrar cargo extra si aplica -->
                                    <div v-if="extraCharge > 0">
                                        <p><strong>Cargo por atraso: ${{ extraCharge }}</strong></p>
                                        <p><strong>Total final: ${{ totalToPay }}</strong></p>
                                    </div>

                                    <div v-else>
                                        <p><strong>Total a pagar: ${{ totalToPay }}</strong></p>
                                    </div>

                                    <button v-if="admin_role == 1" style="float: right;" class="btn btn-success" @click="payMonth">Pagar</button>
                                </div>
                            </div>

                            <div v-else>
                                <div class="alert alert-success" role="alert">
                                    El usuario no tiene pagos pendientes.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-4">Historial de pagos</h5>
                    <div class="row">
                        <div id="note-full-container" class="note-has-grid row">
                            <div class="col-md-4 single-note-item all-category" v-for="(payment, index) in paymentHistory" :key="index">
                                <div class="card card-body">
                                <span class="side-stick"></span>
                                <h6 class="note-title text-truncate w-75 mb-0">
                                    Pago
                                </h6>
                                <p class="note-date fs-2">{{ formatDate(payment.payment_date) }}</p>
                                <div class="note-content">
                                    <p class="note-inner-content">
                                    Monto: ${{ payment.amount }} <br />
                                    Método: {{ payment.payment_method }} <br />
                                    Estado: 
                                    <span :class="{
                                        'badge bg-success': payment.status === 'paid',
                                        'badge bg-warning text-dark': payment.status === 'pending',
                                        'badge bg-danger': payment.status === 'failed'
                                    }">
                                        {{ translateStatus(payment.status) }}
                                    </span>
                                    </p>
                                </div>
                                <div class="d-flex align-items-center">
                                    <i class="ti ti-calendar-event me-2"></i>
                                    <small class="text-muted">Referencia: #{{ payment.id }}</small>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import moment from 'moment';
export default {
    name: "UsersShowComponent",
    props: {
        uuid: {
            type: String,
            required: true,
        },
        admin_role: {
            type: String,
            required: true,
        },
    },
    data() {
        return {
            formData: {
                email: "",
                firstname: "",
                lastname: "",
                phone: "",
                role_id: "",
                picture: null,  // Imagen subida
                subscription: {
                    id: "",
                    plan: "",
                    start_date: ""/* ,
                    end_date: "", */
                },
                internet_service: {
                    service_name: "",
                    speed: "",
                    price: "",
                },
                subscription_internet_service: {
                    service_id: "",
                },
            },
            plansData: {
                basic: { speed: "5", price: "279" },
                advanced: { speed: "10", price: "389" },
                premium: { speed: "20", price: "499" },
            },
            roles: [],
            hasPaidThisMonth: false,
            pendingMonths: [],
            totalToPay: 0,
            extraCharge: 100,
            paymentHistory: [],
        };
    },
    mounted() {
        this.getRoles();
        this.getData();
    },
    methods: {
        translateStatus(status) {
            const statuses = {
                paid: 'Pagado',
                pending: 'Pendiente',
                failed: 'Fallido',
                canceled: 'Cancelado',
            };
            return statuses[status] || 'Desconocido';
        },
        formatDate(dateStr) {
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            return new Date(dateStr).toLocaleDateString('es-MX', options);
        },
        updateInternetService() {
            const selectedPlan = this.formData.subscription.plan;
            const planDetails = this.plansData[selectedPlan];
            if (planDetails) {
                this.formData.internet_service.speed = planDetails.speed;
                this.formData.internet_service.price = planDetails.price;
            }
        },
        // Método para obtener los roles desde el servidor
        getRoles() {
            axios.get("/api/roles").then((res) => {
				if (res.data.status) {
					this.roles = res.data.roles;
				}
			})
			.catch((error) => {
				console.log("Error al obtener roles", error);
			});
        },

        // Método para obtener los datos del usuario
        getData() {
            axios.get(`/api/users/edit/${this.uuid}`).then((res) => {
				if (res.data.status) {
                    if(res.data.subscription){
                        this.formData = {
                            email: res.data.user.email,
                            firstname: res.data.user.firstname,
                            lastname: res.data.user.lastname,
                            phone: res.data.user.phone,
                            role_id: res.data.user.role_id,
                            picture: null,  // No cargamos imagen por defecto
                            subscription: {
                                id: res.data.subscription.id,
                                plan: res.data.subscription.plan,
                                start_date: res.data.subscription.start_date,
                                end_date: "",
                            },
                            internet_service: {
                                service_name: res.data.internetService.service_name,
                                speed: res.data.internetService.speed,
                                price: res.data.internetService.price,
                            },
                            subscription_internet_service: {
                                service_id: "",
                            },
                        };
                        this.formData.subscription.start_date = moment().format("YYYY-MM-DD");
                    }else{
                        this.formData = {
                            email: res.data.user.email,
                            firstname: res.data.user.firstname,
                            lastname: res.data.user.lastname,
                            phone: res.data.user.phone,
                            role_id: res.data.user.role_id,
                            picture: null,  // No cargamos imagen por defecto
                            subscription: {
                                id: "",
                                plan: "",
                                start_date: "",
                                end_date: "",
                            },
                            internet_service: {
                                service_name: "",
                                speed: "",
                                price: "",
                            },
                            subscription_internet_service: {
                                service_id: "",
                            },
                        };
                        this.formData.subscription.start_date = moment().format("YYYY-MM-DD");
                    }

                    if(this.formData.internet_service.service_name == 'basic'){
                        this.formData.internet_service.service_name = 'Basico'
                    }else if(this.formData.internet_service.service_name == 'advanced'){
                        this.formData.internet_service.service_name = 'Avanzado'
                    }else if(this.formData.internet_service.service_name == 'premium'){
                        this.formData.internet_service.service_name = 'Premium'
                    }
                    this.SubscriptionPaymentStatus();
				}
			}).catch((error) => {
				console.log("Error al obtener datos del usuario", error);
			});
        },
        SubscriptionPaymentStatus() {
            axios.get(`/api/users/status_pay/${this.uuid}`).then((res) => {
                if (res.data.status) {
                    this.hasPaidThisMonth = res.data.hasPaidThisMonth;
                    this.pendingMonths = res.data.pending_months;
                    this.totalToPay = res.data.total_to_pay;
                    this.extraCharge = res.data.extra_charge; // <- nuevo
                    this.paymentHistory = res.data.history;
                }
            }).catch((error) => {
                console.log("Error al obtener datos del usuario", error);
            });
        },
        payMonth(){
            swal({
                title: "¿El cliente esta seguro de pagar?",
                icon: "info",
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
            }).then((willPay) => {
                if (willPay) {
                    const formData = new FormData();
                        formData.append('subscription_id', this.formData.subscription.id);

                        axios.post("/api/users/pay_month", formData).then((res) => {
                            if (res.data.status) {
                                swal({
                                    title: res.data.message,
                                    icon: "success",
                                }).then(() => {
                                    window.location.href = "/users/show/" + this.uuid;
                                });
                            }
                        }).catch((error) => {
                            console.log("Error al crear usuario", error);
                        });
                }else{
                    this.getData();
                }
            });
        }
    }
};
</script>

<style scoped>
/* Estilos específicos del componente */
</style>
