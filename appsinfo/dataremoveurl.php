<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete Account Request</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#f8f9fa,#eef2ff);
    font-family: "Segoe UI", sans-serif;
}

.delete-card{
    border:none;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 15px 40px rgba(0,0,0,.1);
}

.card-header-custom{
    background:linear-gradient(135deg,#dc3545,#ff6b6b);
    color:#fff;
    padding:35px 20px;
    text-align:center;
}

.card-header-custom .icon{
    font-size:55px;
    margin-bottom:10px;
}

.form-control{
    height:55px;
    border-radius:12px;
}

.btn-delete{
    height:55px;
    border-radius:12px;
    font-weight:600;
    font-size:16px;
}

.warning-box{
    background:#fff3cd;
    border:1px solid #ffe69c;
    border-radius:12px;
    padding:12px;
    font-size:14px;
    color:#856404;
}

.success-box{
    border-radius:12px;
}

.footer-text{
    font-size:13px;
    color:#888;
}

</style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">

        <div class="col-lg-5 col-md-7">

            <div class="card delete-card">

                <div class="card-header-custom">
                    <div class="icon">🗑️</div>
                    <h3 class="mb-1">Delete Account Request</h3>
                    <p class="mb-0 opacity-75">
                        Submit your account deletion request
                    </p>
                </div>

                <div class="card-body p-4">

                    <div class="warning-box mb-4">
                        <strong>Important:</strong>
                        Your account and associated data will be permanently deleted after verification.
                    </div>

                    <form id="deleteForm">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Mobile Number
                            </label>
                            <input type="tel"
                                   class="form-control"
                                   id="mobile"
                                   placeholder="Enter mobile number"
                                   required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Email Address
                            </label>
                            <input type="email"
                                   class="form-control"
                                   id="email"
                                   placeholder="Enter email address"
                                   required>
                        </div>

                        <button type="submit"
                                class="btn btn-danger btn-delete w-100">
                            Request Account Deletion
                        </button>

                    </form>

                    <div id="successMessage"
                         class="alert alert-success success-box mt-4 d-none text-center">

                        <h6 class="mb-1">✅ Request Submitted Successfully</h6>
                        <small>
                            Your account deletion request has been received.
                            The account will be removed within 24 hours.
                        </small>

                    </div>

                </div>

                <div class="card-footer bg-white text-center py-3 border-0">
                    <div class="footer-text">
                        Need help? Contact our support team.
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

<script>

document.getElementById("deleteForm").addEventListener("submit", function(e){

    e.preventDefault();

    document.getElementById("successMessage")
        .classList.remove("d-none");

    this.reset();

});

</script>

</body>
</html>