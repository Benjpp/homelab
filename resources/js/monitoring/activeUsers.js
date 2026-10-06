import { Table } from "../components/table"

let dteActiveUsers = null
let activeUsersTable = null

function initDomRefs(){
    activeUsersTable = document.querySelector("#active-users-table")
}

function initActiveUsersDatatable(){
    if(!dteActiveUsers){
        dteActiveUsers = new Table(activeUsersTable, "", {
            ajax: {
                url: "/monitoring/activeUsers/getDatatable",
                type: "GET"
            },
            responsive: true,
            pageLength: 20,
            columns: [
                { data: 'id', title: 'ID SESIÓN', className: 'text-start' },
                { data: 'user_name', title: 'USUARIO', defaultContent: 'Invitado', className: 'text-start' },
                { data: 'ip_address', title: 'IP', defaultContent: '-', className: 'text-start' },
                { data: 'user_agent', title: 'NAVEGADOR', defaultContent: '-', className: 'text-start' },
                { data: 'last_activity', title: 'ÚLTIMA ACTIVIDAD', render: data => new Date(data * 1000).toLocaleString(), className: 'text-start' }
            ]
        })
    }
}

function setUpActiveUsers(){
    initDomRefs()
    initActiveUsersDatatable()
}

document.addEventListener("DOMContentLoaded", () => {
    setUpActiveUsers()
})