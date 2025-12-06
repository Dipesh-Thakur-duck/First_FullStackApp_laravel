<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
  <style>
    body{
      font-family:sans-serif;
      background-color:antiquewhite;
      display:flex;
      flex-direction:column;
      align-items:center;
      gap:20px;
    }
    /*----PROFILE----*/
    .profile-container{
      display:flex;
      width:600px;
      padding:20px;
      background:white;
      border:2px solid black;
      border-radius:8px;
      gap:20px;
      align-items:center;
    }
    .profile-image img{
      width:150px;
      height:150px;
      object-fit:cover;
      border-radius:8px;
      border:2px solid black;
    }
    .profile-details p{
      margin:6px 0;
    }
    .register-form,.login-form{
      width:300px;
      border:2px solid black;
      padding:20px;
      background-color:white;
    }
    .form-group,.login-group{
      margin:10px;
    }
    .heading{
      text-align:center;
    }
  </style>
</head>
<body>
  @auth
    <div class="profile-conatiner">
      <div class="profile-image">
        <img src="{{asset(auth()->user()->image)}}" alt="Profile Image">
      </div>
      <div class="profile-details">
        <p><strong>Name:</strong>{{auth()->user()->name}}</p>
        <p><strong>Email:</strong>{{auth()->user()->email}}</p>
        <p><strong>Phone:</strong>{{auth()->user()->phone}}</p>
        <p><strong>Address:</strong>{{auth()->user()->address}}</p>
        <p><strong>Gender:</strong>{{auth()->user()->gender}}</p>

        <form action="/logout" method="POST">
          @csrf
          <button>Log out</button>
        </form>

        <!-- Edit Profile Button -->
        <a href="/profile/edit">
          <button type="button">Edit Profile</button>
        </a>
        <form action="/profile/delete" method="POST" onsubmit="return confirm('Are you sure you want to delete your profile?');">
          @csrf
          <button type="submit" style="background-color:red; color:white;">Delete Profile</button>
        </form>

      </div>

    </div> 
  @endauth
  @guest
    <div class="register-form">
      <h1 class="heading">Register</h1>
      <form action="/register" method="POST">
        @csrf
        <div class="form-group">
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name">
        </div>
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email">
        </div>
        <div class='form-group'>
          <label for="phone">Phone Number</label>
          <input type="text" id="phone" name="phone">
        </div>
        <div class="form-group">
          <label for="address">Address</label>
          <input type="text" id="address" name="address">
        </div>
        <div class="form-group">
          <label>Gender</label>
          <div>
              <input type="radio" id="male" name="gender" value="male" required>
              <label for="male">Male</label>
          </div>

          <div>
              <input type="radio" id="female" name="gender" value="female" required>
              <label for="female">Female</label>
            </div>
        </div>
        <div class="form-group">
          <label for="image">Profile Image Path</label>
          <input type="text" id="image" name="image">
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password">
        </div>
        <button type="submit">Register</button>
      </form>
    </div>
    <div class="login-form">
      <h1 class="heading">Login</h1>
      <form action="/login" method="POST">
        @csrf
        <div class="login-group">
          <label for='fullname'>Full Name</label>
          <input type="text" name="fullname_login">
        </div>
        <div class="login-group">
          <label for="password">Password</label>
          <input type="password" name="login_password">
        </div>
        <button type="submit">Login</button>
      </form>
    </div>
  @endguest
</body>
</html>