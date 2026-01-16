const API_URL = '/api';
let token = localStorage.getItem('token');
let patientModal;
let currentPage = 1;
let currentSearch = '';

document.addEventListener('DOMContentLoaded', () => {
    patientModal = new bootstrap.Modal(document.getElementById('patientModal'));

    if (token) {
        showPatients();
    } else {
        showLogin();
    }
});

function showAlert(message, type = 'success') {
    const container = document.getElementById('alert-container');
    container.innerHTML = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    setTimeout(() => {
        container.innerHTML = '';
    }, 5000);
}

function updateNav() {
    if (token) {
        document.getElementById('nav-login').classList.add('d-none');
        document.getElementById('nav-patients').classList.remove('d-none');
        document.getElementById('nav-logout').classList.remove('d-none');
    } else {
        document.getElementById('nav-login').classList.remove('d-none');
        document.getElementById('nav-patients').classList.add('d-none');
        document.getElementById('nav-logout').classList.add('d-none');
    }
}

function showLogin() {
    document.getElementById('view-login').classList.remove('d-none');
    document.getElementById('view-patients').classList.add('d-none');
    updateNav();
}

function showPatients() {
    document.getElementById('view-login').classList.add('d-none');
    document.getElementById('view-patients').classList.remove('d-none');
    updateNav();
    loadPatients();
    loadResources();
}

function logout() {
    localStorage.removeItem('token');
    token = null;
    showLogin();
}

async function handleLogin(e) {
    e.preventDefault();
    const email = document.getElementById('login-email').value;
    const password = document.getElementById('login-password').value;

    try {
        const res = await fetch(`${API_URL}/login`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });

        const data = await res.json();

        if (res.ok) {
            token = data.token;
            localStorage.setItem('token', token);
            showPatients();
            showAlert('Login exitoso');
        } else {
            showAlert(data.error, 'danger');
        }
    } catch (err) {
        showAlert('Error de conexión', 'danger');
    }
}

let debounceTimer;
function handleSearch(e) {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
        currentSearch = e.target.value;
        currentPage = 1;
        loadPatients();
    }, 300);
}

async function loadPatients(page = 1) {
    currentPage = page;
    try {
        const res = await fetch(`${API_URL}/patients?page=${page}&q=${encodeURIComponent(currentSearch)}`);
        const result = await res.json();

        const patients = result.data; // Now it's inside 'data'
        const pagination = result.pagination;

        const tbody = document.getElementById('patients-table-body');
        tbody.innerHTML = '';

        if (res.ok) {
            if (patients.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4" class="text-center">No se encontraron registros</td></tr>';
            }

            patients.forEach(p => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${p.numero_documento}</td>
                    <td>${p.nombre1} ${p.apellido1}</td>
                    <td>${p.correo}</td>
                    <td>
                        <button class="btn btn-sm btn-info text-white" onclick="editPatient(${p.id})">Editar</button>
                        <button class="btn btn-sm btn-danger" onclick="deletePatient(${p.id})">Eliminar</button>
                    </td>
                `;
                tbody.appendChild(tr);
            });

            renderPagination(pagination);
        }
    } catch (err) {
        console.error(err);
    }
}

function renderPagination(pg) {
    const nav = document.getElementById('pagination-controls');
    nav.innerHTML = '';

    if (pg.pages <= 1) return;

    // Previous
    nav.innerHTML += `
        <li class="page-item ${pg.page === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="loadPatients(${pg.page - 1})">Anterior</a>
        </li>
    `;

    // Numbers
    for (let i = 1; i <= pg.pages; i++) {
        nav.innerHTML += `
            <li class="page-item ${pg.page === i ? 'active' : ''}">
                <a class="page-link" href="#" onclick="loadPatients(${i})">${i}</a>
            </li>
        `;
    }

    // Next
    nav.innerHTML += `
        <li class="page-item ${pg.page === pg.pages ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="loadPatients(${pg.page + 1})">Siguiente</a>
        </li>
    `;
}

async function loadResources() {
    const res = await fetch(`${API_URL}/resources`);
    const data = await res.json();

    fillSelect('p-tipo-doc', data.tipos_documento);
    fillSelect('p-genero', data.generos);
    fillSelect('p-dept', data.departamentos);
}

function fillSelect(id, items) {
    const select = document.getElementById(id);
    select.innerHTML = '<option value="">Seleccione...</option>';
    items.forEach(i => {
        select.innerHTML += `<option value="${i.id}">${i.nombre}</option>`;
    });
}

async function loadMunicipios(deptId) {
    const munSelect = document.getElementById('p-mun');
    if (!deptId) {
        munSelect.disabled = true;
        munSelect.innerHTML = '<option value="">Seleccione Departamento primero</option>';
        return;
    }

    munSelect.disabled = false;
    const res = await fetch(`${API_URL}/municipios/${deptId}`);
    const data = await res.json();
    fillSelect('p-mun', data);
}

function showCreateModal() {
    document.getElementById('patient-form').reset();
    document.getElementById('p-id').value = '';
    document.getElementById('modalTitle').innerText = 'Nuevo Paciente';
    document.getElementById('p-mun').disabled = true;

    // Clear validation classes
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

    patientModal.show();
}

async function editPatient(id) {
    const res = await fetch(`${API_URL}/patients/${id}`);
    const p = await res.json();

    document.getElementById('p-id').value = p.id;
    document.getElementById('p-tipo-doc').value = p.tipo_documento_id;
    document.getElementById('p-num-doc').value = p.numero_documento;
    document.getElementById('p-nom1').value = p.nombre1;
    document.getElementById('p-nom2').value = p.nombre2 || '';
    document.getElementById('p-ape1').value = p.apellido1;
    document.getElementById('p-ape2').value = p.apellido2 || '';
    document.getElementById('p-genero').value = p.genero_id;
    document.getElementById('p-email').value = p.correo;
    document.getElementById('p-dept').value = p.departamento_id;
    document.getElementById('p-foto').value = p.foto || '';

    await loadMunicipios(p.departamento_id);
    document.getElementById('p-mun').value = p.municipio_id;

    // Clear validation classes
    document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

    document.getElementById('modalTitle').innerText = 'Editar Paciente';
    patientModal.show();
}

function validateForm() {
    let isValid = true;
    const requiredIds = ['p-tipo-doc', 'p-num-doc', 'p-nom1', 'p-ape1', 'p-genero', 'p-email', 'p-dept', 'p-mun'];

    requiredIds.forEach(id => {
        const el = document.getElementById(id);
        if (!el.value.trim()) {
            el.classList.add('is-invalid');
            isValid = false;
        } else {
            el.classList.remove('is-invalid');
        }
    });

    const email = document.getElementById('p-email');
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email.value)) {
        email.classList.add('is-invalid');
        isValid = false;
    }

    return isValid;
}

async function handleSavePatient(e) {
    e.preventDefault();

    if (!validateForm()) {
        showAlert('Por favor corrige los errores resaltados.', 'warning');
        return;
    }

    const id = document.getElementById('p-id').value;
    const patientData = {
        tipo_documento_id: document.getElementById('p-tipo-doc').value,
        numero_documento: document.getElementById('p-num-doc').value,
        nombre1: document.getElementById('p-nom1').value,
        nombre2: document.getElementById('p-nom2').value,
        apellido1: document.getElementById('p-ape1').value,
        apellido2: document.getElementById('p-ape2').value,
        genero_id: document.getElementById('p-genero').value,
        departamento_id: document.getElementById('p-dept').value,
        municipio_id: document.getElementById('p-mun').value,
        correo: document.getElementById('p-email').value,
        foto: document.getElementById('p-foto').value
    };

    const method = id ? 'POST' : 'POST';
    const url = id ? `${API_URL}/patients/${id}` : `${API_URL}/patients`;

    try {
        const res = await fetch(url, {
            method: method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(patientData)
        });

        const result = await res.json();

        if (res.ok) {
            patientModal.hide();
            loadPatients(currentPage); // Reload current page
            showAlert(id ? 'Paciente actualizado' : 'Paciente creado');
        } else {
            showAlert(result.error || 'Error al guardar', 'danger');
        }
    } catch (err) {
        showAlert('Error de conexión', 'danger');
    }
}

async function deletePatient(id) {
    if (!confirm('¿Está seguro de eliminar este paciente?')) return;

    try {
        const res = await fetch(`${API_URL}/patients/${id}`, { method: 'DELETE' });
        if (res.ok) {
            loadPatients(currentPage);
            showAlert('Paciente eliminado');
        } else {
            showAlert('Error al eliminar', 'danger');
        }
    } catch (err) {
        showAlert('Error de conexión', 'danger');
    }
}
