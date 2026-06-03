<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assest/style.css">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
   
    <!-- registration form -->

    <div class="row justify-content-center">
    <div class="col-md-8 p-3">
    <div class="card shadow">
    <div class="card-body">
     <ul class="nav nav-tabs justify-content-center  " role="tablist">
  <li class="nav-item">
    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#register-form">
      Register
    </button>
  </li>
  <li class="nav-item">
    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#login-form">
      login
    </button>
  </li>
</ul>
  <div class="tab-content mt-3">
  <div class=" mt-3 form active tab-pane fade show active" id="register-form">
    <form action="" id="form" class="form-control mt-6">
      <div class="mb-3">
        <label for="name"class="form-label"><b>Name:<b></label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Enter Your Name">
        <span class="error text-danger" id=nameError></span>
        </div>
        <div class="mb-3">
        <label for="email"class="form-label"><b>Email:<b></label>
        <input type="text"class="form-control" id="email" name="email"placeholder="Enter Your email">
        <span class="error text-danger" id=emailError></span>
        </div>
        <div class="mb-3">
        <label for="contact"class="form-label">Phone No:</label>
        <input type="tel" id="contact"class="form-control" name="contact" maxlength="10" placeholder="Enter Your contact">
          <span class="error text-danger" id="contactError"></span>
        </div>
          <div class="mb-3">
        <label class="form-label">Pin Code:</label>
        <input type="number"class="form-control" id="pincode" name="pincode" >
        <span class="error"></span>
          </div>
          <div class="mb-3">
        <label for="password"class="form-label">Password</label>
        <input type="password" class="form-control"id="password" name="password" >
        <span class="error text-danger" id="passError"></span>
          </div>
          <div class="mb-3">
        <label for="confirmpassword"class="form-label"> Confirm Password</label> 
        <input type="password" class="form-control"id="confirmpassword" name="confirmpassword" >
        <span class="error text-danger" id=confirmError></span>
          </div>
          <div class="mb-3">
        <button type="submit"class="form-control btn btn-primary">Register</button><br>
          </div>
    </form>
    <div class="text-center" id="errors"></div>
    <div class="login text-center" id="login">
    <p class="text-center">If Already have an account</p>
    <a href="#login-form" id="login-link">Login</a>
    </div>
  </div>  
    <!-- //login form -->
    <div class="form tab-pane fade" id="login-form">
            <form action="" id="form2" class="form-control">
              <div class="mb-3">
                <label for="username"class="form-label">UserName:</label><br>
                <input type="text" class="form-control"id="username" name="username">
                </div>
                <div class="mb-3">
                <label for="pass"class="form-label">Password:</label>
                <input type="password" class="form-control"name="pass" id="pass">
                </div>
                <div class="mb-3">
                <button type="submit"class="form-control btn btn-primary" >Login</button>
                </div>
              </form>
          <div id="errors2"></div>
        <div class="login text-center">
    <p>If dont have account </p>
    <a href="#register-form" id="register-link" >Register</a>
   </div>
      </div>
</div>
</div>
</div>
 </div>
    </div>   <!-- nmno etsr gzje qwxr   -->
</body>
<script src="assets/js/script.js"></script>
</html>
