const popupButtonLogin = document.getElementById('popup-button');
const popupContainerLogin = document.getElementById('login-popup');
const closeButtonLogin = document.querySelector('#login-popup .close-button');

popupButtonLogin.addEventListener('click', () => {
popupContainerLogin.style.display = 'block';
});
closeButtonLogin.addEventListener('click', () => {
popupContainerLogin.style.display = 'none';
});



function openAdmission(){
    document.getElementById('admission-popup').style.display = 'block';
}
function closePopupp(){
    document.getElementById('admission-popup').style.display = 'none';
}


const popupButtonEnroll = document.getElementById('enroll-button');
const popupContainerEnroll = document.getElementById('enroll-popup');
const closeButtonEnroll = document.querySelector('#enroll-popup .close-button');

popupButtonEnroll.addEventListener('click', () => {
popupContainerEnroll.style.display = 'block';
});
closeButtonEnroll.addEventListener('click', () => {
popupContainerEnroll.style.display = 'none';
});



