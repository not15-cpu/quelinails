const dropBtn = document.getElementById('showDropMenu');
const menu = document.getElementById('menu');
const icon = document.getElementById('iconDrop');
const logoutBtn = document.getElementById('logoutBtn');
const eyeButton = document.getElementById('eyeBtn');
const input = document.getElementById('passwordHideShow');

dropBtn.addEventListener('click', () => {
    if(menu.style.display === 'none'){
        menu.style.display = 'flex';
        icon.style.animation = 'rotate .3s ease forwards';
        logoutBtn.style.marginTop = '125px';
    }else{
        menu.style.display = 'none';
        icon.style.direction = 'down';
        icon.style.animation = 'rotateOrigin .3s ease forwards';
        logoutBtn.style.marginTop = '0px';
    }
});


eyeButton.addEventListener('click', () => {
    if(input.type === 'password'){
        input.type = 'text';
        eyeButton.innerHTML = '<i class="fas fa-eye-slash"></i>'; 
    }else{
        input.type = 'password';
        eyeButton.innerHTML = '<i class="fas fa-eye"></i>';
    }
})