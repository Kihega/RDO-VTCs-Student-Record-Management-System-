<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Home - VETA Student System</title>
  <link rel="stylesheet" href="style1.css">

  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: green;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    header.main-header {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 15px 20px;
      background-color: #007bff;
      color: white;
      text-align: center;
      gap: 15px;
    }

    header.main-header .logo {
      height: 100px;
      width: auto;
    }

    header.main-header h1 {
      margin: 0;
      font-size: 2.0rem;
      line-height: 1.2;
    }

    .dashboard {
      text-align: center;
      margin: 40px auto;
      flex: 1;
    }

    .dashboard h2 {
      margin-bottom: 5px;
      color: white;
    }

    .dashboard p {
      margin-bottom: 20px;
      color: green;
    }

    /* Box ONLY around buttons */
    .actions {
      background: rgba(255, 255, 255, 0.9);
      padding: 20px 30px;
      border-radius: 8px;
      display: inline-block;
    }

    /* Buttons - green by default */
    .btn-action, .openPopup, .btn-logout {
      background-color: #006400;
      color: white;
      border: none;
      padding: 12px 24px;
      margin: 8px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 15px;
      transition: background-color 0.3s, transform 0.2s;
    }

    /* Hover = blue */
    .btn-action:hover, .openPopup:hover, .btn-logout:hover {
      background-color: #007bff;
      transform: scale(1.05);
    }

    footer {
      background-color: #007bff;
      color: white;
      text-align: center;
      padding: 10px;
      font-size: 14px;
      position: sticky;
      bottom: 0;
      width: 100%;
      margin-top: auto;
    }

    /* Modal (same style as admin dashboard) */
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
<header class="main-header">
  <img src="logo1.png" alt="Logo" class="logo">
  <h1>RDO VTC's STUDENT RECORD MANAGEMENT SYSTEM</h1>
</header>

<section class="dashboard">
  <h2>Welcome</h2>
  <p>Use the options below to select services.</p>

  <div class="actions">
    <button class="openPopup" id="viewStudentsBtn">View Registered Students</button>
    <button class="openPopup" id="viewBranchesBtn">View Branches</button>
    <button class="openPopup" id="changePasswordBtn">Change Password</button>
    <button class="btn-logout" onclick="window.location.href='index.php'">Logout</button>
  </div>
</section>

<!-- Modal -->
<div id="actionModal" class="modal">
  <div class="modal-content">
    <div class="modal-header">
      <h2 id="modalTitle">Action</h2>
      <span class="close">&times;</span>
    </div>
    <div class="modal-body">
      <iframe id="modalIframe"></iframe>
    </div>
  </div>
</div>

<footer>
  &copy; 2025 RDO-VTC All rights reserved.
</footer>

<script>
  const modal = document.getElementById("actionModal");
  const modalTitle = document.getElementById("modalTitle");
  const modalIframe = document.getElementById("modalIframe");
  const closeBtn = document.getElementsByClassName("close")[0];

  const buttons = [
    {id: "viewStudentsBtn", title: "View Registered Students", url: "students.php"},
    {id: "viewBranchesBtn", title: "View Branches", url: "branchesList.php"},
    {id: "changePasswordBtn", title: "Change Password", url: "changePassword.php"}
  ];

  function openModal(title, url) {
    modalTitle.textContent = title;
    modalIframe.src = url;
    modal.style.display = "flex";
    document.body.classList.add("modal-open");
  }

  document.addEventListener("DOMContentLoaded", () => {
    buttons.forEach(btn => {
      const el = document.getElementById(btn.id);
      if (el) {
        el.addEventListener("click", () => openModal(btn.title, btn.url));
      }
    });
  });

  closeBtn.onclick = () => {
    modal.style.display = "none";
    modalIframe.src = "";
    document.body.classList.remove("modal-open");
  };

  window.onclick = event => {
    if (event.target === modal) {
      modal.style.display = "none";
      modalIframe.src = "";
      document.body.classList.remove("modal-open");
    }
  };
</script>
</body>
</html>
