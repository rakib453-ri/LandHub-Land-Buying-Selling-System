function clearMessage(){document.getElementById("message").innerHTML="";}
function fail(text){var message=document.getElementById("message");message.style.color="red";message.innerHTML=text;return false;}
function success(text){var message=document.getElementById("message");message.style.color="green";message.innerHTML=text;return false;}
function value(id){return document.getElementById(id).value.trim();}
function validateForm(){
var name=value("fullname"), email=value("email"), phone=value("phone");
if(!/^[A-Za-z ]{3,60}$/.test(name)) return fail("Enter a valid name (3–60 letters and spaces)");
if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return fail("Enter a valid email address");
if(!/^01[0-9]{9}$/.test(phone)) return fail("Enter an 11-digit phone number starting with 01");
if(!value("dob")) return fail("Select your date of birth");
var birth=new Date(value("dob")+"T00:00:00"), today=new Date();
var age=today.getFullYear()-birth.getFullYear();
if(today.getMonth()<birth.getMonth() || (today.getMonth()===birth.getMonth() && today.getDate()<birth.getDate())) age--;
if(age<18) return fail("Admin must be at least 18 years old");
if(!document.querySelector('input[name="gender"]:checked')) return fail("Select your gender");
if(value("address").length<10) return fail("Address must contain at least 10 characters");
if(!document.getElementById("terms").checked) return fail("Accept Terms and Conditions");
return true;
}
document.getElementById("dob").addEventListener("change",clearMessage);
document.getElementById("terms").addEventListener("click",clearMessage);