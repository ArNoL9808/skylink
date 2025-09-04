<template>
    <div class="container-fluid">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title fw-semibold mb-4">Crear Usuario</h5>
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

                                <!-- Campo para la contraseña -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">Contraseña</label>
                                    <input type="password" v-model="formData.password" class="form-control" id="password" placeholder="Introduce la contraseña" required/>
                                </div>

                                <!-- Campo para la imagen -->
                                <!-- <div class="mb-3">
                                    <label for="picture" class="form-label">Foto de Perfil</label>
                                    <input type="file" @change="handleImageUpload" class="form-control" id="picture"/>
                                </div> -->

                                <!-- Botón de envío -->
                                <button type="submit" class="btn btn-primary">
                                    Crear Usuario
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
export default {
    name: "UsersCreateComponent",
    data() {
        return {
        formData: {
            email: "",
            firstname: "",
            lastname: "",
            phone: "",
            role_id: "",
            password: "",
            picture: null,  // Para manejar la imagen subida
        },
        roles: []  // Para almacenar los roles
        };
    },
    mounted() {
        this.getRoles();
    },
    methods: {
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
            formData.append('email', this.formData.email);
            formData.append('firstname', this.formData.firstname);
            formData.append('lastname', this.formData.lastname);
            formData.append('phone', this.formData.phone);
            formData.append('role_id', this.formData.role_id);
            formData.append('password', this.formData.password);
            if (this.formData.picture) {
                formData.append('picture', this.formData.picture);
            }

            axios.post("/api/users/create", formData).then((res) => {
				if (res.data.status) {
                    swal({
                        title: res.data.message,
                        icon: "success",
                    }).then(() => {
					    window.location.href = "/users/edit/" + res.data.uuid;
                    });
				}
			}).catch((error) => {
				console.log("Error al crear usuario", error);
			});
        }
    }
};
</script>


<style scoped>
/* Estilos específicos del componente */
</style>
