import './bootstrap';
import { createApp } from 'vue';
import { _api_auth } from './auth';


const app = createApp({});

import ExampleComponent from './components/ExampleComponent.vue';
import DashboardComponent from './components/DashboardComponent.vue';
import UsersIndexComponent from './components/users/UsersIndexComponent.vue';
import UsersCreateComponent from './components/users/UsersCreateComponent.vue';
import UsersEditComponent from './components/users/UsersEditComponent.vue';
import UsersShowComponent from './components/users/UsersShowComponent.vue';


app.component('example-component', ExampleComponent);
app.component('dashboard-component', DashboardComponent);

//Componente de usuarios
app.component('users-index-component', UsersIndexComponent);
app.component('users-create-component', UsersCreateComponent);
app.component('users-edit-component', UsersEditComponent);
app.component('users-show-component', UsersShowComponent);


app.config.globalProperties.$apiAuth = _api_auth;

app.mount('#app');
