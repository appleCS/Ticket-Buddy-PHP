<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .container {
  display: flex;
          justify-content: space-between;
          width: 60%;
          margin: auto;
          box-shadow: 0px 0px 10px 0px #000;
          background: #fff;
          padding: 20px;
          border-radius: 50px 0px 0px 50px;
      }
    .login-form {
          width: 50%;
      }

      .login-form h2 {
          text-align: center;
          color: #000;
          font-size: 24px;
          padding: 20px 0;
      }

      .login-form label {
          font-size: 16px;
          color: #000;
      }

      .login-form input[type="text"], .login-form input[type="password"] {
          width: 100%;
          padding: 10px;
          margin: 10px 0;
          border: 1px solid #ccc;
      }

      .login-form input[type="submit"] {
          width: 100%;
          padding: 10px;
          background-color: #6471b9;
          color: #fff;
          border: none;
          cursor: pointer;
          margin: 10px 0;
          border-radius: 15px;
          transition: 0.4s;
          
      }

      .login-form input[type="submit"]:hover {
          background-color: #4d5a9e;
      }

      .image-container {
          width: 70%;
          margin-left: 15px;
      }

      .image-container img {
          max-width: 100%;
          height: auto;
         margin-left: 15px; 
        clip-path:  circle(25rem at right center);
      }

      .login-circle {
          position: absolute;
          left: 49%;
          top: 50%;
          transform: translate(-50%, -50%);
          width: 50px;
          height: 50px;
          background: #6471b9;
          border-radius: 50%;
          display: flex;
          justify-content: center;
          align-items: center;
          box-shadow: 0px 0px 10px 0px #000;
          transition: all 0.3s ease-in-out;
      }
      .login-circle:hover {
  transform: translate(-50%, -50%) scale(0.9);
}

      .login-circle i {
          font-size: 24px;
          color: #fff;
      }

.icon-container {
  display: flex;
  justify-content: space-between;
  margin-top: 20px;
}

.icon-container a {
  color: #3a3e80;
  text-decoration: none;
  margin-right: 10px;
}

.icon-container i {
  margin-right: 5px;
}


      .vertical {
    border-left: 3px solid #6b6262;
    height: 340px;
    position:absolute;
    left: 49%;
  }
  .small-circle {
  position: relative;
  left: 460px;
  bottom: 20px;
  
  
  width: 30px;
  height: 30px;
  background: #fff;
  display: flex;
  justify-content: center;
  align-items: center;
  box-shadow: 0px 0px 10px 0px #000;
  cursor: pointer;
}

.small-circle:hover {
  background-color: #ff1717;
  
}

.close-button {
  font-size: 18px;
  color: #000;
}
</style>
</head>
<body>
<div class="container">
          <div class="login-form">
              <h2><i class="fas fa-user"></i> Welcome, please login</h2>
              <form action="login-backend.php" method="post">
                  <label for="username"><i class="fas fa-user"></i> Username:</label><br>
                  <input type="text" id="username" name="username" required><br>
                  <label for="password"><i class="fas fa-lock"></i> Password:</label><br>
                  <input type="password" id="password" name="password" required><br>
                  <input type="submit" value="Submit">
              </form>
              <!-- <div class="signup">
                <label for="signup">You don't have a ticket buddy yet?</label><br>
                <a href="signup.php">Sign Up</a>
              </div> -->
              <div class="icon-container">
                  <a href="#"><i class="fas fa-headset"></i> Customer Support</a>
                  <a href="#"><i class="fas fa-question-circle"></i> Help</a>
                  <a href="#"><i class="fab fa-facebook"></i></a>
                  <a href="#"><i class="fab fa-twitter"></i></a>
                  <a href="#"><i class="fab fa-instagram"></i></a>
              </div>
          </div>
         
          <div class = "vertical"></div>
          <div class="login-circle"><i class="fas fa-plus"></i></div>
          <div class="image-container">

              <!-- <div class="small-circle"><span id="closeButton"  class = "close-button">X</span></div> -->
              <img src="images/Nombre-de-participants-team-building.jpeg" alt="Image">
             
          </div>
      </div>
</body>
</html>