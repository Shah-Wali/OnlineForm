/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

import Echo from "laravel-echo";
window.io = require('socket.io-client');
window.Echo = new Echo({
    broadcaster: 'socket.io',
    host:"http://127.0.0.1:6001",

    authEndpoint: "/broadcasting/auth",
    auth: {
                headers: {
                    Authorization: 'Bearer ' + AUTH_API_TOKEN,
                },
            },

});


