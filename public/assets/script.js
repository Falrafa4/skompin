// Untuk menampilkan input password
function showPass() {
    const passControl = document.getElementById('passwordControl');
    const icon = document.getElementById('eye');

    if (passControl.type == 'password'){
        passControl.type = 'text';
        icon.className = 'fas fa-eye';
    } else {
        passControl.type = 'password';
        icon.className = 'fas fa-eye-slash';
    }
}