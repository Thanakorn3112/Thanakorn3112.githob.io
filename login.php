<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<!-- ============= homePage ============= -->
<nav class="navbar navbar-expand-lg navbar-light  p-3 mb-2 bg-info">
  <!-- <a class="navbar-brand" href="#">Navbar</a> -->
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item active">
        <a class="nav-link" href="home.php">หน้าหลัก <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="homemap.php">แผนที่</a>
      </li>
      <li class="nav-item dropdown">
        <!-- <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Dropdown
        </a> -->
        <!-- <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="#">Action</a>
          <a class="dropdown-item" href="#">Another action</a>
        </div>
      </li> -->
        <!-- <li class="nav-item">
        <a class="nav-link disabled" href="#">Disabled</a>
      </li> -->
    </ul>
  </div>
  <style>
    body {
      height: 100%;
      background: aliceblue;
    }

    .add_btn {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px;
    }

    .center {
      display: flex;
      justify-content: center;
      /* จัดตำแหน่งในแนวนอน */
      align-items: center;
      /* จัดตำแหน่งในแนวตั้ง (หากต้องการ) */
      height: 30px;
      /* กำหนดความสูงของ container ให้เต็มหน้าจอ */
    }

    .btn {
      padding: 20px 20px;
      font-size: 16px;
    }
  </style>
</nav>
<div id="login">
  <div class="container pt-5">
    <div class="row d-flex justify-content-center align-items-center h-50">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card shadow-2-strong" style="border-radius: 1rem; width: 450px; height: 420px;">
          <div class="card-body p-8 text-center">

            <!-- <div class="pb-4">
              <img src="img/k58.jpg" width="100">
            </div>
            <h3 class="mb-4">หอพักหญิงปรัญญาเทวี</h3> -->
            <div class="title" style="background-image: url('https://s.isanook.com/wo/0/ud/42/210425/210425-thumbnail.jpg?ip/crop/w1200h700/q80/webp'); background-size: cover; background-position: center; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5); padding: 10px;">
              <h2 class="fw-bold mb-3 mt-4 text-center" style="color: white;">หอพักหญิงปรัญญาเทวี</h2>
            </div>
            <br>
            <form action="check_login.php" method="post">
              <!-- 2 column grid layout with text inputs for the first and last names -->
              <div class="row">
                <div class="col-md-12 mb-4">
                  <div class="form-outline">
                    <label class="form-label">Username</label>
                    <center><input type="text" name="username" class="form-control" style="width: 280px;" required></center>
                  </div>
                </div>

              </div>

              <div class="row">
                <div class="col-md-12 mb-4">
                  <div class="form-outline" style="display: flex; align-items: center; justify-content: center;">
                    <input type="password" id="password" name="password" class="form-control" style="width: 280px;" required>
                    <button type="button" onclick="togglePassword()" style="margin-left: -35px; background: none; border: none; cursor: pointer;">
                      👁️
                    </button>
                  </div>
                </div>
              </div>

              <script>
                function togglePassword() {
                  const passwordInput = document.getElementById('password');
                  const toggleButton = event.target;
                  if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    toggleButton.textContent = '🙈'; // เปลี่ยนไอคอนเป็นปิดตา
                  } else {
                    passwordInput.type = 'password';
                    toggleButton.textContent = '👁️'; // เปลี่ยนไอคอนเป็นเปิดตา
                  }
                }
              </script>


              <div class="center">
                <button type="submit" name="login" class="btn btn-primary btn-block mb-0 w-50 center">
                  Login
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div> <!-- main -->
  <div style="min-height: 200px;" role="main">
    <router-outlet></router-outlet>
  </div>
  </footer>
  <!-- Footer -->
  <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.025);">
    © 2021 Copyright:
    <a class="text-reset fw-bold" href="https://mdbootstrap.com/">MDBootstrap.com</a>
  </div>

  </html>