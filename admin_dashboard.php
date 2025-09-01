<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="style_admin.css">

  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
      min-height: 100vh; /* ensure full height */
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
  flex-direction: column; /* stack header-top and sub-title */
  align-items: center;
  gap: 10px;
  border-bottom: 4px solid #004d00; 
}

header .header-top {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 20px; /* spacing between logo and title */
}

header img {
  height: 100px;
}

header .sub-title {
  font-size: 2.0rem;
  font-weight: normal;
}


    .buttons, .actions {
      text-align: center;
      margin: 20px 0;
    }

    .btn-action {
      background-color: #007bff;
      color: white;
      border: none;
      padding: 10px 20px;
      margin: 5px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
      transition: background-color 0.3s, transform 0.2s;
    }

    .btn-action:hover {
      background-color: #0056b3;
      transform: scale(1.05);
    }

    footer {
      text-align: center;
      padding: 10px;
      background-color: #006400; /* same as header */
      color: white;
      font-size: 14px;
      margin-top: auto; /* pushes footer to bottom */
    }

    body.modal-open {
      overflow: hidden;
    }

    html {
      scrollbar-gutter: stable;
    }

    /* Modal Styles */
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

  <header>
  <div class="header-top">
    <img src="logo1.png" alt="Logo">
    <span>RDO-VTC's STUDENTS RECORD MANAGEMENT SYSTEM</span>
  </div>
  <div class="sub-title">(Admin Dashboard)</div>
</header>

   

  <main>
    <div class="buttons">
      <button class="btn-action" id="viewBranchesBtn">View Branches</button>
      <button class="btn-action" id="viewUsersBtn">View Users</button>
    </div>

    <div class="actions">
      <button class="btn-action" id="registerUserBtn">Register User</button>
      <button class="btn-action" id="registerBranchBtn">Register Branch</button>
     
      <button class="btn-action" id="removeUserBtn">Remove User</button>
      <button class="btn-action" id="viewStudentsBtn" >View Registered Students</button>
      <button class="btn-action" id="changePasswordBtn">Change Password</button>
      <button class="btn-action" onclick="window.location.href='index.php'">Logout</button>
    </div>
  </main>

  <!-- Modal Structure -->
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
      {id: "viewBranchesBtn", title: "View Branches", url: "branchesList.php"},
      {id: "viewUsersBtn", title: "View Users", url: "usersList.php"},
      {id: "viewStudentsBtn", title: "View Students", url: "students.php"},
      {id: "registerUserBtn", title: "Register User", url: "new_user.php"},
      {id: "registerBranchBtn", title: "Register Branch", url: "new_branch.php"},
      {id: "removeBranchBtn", title: "Remove Branch", url: "remove_branch.php"},
      {id: "removeUserBtn", title: "Remove User", url: "remove_user.php"},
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
