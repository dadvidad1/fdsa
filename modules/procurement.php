<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: ../login.html"); exit(); }
?>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Procurement - Supplier Management</title>
    <link rel="stylesheet" href="../css/dashboard.css" />
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" type="image/png" href="../img/logo.png" />
  </head>
  <body>
    <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme">
      <i data-lucide="sun" class="sun-icon"></i>
      <i data-lucide="moon" class="moon-icon"></i>
    </button>

    <?php include '../includes/sidebar.php'; ?>

    <main class="main-content">
      <header class="page-header">
        <div class="header-left">
          <button class="mobile-menu-btn" id="mobileMenuBtn">
            <i data-lucide="menu"></i>
          </button>
          <div class="header-title">
            <h1>Procurement</h1>
          </div>
        </div>
        <div class="header-right">
          <button
            class="action-btn"
            onclick="openAddModal()"
            style="background: var(--brand-green); color: white"
          >
            <i data-lucide="plus"></i> Add Supplier
          </button>
        </div>
      </header>

      <div class="content-wrapper">
        <div class="content-card">
          <div class="card-header">
            <h2 class="card-title">Supplier Management</h2>
          </div>
          <div class="card-body">
            <div class="data-table" id="supplierTable">
              <p style="text-align: center">Loading suppliers...</p>
            </div>
          </div>
        </div>
      </div>
    </main>

    <script src="../js/dashboard.js"></script>
    <script>
      lucide.createIcons();

      // 1. Fetch and Display Suppliers
      async function loadSuppliers() {
        try {
          const res = await fetch(
            "../api/procurement.php?action=get_suppliers",
          );
          const data = await res.json();

          if (data.status === "success") {
            const html = data.data
              .map(
                (s) => `
                    <div class="table-row">
                        <div class="client-info">
                            <div class="client-avatar" style="background: #eee; color: #333;">${s.company_name.charAt(0)}</div>
                            <div>
                                <span class="client-name">${s.company_name}</span>
                                <span class="client-detail">${s.contact_person} | ${s.email}</span>
                            </div>
                        </div>
                        <div class="amount">${s.phone}</div>
                        <div>
                            <span class="badge-status ${s.status === "Active" ? "approved" : "pending"}">${s.status}</span>
                        </div>
                    </div>
                `,
              )
              .join("");
            document.getElementById("supplierTable").innerHTML = html;
          }
        } catch (e) {
          console.error(e);
        }
      }

      // 2. Add Supplier Modal
      function openAddModal() {
        Swal.fire({
          title: "Add New Supplier",
          html: `
                <input id="swal-company" class="swal2-input" placeholder="Company Name">
                <input id="swal-contact" class="swal2-input" placeholder="Contact Person">
                <input id="swal-email" class="swal2-input" placeholder="Email">
                <input id="swal-phone" class="swal2-input" placeholder="Phone">
                <input id="swal-address" class="swal2-input" placeholder="Address">
            `,
          confirmButtonText: "Save Supplier",
          confirmButtonColor: "#2ca078",
          showCancelButton: true,
          preConfirm: () => {
            return {
              action: "add_supplier",
              company_name: document.getElementById("swal-company").value,
              contact_person: document.getElementById("swal-contact").value,
              email: document.getElementById("swal-email").value,
              phone: document.getElementById("swal-phone").value,
              address: document.getElementById("swal-address").value,
            };
          },
        }).then(async (result) => {
          if (result.isConfirmed) {
            const res = await fetch("../api/procurement.php", {
              method: "POST",
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify(result.value),
            });
            const data = await res.json();
            if (data.status === "success") {
              Swal.fire("Success", "Supplier Added!", "success");
              loadSuppliers(); // Refresh list
            } else {
              Swal.fire("Error", data.message, "error");
            }
          }
        });
      }

      // Load on start
      loadSuppliers();
    </script>
  </body>
</html>
