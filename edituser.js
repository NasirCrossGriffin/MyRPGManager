var toggleVisibility = false;

var EditUsername = document.getElementsByClassName("EditUsername")[0];
var ChangePassword = document.getElementsByClassName("ChangePassword")[0];
console.log(ChangePassword);

console.log(EditUsername);
var EditPassword = document.createElement('div');
var ConfirmPassword = document.createElement('div');
EditPassword.setAttribute('class', 'EditPassword')
ConfirmPassword.setAttribute('class', 'ConfirmPassword')

var EditPasswordLabel = document.createElement('label');
EditPasswordLabel.setAttribute('for', 'password');
EditPasswordLabel.textContent = 'New Password: ';  

var EditPasswordInput = document.createElement('input');
EditPasswordInput.setAttribute('type', 'password');
EditPasswordInput.setAttribute('name', 'password');
EditPassword.appendChild(EditPasswordLabel);
EditPassword.appendChild(EditPasswordInput);

var ConfirmPasswordLabel = document.createElement('label');
ConfirmPasswordLabel.setAttribute('for', 'confirm');
ConfirmPasswordLabel.textContent = 'Confirm Password: ';  

var ConfirmPasswordInput = document.createElement('input');
ConfirmPasswordInput.setAttribute('type', 'password');
ConfirmPasswordInput.setAttribute('name', 'confirm');
ConfirmPassword.appendChild(ConfirmPasswordLabel);
ConfirmPassword.appendChild(ConfirmPasswordInput);

var toggleVisibilityButton = document.getElementsByClassName("TogglePassword")[0];
console.log(toggleVisibilityButton);

function toggleVisibilityHandler(event) {
    event.preventDefault();
    var element = document.getElementsByClassName("EditPassword")[0];
    var secondElement = document.getElementsByClassName("ConfirmPassword")[0];
    if (element && secondElement) {
        element.remove();
        secondElement.remove();
        ChangePassword.setAttribute('value', 'false')
    } else {
        EditUsername.parentNode.insertBefore(EditPassword, EditUsername.nextSibling);
        EditPassword.parentNode.insertBefore(ConfirmPassword, EditPassword.nextSibling);
        ChangePassword.setAttribute('value', 'true')

    }
}

toggleVisibilityButton.addEventListener('click', toggleVisibilityHandler)





