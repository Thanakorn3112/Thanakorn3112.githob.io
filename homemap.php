<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

<!-- ============= homePage ============= -->
<div *ngIf="!isLogin">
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
        <a class="nav-link" href="login.php">เข้าสู่ระบบ</a>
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
</nav>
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
    </style>
<section class="text-center">

    <h3 class="mb-5">เเผนที่ตั้ง</h3>
  
    <div class="row">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3831.4147389820423!2d103.2813765!3d16.1991044!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3122a6a4f9bc54c1%3A0xdd05fd945efb11d5!2z4Lir4Lit4Lie4Lix4LiB4Lir4LiN4Li04LiH4Lib4Lij4Lix4LiK4LiN4Liy4LmA4LiX4Lin4Li1!5e0!3m2!1sth!2sth!4v1694097668738!5m2!1sth!2sth" 
        width="1500" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
      <div>


  </div>
        <h6><b>สถานที่ตั้ง</b></h6>
        <dl>
            <dd>หอพักหญิงปรัญญาเทวี</dd>
            <dd>ที่อยู่ 67/1 ถนน ธรรมวงศ์สวัสดิ์ ตำบล ตลาด อำเภอ เมืองสารคาม จังหวัด มหาสารคาม 4400</dd>
            <dd>Tel.091-054-5692</dd>
            
        </dl>

      </div>
  </section>

</footer>
<!-- Footer -->
<div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.025);">
    © 2021 Copyright:
    <a class="text-reset fw-bold" href="https://mdbootstrap.com/">MDBootstrap.com</a>
  </div>
</html>