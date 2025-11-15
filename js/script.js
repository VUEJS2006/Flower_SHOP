let navbar = document.querySelector('.header .flex .navbar');
let userBox = document.querySelector('.header .flex .account-box');

document.querySelector('#menu-btn').onclick = () => {
    navbar.classList.toggle('active');
    userBox.classList.remove('active');
}
document.querySelector('#user-btn').onclick = () => {
    userBox.classList.toggle('active');
    navbar.classList.remove('active');
}
window.onscroll = () =>{
    navbar.classList.remove('active');
    userBox.classList.remove('active');
}

let messageBox = document.getElementById('message_box');

let successMsg = '<i class="fa-solid fa-circle-check"></i> Successfully';
let errorMsg = '<i class="fa-solid fa-circle-xmark"></i> Please Fix The Error';
let invalidMsg = '<i class="fa-solid fa-circle-exclamation"></i> System Invalid';

function showMessage(msg) {
    let message = document.createElement('div');
    message.classList.add('message');
    message.innerHTML = msg;
    messageBox.appendChild(message);

    if (msg.includes('Error')) {
        message.classList.add('Error');
    }
    if (msg.includes('Invalid')) {
        message.classList.add('Invalid');
    }

    setTimeout(() => {
        message.remove();
    }, 5000);
}