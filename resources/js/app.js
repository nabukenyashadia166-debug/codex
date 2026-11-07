import 'bootstrap';

const toggle = document.querySelector('.menu-toggle');
const nav = document.querySelector('.nav-links');
const navActions = document.querySelector('.nav-actions');

if (toggle && nav) {
    toggle.addEventListener('click', () => {
        nav.classList.toggle('open');
        navActions?.classList.toggle('open');
    });
}

const roleButtons = document.querySelectorAll('.role-switch button');
const rolePanels = document.querySelectorAll('.role-fields');

if (roleButtons.length && rolePanels.length) {
    const roleMap = {
        Student: 'studentFields',
        Lecturer: 'lecturerFields',
        Administrator: 'adminFields',
    };

    roleButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const selectedRole = button.dataset.role;

            roleButtons.forEach((btn) => btn.classList.toggle('active', btn === button));

            rolePanels.forEach((panel) => {
                panel.classList.toggle('visible', panel.id === roleMap[selectedRole]);
            });
        });
    });
}

