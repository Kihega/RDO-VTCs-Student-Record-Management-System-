<?php
// Start session at the very top BEFORE any HTML or whitespace
session_start();

if (isset($_SESSION['login_error'])) {
    echo '
    <div id="messagePopup" class="message-popup error-popup">
      <div class="message-popup-content">
        <p>' . $_SESSION['login_error'] . '</p>
        <button id="messageOkBtn" class="btn btn-danger btn-sm">OK</button>
      </div>
    </div>';
    unset($_SESSION['login_error']);
}

if (isset($_SESSION['login_success'])) {
    echo '
    <div id="messagePopup" class="message-popup success-popup">
      <div class="message-popup-content">
        <p>' . $_SESSION['login_success'] . '</p>
        <button id="messageOkBtn" class="btn btn-success btn-sm">OK</button>
      </div>
    </div>';
    unset($_SESSION['login_success']);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>RDO VTC Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
      margin: 0;
      font-family: Arial, sans-serif;
    }
    body {
      display: flex;
      flex-direction: column;
    }
    header {
      text-align: center;
      padding: 20px;
      background-color: #006400;
      color: white;
      font-weight: bold;
      font-size: 2.0rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 20px;
      border-bottom: 4px solid #004d00; 
    }
    header img {
      height: 100px;
    }
    .login-section {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(to bottom, #006400, #32cd32);
      padding: 20px;
    }
    .login-card {
      background: rgba(255,255,255,0.1);
      border-radius: 20px 20px 120px 120px;
      max-width: 1000px;
      width: 100%;
      color: white;
      padding: 40px;
      box-shadow: 0px 4px 20px rgba(0,0,0,0.4);
      border-top: 4px solid #004d00; 
    }
    .login-card .left {
      border-right: 1px solid rgba(255,255,255,0.5);
      padding-right: 25px;
    }
    .login-card h5 {
      font-weight: bold;
      font-size: 1.3rem;
      margin-bottom: 20px;
    }
    .form-control {
      border-radius: 20px;
      margin-bottom: 15px;
      padding: 10px;
    }
    .form-group {
      display: flex;
      align-items: center;
      gap: 15px;
      flex-wrap: wrap;
    }
    .btn-login {
      border-radius: 20px;
      padding: 10px 25px;
      flex-shrink: 0;
    }
    .forgot-link {
      color: #fff;
      white-space: nowrap;
      font-size: 0.95rem;
    }
    footer {
      text-align: center;
      padding: 15px;
      background-color: #006400;
      color: #fff;
      font-weight: bold;
      width: 100%;
    }
.message-popup {
  position: fixed; /* center on screen */
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  z-index: 2000;
  display: flex;
  justify-content: center;
  align-items: center;
}

.message-popup-content {
  background-color: white; /* default for success */
  color: green; /* default success font */
  padding: 20px 25px;
  border-radius: 10px;
  min-width: 250px;
  max-width: 350px;
  text-align: center;
  box-shadow: 0 4px 15px rgba(0,0,0,0.4);
  opacity: 1;
  transition: opacity 0.5s ease, transform 0.5s ease;
}

.message-popup-content.hide {
  opacity: 0;
  transform: translate(-50%, -60%);
}

.message-popup-content button {
  margin-top: 10px;
  padding: 5px 15px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}

/* Error overrides */
.error-popup .message-popup-content {
  background-color: #b30000;
  color: white;
}


    @media(max-width: 768px) {
      .login-card .left {
        border-right: none;
        border-bottom: 1px solid rgba(255,255,255,0.5);
        margin-bottom: 15px;
        padding-bottom: 15px;
      }
      .form-group {
        flex-direction: column;
        align-items: stretch;
      }
    }
    body.modal-open {
      overflow: hidden;
    }
    html {
      scrollbar-gutter: stable;
    }
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.6);
      align-items: center;
      justify-content: center;
      padding: 20px;
    }
    .modal-content {
      background-color: #fff;
      border-radius: 8px;
      width: 80%;
      max-width: 900px;
      height: 80%;
      display: flex;
      flex-direction: column;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
      animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 10px 15px;
      background: #007bff;
      color: white;
      border-radius: 8px 8px 0 0;
    }
    .modal-header h2 {
      margin: 0;
      font-size: 18px;
    }
    .close {
      font-size: 24px;
      font-weight: bold;
      cursor: pointer;
    }
    .close:hover {
      color: red;
    }
    .modal-body {
      flex: 1;
      overflow: hidden;
    }
    iframe {
      width: 100%;
      height: 100%;
      border: none;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <header>
    <img src="logo1.png" alt="Logo">
    <span>RDO-VTC's STUDENTS RECORD MANAGEMENT SYSTEM</span>
  </header>

  <!-- Login Section -->
  <div class="login-section">
    <div class="login-card row g-4">
      <!-- Left Side -->
      <div class="col-md-6 left">
        <h5>This System Used for:</h5>
        <ul>
          <li>Registering Students for all RDO VTCs.</li>
          <li>Students Records Management.</li>
        </ul>
      </div>

      <!-- Right Side -->
      <div class="col-md-6">
        <?php
        if (isset($_SESSION['login_error'])) {
            echo '<div class="error-msg">' . $_SESSION['login_error'] . '</div>';
            unset($_SESSION['login_error']);
        }
        ?>
        <form method="POST" action="login.php">
          <div class="mb-3">
            <label for="username" class="form-label">Username:</label>
            <input type="text" id="username" name="username" class="form-control" placeholder="Enter username" required>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Password:</label>
            <input type="password" id="password" name="password" class="form-control" placeholder="Enter password" required>
          </div>
          <div class="form-group mt-3">
            <button type="submit" class="btn btn-primary btn-login">Login</button>
            <div class="forgot-password">
              <a href="#" id="forgotPasswordLink">Forgot Password?</a>
            </div>

            <!-- Forgot Password Modal -->
            <div id="forgotPasswordModal" class="modal">
              <div class="modal-content">
                <div class="modal-header">
                  <h2>Forgot Password</h2>
                  <span class="close">&times;</span>
                </div>
                <div class="modal-body">
                  <iframe id="forgotPasswordIframe" src=""></iframe>
                </div>
              </div>
            </div>

          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    ©2025 RDO VTC’s
  </footer>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
        const modal = document.getElementById("forgotPasswordModal");
        const iframe = document.getElementById("forgotPasswordIframe");
        const closeBtn = modal.querySelector(".close");
        const link = document.getElementById("forgotPasswordLink");

        link.addEventListener("click", (e) => {
            e.preventDefault();
            iframe.src = "changePassword.php"; // your forgot password page
            modal.style.display = "flex";
            document.body.classList.add("modal-open");
        });

        closeBtn.addEventListener("click", () => {
            modal.style.display = "none";
            iframe.src = "";
            document.body.classList.remove("modal-open");
        });

        window.addEventListener("click", (event) => {
            if(event.target === modal) {
                modal.style.display = "none";
                iframe.src = "";
                document.body.classList.remove("modal-open");
            }
        });
    });
document.addEventListener("DOMContentLoaded", () => {
  const popup = document.getElementById("messagePopup");
  const okBtn = document.getElementById("messageOkBtn");

  if (popup) {
    const content = popup.querySelector(".message-popup-content");

    // Auto-hide after 3 seconds and redirect if needed
    setTimeout(() => {
      content.classList.add("hide");
      setTimeout(() => {
        popup.remove();

        // For success, redirect to desired page
        if (popup.classList.contains('success-popup')) {
          window.location.href = "dashboard.php"; // change this to your desired page
        }
      }, 500);
    }, 3000);

    // Manual dismiss
    if (okBtn) {
      okBtn.addEventListener("click", () => {
        content.classList.add("hide");
        setTimeout(() => {
          popup.remove();
          if (popup.classList.contains('success-popup')) {
            window.location.href = "dashboard.php"; // change this to your desired page
          }
        }, 500);
      });
    }
  }
});
</script>

</body>
</html>
