<template>
    <div class="container-fluid">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-4">Editar Usuario</h5>
                    <div class="card"> 
                        <div class="card-body">
                            <form @submit.prevent="submitForm">
                                <!-- Campo para el email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" v-model="formData.email" class="form-control" id="email" placeholder="Introduce el correo electrónico" required />
                                </div>

                                <!-- Campo para el nombre -->
                                <div class="mb-3">
                                    <label for="firstname" class="form-label">Nombre</label>
                                    <input type="text" v-model="formData.firstname" class="form-control" id="firstname" placeholder="Introduce el nombre" required />
                                </div>

                                <!-- Campo para el apellido -->
                                <div class="mb-3">
                                    <label for="lastname" class="form-label">Apellido</label>
                                    <input type="text" v-model="formData.lastname" class="form-control" id="lastname" placeholder="Introduce el apellido" required/>
                                </div>

                                <!-- Campo para el teléfono -->
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Teléfono</label>
                                    <input type="text" v-model="formData.phone" class="form-control" id="phone" placeholder="Introduce el número de teléfono"/>
                                </div>

                                <!-- Campo para el rol -->
                                <div class="mb-3">
                                    <label for="role_id" class="form-label">Rol</label>
                                    <select id="roleSelect" class="form-select" v-model="formData.role_id" required>
                                        <option value="" disabled>
                                            Selecciona un rol
                                        </option>
                                        <option v-for="role in roles" :key="role.key" :value="role.key">
                                            {{ role.value }}
                                        </option>
                                    </select>
                                </div>

                                <!-- Campo para la imagen -->
                                <div class="mb-3">
                                    <label for="picture" class="form-label">QR</label>
                                    <input type="file" @change="handleImageUpload" class="form-control" id="picture"/>
                                </div>

                                <!-- Campos para la suscripción -->
                                <div class="mb-3">
                                    <label for="plan" class="form-label">Plan</label>
                                    <select id="plan" v-model="formData.subscription.plan" @change="updateInternetService" class="form-select">
                                        <option value="" disabled selected>Seleccione un plan</option>
                                        <option value="basic">Básico</option>
                                        <option value="advanced">Avanzado</option>
                                        <option value="premium">Premium</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="start_date" class="form-label">Fecha de Inicio</label>
                                    <input type="date" v-model="formData.subscription.start_date" class="form-control" id="start_date" required />
                                </div>

                                <!-- <div class="mb-3">
                                    <label for="end_date" class="form-label">Fecha de Fin</label>
                                    <input type="date" v-model="formData.subscription.end_date" class="form-control" id="end_date" required />
                                </div> -->

                                <!-- Campos para los servicios de internet -->
                                <!-- <div class="mb-3">
                                    <label for="service_name" class="form-label">Nombre del Servicio</label>
                                    <input type="text" v-model="formData.internet_service.service_name" class="form-control" id="service_name" placeholder="Introduce el nombre del servicio" />
                                </div> -->

                                <div class="mb-3">
                                    <label for="speed" class="form-label">Velocidad (Mbps)</label>
                                    <input type="text" v-model="formData.internet_service.speed" class="form-control" id="speed" placeholder="Introduce la velocidad en Mbps" />
                                </div>

                                <div class="mb-3">
                                    <label for="price" class="form-label">Precio</label>
                                    <input type="text" v-model="formData.internet_service.price" class="form-control" id="price" placeholder="Introduce el precio" />
                                </div>

                                <div class="mb-3">
                                    <div class="btn-group" data-bs-toggle="buttons">
                                        <label class="btn" :class="{ active: formData.internet_service.type === 'fibra' }">
                                            <div class="form-check">
                                                <input type="radio" id="customRadio4" name="customRadio" class="form-check-input" value="fibra" v-model="formData.internet_service.type">
                                                <label class="form-check-label" for="customRadio4">
                                                    <span class="d-block d-md-none">1</span>
                                                    <span class="d-none d-md-block">Fibra óptica</span>
                                                </label>
                                            </div>
                                        </label>

                                        <label class="btn" :class="{ active: formData.internet_service.type === 'antena' }">
                                            <div class="form-check">
                                                <input type="radio" id="customRadio6" name="customRadio" class="form-check-input" value="antena" v-model="formData.internet_service.type">
                                                <label class="form-check-label" for="customRadio6">
                                                    <span class="d-block d-md-none">3</span>
                                                    <span class="d-none d-md-block">Antena</span>
                                                </label>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Campo PON S/N (solo si selecciona fibra óptica) -->
                                <div class="mb-3" v-if="formData.internet_service.type === 'fibra'">
                                    <label for="sn" class="form-label">PON S/N</label>
                                    <input type="text" v-model="formData.internet_service.sn" class="form-control" id="sn" placeholder="Introduce el PON S/N" />
                                </div>

                                <!-- Campo IP (solo si selecciona antena) -->
                                <div class="mb-3" v-if="formData.internet_service.type === 'antena'">
                                    <label for="ip" class="form-label">Dirección IP</label>
                                    <input type="text" v-model="formData.internet_service.ip" class="form-control" id="ip" placeholder="Introduce la dirección IP" />
                                </div>


                                <!-- Relación entre suscripción y servicios -->
                                <!-- <div class="mb-3">
                                    <label for="service_select" class="form-label">Selecciona un Servicio</label>
                                    <select id="service_select" v-model="formData.subscription_internet_service.service_id" class="form-select">
                                        <option v-for="service in internetServices" :key="service.id" :value="service.id">
                                            {{ service.service_name }}
                                        </option>
                                    </select>
                                </div> -->

                                <!-- Botón de envío -->
                                <button type="submit" class="btn btn-primary">
                                    Actualizar Usuario
                                </button>
                            </form>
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
    name: "UsersEditComponent",
    props: {
        uuid: {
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
                    plan: "",
                    start_date: ""/* ,
                    end_date: "", */
                },
                internet_service: {
                    service_name: "",
                    speed: "",
                    price: "",
                    type: 'fibra', // valor por defecto
                    sn: "",
                    ip: "",
                },
                subscription_internet_service: {
                    service_id: "",
                },
            },
            plansData: {
                basic: { speed: "5", price: "249" },
                advanced: { speed: "10", price: "349" },
                premium: { speed: "20", price: "499" },
            },
            roles: [],
            internetServices: []  // Lista de servicios de internet disponibles
        };
    },
    mounted() {
        this.getRoles();
        this.getData();
        /* this.getInternetServices(); */
    },
    methods: {
        updateInternetService() {
            const selectedPlan = this.formData.subscription.plan;
            const planDetails = this.plansData[selectedPlan];
            if (planDetails) {
                this.formData.internet_service.speed = planDetails.speed;
                this.formData.internet_service.price = planDetails.price;
            }
        },
        /* getInternetServices() {
            axios.get("/api/internet-services").then((res) => {
                if (res.data.status) {
                    this.internetServices = res.data.services;
                }
            }).catch((error) => {
                console.log("Error al obtener servicios de internet", error);
            });
        }, */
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
                                plan: res.data.subscription.plan,
                                start_date: res.data.subscription.start_date,
                                end_date: "",
                            },
                            internet_service: {
                                service_name: res.data.internetService.service_name,
                                speed: res.data.internetService.speed,
                                price: res.data.internetService.price,
                                type: res.data.internetService.type,
                                sn: res.data.internetService.sn,
                                ip: res.data.internetService.ip,
                            },
                            subscription_internet_service: {
                                service_id: "",
                            },
                        };
                        /* this.formData.subscription.start_date = moment().format("YYYY-MM-DD"); */
                    }else{
                        this.formData = {
                            email: res.data.user.email,
                            firstname: res.data.user.firstname,
                            lastname: res.data.user.lastname,
                            phone: res.data.user.phone,
                            role_id: res.data.user.role_id,
                            picture: null,  // No cargamos imagen por defecto
                            subscription: {
                                plan: "",
                                start_date: "",
                                end_date: "",
                            },
                            internet_service: {
                                service_name: "",
                                speed: "",
                                price: "",
                                sn: "",
                                ip: "",
                            },
                            subscription_internet_service: {
                                service_id: "",
                            },
                        };
                        /* this.formData.subscription.start_date = moment().format("YYYY-MM-DD"); */
                    }
				}
			}).catch((error) => {
				console.log("Error al obtener datos del usuario", error);
			});
        },

        // Método para manejar la subida de la imagen
        handleImageUpload(event) {
            const file = event.target.files[0];
            if (file) {
                this.formData.picture = file;
            }
        },

        // Método para enviar el formulario
        submitForm() {
            const formData = new FormData();

            // Datos de usuario
            formData.append('email', this.formData.email);
            formData.append('firstname', this.formData.firstname);
            formData.append('lastname', this.formData.lastname);
            formData.append('phone', this.formData.phone);
            formData.append('role_id', this.formData.role_id);

            // Imagen
            if (this.formData.picture) {
                formData.append('picture', this.formData.picture);
            }

            // Suscripción
            formData.append('subscription_plan', this.formData.subscription.plan);
            formData.append('subscription_start_date', this.formData.subscription.start_date);
            formData.append('subscription_end_date', this.formData.subscription.end_date);

            // Servicio de internet
            formData.append('service_name', this.formData.internet_service.service_name);
            formData.append('speed', this.formData.internet_service.speed);
            formData.append('price', this.formData.internet_service.price);
            formData.append('type', this.formData.internet_service.type);
            if(this.formData.internet_service.type == 'fibra'){
                this.formData.internet_service.ip = '';
            }else if(this.formData.internet_service.type == 'antena'){  
                this.formData.internet_service.sn = '';
            }
            formData.append('sn', this.formData.internet_service.sn);
            formData.append('ip', this.formData.internet_service.ip);

            // Relación suscripción-servicio
            formData.append('service_id', this.formData.subscription_internet_service.service_id);

            axios.post(`/api/users/update/${this.uuid}`, formData).then((res) => {
                if (res.data.status) {
                    swal({
                        title: res.data.message,
                        icon: "success",
                    }).then(() => {
                        window.location.href = `/users/edit/${this.uuid}`;
                    });
                }
            }).catch((error) => {
                console.log("Error al actualizar usuario", error);
            });
        }
    }
};
</script>

<style scoped>
/* Estilos específicos del componente */
</style>
