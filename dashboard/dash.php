<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../form.php");
    exit;
}

// require_once '../config/db.php';
require_once '../common/conn.php';
$sql=$conn->prepare("SELECT * from User where id=?");
// $sql->bind_param('i',$_SESSION['user_id']);
$sql->execute([$_SESSION['user_id']]);



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <h4 class="navbarbrand text-white" href="">Project</h4>
            <!-- menu icon -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- menu right -->
            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav  ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-white" href="">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-primary" href="profile.php">Profile</a>
                    </li>
                    <li class="nav-item"></li>
                    <a class="nav-link text-white bg-danger" href="../login/log-out.php">Log Out</a>
                    <li class="nav-item"></li>
                </ul>
            </div>
    </nav>
    <div class="container-fluid">
        <div class="row vh-100">
            <div class="col-md-3 bg-secondary">
                <h4 class="text-white mt-3 text-center">User Profile</h4>
                <img class="img-responsive rounded-circle img-fluid mx-auto d-block"
                    src="data:image/png;base64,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"
                    alt="">
                <h1 class="fs-3 mt-3 text-center text-white">Welcome <?php echo $_SESSION['name'] ;?></h1>
                <p class="fs-6 text-wrap text-white text-center"> <?php echo$_SESSION['email'] ;?></p>

            </div>
            <div class="col-md-9 bg-light">
                <h4 class="mb-3 text-primary
            ">Details</h4>

                <div class="table-responsive">
                    <table class="table table-striped table-boarded table-striped-columns table-hover">
                        <tr class="table-dark">
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>PhoneNo</th>
                            <th>Action</th>
                        </tr>
                        <?php while($run=$sql->fetch()){
            echo"
          <tr>
            <td>{$run['id']}</td>
            <td>{$run['fName']}</td>
            <td>{$run['email']}</td>
            <td>{$run['phoneNo']}</td>
            <td><button class='edit btn btn-primary mx-2' data-id='{$run['id']}'>Edit</button><button class='del btn btn-danger' data-id='{$run['id']}'>Delete</button> </td>
          </tr>";}
          ?>
                    </table>
                </div>

            </div>
        </div>
        <div class="dialog" id="dialog" style="display:none" ;></div>



    </div>
</body>
<script>
$(document).ready(function() {
    window.addEventListener("pageshow", function(event) {
        if (event.persisted) {
            window.location.reload();
        }
    });
    $(".del").on("click", function() {
        let button = $(this);
        let id = button.data("id");

        Swal.fire({
            title: "Are you sure you want to delete?",
            icon: "warning",
            showCancelButton: true,
            cancelButtonText: "Cancel",
            confirmButtonText: "Yes",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "del.php",
                    type: "POST",
                    data: {
                        id: id
                    },
                    success: function(res) {
                        if (res.trim() === "success") {
                            button.closest("tr").remove();

                            Swal.fire({
                                title: "Deleted",
                                text: "Record deleted successfully",
                                icon: "success",
                            });
                        }
                    },
                    error: function() {
                        Swal.fire("Error", "Something went wrong", "error");
                    }
                });
            }
        });
    });

    $("#dialog").dialog({
        autoOpen: false,
        modal: true,
        width: 500,
    });

    $(document).on("click", ".edit", function() {
        let id = $(this).data("id");

        $("#dialog")
            .load("update.php?id=" + id)
            .dialog("open");
    });

    $(document).on("submit", "#editform", function(e) {
        e.preventDefault();

        let form = $(this);
        let id = form.data("id");

        $.ajax({
            url: "update.php?id=" + id,
            type: "POST",
            data: form.serialize(),
            success: function(res) {
                if (res.trim() === "success") {
                    Swal.fire({
                        title: "Updated",
                        text: "Record updated successfully",
                        icon: "success",
                    });

                    $("#dialog").dialog("close");
                    location.reload();
                } else {
                    $(".error").html(res);
                }
            },
            error: function() {
                Swal.fire("Error", "Something went wrong", "error");
            }
        });
    });

});
</script>

</html>