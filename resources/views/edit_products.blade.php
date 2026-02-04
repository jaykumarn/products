
<!DOCTYPE html>
<html lang="en">
  <head> 
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Purple Admin</title>
    <!-- plugins:css -->
     @include('header')

     <link rel="stylesheet" 
          href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <style>
        table {
            width: 100%;
            font-size: 12px;
        }
        th, td {
            padding: 5px;
        }
        th {
            background: #f2f2f2;
        }
    </style>
  </head>
  <body>
    <div class="container-scroller">
      <!-- partial:../../partials/_navbar.html -->
@include('navbar')
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:../../partials/_sidebar.html -->
         @include('sidebar')
        <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> List Products </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Products</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Add Products</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Add Products


                    </h4>
                    
<p class="card-description" id="message"> 
                    </p>
    <form action="{{ route('update_products') }}" method="POST" id="productForm" enctype="multipart/form-data">
        @csrf

        <!-- Product Name Row -->
        <div class="row mb-3">
            <label for="name" class="col-sm-2 col-form-label">Product Name</label>
            <div class="col-sm-10">
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="<?php $product = $products->toArray(); echo $product['product_name'] ?>" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Price Row -->
        <div class="row mb-3">
            <label for="price" class="col-sm-2 col-form-label">Price ($)</label>
            <div class="col-sm-10">
                <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="<?php echo $product['product_price'] ?>" required>
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Description Row -->
        <div class="row mb-3">
            <label for="description" class="col-sm-2 col-form-label">Description</label>
            <div class="col-sm-10">
                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3"><?php echo $product['product_desccription'] ?></textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Image Row -->
        <div class="row mb-3">
            <label for="image" class="col-sm-2 col-form-label">Product Image</label>
            <div class="col-sm-10">
                <!-- 'enctype="multipart/form-data"' in the form tag is crucial for file uploads -->
                <input type="file" class="form-control @error('image') is-invalid @enderror" id="images" name="images[]" multiple>
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Submit Button Row -->
        <div class="row">
            <div class="col-sm-10 offset-sm-2">
                <button type="submit" class="btn btn-primary">Edit Product</button>
            </div>
        </div>

        <input type="hidden" name="id" value="<?php echo $product['id'] ?>">
    </form>


                   
                  </div>
                </div>
              </div>
              <div class="col-lg-12 grid-margin stretch-card">
               
              </div>
            </div>
          </div>
          <!-- content-wrapper ends -->
          <!-- partial:../../partials/_footer.html -->
          <footer class="footer">
            <div class="d-sm-flex justify-content-center justify-content-sm-between">
              <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2023 <a href="https://www.bootstrapdash.com/" target="_blank">BootstrapDash</a>. All rights reserved.</span>
              <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Hand-crafted & made with <i class="mdi mdi-heart text-danger"></i></span>
            </div>
          </footer>
          <!-- partial -->
        </div>
        <!-- main-panel ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>


<!-- jQuery -->



    @include('footer')

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Datatable JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
      $('#productForm').on('submit', function(e) {
    e.preventDefault();
    
    let formData = new FormData(this); // Automatically captures all fields and files

    $.ajax({
        url: "{{ route('update_products') }}",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {

        
            $('#message').html(`<p style="color:green">${response.message}</p>`);
            $('#productForm')[0].reset(); // Clear form on success
        },
        error: function(xhr) {
            let errors = xhr.responseJSON.errors;
            // Handle validation errors here
        }
    });
});
    });
</script>
  </body>
</html>