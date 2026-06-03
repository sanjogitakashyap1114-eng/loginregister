$(document).ready(function () {
   const params = new URLSearchParams(window.location.search);
    const tab = params.get("tab");

    if (tab === "login") {
        new bootstrap.Tab(document.querySelector('#login-tab')).show();
    }

    if (tab === "register") {
        new bootstrap.Tab(document.querySelector('#register-tab')).show();
    }
$('#password').on("input", validation);
$('#confirmPass').on("input", passCheck);
$('#email').on("input", validation);
  $("#form").on("submit", function (e) {
    e.preventDefault();
      if (!validation()) return;
    console.log("working");

    let formdata = new FormData(this);

    $.ajax({
      url: "login/register.php",
      type: "POST",
      data: formdata,
      contentType: false,
      processData: false,
      success: function (data) {
  console.log("RAW RESPONSE:", data);

  if (!data || data.trim() === "") {
    $("#errors").css("color","red").text("Empty response from server");
    return;
  }

  $('#errors').html(data);

  if (data.includes("success")) {
    setTimeout(()=>{
  window.location.href = "../bootstrap/form.php";
    },1500);
    $('#form')[0].reset();
    $("#errors").css("color","green").text("Register Successful");
  } else {
    $("#errors").css("color","red").text(data);
  }
},
      error: function (xhr) {
        $('#errors').html("error"+xhr.responseText);
        console.log("AJAX error", xhr.responseText);
      },
    });
  });
$("#form2").on("submit", function (e) {
    e.preventDefault();

    console.log("working");

    let formdata = new FormData(this);

    $.ajax({
      url: "login/login.php",
      type: "POST",
      data: formdata,
      contentType: false,
      processData: false,
      success: function (data) {
  console.log("RAW RESPONSE:", data);

  if (!data || data.trim() === "") {
    $("#errors2").css("color","red").text("Empty response from server");
    return;
  }

  $('#errors').html(data);

  if (data.includes("success")) {
    setTimeout(()=>{
  window.location.href = "../bootstrap/dashboard/dash.php";
    },1500);
  
    $('#form2')[0].reset();
    $("#errors2").css("color","green").text("Register Successful");
  } else {
    $("#errors2").css("color","red").text(data);
  }
},
      error: function (xhr) {
        $('#errors2').html("error"+xhr.responseText);
        console.log("AJAX error", xhr.responseText);
      },
    });
  });

    $("#login-link").click(function(e){
      e.preventDefault();
      new bootstrap.Tab($('[data-bs-target="#login-form"]')[0]).show();
    })
    $("#register-link").click(function(e){
      e.preventDefault();
      new bootstrap.Tab($('[data-bs-target="#register-form"]')[0]).show();
    //     $("#register-form").addClass("d-none");
    //     $("#login-form").removeClass("d-none.");
    })

function validation() {
  const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const PasswordRegex =
    /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;
const passregex=/^(?=.*[A-Za-z])(?=.*\d).{8,}$/;
 const phnregex = /^\d{10}$/;
  let isValid = true;
  //name validation
  if ($("#name").val() === "") {
   $('#nameError').text("Name is required");
    isValid = false;
  } else {
    $('#nameError').text("");
  }
  //email validation
  if ($('#email').val() === "") {
    $('#emailError').text("Email is required");
    isValid = false;
  } else if (!regex.test($('#email').val())) {
    $('#emailError').text("invalid email");
    isValid = false;
  } else {
     $('#emailError').text("");

  }
  //password validation
  if ($('#password').val() === "") {
    $('#passError').text("Password is required");
    isValid = false;
  } else if (!passregex.test($('#password').val())) {
    $('#passError').text("Enter strong password");
    isValid = false;
  } 
  else {
     $('#passError').text ("");
  }
  if($('#phone').val()===""){
    $('#contactError').text("Phone no is required");
    isValid = false;
  }
  // else if(!phnregex.test($('#phone').val())){
  //   $('#contactError').text("Enter valid Phone No");
  //   isValid = false;
  // }
  else {
    $('#contactError').text("");
  }
  return isValid;
}
function passCheck() {
  if (('#password').val() !== ('#confirmPass').val()) {
    $('#confirmError').text("not match");
  } else {
  $('#confirmError').text("");
  }
}

});

