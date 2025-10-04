function showModal() {
    const modal = document.getElementById('authModal');
    modal.style.display = 'grid';
}
function closeModal() {
    const modal = document.getElementById('authModal');
    modal.style.display = 'none';
}
function form_login() {
    const log = document.getElementById('login');
    const reg = document.getElementById('register');
    const cen = document.getElementById('center');
    const swich = document.getElementById ('swich')
    if (reg.style.display =='none'){
        log.style.display = 'none';
        reg.style.display = 'block';
        cen.style.borderRadius = '10px 0px 0px 10px';
        swich.innerHTML='Авторизация &rarr;'
        swich.style.float = 'right'
    }else{
        log.style.display = 'block';
        reg.style.display = 'none';
        cen.style.borderRadius = '0px 10px 10px 0px';
        swich.innerHTML='&larr; Регистрироваться'
        swich.style.float = 'left'
    }   
}
function showModalPar(){
    const modalP = document.getElementById('ModalPar');
    const modalB = document.getElementById('ModalParButton');
    modalP.style.display = 'block';
    modalB.style.display = 'none';
} 
function hideModalPar() {
    const modalB = document.getElementById('ModalParButton');
    document.getElementById("ModalPar").style.display = "none";
    modalB.style.display = 'block';
}
function showSectionProfile() {
    document.getElementById('profile').style.display = 'block';
    document.getElementById('history').style.display = 'none';
    document.getElementById('birthdays').style.display = 'none';
}
function showSectionHistory() {
    document.getElementById('profile').style.display = 'none';
    document.getElementById('history').style.display = 'block';
    document.getElementById('birthdays').style.display = 'none';
}
function showSectionBirthdays() {
    document.getElementById('profile').style.display = 'none';
    document.getElementById('history').style.display = 'none';
    document.getElementById('birthdays').style.display = 'block';
}